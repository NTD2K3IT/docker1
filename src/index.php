<?php
require 'db.php';
$result = $conn->query("SELECT * FROM students");
?>

<h2>DANH SÁCH SINH VIÊN</h2>
<table border="1">
<tr>
  <th>MSSV</th>
  <th>Họ tên</th>
  <th>Lớp</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['student_code'] ?></td>
  <td><?= $row['full_name'] ?></td>
  <td><?= $row['class'] ?></td>
</tr>
<?php endwhile; ?>
</table>
