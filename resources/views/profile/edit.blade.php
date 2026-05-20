@extends('adminlte::page')

@section('title', 'Hồ sơ')

@section('content_header')
    <h1>Hồ sơ cá nhân</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Thông tin tài khoản</h3></div>
            <div class="card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-warning">
            <div class="card-header"><h3 class="card-title">Đổi mật khẩu</h3></div>
            <div class="card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>
        <div class="card card-danger">
            <div class="card-header"><h3 class="card-title">Xóa tài khoản</h3></div>
            <div class="card-body">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@stop

@include('partials.toastr')
