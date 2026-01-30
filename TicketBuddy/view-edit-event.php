<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <title>Edit Event</title>
    <style>
        body {
            font-family: 'times new roman', sans-serif;
            margin: 0;
            padding: 0;
        }

        h3 {
            color: #333;
        }

        button {
            padding: 10px;
            margin: 5px;
            cursor: pointer;
        }

        #viewEventPreview,
        #publishEvent {
            background-color: #4CAF50;
            color: white;
        }

        /* Improve form styles */
        form {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #fff;
        }

        h4 {
            color: #333;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            color: #555;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 8px;
            margin: 5px 0 20px;
            display: inline-block;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        table {
            width: 1200px;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 1px solid #ccc;
            padding: 20px;
            background: #fff;
            z-index: 1000;
            max-height: 80vh;
            overflow-y: auto;
        }


        .close {
            position: absolute;
            top: 10px;
            right: 10px;
            cursor: pointer;
        }

        .card {
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 20px;
        }

        .delete-ticket-btn {
            background-color: #f44336;
            color: white;
            padding: 8px;
            border: none;
            cursor: pointer;
        }

        #addedTickets {
            max-width: 1300px;
            margin: 10px auto;
        }

        fieldset label {
            display: inline-flex;
            align-items: center;
            margin-right: 15px;
        }

        input[type="checkbox"] {
            margin-right: 5px;
        }

        .top-bar {
            padding: 10px;
            display: flex;
            justify-content: center;
            text-align: center;
            background-color: rgb(42, 73, 75);
            color: #f8f9fa;
        }

        .main-content {
            flex-grow: 1;
        }

        .upper-bar {
            width: 100%;
            background-color: rgb(107, 125, 141);
            padding: 15px 0 10px 0;
        }

        .profile {
            display: flex;
            justify-content: flex-end;
            align-items: center;

        }

        .profile i {
            margin-right: 40px;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="main-content">
        <div class="top-bar">
            <h2>Ticket Buddy</h2>
            <h4>Here you can manage your tickets</h4>
        </div>
        <div class="upper-bar">
            <div class="profile">
                <i class="fa-regular fa-user fa-3x"></i>
            </div>

        </div>
    </div>
    <h3>Event Draft</h3>

    <button type="button" id="openTicketPopup" onclick="openTicketPopup()">Add Tickets</button>
    <button type="button" id="viewEventPreview" onclick="viewEventPreview()">Preview</button>
    <button type"button" id="publishEvent" onclick=confirmPublish()>Publish</button>

    <form id="eventEditForm" action="process-edit-event.php" method="post" enctype="multipart/form-data">
        <h4>Basic Information</h4>
        <label for="title">Title:</label>
        <input type="text" id="title" name="title">
        <input type="hidden" id="eventId" name="eventId" value="<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>">
        <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4" cols="50"></textarea>

        <label for="eventImages">Upload an Images which Describes the Event:</label>
        <input type="file" id="eventImages" name="eventImages[]" accept="image/*" multiple>

        <label for="selectedCategories">Selected Categories:</label>
        <text id="selectedCategories" name="selectedCategories"></text>

        <fieldset>
            <legend>Select Categories which Describes the Event Most:</legend>
            <label><input type="checkbox" name="category[]" value="1"> Business & Professional</label>
            <label><input type="checkbox" name="category[]" value="2"> Charity & Cause</label>
            <label><input type="checkbox" name="category[]" value="3"> Community & Culture</label>
            <label><input type="checkbox" name="category[]" value="4"> Education & Career</label>
            <label><input type="checkbox" name="category[]" value="5"> Family & Wellness</label>
            <label><input type="checkbox" name="category[]" value="6"> Fashion & Beauty</label>
            <label><input type="checkbox" name="category[]" value="7"> Entertainment</label>
            <label><input type="checkbox" name="category[]" value="8"> Perfoming & Visual Arts</label>
            <label><input type="checkbox" name="category[]" value="9"> Food & Drink</label>
            <label><input type="checkbox" name="category[]" value="10"> Home & Lifestyle</label>
            <label><input type="checkbox" name="category[]" value="11"> Health & Wellbeing</label>
            <label><input type="checkbox" name="category[]" value="12"> Religious</label>
            <label><input type="checkbox" name="category[]" value="13"> SciencTechnology</label>
            <label><input type="checkbox" name="category[]" value="14"> Sports & Fitness</label>
        </fieldset>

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

        <h4>Location and Venue Details</h4>
        <label for="venueName">Venue:</label>
        <input type="text" id="venueName" name="venueName">

        <label for="venueAddress">Venue Address:</label>
        <input type="text" id="venueAddress" name="venueAddress">

        <button type="button" id="loadButton" name="loadButton">Load Data</button>
        <button type="button" onclick="saveForm()">Save Changes</button>
    </form>

    <div id="addedTickets">
        <h4>Event Tickets
    </div>

    <div id="ticketPopup" class="popup">
        <span class="close" onclick="closeTicketPopup()">&times;</span>
        <h4>Add Tickets</h4>
        <form id="ticketForm" action="process-ticket.php" method="post">
            <input type="hidden" id="eventId" name="eventId"
                value="<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>">
            <label for="ticketTitle">Ticket Title:</label>
            <input type="text" id="ticketTitle" name="ticketTitle" required>

            <label for="ticketDescription">Ticket Description:</label>
            <textarea id="ticketDescription" name="ticketDescription" rows="4" cols="50" required></textarea>

            <label for="ticketTier">Ticket Tier:</label>
            <input type="text" id="ticketTier" name="ticketTier">

            <label for="ticketCategory">Ticket Category:</label>
            <select id="ticketCategory" name="ticketCategory" required>
                <option value="free">Free</option>
                <option value="paid">Paid</option>
            </select>

            <label for="ticketPrice">Ticket Price:</label>
            <input type="number" id="ticketPrice" name="ticketPrice" step="0.01" min="0" required>

            <label for="salesStartDate">Sales Start Date:</label>
            <input type="date" id="salesStartDate" name="salesStartDate" required>

            <label for="salesEndDate">Sales End Date:</label>
            <input type="date" id="salesEndDate" name="salesEndDate" required>

            <button type="button" onclick="saveTicketForm()">Save Ticket</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var loadButton = document.getElementById('loadButton');
            loadButton.style.display = 'none';
            loadEventData();
        });

        function loadEventData() {
            var eventId = <?php echo isset($_GET['id']) ? $_GET['id'] : 'null'; ?>;
            if (eventId) {
                $.ajax({
                    type: 'GET',
                    url: 'edit-event.php?id=' + eventId,
                    success: function (data) {
                        console.log("Received event data:", data);

                        var eventData = JSON.parse(data);
                        console.log(eventData);
                        console.log(eventData.categoryLabels);
                        document.getElementById('title').value = eventData.title;
                        document.getElementById('description').value = eventData.description;
                        document.getElementById('startDate').value = eventData.startDate;
                        document.getElementById('endDate').value = eventData.endDate;

                        var categoryArray = eventData.category.split(',');
                        if (eventData && eventData.category) {
                            categoryArray.forEach(function (category) {
                                var checkbox = document.querySelector('input[name="category[]"][value="' + category + '"]');
                                if (checkbox) {
                                    checkbox.checked = true;
                                }
                            });
                        }

                        document.getElementById('startTime').value = eventData.startTime || '';
                        document.getElementById('endTime').value = eventData.endTime || '';
                        document.getElementById('venueName').value = eventData.venueName || '';
                        document.getElementById('venueAddress').value = eventData.venueAddress || '';
                    },
                    error: function () {
                        console.log('Error loading event data.');
                    }
                });
            }
        }


        function saveForm() {
            document.getElementById('eventEditForm').submit();
        }

        function openTicketPopup() {
            document.getElementById('ticketPopup').style.display = 'block';
        }

        function closeTicketPopup() {
            document.getElementById('ticketPopup').style.display = 'none';
        }

        function saveTicketForm() {
            document.getElementById('ticketForm').submit();
            reloadPage();
        }

        function reloadPage() {
            location.reload();
        }

        $(document).ready(function () {
            var urlParams = new URLSearchParams(window.location.search);
            var eventId = urlParams.get('id');
            $.ajax({
                type: "GET",
                url: "get-tickets.php",
                data: { eventId: eventId },
                success: function (data) {
                    console.log("Received ticket data:", data);
                    var tickets = JSON.parse(data);

                    var ticketDiv = $("<div>");
                    if (tickets.length > 0) {
                        ticketDiv.html(`
                    <div class="card">
                        <table>
                            <thead>
                                <tr>
                                    <th>Ticket Name</th>
                                    <th>Description</th>
                                    <th>Tier Details</th>
                                    <th>Ticket Type</th>
                                    <th>Price</th>
                                    <th>Sales Start Date</th>
                                    <th>Sales End Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${tickets.map(ticket => `
                                    <tr>
                                        <td>${ticket.title || 'Unknown'}</td>
                                        <td>${ticket.description || 'Unknown'}</td>
                                        <td>${ticket.tier_name || 'Unknown'}</td>
                                        <td>${ticket.category || 'Unknown'}</td>
                                        <td>${ticket.price || 'Unknown'}</td>
                                        <td>${ticket.sales_start_date || 'Unknown'}</td>
                                        <td>${ticket.sales_end_date || 'Unknown'}</td>
                                        <td>
                                            <button class="delete-ticket-btn" data-ticket-id="${ticket.id}">Delete Ticket</button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `);
                        $("#addedTickets").append(ticketDiv);

                        // Attach click event handler to the delete ticket buttons
                        $(".delete-ticket-btn").on("click", function () {
                            var ticketId = $(this).data("ticket-id");
                            // Call the function to remove the ticket
                            confirmRemoveTicket(eventId, ticketId);
                        });
                    } else {
                        ticketDiv.html(`
                    <div class="card">
                        <p>No tickets added yet.</p>
                    </div>
                `);
                    }
                    $("#addedTickets").append(ticketDiv);

                },
                error: function (xhr, status, error) {
                    console.error("Error fetching tickets:", error);
                }
            });
        });

        function confirmPublish() {
            var eventId = <?php echo isset($_GET['id']) ? $_GET['id'] : 'null'; ?>;

            var confirmPublish = confirm("Are you sure you want to publish the event?");
            if (confirmPublish) {
                publishEvent(eventId);
            } else {
                alert("Event publishing canceled.");
            }
        }

        function publishEvent(eventId) {
            $.ajax({
                type: 'POST',
                url: 'publish-event.php',
                data: { eventId: eventId },

                success: function (response) {
                    console.log("Received data:", response);
                    if (response.success) {
                        alert('Event published successfully: ' + response.success);
                    } else if (response.error) {
                        alert('Error publishing event: ' + response.error);
                    } else {
                        alert('Unexpected response from the server.' + response.error);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error publishing event:", error);
                    alert('Failed to communicate with the server. Please try again.');
                }
            });

        }

        function confirmRemoveTicket(eventId, ticketId) {

            var confirmDelete = confirm("Are you sure you want to delete the ticket?");
            if (confirmDelete) {
                removeTicket(eventId, ticketId);
            } else {
                alert("Ticket removal canceled.");
            }
        }

        function removeTicket(eventId, ticketId) {
            $.ajax({
                type: "POST",
                url: "delete-ticket.php",
                data: {
                    eventId: eventId,
                    ticketId: ticketId
                },
                success: function (response) {
                    console.log("Ticket deleted successfully message from browser:", response);
                    if (response.success) {
                        alert('Ticket deleted successfully: ' + response.success);
                    } else if (response.error) {
                        alert('Error deleting the ticket: ' + response.error);
                    } else {
                        alert('Unexpected response from the server.' + response.error);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error deleting ticket:", error);
                }
            });
        }

    </script>
</body>
</html>