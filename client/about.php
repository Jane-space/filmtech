<?php
// client/about.php
include '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FilmTech Enterprise - About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Link to your existing CSS file -->
    <link rel="stylesheet" href="style.css">
    <style>
        /* Additional styles for the background photo */
        .about {
            position: relative;
            z-index: 1;
            padding: 100px 0;
        }
        
        .about::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://images.unsplash.com/photo-1516387938699-a93567ec168e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            opacity: 0.15;
            z-index: -1;
        }
        
        .about-content {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .contact {
            background: rgba(248, 249, 250, 0.98) !important;
            position: relative;
            z-index: 1;
        }
        
        /* Adjust text colors for better contrast */
        .about h2, .contact h2 {
            color: #1e3c72 !important;
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px !important;
        }
        
        .about h2::after, .contact h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
        }
        
        .about-text p {
            color: #444 !important;
            font-size: 1.1rem;
            line-height: 1.8;
        }
        
        .feature {
            transition: transform 0.3s ease;
        }
        
        .feature:hover {
            transform: translateY(-5px);
        }
        
        .feature i {
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Google Maps link styling */
        .google-maps-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: #1e3c72;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 4px;
            background-color: rgba(74, 144, 226, 0.1);
            margin-top: 10px;
        }
        
        .google-maps-link:hover {
            color: #fff;
            background-color: #4a90e2;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .google-maps-link i {
            margin-right: 8px;
            font-size: 1.2rem;
        }
        
        /* Map preview styling */
        .map-preview {
            height: 200px;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .map-preview:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        
        .map-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .map-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .map-preview:hover .map-overlay {
            opacity: 1;
        }
        
        .map-overlay-text {
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 4px;
        }
        
        /* Ensure WhatsApp button works */
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
        }
        
        /* Clickable contact links styling */
        .contact-info a {
            color: #1e3c72 !important;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .contact-info a:hover {
            color: #4a90e2 !important;
            transform: translateX(5px);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'navbar.php'; ?>

    <!-- About Section -->
    <section id="about" class="about py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="text-center mb-5">About FilmTech Enterprise</h2>
                    
                    <div class="about-content">
                        <div class="about-text">
                            <p>At Filmtech Enterprises, located in Nairobi, we are dedicated to being your comprehensive one-stop solution for all professional and personal technology requirements. We understand the critical role reliable technology plays in today's dynamic environment.</p>
                            
                            <p>Our meticulously curated inventory features a diverse range of high-performance laptops, robust desktops, high-definition monitors, and essential accessories designed to optimize your productivity and connectivity. Furthermore, to safeguard your operations against power inconsistencies, we offer a selection of dependable UPS units.</p>
                            
                            <p>Beyond sales, Filmtech Enterprises provides expert repair services for a wide array of tech equipment. Our certified technicians are committed to restoring functionality and extending the lifespan of your devices with precision and efficiency.</p>
                            
                            <p>We pride ourselves on our unwavering commitment to customer satisfaction, delivering reliable and convenient service that our clients have come to trust. Our approach is centered on providing professional guidance and seamless support, ensuring your technology experience is both effortless and effective.</p>
                            
                            <p><strong>Choose Filmtech Enterprises for unparalleled product quality, expert service, and a partnership built on technological excellence and steadfast reliability.</strong></p>
                        </div>
                        
                        <div class="features row mt-5">
                            <div class="feature col-md-3 mb-4 text-center">
                                <i class="fas fa-laptop fa-3x mb-3"></i>
                                <h3>Comprehensive Inventory</h3>
                                <p>Laptops, desktops, monitors, accessories, and networking equipment</p>
                            </div>
                            <div class="feature col-md-3 mb-4 text-center">
                                <i class="fas fa-tools fa-3x mb-3"></i>
                                <h3>Expert Repair Services</h3>
                                <p>Certified technicians for all tech equipment repairs</p>
                            </div>
                            <div class="feature col-md-3 mb-4 text-center">
                                <i class="fas fa-handshake fa-3x mb-3"></i>
                                <h3>Customer Satisfaction</h3>
                                <p>Professional guidance and seamless support</p>
                            </div>
                            <div class="feature col-md-3 mb-4 text-center">
                                <i class="fas fa-shield-alt fa-3x mb-3"></i>
                                <h3>Reliable Solutions</h3>
                                <p>Technological excellence and steadfast reliability</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Contact Us</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="contact-info">
                        <div class="contact-item mb-4">
                            <i class="fas fa-map-marker-alt fa-2x text-primary mb-2"></i>
                            <h3>Location</h3>
                            <p>Braidwood House Basement Shop Number 7, Nairobi, Kenya</p>
                            
                            <!-- Google Maps Link -->
                            <a href="https://www.google.com/maps/search/?api=1&query=Braidwood+House+Basement+Shop+Number+7+Nairobi+Kenya" 
                               target="_blank" 
                               class="google-maps-link">
                                <i class="fas fa-map-marked-alt"></i> View on Google Maps
                            </a>
                            
                            <!-- Map Preview -->
                            <!-- <div class="position-relative map-preview" onclick="openGoogleMaps()">
                                <img src="https://maps.googleapis.com/maps/api/staticmap?center=Braidwood+House,Nairobi,Kenya&zoom=15&size=600x300&maptype=roadmap&markers=color:red%7CBraidwood+House,Nairobi,Kenya&key=YOUR_API_KEY" 
                                     alt="FilmTech Enterprise Location" 
                                     onerror="this.src='https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&h=300&q=80'">
                                <div class="map-overlay">
                                    <div class="map-overlay-text">Click to view on Google Maps</div>
                                </div>
                            </div> -->
                        </div>
                        <div class="contact-item mb-4">
                            <i class="fas fa-phone fa-2x text-primary mb-2"></i>
                            <h3>Phone</h3>
                            <p><a href="tel:+254745498167" class="text-decoration-none">+254 745 498 167</a></p>
                        </div>
                        <div class="contact-item mb-4">
                            <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                            <h3>Email</h3>
                            <p><a href="mailto:info@filmtech.com" class="text-decoration-none">info@filmtech.com</a></p>
                        </div>
                        <div class="contact-item">
                            <h4>Business Hours:</h4>
                            <p>Mon - Fri: 9:00 AM - 8:00 PM</p>
                            <p>Sat: 9:00 AM - 8:00 PM</p>
                            <p>Sun: Closed</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <form class="contact-form" onsubmit="return submitContactForm(event)">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" placeholder="Your Message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- WhatsApp Button -->
    <div class="whatsapp-float" onclick="openWhatsApp()">
        <i class="fab fa-whatsapp"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Contact form submission
        function submitContactForm(event) {
            event.preventDefault();
            alert('Thank you for your message! We will get back to you soon.');
            event.target.reset();
            return false;
        }
        
        // WhatsApp functionality
        function openWhatsApp() {
            try {
                window.open('https://wa.me/254745498167', '_blank');
            } catch (error) {
                console.error('Error opening WhatsApp:', error);
                alert('Unable to open WhatsApp. Please call us at +254 745 498 167');
            }
        }
        
        // Google Maps functionality
        function openGoogleMaps() {
            try {
                window.open('https://www.google.com/maps/search/?api=1&query=Braidwood+House+Basement+Shop+Number+7+Nairobi+Kenya', '_blank');
            } catch (error) {
                console.error('Error opening Google Maps:', error);
                alert('Unable to open Google Maps. Please search for "Braidwood House Basement Shop Number 7, Nairobi, Kenya"');
            }
        }
        
        // Wait for DOM to be ready
        document.addEventListener('DOMContentLoaded', function() {
            // Add click event to map preview image
            const mapPreview = document.querySelector('.map-preview');
            if (mapPreview) {
                mapPreview.addEventListener('click', openGoogleMaps);
                console.log('Map preview click event added successfully');
            } else {
                console.warn('Map preview element not found');
            }
            
            // Add click event to WhatsApp float button
            const whatsappBtn = document.querySelector('.whatsapp-float');
            if (whatsappBtn) {
                whatsappBtn.addEventListener('click', openWhatsApp);
                console.log('WhatsApp button click event added successfully');
            } else {
                console.warn('WhatsApp button element not found');
            }
            
            // Add click events to Google Maps links
            const googleMapsLinks = document.querySelectorAll('.google-maps-link');
            googleMapsLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    console.log('Google Maps link clicked');
                });
            });
            
            // Add click events to phone and email links
            const phoneLinks = document.querySelectorAll('a[href^="tel:"]');
            const emailLinks = document.querySelectorAll('a[href^="mailto:"]');
            
            phoneLinks.forEach(link => {
                link.addEventListener('click', function() {
                    console.log('Phone link clicked:', this.href);
                });
            });
            
            emailLinks.forEach(link => {
                link.addEventListener('click', function() {
                    console.log('Email link clicked:', this.href);
                });
            });
            
            console.log('All quick links initialized successfully');
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>