<?php

$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "knoxed_test";
$conn = mysqli_connect($localhost,$username,$password,$dbname);
if(!$conn){
    echo "ERROR ".mysqli_error($conn);
}
?>