@extends('layouts.admin')

@section('title', 'Sản phẩm')
@section('page_heading', 'Quản lý Sản phẩm')

@section('content')
    <div class="card">
        <a href="{{ route('admin.products.create') }}" class="btn">Thêm mới</a>
        
        <!-- fake data P07; thay Eloquent P09–11 -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>iPhone 15 Pro Max</td>
                    <td>Điện thoại</td>
                    <td>30,000,000 VNĐ</td>
                    <td>Sửa | Xóa</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>MacBook Pro M3</td>
                    <td>Laptop</td>
                    <td>40,000,000 VNĐ</td>
                    <td>Sửa | Xóa</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection