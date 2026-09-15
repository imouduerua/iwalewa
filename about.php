<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'components/head.php';?>
    <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.css"/>
   
 <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://iwalewagallery.com/pics/office.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-top: -50px;
            text-align: center;
        }
        .team-member {
            margin-bottom: 30px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 100%;
            height: 100%;
        }
        .team-img-nodl {
            width: 200px;
            height: 200px;
            background-size: cover;
            background-position: center;
            border-radius: 50%;
            border: 5px solid #f8f9fa;
            margin: 0 auto 15px auto;
            display: block;
            pointer-events: none;
            user-select: none;
        }
        .team-img-nodl::after {
            content: "";
            display: block;
            width: 100%;
            height: 100%;
            background: transparent;
        }
        .map-container {
            height: 400px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .mission-card {
            border-left: 5px solid #8B4513;
            transition: transform 0.3s;
        }
        .mission-card:hover {
            transform: translateY(-5px);
        }
        h1,h2,h3{
            background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;
        }
    </style>
</head>
<body class="container-fluid" style="font-family: 'Commissioner';">
  <header>
   <!--HEADER TAG-->
   <?php include 'components/header.php';?>
   <?php include 'components/offcanvas_sm.php';?>
  </header>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <p class="display-3 fw-bold mb-4">Iwalewa Gallery of Art</p>
            <p class="lead">Celebrating African artistic heritage through contemporary expressions</p>
        </div>
    </section>

    <!-- Office Profile Section -->
<section class="py-5 position-relative" style="background: linear-gradient(90deg, rgba(235, 234, 234, 0.8) 0%, rgba(235, 234, 234, 0.0) 100%);">
    <!-- Overlay to make text more readable -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(255,255,255,0.8);"></div>
    
    <div class="container position-relative"> <!-- position-relative brings container above overlay -->
        <div class="row align-items-center">
            <h2 class="fw-bold mb-4">Our Gallery</h2>
            <p class="lead">Iwalewa Gallery of Art – Your Premier Destination for Contemporary African Art in Lagos.</p>
            <p>Founded in 2017 by artist and curator Femi Williams, Iwalewa Gallery has become one of the best art galleries in Nigeria, showcasing thousands of works from emerging and established Nigerian contemporary artists. Located in the heart of Lekki, our space is a cultural hub for discovering original African art, from vibrant paintings to thought-provoking installations.</p>            
            <div>
                <p><b>Why Visit Iwalewa Gallery, Lagos?</b></p>
            <ul>
                <li>Exhibitions & Events: Explore cutting-edge Lekki art exhibitions featuring the finest African modern art.</li>
                <li>Collector’s Haven: Looking to buy original African art online or in-person? We offer curated pieces for art investment.</li>
                <li>Cultural Hub: Engage with the Nigeria art scene through workshops, talks, and cultural art events in Lagos.</li>
            </ul>
            <p>Named after the Yoruba word for "beauty and character," Iwalewa Gallery bridges tradition and innovation. Whether you're an African art collector or a first-time visitor, our Lekki art gallery promises inspiring encounters.</p>
            </div>
            <div class="row mt-4">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 mission-card">
                        <div class="card-body">
                            <h5 class="card-title">Our Vision</h5>
                            <p class="card-text">To be the premier destination for contemporary African art and a bridge between African artists and global audiences.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 mission-card">
                        <div class="card-body">
                            <h5 class="card-title">Our Values</h5>
                            <p class="card-text">Authenticity, Innovation, Community, Education, and Preservation of cultural heritage.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- Team Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Meet Our Team</h2>
            <div class="row justify-content-center gx-4 gy-4">
                <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                    <div class="team-member">
                        <div class="team-img-nodl" style="background-image: url('https://iwalewagallery.com/pics/Femi_wiliams.webp');" oncontextmenu="return false;" aria-label="Femi Williams"></div>
                        <h4>Femi Williams</h4>
                        <h6 class="text-muted">Founder & Director</h6>
                        <p>Femi Williams is an artist, art dealer, and founder of Iwalewa Gallery of Arts. A Painting graduate (with distinction) from Auchi Polytechnic, he began collecting peers' works as a student, refining his eye for talent. His gallery promotes emerging artists and fosters cultural exchange.</p>
                        <div class="social-links">
                            <a href="https://www.linkedin.com/in/femi-williams-3aa15552?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app" target="blank" class="text-decoration-none mx-1"><i class="fab fa-linkedin"></i></a>
                            <!--<a href="#" class="text-decoration-none mx-1"><i class="fab fa-twitter"></i></a>-->
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                    <div class="team-member">
                        <div class="team-img-nodl" style="background-image: url('https://iwalewagallery.com/pics/emmanuel_isaiah.jpg');" oncontextmenu="return false;" aria-label="Emmanuel Osamudiamen Isaiah"></div>
                        <h4>Emmanuel Osemudiamen Isaiah</h4>
                        <h6 class="text-muted">Gallery Operations & Client Relations</h6>
                        <p>Emmanuel is responsible for managing the gallery space and serves as the primary point of contact for clients, both online and offline. His dedication ensures a welcoming atmosphere and smooth experience for all visitors and collectors.</p>
                        <div class="social-links">
                            <a href="https://wa.me/2348072864925" class="text-decoration-none mx-1" target="_blank" rel="noopener">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>

                 <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                    <div class="team-member">
                        <div class="team-img-nodl" style="background-image: url('https://iwalewagallery.com/pics/kemi_owo.jpg');" oncontextmenu="return false;" aria-label="Emmanuel Osamudiamen Isaiah"></div>
                        <h4>Kemi Owo</h4>
                        <h6 class="text-muted">Artistic Director, Iwalewa Gallery North America</h6>
                        <p>Kemi Owo, Chief Curator and Director of North America Operations at Iwalewa Gallery, bridges Lagos and the global art scene—championing contemporary African art that honors heritage, reimagines possibility, and transforms culture into a catalyst for collective transformation.</p>
                        <div class="social-links">
                            <a href="https://wa.me/14698222904" class="text-decoration-none mx-1" target="_blank" rel="noopener">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- New Team Member (placeholder) -->
                   <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                    <div class="team-member">
                        <div class="team-img-nodl" style="background-image: url('https://iwalewagallery.com/pics/vincent.jpg');" oncontextmenu="return false;" aria-label="New Team Member"></div>
                        <h4>Vincent Odigie</h4>
                        <h6 class="text-muted">Marketing Executive</h6>
                        <p>Vincent Odigie, Marketing Executive with 13 years’ experience, drives impactful campaigns in Arts and Culture. At Iwalewa Gallery, he blends creative insight, data strategy, and leadership to boost visibility and engagement. As UN SDGs consultant, he crafts culturally relevant initiatives advancing social impact and global good.</p>
                        <div class="social-links">
                            <a href="mailto:vincentodigie@iwalewagallery.com" class="text-decoration-none mx-1" target="_blank" rel="noopener"><i class="fas fa-envelope"></i></a>
                            <a href="https://wa.me/2347061031452" class="text-decoration-none mx-1" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                    <div class="team-member">
                        <div class="team-img-nodl" style="background-image: url('https://iwalewagallery.com/pics/imoudu_emma.jpg');" oncontextmenu="return false;" aria-label="Imoudu Emma"></div>
                        <h4>Imoudu Emma</h4>
                        <h6 class="text-muted">IT Manager.</h6>
                        <p>Imoudu Emma manages all aspects of Iwalewa Gallery's online presence, including the website and digital marketing. With a passion for connecting art to a wider audience, Emma ensures our gallery reaches art lovers everywhere.</p>
                        <div class="social-links">
                            <a href="https://linkedin.com/in/emma-imoudu-b2053b203" target="blank" class="text-decoration-none mx-1"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Visit Us</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="map-container">
                        <!-- Google Maps Embed -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.6356841739916!2d3.4587934736661383!3d6.440808093550458!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103bf4550da14bc3%3A0x5c06c7a60b2e6aa7!2s29a%20Chris%20Madueke%20Dr%2C%20Lekki%20Phase%20I%2C%20Lekki%20106104%2C%20Lagos%2C%20Nigeria!5e0!3m2!1sen!2sch!4v1755015631947!5m2!1sen!2sch" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" 
                                width="100%" 
                                height="100%" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy"></iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h4>Gallery Hours</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>Tuesday - Friday:</strong> 09:00 AM - 6:00 PM</li>
                        <li class="mb-2"><strong>Saturday:</strong> 11:00 AM - 6:00 PM</li>
                        <li class="mb-2"><strong>Sunday:</strong> 2:00 PM - 6:00 PM (Appointments Only)</li>
                        <li class="mb-2"><strong>Monday:</strong> 12:00 PM - 6:00 PM (Appointments Only)</li>
                    </ul>
                    
                    <h4 class="mt-4">Contact Information</h4>
                    <address>
                        <strong>Iwalewa Gallery of Art (Lagos)</strong><br>
                        29A Chris Madueke Drive<br>
                        Lekki Phase One, Lagos<br>
                        Nigeria<br><br>
                        <i class="fas fa-phone"></i> +234 806 375 9134<br>
                        <i class="fas fa-envelope"></i> info@iwalewagallery.com
                    </address>

                    <h5 class="mt-3">UK Office</h5>
                    <address>
                        <strong>Iwalewa Gallery - London</strong><br>
                        Yard A Charfleet Close<br>
                        Charfleet Industrial Estate, Canvey Island<br>
                        SS80PW<br>
                        United Kingdom<br>
                        <br>
                        <i class="fas fa-phone"></i>Telephone: +44 12 1268 653427<br>
                        <i class="bi bi-telephone-fill" aria-hidden="true"></i>Landline: 07827326023<br>
                        <a href="https://www.google.com/maps/search/?api=1&query=Yard+A+Charfleet+Close+Canvey+Island+SS80PW" target="_blank" rel="noopener" class="text-decoration-none">
                            <i class="bi bi-geo-alt-fill"></i> Get directions
                        </a>
                    </address>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'components/footer.php';?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="components/toggle.js"></script>
</body>
</html>