<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function groups(): array
    {
        return [
            [
                'id' => 1,
                'code' => 'П-24-67Б',
                'specialty' => 'Разработчик программного обеспечения',
                'course' => 3,
                'students_count' => 8,
                'start_year' => 2024,
                'is_budget' => true,
                'students' => ['Адиль', 'Влад', 'Ильяр', 'Батыр', 'Жандос', 'Жан', 'Милана', 'Кирилл'],
            ],
            [
                'id' => 2,
                'code' => 'П-24-68Б',
                'specialty' => 'Разработчик программного обеспечения',
                'course' => 3,
                'students_count' => 11,
                'start_year' => 2024,
                'is_budget' => true,
                'students' => [],
            ],
            [
                'id' => 3,
                'code' => 'П-24-66Б',
                'specialty' => 'Разработчик программного обеспечения',
                'course' => 3,
                'students_count' => 10,
                'start_year' => 2024,
                'is_budget' => false,
                'students' => [],
            ],
            [
                'id' => 4,
                'code' => 'П-25-65Б',
                'specialty' => 'Разработчик программного обеспечения',
                'course' => 2,
                'students_count' => 12,
                'start_year' => 2025,
                'is_budget' => true,
                'students' => [],
            ],
            [
                'id' => 5,
                'code' => 'П-23-69Б',
                'specialty' => 'Разработчик программного обеспечения',
                'course' => 4,
                'students_count' => 9,
                'start_year' => 2023,
                'is_budget' => false,
                'students' => [],
            ],
        ];
    }

    public function index(Request $request)
    {
        $groups = collect($this->groups());

        $search = $request->query('q');
        if ($search) {
            $groups = $groups->filter(fn ($g) => mb_stripos($g['code'], $search) !== false);
        }

        $sort = $request->query('sort', 'code');
        if (in_array($sort, ['code', 'course', 'students_count', 'start_year'])) {
            $groups = $groups->sortBy($sort);
        }

        return view('catalog.index', [
            'title' => 'Каталог учебных групп',
            'groups' => $groups,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(int $id)
    {
        $group = collect($this->groups())->firstWhere('id', $id);
        abort_if(! $group, 404);

        return view('catalog.show', ['title' => $group['code'], 'group' => $group]);
    }

    public function byCode(string $code)
    {
        $group = collect($this->groups())->firstWhere('code', $code);
        abort_if(! $group, 404);

        return view('catalog.show', ['title' => $group['code'], 'group' => $group]);
    }

    public function bySpecialty(?string $specialty = null)
    {
        $groups = collect($this->groups());
        if ($specialty) {
            $groups = $groups->where('specialty', $specialty);
        }

        return view('catalog.index', [
            'title' => $specialty ? "Группы: {$specialty}" : 'Все специальности',
            'groups' => $groups,
            'search' => null,
            'sort' => 'code',
        ]);
    }
}
