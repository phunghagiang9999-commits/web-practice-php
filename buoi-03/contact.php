<?php
// Khởi tạo biến lưu giá trị và lỗi
$hoTen = '';
$email = '';
$chuDe = 'Hỗ trợ kỹ thuật';
$noiDung = '';

$errors = [];
$successMessage = '';
$uploadedAvatarPath = '';

$allowedTopics = [
    'Hỗ trợ kỹ thuật',
    'Tư vấn dịch vụ',
    'Góp ý - Khiếu nại',
    'Khác'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy và làm sạch dữ liệu text
    $hoTen  = trim($_POST['ho_ten'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $chuDe  = $_POST['chu_de'] ?? 'Hỗ trợ kỹ thuật';
    $noiDung = trim($_POST['noi_dung'] ?? '');

    if (!in_array($chuDe, $allowedTopics, true)) {
        $chuDe = 'Hỗ trợ kỹ thuật';
    }

    // 1. Kiểm tra họ tên không rỗng
    if ($hoTen === '') {
        $errors['ho_ten'] = 'Vui lòng nhập họ tên.';
    }

    // 2. Kiểm tra email đúng định dạng
    if ($email === '') {
        $errors['email'] = 'Vui lòng nhập email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    // 3. Kiểm tra nội dung không rỗng (kèm ràng buộc 10 - 500 ký tự như ảnh)
    $lenNoiDung = mb_strlen($noiDung, 'UTF-8');
    if ($noiDung === '') {
        $errors['noi_dung'] = 'Vui lòng nhập nội dung liên hệ.';
    } elseif ($lenNoiDung < 10 || $lenNoiDung > 500) {
        $errors['noi_dung'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }

    // Xử lý upload ảnh đại diện (nếu có chọn file)
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $errors['avatar'] = 'Lỗi khi tải ảnh lên.';
        } else {
            $maxSize = 2 * 1024 * 1024; // 2MB
            if ($_FILES['avatar']['size'] > $maxSize) {
                $errors['avatar'] = 'Ảnh đại diện tối đa 2MB.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES['avatar']['tmp_name']);
                $mimeToExt = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp',
                ];

                if (!isset($mimeToExt[$mime])) {
                    $errors['avatar'] = 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.';
                } else {
                    $uploadDir = __DIR__ . '/uploads';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }
                    $fileName = 'avatar_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $mimeToExt[$mime];
                    $targetPath = $uploadDir . '/' . $fileName;

                    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
                        $uploadedAvatarPath = 'uploads/' . $fileName;
                    } else {
                        $errors['avatar'] = 'Không thể lưu file ảnh đại diện.';
                    }
                }
            }
        }
    }

    // Nếu không có lỗi -> hiển thị thông báo thành công
    if (empty($errors)) {
        $successMessage = 'Gửi liên hệ thành công! Cảm ơn bạn đã phản hồi.';
        // Reset form sau khi gửi thành công (nếu muốn giữ lại thì bỏ 4 dòng dưới)
        $hoTen = '';
        $email = '';
        $chuDe = 'Hỗ trợ kỹ thuật';
        $noiDung = '';
    }
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            padding: 40px 16px;
        }
        .card {
            background: #fff;
            width: 100%;
            max-width: 520px;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.08);
        }
        h1 { margin: 0 0 6px; text-align: center; font-size: 28px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 24px; font-size: 14px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
        input[type="text"], input[type="email"], select, textarea, input[type="file"] {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }
        textarea { min-height: 110px; resize: vertical; }
        .error-input { border-color: #dc2626 !important; background: #fef2f2; }
        .error-text { color: #dc2626; font-size: 12px; margin-top: 5px; }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .avatar-preview { margin-top: 8px; max-width: 100px; border-radius: 6px; display: block; }
        button {
            width: 100%;
            padding: 12px;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #0b5ed7; }
    </style>
</head>
<body>
<div class="card">
    <h1>Liên hệ</h1>
    <div class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</div>

    <?php if ($successMessage !== ''): ?>
        <div class="alert-success">
            <?= e($successMessage) ?>
            <?php if ($uploadedAvatarPath !== ''): ?>
                <img src="<?= e($uploadedAvatarPath) ?>" alt="Ảnh đại diện" class="avatar-preview">
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" novalidate>
        <div class="form-group">
            <label for="ho_ten">Họ tên</label>
            <input
                type="text"
                id="ho_ten"
                name="ho_ten"
                value="<?= e($hoTen) ?>"
                class="<?= isset($errors['ho_ten']) ? 'error-input' : '' ?>"
                placeholder="Nhập họ tên"
            >
            <?php if (isset($errors['ho_ten'])): ?>
                <div class="error-text"><?= e($errors['ho_ten']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                class="<?= isset($errors['email']) ? 'error-input' : '' ?>"
                placeholder="name@example.com"
            >
            <?php if (isset($errors['email'])): ?>
                <div class="error-text"><?= e($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="chu_de">Chủ đề</label>
            <select id="chu_de" name="chu_de">
                <?php foreach ($allowedTopics as $topic): ?>
                    <option value="<?= e($topic) ?>" <?= $chuDe === $topic ? 'selected' : '' ?>>
                        <?= e($topic) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="avatar">Upload ảnh đại diện</label>
            <input
                type="file"
                id="avatar"
                name="avatar"
                accept=".jpg,.jpeg,.png,.webp"
                class="<?= isset($errors['avatar']) ? 'error-input' : '' ?>"
            >
            <?php if (isset($errors['avatar'])): ?>
                <div class="error-text"><?= e($errors['avatar']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="noi_dung">Nội dung</label>
            <textarea
                id="noi_dung"
                name="noi_dung"
                class="<?= isset($errors['noi_dung']) ? 'error-input' : '' ?>"
                placeholder="Nhập nội dung liên hệ..."
            ><?= e($noiDung) ?></textarea>
            <?php if (isset($errors['noi_dung'])): ?>
                <div class="error-text"><?= e($errors['noi_dung']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Gửi liên hệ</button>
    </form>
</div>
</body>
</html>