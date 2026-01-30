<?php
include 'db-connection.php';
if (isset($_GET['eventId'])) {
    $eventId = $_GET['eventId'];
    try {

        // $tickets = getTicketsForEvent($eventId);
        $query = "SELECT * FROM tickets WHERE event_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $eventId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $tickets = array();

        while ($row = mysqli_fetch_assoc($result)) {
            $tickets[] = $row;
        }

        $jsonTickets = json_encode($tickets);

        echo $jsonTickets;

        mysqli_close($conn);

    } catch (Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => $e->getMessage()));
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(array('error' => 'Event ID is required.'));
}

// function getTicketsForEvent($eventId)
// {
//     try {
//         include 'db-connection.php';
//     $query = "SELECT * FROM tickets WHERE event_id = ?";
//     $stmt = mysqli_prepare($conn, $query);
//     mysqli_stmt_bind_param($stmt, "i", $eventId);
//     mysqli_stmt_execute($stmt);

//     $result = mysqli_stmt_get_result($stmt);
//     $tickets = array();

//     while ($row = mysqli_fetch_assoc($result)) {
//         $tickets[] = $row;
//     }

//     return $tickets;
//     } catch (Exception $e) {
//         throw new Exception("Error executing database query: " . $e->getMessage());
//     }

// }

?>