@extends('adminlte::page')
@section('title', 'Chi tiết giáo viên')
@section('content_header')<h1>Chi tiết giáo viên</h1>@stop
@section('content')
<div class="card card-widget widget-user-2">
    <div class="widget-user-header bg-info">
        @if ($user->avatar)<img class="widget-user-image elevation-2" src="{{ asset('storage/'.$user->avatar) }}">@endif
        <h3 class="widget-user-username">{{ $user->name }}</h3>
        <h5 class="widget-user-desc">{{ $user->email }}</h5>
    </div>
    <div class="card-footer p-0">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link">SĐT: <span class="float-right">{{ $user->phone ?? '-' }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Vai trò: <span class="float-right">{{ $user->role?->name }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Trạng thái: <span class="float-right badge badge-{{ \App\Constants\UserStatusConstant::badge($user->status) }}">{{ \App\Constants\UserStatusConstant::label($user->status) }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Số lớp phụ trách: <span class="float-right">{{ $user->classrooms->count() }}</span></a></li>
        </ul>
    </div>
</div>
<a href="{{ route('users.edit', $user) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Sửa</a>
<a href="{{ route('users.index') }}" class="btn btn-secondary">Quay lại</a>
@stop
@include('partials.toastr')
