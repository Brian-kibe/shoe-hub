<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];

    $stmt = $conn->prepare("INSERT INTO customers (full_name, email, phone, gender) VALUES (?, ?, ?, ?)");

    $stmt->bind_param("ssss", $name, $email, $phone, $gender);

    if ($stmt->execute()) {

        echo "<script>
                alert('Registration Successful!');
                window.location='index.php';
              </script>";

    } else {

        echo "Error: " . $stmt->error;

    }

    $stmt->close();
    $conn->close();
}
?>