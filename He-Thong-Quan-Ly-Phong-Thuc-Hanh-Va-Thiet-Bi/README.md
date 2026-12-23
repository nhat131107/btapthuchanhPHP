## 1. Thiết kế giao diện

Hệ thống gồm 5 form chính:

Form đăng nhập.
Form lịch phòng thực hành.
Form đặt phòng.
Form quản lý thiết bị.
Form báo hỏng thiết bị.


## 2. Validation

Tên đăng nhập và mật khẩu không được để trống.
Phòng phải được lựa chọn hợp lệ.
Thời gian kết thúc phải lớn hơn thời gian bắt đầu.
Mục đích đặt phòng không vượt quá 500 ký tự.
Mã thiết bị không được trùng.
Mô tả báo hỏng không vượt quá 500 ký tự.
Hình ảnh báo hỏng chỉ nhận JPG, PNG, tối đa 2MB.
Kiểm tra dữ liệu tại phía server bằng PHP.


## 3. Quy tắc nghiệp vụ

Không cho phép booking đã duyệt trùng thời gian cùng phòng.
Thiết bị hỏng hoặc đang bảo trì không được cho mượn.
Người dùng chỉ được hủy yêu cầu của mình khi chưa bắt đầu.
Chỉ cán bộ Lab được cập nhật kết quả bảo trì.


## 4. Route dự kiến

GET/POST /login
GET /dashboard
GET /rooms/schedule
GET/POST /bookings/create
GET /bookings/my
GET /bookings
POST /bookings/{id}/approve
GET /devices
GET/POST /devices/create
GET/POST /maintenance/report
GET /maintenance/history
GET /api/rooms/availability


## 5. Phân công thành viên

| Thành viên | Công việc |
|---|---|
| Thành viên 1 | Thiết kế giao diện |
| Thành viên 2 | Form đặt phòng và validation |
| Thành viên 3 | Quản lý thiết bị |
| Thành viên 4 | Báo hỏng và bảo trì |
| Thành viên 5 | Route, README và kiểm thử |