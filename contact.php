
<?php
include('include/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
  <link rel="stylesheet" type="text/css" href="css/contact.css">
</head>
<body>
<div class="about-section">
    <h1>Contact Us</h1>
</div>

    <div class="main">
        <div class="contact-container">
            <div class="contact-info">
                <div class="icon">
                    <i>&#x1F4CD;</i>
                    <div>
                        <h4>Location:</h4>
                        <p>Plot 2, Block 128B Remi Olowode way, <br>Lekki Phase 1 (Oceanside)<br> Lagos State</p>
                    </div>
                </div>
                <div class="icon">
                    <i>&#x1F551;</i>
                    <div>
                        <h4>Open Hours:</h4>
                        <p>Monday - Friday: 8:00 AM - 8:00 PM</p>
                    </div>
                </div>
                <div class="icon">
                    <i>&#x2709;</i>
                    <div>
                        <h4>Email:</h4>
                        <p>info@sebibainvestment.com</p>
                    </div>
                </div>
                <div class="icon">
                    <i>&#x1F4DE;</i>
                    <div>
                        <h4>Call:</h4>
                        <p>+234 802 33623 06 <br> +234 704 32810 00 <br> +234 805 98351 83</p>
                    </div>
                </div>
            </div>
           <div class="contact-form">
    <form id="contactForm" action="#" method="post">
        <input type="text" name="name" id="name" placeholder="Your Name" required>
        <input type="email" name="email" id="email" placeholder="Your Email" required>
        <input type="text" name="subject" id="subject" placeholder="Subject" required>
        <textarea name="message" id="message" rows="5" placeholder="Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
    <div id="response"></div> <!-- To display success or error messages -->
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#contactForm').submit(function(e) {
            e.preventDefault(); // Prevent default form submission

            var formData = {
                name: $('#name').val(),
                email: $('#email').val(),
                subject: $('#subject').val(),
                message: $('#message').val()
            };

            $.ajax({
                type: "POST",
                url: "process_contact.php", // PHP file to handle form submission
                data: formData,
                success: function(response) {
                    $('#response').html(response); // Show success message or error
                },
                error: function() {
                    $('#response').html('<p style="color:red;">There was an error. Please try again later.</p>');
                }
            });
        });
    });
</script>

        </div>
    </div>
<div class="faq-container">
    <div class="faq-title">Real Estate & Security FAQ</div>
    
    <!-- FAQ Accordion Items -->
    <div class="accordion-item">
        <div class="accordion-header">1. What is the role of security in real estate?</div>
        <div class="accordion-content">
            <p>Security in real estate involves ensuring that properties are safe from physical threats like theft, vandalism, and unauthorized access. It also includes digital security for smart homes.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">2. What types of security systems are commonly used in real estate?</div>
        <div class="accordion-content">
            <p>Common systems include surveillance cameras, alarm systems, access control systems, smart locks, and security personnel.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">3. How can I secure my home when selling it?</div>
        <div class="accordion-content">
            <p>Limit access to the property, remove personal items, install surveillance cameras, and ensure all doors and windows are locked during showings.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">4. Are smart home devices secure?</div>
        <div class="accordion-content">
            <p>Smart home devices can be secure if properly configured with strong passwords, regular updates, and using reputable brands with good security practices.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">5. How do gated communities enhance security?</div>
        <div class="accordion-content">
            <p>Gated communities provide controlled access points, surveillance systems, and often employ security personnel to monitor activity.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">6. What should I consider when buying a property in terms of security?</div>
        <div class="accordion-content">
            <p>Check the neighborhood crime rate, proximity to police stations, security features in the property, and the presence of neighborhood watch programs.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">7. Can I install my own security system in a rental property?</div>
        <div class="accordion-content">
            <p>Yes, but you should consult with your landlord before installing any permanent systems. Portable and wireless systems are ideal for rental properties.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">8. What is the importance of cybersecurity in real estate transactions?</div>
        <div class="accordion-content">
            <p>Cybersecurity is crucial to protect sensitive data like financial details, legal documents, and personal information from cyber threats during transactions.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">9. What are some tips for securing vacant properties?</div>
        <div class="accordion-content">
            <p>Use timers for lights, install security cameras, lock all doors and windows, and inform neighbors or local authorities about the vacant property.</p>
        </div>
    </div>
    <div class="accordion-item">
        <div class="accordion-header">10. How do security concerns affect property value?</div>
        <div class="accordion-content">
            <p>Properties in safer neighborhoods or with advanced security features tend to have higher market value and attract more buyers.</p>
        </div>
    </div>
</div>

</body>
</html>
<?php
include('include/footer.php');
?>