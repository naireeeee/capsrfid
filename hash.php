<?php
$password = "admin123"; // Change this to your password

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "Original Password: " . $password . "<br>";
echo "Hashed Password: " . $hashed_password;
?>