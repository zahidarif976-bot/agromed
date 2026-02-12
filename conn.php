<?php

$host = 'localhost';
$username = 'root';
$password = '';
$db_name = 'agromed';

$con = mysqli_connect($host,$username,$password,$db_name);
if(!$con){
    echo 'data base conneting error';
}

?>