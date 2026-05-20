@extends('adminlte::page')
@section('title', 'Sửa giáo viên')
@section('content_header')<h1>Sửa giáo viên: {{ $user->name }}</h1>@stop
@section('content')
<form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="card">
    <div class="card-body">@include('users._form')</div>
    <div class="card-footer">
        <button class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Hủy</a>
    </div>
</div>
</form>
@stop
@include('partials.toastr')
