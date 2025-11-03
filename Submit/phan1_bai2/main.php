<?php
function kiemTraSoDu($soNguyen){
    $phanDu = $soNguyen % 5;
    switch ($phanDu) {
        case 0:
            return "Hello";
        case 1:
            return "How are you?";
        case 2:
            return "I’m doing well, thank you";
        case 3:
            return "See you later";
        case 4:
            return "Good-bye";
    }
}

echo kiemTraSoDu(5);

?>