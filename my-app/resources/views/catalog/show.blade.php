@extends('layouts.app')

@section('content')
    <h1>{{ $group['code'] }}</h1>
    <dl class="row">
        <dt class="col-sm-3">Код группы</dt>
        <dd class="col-sm-9">{{ $group['code'] }}</dd>
        <dt class="col-sm-3">Специальность</dt>
        <dd class="col-sm-9">{{ $group['specialty'] }}</dd>
        <dt class="col-sm-3">Курс</dt>
        <dd class="col-sm-9">{{ $group['course'] }}</dd>
        <dt class="col-sm-3">Студентов</dt>
        <dd class="col-sm-9">{{ $group['students_count'] }}</dd>
        <dt class="col-sm-3">Год начала</dt>
        <dd class="col-sm-9">{{ $group['start_year'] }}</dd>
        <dt class="col-sm-3">Обучение</dt>
        <dd class="col-sm-9">
            @if ($group['is_budget'])
                <span class="badge bg-success">Бюджет</span>
            @else
                <span class="badge bg-secondary">Платно</span>
            @endif
        </dd>
        @if ($group['students'])
            <dt class="col-sm-3">Студенты</dt>
            <dd class="col-sm-9">{{ implode(', ', $group['students']) }}</dd>
        @endif
    </dl>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
