USE quan_ly_su_kien_clb;

-- Cau 1: Tim tai khoan theo email
SELECT id, email, full_name, role, status
FROM users
WHERE email = 'an@gmail.com';

-- Cau 2: Xem lich su dang nhap
SELECT users.full_name, users.email, login_logs.login_status, login_logs.failure_reason, login_logs.login_at
FROM users
JOIN login_logs ON users.id = login_logs.user_id;

-- Cau 3: Dem so lan dang nhap that bai
SELECT email_attempted, COUNT(*) AS so_lan_that_bai
FROM login_logs
WHERE login_status = 'failed'
GROUP BY email_attempted;