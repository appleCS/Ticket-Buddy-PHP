<?php

include 'db-connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $eventId = $_POST['eventId'];
    $ticketId = $_POST['ticketId'];
    try {
        $query = "DELETE FROM tickets WHERE id = ? AND event_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $ticketId, $eventId);

        if (mysqli_stmt_execute($stmt)) {
            $rowsAffected = mysqli_stmt_affected_rows($stmt);


                if ($rowsAffected > 0) {
                    echo json_encode(['status' => 'success', 'message' => 'Ticket deleted successfully']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Ticket not found or could not be deleted']);
                }
           
                mysqli_stmt_close($stmt);
            
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error preparing statement']);
        }
    } catch (Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => $e->getMessage()));
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method', 'request_method' => $_SERVER['REQUEST_METHOD']]);
}
