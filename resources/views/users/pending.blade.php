@extends('adminlte::page')

@section('title', 'Giáo viên chờ duyệt')
@section('content_header')
    <h1>Giáo viên chờ duyệt</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Họ tên</th><th>Email</th><th>Đăng ký lúc</th><th class="text-right">Thao tác</th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-right">
                        <form action="{{ route('users.approve', $u) }}" method="POST" class="d-inline">@csrf
                            <button class="btn btn-sm btn-success"><i class="fas fa-check"></i> Duyệt</button>
                        </form>
                        <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-times"></i> Từ chối</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center p-4 text-muted">Không có giáo viên nào chờ duyệt</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $users->links() }}</div>
</div>
@stop

@include('partials.toastr')
