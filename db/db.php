<?php
// Start session (if needed, depending on your structure)
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database configuration
    define("DBNAME", "profile");
    define("DBUSER", "root");
    define("DBPASS", "");

    // Create connection
    $conn = new mysqli("localhost", DBUSER, DBPASS, DBNAME);

    // Check connection
    if ($conn->connect_error) {
        die(json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]));
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, phone, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $subject, $phone, $message);

    // Set parameters and execute
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Message sent successfully!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);
    }

    // Close connections
    $stmt->close();
    $conn->close();
    exit; // Ensure the script stops here after returning the response
}
?>
