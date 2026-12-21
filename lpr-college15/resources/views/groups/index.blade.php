@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>{{ $title }}</h1>
    <a href="{{ route('groups.create') }}" class="btn btn-success align-self-center">+ Добавить</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Код группы...">
    </div>
    <div class="col-auto">
        <select name="specialty_id" class="form-select">
            <option value="">Все специальности</option>
            @foreach ($specialties as $specialty)
                <option value="{{ $specialty->id }}" @selected(request('specialty_id') == $specialty->id)>{{ $specialty->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <select name="is_budget" class="form-select">
            <option value="">Любая форма</option>
            <option value="1" @selected(request('is_budget') === '1')>Бюджет</option>
            <option value="0" @selected(request('is_budget') === '0')>Платно</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary">Найти</button>
    </div>
    <div class="col-auto">
        <a href="{{ route('groups.index') }}" class="btn btn-outline-secondary">Сброс</a>
    </div>
</form>
<table class="table table-striped align-middle">
    <thead>
    <tr>
        <th>#</th>
        <th>Код</th>
        <th>Специальность</th>
        <th>Курс</th>
        <th>Студентов</th>
        <th>Год начала</th>
        <th>Бюджет</th>
        <th>Дисциплины</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    @forelse ($groups as $group)
        <tr>
            <td>{{ $group->id }}</td>
            <td>{{ $group->code }}</td>
            <td>{{ $group->specialty->name }}</td>
            <td>{{ $group->course }}</td>
            <td>{{ $group->students_count }}</td>
            <td>{{ $group->start_year }}</td>
            <td>
                @if ($group->is_budget)
                    <span class="badge bg-success">Бюджет</span>
                @else
                    <span class="badge bg-secondary">Платно</span>
                @endif
            </td>
            <td>
                <span class="badge bg-info text-dark" title="{{ $group->disciplines->pluck('name')->join(', ') }}">
                    {{ $group->disciplines->count() }}
                </span>
            </td>
            <td class="text-end">
                <a href="{{ route('groups.edit', $group) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                <form method="POST" action="{{ route('groups.destroy', $group) }}" class="d-inline"
                      onsubmit="return confirm('Удалить группу {{ $group->code }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Удалить</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-muted">Ничего не найдено.</td>
        </tr>
    @endforelse
    </tbody>
</table>
{{ $groups->links() }}
@endsection
