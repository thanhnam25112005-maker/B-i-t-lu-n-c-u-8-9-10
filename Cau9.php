<?php
function veChuNhatRong($dai, $rong) {
    for ($i = 1; $i <= $dai; $i++) {
        for ($j = 1; $j <= $rong; $j++) {
            if ($i == 1 || $i == $dai || $j == 1 || $j == $rong) {
                echo "* ";
            } else {
                echo "  ";
            }
        }
        echo "\n";
    }
}

// Gọi hàm in hình chữ nhật 5x7
veChuNhatRong(5, 7);
