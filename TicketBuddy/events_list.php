<?php
// Database connection code 
include 'db_connection.php';

// Retrieve events from the database
$stmt = $conn->prepare("SELECT id, title FROM events");
$stmt->execute();
$events = $stmt->get_result();
$stmt->close();

// Display events with edit links
while ($row = $events->fetch_assoc()) {
    echo "<a href='edit_event.php' onclick='setEventId({$row['id']})'>Edit " . $row['title'] . "</a><br>";
}

?>

// JavaScript function
<script>
function setEventId(eventId) {
    sessionStorage.setItem('event_id', eventId); // Store in sessionStorage for temporary use
}
</script>