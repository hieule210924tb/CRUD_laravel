@extends('adminlte::page')

@section('title', 'Quản lý giáo viên')
@section('content_header')
    <h1>Giáo viên</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <input name="keyword" class="form-control mr-2" placeholder="Tên / email / SĐT" value="{{ $filters['keyword'] ?? '' }}">
            <select name="status" class="form-control mr-2">
                <option value="">-- Tất cả trạng thái --</option>
                @foreach (\App\Constants\UserStatusConstant::all() as $s)
                    <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ \App\Constants\UserStatusConstant::label($s) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary mr-2"><i class="fas fa-search"></i></button>
            <a href="{{ route('users.create') }}" class="btn btn-success ml-auto"><i class="fas fa-plus"></i> Thêm giáo viên</a>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Avatar</th><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Trạng thái</th><th class="text-right">Thao tác</th></tr>
            </thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>
                        @if ($u->avatar)
                            <img src="{{ asset('storage/'.$u->avatar) }}" class="img-circle" width="40" height="40">
                        @else
                            <i class="fas fa-user-circle fa-2x text-muted"></i>
                        @endif
                    </td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->phone ?? '-' }}</td>
                    <td><span class="badge badge-{{ \App\Constants\UserStatusConstant::badge($u->status) }}">{{ \App\Constants\UserStatusConstant::label($u->status) }}</span></td>
                    <td class="text-right">
                        @if ($u->status === \App\Constants\UserStatusConstant::PENDING)
                            <form action="{{ route('users.approve', $u) }}" method="POST" class="d-inline">@csrf
                                <button class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
                            </form>
                        @endif
                        <a href="{{ route('users.show', $u) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa giáo viên này?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center p-4 text-muted">Không có giáo viên nào</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $users->links() }}</div>
</div>
@stop

@include('partials.toastr')
