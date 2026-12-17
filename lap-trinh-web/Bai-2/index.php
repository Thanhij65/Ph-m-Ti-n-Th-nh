
<?php

$students = [
    [
        "name" => "Tran Thanh Tai",
        "class" => "CNTT D2025A",
        "A11" => 8,
        "A12" => 7,
        "A2" => 8
    ],
    [
        "name" => "Tran Tuan Vuong",
        "class" => "CNTT D2025A",
        "A11" => 8,
        "A12" => 8,
        "A2" => 8
    ],
    [
        "name" => "Bui Quang Anh",
        "class" => "CNTT D2025A",
        "A11" => 8,
        "A12" => 6,
        "A2" => 7.5
    ],
    [
        "name" => "Pham Van Nhat",
        "class" => "CNTT D2025A",
        "A11" => 7,
        "A12" => 8,
        "A2" => 8
    ],
    [
        "name" => "Pham Tien Thanh",
        "class" => "CNTT D2025A",
        "A11" => 8,
        "A12" => 7.5,
        "A2" => 8
    ]
];

//  tinh diem trung binh
function calculateAverage($A11, $A12, $A2) {
    return $A11 * 0.3 + $A12 * 0.3 + $A2 * 0.4;
}

//  phan loai sinh vien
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
    <title>Danh sach sinh vien</title>
</head>
<body>

<h2>Danh sach sinh vien</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Ten</th>
        <th>Lop</th>
        <th>A11 (30%)</th>
        <th>A12 (30%)</th>
        <th>A2 (40%)</th>
        <th>Diem tong ket</th>
        <th>Ket qua</th>
    </tr>

    <?php foreach ($students as $student): ?>

    <?php
        $average = calculateAverage(
            $student["A11"],
            $student["A12"],
            $student["A2"]
        );

        $result = classifyStudent($average);
    ?>

    <tr>
        <td><?= htmlspecialchars($student["name"]) ?></td>
        <td><?= htmlspecialchars($student["class"]) ?></td>
        <td><?= $student["A11"] ?></td>
        <td><?= $student["A12"] ?></td>
        <td><?= $student["A2"] ?></td>
        <td><?= number_format($average, 2) ?></td>
        <td><?= $result ?></td>
    </tr>

    <?php endforeach; ?>

</table>

</body>
</html>
