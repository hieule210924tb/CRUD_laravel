@extends('adminlte::page')

@section('title', config('app.name'))

@section('content_header')
    <h1>@yield('page_title', 'Dashboard')</h1>
@stop

@section('content')
    @yield('main')
@stop

@include('partials.toastr')
