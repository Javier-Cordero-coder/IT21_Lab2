<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("db.php");

if(isset($_POST['add'])){

    $student_id=trim($_POST['student_id']);
    $fullname=trim($_POST['fullname']);
    $email=trim($_POST['email']);
    $course=trim($_POST['course']);
    $course_description=trim($_POST['course_description']);

    if(
        empty($student_id)||
        empty($fullname)||
        empty($email)||
        empty($course)
    ){
        die("Please complete all fields.");
    }

    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        die("Invalid Email.");
    }

    $stmt=$conn->prepare("INSERT INTO students(student_id,fullname,email,course,course_description)
    VALUES(?,?,?,?,?)");

    $stmt->bind_param(
        "sssss",
        $student_id,
        $fullname,
        $email,
        $course,
        $course_description
    );

    $stmt->execute();

    header("Location: dashboard.php");
    exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Add Student</title>

</head>

<body>

<h2>Add Student</h2>

<form method="POST">

Student ID

<input
type="text"
name="student_id"
required>

<br>

Full Name

<input
type="text"
name="fullname"
required>

<br>

Email

<input
type="email"
name="email"
required>

<br>

Course

<input
type="text"
name="course"
required>

<br>

Course Description

<input
type="text"
name="course_description"
required>

<br><br>

<button
type="submit"
name="add">

Add Student

</button>

</form>

</body>

</html>