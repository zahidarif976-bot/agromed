 <?php
//  error_reporting(E_ALL);
// ini_set('display_errors', 1);
//   include 'conn.php';

//     $email = $_POST['em'];
//     $password = $_POST['pas'];
//     echo $email;
//     echo $password;
//     $get = mysqli_query($con, "SELECT * FROM signup WHERE email = '$email' ");
//    $count = mysqli_num_rows($get);
//    if($count > 0){
//     $row = mysqli_fetch_array($get);
//     $db_pass = $row['password'];
//     if ($password === $db_pass) {
//             session_start();    
//             $_SESSION['User_id'] = $row['id'];
//         if ($row['role'] === 'admin') {
//             echo "<script>alert('Welcome MR.Admin to site'); window.location.href = 'admin.php';</script>";
//         } else {
//             echo "<script>alert('User Login Successful'); window.location.href = 'index.php';</script>";
//         }
//     } else {
//         echo "<script>alert('Password Incorrect'); window.location.href = 'login.php';</script>";
//     }
// } else {
//     echo "<script>alert('Email Not Registered'); window.location.href = 'signup.php';</script>";
// }

error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'conn.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['em']);
    $password = trim($_POST['pas']);

    $query = "SELECT * FROM signup WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($con, $query);

    if (!$result) {
        die("Database error: " . mysqli_error($con));
    }

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $db_pass = $row['password'];
        $role = strtolower(trim($row['role']));

        // Check password (plain or hashed)
        if (password_verify($password, $db_pass) || $password === $db_pass) {
            $_SESSION['User_id'] = $row['id'];
            $_SESSION['User_email'] = $row['email'];
            $_SESSION['User_name'] = $row['name'];
            $_SESSION['User_role'] = $role;

            // Redirect based on role (use PHP header)
            if ($role === 'admin') {
                $_SESSION['is_admin'] = true;
                header("Location: admin.php");
                exit;
            } else {
                $_SESSION['is_admin'] = false;
                header("Location: index.php");
                exit;
            }

        } else {
            echo "<script>alert('Password Incorrect'); window.location.href='login.php';</script>";
            exit;
        }

    } else {
        echo "<script>alert('Email Not Registered'); window.location.href='signup.php';</script>";
        exit;
    }
}
?> 