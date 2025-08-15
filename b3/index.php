<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Nhập dữ liệu</title>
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
        .form-container {
            background-color: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 320px;
            text-align: center;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Nhập dữ liệu</h2>
        <form action="ketqua.php" method="post">
            <label>Số thứ nhất:
                <input type="number" name="num1" required>
            </label><br>
            <label>Số thứ hai:
                <input type="number" name="num2" required>
            </label><br>
            <label>Phép tính:
                <select name="operation" required>
                    <option value="">--Chọn phép tính--</option>
                    <option value="tong">Cộng</option>
                    <option value="hieu">Trừ</option>
                    <option value="tich">Nhân</option>
                    <option value="thuong">Chia</option>
                    <option value="nguyento">Kiểm tra số nguyên tố (số 1)</option>
                    <option value="sochan">Kiểm tra số chẵn (số 1)</option>
                </select>
            </label><br>
            <button type="submit">Tính</button>
        </form>
    </div>
</body>
</html>
