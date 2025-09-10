<?php
function trungBinhCong($arr) {
    if (count($arr) == 0) return 0;
    return array_sum($arr) / count($arr);
}

// Ví dụ:
$mang = [2, 4, 6, 8, 10];
echo "Trung bình cộng = " . trungBinhCong($mang);
