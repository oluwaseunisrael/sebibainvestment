

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services</title>
   <link rel="stylesheet" type="text/css" href="css/service.css">
      <link rel="stylesheet" type="text/css" href="css/security.css">
            <link rel="stylesheet" type="text/css" href="css/headerss.css">
            <link rel="icon"  href="img/logos.png">
            <link rel="stylesheet" type="text/css" href="css/footer.css">
             <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
   <style>
.header-job {
    background: url('../img/ons.jpg') no-repeat center top; /* Sets the image, centers it */
    background-size: cover; /* Ensures the image covers the entire area */
    height: 200px; /* Adjust the height as needed */
    display: flex; /* Use Flexbox for centering content */
    align-items: center; /* Centers items vertically */
    justify-content: center; /* Centers items horizontally */
    text-align: center; /* Centers the text */
    color: white; /* Text color for contrast */
    font-size:30px;/* Adjust font size */
    font-weight: bold; /* Make the text bold */
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); /* Adds a subtle shadow for readability */
}
 .whatsapp-chat-btn i {
            font-size: 35px!important;
            color: white!important;
            text-decoration:none!important;
        }

a {
    text-decoration: none!important;
}
.span{
    font-size:14px;
    font-weight:400px;
    color:  #3b82f6;
}
          /* Container */
        .container {
           margin: 60px 6%;
           margin-top:0;
            background: #000;
            padding: 30px;
           
            
            text-align: center;
        }

        /* Trusted Section */
        .trusted {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .trusted span {
            display: inline-block;
            margin: 5px;
            color: #fff;
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        /* Services Section */
        .services h2 {
            font-size: 26px;
            color: #fff;
            margin-bottom: 15px;
            text-transform: uppercase;
            border-bottom: 2px solid #3b82f6;
            display: inline-block;
            padding-bottom: 5px;
        }

        .services ul {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .services li {
            background: #292929;
            color: #ffffff;
            padding: 12px;
            margin: 8px 0;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid #3b82f6;;
            transition: 0.3s ease-in-out;
        }

        .services li:hover {
            background: #333;
            transform: translateX(5px);
        }

        /* Icon (Using Unicode Bullet) */
        .services li::before {
            content: "🔒";
            font-size: 18px;
            color: #3b82f6;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .container {
               
                padding: 20px;
            }

            .trusted span {
                font-size: 24px;
            }

            .services h2 {
                font-size: 22px;
            }

            .services li {
                font-size: 14px;
            }
        }

      #second{
          color:#ff0000!important;
      }
   </style>
</head>

<body>
    
<!-- WhatsApp Chat Button -->
    <a href="https://wa.me/234 802 33623 06" class="whatsapp-chat-btn hide" id="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>


	 <div class="logo-header">
        <div class="logo-header-img">
            <img src="img/logos.png" alt="Logo">
            <div class="name">
            <h1>ASSURED SECURITY</h1>
            <span class="span"> &amp; PROTECTION SERVICES LTD</span>
            </div>
        </div>
        <div class="logo-header-menu">
            <!-- Hamburger Icon -->
            <div class="hamburger-icon" onclick="toggleMenu()">
                &#9776;
            </div>
             <ul id="menu-list">
                <li><a href="index">Home</a></li>
               <li>
    <a href="#" onclick="toggleSubmenu(event)">Services</a>
    <ul class="sublist">
        <li><a href="properties">Properties</a></li>
        <li><a href="security">Security</a></li>
        <li><a href="jobs">Job Vacancy</a></li>
       
    </ul>
</li>

                 <li><a href="shop">Shop</a></li>
                <li><a href="about">About us</a></li>
                
                <li><a href="contact">Contact</a></li>
            </ul>
            <!-- Cancel Icon (hidden by default) -->
            <div class="cancel-icon" onclick="toggleMenu()">
                &times;
            </div>
        </div>
    </div>

<script src="js/togglesub.js"></script>

   

    <div class="header-job">
    <h1>Security Services</h1>
</div>
 <div class="service-head-one" style="background:#000; margin-bottom:0; color:#fff!important">
        <div class="one-head">
            <div class="prot">
                <h2 id="first" style="color:white;">CUSTOMIZED SECURITY<br> TO MEET YOUR NEEDS<br> @<br></h2>
                <h1 id="second">ASSURED</h1>
                <p style="margin-top:-15px;color:white;">Security &amp; Protection Services LTD</p>
            </div>
        </div>
        <div class="img" style="">
            <img src="img/on.png" alt="Security Services">
        </div>
    </div>
   <div class="container">
    <div class="trusted">
        <span>Trusted</span>
        <span>Security</span>
        <span>Experts</span>
    </div>
    <div class="services">
        <h2>Our Services</h2>
        <ul>
            <li>Safety of Residential Communities/ Estates</li>
            <li>Safety of Event Space/ Bodyguards</li>
            <li>Safety of Commercial Facilities <br>(i.e Maritime, Hospitals, Hotels, Construction sites)</li>
            <li>Security Consulting/ Risk or Threat Assessment</li>
            <li>Private Investigation Services</li>
            <li>Background Checks</li>
            <li>Mobile and Escort Security</li>
            <li>Rapid Response Disaster Support</li>
            <li>High Grade Gadgets/ Security Devices</li>
            <li>Phone Tracking/ Surveillance</li>
            <li>VIP Executive Security</li>
        </ul>
    </div>
</div>
  <h4 class="h4-list">List of  Security Services</h4>
<div class="service-head">
<?php
include('config/conn.php');

$query = "SELECT * FROM services ORDER BY id DESC LIMIT 4";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="service-head-box">
            <div class="service-head-box-img">
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Service Image">
            </div>
            <div class="service-info">
                <h1 class="service-title"><?php echo htmlspecialchars($row['title']); ?></h1>
                <p class="service-subdescription"><?php echo htmlspecialchars($row['subdescription']); ?></p>
            </div>
            <div class="content-head">
                <a href="single-service.php?id=<?php echo $row['id']; ?>">Read More</a>
            </div>
        </div>
        <?php
    }
} else {
    echo "No services available at the moment.";
}
?>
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
include('include/footer.php');
?>