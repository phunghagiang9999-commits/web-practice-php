<?php
$hoTen = "Phùng Thị Hà Giang";
$gioiThieu = "Sinh viên ngành Công nghệ thông tin, đang học học phần Lập trình web với PHP và MySQL.";
$cacDuAn = [
    [
        "ten" => "Dự án học phần Lập trình Web (PHP & MySQL)",
        "mo_ta" => "Xây dựng ứng dụng web động theo kiến trúc client-server với HTML, CSS, JavaScript, PHP, MySQL và quản lý mã nguồn qua Git/GitHub."
    ],
    [
        "ten" => "Ứng dụng Java Swing: Quản lý Sinh viên (QuanLySinhVien)",
        "mo_ta" => "Xây dựng ứng dụng desktop Java Swing phục vụ quản lý thông tin sinh viên và thao tác dữ liệu."
    ],
    [
        "ten" => "Bài thi Lập trình Java: Quản lý Bệnh nhân (QuanLyBenhNhan)",
        "mo_ta" => "Xây dựng chương trình quản lý bệnh nhân bằng Java với cấu trúc mã nguồn rõ ràng và xử lý dữ liệu."
    ]
];
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Giới thiệu - <?= htmlspecialchars($hoTen, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
  <h1>Giới thiệu bản thân</h1>
  <p><strong>Họ và tên:</strong> <?= htmlspecialchars($hoTen, ENT_QUOTES, 'UTF-8') ?></p>
  <p><?= htmlspecialchars($gioiThieu, ENT_QUOTES, 'UTF-8') ?></p>

  <h2>Các dự án đã làm</h2>
  <ul>
    <?php foreach ($cacDuAn as $duAn): ?>
      <li>
        <strong><?= htmlspecialchars($duAn['ten'], ENT_QUOTES, 'UTF-8') ?>:</strong>
        <?= htmlspecialchars($duAn['mo_ta'], ENT_QUOTES, 'UTF-8') ?>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>