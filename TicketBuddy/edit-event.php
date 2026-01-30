<?php
include 'db-connection.php';

try {
    if (isset($_GET['id'])) {
        $eventId = $_GET['id'];

        $query = "SELECT * FROM events WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $eventId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $title = $row['title'];
            $description = $row['description'];
            $startDate = $row['startDate'];
            $endDate = $row['endDate'];
            $startTime = $row['startTime'];
            $endTime = $row['endTime'];
            $venueName = $row['venueName'];
            $venueAddress = $row['venueAddress'];
            $category = $row['category'];

            // $categoryLabels = getCategoryLabels(explode(',', $row['category']));

            $eventData = array(
                'title' => $title,
                'description' => $description,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'startTime' => $startTime,
                'endTime' => $endTime,
                'venueName' => $venueName,
                'venueAddress' => $venueAddress,
                'category' => $category,
                // 'categoryLabels' => $categoryLabels,
            );
            $jsonData = json_encode($eventData);
            
            echo  $jsonData;
            
        } else {
            echo "Event not found.";
        }
    }
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(array('error' => $e->getMessage()));
}

mysqli_close($conn);


// function getCategoryMapping()
// {
//     return array(
//         1 => "Business & Professional",
//         2 => "Charity & Cause",
//         3 => "Community & Culture",
//         4 => "Education & Career",
//         5 => "Family & Wellness",
//         6 => "Fashion & Beauty",
//         7 => "Entertainment",
//         8 => "Performing & Visual Arts",
//         9 => "Food & Drink",
//         10 => "Home & Lifestyle",
//         11 => "Health & Wellbeing",
//         12 => "Religious",
//         13 => "Science & Technology",
//         14 => "Sports & Fitness",

//     );
// }

// function getCategoryLabels($category)
// {
//     $categoryMapping = getCategoryMapping();
//     $labels = array();

//     foreach ($category as $value) {
//         $labels[] = $categoryMapping[$value] ?? 'Unknown';
//     }

//     return $labels;
// }
// 