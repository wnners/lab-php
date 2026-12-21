<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudyGroupRequest;
use App\Models\Discipline;
use App\Models\Specialty;
use App\Models\StudyGroup;
use Illuminate\Http\Request;

class StudyGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = StudyGroup::with(['specialty', 'disciplines']);

        if ($search = $request->query('q')) {
            $query->where('code', 'like', "%{$search}%");
        }

        if ($request->filled('specialty_id')) {
            $query->where('specialty_id', $request->integer('specialty_id'));
        }

        if ($request->filled('is_budget')) {
            $query->where('is_budget', $request->boolean('is_budget'));
        }

        $query->orderBy('code');

        return view('groups.index', [
            'title' => 'Учебные группы',
            'groups' => $query->paginate(6)->withQueryString(),
            'specialties' => Specialty::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('groups.form', [
            'title' => 'Новая группа',
            'group' => new StudyGroup,
            'specialties' => Specialty::orderBy('name')->get(),
            'disciplines' => Discipline::orderBy('name')->get(),
        ]);
    }

    public function store(StudyGroupRequest $request)
    {
        $data = $request->validated();
        $group = StudyGroup::create(collect($data)->except('disciplines')->all());
        $group->disciplines()->sync($data['disciplines'] ?? []);

        return redirect()->route('groups.index')->with('status', "Добавлено: {$group->code} (id {$group->id})");
    }

    public function edit(StudyGroup $studyGroup)
    {
        return view('groups.form', [
            'title' => 'Редактирование',
            'group' => $studyGroup,
            'specialties' => Specialty::orderBy('name')->get(),
            'disciplines' => Discipline::orderBy('name')->get(),
        ]);
    }

    public function update(StudyGroupRequest $request, StudyGroup $studyGroup)
    {
        $data = $request->validated();
        $studyGroup->update(collect($data)->except('disciplines')->all());
        $studyGroup->disciplines()->sync($data['disciplines'] ?? []);

        return redirect()->route('groups.index')->with('status', 'Изменения сохранены.');
    }

    public function destroy(StudyGroup $studyGroup)
    {
        $studyGroup->delete();

        return redirect()->route('groups.index')->with('status', "Удалено: {$studyGroup->code}");
    }
}
