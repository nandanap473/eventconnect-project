<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Connect</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #f3e8d9;
            color: #fff;
            line-height: 1.85;
            padding-bottom: 80px;
        }
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            background-color: #fff;
            color: #000;
            z-index: 10;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }
        .header .logo {
            font-size: 20px;
            font-weight: bold;
            display: flex;
            align-items:center;
            gap: 10px;
        }
        .header .nav-container {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .header .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .header .nav-links a {
            color: #000;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        .header .nav-links a:hover {
            color: #e75480;
        }
        .header .notification {
            font-size: 22px;
            color: #000;
            cursor: pointer;
        }
        .main-content {
            text-align: center;
            padding: 70px 20px 100px; /* Increased bottom padding */
        }
        .main-content h1 {
            font-size: 36px;
            color: #fff;
        }
        .main-content h1 .link {
            color: #e75480;
        }
        .event-name {
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif; /* Changed font */
            font-size: 46px;
            color: #e75480;
            margin-bottom: 20px;
            transition: opacity 0.3s ease;
            opacity: 0; /* Initially hidden */
            text-align: center;
        }
        .image-gallery {
            display: flex;
            flex-direction: row;
            gap: 20px;
            margin-top: 30px;
            padding: 20px 0;
            overflow-x: scroll;
            scroll-behavior: smooth;
            white-space: nowrap;
        }
        .image-gallery::-webkit-scrollbar {
            display: none;
        }
        .image-gallery a {
            flex: 0 0 auto;
        }
        .image-gallery img {
            width: 300px; /* Increased width */
            height: 400px; /* Increased height */
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        .image-gallery img:hover {
            transform: scale(1.1);
        }
        .footer {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background-color: #fff;
            color: #000;
            font-size: 14px;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100vw; /* Ensures full viewport width */
            box-sizing: border-box;
            transform: translateY(100%); /* Hide footer initially */
            transition: transform 0.3s ease-in-out; /* Smooth transition */
        }
        .footer.visible {
            transform: translateY(0); /* Show footer */
        }
        .footer a {
            color: #000;
            text-decoration: none;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        .footer a:hover {
            color: #e75480;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <i class="fas fa-link"></i> Event Connect
        </div>
        <div class="nav-container">
            <div class="nav-links">
                <a href="#" class="search-icon"><i class="fas fa-search"></i></a>
                <a href="#">Bookings</a>
                <a href="aboutus.html">About us</a>
                <a href="logout.html">Logout</a>
            </div>
            <div class="notification">
                <i class="fas fa-bell"></i> <!-- Only the bell icon -->
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <h1>The <span class="link">link</span> to your perfect event !!</h1>
        <div class="event-name" id="event-name"></div>
        <div class="image-gallery">
            <a href="http://localhost/eventconnect/lookup/index.php" data-event="Marriage Event">
                <img src="http://localhost/eventconnect\Registration\photos\marriage.jpg" alt="Marriage Event" />
            </a>
            <a href="http://localhost/eventconnect/lookup/index.php" data-event="Birthday Party">
                <img src="http://localhost/eventconnect\Registration\photos\birthday.jpg" alt="Birthday Event" />
            </a>
            <a href="http://localhost/eventconnect/lookup/index.php" data-event="Baby Shower">
                <img src="http://localhost/eventconnect\Registration\photos\baby shower.jpg" alt="Baby Shower Event" />
            </a>
            <a href="concert.html" data-event="Concert">
                <img src="http://localhost/eventconnect\Registration\photos\concert.jpg" alt="Concert Event" />
            </a>
            <a href="http://localhost/eventconnect/lookup/index.php" data-event="Corporate Event">
                <img src="http://localhost/eventconnect\Registration\photos\corporate.jpeg" alt="Corporate Event" />
            </a>
            <a href="http://localhost/eventconnect/lookup/index.php" data-event="Exhibition">
                <img src="http://localhost/eventconnect\Registration\photos\exhibitions.jpg" alt="Exhibition Event" />
            </a>
            <a href="http://localhost/eventconnect/lookup/index.php" data-event="Award Ceremony">
                <img src="http://localhost/eventconnect\Registration\photos\award.jpg" alt="Award Ceremony Event" />
            </a>
        </div>
    </div>

    <div class="footer">
        <div>Copyright ©2024 EventConnect</div>
    </div>

    <script>
        const eventLinks = document.querySelectorAll('.image-gallery a');
        const eventNameDiv = document.getElementById('event-name');

        eventLinks.forEach(link => {
            link.addEventListener('mouseover', () => {
                const eventName = link.getAttribute('data-event');
                eventNameDiv.textContent = eventName;
                eventNameDiv.style.opacity = 1; // Show the event name
            });

            link.addEventListener('mouseout', () => {
                eventNameDiv.style.opacity = 0; // Hide the event name
            });
        });

        // Show footer when scrolling to the bottom
        window.addEventListener('scroll', () => {
            const footer = document.querySelector('.footer');
            if (window.innerHeight + window.scrollY >= document.body.offsetHeight) {
                footer.classList.add('visible'); // Show footer when reaching the bottom
            } else {
                footer.classList.remove('visible'); // Hide footer when not at the bottom
            }
        });
    </script>
</body>
</html>
