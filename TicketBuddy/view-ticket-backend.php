<?php
include 'db-connection.php';

try {
    $eventId = $_GET['id'];

    $query = "SELECT *
            FROM tickets 
            WHERE event_id = ?";

    $stmt = mysqli_prepare($conn, $query);

    if (!$stmt) {
        die('Query failed: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $eventId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $tickets = array();

    while ($row = mysqli_fetch_assoc($result)) {

        $salesStartDate = isset($row['sales_start_date']) ? strtotime($row['sales_start_date']) : null;
        $salesEndDate = isset($row['sales_end_date']) ? strtotime($row['sales_end_date']) : null;

        $currentDate = time();

        if ($salesStartDate !== null && $salesEndDate !== null && $currentDate >= $salesStartDate && $currentDate <= $salesEndDate && $row['quantity'] > 0) {
            $row['purchase_access'] = true;
        } else {
            $row['purchase_access'] = false;
        }
        if ($row['price'] == 0.00) {
            $row['price'] = 0.00;
        }

        $tickets[] = $row;
    }

    $jsonTickets = json_encode($tickets);

    echo $jsonTickets;

    mysqli_close($conn);

} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(array('error' => $e->getMessage()));
}

