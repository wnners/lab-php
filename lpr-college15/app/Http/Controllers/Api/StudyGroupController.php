<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudyGroupApiRequest;
use App\Http\Resources\StudyGroupResource;
use App\Models\StudyGroup;
use App\Support\ApiFormat;
use Illuminate\Http\Request;

class StudyGroupController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'sort' => ['sometimes', 'in:code,-code,course,-course,students_count,-students_count,start_year,-start_year'],
            'per_page' => ['sometimes', 'integer', 'between:1,50'],
        ]);

        $query = StudyGroup::with('specialty');

        if ($request->filled('q')) {
            $query->where('code', 'like', '%'.$request->query('q').'%');
        }

        $sort = $request->query('sort');
        $sort
            ? $query->orderBy(ltrim($sort, '-'), str_starts_with($sort, '-') ? 'desc' : 'asc')
            : $query->orderBy('code');

        $groups = $query->paginate($request->integer('per_page', 6));

        return ApiFormat::success(StudyGroupResource::collection($groups), 200, [
            'page' => [
                'number' => $groups->currentPage(),
                'size' => $groups->perPage(),
                'total_items' => $groups->total(),
                'total_pages' => $groups->lastPage(),
            ],
        ]);
    }

    public function store(StudyGroupApiRequest $request)
    {
        $group = StudyGroup::create($request->validated())->load('specialty');

        return ApiFormat::success(new StudyGroupResource($group), 201)
            ->header('Location', route('api.groups.show', $group));
    }

    public function show(StudyGroup $group)
    {
        return ApiFormat::success(new StudyGroupResource($group->load('specialty')));
    }

    public function update(StudyGroupApiRequest $request, StudyGroup $group)
    {
        $group->update($request->validated());

        return ApiFormat::success(new StudyGroupResource($group->load('specialty')));
    }

    public function destroy(StudyGroup $group)
    {
        $group->delete();

        return response()->noContent();
    }
}
