<?php
$conn = mysqli_connect("localhost", "root", "", "collage");

if (!$conn) {
    die("Connection failed");
}

$name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO student_information (name, email) VALUES ('$name', '$email')";

if (mysqli_query($conn, $sql)) {
    echo "Data Inserted Successfully";
} else {
    echo "Error";
}

mysqli_close($conn);
?>