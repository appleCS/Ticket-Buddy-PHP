<?php

include 'db-connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $selectedCategories = isset($_POST['category']) ? implode(',', $_POST['category']) : '';
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $startTime = $_POST['startTime'];
    $endTime = $_POST['endTime'];
    $venueName = $_POST['venueName'];
    $venueAddress = $_POST['venueAddress'];

    $stmt = $conn->prepare("INSERT INTO events (title, description, category, startDate, endDate, startTime, endTime, venueName, venueAddress) 
    VALUES (?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param("sssssssss", $title, $description, $selectedCategories, $startDate, $endDate, $startTime, $endTime, $venueName, $venueAddress);
    if ($stmt->execute()) {
        echo "Record inserted successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
    $eventId = $conn->insert_id;
}

if (isset($_FILES['eventImages'])) {
    $uploadDirectory = 'uploads/';
    $uploadedFiles = [];

    foreach ($_FILES['eventImages']['name'] as $key => $name) {
        if ($_FILES['eventImages']['error'][$key] == UPLOAD_ERR_OK) {
            $tmpName = $_FILES['eventImages']['tmp_name'][$key];
            $newName = $uploadDirectory . $name;

            move_uploaded_file($tmpName, $newName);

            $stmt = $conn->prepare("INSERT INTO event_images (event_id, image_path) VALUES (?, ?)");
            $stmt->bind_param("is", $eventId, $newName);
            $stmt->execute();
            
        } else {
            echo "File upload error: " . $_FILES['eventImages']['error'][$key];
        }
    }
}