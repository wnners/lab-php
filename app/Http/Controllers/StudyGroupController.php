<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudyGroupRequest;
use App\Models\Specialty;
use App\Models\StudyGroup;
use Illuminate\Http\Request;

class StudyGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = StudyGroup::with('specialty');

        if ($search = $request->query('q')) {
            $query->where('code', 'like', "%{$search}%");
        }

        $query->orderBy('code');

        return view('groups.index', [
            'title' => 'Учебные группы',
            'groups' => $query->paginate(6)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('groups.form', [
            'title' => 'Новая группа',
            'group' => new StudyGroup(),
            'specialties' => Specialty::orderBy('name')->get(),
        ]);
    }

    public function store(StudyGroupRequest $request)
    {
        $group = StudyGroup::create($request->validated());

        return redirect()->route('groups.index')->with('status', "Добавлено: {$group->code} (id {$group->id})");
    }

    public function edit(StudyGroup $studyGroup)
    {
        return view('groups.form', [
            'title' => 'Редактирование',
            'group' => $studyGroup,
            'specialties' => Specialty::orderBy('name')->get(),
        ]);
    }

    public function update(StudyGroupRequest $request, StudyGroup $studyGroup)
    {
        $studyGroup->update($request->validated());

        return redirect()->route('groups.index')->with('status', 'Изменения сохранены.');
    }

    public function destroy(StudyGroup $studyGroup)
    {
        $studyGroup->delete();

        return redirect()->route('groups.index')->with('status', "Удалено: {$studyGroup->code}");
    }
}
