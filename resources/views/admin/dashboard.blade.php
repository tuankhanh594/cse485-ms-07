<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Trang Quản Trị (Dashboard)</h1>
    <ul>
        <li><a href="{{ route('admin.categories.index') }}">Quản lý danh mục</a></li>
        <li><a href="{{ route('admin.products.index') }}">Quản lý sản phẩm</a></li>
        <li><a href="/about">Trang Giới thiệu</a></li>
    </ul>
</body>
</html>