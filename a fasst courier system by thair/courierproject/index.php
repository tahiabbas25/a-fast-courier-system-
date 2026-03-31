<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fast Courier System - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Fast Courier</div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#track">Track Courier</a></li>
                <li><a href="#cost">Postal Cost</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Fastest & Reliable Courier Service</h1>
            <p>Book and track your couriers with ease.</p>
            <a href="login.php" class="btn">Book Now</a>
        </section>

        <section id="track" class="track-section">
            <h2>Track Your Courier</h2>
            <form action="track_status.php" method="POST">
                <input type="text" name="awb_no" placeholder="Enter AWB Number" required>
                <button type="submit" class="btn">Track</button>
            </form>
        </section>

        <section id="about" class="about-section">
            <h2>About Us</h2>
            <p>We provide global courier services with high reliability and low costs. Our system allows users to book, track, and manage their deliveries efficiently.</p>
        </section>

        <section id="cost" class="cost-section">
            <h2>Calculate Postal Cost</h2>
            <form id="cost-calc">
                <input type="number" id="weight" placeholder="Weight (kg)" required>
                <input type="number" id="distance" placeholder="Distance (km)" required>
                <button type="button" onclick="calculateCost()" class="btn">Calculate</button>
                <p id="cost-result"></p>
            </form>
        </section>

        <section id="contact" class="contact-section">
            <h2>Contact Us</h2>
            <form action="submit_complaint.php" method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="complaint" placeholder="Your Complaint" required></textarea>
                <button type="submit" class="btn">Submit Complaint</button>
            </form>
        </section>

        <section id="feedback" class="feedback-section">
            <h2>Feedback</h2>
            <form action="submit_feedback.php" method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="feedback" placeholder="Your Feedback" required></textarea>
                <button type="submit" class="btn">Submit Feedback</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Fast Courier System by Thair. All Rights Reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
