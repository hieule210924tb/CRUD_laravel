@extends('adminlte::page')

@section('title', $lesson->name)

@section('content_header')
    <h1>Môn học {{ $lesson->name }}</h1>
@stop

@section('content')

@php
    use Illuminate\Support\Facades\Storage;

    $fileUrl = !empty($lesson->file_path) 
        ? Storage::url($lesson->file_path) 
        : null;

    $extension = !empty($lesson->file_path)
        ? strtolower(pathinfo($lesson->file_path, PATHINFO_EXTENSION))
        : '';
@endphp

<div class="row">

    <!-- Thông tin môn học -->
    <div class="col-md-4">
        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Thông tin môn học</h3>
            </div>

            <div class="card-body">
                <p>
                    <strong>Tên môn học:</strong> 
                    {{ $lesson->name }}
                </p>

                <p>
                    <strong>Mô tả:</strong> 
                    {{ $lesson->description ?? '-' }}
                </p>
            </div>

            <div class="card-body">
                <p><strong>Xem & tải bài giảng:</strong></p>

                @if(!empty($lesson->file_path))

                    <a href="{{ $fileUrl }}"
                       target="_blank"
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-eye"></i> Xem file
                    </a>

                    <a href="{{ $fileUrl }}"
                       download
                       class="btn btn-success btn-sm">
                        <i class="fas fa-download"></i> Tải xuống
                    </a>

                @else
                    <span class="text-muted">
                        <i>Chưa cập nhật file bài giảng</i>
                    </span>
                @endif
            </div>

            <div class="card-footer">
                <a href="{{ route('lesson.getAll') }}"
                   class="btn btn-secondary btn-sm">
                    Quay lại
                </a>
            </div>

        </div>
    </div>

    <!-- Preview file -->
    @if(!empty($lesson->file_path))
    <div class="col-md-8">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Xem trước tài liệu</h3>
            </div>

            <div class="card-body text-center">

                {{-- PDF --}}
                @if($extension == 'pdf')

                    <iframe
                        src="{{ $fileUrl }}"
                        width="100%"
                        height="700px"
                        style="border:1px solid #ddd;">
                    </iframe>

                {{-- Video --}}
                @elseif(in_array($extension, ['mp4', 'webm', 'ogg']))

                    <video width="100%" controls>
                        <source src="{{ $fileUrl }}">
                        Trình duyệt không hỗ trợ video.
                    </video>

                {{-- Ảnh --}}
                @elseif(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))

                    <img src="{{ $fileUrl }}"
                         class="img-fluid rounded shadow">

                {{-- Word / Excel / PowerPoint --}}
                @elseif(in_array($extension, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']))

                    <div class="alert alert-info">
                        Không thể xem trực tiếp loại file này.
                    </div>

                    <a href="{{ $fileUrl }}"
                       target="_blank"
                       class="btn btn-primary">
                        Mở file
                    </a>

                {{-- File khác --}}
                @else

                    <div class="alert alert-warning">
                        Không hỗ trợ xem trước file này.
                    </div>

                    <a href="{{ $fileUrl }}"
                       target="_blank"
                       class="btn btn-primary">
                        Mở file
                    </a>

                @endif

            </div>
        </div>

    </div>
    @endif

</div>

@stop

@include('partials.toastr')