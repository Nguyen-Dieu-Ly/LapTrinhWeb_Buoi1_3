<?php
$sessions = range(1, 11); // 11 buổi học
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Chọn buổi học</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <h1>Chọn buổi học</h1>
    <div class="btn-container">
        <?php foreach ($sessions as $buoi): ?>
            <?php if ($buoi == 1): ?>
                <!-- Chỉ có Buổi 1 có link -->
                <a href="week.php?buoi=1" class="btn">Buổi 1</a>
            <?php else: ?>
                <!-- Các buổi khác không có link -->
                <button class="btn" disabled>Buổi <?php echo $buoi; ?></button>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</body>
</html>
