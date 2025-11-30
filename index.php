<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/mainss.css">
<link rel="stylesheet" type="text/css" href="css/headerss.css">
    <link rel="stylesheet" type="text/css" href="css/footer.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<link rel="icon"  href="img/logo.png">
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"> <!-- Font Awesome Link -->

<style>
    #assured{
        color:red;
        font-size:45px;
    }
    #sec{
        color:#ffffff;
        font-size:40px;
    }
    
    @media(max-width:768px){
         #assured{
        color:red;
        font-size:35px;
    }
    #sec{
        color:#ffffff;
        font-size:25px;
    }
    }
</style>
</head>
<body >
  <!-- WhatsApp Chat Button -->
    <a href="https://wa.me/2348023362306" class="whatsapp-chat-btn hide" id="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

 
   

<div class="header-slider">
    <div class="logo-header">
        <div class="logo-header-img">
            <img src="img/logo.png" alt="Logo">
            
            <h1>SEBIBA INVESTMENT</h1>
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


    <div class="slider-container">
        <!-- Slide 1 -->
        <div class="img-slider active" style="background: url('img/img_2.jpg') no-repeat center top/cover;">
           
            <div class="major" style="display: flex; justify-content: center; flex-direction: column; align-items: center; margin-top: -8rem;">
                <h1>Sebiba Properties</h1>
                <p>* Property Management <br> * Real Estate Consultancy <br> * Property Investment Marketing.</p>
                <div class="button">
                    <button><a href="properties.php">Explore Property</a></button>
                    <button><a href="about.php">Learn More</a></button>
                </div>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="img-slider" style="background: url('img/bouncer.jpg') no-repeat center top/cover;">
    <div class="major" style="display: flex; justify-content: center; flex-direction: column; align-items: center; margin-top: -8rem;">
        <h1 id="assured">ASSURED </h1>
        <h1 id="sec">Security &amp Protection Services LTD</h1>
        <p>Protect your assets with state-of-the-art security systems and services designed to provide unmatched peace of mind.</p>
        <div class="button">
           <button> <a href="security.php" class="">Discover Security Features</a></button> 

            <button><a href="about.php" class="button">Learn More</a></button>
        </div>
    </div>
</div>

        <!-- Slide 3 -->
        <div class="img-slider" style="background: url('img/jobs.jpg') no-repeat center top/cover;">
    <div class="major" style="display: flex; justify-content: center; flex-direction: column; align-items: center; margin-top: -8rem;">
        <h1>Empowering Careers, One Job at a Time</h1>
        <p>Connect with top companies and discover opportunities that match your skills and ambitions. Your next career move starts here.</p>
        <div class="button">
            <button><a href="jobs.php">Explore Jobs</a></button>
            <button><a href="about.php">Learn More</a></button>
        </div>
    </div>
</div>

    </div>
    <!-- Navigation Arrows -->
    <button class="prev">&#8249;</button>
    <button class="next">&#8250;</button>
</div>
<!--about-->
<div class="about-us">
        <!-- Left Image Section -->
        <div class="about-one">
            <!-- <h2>About Sebiba Investment</h2> -->
            <p>We Build Dreams<br>and Secure Your Future</p>
        </div>
        <!-- Right Content Section -->
        <div class="about-two">
            <div class="mission">
                <p>
                    <strong>Sebiba Investement</strong> is a renowned firm of estate surveyors and valuers who gives great returns on your investment. 
                    At Sebiba Investment, we combine innovative designs with cutting-edge security solutions to create homes that inspire and workplaces that thrive.
                    <br><br>
                    Our dedicated team works hand-in-hand with clients, delivering tailored solutions for every project. By blending client aspirations, technical expertise, and environmental considerations, we bring exceptional ideas to life.
                    <br><br>
                    Your safety and satisfaction are at the heart of what we do.
                </p>
                <a href="about.php" style="color:#3b82f6">Read more</a>
            </div>
        </div>
    </div>
<?php
include "config/conn.php";

// Construct base query without search filters
$filterQuery = "SELECT * FROM properties ORDER BY id DESC LIMIT 3"; // Sort by most recent

// Execute the query
$result = mysqli_query($conn, $filterQuery);
?>

<!-- HTML Search Form -->
<div class="featured-property">
    <div class="featured-property-words">
        <h2>POPULAR PROPERTY</h2>
        <ul>
            <li style="color: #3b82f6!important;"><a href="#">View all property</a></li>
        </ul>
    </div>
</div>

<!-- Display Search Results -->
<?php
if (mysqli_num_rows($result) > 0) {
    echo '<div class="property-list-divider">';
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="property-list-box">
            <div class="img">
             <a href="single-property.php?id=<?php echo $row['id']; ?>" style="color: black; text-decoration: none;">   <img src="uploads/<?php echo $row['image1']; ?>" alt="Property Image">
                </a>
            </div>
            <div class="box-1">
                <span><a href="single-property.php?id=<?php echo $row['id']; ?>" style="color: black; text-decoration: none;">
                    <?php echo $row['title']; ?></a></span>
                <span><?php echo $row['price']; ?></span>
            </div>
            <h4><?php echo $row['property_type']; ?></h4>
            <p><?php echo $row['sub_description']; ?></p>
            <div class="arae">
                <span><i class="fa fa-arrows-alt"></i> <?php echo $row['lot_size']; ?> sqft</span>
                <div class="bed">
                    <span><i class="fa fa-bed"></i> <?php echo $row['bedrooms']; ?> Beds</span>
                    <span><i class="fa fa-car"></i> <?php echo $row['garages']; ?> Car</span>
                </div>
            </div>
        </div>
        <?php
    }
   // Close property list divider
} else {
    echo '<p>No properties found .</p>';
}
 echo '</div>'; 
mysqli_close($conn);
?>

</div>
<div class="what-look-for">
    <h2>Security Services</h2>
   <?php
   include "config/conn.php";

   // Fetch services in descending order of ID
   $sql = "SELECT * FROM services ORDER BY id DESC LIMIT 4";
   $result = mysqli_query($conn, $sql);

   // Check if services exist
   if (mysqli_num_rows($result) > 0) {
       echo '<div class="service-head">';
       while ($row = mysqli_fetch_assoc($result)) {
           echo '<div class="service-head-box">';
           echo '    <div class="service-head-box-img">';
           echo '        <img src="uploads/' . htmlspecialchars($row['image']) . '" alt="Service Image">';
           echo '        <div class="service-title-overlay">';
           echo '            <h1>' . htmlspecialchars($row['title']) . '</h1>';
           
           echo '        </div>';
           echo '    </div>';
           echo '    <a href="single-service.php?id=' . $row['id'] . '">Read More</a>';
           echo '</div>';
       }
       echo '</div>';
   } else {
       echo '<p>No services found.</p>';
   }

   // Close the connection
   mysqli_close($conn);
   ?>
   <span class="button"><a href= "security.php" style ="color:#3b82f6; margin-top:20px; font-size:20px;">View all</a></span>
</div>


</div>

<style>

</style>


 <div class="why-choose-us">
        <h2>Why Choose Us</h2>
        <div class="features">
            <!-- Secure Properties Feature -->
            <div class="feature-box">
                <i class="fas fa-shield-alt"></i>
                <h3>Secure Properties</h3>
                <p>We ensure peace of mind with state-of-the-art security measures for every property.</p>
            </div>
            
            <!-- Expert Team Feature -->
            <div class="feature-box">
                <i class="fas fa-users"></i>
                <h3>Expert Team</h3>
                <p>Our team combines extensive experience in both real estate and security to serve you best.</p>
            </div>
            
            <!-- Tailored Solutions Feature -->
            <div class="feature-box">
                <i class="fas fa-cogs"></i>
                <h3>Tailored Solutions</h3>
                <p>We provide customized solutions to meet your specific real estate and security needs.</p>
            </div>
        </div>
    </div>
<!-- recent property-->

  <div class="testimonial-container">
    <div class="new-testimonial-slider">
         <div class="testimonial-title">Our Testimonial</div>
      <div class="new-slide active">
        <p>"This is the best service I have ever used! Highly recommended!"</p>
        <h4>- Aderonke Folayan</h4>
      </div>
      <div class="new-slide">
        <p>"Amazing experience! The team is very professional and helpful."</p>
        <h4>- Ogunjobi Taiwo</h4>
      </div>
      <div class="new-slide">
        <p>"Fantastic results! I'll definitely come back for more."</p>
        <h4>- Oluwanishola Martins</h4>
      </div>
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
<?php
include "config/conn.php";
// Fetch blogs from the database
$sql = "SELECT id, title, description, image, created_at FROM blog_posts ORDER BY created_at DESC LIMIT 3"; // Fetch recent 3 blogs
$result = $conn->query($sql);
?>

   <div class="recent-blog">
    <h2>Recent Blogs</h2>
    <div class="recent-blog-divider">
        <?php
        $query = "SELECT b.id, b.title, b.description, b.image, b.created_at, 
                         COUNT(c.id) AS comment_count 
                  FROM blog_posts b
                  LEFT JOIN commentss c ON b.id = c.blog_id
                  GROUP BY b.id
                  ORDER BY b.created_at DESC";

        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            // Loop through the results and display each blog
            while ($row = $result->fetch_assoc()) {
                $id = $row['id'];
                $title = $row['title'];
                $description = $row['description'];
                $image = $row['image'];
                $created_at = date('d F', strtotime($row['created_at'])); // Format the date
                $excerpt = substr($description, 0, 100) . '...'; // Shorten the description
                $comment_count = $row['comment_count']; // Fetch comment count
        ?>
        <!-- Dynamic Blog Box -->
        <div class="recent-blog-box">
            <div class="img">
                <img src="uploads/<?php echo $image; ?>" alt="Blog Image">
                <span><?php echo $created_at; ?></span>
            </div>
            <div class="admin">
                <span>Admin</span>
                <span><?php echo $comment_count; ?> <i class="fa fa-comments"></i></span> <!-- Display comment count -->
            </div>
            <div class="content">
                <h1><?php echo htmlspecialchars($title); ?></h1>
                <p><?php echo htmlspecialchars($excerpt); ?></p>
                <a href="blog_detail.php?id=<?php echo $id; ?>">Read More</a>
            </div>
        </div>
        <?php
            }
        } else {
            echo '<p>No blogs available at the moment.</p>';
        }
        ?>
    </div>
</div>
  <div class="cta-banner">
        <div class="cta-text">
            <h2>Find Your Dream Home or Secure Your Space Today!</h2>
            <p>Take the first step toward a safe and inspiring lifestyle with Sebibainvestment. Schedule a visit to explore our properties or learn about our security solutions.</p>
        </div>
        <div class="cta-form">
    <h3>Book a Visit</h3>
    <form id="bookingForm">
        <label for="name">Your Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>
        
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
        
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
        
        <label for="visit-type">Select Visit Type</label>
        <select id="visit-type" name="visit-type" required>
            <option value="find-home">Find a Dream Home</option>
            <option value="security-assessment">Schedule a Security Assessment</option>
        </select>
        
        <label for="message">Message (Optional)</label>
        <textarea id="message" name="message" rows="3" placeholder="Add additional details"></textarea>
        
        <button type="submit">Book Now</button>
    </form>
    <div id="response"></div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/chat.js">
    
</script>
<script src="js/togglesub.js"></script>
    </div>
<?php
include('include/footer.php');
?>
</body>
</html>