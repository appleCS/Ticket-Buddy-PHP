<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin-dashboard-styles.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <title>Admin Ticketbuddy</title>
</head>

<body>
    <?php
    include 'header-admin-dashboard.php';
    ?>
    <header>
        <ul>
            <li><a href=# onclick="toggleSection('home')"><b>Dashboard</b></a></li>
            <li><a href="javascript:void(0);" onclick="toggleSection('payments')"><b>Payments</b></a></li>
            <li><a href="javascript:void(0);" onclick="toggleSection('events')"><b>Events</b></a></li>
            <li><a href="javascript:void(0);" onclick="toggleSection('messages')"><b>Messages</b></a></li>
            <li><a href="javascript:void(0);" onclick="toggleSection('organizers')"><b>Organizers</b></a></li>
        </ul>
    </header>

    <section id="home">

        <div class="section-tag"
            style=" color: #142d4c; padding: 10px; font-size: 24px; font-weight: bold; text-align: left; margin-top: 20px; margin-bottom: 20px;">
            Upcoming Recent Events
        </div>
        <div class="upcoming-recent-events">
        </div>
        <div class="section-tag"
            style=" color: #142d4c; padding: 10px; font-size: 24px; font-weight: bold; text-align: left; margin-top: 20px; margin-bottom: 20px;">
            Newly Joined Organiers
        </div>
        <div class="newly-joined-organizers">
        </div>

        <div class="dashboard">
            <div class="section-tag"
                style=" color: #142d4c; padding: 10px; font-size: 24px; font-weight: bold; text-align: left; margin-top: 20px; margin-bottom: 20px;">
                Dashboard Overview
            </div>
            <div class="tile">
                <div class="total-events">150</div>
                <div class="tile-description">Total Events Published</div>
            </div>
            <div class="tile">
                <div class="new-requests">20</div>
                <div class="tile-description">Total New Event Requests</div>
            </div>
            <div class="tile">
                <div class="tickets-sold">500</div>
                <div class="tile-description">Total Tickets Sold This Week</div>
            </div>
            <div class="tile">
                <div class="upcoming-events">5</div>
                <div class="tile-description">Upcoming Events This Week</div>
            </div>
            <div class="tile">
                <div class="pending-events">10</div>
                <div class="tile-description">Total Events Pending to Publish</div>
            </div>
        </div>
    </section>



    <section id="Payments">
    </section>

    <section id="events">
        <div class="events-list">

        </div>
    </section>

    <section id="Messages">
    </section>

    <section id="organizers">
    </section>

    <script>
        var currentSection = "home";
        function toggleSection(sectionId) {
            var section = document.getElementById(sectionId);
            var isSameSection = sectionId === currentSection;
            if (isSameSection) {
                return;
            }
            hideCurrentSection();
            section.style.display = "block";
            currentSection = sectionId;
        }
        function hideCurrentSection() {
            var currentVisibleSection = document.getElementById(currentSection);
            if (currentVisibleSection) {
                currentVisibleSection.style.display = "none";
            }
        }

        function fetchData() {
            $.ajax({
                type: 'GET',
                url: 'recent-events-backend.php',
                dataType: 'json',
                success: function (events) {
                    console.log('Received data:', events);

                    var eventContainer = $('.upcoming-recent-events');
                    events.forEach(function (event) {
                        var eventTile = $('<div>').addClass('event-tile').attr('style', 'border: 1px solid #ecfffb; padding: 10px; margin-bottom: 20px; display: flex; flex-direction: column; background-color: #f5f5f5; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);');
                        var eventImage = $('<img>').addClass('event-image').attr({
                            'src': event.image_path || 'placeholder.jpg',
                            'alt': 'Event Image',
                            'id': 'ImageId',
                            'style': 'max-width: 100%; height: auto; border-radius: 5px; box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);'
                        });
                        var eventTitle = $('<div>').addClass('event-title').text(event.title).attr('style', 'font-size: 18px; font-weight: bold; color: #007bff; margin-top: 10px;');
                        var eventCategory = $('<div>').addClass('event-category').text(event.categoryLabels).attr('style', 'color: #555; margin-top: 5px;');
                        var startDate = $('<div>').addClass('start-date').text(event.startDate).attr('style', 'font-weight: bold; color: #333; margin-top: 5px;');
                        var startTime = $('<div>').addClass('start-time').text(event.startTime).attr('style', 'font-weight: bold; color: #333;');
                        var venueName = $('<div>').addClass('venue-name').text(event.venueName).attr('style', 'color: #777; margin-top: 5px;');
                        var viewMoreLink = $('<a>').attr({
                            'href': 'view-event.php?id=' + event.id,
                            'target': '_blank',
                            'style': 'margin-top: auto; background-color: #007bff; color: #fff; padding: 8px; text-align: center; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'
                        }).text('View More');

                        // Appending the elements to the eventTile container
                        eventTile.append(eventImage, eventTitle, eventCategory, startDate, startTime, venueName, viewMoreLink);
                        eventContainer.append(eventTile);
                    });
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching events:', error);
                }
            });
        }
        function fetchEventData() {
            $.ajax({
                type: 'GET',
                url: 'admin-events-list-backend.php',
                dataType: 'json',
                success: function (events) {
                    displayEvents(events);
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching data:', error);
                }
            });
        }
        function displayEvents(events) {
            var eventList = $('.event-list');
            var table = $('<table>');
            var headerRow = $('<tr>');
            var headers = ['Event Name', 'Date', 'Venue', 'Status', 'Created Date', 'Last Updated Date'];
            headers.forEach(headerText => {
                var header = $('<tr>').text(headerText);
                headerRow.append(header);
            });
            table.append(headerRow);
            events.forEach(event => {
                var row = $('<tr>');
                $('<td>').text(event.title).appendTo(row);
                $('<td>').text(event.startDate).appendTo(row);
                $('<td>').text(event.venueName).appendTo(row);
                $('<td>').text(event.creatorStatus).appendTo(row);
                $('<td>').text(event.adminStatus).appendTo(row);
                $('<td>').text(event.createdDate).appendTo(row);
                $('<td>').text(event.lastUpdatedDate).appendTo(row);
                table.append(row);
            });
            eventList.append(table);
        }

        // Call the fetchData function on page load
        $(document).ready(function () {
            fetchData();
            fetchEventData();
        });

    </script>

    <?php
    include 'footer.php';
    ?>
</body>

</html>