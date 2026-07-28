# Laravel Request Lifecycle

1. **Entry Point (`public/index.php`)**: Nhận tất cả request từ web server.
2. **HTTP Kernel**: Khởi động các Service Providers, Middleware chung.
3. **Router (`routes/web.php`)**: Kiểm tra URL và chuyển request đến đúng Controller.
4. **Controller**: Xử lý logic nghiệp vụ và trả về View.
5. **View (Blade Engine)**: Biên dịch file HTML/Blade thành response hoàn chỉnh để trả về browser.