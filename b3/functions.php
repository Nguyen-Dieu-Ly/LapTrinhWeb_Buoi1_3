<?php
// Hàm tính tổng
function tong($a, $b) {
    return $a + $b;
}

// Hàm tính hiệu
function hieu($a, $b) {
    return $a - $b;
}

// Hàm tính tích
function tich($a, $b) {
    return $a * $b;
}

// Hàm tính thương
function thuong($a, $b) {
    if ($b == 0) {
        return null; // hoặc trả lỗi chia cho 0
    }
    return $a / $b;
}

// Hàm kiểm tra số nguyên tố
function laNguyenTo($n) {
    if ($n < 2) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

// Hàm kiểm tra số chẵn
function laChan($n) {
    return $n % 2 == 0;
}
?>
