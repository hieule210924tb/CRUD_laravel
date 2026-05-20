@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Xin chào, {{ auth()->user()->name }} <small class="text-muted">({{ \App\Constants\RoleConstant::label(auth()->user()->role?->code ?? '') }})</small></h1>
@stop

@section('content')
<div class="row">
    @if (auth()->user()->isPrincipal())
        <div class="col-md-3 col-sm-6">
            <div class="small-box bg-info">
                <div class="inner"><h3>{{ $stats['teachers'] }}</h3><p>Giáo viên</p></div>
                <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <a href="{{ route('users.index') }}" class="small-box-footer">Chi tiết <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="small-box bg-warning">
                <div class="inner"><h3>{{ $stats['pending_teachers'] }}</h3><p>Chờ duyệt</p></div>
                <div class="icon"><i class="fas fa-user-clock"></i></div>
                <a href="{{ route('users.pending') }}" class="small-box-footer">Duyệt ngay <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    @endif
    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>{{ $stats['classrooms'] }}</h3><p>Lớp học</p></div>
            <div class="icon"><i class="fas fa-school"></i></div>
            <a href="{{ route('classrooms.index') }}" class="small-box-footer">Chi tiết <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-primary">
            <div class="inner"><h3>{{ $stats['students'] }}</h3><p>Học sinh</p></div>
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
            <a href="{{ route('students.index') }}" class="small-box-footer">Chi tiết <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>
@stop

@include('partials.toastr')
