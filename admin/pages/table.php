<?php
include('../../includes/connect.php');

$result = $conn->query("SELECT * FROM student");
?>

<table border="1" cellpadding="10">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Date</th></tr>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?= $row['admissionNo']; ?></td>
  <td><?= $row['firstName']; ?></td>
  <td><?= $row['sex']; ?></td>
  <td><?= $row['age']; ?></td>
</tr>
<?php } ?>
</table>

