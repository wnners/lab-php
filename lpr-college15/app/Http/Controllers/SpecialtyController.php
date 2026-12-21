<?php

namespace App\Http\Controllers;

use App\Models\Specialty;

class SpecialtyController extends Controller
{
    public function index()
    {
        return view('specialties.index', [
            'title' => 'Специальности',
            'specialties' => Specialty::withCount('studyGroups')->orderBy('name')->get(),
        ]);
    }

    public function destroy(Specialty $specialty)
    {
        $count = $specialty->studyGroups()->count();
        $specialty->delete();

        return redirect()->route('specialties.index')->with('status', "Удалено: {$specialty->name} (групп: {$count})");
    }
}
