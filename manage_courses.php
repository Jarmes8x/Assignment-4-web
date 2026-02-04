<?php
session_start();

$_SESSION['courses'] = $_SESSION['courses'] ?? [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
<div class="bg-white p-6 rounded shadow max-w-3xl mx-auto space-y-4">

<h2 class="text-xl font-bold">เพิ่มรายวิชา</h2>

<form action="add_course.php" method="post" class="flex gap-2">
    <input name="code" placeholder="รหัสวิชา" required class="border p-2 flex-1">
    <input name="credit" type="number" placeholder="หน่วยกิต" required class="border p-2 w-24">
    <button class="bg-blue-500 text-white px-4 rounded">เพิ่ม</button>
</form>

<hr>

<h2 class="text-xl font-bold">รายวิชาทั้งหมด</h2>

<?php if (empty($_SESSION['courses'])): ?>
<p class="text-red-500">ยังไม่มีรายวิชา</p>
<?php endif; ?>

<table class="w-full border">
<tr class="bg-gray-200">
    <th class="border p-2">รหัส</th>
    <th class="border p-2">หน่วยกิต</th>
    <th class="border p-2">เกรด</th>
    <th class="border p-2">จัดการ</th>
</tr>

<?php foreach ($_SESSION['courses'] as $code => $data): ?>
<tr>
    <td class="border p-2"><?= $code ?></td>
    <td class="border p-2"><?= $data['credit'] ?></td>
    <td class="border p-2"><?= $data['grade'] ?? '-' ?></td>
    <td class="border p-2 space-x-2">
        <form action="add_grade.php" method="post" class="inline">
            <input type="hidden" name="code" value="<?= $code ?>">
            <select name="grade" class="border">
                <option>A</option><option>B+</option><option>B</option>
                <option>C+</option><option>C</option>
                <option>D+</option><option>D</option><option>F</option>
            </select>
            <button class="bg-green-500 text-white px-2 rounded">บันทึก</button>
        </form>

        <a href="delete_course.php?code=<?= $code ?>" class="text-red-500">ลบ</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<div class="flex justify-between pt-4">
    <a href="index.php" class="text-blue-500">⬅ กลับ</a>
    <a href="reset.php" class="text-red-500">🗑️ รีเซ็ตทั้งหมด</a>
</div>

</div>
</body>
</html>
