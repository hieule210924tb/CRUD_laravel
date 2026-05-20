@extends('adminlte::page')
@section('title', 'Bài giảng')
@section('content_header')<h1>Bài giảng</h1>@stop
@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="form-inline">
            <input name="keyword" class="form-control mr-2" placeholder="Tên bài giảng" value="{{ $filters['keyword'] ?? '' }}">
            <select name="status" class="form-control mr-2">
            <option value="">-- Trạng thái --</option>

            @foreach(\App\Constants\LessonConstant::LABELS as $key => $label)
                <option 
                    value="{{ $key }}"
                    {{ ($filters['status'] ?? '') == $key ? 'selected' : '' }}
                >
                    {{ $label }}
                </option>
            @endforeach
        </select>
            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                <a href="{{ route('lesson.create') }}" class="btn btn-success ml-auto"><i class="fas fa-plus"></i> Thêm bài giảng</a>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Tên bài giảng</th><th>Mô tả</th><th>Trạng thái</th><th class="text-right">Thao tác</th></tr></thead>
            <tbody>
            @forelse ($lessons as $lesson)
                <tr>
                    <td>{{ $lesson->id }}</td>
                    <td><strong>{{ $lesson->name }}</strong></td>
                    <td>{{ $lesson->description }}</td>
                    <td>{{ $lesson->status == App\Constants\LessonConstant::LEARNED ? 'Đã dạy' : 'Chưa dạy' }}</td>
                    <td class="text-right">
                        <a href="{{ route('lesson.show', $lesson->id) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> Xem</a>
                        <a href="{{ route('lesson.edit', $lesson->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Sửa</a>
                        <form action="{{ route('lesson.destroy', $lesson->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa bài giảng?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center p-4 text-muted">Không có bài giảng nào</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $lessons->links() }}</div>
</div>
@stop
@include('partials.toastr')
