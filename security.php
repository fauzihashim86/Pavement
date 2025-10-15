<?php
if(session_id() == '') {
	session_start();
}
$sitename = "Pavement Management System";
$sitelogo = "mtd_logo.png";
$sitelogo2 = "terra.png";
$title = "";
require "include/function.php";
if(isset($_GET['id'])) {
  $id = $_GET['id'];
	if($id != "profile"){
		$result = executeQuery("SELECT menu_icon,menu_desc FROM menu WHERE menu_id='$id'");
		if($result->rowCount() > 0){
			$row = $result->fetch();
			if($id == 5 && isset($_GET['task'])){
				$title = ucfirst($_GET['task'])." List";
			} else {
				$subtitle = "<i class='".$row['menu_icon']."'></i> ".$row['menu_desc'];
				$title = $row['menu_desc'];
			}
		} else {
			$subtitle = "<i class=\"fas fa-exclamation-triangle\"></i> Error Page";
			$title = "Error Page";
		}
	} else {
		$subtitle = "<i class=\"fas fa-user\"></i> Profile";
		$title = "Profile";
	}
} else {
	if(isset($_SESSION['login'])){
		$subtitle = "<i class=\"fas fa-tachometer-alt\"></i> Dashboard";
		$title = "Dashboard";
	} else {
		$title = "Login";
	}
}
?>
