<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("connect.php");

$mobile = $_POST['mobile'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if ($mobile === '' || $password === '' || $role === '') {
    echo '<script>alert("Please provide mobile, password, and role."); window.location="../";</script>';
    exit;
}

$stmt = $connect->prepare("
    SELECT id, name, mobile, password, role, address, photo, status, votes 
    FROM user 
    WHERE mobile = ? AND role = ?
");
$stmt->bind_param("ss", $mobile, $role);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $userdata = $result->fetch_assoc();

    if (password_verify($password, $userdata['password'])) {
        $_SESSION['userdata'] = $userdata;

        $groups = $connect->query("SELECT * FROM user WHERE role = 2");
        if ($groups) {
            $_SESSION['groupsdata'] = $groups->fetch_all(MYSQLI_ASSOC);
        }

        header("Location: ../routes/dashboard.php");
        exit;
    } else {
        echo '<script>alert("Incorrect password!"); window.location="../";</script>';
        exit;
    }
} else {
    echo '<script>alert("User not found!"); window.location="../";</script>';
    exit;
}
?>
