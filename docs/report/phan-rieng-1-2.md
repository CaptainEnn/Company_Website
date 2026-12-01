# ShopZone — Công việc riêng #1 và #2

## Phạm vi
- #1: Trang chủ, Liên hệ; quản lý nội dung, logo, banner, thông tin liên hệ, ảnh; xem, tìm kiếm, lọc, phân trang, đánh dấu unread/read/replied và xóa liên hệ.
- #2: Giới thiệu, Hỏi/đáp; chỉnh sửa tiêu đề, nội dung, ảnh, mô tả SEO; xem, thêm, sửa, xóa, tìm kiếm, phân trang FAQ, thay đổi thứ tự và hiển thị/ẩn.
- Dùng MVC PHP thuần, PDO, các bảng site_settings, contacts, pages, faqs hiện có; đọc sản phẩm đang active từ bảng products cho trang chủ. Không sửa schema hoặc chức năng #3/#4.

## Cài đặt và tích hợp
1. Giữ nguyên CSDL đang dùng. Nếu cài mới, làm theo README: import 001–006 và seed.sql. Nếu đã có đủ bảng, không import lại migration 006.
2. Import thêm `database/shop-pages-demo.sql` bằng phpMyAdmin (chọn CSDL company_web hoặc sửa USE nếu dùng tên khác). Script bổ sung nội dung mẫu, FAQ và đổi tên mặc định Company Website thành ShopZone; không xóa bản ghi. Không phải chạy mỗi lần mở website.
3. Bảo đảm Apache có quyền ghi `public/uploads/site/`, PHP bật pdo_mysql, fileinfo. Logo, banner và ảnh của từng trang upload tại admin; ảnh minh họa SVG có sẵn là tài nguyên nội bộ, không phải ảnh upload.
4. Đăng nhập bằng tài khoản quản trị đã tạo từ phần chung. Mở `/admin/site` để chỉnh thông tin liên hệ thực tế (email mẫu, điện thoại, địa chỉ, giờ làm việc), logo và ảnh. Không dùng thông tin mẫu như thông tin chính thức.
5. Frontend tiếng Anh, theo ảnh tham chiếu; màu nền #1b1f20, hero #263645, accent #70dfc7, nút #21836f. CSS chỉ áp dụng khi controller truyền biến `$shop`, tránh thay đổi giao diện phần chung và #3/#4. Admin dùng layout TailAdmin có sẵn.

## URL
| Public | Admin |
|---|---|
| `/` | `/admin/site` |
| `/contact` | `/admin/contacts`, `/admin/contacts/{id}` |
| `/about` | `/admin/about` |
| `/faq` | `/admin/faq`, `/admin/faq/create`, `/admin/faq/{id}`, `/admin/faq/content` |

Các URL được nối sau `http://localhost/company-website/public`. Các link Products và Journal dự kiến `/products`, `/news`, tìm kiếm qua `?q=`. Repo cung cấp chưa có route #3/#4: cần thống nhất với thành viên đó; link có thể 404 trước khi merge. Category cards chuyển từ khóa tên danh mục tới trang sản phẩm, không tự thêm bảng danh mục. Giá minh họa dùng VND; đổi format nếu #3 quy định khác. Để dùng chung branding và CSS dark cho các trang của thành viên #3/#4 có thể truyền `$shop = (new ShopContent())->settings()` vào view dùng layout chung, hoặc thống nhất template với bạn cùng nhóm. Phần đăng nhập/hồ sơ hiện không bị đổi theme.

## Luồng xử lý
- GET route → controller → ShopContent → PDO → view; POST contact kiểm tra CSRF ở Router, validate PHP, hạn chế gửi lặp 10 giây/session, INSERT contacts (unread), flash và redirect.
- Admin middleware requireAdmin của phần chung bảo vệ mọi route quản trị; các thao tác thay đổi dùng POST, CSRF, validate, prepared statements. Xóa có checkbox xác nhận. Trạng thái replied là đánh dấu thủ công sau khi phản hồi qua email, không tích hợp SMTP.
- Nội dung văn bản được escape bằng e(), xuống dòng bằng nl2br(e()). Upload qua Upload::image của repo: kiểm tra MIME thật, dung lượng 2MB, kích thước 4096px, tên ngẫu nhiên, không dùng URL ngoài. File cũ được giữ lại khi đổi ảnh để tránh mất tài nguyên đang được dùng; quản trị viên có thể dọn các file không còn tham chiếu sau khi kiểm tra.
- Pagination dùng Pagination và partial có sẵn, mặc định 10 bản ghi, giữ tham số lọc/tìm kiếm. FAQ public chỉ đọc mục is_visible=1, sắp xếp sort_order/id.

## Kịch bản kiểm thử trên XAMPP
| ID | Thao tác | Kết quả mong đợi |
|---|---|---|
| T01 | Mở Home, Contact, About, FAQ trên desktop và mobile | Giao diện dark, không tràn ngang, điều hướng đúng |
| T02 | Gửi liên hệ hợp lệ với guest và member | Thông báo thành công, bản ghi unread; member có user_id |
| T03 | Email sai, nội dung trống, bỏ CSRF | Client/server từ chối; CSRF trả 403 |
| T04 | Admin lọc unread, xem chi tiết, chuyển read/replied/unread | DB và danh sách cập nhật đúng |
| T05 | Xóa liên hệ có/không xác nhận | Chỉ xóa khi xác nhận hợp lệ |
| T06 | Thay tiêu đề home, số điện thoại, logo và ảnh | Public hiển thị dữ liệu mới |
| T07 | Upload file PHP giả ảnh hoặc >2MB | Bị từ chối, không ghi đường dẫn lỗi |
| T08 | Sửa About và FAQ page content | Public hiển thị nội dung mới |
| T09 | Thêm, sửa, ẩn, hiện, đổi thứ tự, xóa FAQ | Public chỉ hiển thị mục visible đúng thứ tự |
| T10 | Tạo >10 liên hệ hoặc FAQ, tìm kiếm và chuyển trang | Giữ bộ lọc, phân trang đúng |
| T11 | Guest/member truy cập admin hoặc POST trực tiếp | Guest chuyển login, member bị 403, dữ liệu không đổi |
| T12 | Nhập chuỗi `<script>alert(1)</script>` vào văn bản | Hiển thị dạng text, không chạy script |
| T13 | Kiểm tra Chrome/Firefox/Edge, HTML/CSS qua W3C | Ghi lại kết quả thực tế để báo cáo |

## Kiểm thử đã thực hiện trong môi trường tạo bản vá
- PHP CLI 8.4: lint toàn bộ file PHP (bao gồm test smoke).
- `node --check public/assets/js/shop-pages.js`.
- `php tests/shop-pages-smoke.php`: render bốn trang public và bảy trường hợp admin bằng fixture; kiểm tra tài liệu HTML đầy đủ và escape chuỗi thử XSS.
- Chưa chạy MySQL/XAMPP thực tế, chưa thực hiện W3C validator hoặc kiểm thử nhiều trình duyệt. Không coi các kịch bản T01–T13 là đã đạt cho đến khi chạy thực tế.
