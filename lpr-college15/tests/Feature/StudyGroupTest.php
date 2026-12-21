<?php

namespace Tests\Feature;

use App\Models\Discipline;
use App\Models\Specialty;
use App\Models\StudyGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyGroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_groups_index_is_paginated_and_sorted(): void
    {
        $specialty = Specialty::factory()->create();
        $codes = ['П-24-70Б', 'П-24-68Б', 'П-24-66Б', 'П-24-67Б', 'П-24-69Б', 'П-24-71Б', 'П-24-72Б'];

        foreach ($codes as $code) {
            StudyGroup::factory()->create(['specialty_id' => $specialty->id, 'code' => $code]);
        }

        $this->get('/groups')
            ->assertOk()
            ->assertSeeInOrder(['П-24-66Б', 'П-24-67Б', 'П-24-68Б', 'П-24-69Б', 'П-24-70Б', 'П-24-71Б'])
            ->assertDontSee('П-24-72Б');

        $this->get('/groups?page=2')
            ->assertOk()
            ->assertSee('П-24-72Б')
            ->assertDontSee('П-24-66Б');
    }

    public function test_groups_can_be_searched_and_filtered(): void
    {
        $developer = Specialty::factory()->create(['name' => 'Разработчик программного обеспечения']);
        $other = Specialty::factory()->create(['name' => 'Информационные системы']);
        StudyGroup::factory()->create(['specialty_id' => $developer->id, 'code' => 'П-24-67Б', 'is_budget' => true]);
        StudyGroup::factory()->create(['specialty_id' => $developer->id, 'code' => 'П-24-68Б', 'is_budget' => false]);
        StudyGroup::factory()->create(['specialty_id' => $other->id, 'code' => 'П-24-66Б', 'is_budget' => true]);

        $this->get('/groups?q=67Б')
            ->assertOk()
            ->assertSee('П-24-67Б')
            ->assertDontSee('П-24-68Б')
            ->assertDontSee('П-24-66Б');

        $this->get('/groups?specialty_id='.$developer->id)
            ->assertOk()
            ->assertSee('П-24-67Б')
            ->assertSee('П-24-68Б')
            ->assertDontSee('П-24-66Б');

        $this->get('/groups?specialty_id='.$developer->id.'&is_budget=1')
            ->assertOk()
            ->assertSee('П-24-67Б')
            ->assertDontSee('П-24-68Б');

        $this->get('/groups?is_budget=0')
            ->assertOk()
            ->assertSee('П-24-68Б')
            ->assertDontSee('<td>П-24-67Б</td>', false);
    }

    public function test_group_can_be_created_with_disciplines(): void
    {
        $specialty = Specialty::factory()->create();
        $disciplines = Discipline::factory()->count(2)->create();

        $this->post('/groups', [
            'specialty_id' => $specialty->id,
            'code' => 'П-24-67Б',
            'description' => 'Тестовая группа',
            'course' => 3,
            'students_count' => 8,
            'start_year' => 2024,
            'is_budget' => '1',
            'disciplines' => $disciplines->pluck('id')->all(),
        ])->assertRedirect(route('groups.index'))->assertSessionHas('status');

        $group = StudyGroup::firstOrFail();

        $this->assertSame('П-24-67Б', $group->code);
        $this->assertTrue($group->is_budget);
        $this->assertEqualsCanonicalizing(
            $disciplines->pluck('id')->all(),
            $group->disciplines()->pluck('disciplines.id')->all()
        );
    }

    public function test_group_validation_rejects_invalid_data(): void
    {
        $specialty = Specialty::factory()->create();
        StudyGroup::factory()->create(['specialty_id' => $specialty->id, 'code' => 'П-24-67Б']);

        $this->from('/groups/create')->post('/groups', [
            'specialty_id' => 999999,
            'code' => 'П',
            'description' => str_repeat('а', 2001),
            'course' => 5,
            'students_count' => 2,
            'start_year' => 1999,
            'is_budget' => '1',
            'disciplines' => [999999],
        ])->assertRedirect('/groups/create')->assertSessionHasErrors([
            'specialty_id',
            'code',
            'description',
            'course',
            'students_count',
            'start_year',
            'disciplines.0',
        ]);

        $this->from('/groups/create')->post('/groups', [
            'specialty_id' => $specialty->id,
            'code' => 'П-24-67Б',
            'course' => 3,
            'students_count' => 8,
            'start_year' => 2024,
            'is_budget' => '1',
        ])->assertSessionHasErrors('code');
    }

    public function test_group_can_be_updated_with_disciplines(): void
    {
        $specialty = Specialty::factory()->create();
        $disciplines = Discipline::factory()->count(3)->create();
        $group = StudyGroup::factory()->create([
            'specialty_id' => $specialty->id,
            'code' => 'П-24-67Б',
            'is_budget' => true,
        ]);
        $group->disciplines()->sync([$disciplines[0]->id, $disciplines[1]->id]);

        $this->get("/groups/{$group->id}/edit")
            ->assertOk()
            ->assertSee('П-24-67Б')
            ->assertSee($disciplines[0]->name);

        $this->put("/groups/{$group->id}", [
            'specialty_id' => $specialty->id,
            'code' => 'П-24-67Б',
            'description' => 'Обновлено',
            'course' => 4,
            'students_count' => 20,
            'start_year' => 2023,
            'is_budget' => '0',
            'disciplines' => [$disciplines[1]->id, $disciplines[2]->id],
        ])->assertRedirect(route('groups.index'))->assertSessionHas('status');

        $group->refresh();

        $this->assertSame('Обновлено', $group->description);
        $this->assertFalse($group->is_budget);
        $this->assertEqualsCanonicalizing(
            [$disciplines[1]->id, $disciplines[2]->id],
            $group->disciplines()->pluck('disciplines.id')->all()
        );
    }

    public function test_group_can_be_deleted(): void
    {
        $group = StudyGroup::factory()->create();
        $group->disciplines()->attach(Discipline::factory()->create());

        $this->delete("/groups/{$group->id}")
            ->assertRedirect(route('groups.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('study_groups', ['id' => $group->id]);
        $this->assertDatabaseCount('discipline_study_group', 0);
    }

    public function test_specialty_page_shows_groups_count_and_cascades_delete(): void
    {
        $specialty = Specialty::factory()->create();
        $group = StudyGroup::factory()->create(['specialty_id' => $specialty->id]);
        $group->disciplines()->attach(Discipline::factory()->create());

        $this->get('/specialties')
            ->assertOk()
            ->assertSee($specialty->name)
            ->assertSee('1');

        $this->delete("/specialties/{$specialty->id}")
            ->assertRedirect(route('specialties.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('specialties', ['id' => $specialty->id]);
        $this->assertDatabaseMissing('study_groups', ['id' => $group->id]);
        $this->assertDatabaseMissing('discipline_study_group', ['study_group_id' => $group->id]);
    }
}
