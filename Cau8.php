<?php
function giaiPTBac2($a, $b, $c) {
    if ($a == 0) {
        if ($b == 0) {
            echo ($c == 0) ? "Vô số nghiệm" : "Vô nghiệm";
        } else {
            echo "Nghiệm: x = " . (-$c / $b);
        }
        return;
    }

    $delta = $b * $b - 4 * $a * $c;
    if ($delta < 0) {
        echo "Phương trình vô nghiệm";
    } elseif ($delta == 0) {
        echo "Phương trình có nghiệm kép: x = " . (-$b / (2 * $a));
    } else {
        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);
        echo "Phương trình có 2 nghiệm: x1 = $x1, x2 = $x2";
    }
}
