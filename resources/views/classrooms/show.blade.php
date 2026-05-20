@extends('adminlte::page')
@section('title', $classroom->name)
@section('content_header')<h1>Lớp {{ $classroom->name }} <small>{{ $classroom->school_year }}</small></h1>@stop
@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Thông tin lớp</h3></div>
            <div class="card-body">
                <p><strong>Khối:</strong> {{ $classroom->grade }}</p>
                <p><strong>Năm học:</strong> {{ $classroom->school_year }}</p>
                <p><strong>Mô tả:</strong> {{ $classroom->description ?? '-' }}</p>
                <hr>
                <h6>Giáo viên</h6>
                @foreach ($classroom->teachers as $t)
                    <div><span class="badge badge-{{ $t->pivot->is_homeroom ? 'primary' : 'secondary' }}">{{ $t->name }}{{ $t->pivot->is_homeroom ? ' (CN)' : '' }}</span></div>
                @endforeach
            </div>
            <div class="card-footer">
                @can('update', $classroom)<a href="{{ route('classrooms.edit', $classroom) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Sửa</a>@endcan
                <a href="{{ route('classrooms.index') }}" class="btn btn-secondary btn-sm">Quay lại</a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Học sinh ({{ $classroom->students->count() }})</h3>
                @can('create', App\Models\Student::class)
                <div class="card-tools"><a href="{{ route('students.create', ['classroom_id' => $classroom->id]) }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Thêm</a></div>
                @endcan
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Mã</th><th>Tên</th><th>Giới tính</th><th>Trạng thái</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($classroom->students as $s)
                        <tr>
                            <td>{{ $s->student_code }}</td>
                            <td>{{ $s->name }}</td>
                            <td>{{ \App\Constants\GenderConstant::label($s->gender ?? '') }}</td>
                            <td><span class="badge badge-{{ \App\Constants\StudentStatusConstant::badge($s->status) }}">{{ \App\Constants\StudentStatusConstant::label($s->status) }}</span></td>
                            <td class="text-right">
                                @if ($s->status === \App\Constants\StudentStatusConstant::PENDING)
                                    @can('approve', $s)
                                        <form action="{{ route('students.approve', $s) }}" method="POST" class="d-inline">@csrf
                                            <button class="btn btn-xs btn-success"><i class="fas fa-check"></i></button>
                                        </form>
                                    @endcan
                                @endif
                                <a href="{{ route('students.show', $s) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted p-3">Chưa có học sinh</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop
@include('partials.toastr')
