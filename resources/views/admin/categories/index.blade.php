<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh mục sản phẩm</title>
</head>
<body>
    <h1>Danh sách Danh mục</h1>
    <ul>
        @foreach($categories as $category)
            <li>{{ $category }}</li>
        @endforeach
    </ul>
    <a href="{{ route('admin.dashboard') }}">Quay lại Dashboard</a>
</body>
</html>