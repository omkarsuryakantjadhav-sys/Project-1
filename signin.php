<?php
header("Content-Type: application/json");
require_once "db.php";
$response = ["success" => false, "message" => ""];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$email = trim($_POST["email"] ?? "");
$pass = $_POST["password"] ?? "";
if ($email === "" || $pass === "") {
$response["message"] = "Email and password are required";
echo json_encode($response);
exit;
}
$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email =
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
$response["message"] = "Invalid email or password";
$stmt->close();
echo json_encode($response);
exit;
}
$user = $result->fetch_assoc();
$stmt->close();
if (!password_verify($pass, $user["password"])) {
$response["message"] = "Invalid email or password";
echo json_encode($response);
exit;
}
// Start session and store user info
session_start();
$_SESSION["user_id"] = $user["id"];
$_SESSION["user_name"] = $user["name"];
$_SESSION["user_email"]= $user["email"];
$response["success"] = true;
$response["message"] = "Login successful";
}
echo json_encode($response);
?>