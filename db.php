<?php
$conn=new mysqli("localhost","root","","restaurant_db");
if(!$conn){
    echo "<script>alert('database not connected')</script>";
} 
session_start();
?>