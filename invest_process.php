<?php
session_start();
include "db_conn.php"; //database

if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); exit();
}

$user = $_SESSION['user_id'];
$plan = $_POST['plan'];
$amount = $_POST['amount'];

$sql = "INSERT INTO investments(user_id, plan, amount, status) VALUES('$user','$plan','$amount','pending')";
mysqli_query($conn,$sql);

header("Location: dashboard.php?success=Investment submitted");
?>
