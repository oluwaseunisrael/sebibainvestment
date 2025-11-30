<?php
include('include/header.php');
?>
<?php
// Include your database connection file
include('config/conn.php');

// Get the service ID from the URL parameter
$service_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Query the database for the service details
$query = "SELECT * FROM services WHERE id = $service_id";
$result = mysqli_query($conn, $query);

// Check if the service is found
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Service Details</title>
        <link rel="stylesheet" type="text/css" href="css/services-single.css">
    </head>
    <body>
    <div class="service-detail">
        <div class="service-detail-box">
            <div class="img-service">
                <!-- Dynamically display the service image -->
                <img src="uploads/<?php echo $row['image']; ?>" alt="Service Image">
            </div>
            <div class="content-service-detail">
                <h1><?php echo htmlspecialchars($row['title']); ?></h1>
                <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
            </div>
        </div>
        <div class="benefit">
            <h2>Benefit Of The Service</h2>
            <p><?php echo nl2br(htmlspecialchars($row['benefit'])); ?></p>
        </div>

        <!-- Apply Now Button -->
        <a href="apply?service_id=<?php echo $service_id; ?>" class="apply-now-btn" style="display:flex; justify-content:center; align-items:center; width:200px;">Apply Now</a>
    </div>

    <!-- FAQ Section -->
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


    <script>
        // Accordion Functionality
        const headers = document.querySelectorAll('.accordion-header');
        headers.forEach(header => {
            header.addEventListener('click', () => {
                header.classList.toggle('active');
                const content = header.nextElementSibling;
                if (header.classList.contains('active')) {
                    content.style.maxHeight = content.scrollHeight + "px";
                } else {
                    content.style.maxHeight = null;
                }
            });
        });
    </script>
    </body>
    </html>
    <?php
} else {
    echo "Service not found.";
}
?>
<?php
include('include/footer.php');
?>