@extends('layouts.app')

@section('content')
<h1>{{ $title }}</h1>
<form method="POST" class="col-lg-8"
      action="{{ $group->exists ? route('groups.update', $group) : route('groups.store') }}">
    @csrf
    @if ($group->exists)
        @method('PUT')
    @endif

    <label class="form-label">Специальность</label>
    <select name="specialty_id" class="form-select @error('specialty_id') is-invalid @enderror">
        @foreach ($specialties as $specialty)
            <option value="{{ $specialty->id }}" @selected(old('specialty_id', $group->specialty_id) == $specialty->id)>
                {{ $specialty->name }} ({{ $specialty->code }})
            </option>
        @endforeach
    </select>
    @error('specialty_id')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    <label class="form-label mt-2">Код группы</label>
    <input name="code" value="{{ old('code', $group->code) }}"
           class="form-control @error('code') is-invalid @enderror" placeholder="П-24-67Б">
    @error('code')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    <label class="form-label mt-2">Описание</label>
    <textarea name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $group->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    <div class="row">
        <div class="col-md-4">
            <label class="form-label mt-2">Курс</label>
            <input type="number" name="course" value="{{ old('course', $group->course) }}"
                   class="form-control @error('course') is-invalid @enderror">
            @error('course')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label mt-2">Количество студентов</label>
            <input type="number" name="students_count" value="{{ old('students_count', $group->students_count) }}"
                   class="form-control @error('students_count') is-invalid @enderror">
            @error('students_count')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label mt-2">Год начала обучения</label>
            <input type="number" name="start_year" value="{{ old('start_year', $group->start_year) }}"
                   class="form-control @error('start_year') is-invalid @enderror">
            @error('start_year')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-check my-3">
        <input type="checkbox" name="is_budget" value="1" id="is_budget" class="form-check-input"
               @checked(old('is_budget', $group->is_budget))>
        <label class="form-check-label" for="is_budget">Бюджетное обучение</label>
    </div>

    @php($selected = old('disciplines', $group->exists ? $group->disciplines->pluck('id')->all() : []))
    <div class="mb-3">
        <div class="form-label">Дисциплины</div>
        <div class="row">
            @foreach ($disciplines as $discipline)
                <div class="col-md-4">
                    <div class="form-check">
                        <input type="checkbox" name="disciplines[]" value="{{ $discipline->id }}"
                               id="discipline-{{ $discipline->id }}" class="form-check-input"
                               @checked(in_array($discipline->id, $selected))>
                        <label class="form-check-label" for="discipline-{{ $discipline->id }}">{{ $discipline->name }}</label>
                    </div>
                </div>
            @endforeach
        </div>
        @error('disciplines')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
        @error('disciplines.*')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary">Сохранить</button>
    <a href="{{ route('groups.index') }}" class="btn btn-outline-secondary">Назад</a>
</form>
@endsection
