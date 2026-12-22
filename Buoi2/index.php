<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Thiết kế form - Quản lý sự kiện CLB</title>
<style>
body{margin:0;background:#EEF0F6;font-family:Arial,Helvetica,sans-serif;padding:24px}
.wrap{display:flex;flex-wrap:wrap;gap:24px;justify-content:center;align-items:flex-start}
.c{box-sizing:border-box;width:560px;max-width:100%;padding:40px;background:#fff;font-family:Arial,Helvetica,sans-serif;color:#1F2430;display:flex;flex-direction:column;gap:16px}
.c h1{margin:0;font-size:26px}
.c p{margin:0;font-size:15px;color:#4A5160}
.fd{display:flex;flex-direction:column;gap:6px}
.fd label{font-size:14px;font-weight:bold}
.fd input,.fd select,.fd textarea{box-sizing:border-box;width:100%;min-height:44px;padding:10px 12px;font-size:15px;border:1px solid #8A91A0;border-radius:6px;background:#fff;font-family:inherit}
.ck{display:flex;gap:10px;align-items:center;font-size:14px;min-height:44px}
.bt{display:flex;gap:12px;margin-top:8px}
.bt button{min-height:44px;padding:0 24px;font-size:15px;font-weight:bold;border-radius:6px;cursor:pointer;font-family:inherit}
.p{background:#2F5BEA;color:#fff;border:1px solid #2F5BEA}
.s{background:#fff;color:#2F5BEA;border:1px solid #2F5BEA}
.ft{font-size:14px;color:#4A5160}
</style>
</head>
<body>
<div class="wrap">
<form class="c" action="#" method="post">
<h1>Form 1: Đăng nhập</h1>
<p>Đăng nhập để xem và đăng ký sự kiện.</p>
<div class="fd"><label for="f0">Email</label><input id="f0" type="email" placeholder="ten@email.com"></div><div class="fd"><label for="f1">Mật khẩu</label><input id="f1" type="password" placeholder="Nhập mật khẩu"></div><label class="ck"><input type="checkbox"> Ghi nhớ đăng nhập</label>
<div class="bt"><button type="button" class="p">Đăng nhập</button></div>
<div class="ft">Chưa có tài khoản? Đăng ký ngay</div>
</form>
<form class="c" action="#" method="post">
<h1>Form 2: Đăng ký tài khoản</h1>
<p>Tạo tài khoản thành viên.</p>
<div class="fd"><label for="f0">Họ và tên</label><input id="f0" type="text" placeholder="Nguyễn Văn A"></div><div class="fd"><label for="f1">Email</label><input id="f1" type="email" placeholder="ten@email.com"></div><div class="fd"><label for="f2">Mã số sinh viên</label><input id="f2" type="text" placeholder="Nhập MSSV"></div><div class="fd"><label for="f3">Mật khẩu</label><input id="f3" type="password" placeholder="Tối thiểu 8 ký tự"></div><div class="fd"><label for="f4">Nhập lại mật khẩu</label><input id="f4" type="password" placeholder="Nhập lại mật khẩu"></div>
<div class="bt"><button type="button" class="p">Tạo tài khoản</button><button type="button" class="s">Hủy</button></div>
<div class="ft">Đã có tài khoản? Đăng nhập</div>
</form>
<form class="c" action="#" method="post">
<h1>Form 3: Tạo sự kiện</h1>
<p>Dành cho ban tổ chức và admin.</p>
<div class="fd"><label for="f0">Tên sự kiện</label><input id="f0" type="text" placeholder="Nhập tên sự kiện"></div><div class="fd"><label for="f1">Câu lạc bộ</label><select id="f1"><option>Chọn câu lạc bộ</option><option>[Tên câu lạc bộ]</option></select></div><div class="fd"><label for="f2">Mô tả</label><textarea id="f2" rows="4" placeholder="Nội dung, đối tượng tham gia"></textarea></div><div class="fd"><label for="f3">Địa điểm</label><input id="f3" type="text" placeholder="Phòng, hội trường..."></div><div class="fd"><label for="f4">Thời gian bắt đầu</label><input id="f4" type="datetime-local" placeholder=""></div><div class="fd"><label for="f5">Hạn đăng ký</label><input id="f5" type="datetime-local" placeholder=""></div><div class="fd"><label for="f6">Số chỗ tối đa</label><input id="f6" type="number" placeholder="Ví dụ: 50"></div>
<div class="bt"><button type="button" class="p">Lưu sự kiện</button><button type="button" class="s">Hủy</button></div>

</form>
<form class="c" action="#" method="post">
<h1>Form 4: Đăng ký tham gia sự kiện</h1>
<p>[Tên sự kiện] - còn [số chỗ còn lại] chỗ, hạn đăng ký [ngày].</p>
<div class="fd"><label for="f0">Họ và tên</label><input id="f0" type="text" placeholder="Nguyễn Văn A"></div><div class="fd"><label for="f1">Email</label><input id="f1" type="email" placeholder="ten@email.com"></div><div class="fd"><label for="f2">Mã số sinh viên</label><input id="f2" type="text" placeholder="Nhập MSSV"></div><div class="fd"><label for="f3">Ghi chú cho ban tổ chức</label><textarea id="f3" rows="4" placeholder="Không bắt buộc"></textarea></div><label class="ck"><input type="checkbox"> Tôi xác nhận thông tin trên là đúng</label>
<div class="bt"><button type="button" class="p">Đăng ký tham gia</button><button type="button" class="s">Hủy đăng ký</button></div>

</form>
<form class="c" action="#" method="post">
<h1>Form 5: Tìm kiếm và lọc sự kiện</h1>
<p>Lọc theo thời gian, câu lạc bộ, trạng thái.</p>
<div class="fd"><label for="f0">Từ khóa</label><input id="f0" type="text" placeholder="Tên sự kiện"></div><div class="fd"><label for="f1">Câu lạc bộ</label><select id="f1"><option>Tất cả câu lạc bộ</option><option>[Tên câu lạc bộ]</option></select></div><div class="fd"><label for="f2">Từ ngày</label><input id="f2" type="date" placeholder=""></div><div class="fd"><label for="f3">Đến ngày</label><input id="f3" type="date" placeholder=""></div><div class="fd"><label for="f4">Trạng thái</label><select id="f4"><option>Tất cả</option><option>Đang mở đăng ký</option><option>Đã đóng đăng ký</option><option>Đã kết thúc</option></select></div>
<div class="bt"><button type="button" class="p">Lọc</button><button type="button" class="s">Đặt lại</button></div>

</form>
</div>
</body>
</html>