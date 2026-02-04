<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>GPA System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">
<div class="bg-white p-8 rounded shadow text-center space-y-4">
    <h1 class="text-2xl font-bold">ระบบคำนวณ GPA</h1>
    <a href="manage_courses.php" class="block bg-blue-500 text-white px-4 py-2 rounded">จัดการรายวิชา</a>
    <a href="gpa_calculator.php" class="block bg-green-500 text-white px-4 py-2 rounded">แสดง GPA</a>
</div>
</body>
</html>
