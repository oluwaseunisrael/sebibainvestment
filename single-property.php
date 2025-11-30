
<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('include/header.php');
include("config/conn.php");

// Get the property ID from the URL (e.g., single-property.php?id=1)
if (isset($_GET['id'])) {
    $property_id = $_GET['id'];

    // Fetch property details based on the ID
    $sql = "SELECT * FROM properties WHERE id = '$property_id'";
    $result = mysqli_query($conn, $sql);
    $property = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Single Property</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   <link rel="stylesheet" type="text/css" href="css/single-propertys.css">
   <style >
       
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    padding-top: 10%;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    text-align: center;
}

.modal-content {
    max-width: 90%;
    max-height: 90%;
}

.close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

   </style>
</head>
<body>
	<div class="header-service-each" style="background:url('uploads/<?php echo $property['image1']; ?>'); height:10vh!important; background-repeat:no-repeat; background-size:cover;">
	
	</div>
    <div class="single-property">
        <?php if ($property): ?>
            <div class="single-property-one">
                <div class="single-property-one-content">
                    <div class="single-property-one-content-one">
                        <h1><?php echo $property['title']; ?></h1>
                        <span><i class="fa fa-location"></i> <?php echo $property['address']; ?></span>
                    </div>
                    <span><?php echo $property['price']; ?></span>
                </div>
                
                <!-- Main Image -->
<img id="mainImage" src="uploads/<?php echo $property['image1']; ?>" 
     alt="Property" class="imageclass" style="min-height:100%!important; cursor:pointer;" 
     onclick="openModal();">

<!-- Modal -->
<div id="imageModal" class="modal">
    <span class="close" onclick="closeModal()">&times;</span>
    <img class="modal-content" id="zoomedImage">
</div>

             <script>
                 function openModal() {
    var modal = document.getElementById("imageModal");
    var img = document.getElementById("mainImage");
    var modalImg = document.getElementById("zoomedImage");
    modal.style.display = "block";
    modalImg.src = img.src;
}

function closeModal() {
    document.getElementById("imageModal").style.display = "none";
}

             </script>   
                <!-- Thumbnail Images -->
               <div class="image-divider">
    <?php 
    for ($i = 1; $i <= 5; $i++) {
        $imagePath = "uploads/" . $property["image$i"];
        if (!empty($property["image$i"]) && file_exists($imagePath)) {
            echo '<img src="'.$imagePath.'" alt="img'.$i.'" onclick="changeImage(this)">';
        }
    }
    ?>
</div>

        <?php else: ?>
            <p>Property not found!</p>
        <?php endif; ?>
    
            
            <!-- Tab Navigation -->
            <div class="clasic">
                <ul>
                    <li class="tab active" data-target="Description">DESCRIPTION</li>
                    <li class="tab" data-target="detail">DETAILS</li>
                    <li class="tab" data-target="floor">FLOOR PLAN</li>
                    <li class="tab" data-target="video">VIDEO</li>
                    
                    <li class="tab" data-target="similar-property">SIMILAR PROPERTIES</li>
                </ul>
            </div>
            
            <!-- Content Sections -->
            <div class="property-content">
                <div id="Description" class="active">
                    <h2>Description</h2>
  <?php echo $property['description']; ?>
                </div>
                
                       <div id="detail">
                    <h2>Property Details</h2>
                    <ul>
                        <li><span>Property Id</span>: <?php echo $property['id']; ?></li>
                        <li><span>Price</span>: <?php echo $property['price']; ?> </li>
                        <li><span>Property Lot Size</span>: <?php echo $property['lot_size']; ?> ft²</li>
                        <li><span>Sold</span>: <?php echo $property['sold'] == 1 ? 'Yes' : 'No'; ?></li>
                        <li><span>Land Area</span>: <?php echo $property['land_area']; ?> ft²</li>
                        <li><span>Property Type</span>: <?php echo $property['property_type']; ?></li>
                        <li><span>Bathrooms</span>: <?php echo $property['bathrooms']; ?></li>
                        <li><span>Bedrooms</span>: <?php echo $property['bedrooms']; ?></li>
                        <li><span>Year Built</span>: <?php echo $property['year_built']; ?></li>
                        <li><span>Available From</span>: <?php echo $property['available_from']; ?></li>
                        <li><span>Garages</span>: <?php echo $property['garages']; ?></li>
                        <li><span>City</span>: <?php echo $property['city']; ?></li>
                        <li><span>Parking</span>: <?php echo $property['parking'] == 'Yes' ? 'Yes' : 'No'; ?></li>

                        <li><span>Property Owner</span>: <?php echo $property['owner']; ?></li>
                        <li><span>Zip Code</span>: <?php echo $property['zip_code']; ?></li>
                    </ul>
                </div>
            
                <div id="floor">
    <h2>Floor Plan</h2>
    <table>
        <thead>
            <tr>
                <th>Size (sqft)</th>
                <th>Rooms</th>
                <th>Bathrooms</th>
                <th>Garage</th>
            </tr>
        </thead>
        <tbody>
            <!-- Example dynamic rows, adjust according to actual data structure -->
            <tr>
                <td><?php echo $property['land_area']; ?></td>
                <td><?php echo $property['bedrooms']; ?></td>
                <td><?php echo $property['bathrooms']; ?></td>
                <td><?php echo $property['garages']; ?></td>
            </tr>
            <!-- If more floor plan details are provided, you can add additional rows like above -->
        </tbody>
    </table>

    <div class="image-container">
        <!-- Displaying floor plan image dynamically -->
        <img src="<?php echo $property['floor_plan_image']; ?>" alt="Floor Plan Image">
    </div>
</div>
              <div id="video">
    <h2>Video Tour</h2>
    <video width="100%" controls>
        <source src="uploads/<?php echo $property['video']; ?>" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</div>

               
                <div id="similar-property">
                    <h2>Similar Properties</h2>
                 
    <?php
    // Ensure the property_id is set from the URL
    if (isset($_GET['id'])) {
        $property_id = $_GET['id'];

        // Fetch property details based on the ID
        $sql = "SELECT * FROM properties WHERE id = '$property_id'";
        $result = mysqli_query($conn, $sql);
        $property = mysqli_fetch_assoc($result);

        // Get the category_id of the selected property
        $category_id = $property['category_id'];
    }

    // Fetch other properties in the same category (limit to 3)
    $category_query = "SELECT * FROM properties WHERE category_id = '$category_id' AND id != '$property_id' LIMIT 4";
    $category_result = mysqli_query($conn, $category_query);

    // Check if there are any properties in the same category
    if (mysqli_num_rows($category_result) > 0) {
        echo '<div class="property-list-divider">';
        while ($row = mysqli_fetch_assoc($category_result)) {
            ?>
            <div class="property-list-box">
                <div class="img">
                    <img src="uploads/<?php echo $row['image1']; ?>" alt="Property Image">
                    <span><?php echo $row['status']; ?></span>
                </div>
                <div class="box-1">
                    <span>
                        <a href="single-property?id=<?php echo $row['id']; ?>" style="color: black; text-decoration: none;">
                            <?php echo $row['title']; ?>
                        </a>
                    </span>
                    <span>$<?php echo $row['price']; ?></span>
                </div>
                <h4><?php echo $row['property_type']; ?></h4>
                <p><?php echo $row['sub_description']; ?></p>
                <div class="areas" style="display:flex;padding: 15px 25px 25px!important;
            display: flex!important;
            justify-content: space-between!important;
            align-items: center!important;
            border-top: 1px solid #eee!important;
            font-size: 16px!important;
            color: #555!important;">
                    <span><i class="fa fa-arrows-alt"></i> <?php echo $row['lot_size']; ?> sqft</span>
                    <div class="bed">
                        <span><i class="fa fa-bed"></i> <?php echo $row['bedrooms']; ?> Beds</span>
                        <span><i class="fa fa-car"></i> <?php echo $row['garages']; ?> Car</span>
                    </div>
                </div>
            </div>
            <?php
        }
        echo '</div>'; // Close property list divider
    } else {
        // If no similar properties are found
        echo '<p>No similar properties found.</p>';
    }
    ?>
</div>

             </div>
            
           <div class="containerss">
    <h1>Features</h1>
    <div class="containers">
        <?php
        // Assuming $property['features'] contains a comma-separated string of features
        $features = explode(',', $property['features']);

        // Define a mapping of features to icons
        $feature_icons = [
            "Air Conditioning" => "fa-snowflake-o",
            "Balcony" => "fa-building",
            "Pool" => "fa-tint",
            "Room Service" => "fa-concierge-bell",
            "Gym" => "fa-dumbbell",
            "Wifi" => "fa-wifi",
            "Parking" => "fa-car",
            "Double Bed" => "fa-bed",
            "Home Theater" => "fa-tv",
            "Electric" => "fa-bolt",
            "Telephone" => "fa-phone",
            "Jacuzzi" => "fa-hot-tub",
            "Alarm" => "fa-bell",
            "Garage" => "fa-warehouse",
            "Security" => "fa-shield-alt"
        ];

        // Loop through each feature and display it if it's in the features string
        foreach ($features as $feature) {
            $feature = trim($feature); // Remove any extra spaces
            if (array_key_exists($feature, $feature_icons)) {
                echo '
                <div class="feature-box">
                    <i class="fa ' . $feature_icons[$feature] . '"></i>
                    <span>' . htmlspecialchars($feature) . '</span>
                </div>';
            }
        }
        ?>
    </div>
</div>

	<div class="container">
    <!-- Comments Section -->
    <h2>Comments</h2>

    <?php
    $property_id = $_GET['id']; // Get property_id from URL

    // Fetch comments related to the property
    $comments_query = "SELECT * FROM comments WHERE property_id = '$property_id' AND parent_comment_id IS NULL ORDER BY comment_time DESC";
    $result = mysqli_query($conn, $comments_query);

    if(mysqli_num_rows($result) > 0) {
        while($comment = mysqli_fetch_assoc($result)) {
            echo '
            <div class="comment" id="comment-' . $comment['id'] . '">
                <div class="comment-user">' . htmlspecialchars($comment['user_name']) . '</div>
                <div class="comment-time">' . date('h:i A m/d/Y', strtotime($comment['comment_time'])) . '</div>
                <p class="comment-text">' . nl2br(htmlspecialchars($comment['comment_text'])) . '</p>
                <a class="reply-link" href="javascript:void(0);" onclick="showReplyForm(' . $comment['id'] . ')">Reply</a>
            </div>';

            // Fetch and display replies
            $replies_query = "SELECT * FROM comments WHERE parent_comment_id = '{$comment['id']}' ORDER BY comment_time DESC";
            $replies_result = mysqli_query($conn, $replies_query);

            if(mysqli_num_rows($replies_result) > 0) {
                while($reply = mysqli_fetch_assoc($replies_result)) {
                    echo '
                    <div class="comment reply" id="reply-' . $reply['id'] . '">
                        <div class="comment-user">' . htmlspecialchars($reply['user_name']) . '</div>
                        <div class="comment-time">' . date('h:i A m/d/Y', strtotime($reply['comment_time'])) . '</div>
                        <p class="comment-text">' . nl2br(htmlspecialchars($reply['comment_text'])) . '</p>
                    </div>';
                }
            }

            // Reply Form (hidden by default)
            echo '
            <div class="comment-form" id="reply-form-' . $comment['id'] . '" style="display:none;">
                <h3>Leave a Reply</h3>
                <form action="submit_reply.php" method="post">
                    <input type="hidden" name="property_id" value="' . $property_id . '">
                    <input type="hidden" name="parent_comment_id" value="' . $comment['id'] . '">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name" required>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    <label for="comment">Your Reply</label>
                    <textarea id="comment" name="comment" placeholder="Write your reply here..." required></textarea>
                    <button type="submit">Submit Reply</button>
                </form>
            </div>';
        }
    } else {
        echo '<p>No comments yet. Be the first to comment!</p>';
    }
    ?>

    <?php ob_flush(); ?>

    <!-- Main Comment Form (hidden when replying) -->
    <div class="comment-form" id="main-comment-form">
        <h2>Leave a Comment</h2>
        <form action="submit_comment.php" method="post">
            <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">

            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="comment">Your Comment</label>
            <textarea id="comment" name="comment" placeholder="Write your comment here..." required></textarea>

            <button type="submit">Submit Comment</button>
        </form>
    </div>
</div>

<script>
// JavaScript function to toggle the visibility of the reply form
function showReplyForm(commentId) {
    var replyForm = document.getElementById('reply-form-' + commentId);
    var mainForm = document.getElementById('main-comment-form');
    
    // Hide the main comment form and show the reply form
    mainForm.style.display = "none";  // Hide the main comment form
    replyForm.style.display = (replyForm.style.display === "none" || replyForm.style.display === "") ? "block" : "none";  // Toggle the reply form
}
</script>

        </div>
        <div class="single-property-two">
        	<div class="containeers">
		<h2>Category</h2>
		<ul class="category-list">
        <?php
        // Include the database connection
        include "config/conn.php";

        // Query to fetch categories and their counts
        $category_query = "SELECT c.id, c.name, COUNT(p.id) AS property_count
                           FROM categories c
                           LEFT JOIN properties p ON p.category_id = c.id
                           GROUP BY c.id";

        // Execute the query
        $result = mysqli_query($conn, $category_query);

        // Check if there are categories
        if (mysqli_num_rows($result) > 0) {
            // Loop through the categories and display them
            while ($category = mysqli_fetch_assoc($result)) {
                echo '
                <li class="category-item">
                    <a href="categorypage?category_id=' . $category['id'] . '">
                        <span>' . htmlspecialchars($category['name']) . '</span>
                        <span>(' . $category['property_count'] . ')</span>
                    </a>
                </li>';
            }
        } else {
            echo '<li>No categories found.</li>';
        }
        ?>
    </ul>
	</div>
 <?php
// Assuming you have fetched the property details from the database
$property_id = $_GET['id']; // Get property ID from URL

// Query to fetch property details (name, URL, etc.)
$query = "SELECT * FROM properties WHERE id = '$property_id'";
$result = mysqli_query($conn, $query);
$property = mysqli_fetch_assoc($result);

// Get the property name
$property_name = htmlspecialchars($property['title']);
$property_url = "https://sebibainvestment.com/?id=" . $property_id; // Replace with the actual URL structure
?>

<div class="container" style="margin-top:30px">
    <!-- Social Media Section -->
    <div class="section">
        <h2>Share this Property</h2>
        <div class="social-media">
            <!-- Facebook Share -->
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($property_url); ?>" class="facebook" target="_blank">
                <i class="fab fa-facebook-f"></i> 
            </a>

            <!-- Twitter Share -->
            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($property_url); ?>&text=Check%20out%20this%20property: <?php echo urlencode($property_name); ?>" class="twitter" target="_blank">
                <i class="fab fa-twitter"></i>
            </a>

            <!-- Instagram Share -->
            <a href="https://www.instagram.com/" class="instagram" target="_blank">
                <i class="fab fa-instagram"></i>
            </a>

            <!-- LinkedIn Share -->
            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($property_url); ?>&title=<?php echo urlencode($property_name); ?>&summary=Check%20out%20this%20great%20property" class="linkedin" target="_blank">
                <i class="fab fa-linkedin-in"></i> 
            </a>
        </div>
    </div>
</div>



        <!-- Mortgage Calculator Section -->
        <!-- Mortgage Calculator Section -->
<div class="section">
    <h2>Mortgage Calculator</h2>
    <div class="mortgage-calculator">
        <form id="mortgage-form">
            <label for="property-price">Property Price (₦)</label>
            <input type="text" id="property-price" value="24400">

            <label for="interest-rate">Interest Rate (%)</label>
            <input type="text" id="interest-rate" value="12">

            <label for="period">Period in Months</label>
            <input type="text" id="period" value="6">

            <label for="down-payment">Down Payment (₦)</label>
            <input type="text" id="down-payment" value="32300">

            <input type="submit" value="Calculate">
        </form>

        <div id="result" style="display: none;">
            <h3>Mortgage Calculation</h3>
            <p id="monthly-payment"></p>
            <p id="total-payment"></p>
        </div>
    </div>
</div>

<script>
// Function to calculate the mortgage payment
document.getElementById('mortgage-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent form submission

    // Get the values from the form
    const propertyPrice = parseFloat(document.getElementById('property-price').value.replace(/,/g, ''));
    const interestRate = parseFloat(document.getElementById('interest-rate').value.replace('%', '')) / 100;
    const period = parseInt(document.getElementById('period').value.replace(' Months', ''));
    const downPayment = parseFloat(document.getElementById('down-payment').value.replace(/,/g, ''));

    // Calculate loan amount
    const loanAmount = propertyPrice - downPayment;

    // Calculate monthly interest rate
    const monthlyInterestRate = interestRate / 12;

    // Number of payments (months)
    const numberOfPayments = period;

    // Monthly mortgage payment calculation formula
    const monthlyPayment = loanAmount * (monthlyInterestRate * Math.pow(1 + monthlyInterestRate, numberOfPayments)) / (Math.pow(1 + monthlyInterestRate, numberOfPayments) - 1);

    // Total payment calculation
    const totalPayment = monthlyPayment * numberOfPayments;

    // Display the result
    document.getElementById('result').style.display = 'block';
    document.getElementById('monthly-payment').textContent = `Monthly Payment: ₦${monthlyPayment.toFixed(2)}`;
    document.getElementById('total-payment').textContent = `Total Payment Over ${numberOfPayments} Months: ₦${totalPayment.toFixed(2)}`;
});
</script>

       
    </div>
</div>
    <script>
        // Tab navigation functionality
        const tabs = document.querySelectorAll('.tab');
        const contents = document.querySelectorAll('.property-content > div');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from tabs and contents
                tabs.forEach(item => item.classList.remove('active'));
                contents.forEach(content => content.classList.remove('active'));

                // Activate selected tab and content
                tab.classList.add('active');
                document.getElementById(tab.getAttribute('data-target')).classList.add('active');
            });
        });

        // Image change functionality
        function changeImage(element) {
            const mainImage = document.getElementById('mainImage');
            mainImage.src = element.src;
        }
    </script>
</body>
</html>


	<?php
include('include/footer.php');
?>