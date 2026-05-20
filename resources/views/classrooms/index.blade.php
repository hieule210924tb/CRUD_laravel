@extends('adminlte::page')
@section('title', 'Lớp học')
@section('content_header')<h1>Lớp học</h1>@stop
@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <input name="keyword" class="form-control mr-2" placeholder="Tên lớp" value="{{ $filters['keyword'] ?? '' }}">
            <input name="school_year" class="form-control mr-2" placeholder="Năm học (2025-2026)" value="{{ $filters['school_year'] ?? '' }}">
            <input type="number" name="grade" min="1" max="12" class="form-control mr-2" placeholder="Khối" value="{{ $filters['grade'] ?? '' }}">
            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
            @can('create', App\Models\Classroom::class)
                <a href="{{ route('classrooms.create') }}" class="btn btn-success ml-auto"><i class="fas fa-plus"></i> Thêm lớp</a>
            @endcan
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Tên lớp</th><th>Khối</th><th>Năm học</th><th>GV phụ trách</th><th>Số HS</th><th class="text-right">Thao tác</th></tr></thead>
            <tbody>
            @forelse ($classrooms as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td><strong>{{ $c->name }}</strong></td>
                    <td>{{ $c->grade }}</td>
                    <td>{{ $c->school_year }}</td>
                    <td>
                        @foreach ($c->teachers as $t)
                            <span class="badge badge-{{ $t->pivot->is_homeroom ? 'primary' : 'secondary' }}">{{ $t->name }}{{ $t->pivot->is_homeroom ? ' (CN)' : '' }}</span>
                        @endforeach
                    </td>
                    <td>{{ $c->students_count }}</td>
                    <td class="text-right">
                        <a href="{{ route('classrooms.show', $c) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        @can('update', $c)<a href="{{ route('classrooms.edit', $c) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>@endcan
                        @can('delete', $c)
                            <form action="{{ route('classrooms.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa lớp này?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center p-4 text-muted">Không có lớp học nào</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $classrooms->links() }}</div>
</div>
@stop
@include('partials.toastr')
