<?php
session_start();

$map = [
    "A"=>4,"B+"=>3.5,"B"=>3,"C+"=>2.5,
    "C"=>2,"D+"=>1.5,"D"=>1,"F"=>0
];

$total = 0;
$credits = 0;

if (!empty($_SESSION['courses'])) {
    foreach ($_SESSION['courses'] as $c) {
        if (isset($c['grade'])) {
            $total += $map[$c['grade']] * $c['credit'];
            $credits += $c['credit'];
        }
    }
}

$gpa = $credits ? round($total/$credits,2) : 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>GPA</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">
<div class="bg-white p-8 rounded shadow text-center space-y-4">
    <h1 class="text-2xl font-bold">GPA ของคุณ</h1>
    <p class="text-4xl"><?= $gpa ?></p>
    <a href="index.php" class="text-blue-500">⬅ กลับ</a>
</div>
</body>
</html>
