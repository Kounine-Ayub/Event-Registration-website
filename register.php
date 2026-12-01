
<?php

$submitted = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $college = trim($_POST["college"] ?? "");
    $event = trim($_POST["event"] ?? "");
    $gender = trim($_POST["gender"] ?? "");

    if (
        $name == "" || $email == "" ||
        $phone == "" || $college == "" ||
        $event == "" || $gender == ""
    ) {
        $error = "Please fill all the required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Please enter a valid 10-digit phone number.";

    } else {
        $submitted = true;
    }
}

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Registration - EventHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Event Registration</h1>
    <p>Register for Your Favourite Event</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="events.php">Events</a>
    <a href="register.php">Register</a>
</nav>

<main class="container">

<?php if ($submitted) { ?>

    <div class="form-box">

        <h2>Registration Successful!</h2>

        <p class="success">
            Thank you! Your event registration
            has been submitted successfully.
        </p>

        <h3>Participant Details</h3>

        <table>
            <tr>
                <th>Name</th>
                <td><?php echo safe($name); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?php echo safe($email); ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?php echo safe($phone); ?></td>
            </tr>

            <tr>
                <th>College</th>
                <td><?php echo safe($college); ?></td>
            </tr>

            <tr>
                <th>Event</th>
                <td><?php echo safe($event); ?></td>
            </tr>

            <tr>
                <th>Gender</th>
                <td><?php echo safe($gender); ?></td>
            </tr>
        </table>

        <a href="events.php" class="btn">
            Explore More Events
        </a>

    </div>

<?php } else { ?>

    <div class="form-box">

        <h2>Participant Registration Form</h2>

        <?php if ($error != "") { ?>
            <p class="error"><?php echo safe($error); ?></p>
        <?php } ?>

        <form method="POST" action="register.php"
              id="eventForm">

            <label>Full Name:</label>
            <input type="text" name="name"
                   id="name" required>

            <label>Email Address:</label>
            <input type="email" name="email"
                   id="email" required>

            <label>Phone Number:</label>
            <input type="tel" name="phone"
                   id="phone" maxlength="10"
                   pattern="[0-9]{10}" required>

            <label>College Name:</label>
            <input type="text" name="college"
                   id="college" required>

            <label>Select Event:</label>
            <select name="event" id="event" required>

                <option value="">Choose an Event</option>

                <option value="Web Development Workshop">
                    Web Development Workshop
                </option>

                <option value="AI and Machine Learning Seminar">
                    AI and Machine Learning Seminar
                </option>

                <option value="Technical Quiz Competition">
                    Technical Quiz Competition
                </option>

            </select>

            <label>Gender:</label>

            <div class="radio-group">

                <label>
                    <input type="radio" name="gender"
                           value="Male" required> Male
                </label>

                <label>
                    <input type="radio" name="gender"
                           value="Female"> Female
                </label>

                <label>
                    <input type="radio" name="gender"
                           value="Other"> Other
                </label>

            </div>

            <button type="submit">
                Submit Registration
            </button>

            <button type="reset" class="reset-btn">
                Reset
            </button>

        </form>

    </div>

<?php } ?>

</main>

<footer>
    <p>&copy; 2026 EventHub. All Rights Reserved.</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
