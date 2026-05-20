@extends('adminlte::page')
@section('title', 'Thêm bài giảng')
@section('content_header')<h1>Thêm bài giảng</h1>@stop
@section('content')
<form method="POST" action="{{ route('lesson.store') }}" enctype="multipart/form-data">@csrf
 <div class="form-group col-md-4">
        <label>Tên bài học *</label>
        <input name="name" class="form-control" value="{{ old('name') }}" required>
    </div>
    <div class="form-group">
        <label>Mô tả</label>
        <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
    </div> 
    <div class="form-group col-md-4">
        <label>Trạng thái *</label>
        <select name="status" class="form-control" required>
            @foreach(\App\Constants\LessonConstant::LABELS as $key => $label)
                <option     
                    value="{{ $key }}"
                >
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>File bài giảng</label>
        <input type="file" name="file_path" class="form-control" >
    </div>
<div class="card-footer">
    <button class="btn btn-primary"><i class="fas fa-save"></i> Lưu</button>
    <a href="{{ route('lesson.getAll') }}" class="btn btn-secondary">Hủy</a>
</div>
</form>
@stop
@include('partials.toastr')