<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <title>Events</title>
</head>

<body>
    <section class="Maincat">
<div class="navbar">
        <div class="navbar-brand">
        <img src="images/logo1-removebg-preview.png" alt=""> 
        </div>
       
      <div class="nav-links">
        <a href="Home.html">Home</a>
        <a href="How.html">How It Works</a>
        <a href="features.html">Features</a>
        <a href="#support">Support</a>
        <a href="#blog">Blog</a>
        <a href="aboutus.html">About</a>
      </div>

     <div class="navbar-button">
        <!-- <button>Create Event</button> -->
        <button id="loginButton">Login</button>
     </div>

    </div>
    <div class="categorytitle">
    <h1>Events</h1>
    </div>
    <div id="eventContainer"></div>
    </section>
    <script>

        $(document).ready(function () {
            // Get the category parameter from the URL
            var category = <?php echo isset($_GET['category']) ? $_GET['category'] : 'null'; ?>;
            if (category) {
                $.ajax({
                    type: 'GET',
                    url: 'events-by-category.php?category=' + category,
                    success: function (data) {
                        console.log("Received event data:", data);

                        var events = JSON.parse(data);
                       
                        for (var i = 0; i < events.length; i++) {
                        var event = events[i];
                        console.log("Current Event:", event);
                        var eventDiv = $("<div>");
                        eventDiv.html(`
                        <div class="card">
                            <h2>${event.title}</h2>
                            <p><strong>Category:</strong> ${event.categoryLabels || 'Unknown'}</p>
                            <p><strong>Date:</strong> ${event.startDate || ''}</p>
                            <p><strong>Time:</strong> ${event.startTime || ''}</p>
                            <p><strong>Venue:</strong> ${event.venueName || ''}</p>
                            <img src="${event.image_path || 'placeholder.jpg'}" alt="Event Image">
                            <a href="view-event.php?id=${event.id}">View Event</a>
                        </div>
                    `);
                        $("#eventContainer").append(eventDiv);

                    }
                    },
                    error: function () {
                        console.log('Error loading event data.');
                    }
                });
            }   ;
        });
    </script>
</body>

</html>