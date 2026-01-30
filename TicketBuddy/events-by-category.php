<?php
include 'db-connection.php';
try {

    $category = $_GET['category'];

    $stmt = $conn->prepare("SELECT e.id, e.title, e.category, e.startDate, e.startTime, e.venueName, i.image_path
    FROM events e
    LEFT JOIN event_images i ON e.id = i.event_id
    WHERE FIND_IN_SET(?, e.category) > 0 AND e.published = 1");
    
    $stmt->bind_param("s", $category);

    $stmt->bind_param("s", $category);

    if (!$stmt) {
        die('Query failed: ' . mysqli_error($conn));
    }

    $stmt->execute();

    $result = $stmt->get_result();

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

    $jsonEvents = json_encode($events);

    echo $jsonEvents;

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(array('error' => $e->getMessage()));
}