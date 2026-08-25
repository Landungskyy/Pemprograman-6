
<?php
include "koneksi.php";

$skills = mysqli_query($koneksi, "SELECT * FROM skills");
$projects = mysqli_query($koneksi, "SELECT * FROM projects");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Portfolio</title>
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar-custom">
    <div class="nav-container">
        <div class="logo">
            <img src="img/andreas.png" alt="Andreas">
        </div>
        <div class="menu">
            <a href="#">Home</a>
            <a href="#">Services</a>
            <a href="#">About</a>
            <a href="#">Contact</a>
        </div>
    </div>
</nav>
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <!-- TEXT -->
            <div class="col-md-6">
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
                <button class="btn btn-success">
                    View My Project
                </button>
            </div>
            <div class="col-md-6 text-center">
                <img 
                    src="img/andreas2.png"
                    class="hero-img"
                    alt="Andreas">
            </div>
        </div>
    </div>
</section>
<section class="services">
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
            <?php while ($skill = mysqli_fetch_assoc($skills)) { ?>
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-number">
                    </div>
                    <div class="service-icon">
                        <img 
                            src="img/<?php echo $skill['image']; ?>"
                            alt="<?php echo $skill['title']; ?>">
                    </div>
                    <h3>
                       <?php echo $skill['title']; ?>
                    </h3>
                </div>
            </div>
            <?php } ?>
             </div>
</section>

<section class="services">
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

            <?php while ($project = mysqli_fetch_assoc($projects)) { ?>

                <div class="col-md-4">
                    <div class="service-card">

                        <div class="service-icon">
                            <img 
                                src="img/<?php echo $project['image']; ?>"
                                alt="<?php echo $project['title']; ?>">
                        </div>

                        <h3>
                            <?php echo $project['title']; ?>
                        </h3>

                        <p>
                            <?php echo $project['description']; ?>
                        </p>

                    </div>
                </div>

            <?php } ?>

        </div>
    </div>
</section>
<section class="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <p class="about-label">
                </p>
                <h2>
                    More Than Just
                    <br>
                    Technical Skills.
                </h2>
                <p class="about-text">
                    I am landung, a student with a strong interest
                    in technology, automation, and engineering.
                    I enjoy exploring how machines, electrical
                    systems, and sensors work together to create
                    practical and efficient solutions. I believe 
                    that learning by doing is the best
                    way to turn curiosity into real skills.
                </p>
                <button class="btn btn-success">
                    Let's Connect
                </button>
            </div>
            <div class="col-md-6">
                <div class="quick-facts">
                      <div class="quick-title">
                     QUICK FACTS
                    </div>
                    <!-- FACT 1 -->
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
                    <!-- FACT 2 -->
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
                    <!-- FACT 3 -->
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
                    <!-- FACT 4 -->
                    <div class="fact-item">
                        <div class="fact-number">
                            04
                        </div>
                        <div>
                            <p class="fact-label">
                                MINDSET
                            </p>
                            <h4>
                                Learn • Build • Improve
                            </h4> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- CONTACT TEXT -->
            <div class="col-md-5">
                <p class="contact-label">
                    GET IN TOUCH
                </p>
                <h2>
                    Let's Build
                    <br>
                    Something Together.
                </h2>
                <p class="contact-text">
                    Have a project, idea, or just want to
                    connect? Feel free to reach out.
                </p>
                <div class="contact-info">
                    <p>
                        <strong>Email</strong>
                        <br>
                        andreaslandung2018@email.com
                    </p>
                    <p>
                        <strong>Location</strong>
                        <br>
                        Indonesia
                    </p>
                </div>
            </div>
            <!-- CONTACT FORM -->
            <div class="col-md-7">
                <div class="contact-form">
                    <div class="mb-3">
                        <label class="form-label">
                            Name
                        </label>
                        <input 
                            type="text"
                            class="form-control"
                            placeholder="Your name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Email
                        </label>
                        <input 
                            type="email"
                            class="form-control"
                            placeholder="Your email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Message
                        </label>
                        <textarea 
                            class="form-control"
                            rows="5"
                            placeholder="Tell me about your project..."></textarea>
                    </div>
                    <button class="btn btn-success">
                        Send Message
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="footer-name">
                    LANDUNG<span>.</span>
                </h3>
                <p class="footer-role">
                    Mechatronics Engineering
                </p>
                <p class="footer-description">
                    Exploring automation, engineering,
                    and technology to build meaningful solutions.
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="footer-label">
                </p>
                <div class="footer-links">
                <a href="#" title="LinkedIn"><img src="img/linkedin.png" alt="LinkedIn"></a>
                <a href="#" title="GitHub"><img src="img/github.png" alt="GitHub"></a>
                <a href="#" title="Email"><img src="img/email.png" alt="Email"></a>
                <a href="#" title="Instagram"><img src="img/instagram.png" alt="Instagram"></a>
                <a href="#" title="WhatsApp"><img src="img/whatsapp.png" alt="WhatsApp"></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>
                © 2026 Landung. All Rights Reserved.
            </p>
            <div class="footer-menu">
                <a href="#">
                    Home
                </a>
                <a href="#">
                    Services
                </a>
                <a href="#">
                    About
                </a>
                <a href="#">
                    Contact
                </a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>