<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Document</title>
</head>

<body>
    <header>
        <nav>
            <li><a href="#" onclick="toggleSection('home')"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="javascript:void(0);" onclick="toggleSection('add-events')"><i class="fas fa-plus-circle"></i>
                    Create Event</a></li>
            <li><a href="javascript:void(0);" onclick="toggleSection('draft-events')"><i class="fas fa-file-alt"></i>
                    Draft Events</a></li>
            <li><a href="javascript:void(0);" onclick="toggleSection('published-events')"><i
                        class="fas fa-calendar-check"></i> Published Events</a></li>
            <li><a href="javascript:void(0);" onclick="toggleSection('ticket-orders')"><i class="fas fa-ticket-alt"></i>
                    Orders</a></li>
        </nav>
    </header>

    <div class="main-content">
        <div class="top-bar">
            <h2>Ticket Buddy</h2>
            <h4>Here you can manage your tickets</h4>
        </div>
        <!-- <div id='logout-btn'>
        <a href="logout.php"">Log out</a>
        </div> -->
        <div class="upper-bar">
            <div class="profile">
                <i class="fa-regular fa-user fa-3x"></i>
            </div>

        </div>
    </div>


    <section id="home">
        <label for="totPublishedEvents">Total Number of Published Events:</label>
        <textarea id="totPublishedEvents" name="totPublishedEvents" rows="2" cols="10"></textarea>

        <label for="totUpcomingEvents">Total Number of Upcoming Events:</label>
        <textarea id="totUpcomingEvents" name="totUpcomingEvents" rows="2" cols="10"></textarea>

        <label for="totDraftEvents">Total Number of Draft Events:</label>
        <textarea id="totDraftEvents" name="totDraftEvents" rows="2" cols="10"></textarea><br><br>

        <label for="totTicketsSold">Total Number of Tickets Sold:</label>
        <textarea id="totTicketsSold" name="totTicketsSold" rows="2" cols="10"></textarea>

        <label for="totRefundRequests">Total Number of Refund Requests:</label>
        <textarea id="totRefundRequests" name="totRefundRequests" rows="2" cols="10"></textarea>
    </section>

    <section id="add-events">
        <!-- <h2> start creating</h2> -->
        <form id="multiStepForm" action="process-add-event.php" method="post" enctype="multipart/form-data">
            <!-- Step 1: Basic Information -->
            <div class="form-step active" id="step1">
                <h4>Fill in the necessay Information</h4>
                <label for="title">Title:</label>
                <input type="text" id="title" name="title">

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" cols="50"></textarea>

                <label for="eventImages">Upload an Images which Describes the Event:</label>
                <img id="imagePreview" src="#" alt="Image Preview"><br>
                <input type="file" id="eventImages" name="eventImages[]" accept="image/*" onchange="previewImage(event)"
                    multiple>
                <!-- <br> -->
                <fieldset>
                    <legend>Select Categories which Describes the Event Most:</legend>
                    <label><input type="checkbox" name="category[]" value="1"> <i class="fas fa-briefcase"></i> Business
                        & Professional</label>
                    <label><input type="checkbox" name="category[]" value="2"> <i class="fas fa-hand-holding-heart"></i>
                        Charity & Cause</label>
                    <label><input type="checkbox" name="category[]" value="3"> <i class="fas fa-users"></i> Community &
                        Culture</label>
                    <label><input type="checkbox" name="category[]" value="4"> <i class="fas fa-graduation-cap"></i>
                        Education & Career</label>
                    <label><input type="checkbox" name="category[]" value="5"> <i class="fas fa-home"></i> Family &
                        Wellness</label>
                    <label><input type="checkbox" name="category[]" value="6"> <i class="fas fa-tshirt"></i> Fashion &
                        Beauty</label>
                    <label><input type="checkbox" name="category[]" value="7"> <i class="fas fa-film"></i>
                        Entertainment</label>
                    <label><input type="checkbox" name="category[]" value="8"> <i class="fas fa-paint-brush"></i>
                        Performing & Visual Arts</label>
                    <label><input type="checkbox" name="category[]" value="9"> <i class="fas fa-utensils"></i> Food &
                        Drink</label>
                    <label><input type="checkbox" name="category[]" value="10"> <i class="fas fa-couch"></i> Home &
                        Lifestyle</label>
                    <label><input type="checkbox" name="category[]" value="11"> <i class="fas fa-heartbeat"></i> Health
                        & Wellbeing</label>
                    <label><input type="checkbox" name="category[]" value="12"> <i class="fa-solid fa-mosque"></i></i>
                        Religious</label>
                    <label><input type="checkbox" name="category[]" value="13"> <i class="fas fa-flask"></i> Science &
                        Technology</label>
                    <label><input type="checkbox" name="category[]" value="14"> <i class="fas fa-running"></i> Sports &
                        Fitness</label>

                </fieldset>
                <!-- <button type="button" onclick="nextStep('step1', 'step2')">Next</button> -->

            </div>
            <!-- Step 2: Date and Time -->
            <div class="form-step active" id="step2">
                <h4>Date and Time</h4>
                <label for="startDate">The Event Can Last upto Multiple Days or a Single Day</label>
                <label for="startDate">Start Date:</label>
                <input type="date" id="startDate" name="startDate">

                <label for="endDate">End Date:</label>
                <input type="date" id="endDate" name="endDate">

                <label for="startTime">Event Timings for a Day</label>
                <label for="startTime">Start Time:</label>
                <input type="time" id="startTime" name="startTime">

                <label for="endTime">End Time:</label>
                <input type="time" id="endTime" name="endTime">
                <!-- <button type="button" onclick="nextStep('step2','step3')">Next</button> -->
            </div>
            <!-- Step 3: Location and Venue Details -->
            <div class="form-step active" id="step3">
                <h4>Location and Venue Details</h4>
                <label for="venueName">Venue:</label>
                <input type="text" id="venueName" name="venueName">

                <label for="venueAddress">Venue Address:</label>
                <input type="text" id="venueAddress" name="venueAddress">
            </div>

            <button type="button" class="event-btn" onclick="submitForm()">Create New Event</button>
        </form>
    </section>

    <section id="draft-events">
        <?php echo "draft-events"; ?>
        <button type="button" id="loadButton" name="loadButton">Load Data</button>
        <div id="eventContainer">
        </div>
    </section>

    <section id="published-events">
        <?php echo "published-events"; ?>
        <button type="button" id="loadButtonPublished" name="loadButtonPublished">Load Data</button>
        <div id="eventContainerPublished">
            <!-- Events will be dynamically loaded here -->
        </div>
    </section>

    <section id="ticket-orders">
        <?php echo "ticket-orders"; ?>
    </section>

    <script>

        function submitForm() {

            setTimeout(function () {
                alert('Success');
                document.getElementById('secondForm').style.display = 'block';
            }, 2000);
        }

        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function () {
                var output = document.getElementById('imagePreview');
                output.src = reader.result;
                output.style.display = "block";
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        var currentSection = "home";

        function toggleSection(sectionId) {
            var section = document.getElementById(sectionId);

            var isSameSection = sectionId === currentSection;

            if (isSameSection) {
                return;
            }

            hideCurrentSection();

            section.style.display = "flex";

            currentSection = sectionId;
        }

        function hideCurrentSection() {
            var currentVisibleSection = document.getElementById(currentSection);

            if (currentVisibleSection) {
                currentVisibleSection.style.display = "none";
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            var loadButton = document.getElementById('loadButton');
            loadButton.style.display = 'none';
            loadEventData();
        });

        document.addEventListener('DOMContentLoaded', function () {
            var loadButtonPublished = document.getElementById('loadButtonPublished');
            loadButtonPublished.style.display = 'none';
            loadPublishedEventData();
        });

        function loadEventData() {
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
                        <div class="event-card">
                            <div class="event-details-left">
                                <h2>${event.title}</h2>
                                <p><strong>Venue:</strong> ${event.venueName || ''}</p>
                            </div>
                            <div class="event-details-right">
                                <p><strong>Category:</strong> ${event.categoryLabels || 'Unknown'}</p>
                                <p><strong>Date:</strong> ${event.startDate || ''}</p>
                                <p><strong>Time:</strong> ${event.startTime || ''}</p>
                                <a href="view-edit-event.php?id=${event.id}">Edit Event</a>
                            </div>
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
        }



    </script>
</body>

</html>