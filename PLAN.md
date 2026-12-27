# Lộ trình học Modern PHP 8.3+ & Laravel (từ nền tảng Node.js)

> **Mục tiêu:** Mở rộng stack từ Node.js sang **Modern PHP 8.3+ & Laravel** thông qua mini-project thực tế (**URL Shortener + Click Analytics API**), tập trung vào mô hình tư duy, đọc/hiểu code, debug và kiến trúc thay vì học thuộc cú pháp.

---

## 1. Bảng đối chiếu nhanh: Node.js ↔ PHP 8.x

| Khái niệm | Node.js / TypeScript | PHP 8.x |
|---|---|---|
| **Mô hình chạy** | 1 process, event loop, in-memory sống xuyên suốt | **Shared-nothing** (PHP-FPM): mỗi request khởi tạo mới, chạy xong hủy sạch RAM *(trừ khi dùng Octane/Swoole/FrankenPHP)* |
| **I/O & Bất đồng bộ** | Non-blocking (`async/await`) | Blocking/đồng bộ theo từng worker; việc nặng đẩy ra **Queue** (Redis/Horizon) |
| **Package manager** | `npm` / `pnpm` (`package.json`) | **Composer** (`composer.json`) |
| **Module / Import** | ES Modules (`import ... from`) | **Namespace + PSR-4 autoload** (`use App\Services\LinkService;`) |
| **Type system** | TypeScript (compile-time) | Type hints (runtime) + `declare(strict_types=1);` + **PHPStan/Larastan** (static check như TS) |
| **Cấu trúc dữ liệu** | `Array` và `Object`/`Map` tách biệt | **`array`** kiêm cả List (`[1, 2]`) lẫn Map (`['id' => 1]`) |
| **Framework phổ biến** | Express / NestJS | **Laravel** (batteries-included) hoặc **Symfony** (enterprise) |

---

## 2. 5 cái bẫy dev Node.js cần tránh khi sang PHP

- [ ] **Không học nhầm PHP cũ:** Bỏ qua tài liệu PHP 5/7, `mysql_*`, code trộn lẫn HTML. Chỉ dùng **PHP 8.2/8.3+** (`readonly`, `enum`, union types, `match`, constructor property promotion).
- [ ] **Luôn bật `declare(strict_types=1);`:** Thiếu dòng này ở đầu file thì PHP tự ép kiểu ngầm (`"123"` → `123`), rất dễ sinh bug khó tìm.
- [ ] **Không nhầm toán tử:**
  - Nối chuỗi là `.` (không phải `+`)
  - Truy cập thuộc tính/method object là `->` (không phải `.`)
  - Key-value trong array là `=>`, static là `::`
  - Luôn dùng `===` / `!==` (tránh `==`)
- [ ] **Không lưu state chung trong biến `static`/global:** Với PHP-FPM, hết 1 request là mất sạch RAM. Muốn chia sẻ state/cache giữa các request phải dùng **Redis / DB / Session**.
- [ ] **Luôn bật Static Analysis:** Cài **PHPStan** (hoặc **Larastan** cho Laravel) ngay từ ngày đầu để có trải nghiệm kiểm tra type chặt chẽ giống TypeScript.

---

## 3. Cài đặt môi trường (macOS)

Chọn **1 trong 2** cách:

- [ ] **Cách 1 — Nhanh nhất (Khuyên dùng):** Cài [Laravel Herd](https://herd.laravel.com) (tích hợp sẵn PHP 8.3/8.4, Composer, Laravel CLI, Nginx).
- [ ] **Cách 2 — Homebrew CLI:**
  ```bash
  brew install php composer
  ```
- [ ] Kiểm tra phiên bản trong terminal:
  ```bash
  php -v && composer -V
  ```
- [ ] Database: Dùng sẵn **SQLite** cho gọn nhẹ (chưa cần cài MySQL/PostgreSQL ngay).

---

## 4. Mini-Project: URL Shortener + Click Analytics API

### 4.1 Schema dữ liệu

- **`links`**: `id`, `user_id` *(Chặng 2)*, `code` (unique, 6–8 ký tự), `original_url`, `expires_at` (nullable), `is_active`, `created_at`, `updated_at`
- **`link_clicks`**: `id`, `link_id`, `ip_hash`, `user_agent`, `referer`, `clicked_at`

### 4.2 API Endpoints

- `POST /api/auth/register` — đăng ký tài khoản *(Chặng 2)*
- `POST /api/auth/login` — đăng nhập, trả token Sanctum *(Chặng 2)*
- `POST /api/links` — tạo link rút gọn (hỗ trợ tùy chọn `custom_code`, `expires_at`)
- `GET /api/links` — danh sách link của user (phân trang + tổng click, **không N+1**)
- `GET /api/links/{code}/stats` — tổng click, click theo ngày, top referer
- `DELETE /api/links/{code}` — xóa/vô hiệu hóa (chỉ chủ sở hữu)
- `GET /{code}` — redirect `302` (`404` nếu không tồn tại, `410 Gone` nếu hết hạn/vô hiệu hóa)

---

### 4.3 Chặng 1: PHP 8.x thuần + Composer + SQLite *(2–3 ngày — tắt AI autocomplete)*

> **Mục tiêu:** Quen tay `strict_types`, OOP, PSR-4 autoload, PDO và vòng đời request–response trước khi vào framework.

- [ ] **M1.1 — Setup nền tảng**
  - [ ] Tạo `composer.json` với PSR-4 autoload (`App\` → `src/`).
  - [ ] Cài `phpstan/phpstan` và chạy check ngay từ đầu.
  - [ ] Đảm bảo mọi file PHP đều có `declare(strict_types=1);` ở đầu file.
- [ ] **M1.2 — Xây Core**
  - [ ] Viết class `Database` dùng **PDO + SQLite + prepared statements**.
  - [ ] Viết `ShortCodeGenerator` sinh mã ngắn an toàn, tránh ký tự dễ nhầm.
  - [ ] Viết `LinkRepository` cho thao tác lưu/tìm link.
  - [ ] Viết `Router` tối giản (~30 dòng) trong `public/index.php`.
- [ ] **M1.3 — Triển khai 2 endpoint đầu tiên**
  - [ ] `POST /links` — validate URL, tạo mã ngắn, lưu SQLite, trả JSON `201`.
  - [ ] `GET /{code}` — tìm link và redirect `302` (`404` nếu không có, `410` nếu hết hạn).
  - [ ] Chạy thử bằng built-in server của PHP:
    ```bash
    php -S localhost:8000 -t public
    ```
- [ ] **M1.4 — AI Review Checklist** *(sau khi code tự chạy được)*
  - [ ] Code đã đúng chất PHP 8.x (idiomatic), không mang thói quen JS/Node?
  - [ ] Mọi query đều dùng prepared statements (không SQL injection)?
  - [ ] Đã validate URL và chặn scheme nguy hiểm (`javascript:`, `data:`)?
  - [ ] Đã xử lý trường hợp trùng `code` (unique constraint / retry)?
  - [ ] Đã chạy PHPStan không còn lỗi?

---

### 4.4 Chặng 2: Laravel + Larastan + Pest *(1–2 tuần)*

> **Mục tiêu:** Nắm convention Laravel, tư duy **Queue-first**, tối ưu Eloquent (tránh N+1), viết test bằng Pest và chạy thử theo mô hình production.

- [ ] **M2.1 — Guardrails ngay từ ngày 1**
  - [ ] Khởi tạo project Laravel với SQLite.
  - [ ] Cài **Larastan** (static analysis), **Laravel Pint** (formatter), **Pest** (testing).
  - [ ] Bật `Model::preventLazyLoading()` ở môi trường local để tự phát hiện sớm lỗi N+1 query.
- [ ] **M2.2 — Auth & CRUD chuẩn Laravel**
  - [ ] Tích hợp **Laravel Sanctum** cho `POST /api/auth/register` & `POST /api/auth/login`.
  - [ ] Tạo migrations & Eloquent models (`Link`, `LinkClick`) kèm relationships.
  - [ ] Tách validation bằng `CreateLinkRequest` (`FormRequest`).
  - [ ] Format JSON output bằng `LinkResource` (`API Resource`).
  - [ ] Phân quyền bằng `LinkPolicy` (chỉ chủ sở hữu mới sửa/xóa/xem thống kê).
- [ ] **M2.3 — Redirect nhanh + Cache + Queue**
  - [ ] Cache ánh xạ `code → link` khi redirect `GET /{code}`.
  - [ ] Giữ HTTP redirect cực nhanh: đẩy việc ghi log vào `link_clicks` sang Background **Job `RecordLinkClick`**.
  - [ ] Chạy worker và kiểm chứng:
    ```bash
    php artisan queue:work
    ```
- [ ] **M2.4 — Analytics, Rate Limit & Scheduler**
  - [ ] Tối ưu `GET /api/links` bằng `withCount('clicks')` (không N+1).
  - [ ] Tối ưu `GET /api/links/{code}/stats` bằng query aggregate (`GROUP BY` theo ngày, top referer).
  - [ ] Gắn middleware `throttle` cho `POST /api/links` để chống spam.
  - [ ] Viết Artisan Command + **Scheduler** tự động vô hiệu hóa link đã hết hạn mỗi đêm.
- [ ] **M2.5 — Testing & Production Setup**
  - [ ] Viết Feature Test bằng **Pest**:
    - [ ] Redirect `302`, không tồn tại `404`, hết hạn `410`.
    - [ ] Phân quyền `LinkPolicy` trả `403` khi user khác truy cập/xóa.
    - [ ] Kiểm chứng dispatch job bằng `Queue::fake()`.
  - [ ] Đóng gói `docker-compose` gồm **Nginx + PHP-FPM** (hoặc thử **FrankenPHP**) để hiểu khác biệt so với `node index.js`.

---

## 5. Nguyên tắc học hiệu quả cùng AI

- [ ] **Giai đoạn đầu (Chặng 1):** Tắt AI autocomplete, tự viết, tự đọc lỗi compiler/runtime, tự tra docs trước khi hỏi.
- [ ] **Không commit dòng code nào bạn không giải thích được** nó đang làm gì và vì sao viết như vậy.
- [ ] **Dùng AI như senior reviewer:** Đưa code đã chạy xong và hỏi *"chỗ nào chưa idiomatic PHP, có bug biên hoặc vấn đề hiệu năng/bảo mật nào không?"* thay vì bảo AI viết hộ.
- [ ] **Hỏi theo kiểu trade-off:** Ví dụ *"Giữa Action class và Service class trong Laravel, khi nào nên chọn cái nào?"* — không dán code Node.js bảo convert thẳng.
- [ ] **Luyện tìm bug thực tế:** Nhờ AI sinh 1 controller có sẵn lỗi (N+1 query, mass assignment, race condition không có `lockForUpdate()`) để tự phát hiện và sửa.

---

## 6. Tài nguyên chuẩn

- [PHP: The Right Way](https://phptherightway.com) — chuẩn mực PHP hiện đại, tránh thói quen cũ.
- [Laracasts](https://laracasts.com) — series *PHP For Beginners* và *30 Days to Learn Laravel*.
- [Laravel Documentation](https://laravel.com/docs) — tài liệu chính thức rõ ràng, có ví dụ chuẩn.
- [PHPStan](https://phpstan.org) / [Larastan](https://github.com/larastan/larastan) — static analysis tương đương TypeScript cho PHP/Laravel.
- [Pest](https://pestphp.com) — framework test cú pháp gọn, rất gần với Jest/Vitest.
