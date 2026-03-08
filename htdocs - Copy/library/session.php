<?php 
session_start();
if (!isset($_SESSION['id'])){
header('location:index.php');
}
$id_session=$_SESSION['id'];
//$_SESSION['lv']="Hello";
//$print_r($_SESSION); 
?>