<?php

session_start();

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM `user` WHERE username = ? AND password = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ss", $username, $password);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $_SESSION["username"] = $username;

        header("Location: dashboard.php");
        exit();

    } else {

        echo "<script>
                alert('Invalid username or password');
                window.location.href='index.php';
              </script>";
    }

    $stmt->close();
    $conn->close();
}

?>