@extends('adminlte::page')
@section('title', 'Thêm lớp')
@section('content_header')<h1>Thêm lớp học</h1>@stop
@section('content')
<form method="POST" action="{{ route('classrooms.store') }}">@csrf
<div class="card"><div class="card-body">@include('classrooms._form')</div>
<div class="card-footer">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Lưu</button>
    <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">Hủy</a>
</div></div>
</form>
@stop
@include('partials.toastr')
