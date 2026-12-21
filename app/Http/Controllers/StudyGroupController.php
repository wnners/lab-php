<?php

namespace App\Http\Controllers;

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
}
