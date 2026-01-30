<?php
include 'db-connection.php';

if (isset($_POST['eventId'])) {
    $eventId = $_POST['eventId'];

    try {
        echo "id: $eventId";
        $query = "UPDATE events SET published = 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $eventId);

        if (mysqli_stmt_execute($stmt)) {
            $rowsAffected = mysqli_stmt_affected_rows($stmt);

            if ($rowsAffected > 0) {
                echo json_encode(array('success' => 'Event published successfully.'));
            } else {
                echo json_encode(array('error' => 'No rows updated. Event may not exist.'));
            }

            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(array('error' => 'Failed to execute the update statement.'));
        }
    } catch (Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => $e->getMessage()));
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(array('error' => 'Event ID is required.'));
}
mysqli_close($conn);
