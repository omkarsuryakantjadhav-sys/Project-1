<?php
header("Content-Type: application/json");
require_once "db.php";
$response = ["success" => false, "message" => ""];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$pass = $_POST["password"] ?? "";
if ($name === "" || $email === "" || $pass === "") {
$response["message"] = "All fields are required";
echo json_encode($response);
exit;
}
// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
$response["message"] = "Email already registered";
$stmt->close();
echo json_encode($response);
exit;
}
$stmt->close();
// Hash password
$hashed = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?
$stmt->bind_param("sss", $name, $email, $hashed);
if ($stmt->execute()) {
$response["success"] = true;
$response["message"] = "Account created successfully";
} else {
$response["message"] = "Something went wrong";
}
$stmt->close();
}
echo json_encode($response);
?>