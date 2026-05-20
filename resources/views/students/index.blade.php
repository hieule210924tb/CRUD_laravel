@extends('adminlte::page')
@section('title', 'Học sinh')
@section('content_header')<h1>Học sinh</h1>@stop
@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <input name="keyword" class="form-control mr-2" placeholder="Tên / mã HS" value="{{ $filters['keyword'] ?? '' }}">
            <select name="classroom_id" class="form-control mr-2">
                <option value="">-- Lớp --</option>
                @foreach ($classrooms as $c)
                    <option value="{{ $c->id }}" @selected(($filters['classroom_id'] ?? '') == $c->id)>{{ $c->name }} ({{ $c->school_year }})</option>
                @endforeach
            </select>
            <select name="status" class="form-control mr-2">
                <option value="">-- Trạng thái --</option>
                @foreach (\App\Constants\StudentStatusConstant::all() as $s)
                    <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ \App\Constants\StudentStatusConstant::label($s) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
            @can('create', App\Models\Student::class)
                <a href="{{ route('students.create') }}" class="btn btn-success ml-auto"><i class="fas fa-plus"></i> Thêm học sinh</a>
            @endcan
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Mã</th><th>Avatar</th><th>Họ tên</th><th>Lớp</th><th>Giới tính</th><th>SĐT PH</th><th>Trạng thái</th><th class="text-right">Thao tác</th></tr></thead>
            <tbody>
            @forelse ($students as $s)
                <tr>
                    <td>{{ $s->student_code }}</td>
                    <td>
                        @if ($s->avatar)
                            <img src="{{ asset('storage/'.$s->avatar) }}" class="img-circle" width="40" height="40">
                        @else
                            <i class="fas fa-user-circle fa-2x text-muted"></i>
                        @endif
                    </td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->classroom?->name }}</td>
                    <td>{{ \App\Constants\GenderConstant::label($s->gender ?? '') }}</td>
                    <td>{{ $s->parent_phone ?? '-' }}</td>
                    <td><span class="badge badge-{{ \App\Constants\StudentStatusConstant::badge($s->status) }}">{{ \App\Constants\StudentStatusConstant::label($s->status) }}</span></td>
                    <td class="text-right">
                        @if ($s->status === \App\Constants\StudentStatusConstant::PENDING)
                            @can('approve', $s)
                                <form action="{{ route('students.approve', $s) }}" method="POST" class="d-inline">@csrf
                                    <button class="btn btn-sm btn-success" title="Duyệt"><i class="fas fa-check"></i></button>
                                </form>
                            @endcan
                        @endif
                        <a href="{{ route('students.show', $s) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        @can('update', $s)<a href="{{ route('students.edit', $s) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>@endcan
                        @can('delete', $s)
                            <form action="{{ route('students.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center p-4 text-muted">Không có học sinh nào</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $students->links() }}</div>
</div>
@stop
@include('partials.toastr')
