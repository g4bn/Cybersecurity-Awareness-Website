<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CyberSec Dashboard</title>

    <!-- Orbitron font and styles -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        /* Inline fallback in case external CSS fails to load */
        body {
            font-family: 'Orbitron', sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        header {
            background-color: #1e1e1e;
            padding: 20px;
        }

        h2 {
            font-size: 2rem;
            color: #00ff99;
        }

        nav ul {
            list-style-type: none;
            padding: 0;
            margin-top: 20px;
        }

        nav ul li {
            display: inline;
            margin: 0 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: #00c3ff;
            font-weight: bold;
            transition: color 0.3s ease-in-out;
        }

        nav ul li a:hover {
            color: #ff4081;
        }

        section {
            margin: 40px auto;
            padding: 20px;
            width: 80%;
            max-width: 900px;
            background-color: #1e1e1e;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 195, 255, 0.5);
        }

        p {
            font-size: 1.2rem;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            background: #00c3ff;
            color: #121212;
            font-size: 1.1rem;
            padding: 10px 18px;
            margin: 20px 0;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }

        .btn:hover {
            background: #ff4081;
            color: #fff;
        }
    </style>
</head>
<body>

    <header>
        <h2>Cyber Security Awareness</h2>
    </header>

    <nav>
        <ul>
            <li><a href="phishing-attacks.html">Phishing Attacks</a></li>
            <li><a href="attack-targets.html" class="nav-link">Attack Targets</a></li>
            <li><a href="malware-infections.html" class="nav-link">Malware Infections</a></li>
            <li><a href="password-security.html" class="nav-link">Password Security</a></li>
            <li><a href="social-engineering.html" class="nav-link">Social Engineering</a></li>
        </ul>
    </nav>

    <section style="background-color: #1e1e1e; color: #e0e0e0; padding: 20px; margin: 20px auto; border-left: 5px solid #00c3ff; width: 90%; max-width: 900px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 195, 255, 0.4); font-family: 'Orbitron', sans-serif;">
        <h2 style="color: #00c3ff; margin-bottom: 10px;">Welcome!</h2>
        <p style="font-size: 1.1rem; line-height: 1.6;">
            Cybersecurity is the practice of protecting systems, networks, and data from digital attacks. With the increasing threat of malware, phishing, and password breaches, it's essential to stay informed and practice good digital hygiene. Understanding the basics of cybersecurity helps you safeguard your personal information and maintain online safety.
        </p>
    </section>


    <section>
        <p>This is your dashboard where you can access various cybersecurity resources above tailored to your learning journey.</p>
        <p style="margin-top: 10px; color: #00ff99; font-weight: bold;">
            Enjoy learning!</p>
    </section>
    <a class="btn" href="logout.php">Logout</a>

</body>
</html>
