ERD Image:
<img width="685" height="542" alt="image" src="https://github.com/user-attachments/assets/6963fb29-c3b9-419a-8e99-0c5126f3f207" />

Data mẫu: 
- User: admin, manager, staff
- Role: ADMIN, MANAGER, STAFF,.. (các quyền khác có thể tự định nghĩa thêm. ví dụ STAFF_DENY,...)
- Permission: Quyền hạn trực tiếp cho role, có trường active để cho phép áp dụng hoặc không áp dụng permission cho role đó

Logic phân quyền chính:
Admin:
- Toàn quyền hệ thống:
  + Xem toàn bộ thông tin trên hệ thống
  + Tạo các role kèm permission cho role đó (Thêm, xóa các permission cho role)
  + Khởi tạo các permission mới
Manager:
- Chỉ được phép quản lý user Staff thuộc bộ phận mình quản lý:
  + Quản lý thông tin user thuộc bộ phận
  + Thay đổi quyền hạn(chỉ cho phép active, no active permission của role đã được admin định nghĩa - Không thêm/sửa/xóa permission của role)
Staff:
- Quyền hạn thấp nhất _ không có quyền truy cập vào admin (Truy cập được nếu được admin cấp permission "ADMIN_PANEL_ACCESS")
  + Xem các thông tin unit mà mình làm việc(bị chặn xem nếu manager/admin giới hạn permission)
 
Các kiến thức nắm được: 
- Tổ chức code theo mô hình MVC, cấu trúc thư mục dự án 
- Tìm hiểu và áp dụng được policy, middleware, traits, formRequest, config provider...
- Các cú pháp thao tác php và html

Các nội dung cần bổ sung:
- Cải thiện cú pháp và tổ chức code
