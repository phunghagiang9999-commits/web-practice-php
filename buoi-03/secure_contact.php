<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$hoTen = '';
$email = '';
$chuDe = 'Hỗ trợ kỹ thuật';
$noiDung = '';
$errors = [];
$successData = null;

$allowedTopics = [
    'Hỗ trợ kỹ thuật',
    'Tư vấn dịch vụ',
    'Góp ý - Khiếu nại',
    'Khác',
];

function normalizeText(string $value): string {
    $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '';
    $value = preg_replace('/\s+/u', ' ', trim($value)) ?? '';
    return $value;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors['csrf'] = 'Phiên gửi không hợp lệ (CSRF). Vui lòng tải lại trang.';
    }

    $hoTen = normalizeText($_POST['ho_ten'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $chuDe = $_POST['chu_de'] ?? 'Hỗ trợ kỹ thuật';
    $noiDung = preg_replace("/\r\n?/", "\n", trim($_POST['noi_dung'] ?? '')) ?? '';

    if (!in_array($chuDe, $allowedTopics, true)) {
        $chuDe = 'Hỗ trợ kỹ thuật';
    }

    if ($hoTen === '') {
        $errors['ho_ten'] = 'Vui lòng nhập họ tên.';
    } elseif (mb_strlen($hoTen, 'UTF-8') < 2 || mb_strlen($hoTen, 'UTF-8') > 100) {
        $errors['ho_ten'] = 'Họ tên phải từ 2 đến 100 ký tự.';
    }

    if ($email === '') {
        $errors['email'] = 'Vui lòng nhập email.';
    } elseif (mb_strlen($email, 'UTF-8') > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    $lenNoiDung = mb_strlen($noiDung, 'UTF-8');
    if ($noiDung === '') {
        $errors['noi_dung'] = 'Vui lòng nhập nội dung liên hệ.';
    } elseif ($lenNoiDung < 10 || $lenNoiDung > 500) {
        $errors['noi_dung'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }

    if (empty($errors)) {
        $successData = [
            'ho_ten' => $hoTen,
            'email' => $email,
            'chu_de' => $chuDe,
            'noi_dung' => $noiDung,
        ];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $hoTen = '';
        $email = '';
        $chuDe = 'Hỗ trợ kỹ thuật';
        $noiDung = '';
    } else {
        http_response_code(422);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form liên hệ an toàn (3.9)</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding: 36px 16px; }
    .card { background: #fff; width: 100%; max-width: 540px; padding: 28px; border-radius: 10px; box-shadow: 0 6px 24px rgba(0,0,0,0.08); }
    .form-group { margin-bottom: 16px; }
    label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
    input, select, textarea { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
    textarea { min-height: 110px; }
    .error { color: #dc2626; font-size: 12px; margin-top: 4px; }
    .ok { background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 14px; border-radius: 6px; margin-bottom: 16px; }
    button { width: 100%; padding: 12px; background: #0d6efd; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
  </style>
</head>
<body>
<div class="card">
  <h1>Liên hệ an toàn</h1>
  <?php if (isset($errors['csrf'])): ?><div class="error"><?= e($errors['csrf']) ?></div><?php endif; ?>
  <?php if ($successData !== null): ?>
    <div class="ok">
      <strong>Đã nhận (chưa lưu CSDL):</strong><br>
      Họ tên: <?= e($successData['ho_ten']) ?><br>
      Email: <?= e($successData['email']) ?><br>
      Chủ đề: <?= e($successData['chu_de']) ?><br>
      Nội dung: <?= nl2br(e($successData['noi_dung'])) ?>
    </div>
  <?php endif; ?>
  <form method="POST" action="" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
    <div class="form-group">
      <label for="ho_ten">Họ tên</label>
      <input id="ho_ten" name="ho_ten" type="text" value="<?= e($hoTen) ?>">
      <?php if (isset($errors['ho_ten'])): ?><div class="error"><?= e($errors['ho_ten']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" value="<?= e($email) ?>">
      <?php if (isset($errors['email'])): ?><div class="error"><?= e($errors['email']) ?></div><?php endif; ?>
    </div>
    <div class="form-group">
      <label for="chu_de">Chủ đề</label>
      <select id="chu_de" name="chu_de">
        <?php foreach ($allowedTopics as $topic): ?>
          <option value="<?= e($topic) ?>" <?= $chuDe === $topic ? 'selected' : '' ?>><?= e($topic) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="noi_dung">Nội dung</label>
      <textarea id="noi_dung" name="noi_dung"><?= e($noiDung) ?></textarea>
      <?php if (isset($errors['noi_dung'])): ?><div class="error"><?= e($errors['noi_dung']) ?></div><?php endif; ?>
    </div>
    <button type="submit">Gửi liên hệ</button>
  </form>
</div>
</body>
</html>