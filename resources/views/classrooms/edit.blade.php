@extends('adminlte::page')
@section('title', 'Sửa lớp')
@section('content_header')<h1>Sửa lớp: {{ $classroom->name }}</h1>@stop
@section('content')
<form method="POST" action="{{ route('classrooms.update', $classroom) }}">@csrf @method('PUT')
<div class="card"><div class="card-body">@include('classrooms._form')</div>
<div class="card-footer">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
    <a href="{{ route('classrooms.show', $classroom) }}" class="btn btn-secondary">Hủy</a>
</div></div>
</form>
@stop
@include('partials.toastr')
