<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bookshop";
$conn = new mysqli($servername, $username, $password, $dbname) or die("cant connect");
mysqli_set_charset($conn,"utf8");
$post=array("ธรรมดา","ลงทะเบียน","ems");
if(!$conn){
    die("การเชื่อมต่อฐานข้อมูลล้มเหลว : " . mysqli_connect_error($conn));
}
?>
