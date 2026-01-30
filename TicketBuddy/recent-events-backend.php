<?php
include 'db-connection.php';
try {
    $query = "SELECT e.*, i.image_path 
    FROM events e
    LEFT JOIN event_images i ON e.id = i.event_id 
    ORDER BY e.startDate DESC LIMIT 4";
    // $query = "SELECT * FROM events ORDER BY startDate DESC LIMIT 4";
    $stmt = mysqli_prepare($conn, $query);

    

    if (!$stmt) {
        die('Query failed: ' . mysqli_error($conn));
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $events = array();
    $categoryMapping = array(
        1 => "Business & Professional",
        2 => "Charity & Cause",
        3 => "Community & Culture",
        4 => "Education & Career",
        5 => "Family & Wellness",
        6 => "Fashion & Beauty",
        7 => "Entertainment",
        8 => "Performing & Visual Arts",
        9 => "Food & Drink",
        10 => "Home & Lifestyle",
        11 => "Health & Wellbeing",
        12 => "Religious",
        13 => "Science & Technology",
        14 => "Sports & Fitness",
    );

    while ($row = mysqli_fetch_assoc($result)) {
        $row['startDate'] = date('Y-m-d', strtotime($row['startDate']));
        $row['startTime'] = date('H:i:s', strtotime($row['startTime']));
        $events[] = $row;
    }

    foreach ($events as &$event) {
        if (isset($event['category']) && !empty($event['category'])) {
            $categoryValues = explode(',', $event['category']);
            $categoryLabels = array_map(function ($value) use ($categoryMapping) {
                return isset($categoryMapping[$value]) ? $categoryMapping[$value] : 'Unknown';
            }, $categoryValues);

            $event['categoryLabels'] = implode(', ', $categoryLabels);
        } else {
            $event['categoryLabels'] = 'Unknown';
        }
    }
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $events[] = $row;
        }
    }

    $jsonEvents = json_encode($events);

    echo $jsonEvents;

    mysqli_close($conn);

} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error, server script error');
    echo json_encode(array('error' => $e->getMessage()));
}