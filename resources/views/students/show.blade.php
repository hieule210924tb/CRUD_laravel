@extends('adminlte::page')
@section('title', $student->name)
@section('content_header')<h1>{{ $student->name }} <small>{{ $student->student_code }}</small></h1>@stop
@section('content')
<div class="card card-widget widget-user-2">
    <div class="widget-user-header bg-success">
        @if ($student->avatar)<img class="widget-user-image elevation-2" src="{{ asset('storage/'.$student->avatar) }}">@endif
        <h3 class="widget-user-username">{{ $student->name }}</h3>
        <h5 class="widget-user-desc">Mã: {{ $student->student_code }} — Lớp {{ $student->classroom?->name }}</h5>
    </div>
    <div class="card-footer p-0">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link">Ngày sinh: <span class="float-right">{{ $student->dob?->format('d/m/Y') ?? '-' }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Giới tính: <span class="float-right">{{ \App\Constants\GenderConstant::label($student->gender ?? '') }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Địa chỉ: <span class="float-right">{{ $student->address ?? '-' }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Phụ huynh: <span class="float-right">{{ $student->parent_name ?? '-' }} — {{ $student->parent_phone ?? '-' }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Trạng thái: <span class="float-right badge badge-{{ \App\Constants\StudentStatusConstant::badge($student->status) }}">{{ \App\Constants\StudentStatusConstant::label($student->status) }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Người tạo: <span class="float-right">{{ $student->creator?->name ?? '-' }}</span></a></li>
            <li class="nav-item"><a class="nav-link">Người duyệt: <span class="float-right">{{ $student->approver?->name ?? '-' }} ({{ $student->approved_at?->format('d/m/Y H:i') }})</span></a></li>
        </ul>
    </div>
</div>
@if ($student->status === \App\Constants\StudentStatusConstant::PENDING)
    @can('approve', $student)
        <form action="{{ route('students.approve', $student) }}" method="POST" class="d-inline">@csrf
            <button class="btn btn-success"><i class="fas fa-check"></i> Duyệt học sinh</button>
        </form>
    @endcan
@endif
@can('update', $student)<a href="{{ route('students.edit', $student) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Sửa</a>@endcan
<a href="{{ route('students.index') }}" class="btn btn-secondary">Quay lại</a>
@stop
@include('partials.toastr')
