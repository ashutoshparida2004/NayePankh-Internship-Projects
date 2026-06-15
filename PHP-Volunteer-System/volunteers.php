<?php

include "db.php";

$result = mysqli_query($conn,"SELECT * FROM volunteers");

?>

<!DOCTYPE html>
<html>
<head>
<title>Volunteer List</title>
</head>
<body>

<h2>Registered Volunteers</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Skills</th>
<th>City</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['skills']; ?></td>
<td><?php echo $row['city']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>