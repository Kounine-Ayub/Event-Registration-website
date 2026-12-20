
<?php

$events = [

    [
        "name" => "Web Development Workshop",
        "description" => "Learn HTML, CSS and JavaScript through practical sessions.",
        "date" => "15 December 2026",
        "mode" => "Offline",
        "status" => "completed"
    ],

    [
        "name" => "AI and Machine Learning Seminar",
        "description" => "Explore the fundamentals and applications of AI and ML.",
        "date" => "20 December 2026",
        "mode" => "Online",
        "status" => "ongoing"
    ],

    [
        "name" => "Technical Quiz Competition",
        "description" => "Test your technical knowledge and compete with others.",
        "date" => "25 December 2026",
        "mode" => "Offline",
        "status" => "upcoming"
    ],

    [
        "name" => "Cyber Security Workshop",
        "description" => "Understand cybersecurity concepts and online safety.",
        "date" => "10 November 2026",
        "mode" => "Offline",
        "status" => "completed"
    ],

    [
        "name" => "Cloud Computing Seminar",
        "description" => "Discover cloud technologies and their real-world uses.",
        "date" => "28 December 2026",
        "mode" => "Online",
        "status" => "upcoming"
    ],

    [
        "name" => "Python Programming Workshop",
        "description" => "Learn Python programming and basic problem solving.",
        "date" => "5 January 2027",
        "mode" => "Offline",
        "status" => "upcoming"
    ],

    [
        "name" => "UI/UX Design Workshop",
        "description" => "Explore user interface design and user experience.",
        "date" => "12 January 2027",
        "mode" => "Online",
        "status" => "upcoming"
    ]

];

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$categories = [
    "upcoming" => "Upcoming Events",
    "ongoing" => "Ongoing Events",
    "completed" => "Completed Events"
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - EventHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Our Events</h1>
    <p>Explore, Participate and Make Memories</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="events.php" class="active">Events</a>
    <a href="register.php">Register</a>
</nav>

<main class="container">

    <div class="event-intro">
        <h2 class="section-title">Discover Our Events</h2>
        <p>
            Browse through our events and find opportunities
            to learn, participate and showcase your talents.
        </p>
    </div>

    <?php foreach ($categories as $status => $heading) { ?>

        <section class="event-section">

            <h2 class="category-title">
                <?php echo safe($heading); ?>
            </h2>

            <div class="cards">

                <?php
                $found = false;

                foreach ($events as $event) {

                    if ($event["status"] == $status) {

                        $found = true;
                ?>

                    <div class="event-card">

                        <span class="status-badge <?php echo safe($status); ?>">
                            <?php echo ucfirst(safe($status)); ?>
                        </span>

                        <h3><?php echo safe($event["name"]); ?></h3>

                        <p><?php echo safe($event["description"]); ?></p>

                        <p>
                            <strong>Date:</strong>
                            <?php echo safe($event["date"]); ?>
                        </p>

                        <p>
                            <strong>Mode:</strong>
                            <?php echo safe($event["mode"]); ?>
                        </p>

                        <?php if ($status == "upcoming") { ?>

                            <a
                                href="register.php?event=<?php echo urlencode($event['name']); ?>"
                                class="btn">
                                Register Now
                            </a>

                        <?php } elseif ($status == "ongoing") { ?>

                            <button type="button" class="disabled-btn" disabled>
                                Event Ongoing
                            </button>

                        <?php } else { ?>

                            <button type="button" class="disabled-btn" disabled>
                                Event Completed
                            </button>

                        <?php } ?>

                    </div>

                <?php
                    }
                }
                ?>

                <?php if (!$found) { ?>

                    <p>No events available in this category.</p>

                <?php } ?>

            </div>

        </section>

    <?php } ?>

</main>

<footer>
    <p>&copy; 2026 EventHub. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>

</body>
</html>
