@extends('adminlte::auth.login')

@section('title', 'Đăng nhập')

@section('auth_body')
    @parent
    @include('partials.toastr')
@endsection
