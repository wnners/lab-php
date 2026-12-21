@extends('layouts.app')

@section('content')
<h1>{{ $title }}</h1>
<table class="table table-striped align-middle">
    <thead>
    <tr>
        <th>#</th>
        <th>Код</th>
        <th>Специальность</th>
        <th>Групп</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    @forelse ($specialties as $specialty)
        <tr>
            <td>{{ $specialty->id }}</td>
            <td>{{ $specialty->code }}</td>
            <td>{{ $specialty->name }}</td>
            <td>{{ $specialty->study_groups_count }}</td>
            <td class="text-end">
                <form method="POST" action="{{ route('specialties.destroy', $specialty) }}" class="d-inline"
                      onsubmit="return confirm('Удалить специальность {{ $specialty->name }}? Вместе с ней будут удалены групп: {{ $specialty->study_groups_count }}.')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Удалить</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-muted">Специальностей нет.</td>
        </tr>
    @endforelse
    </tbody>
</table>
@endsection
