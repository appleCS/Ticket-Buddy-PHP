<?php
    // Database connection code 
    include 'db_connection.php';

    // Retrieve user data from the POST request
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $display_name = $_POST['display_name'];
    $access_level = $_POST['access_level'];
    

    // Perform basic validation
    if (empty($username) || empty($password) || empty($email) || empty($display_name) || empty($access_level) ) {
        echo "All fields are required.";
    } else {
        // Hash the password for security (you should use a more secure hashing method)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Prepare and execute an SQL statement to insert data into the database
        $stmt = $conn->prepare("INSERT INTO users (username, password, email, display_name, access_level) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $username, $email, $display_name, $access_level, $hashedPassword);

        $response = ($stmt->execute()) ? "User registration successful!" : "Error: " . $stmt->error;
        echo $response;
        // Close the prepared statement and database connection
        $stmt->close();
        $conn->close();
    }
?>