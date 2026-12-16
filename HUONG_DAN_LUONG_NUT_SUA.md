# LUỒNG CHẠY CỦA NÚT SỬA TRONG WEBSITE QLSV

Tài liệu này lần theo **thứ tự chạy thật** của nút Sửa: trang được PHP dựng ra sao, click gọi đoạn JavaScript nào, khi bấm lưu thì request đi tới file nào, PHP cập nhật database ở đâu và trang hiển thị kết quả thế nào.

## 1. Ví dụ chính: Admin sửa hồ sơ sinh viên

Nút Sửa hồ sơ nằm ở trang [`admin/students.php`](admin/students.php). Trong luồng này, click nút **không** gọi PHP ngay. JavaScript mở modal trước. PHP chỉ cập nhật database sau khi bấm **Lưu thay đổi**.

### Giai đoạn A — Tải trang lần đầu (GET)

Khi mở `/admin/students.php`, trình duyệt gửi GET. Server chạy file `students.php` từ đầu:

1. [Dòng 3](admin/students.php#L3) nạp `includes/functions.php`, từ đó có kết nối PDO và các hàm dùng chung.
2. [Dòng 4](admin/students.php#L4) gọi `require_role('admin')`. Người chưa đăng nhập hoặc không phải admin không được thao tác trang này.
3. [Dòng 9](admin/students.php#L9) kiểm tra phương thức request. Lúc mở trang là GET, nên khối xử lý POST bị bỏ qua.
4. [Dòng 137](admin/students.php#L137) bắt đầu câu truy vấn danh sách sinh viên; [dòng 146](admin/students.php#L146) lấy kết quả để PHP dựng bảng.
5. PHP tạo nút Sửa ở [dòng 241](admin/students.php#L241). Thông tin của từng sinh viên được đặt trong `data-*` ở [dòng 242–248](admin/students.php#L242).
6. PHP dựng modal sửa ở [dòng 349–400](admin/students.php#L349), nhưng lúc này modal đang đóng.
7. Trang nạp footer/Bootstrap tại [dòng 402](admin/students.php#L402), rồi trình duyệt chạy đoạn JavaScript bắt đầu ở dòng 405.

Nút Sửa thực tế được tạo bằng đoạn này:

```php
<button type="button" class="btn btn-sm btn-warning text-dark fw-semibold me-1 btn-edit-student"
        data-masv="<?= h($s['ma_sv']) ?>"
        data-hoten="<?= h($s['ho_ten']) ?>"
        data-ngaysinh="<?= h($s['ngay_sinh']) ?>"
        data-gioitinh="<?= h($s['gioi_tinh']) ?>"
        data-malop="<?= h($s['ma_lop']) ?>"
        data-email="<?= h($s['email']) ?>"
        data-sodt="<?= h($s['so_dt'] ?? '') ?>">
    Sửa
</button>
```

Giải thích:

- Dòng đầu là nút HTML. `type="button"` nghĩa là click nút **không submit form**. Class `btn-edit-student` là tên JavaScript dùng để tìm tất cả nút Sửa sinh viên.
- Mỗi dòng `data-*` đính kèm một giá trị từ hàng sinh viên. Ví dụ `data-masv` giữ mã sinh viên, `data-email` giữ email. `h()` escape giá trị trước khi đưa vào HTML.
- JavaScript đọc các giá trị này bằng `this.dataset`. Chúng chỉ phục vụ giao diện để điền modal; đây không phải dữ liệu đáng tin tuyệt đối, vì vậy server vẫn kiểm tra lại sau khi form gửi lên.

### Giai đoạn B — JavaScript đăng ký sự kiện click

Sau khi trang tải xong, trình duyệt chạy đoạn sau trong cùng file [`admin/students.php`](admin/students.php):

```javascript
document.addEventListener('DOMContentLoaded', function () {
    const editModalEl = document.getElementById('editStudentModal');
    if (editModalEl && typeof bootstrap !== 'undefined') {
        const editModal = new bootstrap.Modal(editModalEl);
        document.querySelectorAll('.btn-edit-student').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_ma_sv').value = this.dataset.masv;
                document.getElementById('edit_display_masv').textContent = this.dataset.masv;
                document.getElementById('edit_ho_ten').value = this.dataset.hoten;
                document.getElementById('edit_ngay_sinh').value = this.dataset.ngaysinh;
                document.getElementById('edit_gioi_tinh').value = this.dataset.gioitinh;
                document.getElementById('edit_ma_lop').value = this.dataset.malop;
                document.getElementById('edit_email').value = this.dataset.email;
                document.getElementById('edit_so_dt').value = this.dataset.sodt;
                editModal.show();
            });
        });
    }
});
```

| Dòng nguồn | Điều gì xảy ra |
|---|---|
| [405](admin/students.php#L405) | Đợi HTML được dựng xong (`DOMContentLoaded`) rồi mới tìm nút/modal. |
| [406](admin/students.php#L406) | Tìm modal theo ID `editStudentModal`. |
| [407](admin/students.php#L407) | Kiểm tra modal và thư viện Bootstrap có tồn tại. |
| [408](admin/students.php#L408) | Tạo đối tượng Bootstrap dùng để mở/đóng modal. |
| [409](admin/students.php#L409) | Tìm tất cả nút có class `.btn-edit-student`. |
| [410](admin/students.php#L410) | Gắn hàm xử lý click lên mỗi nút. Dòng này đăng ký xử lý; hàm bên trong chỉ chạy khi người dùng click. |
| [411](admin/students.php#L411) | Lấy mã sinh viên của nút vừa click và điền vào input ẩn `edit_ma_sv`. |
| [412](admin/students.php#L412) | Hiển thị mã sinh viên trên tiêu đề modal bằng `textContent` (hiển thị dạng chữ, không chạy như HTML). |
| [413–418](admin/students.php#L413) | Lần lượt điền họ tên, ngày sinh, giới tính, lớp, email và số điện thoại vào các ô form. |
| [419](admin/students.php#L419) | Mở modal đã được điền dữ liệu. **Đến đây vẫn chưa gửi request và database chưa đổi.** |

**Vậy ngay sau khi bạn click nút Sửa, đoạn đầu tiên chạy là callback được gắn ở dòng 410.** Sau đó chạy các dòng 411–418 để điền form và dòng 419 để mở modal. Không có bước nhảy sang PHP khi click.

### Giai đoạn C — Modal và thao tác “Lưu thay đổi”

Modal/form nằm trong [`admin/students.php:349–400`](admin/students.php#L349). Các dòng quan trọng:

```php
<form method="POST" class="modal-content border-0 shadow">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="ma_sv" id="edit_ma_sv">
    ...
    <input type="text" name="ho_ten" id="edit_ho_ten" required>
    <input type="date" name="ngay_sinh" id="edit_ngay_sinh" required>
    <select name="gioi_tinh" id="edit_gioi_tinh">...</select>
    <select name="ma_lop" id="edit_ma_lop" required>...</select>
    <input type="email" name="email" id="edit_email" required>
    <input type="text" name="so_dt" id="edit_so_dt">
    ...
    <button type="submit">Lưu thay đổi</button>
</form>
```

- `method="POST"` yêu cầu trình duyệt gửi dữ liệu form trong HTTP request bằng phương thức POST về chính URL hiện tại: `/admin/students.php`.
- POST là **một request mới** tới server. PHP sẽ chạy lại file từ đầu để xử lý request đó.
- `name="ho_ten"` là tên trường server nhận được: `$_POST['ho_ten']`. `id="edit_ho_ten"` chỉ để JavaScript tìm và điền input.
- Các input `type="hidden"` không hiện ra nhưng vẫn được gửi. `action=edit` nói với PHP đây là thao tác sửa; `ma_sv` cho biết hồ sơ nào cần sửa.
- `csrf_field()` thêm token chống request giả mạo.
- `type="submit"` khiến browser gửi form. Nút Hủy có `type="button"` nên chỉ đóng modal, không gửi.
- `required`/`type="email"` hỗ trợ kiểm tra cơ bản ở trình duyệt; server vẫn phải kiểm tra lại vì kiểm tra phía browser có thể bị bỏ qua.

### Giai đoạn D — POST chạy lại file PHP và cập nhật database

Sau khi bấm Lưu, browser POST về `admin/students.php`. Server bắt đầu chạy lại file từ dòng đầu, rồi đi theo thứ tự:

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token($_POST['csrf_token'] ?? '');
    $action = $_POST['action'] ?? '';

    if ($action === 'edit') {
        $ma_sv     = strtoupper(trim($_POST['ma_sv'] ?? ''));
        $ho_ten    = trim($_POST['ho_ten'] ?? '');
        $ngay_sinh = trim($_POST['ngay_sinh'] ?? '');
        $gioi_tinh = trim($_POST['gioi_tinh'] ?? 'Nam');
        $ma_lop    = trim($_POST['ma_lop'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $so_dt     = trim($_POST['so_dt'] ?? '');

        if ($ma_sv === '' || $ho_ten === '' || $ngay_sinh === '' || $ma_lop === '' || $email === '') {
            redirect("students.php?err=" . urlencode("Thông tin chỉnh sửa không hợp lệ!"));
        }

        try {
            $stmt = $pdo->prepare("UPDATE sinhvien SET ho_ten = ?, ngay_sinh = ?, gioi_tinh = ?, ma_lop = ?, email = ?, so_dt = ? WHERE ma_sv = ?");
            $stmt->execute([$ho_ten, $ngay_sinh, $gioi_tinh, $ma_lop, $email, $so_dt, $ma_sv]);
            redirect("students.php?msg=" . urlencode("Cập nhật thông tin sinh viên $ma_sv thành công!"));
        } catch (PDOException $e) {
            redirect("students.php?err=" . urlencode("Lỗi cơ sở dữ liệu: " . $e->getMessage()));
        }
    }
}
```

Luồng từng bước trong server:

1. [Dòng 9](admin/students.php#L9): POST làm điều kiện đúng; PHP đi vào khối xử lý form.
2. [Dòng 10](admin/students.php#L10): kiểm tra CSRF. Token sai/mất thì dừng tại hàm này, không sửa database.
3. [Dòng 11](admin/students.php#L11): lấy `action` được form gửi lên. Modal gửi `edit`.
4. [Dòng 58](admin/students.php#L58): chọn nhánh sửa.
5. [Dòng 59–65](admin/students.php#L59): lấy các giá trị từ `$_POST`, bỏ khoảng trắng thừa; mã sinh viên được chuẩn hóa chữ hoa.
6. [Dòng 67–69](admin/students.php#L67): kiểm tra dữ liệu bắt buộc. Nếu không hợp lệ thì redirect lỗi và không chạy SQL.
7. [Dòng 72](admin/students.php#L72): chuẩn bị lệnh `UPDATE sinhvien`. `SET` liệt kê cột cần đổi; `WHERE ma_sv = ?` chọn đúng hồ sơ.
8. [Dòng 73](admin/students.php#L73): thực thi SQL và gắn giá trị theo đúng thứ tự các dấu `?`. Giá trị cuối cùng `$ma_sv` đi vào điều kiện `WHERE`.
9. [Dòng 74](admin/students.php#L74): nếu lưu thành công, chuyển hướng về trang danh sách kèm thông báo.
10. [Dòng 75–76](admin/students.php#L75): nếu database phát sinh `PDOException`, chuyển hướng về danh sách với thông báo lỗi.

`POST` chỉ là cách gửi request, **không tự bảo vệ dữ liệu**. Vì vậy luồng còn kiểm tra đăng nhập/quyền admin ở dòng 4, CSRF ở dòng 10, dữ liệu ở dòng 67 và dùng PDO prepared statement ở dòng 72–73.

### Giai đoạn E — Redirect, GET lại và kết thúc

1. Khi thành công, `redirect()` gửi header `Location` tới `students.php?msg=...` rồi kết thúc request POST.
2. Browser nhận redirect và gửi một request GET mới.
3. PHP lại chạy từ đầu. Dòng 9 lần này thấy GET nên không vào nhánh cập nhật.
4. Dòng [137–146](admin/students.php#L137) truy vấn danh sách lần nữa; dữ liệu mới được lấy từ database.
5. Dòng [168](admin/students.php#L168) hiển thị thông báo thành công; hàng sinh viên hiển thị giá trị vừa lưu.
6. JavaScript ở [dòng 424–433](admin/students.php#L424) làm mờ rồi xóa thông báo sau vài giây.

Đây là mô hình **POST → Redirect → GET**. Refresh trang cuối cùng chỉ lặp GET, không gửi lại form sửa.

## 2. Cùng quy trình ở các nút Sửa khác

### Sửa lớp — `admin/classes.php`

Thứ tự thực thi:

1. Trang GET truy vấn/dựng danh sách tại [dòng 108](admin/classes.php#L108); nút Sửa được dựng ở [dòng 168–172](admin/classes.php#L168).
2. JavaScript đăng ký handler ở [dòng 279–284](admin/classes.php#L279).
3. Click chạy callback tại dòng 284; dữ liệu được đưa vào modal ở [dòng 285–289](admin/classes.php#L285), modal mở tại dòng 290.
4. Modal form ở [dòng 244–274](admin/classes.php#L244) gửi POST về chính `classes.php`.
5. Request POST chạy lại file từ đầu; nhánh sửa bắt đầu ở [dòng 35](admin/classes.php#L35).
6. SQL cập nhật bảng `lop` ở [dòng 46–47](admin/classes.php#L46), dùng `ma_lop` để chọn lớp.
7. Redirect thành công ở [dòng 48](admin/classes.php#L48); GET tiếp theo truy vấn và hiển thị lớp mới.

### Sửa môn — `admin/subjects.php`

Thứ tự thực thi:

1. Danh sách được dựng ở [dòng 108](admin/subjects.php#L108); nút Sửa tại [dòng 166–169](admin/subjects.php#L166).
2. JavaScript gắn handler ở [dòng 268–273](admin/subjects.php#L268).
3. Click chép dữ liệu vào modal ở [dòng 274–277](admin/subjects.php#L274), mở modal ở dòng 278.
4. Form modal [dòng 237–263](admin/subjects.php#L237) gửi POST về chính `subjects.php`.
5. PHP chọn nhánh sửa ở [dòng 36](admin/subjects.php#L36).
6. SQL cập nhật bảng `mon_hoc` ở [dòng 46–47](admin/subjects.php#L46), dùng `ma_mh` để xác định môn.
7. Redirect ở [dòng 48](admin/subjects.php#L48); GET sau đó hiển thị lại danh sách và kết quả.

## 3. Khác biệt quan trọng: nhập/sửa điểm

Sửa điểm ở [`admin/grade_entry.php`](admin/grade_entry.php) không dùng nút Sửa từng hàng/modal:

1. Người dùng thay đổi trực tiếp input điểm.
2. Bấm **Lưu toàn bộ bảng điểm**; JavaScript bắt submit tại [dòng 212](admin/grade_entry.php#L212).
3. JavaScript gửi POST bằng `fetch()` sang file khác: [`admin/ajax_save_grades.php`](admin/ajax_save_grades.php), tại [dòng 224–227](admin/grade_entry.php#L224).
4. Endpoint kiểm quyền, CSRF, dữ liệu rồi ghi database trong transaction.
5. Endpoint trả JSON; trang hiển thị thông báo mà không redirect/tải lại như sửa lớp, môn và sinh viên.

## 4. Tóm tắt trả lời câu hỏi “bấm nút thì code chạy đoạn nào trước?”

- **Ngay lúc click Sửa sinh viên:** callback đã được đăng ký ở [`admin/students.php:410`](admin/students.php#L410) chạy trước; sau đó điền dữ liệu ở dòng 411–418 và mở modal ở dòng 419.
- **Ngay lúc click Sửa lớp:** callback ở [`admin/classes.php:284`](admin/classes.php#L284) chạy; điền modal ở dòng 285–289, mở modal ở dòng 290.
- **Ngay lúc click Sửa môn:** callback ở [`admin/subjects.php:273`](admin/subjects.php#L273) chạy; điền modal ở dòng 274–277, mở modal ở dòng 278.
- **Chỉ khi bấm nút submit trong modal** mới có POST. Khi đó PHP chạy lại từ đầu trong cùng file trang, xác thực, chọn nhánh `action=edit`, cập nhật database, redirect và GET lại.
- **Riêng lưu điểm** gửi POST sang `admin/ajax_save_grades.php` bằng `fetch()`.

## 5. Ý nghĩa từng file được nhắc trong hướng dẫn

| File | File phụ trách việc gì? | Tham gia vào bước nào? |
|---|---|---|
| [`admin/students.php`](admin/students.php) | Trang quản lý danh sách sinh viên. Vừa truy vấn/dựng bảng, nút Sửa và modal; vừa nhận POST `action=edit`, kiểm tra dữ liệu, cập nhật hồ sơ và redirect. | Từ lúc mở danh sách, click Sửa, gửi Lưu đến khi hiện danh sách mới. |
| [`admin/classes.php`](admin/classes.php) | Trang quản lý lớp học. Có nút Sửa, modal, JavaScript điền modal và PHP cập nhật bảng `lop`. | Luồng sửa lớp chạy hoàn toàn trong file này; POST quay về chính trang này. |
| [`admin/subjects.php`](admin/subjects.php) | Trang quản lý môn học. Có nút Sửa, modal, JavaScript điền modal và PHP cập nhật bảng `mon_hoc`. | Luồng sửa môn chạy hoàn toàn trong file này; POST quay về chính trang này. |
| [`admin/grade_entry.php`](admin/grade_entry.php) | Giao diện chọn lớp/môn/học kỳ và nhập điểm. Tải điểm hiện có, hiển thị input và tính điểm xem trước bằng JavaScript. | Khi quản trị viên sửa điểm và bấm “Lưu toàn bộ bảng điểm”, JavaScript gửi request AJAX. |
| [`admin/ajax_save_grades.php`](admin/ajax_save_grades.php) | Endpoint riêng nhận POST điểm, kiểm tra quyền/CSRF/giá trị, ghi điểm bằng transaction và trả JSON. | Chỉ được gọi bởi `fetch()` từ `grade_entry.php`; không phải xử lý lưu của nút sửa lớp/môn/sinh viên. |
| [`includes/functions.php`](includes/functions.php) | Tập hợp các hàm dùng chung như `h()` để escape HTML, `redirect()` để chuyển trang, hàm xử lý điểm; đồng thời nạp file kết nối, CSRF và xác thực. | Được các trang PHP nạp ở đầu file để dùng chung chức năng. |
| [`config/db.php`](config/db.php) | Khai báo cấu hình kết nối MySQL/MariaDB và tạo kết nối PDO trong biến `$pdo`. | Câu `SELECT`, `UPDATE` và các truy vấn khác dùng `$pdo` để nói chuyện với database. |
| [`includes/auth.php`](includes/auth.php) | Quản lý kiểm tra session đăng nhập và role, ví dụ chỉ cho admin vào các trang quản trị. | `require_role('admin')` được gọi trước khi trang xử lý thao tác sửa. |
| [`includes/csrf.php`](includes/csrf.php) | Tạo token CSRF để nhúng vào form và xác minh token khi nhận POST. | Bảo vệ form sửa và endpoint AJAX khỏi request giả mạo. |
| [`includes/header.php`](includes/header.php) | Dựng phần HTML đầu trang, menu/sidebar và nạp CSS chung. | Các trang quản trị nạp nó sau khi xử lý PHP và truy vấn dữ liệu, trước phần nội dung bảng/modal. |
| [`includes/footer.php`](includes/footer.php) | Đóng phần bố cục HTML chung và nạp Bootstrap JavaScript. | Bootstrap JavaScript cần có để các modal trong trang mở/đóng được. |
| [`qlsv_db.sql`](qlsv_db.sql) | File khai báo cấu trúc và dữ liệu mẫu database, gồm bảng lớp, môn học, sinh viên, điểm và các khóa/chỉ mục. | Dùng để hiểu dữ liệu nào được cập nhật và khóa nào xác định bản ghi. |

### Cách các file gọi lẫn nhau

```text
admin/students.php
  -> includes/functions.php
       -> config/db.php       (tạo kết nối $pdo)
       -> includes/auth.php   (kiểm tra đăng nhập/quyền)
       -> includes/csrf.php   (tạo/xác minh token)
  -> includes/header.php      (dựng phần đầu/menu)
  -> HTML bảng + modal + JavaScript của students.php
  -> includes/footer.php      (nạp Bootstrap để modal hoạt động)
```

Với lưu điểm, luồng khác ở bước gửi form:

```text
admin/grade_entry.php
  -> JavaScript fetch(POST)
  -> admin/ajax_save_grades.php
  -> includes/functions.php -> kết nối, xác thực và CSRF
  -> database -> JSON trả lại grade_entry.php
```

Các mũi tên là quan hệ nạp/gọi, không có nghĩa toàn bộ file con chạy lại sau mỗi click. Cụ thể, click nút Sửa sinh viên chỉ chạy callback JavaScript trong `students.php`; khi bấm submit, browser tạo request POST mới tới `students.php`, và PHP chạy lại file đó từ đầu.

## 6. Tác dụng ngắn gọn của từng file trong dự án

### File ở thư mục gốc

| File | Tác dụng |
|---|---|
| [`index.php`](index.php) | Cổng điều hướng chính: đưa người đã đăng nhập tới trang phù hợp theo vai trò, còn người chưa đăng nhập tới trang đăng nhập. |
| [`login.php`](login.php) | Hiển thị form đăng nhập, xác thực tài khoản/mật khẩu và tạo session người dùng. |
| [`logout.php`](logout.php) | Xóa session đăng nhập và chuyển người dùng về trang đăng nhập. |
| [`change_password.php`](change_password.php) | Cho người dùng đổi mật khẩu; hỗ trợ bắt buộc đổi mật khẩu mặc định. |
| [`sync_pass.php`](sync_pass.php) | Công cụ đồng bộ mật khẩu admin và mật khẩu mặc định sinh viên trong database. |
| [`qlsv_db.sql`](qlsv_db.sql) | Tạo cấu trúc và dữ liệu mẫu cho database quản lý sinh viên. |
| [`test_case.md`](test_case.md) | Tập hợp các kịch bản kiểm thử và kết quả mong đợi của website. |
| [`.htaccess`](.htaccess) | Cấu hình Apache để tắt liệt kê thư mục và chặn tải trực tiếp một số file nhạy cảm. |
| [`HUONG_DAN_LUONG_NUT_SUA.md`](HUONG_DAN_LUONG_NUT_SUA.md) | Tài liệu học luồng nút Sửa và giải thích vai trò các file trong dự án. |

### Thư mục `admin/`

| File | Tác dụng |
|---|---|
| [`admin/index.php`](admin/index.php) | Dashboard quản trị, hiển thị số liệu tổng quan, biểu đồ và xếp hạng sinh viên. |
| [`admin/students.php`](admin/students.php) | Quản lý hồ sơ sinh viên: xem, tìm kiếm, thêm, sửa và xóa. |
| [`admin/student_detail.php`](admin/student_detail.php) | Xem chi tiết hồ sơ/điểm của sinh viên và đặt lại mật khẩu sinh viên. |
| [`admin/classes.php`](admin/classes.php) | Quản lý danh sách lớp: xem, tìm kiếm, thêm, sửa và xóa lớp. |
| [`admin/subjects.php`](admin/subjects.php) | Quản lý danh sách môn học: xem, tìm kiếm, thêm, sửa và xóa môn. |
| [`admin/grade_entry.php`](admin/grade_entry.php) | Chọn lớp, môn, học kỳ; nhập và xem trước điểm của sinh viên. |
| [`admin/ajax_save_grades.php`](admin/ajax_save_grades.php) | Nhận dữ liệu điểm qua AJAX, kiểm tra và lưu điểm vào database. |
| [`admin/reports.php`](admin/reports.php) | Tạo báo cáo GPA/xếp loại hoặc danh sách sinh viên nợ môn. |
| [`admin/export_csv.php`](admin/export_csv.php) | Xuất danh sách sinh viên hoặc bảng điểm thành file CSV. |

### Thư mục `student/`

| File | Tác dụng |
|---|---|
| [`student/index.php`](student/index.php) | Dashboard cá nhân của sinh viên, hiển thị hồ sơ tóm tắt và kết quả học tập. |
| [`student/profile.php`](student/profile.php) | Xem hồ sơ cá nhân và cập nhật thông tin liên hệ được phép sửa. |
| [`student/transcript.php`](student/transcript.php) | Xem bảng điểm theo học kỳ và GPA của sinh viên đang đăng nhập. |

### Thư mục `includes/`

| File | Tác dụng |
|---|---|
| [`includes/functions.php`](includes/functions.php) | Nạp các thành phần dùng chung và định nghĩa hàm tiện ích như escape HTML, redirect, tính GPA và quy đổi điểm. |
| [`includes/auth.php`](includes/auth.php) | Quản lý session, kiểm tra đăng nhập và giới hạn quyền theo vai trò. |
| [`includes/csrf.php`](includes/csrf.php) | Tạo và xác minh CSRF token cho các form gửi dữ liệu. |
| [`includes/header.php`](includes/header.php) | Phần giao diện dùng chung ở đầu trang: HTML head, menu/sidebar và thanh tài khoản. |
| [`includes/footer.php`](includes/footer.php) | Phần giao diện dùng chung cuối trang và nạp Bootstrap JavaScript. |

### Thư mục `config/`

| File | Tác dụng |
|---|---|
| [`config/db.php`](config/db.php) | Khai báo thông tin kết nối database và tạo kết nối PDO `$pdo`. |
| [`config/.htaccess`](config/.htaccess) | Chặn truy cập web trực tiếp vào thư mục cấu hình nhạy cảm. |

### Thư mục `assets/`

| File | Tác dụng |
|---|---|
| [`assets/css/bootstrap.min.css`](assets/css/bootstrap.min.css) | CSS Bootstrap nén, cung cấp các thành phần và lớp giao diện dựng sẵn. |
| [`assets/css/style.css`](assets/css/style.css) | CSS riêng của dự án, bổ sung bố cục và màu sắc cho website. |
| [`assets/js/warning_mail.js`](assets/js/warning_mail.js) | JavaScript cho giao diện chọn sinh viên, gửi email cảnh báo thử/hàng loạt và cập nhật tiến độ/kết quả. |

### Phân biệt ba file `index.php`

- [`index.php`](index.php) ở thư mục gốc chỉ điều hướng người dùng sau đăng nhập; đây không phải dashboard.
- [`admin/index.php`](admin/index.php) là trang tổng quan dành cho quản trị viên.
- [`student/index.php`](student/index.php) là trang tổng quan cá nhân dành cho sinh viên.