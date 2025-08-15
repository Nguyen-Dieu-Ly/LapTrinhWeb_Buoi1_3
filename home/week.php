<?php
$buoi = isset($_GET['buoi']) ? intval($_GET['buoi']) : 1;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Buổi <?php echo $buoi; ?> - Chọn bài tập</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <h1>Buổi <?php echo $buoi; ?> - Chọn bài tập</h1>
    <div class="btn-container">
        <a href="../b1.php?buoi=<?php echo $buoi; ?>" class="btn">Bài 1</a>
        <a href="../b2.php?buoi=<?php echo $buoi; ?>" class="btn">Bài 2</a>
        <a href="../b3/index.php?bai=3" class="btn">Bài 3</a>
    </div>

    <a href="index.php" class="btn-back">Quay lại trang chủ</a>
</body>
</html>
