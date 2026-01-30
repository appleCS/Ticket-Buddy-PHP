<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Started</title>
    <style>
        body {
            background: hsl(257, 40%, 49%) url("images/teemu-paananen-bzdhc5b3Bxs-unsplash.jpg") no-repeat;
            /* padding: 20px 60px; */
        }

        main {
            display: flex;
            padding-top: 55px;
            justify-content: space-between;
            margin-bottom: -20px;
        }

        .left {
            padding-right: 2.5em;
            height: 50px;
        }

        .right {

            margin-top: 70px;
            color: #fff;
        }

        h1 {
            font-size: 2.5em;
            font-family: 'Poppins';
            padding-bottom: 20px;
        }

        p {
            line-height: 1.7;
            opacity: .8;
        }

        .get-started {
            padding: 15px 60px;
            margin-top: 30px;
            border-radius: 5rem;
            border: 0;
            cursor: pointer;
            color: #674baf;
            font-size: 1em;
            font-weight: 600;
            transition: 0.3s all ease;
        }

        .get-started:hover {
            color: #fff;
            background: hsl(300, 69%, 71%);
        }
    </style>
</head>

<body>
    <?php
    include 'home-page-header.php';
    ?>
    <main>
        <section class="left">
            <img src="images/image_processing20220209-10-ufl89b.jpg" alt="Hero Illustration">
        </section>
        <section class="right">
            <h1>Revolutionize Your Ticket Sales</h1>
            <p>Online ticket sales have revolutionized the way we purchase tickets for various events, including concerts, sports games, theater performances, and more.</p>
            <button class="get-started" onclick="redirectToSignup()">Get Started</button>
        </section>
    </main>
    <script>
        function redirectToSignup() {
            window.location.href = 'signup.php';
        }
    </script>
    
</body>

</html>