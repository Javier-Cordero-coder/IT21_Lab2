<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("db.php");

$result = mysqli_query($conn,"SELECT * FROM students");

?>

<!DOCTYPE html>

<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h2>

Welcome

<?php echo htmlspecialchars($_SESSION['user']); ?>

</h2>

<a href="add_student.php">Add Student</a> |

<a href="logout.php">Logout</a>

<h3>Student List</h3>

<table border="1">

<tr>

<th>ID</th>

<th>Student ID</th>

<th>Full Name</th>

<th>Email</th>

<th>Course</th>

<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo htmlspecialchars($row['id']); ?></td>

<td><?php echo htmlspecialchars($row['student_id']); ?></td>

<td><?php echo htmlspecialchars($row['fullname']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['course']); ?></td>

<td>

<a href="delete_student.php?id=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</body>

</html>