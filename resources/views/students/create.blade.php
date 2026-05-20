@extends('adminlte::page')
@section('title', 'Thêm học sinh')
@section('content_header')<h1>Thêm học sinh</h1>@stop
@section('content')
<form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">@csrf
<div class="card"><div class="card-body">@include('students._form')</div>
<div class="card-footer">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Lưu</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Hủy</a>
</div></div>
</form>
@stop
@include('partials.toastr')
