<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sebiba-Real Estate</title>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/headerss.css">
    <link rel="stylesheet" type="text/css" href="css/footers.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"> <!-- Font Awesome Link -->
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link rel="icon"  href="img/logo.png">
 <style>
  .header-service-each {
			background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('img/img_8.jpg') center/cover no-repeat;
			color: #fff;
			text-align: center;
			padding: 200px 0;
		}

		.header-service-each h1 {
			font-size: 48px;
			font-weight: 700;
			margin: 0;
		}
		  /* WhatsApp Icon Styling */
        .whatsapp-chat-btn i {
            font-size: 35px!important;
            color: white!important;
            text-decoration:none!important;
        }

a {
    text-decoration: none!important;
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

<script src="js/togglesub.js"></script>

   

   
</body>
</html>