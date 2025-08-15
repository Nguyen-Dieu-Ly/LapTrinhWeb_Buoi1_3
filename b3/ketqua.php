<?php
require_once 'functions.php';

$num1 = isset($_POST['num1']) ? (int)$_POST['num1'] : null;
$num2 = isset($_POST['num2']) ? (int)$_POST['num2'] : null;
$operation = $_POST['operation'] ?? '';

$result = '';

if ($num1 === null || $operation === '') {
    $result = "Dữ liệu không hợp lệ.";
} else {
    switch ($operation) {
        case 'tong':
            $result = "Tổng: " . tong($num1, $num2);
            break;
        case 'hieu':
            $result = "Hiệu: " . hieu($num1, $num2);
            break;
        case 'tich':
            $result = "Tích: " . tich($num1, $num2);
            break;
        case 'thuong':
            $thuong = thuong($num1, $num2);
            $result = ($thuong === null) ? "Lỗi: Không thể chia cho 0." : "Thương: " . $thuong;
            break;
        case 'nguyento':
            $result = laNguyenTo($num1) ? "$num1 là số nguyên tố" : "$num1 không phải số nguyên tố";
            break;
        case 'sochan':
            $result = laChan($num1) ? "$num1 là số chẵn" : "$num1 là số lẻ";
            break;
        default:
            $result = "Phép tính không hợp lệ.";
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Kết quả</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .result-container {
            background-color: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 320px;
            text-align: center;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <h2>Kết quả</h2>
        <p><?php echo $result; ?></p>
        <a href="index.php">Quay lại trang nhập liệu</a>
    </div>
</body>
</html>
