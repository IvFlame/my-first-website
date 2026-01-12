<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Blueasy Project</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav>
        <a href="#hero" class="logo">BLUEASY</a>
        <ul class="menu">
            <li><a href="#hero" class="active">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#testimonials">Testimonials</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
</header>

<section id="hero">
    <div class="hero-text">
        <h1>“I’m looking for the unexpected.</h1>
        <p>I’m looking for things I’ve never seen before.”</p>
    </div>
</section>

<section id="services">
    <h2>Services</h2>
    <div class="services-container">
        <div class="service-box">
            <div class="icon">☕</div>
            <h3>Coffee</h3>
            <p>Apple pie icing sweet. Brownie jelly-o applicake applicake sweet roll liquorice bear claw. Jujubes carrot cake cotton candy sweet tart brownie.</p>
        </div>
        <div class="service-box">
            <div class="icon">📷</div>
            <h3>Instant</h3>
            <p>Apple pie icing sweet. Brownie jelly-o applicake applicake sweet roll liquorice bear claw. Jujubes carrot cake cotton candy sweet tart brownie.</p>
        </div>
        <div class="service-box">
            <div class="icon">⚙️</div>
            <h3>Serious</h3>
            <p>Apple pie icing sweet. Brownie jelly-o applicake applicake sweet roll liquorice bear claw. Jujubes carrot cake cotton candy sweet tart brownie.</p>
        </div>
        <div class="service-box">
            <div class="icon">🖼️</div>
            <h3>Frame</h3>
            <p>Apple pie icing sweet. Brownie jelly-o applicake applicake sweet roll liquorice bear claw. Jujubes carrot cake cotton candy sweet tart brownie.</p>
        </div>
    </div>
</section>

<section id="testimonials">
    <h2>Testimonials</h2>
    <p class="quote">
        <?php
        // load quote from file
        if(file_exists('testimonial_citaat.txt')){
            echo nl2br(htmlspecialchars(file_get_contents('testimonial_citaat.txt')));
        } else {
            echo "Applicake chocolate cake wafer toffee pie soufflé wafer. Tart marshmallow wafer macaroon cheesecake jelly. Gingerbread cookie soufflé sweet roll sweet roll jelly-o.";
        }
        ?>
    </p>
    <p class="author">- Walter White</p>
</section>

<section id="contact">
    <h2>Contact</h2>
    <div class="contact-container">
        <div class="form-part">
            <form>
                <input type="text" placeholder="Full name" required>
                <input type="email" placeholder="Email" required>
                <textarea placeholder="Message" rows="7" required></textarea>
                <button type="submit">Message</button>
            </form>
        </div>
        <div class="info-part">
            <p>Jujubes bear claw croissant wafer sweet lemon drops brownie chocolate bar. Sweet lollipop halvah tootsie roll cake fruitcake. Chocolate cake chocolate bar gingerbread lollipop tart.</p>
            <p>Linda Newman<br>W325 State Road 123<br>Mondovi, WI(Wisconsin) 98746-54321<br>(715) 946 - 1234</p>
        </div>
    </div>
</section>

<footer>
    <p>
        <a href="#hero">Home</a> |
        <a href="#services">Services</a> |
        <a href="#">Portfolio</a> |
        <a href="#contact">Contact</a>
    </p>
    <p>© 2013 my school project</p>
</footer>

</body>
</html>
