<?php
session_start();
require_once 'dp.php';

// REGISTER
if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $check = $conn->prepare(
        "SELECT id FROM user WHERE email = ?"
    );

    $check->bind_param("s", $email);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {
        die("Email already registered!");
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO user (name, email, password)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $name, $email, $hash);

    if ($stmt->execute()) {
        echo "Registration successful!";
        header(location:index.php);
        exit();
    } else {
        echo "<script>alert('Registration failed:');</script> " . $stmt->error;
    }

    exit();
}


// LOGIN
if (isset($_POST['sb'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, name, email, password
         FROM user WHERE email = ? LIMIT 1"
    );

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            header("Location: welcome.html");
            exit();

        } else {
            echo "<script>alert('Incorrect password!');
            history.back();</script>";
            
        }

    } else {
        echo "<script>alert('Email not found!');
        history.back();</script>";
        
    }

    $stmt->close();
}

$conn->close();
?>