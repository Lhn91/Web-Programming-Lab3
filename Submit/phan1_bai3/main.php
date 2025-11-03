<?php
function kiemTraSoLe_For($soNguyen){
    if($soNguyen < 0){
        echo "So nhap vao khong hop le";
        return;
    }
    for ($i = 1; $i <= $soNguyen; $i++) {
        if ($i % 2 != 0) {
            echo $i . " ";
        }
    }
}

function kiemTraSoLe_While($soNguyen){
    if($soNguyen < 0){
        echo "So nhap vao khong hop le";
        return;
    }
    $i = 0;
    while($i <= $soNguyen){
        if ($i % 2 != 0) {
            echo $i . " ";
        }
        $i++;
    }
}
// kiemTraSoLe_For(100);
kiemTraSoLe_While(100);
?>