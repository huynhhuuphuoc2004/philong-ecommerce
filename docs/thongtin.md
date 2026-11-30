## 1. Tổng quan dự án
- **Tên dự án:** Philong Ecommerce (tên mặc định trong biến `APP_NAME` là Laravel)
- **Mục đích/chức năng chính:** Trang web thương mại điện tử chuyên cung cấp thiết bị công nghệ, linh kiện PC (PC, màn hình, bàn phím, chuột, tai nghe...). Cho phép người dùng xem sản phẩm, thêm vào giỏ hàng, đặt hàng, thanh toán (COD/VNPay) và quản lý đơn hàng. Quản trị viên có thể quản lý sản phẩm, danh mục, đơn hàng, liên hệ và người dùng.
- **Loại kiến trúc:** Monolithic (Kiến trúc đơn khối).
- **Pattern áp dụng:** MVC (Model-View-Controller) - chuẩn của framework Laravel.

## 2. Công nghệ sử dụng
| Lớp công nghệ | Tên công nghệ | Phiên bản | Ghi chú |
| --- | --- | --- | --- |
| Ngôn ngữ Backend | PHP | `^8.3` | Môi trường chạy backend |
| Framework Backend | Laravel | `^13.8` | Framework chính của dự án |
| Cơ sở dữ liệu | MySQL | `philong-ecommerce` | Dựa theo cấu hình thực tế trong tệp `.env` (DB_CONNECTION=mysql) |
| ORM / Truy vấn | Eloquent ORM | Tích hợp | Công cụ ánh xạ dữ liệu (ORM) mặc định của Laravel |
| Template Engine | Blade | Tích hợp | Trình tạo template của Laravel |
| CSS Framework | Tailwind CSS | `^4.0.0` | Framework CSS utility-first |
| JS Framework/Library | Alpine.js | `^3.4.2` | Thư viện JS nhỏ gọn cho tương tác UI |
| Build tool | Vite | `^8.0.0` | Công cụ đóng gói và build frontend |

**Các package quan trọng khác (trong composer.json & package.json):**
- **`laravel/socialite` (`^5.28`):** Cung cấp giải pháp đăng nhập bằng mạng xã hội (được dùng để đăng nhập bằng Google).
- **`laravel/breeze` (`^2.4`):** Cung cấp các tính năng xác thực cơ bản (scaffolding cho đăng nhập, đăng ký, quên mật khẩu).
- **`laravel-vite-plugin` (`^3.1`):** Plugin tích hợp Vite với Laravel.
- **`autoprefixer` (`^10.4.2`), `postcss` (`^8.4.31`):** Công cụ xử lý và tự động thêm tiền tố cho CSS.

## 3. Cấu trúc thư mục dự án
```
philong-ecommerce/
├── app/                  # Chứa toàn bộ mã nguồn PHP logic của ứng dụng (Controllers, Models, Middleware...)
├── bootstrap/            # Chứa các file khởi động framework (app.php, providers.php)
├── config/               # Chứa các file thiết lập cấu hình của dự án
├── database/             # Chứa các file định nghĩa CSDL (migrations), factories và seeders
├── docs/                 # Chứa tài liệu liên quan đến dự án (ghi chú, thiết kế...)
├── public/               # Thư mục gốc web, chứa file index.php và các tài nguyên tĩnh (css, js, hình ảnh) đã biên dịch
├── resources/            # Chứa các file views (Blade), file CSS/JS gốc chưa biên dịch
├── routes/               # Chứa các file định nghĩa đường dẫn (web.php, console.php...)
├── storage/              # Chứa các file cache, logs, và file upload của người dùng
└── tests/                # Chứa các file kịch bản kiểm thử (automated tests)
```

## 4. Cơ sở dữ liệu
*Lưu ý: Thông tin được trích xuất trực tiếp từ các file trong thư mục `database/migrations/`.*

### Danh sách các bảng và chi tiết:

| Tên bảng | Tên cột | Kiểu dữ liệu | Khóa (PK/FK) | Ghi chú |
| --- | --- | --- | --- | --- |
| **users** | id | BigInt | PK | |
| | name | String | | |
| | email | String | | Unique |
| | email_verified_at | Timestamp | | Nullable |
| | password | String | | Nullable |
| | role | String | | Default: 'customer' |
| | google_id | String | | Nullable |
| | remember_token | String | | |
| | created_at, updated_at | Timestamp | | |
| **password_reset_tokens** | email | String | PK | |
| | token | String | | |
| | created_at | Timestamp | | Nullable |
| **sessions** | id | String | PK | |
| | user_id | BigInt | FK -> users.id | Nullable, Index |
| | ip_address | String | | Nullable |
| | user_agent | Text | | Nullable |
| | payload | LongText | | |
| | last_activity | Integer | | Index |
| **categories** | id | BigInt | PK | |
| | name | String | | |
| | slug | String | | Unique |
| | parent_id | BigInt | FK -> categories.id | Nullable |
| | description | Text | | Nullable |
| | image | String | | Nullable |
| | created_at, updated_at | Timestamp | | |
| **products** | id | BigInt | PK | |
| | category_id | BigInt | FK -> categories.id| |
| | name | String | | |
| | slug | String | | Unique |
| | sku | String | | Unique, Nullable |
| | description | Text | | Nullable |
| | content | LongText | | Nullable |
| | price | Decimal(15,2) | | |
| | sale_price | Decimal(15,2) | | Nullable |
| | stock | Integer | | Default: 0 |
| | is_active | Boolean | | Default: true |
| | featured | Boolean | | Default: false |
| | image | String | | Nullable |
| | created_at, updated_at | Timestamp | | |
| **attributes** | id | BigInt | PK | |
| | name | String | | |
| | slug | String | | Unique |
| | created_at, updated_at | Timestamp | | |
| **product_images** | id | BigInt | PK | |
| | product_id | BigInt | FK -> products.id | |
| | image_path | String | | |
| | sort_order | Integer | | Default: 0 |
| | created_at, updated_at | Timestamp | | |
| **attribute_values** | id | BigInt | PK | |
| | attribute_id | BigInt | FK -> attributes.id| |
| | value | String | | |
| | created_at, updated_at | Timestamp | | |
| **product_attribute_values** | id | BigInt | PK | |
| | product_id | BigInt | FK -> products.id | |
| | attribute_id | BigInt | FK -> attributes.id| |
| | attribute_value_id | BigInt | FK -> attribute_values.id | |
| | created_at, updated_at | Timestamp | | |
| **orders** | id | BigInt | PK | |
| | user_id | BigInt | FK -> users.id | Nullable |
| | order_number | String | | Unique |
| | total_amount | Decimal(15,2) | | |
| | status | String | | pending, processing... |
| | payment_method | String | | cod, bank_transfer |
| | payment_status | String | | unpaid, paid |
| | shipping_address | Text | | |
| | shipping_fee | Decimal(15,2) | | Default: 0 |
| | notes | Text | | Nullable |
| | created_at, updated_at | Timestamp | | |
| **product_variants** | id | BigInt | PK | |
| | product_id | BigInt | FK -> products.id | |
| | name | String | | |
| | sku | String | | Unique, Nullable |
| | price | Decimal(15,2) | | Nullable |
| | stock | Integer | | Default: 0 |
| | created_at, updated_at | Timestamp | | |
| **order_items** | id | BigInt | PK | |
| | order_id | BigInt | FK -> orders.id | |
| | product_id | BigInt | FK -> products.id | |
| | product_variant_id | BigInt | FK -> product_variants.id | Nullable |
| | quantity | Integer | | |
| | price | Decimal(15,2) | | |
| | created_at, updated_at | Timestamp | | |
| **attribute_category**| id | BigInt | PK | |
| | attribute_id | BigInt | FK -> attributes.id| Unique Pair |
| | category_id | BigInt | FK -> categories.id| Unique Pair |
| | created_at, updated_at | Timestamp | | |
| **contacts** | id | BigInt | PK | |
| | name | String | | |
| | email | String | | |
| | phone | String | | Nullable |
| | subject | String | | Nullable |
| | message | Text | | |
| | status | Enum | | unread, read, replied |
| | created_at, updated_at | Timestamp | | |
| **banners** | id | BigInt | PK | |
| | main_image_url | String | | Nullable |
| | main_link | String | | Nullable |
| | sub_image_1_url, sub_link_1 | String | | Nullable |
| | sub_image_2_url, sub_link_2 | String | | Nullable |
| | sub_image_3_url, sub_link_3 | String | | Nullable |
| | bottom_image_url, bottom_link | String | | Nullable |
| | created_at, updated_at | Timestamp | | |

**Mối quan hệ giữa các bảng:**
- **1-N:** `categories` -> `categories` (parent_id)
- **1-N:** `categories` -> `products`
- **1-N:** `products` -> `product_images`
- **1-N:** `products` -> `product_variants`
- **1-N:** `attributes` -> `attribute_values`
- **1-N:** `users` -> `orders`
- **1-N:** `orders` -> `order_items`
- **1-N:** `products` -> `order_items`
- **1-N:** `product_variants` -> `order_items`
- **N-N:** `products` và `attribute_values` (thông qua bảng trung gian `product_attribute_values`)
- **N-N:** `categories` và `attributes` (thông qua bảng trung gian `attribute_category`)

## 5. Danh sách route/API chính
*Các route chính trích từ `routes/web.php`*

| Method | Route | Controller@method | Middleware | Mô tả chức năng |
| --- | --- | --- | --- | --- |
| **Nhóm Công Khai** | | | | |
| GET | `/` | `ShopController@index` | | Trang chủ |
| GET | `/san-pham` | `ShopController@products` | | Danh sách sản phẩm |
| GET | `/san-pham/{slug}` | `ShopController@show` | | Chi tiết sản phẩm |
| GET | `/lien-he` | `ShopController@contact` | | Xem trang liên hệ |
| GET | `/chinh-sach-*` | `(View Route)` | | Các trang chính sách |
| GET | `/gio-hang` | `CartController@index` | | Xem giỏ hàng |
| POST | `/gio-hang/them` | `CartController@add` | | Thêm vào giỏ hàng |
| PATCH | `/gio-hang/cap-nhat/{key}`| `CartController@update` | | Cập nhật giỏ hàng |
| DELETE | `/gio-hang/xoa/{key}` | `CartController@remove` | | Xóa khỏi giỏ hàng |
| GET | `/auth/google` | `SocialiteController@redirectToGoogle` | | Chuyển hướng login Google |
| GET | `/auth/google/callback` | `SocialiteController@handleGoogleCallback`| | Xử lý callback từ Google |
| **Nhóm Yêu Cầu Đăng Nhập** | | | | |
| GET | `/thanh-toan` | `CheckoutController@index` | `auth` | Trang thanh toán |
| POST | `/thanh-toan` | `CheckoutController@store` | `auth` | Đặt hàng |
| GET | `/thanh-toan/thanh-cong/{order}` | `CheckoutController@success`| `auth` | Trang thành công |
| GET | `/thanh-toan/vnpay-retry/{order}`| `CheckoutController@vnpayRetry` | `auth` | Thử lại thanh toán VNPay |
| GET | `/profile` | `ProfileController@edit` | `auth` | Trang thông tin tài khoản |
| GET | `/don-hang/{order_number}`| `ShopController@orderShow` | `auth` | Xem chi tiết đơn hàng cá nhân|
| **Nhóm Yêu Cầu Quản Trị** | | | | |
| GET | `/admin` | `Admin\DashboardController@index` | `auth, verified, admin` | Bảng điều khiển Admin |
| GET | `/admin/revenue` | `Admin\DashboardController@revenue` | `auth, verified, admin` | Thống kê doanh thu |
| BREAD | `/admin/categories` | `Admin\CategoryController` | `auth, verified, admin` | Quản lý danh mục |
| BREAD | `/admin/products` | `Admin\ProductController` | `auth, verified, admin` | Quản lý sản phẩm |
| BREAD | `/admin/orders` | `Admin\OrderController` | `auth, verified, admin` | Quản lý đơn hàng |
| BREAD | `/admin/users` | `Admin\UserController` | `auth, verified, admin` | Quản lý người dùng |
| BREAD | `/admin/attributes` | `Admin\AttributeController` | `auth, verified, admin` | Quản lý thuộc tính |
| GET/POST| `/admin/banners` | `Admin\BannerController` | `auth, verified, admin` | Quản lý Banners |

*(BREAD: Browse, Read, Edit, Add, Delete qua Resource Controller)*

## 6. Các chức năng chính đã triển khai
- **ShopController:** Xử lý hiển thị frontend (Trang chủ, chi tiết sản phẩm, danh sách sản phẩm theo danh mục/từ khóa, xem chi tiết đơn hàng của người dùng, gửi liên hệ).
- **CartController:** Quản lý giỏ hàng dựa trên session (thêm sản phẩm, cập nhật số lượng, xóa sản phẩm).
- **CheckoutController:** Xử lý nghiệp vụ thanh toán, lưu thông tin đơn hàng, tích hợp cổng thanh toán VNPay.
- **SocialiteController:** Cung cấp chức năng đăng nhập một chạm qua tài khoản Google.
- **ProfileController:** Xem, cập nhật thông tin cá nhân và xóa tài khoản của người dùng.
- **Admin\*** (Dashboard, Category, Product, Order, User, Banner, Contact...): Các module quản trị dữ liệu CRUD dành cho vai trò `admin`, bao gồm thống kê, quản lý hàng hóa, duyệt đơn hàng và thiết lập giao diện (Banner).

## 7. Tích hợp dịch vụ bên thứ ba
- **Đăng nhập Google (OAuth 2.0):** Tích hợp thông qua package `laravel/socialite`. Được gọi ở `SocialiteController` và định nghĩa cấu hình tại `config/services.php` (client_id và secret lấy từ note).
- **Thanh toán VNPay:** Tích hợp qua gateway của VNPay, gọi ở `CheckoutController` (xử lý ở các route `checkout.store` và `checkout.vnpay_retry`). Cấu hình có thể nằm trong `config/services.php` hoặc env.

## 8. Xác thực và phân quyền
- **Cơ chế đăng nhập:** Đang sử dụng cơ chế `Session` mặc định của Laravel phối hợp với Laravel Breeze. 
- **Danh sách Middleware:**
  - `auth`: Chặn các route yêu cầu phải đăng nhập (thanh toán, quản lý profile, lịch sử đơn hàng).
  - `admin`: Phân quyền dựa trên cột `role` trong bảng `users`. Áp dụng cho toàn bộ các route có prefix `/admin`.
  - `verified`: Yêu cầu xác thực email (áp dụng cho nhóm route `/admin`).

## 9. Biến môi trường cần thiết
*Các biến quan trọng trích xuất từ file `.env` thực tế của dự án:*
- `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`: Các biến cấu hình định danh, môi trường và bật tắt chế độ debug của ứng dụng.
- `DB_CONNECTION`: Xác định loại cơ sở dữ liệu được sử dụng (hiện đang dùng `mysql`, database `philong-ecommerce`).
- `SESSION_DRIVER`, `CACHE_STORE`: Lưu trữ session và cache (hiện đang dùng `database`).
- `VNPAY_*`: Cấu hình cho cổng thanh toán VNPay Sandbox.
- `GOOGLE_*`: Cấu hình cho đăng nhập bằng Google (Socialite).

## 10. Hướng dẫn cài đặt và chạy dự án
*Quy trình cài đặt tiêu chuẩn đối với dự án dựa trên thư viện có trong `composer.json` và `package.json`:*
1. **Cài đặt thư viện Backend:** Chạy lệnh `composer install` để cài đặt các package PHP (Laravel, Socialite, Breeze...).
2. **Cài đặt thư viện Frontend:** Chạy lệnh `npm install` để tải các module Node (Tailwind, Alpine, Vite...).
3. **Cấu hình môi trường:** Copy file `.env.example` thành `.env` bằng lệnh: `cp .env.example .env` (hoặc `copy .env.example .env` trên Windows). Cập nhật thông tin DB, Google Client ID vào tệp `.env`.
4. **Tạo App Key:** Chạy lệnh `php artisan key:generate` để tạo mã bảo mật cho phiên làm việc.
5. **Chạy Migration:** Chạy lệnh `php artisan migrate` để tạo và cấu hình cơ sở dữ liệu SQLite (hoặc DB khác nếu cấu hình lại).
6. **Biên dịch Frontend:** Chạy lệnh `npm run build` (hoặc `npm run dev` trong lúc phát triển).
7. **Khởi chạy Server:** Chạy lệnh `php artisan serve` để khởi động ứng dụng trên `http://localhost:8000`.
