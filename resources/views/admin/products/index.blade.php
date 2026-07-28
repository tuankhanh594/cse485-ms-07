<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách Sản phẩm</title>
</head>
<body>
    <h1>Danh sách Sản phẩm</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
        </tr>
        @foreach($products as $product)
        <tr>
            <td>{{ $product['id'] }}</td>
            <td>{{ $product['name'] }}</td>
            <td>{{ number_format($product['price']) }} VNĐ</td>
        </tr>
        @endforeach
    </table>
    <br>
    <a href="{{ route('admin.dashboard') }}">Quay lại Dashboard</a>
</body>
</html>