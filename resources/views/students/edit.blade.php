@extends('adminlte::page')
@section('title', 'Sửa học sinh')
@section('content_header')<h1>Sửa học sinh: {{ $student->name }}</h1>@stop
@section('content')
<form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="card"><div class="card-body">@include('students._form')</div>
<div class="card-footer">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
    <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Hủy</a>
</div></div>
</form>
@stop
@include('partials.toastr')
