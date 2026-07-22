<?php

session_start();

ini_set("display_errors",1);
error_reporting(-1);

if(!isset($_SESSION["admin_id"]))
{
    header("Location:adminlogin.php");
    exit();
}

$ct=new mysqli("localhost","root","Root@123","gallery");

if($ct->connect_error)
{
    die("Connection Failed");
}

$id=$_GET["id"];

$sql="DELETE FROM customer WHERE id=?";
$stmt=$ct->prepare($sql);
$stmt->bind_param("i",$id);

if($stmt->execute())
{
    header("Location:admindashboard.php");
    exit();
}
else
{
    echo "Delete Failed";
}

?>