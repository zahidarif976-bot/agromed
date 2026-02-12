<?php
session_start();

// If logout confirmation already clicked
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    session_destroy();
    header("Location: index.php");
    exit();
}

// If cancel chosen
if (isset($_GET['confirm']) && $_GET['confirm'] === 'no') {
    header("Location: index.php");
    exit();
}
?>

<script>
// Only show confirm if no choice has been made yet
if (!window.location.search.includes("confirm")) {
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "?confirm=yes";
    } else {
        window.location.href = "?confirm=no";
    }
}
</script>
