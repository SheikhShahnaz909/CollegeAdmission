<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/jpg" href="images/YENEPOYA_LOGO.webp">
    <title>Yenepoya College - View Students</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap');
        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');


        /* Reset and base */
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Open Sans', sans-serif;
            background: #fff;
            min-height: 100vh;
        }

        /* New Top Bar Styles */
        .top-bar {
            background-color: #0056b3;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
        }
        
        .top-bar-contact, .top-bar-social {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .top-bar-contact a, .top-bar-social a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .top-bar-contact a:hover, .top-bar-social a:hover {
            color: #d1d1d1;
        }
        
        .top-bar-contact i, .top-bar-social i {
            margin-right: 5px;
        }


        /* Header */
        header.full-width-header {
            width: 100%;
            background-color: #fff;
            padding: 20px 20px;
            box-shadow: none;
            border-bottom: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-logo-container {
            display: flex;
            align-items: center;
        }

        .header-logo-container img {
            height: 120px;
        }

        .header-text-container {
            flex-grow: 1;
            text-align: center;
        }

        .header-text-container h1 {
            font-size: 2.5rem;
            margin: 0 0 5px 0;
        }

        .header-text-container p {
            margin: 0;
            font-size: 0.9rem;
            color: #555;
        }

        .header-buttons {
            display: flex;
            align-items: center;
        }
        
        .header-buttons a {
            text-decoration: underline;
            color: #6a6a6a;
            padding: 40px 40px;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .header-buttons a:hover {
            text-decoration: underline;
        }

        .header-buttons a img {
            width: 25px;
            height: 25px;
            margin-right: 8px;
        }

        .header-buttons .give-button {
            background-color: #a40035;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            margin-left: 20px;
        }

        /* Nav Bar */
        .button-bar {
            width: 100%;
            background: #fff;
            padding: 0;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            border-bottom: 2px solid #ccc;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
           
        }

        .button-bar a{
            text-decoration: none;
            color: black;
        }
        .button-bar a:hover{
            color:#a40035;

        }

        .button-bar button {
            background: none;
            border: none;
            color: #333;
            font-size: 1.1rem;
            font-weight: 600;
            padding: 20px 25px;
            cursor: pointer;
            position: relative;
            transition: color 0.3s ease;
            text-decoration: none;
        }

        .button-bar button:hover {
            color: #a40035;
        }

        .button-bar button.active {
            color: #a40035;
        }

        .button-bar button.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 4px;
            background-color: #a40035;
        }
        
        /* The entire menu line containing the icon and dropdown */
      

        /* --- View Students Specific Styles --- */
        .students-container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(90,45,12,0.3);
            text-align: center;
        }
        
        .students-container h2 {
            color: #5A2D0C;
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 30px;
        }

        .students-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .students-table th, .students-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        .students-table th {
            background-color: #8B4513;
            color: white;
            text-transform: uppercase;
        }
        
        .students-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        
        .students-table tr:hover {
            background-color: #e6e6e6;
        }

        .footer_area {
            background-color: #212121;
            color: #ccc;
            padding: 50px 20px 20px;
            font-family: 'Open Sans', sans-serif;
            margin-top: auto;
        }

        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            gap: 20px;
        }

        .footer-col {
            flex: 1 1 250px;
            margin-bottom: 20px;
        }

        .footer-col h4 {
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 15px;
            position: relative;
        }

        .footer-col h4::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            height: 2px;
            width: 50px;
            background-color: #a40035;
        }
        
        .footer-col .logo {
            width: 150px;
            margin-bottom: 15px;
        }
        
        .footer-col p {
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .social-icons {
            list-style: none;
            padding: 0;
            display: flex;
            gap: 10px;
        }

        .social-icons a {
            color: #fff;
            width: 35px;
            height: 35px;
            background-color: #3b5998;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background-color 0.3s;
        }
        
        .social-icons a.linkedin { background-color: #0077b5; }
        .social-icons a.facebook { background-color: #3b5998; }
        .social-icons a.youtube { background-color: #cd201f; }
        .social-icons a.twitter { background-color: #1da1f2; }
        
        .social-icons a:hover {
            background-color: #a40035;
        }

        .footer-links li {
            list-style: none;
            margin-bottom: 8px;
        }
        
        .footer-links a {
            color: #ccc;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: #a40035;
        }

        .footer-contact li, .footer-reach li {
            list-style: none;
            margin-bottom: 10px;
            font-size: 0.9rem;
            color: #ccc;
        }
        
        .footer-contact i, .footer-reach i {
            margin-right: 10px;
            color: #a40035;
        }

        .footer-bottom {
            text-align: center;
            border-top: 1px solid #444;
            padding-top: 20px;
            margin-top: 30px;
        }

        .footer-bottom p {
            font-size: 0.8rem;
            color: #999;
        }
        
        .footer-bottom a {
            color: #a40035;
            text-decoration: none;
        }
        
        #scroll-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            background-color: #a40035;
            color: #fff;
            border-radius: 50%;
            display: none;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            z-index: 999;
            transition: opacity 0.3s;
        }

        #scroll-to-top:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div class="top-bar-contact">
        <a href="tel:+917349640856"><i class="fas fa-phone-alt"></i>+91-7349640856</a>
        <a href="mailto:yenepoyafgcollege@gmail.com"><i class="fas fa-envelope"></i>yenepoyafgcollege@gmail.com</a>
    </div>
    <div class="top-bar-social">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-whatsapp"></i></a>
    </div>
</div>

<header class="full-width-header">
    <div class="header-logo-container">
       <a href="homepage1.html"><img src="images/YENEPOYA_LOGO.webp" alt="Yenepoya College Logo" /></a>
    </div>
    <div class="header-text-container">
        <h1>THE YENEPOYA COLLEGE</h1>
        <p>(Sponsored by Islamic Academy of Education) <br>
            <b>Aproved by Govt. of Karnataka and AICTE New Delhi, Affiliated to Mangalore University</b></p>
    </div>
    <div class="header-buttons">
     
    </div>
</header>

<div class="button-bar">

    <nav class="menu-line" id="adminMenuLine">
        <div class="menu-icon" onclick="toggleDropdownMenu()" title="Menu">
            <div></div>
            <div></div>
            <div></div>
        </div>
        <div class="dropdown-menu" id="dropdownMenu">
          
        </div>
    </nav>
</div>


<div class="students-container">
    <h2>Student Records</h2>
    <table class="students-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Phone</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'db_connect.php';

            $sql = "SELECT id, name, email, course, phone FROM students";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["email"] . "</td>";
                    echo "<td>" . $row["course"] . "</td>";
                    echo "<td>" . $row["phone"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No student records found.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</div>

<footer class="footer_area">
        <div class="footer-container">
            <div class="footer-col">
                <img src="images/YENEPOYA_LOGO.webp" alt="Yenepoya College Logo" class="logo">
                <p>Established in 2021 and owned by the Islamic Academy of Education within the esteemed Yenepoya Group of Institutions, the college thrived as a beacon of quality education.</p>
                <h4>Follow Us On</h4>
                <ul class="social-icons">
                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                    <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>QUICK LINKS</h4>
                <ul class="footer-links">
                    <li><a href="#">Mangalore University</a></li>
                    <li><a href="#">UUCMS</a></li>
                    <li><a href="#">Islamic Education Trust</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>GET IN TOUCH</h4>
                <ul class="footer-contact">
                    <li><i class="fas fa-mobile-alt"></i> Mobile No: +91-7349640856</li>
                    <li><i class="fas fa-phone-alt"></i> Telephone No: 08258-262733, 262713</li>
                    <li><i class="fas fa-envelope"></i> Email: yenepoyafgcollege@gmail.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> Address: N.H.13,Thodar,Moodbidri-574225,Mangalore,D.K. (Sponsored by Islamic Academy of Education)</li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>HOW TO REACH</h4>
                <ul class="footer-reach">
                    <li><i class="fas fa-bus"></i> Nearest Bus Station:<br>Moodbidri Bus Stand (4.5 km)</li>
                    <li><i class="fas fa-train"></i> Nearest Railway Station:<br>Mangalore Railway Station (31 km)</li>
                    <li><i class="fas fa-plane"></i> Nearest Airport:<br>Mangalore Airport (20 km)</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Copyright © 2024 The Yenepoya College.Designed by <a href="#">PomContra</a></p>
        </div>
    </footer>
    
    <div id="scroll-to-top">
        <i class="fas fa-arrow-up"></i>
    </div>

<script>
    const scrollToTopBtn = document.getElementById('scroll-to-top');

    window.onscroll = function() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            scrollToTopBtn.style.display = 'flex';
        } else {
            scrollToTopBtn.style.display = 'none';
        }
    };

    scrollToTopBtn.addEventListener('click', function() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    });

    function toggleDropdownMenu() {
        document.getElementById('dropdownMenu').classList.toggle('show');
    }

    window.onclick = function(event) {
        const menu = document.getElementById('dropdownMenu');
        const icon = document.querySelector('.menu-icon');
        if (!menu.contains(event.target) && !icon.contains(event.target)) {
            menu.classList.remove('show');
        }
    };


    window.addEventListener('DOMContentLoaded', () => {
        const adminMenuLine = document.getElementById('adminMenuLine');
        const registerButton = document.getElementById('registerButton');
        const loginLogoutLink = document.getElementById('loginLogoutLink');
        const isLoggedIn = localStorage.getItem('isLoggedIn');
        if (isLoggedIn === 'true') {
            adminMenuLine.style.display = 'block';
            registerButton.style.display = 'block';
            loginLogoutLink.innerHTML = '<img src="images/login.png" alt="logout"><span>Logout</span>';
            loginLogoutLink.href = '#';
            loginLogoutLink.addEventListener('click', () => {
                localStorage.removeItem('isLoggedIn');
                window.location.href = 'loginpage (1).html';
            });
        } else {
            adminMenuLine.style.display = 'none';
            registerButton.style.display = 'none';
        }
    });

</script>

</body>
</html>
