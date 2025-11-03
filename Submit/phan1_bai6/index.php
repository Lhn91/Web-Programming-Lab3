<?php
// --- PHẦN LOGIC PHP ---

// 1. KHỞI TẠO CÁC BIẾN KẾT QUẢ
$ket_qua = '';
$so_a = '';
$so_b = '';
$phep_tinh_chon = ''; // Biến để lưu phép tính đã chọn

// 2. KIỂM TRA NẾU FORM ĐÃ ĐƯỢC GỬI ĐI (BẰNG PHƯƠNG THỨC POST)

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. LẤY DỮ LIỆU TỪ FORM
    // Dùng (float) để "ép kiểu", đảm bảo PHP hiểu đây là SỐ
    $so_a = (float)$_POST['so_a'];
    $so_b = (float)$_POST['so_b'];
    $phep_tinh_chon = $_POST['phep_tinh']; // Lấy phép tính từ dropdown

    // 4. DÙNG SWITCH ĐỂ THỰC HIỆN PHÉP TÍNH
    switch ($phep_tinh_chon) {
        case 'cong':
            $ket_qua = $so_a + $so_b;
            break;
        case 'tru':
            $ket_qua = $so_a - $so_b;
            break;
        case 'nhan':
            $ket_qua = $so_a * $so_b;
            break;
        case 'chia':
            // XỬ LÝ TRƯỜNG HỢP ĐẶC BIỆT: Chia cho 0
            if ($so_b == 0) {
                $ket_qua = "Lỗi: Không thể chia cho 0!";
            } else {
                $ket_qua = $so_a / $so_b;
            }
            break;
        case 'luy_thua':
            // Dùng hàm pow() (power) của PHP
            $ket_qua = pow($so_a, $so_b); // $so_a MŨ $so_b
            break;
        case 'nghich_dao':
            // XỬ LÝ TRƯỜNG HỢP ĐẶC BIỆT: Nghịch đảo của 0
            // Phép này chỉ cần Số A, bỏ qua Số B
            if ($so_a == 0) {
                $ket_qua = "Lỗi: Không thể tìm nghịch đảo của 0!";
            } else {
                $ket_qua = 1 / $so_a;
                $ket_qua .= " (Bỏ qua Số B)"; // Thêm chú thích
            }
            break;
        default:
            $ket_qua = "Lỗi: Phép tính không hợp lệ.";
            break;
    }
}
// --- KẾT THÚC PHẦN PHP ---
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 6: Máy tính cơ bản</title>
    <style>
        body { font-family: Arial, sans-serif; display: grid; place-items: center; min-height: 100vh; background-color: #f4f4f4; }
        .calculator { width: 350px; padding: 20px; background: #fff; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .calculator h1 { text-align: center; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; }
        .result { margin-top: 20px; padding: 15px; background: #e0f7fa; border: 1px solid #b2ebf2; border-radius: 4px; text-align: center; font-size: 1.2em; font-weight: bold; }
        .result.error { background: #ffebee; border: 1px solid #ffcdd2; color: #c62828; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

    <div class="calculator">
        <h1>Máy tính cơ bản</h1>

        <form method="post" action="index.php">
            
            <div class="form-group">
                <label for="so_a">Số A:</label>
                <input type="number" step="any" name="so_a" id="so_a" value="<?php echo htmlspecialchars($so_a); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phep_tinh">Phép tính:</label>
                <select name="phep_tinh" id="phep_tinh">
                    <option value="cong" <?php echo ($phep_tinh_chon == 'cong') ? 'selected' : ''; ?>>Cộng (+)</option>
                    <option value="tru" <?php echo ($phep_tinh_chon == 'tru') ? 'selected' : ''; ?>>Trừ (-)</option>
                    <option value="nhan" <?php echo ($phep_tinh_chon == 'nhan') ? 'selected' : ''; ?>>Nhân (x)</option>
                    <option value="chia" <?php echo ($phep_tinh_chon == 'chia') ? 'selected' : ''; ?>>Chia (/)</option>
                    <option value="luy_thua" <?php echo ($phep_tinh_chon == 'luy_thua') ? 'selected' : ''; ?>>Luỹ thừa (A ^ B)</option>
                    <option value="nghich_dao" <?php echo ($phep_tinh_chon == 'nghich_dao') ? 'selected' : ''; ?>>Nghịch đảo (1 / A)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="so_b">Số B:</label>
                <input type="number" step="any" name="so_b" id="so_b" value="<?php echo htmlspecialchars($so_b); ?>">
            </div>

            <button type="submit">Tính toán</button>

        </form>

        <?php
        // 5. HIỂN THỊ KẾT QUẢ (NẾU CÓ)
        // Chỉ hiển thị khối này nếu $ket_qua không rỗng
        if ($ket_qua !== '') {
            // Kiểm tra xem $ket_qua có phải là một thông báo lỗi không
            $isError = strpos(strtolower($ket_qua), 'lỗi') !== false;
            $class = $isError ? 'error' : '';

            // Thêm class 'error' nếu $ket_qua chứa chữ "Lỗi"
            echo "<div class='result " . $class . "'>";
            echo "Kết quả: " . htmlspecialchars($ket_qua);
            echo "</div>";
        }
        ?>

    </div>

</body>
</html>