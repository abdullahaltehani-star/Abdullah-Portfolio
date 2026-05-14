<?php
include 'db_connect.php';

$profile_sql = "SELECT * FROM profile LIMIT 1";
$profile_result = $conn->query($profile_sql);
$profile = $profile_result->fetch_assoc();

$skills_sql = "SELECT * FROM skills";
$skills_result = $conn->query($skills_sql);

$projects_sql = "SELECT * FROM projects";
$projects_result = $conn->query($projects_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AbdullahSWE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div class="menu-icon" id="menuIcon">☰</div>
        <div class="logo"></div>
        <ul id="navLinks">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About me</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#contact">Contact me</a></li>
            <li><button id="themeToggle" class="btn-secondary" style="padding: 5px 15px; border-radius: 20px;">☀️ Light</button></li>
        </ul>
        <a href="#contact" class="hire-btn">Hire Me</a>
    </nav>

    <div class="main-container">
        <section id="home" class="content-section">
            <div class="hero-content">
                <p>Hi I am</p>
                <h1><?php echo $profile['name']; ?></h1>
                <h2 class="highlight"><?php echo $profile['job_title']; ?></h2>
                <div class="hero-buttons">
                    <a href="#contact" class="btn-primary">Hire Me</a>
                    <a href="Abdullah_CV.pdf" download class="btn-secondary" style="text-decoration: none; display: inline-block; text-align: center;">Download CV</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="GraduationPic.jpeg" alt="Abdullah ALTehani">
            </div>
        </section>

        <section id="about" class="content-section">
            <h2 class="highlight">About Me</h2>
            <p><?php echo $profile['about_text']; ?></p>
        </section>

        <section id="skills" class="content-section">
            <h2 class="highlight">Skills</h2>
            <div class="projects-container">
                <?php
                if ($skills_result->num_rows > 0) {
                    while($row = $skills_result->fetch_assoc()) {
                        echo "<div class='project-card'>";
                        echo "<h3>" . $row['category'] . "</h3>";
                        echo "<p>" . $row['skill_list'] . "</p>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
        </section>

        <section id="projects" class="content-section">
            <h2 class="highlight">Projects</h2>
            <div class="projects-container">
                <?php
                if ($projects_result->num_rows > 0) {
                    while($row = $projects_result->fetch_assoc()) {
                        echo "<div class='project-card'>";
                        echo "<h3>" . $row['title'] . "</h3>";
                        echo "<p>" . $row['description'] . "</p>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
        </section>

        <section id="contact" class="content-section">
            <h2 class="highlight">Contact Me</h2>
            <form action="process_contact.php" method="post">
                <input type="text" name="sender_name" placeholder="Your Name" required>
                <input type="email" name="sender_email" placeholder="Your Email" required>
                <textarea name="message" placeholder="Your Message" required></textarea>
                <button type="submit" class="btn-primary">Send</button>
            </form>
        </section>
    </div>

    <script src="script.js"></script>
</body>
</html>