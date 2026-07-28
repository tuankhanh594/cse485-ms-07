@extends('layouts.admin')

@section('title', 'Danh mục')
@section('page_heading', 'Quản lý Danh mục')

@section('content')
    <div class="card">
        <a href="{{ route('admin.categories.create') }}" class="btn">Thêm mới</a>
        
        <!-- fake data P07; thay Eloquent P09–11 -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Điện thoại</td>
                    <td>Các dòng smartphone</td>
                    <td>Sửa | Xóa</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Laptop</td>
                    <td>Máy tính xách tay</td>
                    <td>Sửa | Xóa</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection