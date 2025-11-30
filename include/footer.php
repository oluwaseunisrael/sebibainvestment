

    <footer>
        <div class="footer-container">
            <!-- Contact Us Section -->
            <div class="footer-section contact-us">
                <h3>Contact Us</h3>
                <p><strong>Address:<br></strong>Plot 2, Block 128B Remi Olowode way,
Lekki Phase 1 (Oceanside)
Lagos State</p>
                <p><strong>Email:<br></strong>info@sebibainvestment.com</p>
                <p><strong>Phone:<br></strong>+234 802 33623 06<br>
+234 704 32810 00<br>
+234 805 98351 83</p>
              

                <!-- Social Media Icons -->
                <div class="social-media-icons">
                    <a href="#" target="_blank" title="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/sebibaproperties?utm_source=qr&igsh=OHI3aG5wYXpteGJw " target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>

            <!-- Useful Links Section -->
           <div class="footer-section useful-links">
    <h3>Useful Links</h3>
    <ul>
        <li><i class="fas fa-home"></i> <a href="index">Home</a></li>
        <li><i class="fas fa-info-circle"></i> <a href="about">About Us</a></li>
        <li><i class="fas fa-tools"></i> <a href="service">Services</a></li>
        <li><i class="fas fa-building"></i> <a href="properties">Property</a></li>

    </ul>
</div>

            <!-- Popular Posts Section -->
           <div class="footer-section popular-posts">
    <h3>Popular Posts</h3>
    <ul>
        <?php
        include "config/conn.php"; // Database connection

        // Fetch the three most recent blog posts
        $query = "SELECT title, image, created_at, description FROM blog_posts ORDER BY id DESC LIMIT 3";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<li>
                        <img src="uploads/' . $row['image'] . '" alt="' . htmlspecialchars($row['title']) . '">
                        <span>' . htmlspecialchars($row['title']) . ' - ' . date("M d, Y", strtotime($row['created_at'])) . ' | $' . number_format(rand(50000, 2000000), 0, '.', ',') . '</span>
                      </li>';
            }
        } else {
            echo '<li>No posts available.</li>';
        }

        mysqli_close($conn);
        ?>
    </ul>
</div>


            <!-- Subscribe Section -->
            <div class="footer-section ">
 <h3>Stay Updated!</h3>
    <p>Subscribe to our newsletter and never miss the latest updates.</p>   
     <form id="subscribeForm" class="form">
        <input type="email" id="email" name="email" placeholder="Enter Address" required style=" padding: 10px!important;
            width: 80%!important;
            border: 1px solid #ccc;
            margin-right: 10px;">
        <button type="submit">Subscribe</button>
    </form>
    <div id="subscribeResponse"></div>
</div>

        </div>
        


        <div class="footer-bottom">
            <p>&copy; 2025 Design By CodeLines Technology Solutions. All Rights Reserved.</p>
        </div>
    </footer>




<a href="#" class="go-to-top" id="goToTop">
    <i class="fas fa-arrow-up"></i>
</a>


 <script>
        function toggleMenu() {
    var menu = document.getElementById("menu-list");
    var cancelIcon = document.querySelector(".cancel-icon");
    var hamburgerIcon = document.querySelector(".hamburger-icon");

    menu.classList.toggle("active");

    // Toggle visibility of the hamburger and cancel icons based on menu state
    if (menu.classList.contains("active")) {
        cancelIcon.style.display = "block";
        hamburgerIcon.style.display = "none";
    } else {
        cancelIcon.style.display = "none";
        hamburgerIcon.style.display = "block";
    }
}


  // Add an event listener to show the button after scrolling down a bit
        window.addEventListener("scroll", function() {
            const whatsappBtn = document.getElementById("whatsapp-btn");
            if (window.scrollY > 100) {  // Adjust the 100px to how much scroll you want
                whatsappBtn.classList.remove("hide");
                whatsappBtn.classList.add("show");
            } else {
                whatsappBtn.classList.add("hide");
            }
        });

        // Also, show the button as soon as the page loads
        window.addEventListener("load", function() {
            const whatsappBtn = document.getElementById("whatsapp-btn");
            whatsappBtn.classList.remove("hide");
        }); 

    </script>

     
  
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/index.js"></script>
<script src="js/script.js"></script>
<script src="js/all.js"></script>
<script src="js/testimonial.js"></script>
<script src="js/ajax.js"></script>
<script src="js/ajaxs.js"></script>
<script src="js/top.js"></script>
