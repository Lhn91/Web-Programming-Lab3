<?php
$filename = 'task.txt';
$task = [];
if(file_exists($filename)){
    $file_content = file_get_contents($filename);
    $task = explode("\n", $file_content);
    $task = array_filter($task);
} else{
    file_put_contents($filename, '');
}
#POST request
if( isset($_POST['new_task']) && !empty($_POST['new_task'])){
    $new_task = $_POST['new_task'];
    $clean_task = trim(htmlspecialchars($new_task)); #security XSS
    $task[] = $clean_task;
    $data_to_save = implode("\n", $task);
    file_put_contents($filename, $data_to_save);
    header('Location: index.php');
    exit;
}

#GET request
if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])){
    $id_to_delete = $_GET['id'];
    if(is_numeric($id_to_delete) && isset($task[$id_to_delete])){
        array_splice($task, $id_to_delete, 1);
        $data_to_save = implode("\n", $task);
        file_put_contents($filename, $data_to_save);
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 5: To-Do List</title>
    <style>
        /* CSS*/
        body { font-family: Arial, sans-serif; container: 800px; margin: 20px auto; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        h1, h2 { text-align: center; }
        form { display: flex; margin-bottom: 20px; }
        form input[type="text"] { flex-grow: 1; padding: 8px; }
        form button { padding: 8px 12px; }
        ul { list-style-type: none; padding: 0; }
        li { display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #eee; }
        li:last-child { border-bottom: none; }
        li a { color: red; text-decoration: none; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Ứng dụng To-Do List</h1>

        <h2>Thêm công việc mới</h2>
        
        <form method="post" action="index.php">
            <input type="text" name="new_task" placeholder="Nhập tên công việc...">
            <button type="submit">Thêm</button>
        </form>

        <h2>Danh sách công việc</h2>
        
        <ul>
            <?php
            // Kiểm tra xem mảng $tasks có rỗng không
            if (!empty($task)) {
                
                // Dùng vòng lặp foreach để duyệt qua mảng $tasks
                // $index là "vị trí" (0, 1, 2, ...)
                // $task là "giá trị" (ví dụ: 'Làm bài tập')
                foreach ($task as $index => $task):
            ?>
                
                <li>
                    <span>
                        <?php 
                          // Luôn dùng htmlspecialchars() khi HIỂN THỊ dữ liệu
                          // để đảm bảo an toàn!
                          echo htmlspecialchars($task); 
                        ?>
                    </span>
                    
                    <a href="index.php?action=delete&id=<?php echo $index; ?>">Xóa</a>
                </li>

            <?php
                endforeach; // Kết thúc vòng lặp foreach
            
            } else {
                // Nếu không có công việc nào
                echo "<li>Chưa có công việc nào.</li>";
            }
            ?>
        </ul>

    </div>

</body>
</html>
