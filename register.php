
<?php

// Connect to the database
require_once "db.php";

$submitted = false;
$error = "";

$name = "";
$email = "";
$phone = "";
$college = "";
$event = "";
$gender = "";

$availableEvents = [
    "Technical Quiz Competition",
    "Cloud Computing Seminar",
    "Python Programming Workshop",
    "UI/UX Design Workshop"
];

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// Get the event selected from the Events page
if ($_SERVER["REQUEST_METHOD"] == "GET") {

    $selectedEvent = trim($_GET["event"] ?? "");

    if (in_array($selectedEvent, $availableEvents, true)) {
        $event = $selectedEvent;
    }
}

// Process registration form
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

    } elseif (!preg_match("/^[a-zA-Z ]{2,60}$/", $name)) {

        $error = "Please enter a valid name.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {

        $error = "Please enter a valid 10-digit phone number.";

    } elseif (!in_array($event, $availableEvents, true)) {

        $error = "Please select a valid upcoming event.";

    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {

        $error = "Please select a valid gender.";

    } else {

        // Insert registration details into the database
        try {

            $sql = "INSERT INTO registrations
                    (name, email, phone, college, event_name, gender)
                    VALUES
                    (:name, :email, :phone, :college, :event_name, :gender)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":phone" => $phone,
                ":college" => $college,
                ":event_name" => $event,
                ":gender" => $gender
            ]);

            // Display success page only after saving
            $submitted = true;

        } catch (PDOException $e) {

            $error = "Registration could not be saved. Please try again.";

        }

    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <a href="register.php" class="active">Register</a>
</nav>

<main class="container">

<?php if ($submitted) { ?>

    <div class="form-box success-box">

        <div class="success-icon">✓</div>

        <h2>Registration Completed!</h2>

        <p class="success">
            Congratulations! Your registration has been
            successfully submitted.
        </p>

        <p class="confirmation-note">
            Thank you for choosing EventHub.
            We look forward to your participation!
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

        <div class="success-actions">

            <a href="events.php" class="btn">
                Explore More Events
            </a>

            <a href="index.php" class="secondary-btn">
                Back to Home
            </a>

        </div>

    </div>

<?php } else { ?>

    <div class="form-box">

        <h2>Participant Registration Form</h2>

        <p class="form-description">
            Fill in your details below to register for an event.
        </p>

        <?php if ($error != "") { ?>

            <p class="error">
                <?php echo safe($error); ?>
            </p>

        <?php } ?>

        <form method="POST" action="register.php" id="eventForm">

            <label for="name">Full Name:</label>

            <input
                type="text"
                name="name"
                id="name"
                value="<?php echo safe($name); ?>"
                placeholder="Enter your full name"
                pattern="[a-zA-Z ]{2,60}"
                maxlength="60"
                required
            >

            <label for="email">Email Address:</label>

            <input
                type="email"
                name="email"
                id="email"
                value="<?php echo safe($email); ?>"
                placeholder="Enter your email address"
                required
            >

            <label for="phone">Phone Number:</label>

            <input
                type="tel"
                name="phone"
                id="phone"
                value="<?php echo safe($phone); ?>"
                placeholder="Enter 10-digit phone number"
                maxlength="10"
                pattern="[0-9]{10}"
                required
            >

            <label for="college">College Name:</label>

            <input
                type="text"
                name="college"
                id="college"
                value="<?php echo safe($college); ?>"
                placeholder="Enter your college name"
                required
            >

            <label for="event">Select Event:</label>

            <select name="event" id="event" required>

                <option value="">Choose an Upcoming Event</option>

                <?php foreach ($availableEvents as $availableEvent) { ?>

                    <option
                        value="<?php echo safe($availableEvent); ?>"
                        <?php echo ($event == $availableEvent) ? "selected" : ""; ?>
                    >
                        <?php echo safe($availableEvent); ?>
                    </option>

                <?php } ?>

            </select>

            <label>Gender:</label>

            <div class="radio-group">

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Male"
                        <?php echo ($gender == "Male") ? "checked" : ""; ?>
                        required
                    >
                    Male
                </label>

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Female"
                        <?php echo ($gender == "Female") ? "checked" : ""; ?>
                    >
                    Female
                </label>

                <label>
                    <input
                        type="radio"
                        name="gender"
                        value="Other"
                        <?php echo ($gender == "Other") ? "checked" : ""; ?>
                    >
                    Other
                </label>

            </div>

            <button type="submit" id="submitBtn">
                Complete Registration
            </button>

            <button type="reset" class="reset-btn">
                Reset Form
            </button>

        </form>

    </div>

<?php } ?>

</main>

<footer>
    <p>&copy; 2026 EventHub. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>

</body>
</html>
