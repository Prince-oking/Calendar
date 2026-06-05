<?php
session_start();
$error="";
$name = $_POST['name'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$gender = $_POST['gender'];
$bdate = $_POST['bdate'];
$civilstatus = $_POST['civilstatus'];

if($name == "") $error.= "Please enter your name <br>";
if($email == "") $error.= "Please enter your email address <br>";
if($username == "") $error.= "Please enter your username <br>";
if($password == "") $error.= "Please enter your password <br>";
if($gender == "") $error.= "Please select your gender <br>";
if($bdate == "") $error.= "Please enter your birthdate <br>";
if($civilstatus == "") $error.= "Please select your civil status <br>";
if($error=="") $error = "Registration Successful";

$_SESSION['error'] =  $error;
header("location: registration.php");
?>