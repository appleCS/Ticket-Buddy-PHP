<?php
include 'db-connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $event_id = $_POST['eventId'];
        $ticketTitle = $_POST['ticketTitle'];
        $ticketDescription = $_POST['ticketDescription'];
        $ticketTier = $_POST['ticketTier'];
        $ticketCategory = $_POST['ticketCategory'];
        $ticketPrice = $_POST['ticketPrice'];
        $salesStartDate = $_POST['salesStartDate'];
        $salesEndDate = $_POST['salesEndDate'];


        $query = "INSERT INTO tickets (event_id, title, description, tier_name, category, price, sales_start_date, sales_end_date)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "issssdss", $event_id, $ticketTitle, $ticketDescription, $ticketTier, $ticketCategory, $ticketPrice, $salesStartDate, $salesEndDate);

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