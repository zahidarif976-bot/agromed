<?php
include 'conn.php';

// echo $name;
// echo $full_name;
// echo $email_address;
// echo $password;
// echo $confirm_password;

$name = $_POST['name'];
$full_name = $_POST['full_name'];
$email_address = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if($password == $confirm_password){

$insert = mysqli_query($con, "INSERT INTO `signup` (`name`, `full_name`, `email`, `password`) 
VALUES ('$name', '$full_name', '$email_address', '$password')");


if(!$insert){
    echo '<script> alert("Data not inserted"); location.href="sign.php";</script>' ;
}else{
    echo '<script> alert("Data inserted successfully"); location.href="login.html";</script>' ;

}
}else{
    echo "Password not match";
}
?>
`