<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details</title>
    <!-- <link rel="stylesheet" href="styles.css"> -->
    <!-- <link rel="stylesheet" href="dashboard.css"> -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f8f8f8;
        margin: 0;
        padding: 0;
    }

    .navbar {
        background-color: #333;
        color: #fff;
        padding: 10px;
        display: flex;
        justify-content: space-between;
    }

    .navbar-brand img {
        max-width: 100px;
        height: auto;
    }

    .nav-links a {
        color: #fff;
        text-decoration: none;
        margin: 0 15px;
    }

    .navbar-button button {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 10px 20px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        cursor: pointer;
        border-radius: 5px;
    }

    .navbar-button button:hover {
        background-color: #45a049;
    }

    .event-container,
    .ticket-container {
        padding: 20px;
        background-color: #fff;
        margin: 20px;
        border-radius: 5px;
    }

    .fullevent-details {
        background-color: #f0f0f0;
        padding: 10px;
    }

    .fullevent-img img {
        max-width: 100%;
        height: auto;
    }

    .ticket {
        margin-bottom: 20px;
        background-color: #f0f0f0;
        padding: 10px;
        border-radius: 5px;
    }

    #billingModal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        z-index: 2;
        max-height: 90%;
        overflow-y: auto;
        width: 80%;
        max-width: 800px;
    }

    .billing-container {
        display: flex;
        flex-wrap: wrap;
    }

    .billing-info,
    .order-summary {
        flex: 1;
        margin-right: 20px;
    }

    .modal h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .modal label {
        display: block;
        margin: 10px 0;
    }

    .modal input {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        box-sizing: border-box;
    }

    .modal button {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 10px 20px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        cursor: pointer;
        border-radius: 5px;
    }

    .modal button:hover {
        background-color: #45a049;
    }

    .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 1;
    }
</style>
</style>

</head>

<body>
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
    <div class="event-container" id="eventContainer"></div>
    <div class="ticket-container" id="ticketContainer"></div>

    <div id="billingModal" class="modal">
        <span class="close" onclick="closeBillingModal()">&times;</span>

        <div class="billing-container">
            <div class="billing-info">
                <h2>Billing Information</h2>
                <label for="fname">First Name:</label>
                <input type="text" id="fname">

                <label for="lname">Last Name:</label>
                <input type="text" id="lname">

                <label for="email">Email:</label>
                <input type="email" id="email">

                <label for="confirmEmail">Confirm Email:</label>
                <input type="email" id="confirmEmail">

                <label for="cardDetails">Card Details:</label>
                <input type="text" id="cardDetails">
            </div>

            <div class="order-summary">
                <h2>Order Summary</h2>
                <p><strong>Id:</strong> <span id="ticketId"></span></p>
                <p><strong>Ticket Name:</strong> <span id="orderTicketName"></span></p>
                <p><strong>Unit Price:</strong> <span id="orderUnitPrice"></span></p>
                <p><strong>Quantity:</strong> <span id="orderQuantity"></span></p>
                <p><strong>Subtotal:</strong> <span id="orderSubtotal"></span></p>
                <p><strong>Sales Tax (2%):</strong> <span id="orderSalesTax"></span></p>
                <p><strong>Total Payment:</strong> <span id="orderTotalPayment"></span></p>
            </div>
        </div>
        <button id="confirmPayment" onclick="confirmPayment()">Confirm Payment</button>
    </div>

    <!-- Overlay for modal background -->
    <div id="overlay" class="overlay"></div>


    <script>
        //function is called when the page loads to get basic event data
        function loadEventData() {
            var eventId = <?php echo isset($_GET['id']) ? $_GET['id'] : 'null'; ?>;

            if (eventId) {
                $.ajax({
                    type: 'GET',
                    url: 'view-event-backend.php?id=' + eventId,
                    success: function (data) {
                        console.log("Received event data:", data);
                        var events = JSON.parse(data);

                        for (var i = 0; i < events.length; i++) {
                            var event = events[i];
                            console.log("Current Event:", event);
                            var eventContainer = document.getElementById('eventContainer');
                            var eventDiv = $("<div>");
                            // Display event details
                            eventDiv.html(`
                            <div class="fullevent">
                                  <div class='fullevent-details'>
                                    <div class='event-title'>
                                       <h2>${event.title}</h2>
                                    </div>
                                      <p><strong>Category:</strong> ${event.categoryLabels || 'Unknown'}</p>
                                      <p><strong>Start Date:</strong> ${event.startDate || ''}</p>
                                      <p><strong>End Date:</strong> ${event.endDate || ''}</p>
                                      <p><strong>Start Time:</strong> ${event.startTime || ''}</p>
                                      <p><strong>End Time:</strong> ${event.endTime || ''}</p>
                                      <p><strong>Venue:</strong> ${event.venueName || ''}</p>
                                      <p><strong>Address:</strong> ${event.venueAddress || ''}</p>
                                      <p><strong>Description:</strong> ${event.description || ''}</p>
                                    </div>
                                  <div class="fullevent-img"> 
                                 <img src="${event.image_path || 'placeholder.jpg'}" alt="Event Image">
                                     </div>
                                        </div>

                        `);
                            $("#eventContainer").append(eventDiv);
                        }
                    },
                    error: function () {
                        console.log('Error loading event data.');
                    }
                });
            } else {
                console.error('Event ID is not provided!');
            }
        }

        //function is called to load ticket data when the page is loaded 
        function loadTicketData() {
            var eventId = <?php echo isset($_GET['id']) ? $_GET['id'] : 'null'; ?>;
            if (eventId) {
                $.ajax({
                    type: 'GET',
                    url: 'view-ticket-backend.php?id=' + eventId,
                    success: function (data) {
                        console.log("Received ticket data:", data);
                        var tickets = JSON.parse(data);

                        for (var i = 0; i < tickets.length; i++) {
                            var ticket = tickets[i];
                            console.log("Current Ticket:", ticket);

                            var ticketContainer = document.getElementById('ticketContainer');
                            var ticketDiv = $("<div>").addClass('ticket');

                            switch (true) {
                                //sales not started yet
                                case !ticket.purchase_access && new Date() < new Date(ticket.sales_start_date):
                                    ticketDiv.html(`
                                <div>
                                    <h2>${ticket.title}</h2>
                                    <p>${ticket.description || 'Unknown'}</p>
                                    <p>${ticket.tier_name || 'Unknown'}</p>
                                    <p><strong>Rs.</strong> ${ticket.price || 'Unknown'}</p>
                                    <p><strong>Sales start on:</strong> ${ticket.sales_start_date || 'Unknown'}</p>
                                    
        
                                    <p>Sales have not started yet.</p>
                                </div>
                            `);
                                    break;

                                case !ticket.purchase_access && new Date() > new Date(ticket.sales_end_date):
                                    //sales are over
                                    ticketDiv.html(`
                                <div>
                                    <h2>${ticket.title}</h2>
                                    <p>${ticket.description || 'Unknown'}</p>
                                    <p>${ticket.tier_name || 'Unknown'}</p>

                                    <p>Sales are over.</p>
                                </div>
                            `);
                                    break;

                                case !ticket.purchase_access && ticket.quantity <= 0:
                                    ticketDiv.html(`
                                <div>
                                    <h2>${ticket.title}</h2>
                                    <p>${ticket.description || 'Unknown'}</p>
                                    <p>${ticket.tier_name || 'Unknown'}</p>
                                    <p><strong>Rs.</strong> ${ticket.price || 'Unknown'}</p>
           
                                    <p>Sold Out</p>
                                </div>
                            `);
                                    break;

                                case ticket.purchase_access:
                                    ticketDiv.html(`
                                <div>
                                    <h2><span id="ticketTitle">${ticket.title}</span></h2>
                                    <p><span id="ticketId">${ticket.id || 'Unknown'}</span></p>
                                    <p>${ticket.description || 'Unknown'}</p>
                                    <p>${ticket.tier_name || 'Unknown'}</p>
                                    <p><strong>Rs.</strong> <span id="ticketPrice">${ticket.price || 'Unknown'}</span></p>
                                    <p><strong>Tickets Available</strong> ${ticket.quantity || 'Unknown'}</p>
                                    
                                    <label for="ticketQuantity">Quantity:</label>
                                    <input type="number" id="ticketQuantity" value="1" min="1" max="${ticket.quantity || 1}" onchange="updateTotalPrice()">
                                    
                                    <p><strong>Total Price:</strong> <span id="totalPrice">${(ticket.price * 1).toFixed(4)}</span></p>
                                    <button id="buyButton" type="button" onclick="buyTickets()">Buy Tickets</button>
                                </div>
                            `);
                                    break;
                            }

                            $("#ticketContainer").append(ticketDiv);
                            //to get the initial value
                            updateTotalPrice();
                        }
                    },
                    error: function () {
                        console.log('Error loading ticket data.');
                    }
                });
            } else {
                console.error('Event ID is not provided!');
            }
        }


        function buyTickets() {
            openBillingModal();
        }

        //function to update total price once the active ticket qty is changed
        function updateTotalPrice() {
            var ticketPrice = parseFloat(document.getElementById('ticketPrice').textContent) || 0;
            var quantity = parseInt(document.getElementById('ticketQuantity').value) || 1;
            var totalPrice = quantity * ticketPrice;
            document.getElementById('totalPrice').textContent = totalPrice.toFixed(2);
        }

        function openBillingModal() {
            // Call the existing updateTotalPrice logic
            updateTotalPrice();

            // Call the new updateOrderSummary logic
            updateOrderSummary();

            // Show the modal and overlay
            var modal = document.getElementById('billingModal');
            var overlay = document.getElementById('overlay');
            modal.style.display = 'block';
            overlay.style.display = 'block';
        }

        // Function to close billing modal
        function closeBillingModal() {
            // Hide the modal and overlay
            var modal = document.getElementById('billingModal');
            var overlay = document.getElementById('overlay');
            modal.style.display = 'none';
            overlay.style.display = 'none';
        }

        // Function to update order summary
        function updateOrderSummary() {
            var ticketPrice = parseFloat(document.getElementById('ticketPrice').textContent) || 0;
            var quantity = parseInt(document.getElementById('ticketQuantity').value) || 1;
            var subtotal = quantity * ticketPrice;
            var salesTax = subtotal * 0.02;
            var totalPayment = subtotal + salesTax;
            //var ticketId = id;

            document.getElementById('ticketId').textContent = document.getElementById('ticketId').textContent;;
            document.getElementById('orderTicketName').textContent = document.getElementById('ticketTitle').textContent;
            document.getElementById('orderUnitPrice').textContent = ticketPrice.toFixed(2);
            document.getElementById('orderQuantity').textContent = quantity;
            document.getElementById('orderSubtotal').textContent = subtotal.toFixed(2);
            document.getElementById('orderSalesTax').textContent = salesTax.toFixed(2);
            document.getElementById('orderTotalPayment').textContent = totalPayment.toFixed(2);
        }

        // function saveTicketForm() {
        //     document.getElementById('billingForm').submit();

        // }

        // Function to confirm payment (you can customize this function)
        function confirmPayment() {
            // Assuming you have the necessary data (fname, lname, email, cardDetails, totalPayment, ticket_id)
            var fname = document.getElementById('fname').value;
            var lname = document.getElementById('lname').value;
            var email = document.getElementById('email').value;
            var cardDetails = document.getElementById('cardDetails').value;
            var totalPayment = parseFloat(document.getElementById('orderTotalPayment').textContent) || 0;
            var ticket_id = parseFloat(document.getElementById('ticketId').textContent) || 0;

            console.log("fname:", fname);
            console.log("lname:", lname);
            console.log("email:", email);
            console.log("cardno:", cardDetails);
            console.log("totalPayment:", totalPayment);
            console.log("ticket_id:", ticket_id);

            $.ajax({
                type: 'POST',
                url: 'process-purchase.php',
                data: {
                    fname: fname,
                    lname: lname,
                    email: email,
                    cardno: cardDetails, // Assuming cardDetails contains the card number
                    totalPayment: totalPayment,
                    ticket_id: ticket_id

                },



                success: function (response) {

                    if (response.success) {
                        alert('Ticket added successfully: ' + response.success);
                    } else if (response.error) {
                        alert('Error adding the ticket: ' + response.error);
                    } else {
                        alert('Unexpected response from the server.' + response.error);
                    }
                },
                error: function () {
                    // Handle error (you can customize this based on your needs)
                    console.log('Error confirming payment.');
                    alert('Error confirming payment. Please try again.');
                }
            });
        }


        //DOMContentLoaded functions
        document.addEventListener("DOMContentLoaded", loadEventData);
        document.addEventListener("DOMContentLoaded", loadTicketData);
    </script>


</body>

</html>