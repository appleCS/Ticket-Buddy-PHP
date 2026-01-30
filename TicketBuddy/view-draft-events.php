<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <!-- <link rel="stylesheet" href="draft-events-page.css"> -->
    <title>Your Website</title>
    <style>
        .container {
            display: grid;
            grid-template-areas:
                "a b c"
                "a b c"
                "f f f";
            grid-template-rows: auto 1fr auto;
            grid-template-columns: 20% 70% 10%;
            /* height: 100vh; */
        }

        .nav-container {
            grid-area: a;
            padding: 20px;
            background-color: #333;
            color: white;
        }

        main {
            grid-area: b;
            padding: 20px;
        }

        .footer-container {
            grid-area: f;
        }
    </style>
</head>

<body>
    <?php include('dashboard-header.html'); ?>

    <div class="container">
        <?php include('dashboard-navigation.html'); ?>

        <main>
            <div id="eventContainer">

                <!-- Events will be dynamically added here -->
            </div>
        </main>

    </div>
    <?php include('dashboard-footer.html'); ?>

    <script>
        $(document).ready(function () {
            $.ajax({
                type: "GET",
                url: "get-draft-events.php",
                success: function (data) {
                    console.log("Received data:", data);  //To Inspect the Data
                    //console.log("Category Labels:", event.categoryLabels);
                    var events = JSON.parse(data);

                    for (var i = 0; i < events.length; i++) {
                        var event = events[i];
                        console.log("Current Event:", event);
                        var eventDiv = $("<div>");
                        eventDiv.html(`
                        <div class="card">
                            <h2>${event.title}</h2>
                            <p><strong>Category: ${event.categoryLabels || 'Unknown'}</p>
                            <p><strong>Date:</strong> ${event.startDate || ''}</p>
                            <p><strong>Time:</strong> ${event.startTime || ''}</p>
                            <p><strong>Venue:</strong> ${event.venueName || ''}</p>
                            <a href="view-edit-event.php?id=${event.id}">Edit Event</a>
                        </div>
                    `);
                        $("#eventContainer").append(eventDiv);

                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error fetching events:", error);
                }
            });
        });
    </script>

</body>

</html>