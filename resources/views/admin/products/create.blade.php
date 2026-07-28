@extends('layouts.admin')

@section('title', 'Thêm mới')
@section('page_heading', 'Thêm mới bản ghi')

@section('content')
    <div class="card">
        <p>Trang này đang là placeholder. Form tạo mới với @csrf sẽ được hoàn thiện ở Buổi 11.</p>
        <a href="{{ url()->previous() }}" class="btn">Quay lại</a>
    </div>
@endsection