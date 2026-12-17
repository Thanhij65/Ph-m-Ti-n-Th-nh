
<?php

$name = "";
$class = "";
$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lay du lieu tu form
    $name = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");

    $A11 = $_POST["A11"] ?? "";
    $A12 = $_POST["A12"] ?? "";
    $A2 = $_POST["A2"] ?? "";

    // Kiem tra du lieu
    if ($name == "" || $class == "") {
        $error = "Ten va lop khong duoc de trong!";
    } elseif (
        !is_numeric($A11) ||
        !is_numeric($A12) ||
        !is_numeric($A2)
    ) {
        $error = "Diem phai la so!";
    } elseif (
        $A11 < 0 || $A11 > 10 ||
        $A12 < 0 || $A12 > 10 ||
        $A2 < 0 || $A2 > 10
    ) {
        $error = "Diem phai nam trong khoang tu 0 den 10!";
    } else {

        // Tinh diem tong ket
        $average = calculateAverage($A11, $A12, $A2);

        // Phan loai
        $classification = classifyStudent($average);

        $result = "Sinh vien: " . htmlspecialchars($name)
                . "<br>Diem tong ket: " . number_format($average, 2)
                . "<br>Xep loai: " . $classification;
    }
}

// Ham tinh diem
function calculateAverage($A11, $A12, $A2) {
    return $A11 * 0.3 + $A12 * 0.3 + $A2 * 0.4;
}

// Ham phan loai
function classifyStudent($average) {
    if ($average >= 8) {
        return "Gioi";
    } elseif ($average >= 6.5) {
        return "Kha";
    } elseif ($average >= 5) {
        return "Trung binh";
    } else {
        return "Khong dat";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhap thong tin sinh vien</title>
</head>
<body>

<h2>Form nhap thong tin sinh vien</h2>

<form method="POST" action="">

    <label>Ten sinh vien:</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Lop:</label><br>
    <input type="text" name="class" required>
    <br><br>

    <label>Diem A11:</label><br>
    <input type="number" name="A11" min="0" max="10"
           step="0.01" required>
    <br><br>

    <label>Diem A12:</label><br>
    <input type="number" name="A12" min="0" max="10"
           step="0.01" required>
    <br><br>

    <label>Diem A2:</label><br>
    <input type="number" name="A2" min="0" max="10"
           step="0.01" required>
    <br><br>

    <button type="submit">Tinh diem</button>

</form>

<br>

<?php if ($error != ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php if ($result != ""): ?>
    <h3>Ket qua:</h3>
    <p><?= $result ?></p>
<?php endif; ?>

</body>
</html>
