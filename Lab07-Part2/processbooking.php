<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
</head>
<body>
    <h1>Rohirrim Tour Booking Confirmation</h1>
    <?php
        function clean_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        if (isset($_POST["fname"])) {
            $err_msg = "";
            $first_name = $_POST["fname"];
            $last_name = $_POST["lname"];
            $email = $_POST["email"];
        
            if (trim($first_name) == "") {
                $err_msg = "<p>Please enter first name. </p>";
            }
            else {
                $first_name = clean_input($first_name);
                if (!preg_match("/^[a-zA-Z]{2,40}$/", $first_name)) {
                    $err_msg = "<p>Only letters are allowed in first name.</p>";
                }
            }

            if (trim($last_name) == "") {
                $err_msg = "<p>Please enter last name. </p>";
            }
            else {
                $last_name = clean_input($last_name);
                if (!preg_match("/^[a-zA-Z]{2,40}$/", $last_name)) {
                    $err_msg = "<p>Only letters are allowed in first name.</p>";
                }
            }

            if (trim($email) == "") {
                $err_msg = "<p>Please enter email. </p>";
            }
            else {
                $email = clean_input($email);
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $err_msg = "<p>Email is not valid";
                }
            }

            if (!isset($_POST["gender"])) {
                $err_msg = "<p>Please select your gender. </p>";
            }
            else {
                $gender = clean_input($_POST["gender"]);
            }

            if ($err_msg != "") {
                echo $err_msg;
            } 
            else {
                echo "Welcome $first_name $last_name! Your email is $email. Your gender is $gender.";
            }
        }
        else {
            header("Location: register.html");
        }
    ?>
</body>
</html>