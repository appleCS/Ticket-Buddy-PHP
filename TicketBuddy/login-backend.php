<?php
session_start();

include 'db-connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT id, email, password, usertype FROM users WHERE email = '$email';";
    $result = $conn->query($sql);
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];

        // Verify password
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['email'];
            $_SESSION['usertype'] = $row['usertype'];
            $_SESSION['logged'] = true;

            // Redirect to the user's dashboard or home page
            if ($_SESSION['usertype'] == 'companyUser') {
                header("Location: view-admin-dashboard.php");
            } elseif ($_SESSION['usertype'] == 'registeredUser') {
                header("Location: dashboard.php");
            } 

            // if ($remember) {
            //     $cookie_name = "remember_me_cookie";
            //     $cookie_value = base64_encode($row['id'] . ":" . $row['email']);
            //     $expiration_time = time() + (365 * 24 * 60 * 60); // 1 year
            //     setcookie($cookie_name, $cookie_value, $expiration_time, "/");
            // }


        } else {
            // $_SESSION['logged'] = false;
            // echo "Invalid password. Please try again.";
            ?>

            <script>

                alert("Invalid password. Please try again.")
                setTimeout(function () {
                    window.location.href = "Home.html";
                }, 0);
            </script>

            <?php
        }
    } else {
        // echo "User not found. Please check your username.";
        ?>

        <script>

            alert("User not found. Please check your username.")
            setTimeout(function () {
                window.location.href = "Home.html";
            }, 0);
        </script>
        <?php

    }
}

$conn->close();

?>