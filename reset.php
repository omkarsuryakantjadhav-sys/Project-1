<?php
require_once 'dp.php';

$email = "harsh@gmail.com";
$newPassword = "harsh";

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "UPDATE user SET password = ? WHERE email = ?"
);

$stmt->bind_param("ss", $hash, $email);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo "Password reset successful!";
} else {
    echo "Password reset failed. Check the email.";
}

$stmt->close();
$conn->close();
?>