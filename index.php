<?php
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact (name, email, message)
            VALUES ('$name', '$email', '$message')";

    mysqli_query($koneksi, $sql);
}
$query = mysqli_query($koneksi, "SELECT * FROM project");
$skillQuery = mysqli_query($koneksi, "SELECT * FROM skills");

$skillLabels = [];
$skillValues = [];

while ($skill = mysqli_fetch_assoc($skillQuery)) {
    $skillLabels[] = $skill['name'];
    $skillValues[] = $skill['value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landung | Portfolio</title>
    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar-custom">
        <div class="nav-container">
            <a href="#home" class="logo">
                <img src="img/andreas.png" alt="Landung">
            </a>
            <div class="menu">
                <a href="#home" class="active">Home</a>
                <a href="#skills">Services</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
            </div>
        </div>
    </nav>
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>
                        Hello, I'm Landung
                    </h1>
                    <h3>
                        Digital Enthusiast & Creative Thinker
                    </h3>
                    <p>
                        Turning ideas into meaningful digital experiences
                        through creativity, technology, and thoughtful design.
                    </p>
                    <a href="#projects" class="btn">
                        View My Project
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <img
                        src="img/andreas2.png"
                        alt="Landung"
                        class="hero-image">
                </div>
            </div>
        </div>
    </section>
    <section id="skills" class="services">
        <div class="container">
            <div class="section-title text-center">
                <p class="section-label">
                    MY EXPERTISE
                </p>
                <h2>
                    Technical Skills
                </h2>
            </div>
            <div class="row g-4">
                <!-- SKILL 1 -->
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-number">
                            01
                        </div>
                        <div class="service-icon">
                            <img
                                src="img/cnc.jpeg"
                                alt="CNC Automation">
                        </div>
                        <h3>
                            CNC Automation
                        </h3>
                    </div>
                </div>
                <!-- SKILL 2 -->
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-number">
                            02
                        </div>
                        <div class="service-icon">
                            <img
                                src="img/elektrik.jpeg"
                                alt="Electrical Engineering">
                        </div>
                        <h3>
                            Electrical Engineering
                        </h3>
                    </div>
                </div>
                <!-- SKILL 3 -->
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-number">
                            03
                        </div>
                        <div class="service-icon">
                            <img
                                src="img/sensor.png"
                                alt="Sensor & Instrumentation">
                        </div>
                        <h3>
                            Sensor & Instrumentation
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="projects" class="services">
        <div class="container">
            <div class="section-title text-center">
                <p class="section-label">
                    MY PROJECTS
                </p>
                <h2>
                    Featured Projects
                </h2>
            </div>
            <div class="row g-4">
                <!-- PROJECT 1 -->
                <div class="col-md-4">
                    <div class="service-card project-card">
                        <div class="service-number">
                            01
                        </div>
                        <h3>
                            CNC Automation
                        </h3>
                        <p class="project-description">
                           Developed automation solutions involving CNC systems, focusing on machine control, precision, and production efficiency.
                        </p>
                    </div>
                </div>
                <!-- PROJECT 2 -->
                <div class="col-md-4">
                    <div class="service-card project-card">
                        <div class="service-number">
                            02
                        </div>
                        <h3>
                            Electrical Engineering
                        </h3>
                        <p class="project-description">
                            Applied electrical engineering concepts to control systems, wiring, and practical electrical projects.
                        </p>
                    </div>
                </div>
                <!-- PROJECT 3 -->
                <div class="col-md-4">
                    <div class="service-card project-card">
                        <div class="service-number">
                            03
                        </div>
                        <h3>
                            Sensor & Instrumentation
                        </h3>
                        <p class="project-description">
                           Explored sensor and instrumentation systems to support accurate measurement, monitoring, and automation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="about" class="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- ABOUT TEXT -->
                <div class="col-lg-6">
                    <p class="section-label">
                       
                    </p>
                    <h2>
                        More Than Just
                        <br>
                        Technical Skills.
                    </h2>
                    <p class="about-text">
                        I am Landung, a student with a strong interest
                        in technology, automation, and engineering.

                        I enjoy exploring how machines, electrical
                        systems, and sensors work together to create
                        practical and efficient solutions.
                    </p>
                    <p class="about-text">
                        I believe that learning by doing is the best
                        way to turn curiosity into real skills.
                    </p>
                    <a href="#contact" class="btn">
                        Let's Connect
                    </a>
                </div>
                <!-- QUICK FACTS -->
                <div class="col-lg-6">
                    <div class="quick-facts">
                        <div class="quick-title">
                            QUICK FACTS
                        </div>
                        <canvas id="skillChart"></canvas>
                        <div class="fact-item">
                            <div class="fact-number">
                                01
                            </div>
                            <div>
                                <p class="fact-label">
                                    EDUCATION
                                </p>
                                <h4>
                                    Mechatronics Engineering
                                </h4>
                            </div>
                        </div>
                        <div class="fact-item">
                            <div class="fact-number">
                                02
                            </div>
                            <div>
                                <p class="fact-label">
                                    FOCUS
                                </p>
                                <h4>
                                    Automation & Engineering
                                </h4>
                            </div>
                        </div>
                        <div class="fact-item">
                            <div class="fact-number">
                                03
                            </div>
                            <div>
                                <p class="fact-label">
                                    INTEREST
                                </p>
                                <h4>
                                    Technology & Innovation
                                </h4>
                            </div>
                        </div>
                        <div class="fact-item">
                            <div class="fact-number">
                                04
                            </div>
                            <div>
                                <p class="fact-label">
                                    MINDSET
                                </p>
                                <h4>
                                    Learn, Create & Improve
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="contact" class="contact">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- CONTACT TEXT -->
                <div class="col-lg-6">
                    <p class="contact-label">
                        GET IN TOUCH
                    </p>
                    <h2>
                        Let's Connect
                    </h2>
                    <p class="contact-text">
                        Have a project idea, collaboration,
                        or simply want to say hello?

                        Feel free to reach out through the
                        contact information below.
                    </p>
                    <div class="contact-info">
                        <p>
                            <strong>Email</strong><br>
                            andreaslandung2018@.com
                        </p>
                        <p>
                            <strong>Location</strong><br>
                            Indonesia
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-form">
                       <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">
                                    Name
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Your name"
                                     required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    Email
                                </label>
                                <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Your email"
                            required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    Message
                                </label>
                                <textarea
                                 name="message"
                               class="form-control"
                               rows="5"
                               placeholder="Tell me about your project..."
                               required></textarea>
                            </div>
                            <button
                                type="submit"
                                class="btn">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center">
                <!-- FOOTER DESCRIPTION -->
                <div class="col-lg-6">
                    <h3 class="footer-name">
                        LANDUNG
                    </h3>
                    <p class="footer-role">
                        Digital Enthusiast & Creative Thinker
                    </p>
                    <p class="footer-description">
                        Turning ideas into meaningful digital
                        experiences through creativity,
                        technology, and thoughtful design.
                    </p>
                </div>
                <div class="col-lg-6">
                    <p class="footer-label text-lg-end">
                        CONNECT WITH ME
                    </p>
                    <div class="footer-links">
                        <a href="mailto:andreaslandung2018@gmail.com" title="Email">
                            <img
                                src="img/email.png"
                                alt="Email">
                        </a>
                        <a href="https://github.com/Landungskyy" title="GitHub" target="_blank">
                            <img
                                src="img/github.png"
                                alt="GitHub">
                        </a>
                        <a href="https://www.instagram.com/andreasslw_/" title="Instagram" target="_blank">
                            <img
                                src="img/instagram.png"
                                alt="Instagram">
                        </a>
                        <a href="#" title="LinkedIn">
                            <img
                                src="img/linkedin.png"
                                alt="LinkedIn">
                        </a>
                        <a href="https://wa.me/6281232890132" title="WhatsApp" target="_blank">
                            <img
                                src="img/whatsapp.png"
                                alt="WhatsApp">
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>
                    © 2026 Landung. All Rights Reserved.
                </p>
                <div class="footer-menu">
                    <a href="#home">
                        Home
                    </a>
                    <a href="#about">
                        About
                    </a>
                    <a href="#contact">
                        Contact
                    </a>
                </div>
            </div>
        </div>
    </footer>
    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

   <script>
    const menuLinks = document.querySelectorAll(".menu a");

    menuLinks.forEach(function(link) {
        link.addEventListener("click", function(event) {
            event.preventDefault();

            menuLinks.forEach(function(item) {
                item.classList.remove("active");
            });
            this.classList.add("active");
            const target = document.querySelector(this.getAttribute("href"));

            target.scrollIntoView({
                behavior: "smooth"
            });
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const skillLabels = <?php echo json_encode($skillLabels); ?>;
    const skillValues = <?php echo json_encode($skillValues); ?>;
</script>
<script src="js/chart.js"></script>

<script>
    setInterval(function() {
        updateSkillChart();
    }, 500);
</script>

</body>
</html> 