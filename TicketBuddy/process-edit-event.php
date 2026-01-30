<?php
include 'db-connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $eventId = $_POST['eventId']; 
        $title = $_POST['title'];
        $description = $_POST['description'];
        $startDate = $_POST['startDate'];
        $endDate = $_POST['endDate'];
        $startTime = $_POST['startTime'];
        $endTime = $_POST['endTime'];
        $venueName = $_POST['venueName'];
        $venueAddress = $_POST['venueAddress'];
        $categories = implode(',', $_POST['category']);

        $query = "UPDATE events SET title=?, description=?, startDate=?, endDate=?, startTime=?, endTime=?, venueName=?, venueAddress=?, category=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssssssssi", $title, $description, $startDate, $endDate, $startTime, $endTime, $venueName, $venueAddress, $categories, $eventId);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(array('success' => true));
        } else {
            echo json_encode(array('success' => false, 'error' => mysqli_error($conn)));
        }

        mysqli_stmt_close($stmt);
    } catch (Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('success' => false, 'error' => $e->getMessage()));
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(array('success' => false, 'error' => 'Invalid request method'));
}

mysqli_close($conn);
?>
