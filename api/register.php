<?php
include("connect.php");

$name = $_POST['name'];
$mobile = $_POST['mobile'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'];
$address = $_POST['address'];
$image = $_FILES['photo']['name'];
$tmp_name = $_FILES['photo']['tmp_name'];
$role = $_POST['role'];

if ($password === $cpassword) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $target_dir = "../uploads/";
    $target_file = $target_dir . basename($image);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($imageFileType, $allowed_types)) {
        if (move_uploaded_file($tmp_name, $target_file)) {
            $stmt = $connect->prepare("INSERT INTO user (name, mobile, password, address, photo, role, status, votes) VALUES (?, ?, ?, ?, ?, ?, 0, 0)");
            $stmt->bind_param("ssssss", $name, $mobile, $hashed_password, $address, $image, $role);
            
            if ($stmt->execute()) {
                echo '<script>alert("Registration Successful!"); window.location="../";</script>';
            } else {
                echo '<script>alert("Database error!"); window.location="../routes/register.html";</script>';
            }

            $stmt->close();
        } else {
            echo '<script>alert("Failed to upload image!"); window.location="../routes/register.html";</script>';
        }
    } else {
        echo '<script>alert("Invalid image type!"); window.location="../routes/register.html";</script>';
    }
} else {
    echo '<script>alert("Password and confirm password do not match!"); window.location="../routes/register.html";</script>';
}

$connect->close();
?>
