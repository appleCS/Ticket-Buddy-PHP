<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db-connection.php';

    function sanitize_input($input)
    {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input);
        return $input;
    }

    $fname = sanitize_input($_POST['fname']);
    $lname = sanitize_input($_POST['lname']);
    $email = sanitize_input($_POST['email']);
    $password = password_hash(sanitize_input($_POST['password']), PASSWORD_DEFAULT);
    $usertype = 'registeredUser';

    $errors = array();

    if (empty($fname)) {
        $errors[] = "First name is required.";
    }

    if (empty($lname)) {
        $errors[] = "Last name is required.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email address is required.";
    }

    if (empty($_POST['password'])) {
        $errors[] = "Password is required.";
    }

    if ($_POST['password'] !== $_POST['confirm-password']) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO users (fname, lname, email, password, usertype) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("sssss", $fname, $lname, $email, $password, $usertype);
            try {
                if ($stmt->execute()) {
                    ?>
                    <script>
                        alert("User registered successfully!")
                        setTimeout(function () {
                            window.location.href = "login.php";
                        }, 0);
                    </script>
                    <?php
                } else {
                    throw new Exception("Error executing the statement: " . $stmt->error);
                }
            } catch (Exception $e) {
                ?>
                <script>
                    alert("Error: <?php echo $e->getMessage(); ?>");
                    setTimeout(function () {
                        window.location.href = "signup.php";
                    }, 0);
                </script>
                <?php
            }

            $stmt->close();
        } else {
            ?>
            <script>
                alert("Error preparing the statement: <?php echo $conn->error; ?>");
                setTimeout(function () {
                    window.location.href = "signup.php";
                }, 0);
            </script>
            <?php
        }
    } else {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    }
    $conn->close();
}
?>
