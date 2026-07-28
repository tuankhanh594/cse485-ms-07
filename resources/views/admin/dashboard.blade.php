@extends('layouts.admin')

@section('title', 'Tổng quan')
@section('page_heading', 'Tổng quan (Dashboard)')

@section('content')
    <div class="card">
        <h1>Chào mừng đến Admin Dashboard</h1>
        <p>Đây là layout master bằng Blade (@extends / @section / @yield).</p>
        <br>
        <a href="/admin/flash-demo" class="btn">Chạy thử Flash Demo</a>
    </div>
@endsection