<?php
// Dữ liệu sách (mô phỏng)
$books = [];
for ($i = 1; $i <= 100; $i++) {
    $books[] = [
        'stt' => $i,
        'tensach' => "Tensach$i",
        'noidung' => "Noidung$i"
    ];
}

// Số dòng trên mỗi trang
$rows_per_page = 10;

// Trang hiện tại
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Tổng số trang
$total_pages = ceil(count($books) / $rows_per_page);

// Vị trí bắt đầu
$start_index = ($current_page - 1) * $rows_per_page;

// Dữ liệu của trang hiện tại
$current_page_books = array_slice($books, $start_index, $rows_per_page);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sách</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 900px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .pagination {
            text-align: center;
        }

        .pagination a {
            display: inline-block;
            padding: 8px 14px;
            margin: 0 3px;
            border-radius: 5px;
            border: 1px solid #007bff;
            color: #007bff;
            text-decoration: none;
            transition: all 0.2s;
        }

        .pagination a:hover {
            background-color: #007bff;
            color: white;
        }

        .pagination a.current {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Danh sách sách</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sách</th>
                    <th>Nội dung sách</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($current_page_books as $book): ?>
                    <tr>
                        <td><?= $book['stt'] ?></td>
                        <td><?= $book['tensach'] ?></td>
                        <td><?= $book['noidung'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Phân trang -->
        <div class="pagination">
            <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                <a href="?page=<?= $page ?>" class="<?= ($page == $current_page) ? 'current' : '' ?>">
                    <?= $page ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</body>
</html>
