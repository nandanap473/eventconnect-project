<?php
session_start();

// Check if the event planner is logged in by checking the session
if (!isset($_SESSION['event_planner_id'])) {
    echo "Please log in first!";
    exit;
}

$planner_id = $_SESSION['event_planner_id'];

// Database connection parameters
$servername = "localhost";
$username = "root";  // Your DB username
$password = "";  // Your DB password
$dbname = "eventconnect";  // Your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to get event planner details
$sql = "SELECT * FROM event_planners WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $planner_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Planner Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
         body {
            background: linear-gradient(to bottom, #f7f7f7, #ffffff);
            font-family: 'Arial', sans-serif;
        }

        .profile-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            margin-left: 20px;
        }

        .profile-picture-upload {
            text-align: center;
        }

        .profile-image-container {
            position: relative;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 3px solid #ddd;
            transition: transform 0.3s ease-in-out;
        }

        .profile-img:hover {
            transform: scale(1.1);
        }

        .fab-container {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background-color: #007bff;
            border-radius: 50%;
            padding: 10px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15);
        }

        .fab-container:hover {
            background-color: #0056b3;
        }

        .fab-icon {
            color: white;
            font-size: 24px;
        }

        .profile-name {
            font-size: 24px;
            font-weight: bold;
        }

        .profile-details {
            margin-top: 20px;
        }

        .profile-details p {
            font-size: 16px;
            line-height: 1.6;
            margin: 8px 0;
            transition: transform 0.3s ease;
        }

        .profile-details p:hover {
            background-color: #f4f4f4;
            border-radius: 5px;
            padding: 8px;
            transform: translateX(10px);
        }

        .tabs {
            display: flex;
            margin-top: 20px;
        }

        .tablinks {
            background-color: #f1f1f1;
            border: none;
            cursor: pointer;
            padding: 10px 20px;
            text-align: center;
            flex: 1;
            transition: background-color 0.3s ease;
        }

        .tablinks:hover {
            background-color: #ddd;
        }

        .tablinks.active {
            background-color: #4CAF50;
            color: white;
        }

        .tabcontent {
            display: none;
            padding: 20px;
            background-color: #f9f9f9;
            margin-top: 10px;
            border-radius: 5px;
        }

        input:disabled, textarea:disabled {
            background-color: #f4f4f4;
            color: #888;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        button:disabled {
            background-color: #ccc;
        }

    /* Styles for the success/error message */
.message {
    margin-top: 10px;
    padding: 10px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 5px;
    text-align: center;
}

.success {
    background-color: #4CAF50;
    color: white;
}

.error {
    background-color: #f44336;
    color: white;
}

    </style>
</head>
<body>

 


<div class="profile-container">
    <!-- Profile Picture Section (Clickable) -->
    <div class="profile-picture-upload">
    <h3>Profile Picture</h3>
    <!-- Clickable profile image -->
    <div class="profile-image-container">
        <img src="<?php echo htmlspecialchars($row['profile_image'] ?? 'default.png'); ?>" alt="Profile Picture" class="profile-img" id="profile-img">
    </div>
    <!-- Hidden file input for uploading profile picture -->
    <input type="file" name="profile_image" id="profile-image-input" accept="image/*" style="display: none;" onchange="previewImage(event)">
    
    <!-- Success/Error Message Container -->
    <div id="profile-message" class="message" style="display: none;"></div>
</div>

<div class="profile-header">
        <div class="profile-info">
            <h1 class="profile-name"><?php echo htmlspecialchars($row['company_name']); ?></h1>
        </div>
    </div>

    <!-- Tab navigation -->
    <div class="tabs">
        <button class="tablinks" onclick="openTab(event, 'Info')">Info</button>
        <button class="tablinks" onclick="openTab(event, 'Contact')">Contact</button>
        <button class="tablinks" onclick="openTab(event, 'LicenseGST')">License & GST</button>
    </div>

    <!-- Info Tab -->
    <div id="Info" class="tabcontent">
        <form id="info-form" method="POST" action="update_profile.php">
            <p><strong>First Name:</strong> <input type="text" name="first_name" value="<?php echo htmlspecialchars($row['first_name']); ?>" id="first-name-info" disabled></p>
            <p><strong>Last Name:</strong> <input type="text" name="last_name" value="<?php echo htmlspecialchars($row['last_name']); ?>" id="last-name-info" disabled></p>
            <p><strong>Address:</strong> <input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>" id="address-info" disabled></p>
            <p><strong>Years of Experience:</strong> <input type="text" name="experience" value="<?php echo htmlspecialchars($row['experience']); ?>" id="experience-info" disabled></p>
            <p><strong>About Us:</strong> <textarea name="about_us" id="about-us-info" disabled><?php echo htmlspecialchars($row['about_us']); ?></textarea></p>

            <button type="button" id="edit-info-btn" onclick="toggleInfoEditMode()">Edit</button>
            <button type="submit" id="save-info-btn" style="display: none;">Save</button>
        </form>

        
    </div>

    <!-- Contact Tab -->
    <div id="Contact" class="tabcontent">
        <form id="contact-form" method="POST" action="update_profile.php">
            <p><i class="fas fa-phone"></i> <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" id="phone-contact" disabled></p>
            <p><i class="fas fa-envelope"></i> <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" id="email-contact" disabled></p>

            <button type="button" id="edit-contact-btn" onclick="toggleContactEditMode()">Edit</button>
            <button type="submit" id="save-contact-btn" style="display: none;">Save</button>
        </form>
    </div>

    <!-- License & GST Tab -->
    <div id="LicenseGST" class="tabcontent">
        <p><strong>License ID:</strong> <?php echo htmlspecialchars($row['license_id']); ?></p>
        <p><strong>GSTIN:</strong> <?php echo htmlspecialchars($row['gstin']); ?></p>
    </div>
</div>

<script>
   // Make profile image clickable
document.getElementById('profile-img').addEventListener('click', function() {
    document.getElementById('profile-image-input').click(); // Trigger file input when the image is clicked
});

// Preview the image after selecting a new one
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var output = document.getElementById('profile-img');
        output.src = reader.result; // Update profile image with the selected file
    };
    reader.readAsDataURL(event.target.files[0]); // Read the selected file

    // Create a FormData object to send the file to the server
    var formData = new FormData();
    formData.append('profile_image', event.target.files[0]);

    // Send the file via AJAX to upload_profile.php
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'upload_profile_picture.php', true);

    xhr.onload = function() {
        var messageContainer = document.getElementById('profile-message');
        if (xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            messageContainer.style.display = 'block';
            messageContainer.textContent = response.message;

            // Add success styling
            messageContainer.classList.add('success');
            messageContainer.classList.remove('error');

             // Hide the message after 10 seconds
             setTimeout(function() {
                messageContainer.style.display = 'none';
            }, 1000); // 10000 milliseconds = 10 seconds
        } else {
            var response = JSON.parse(xhr.responseText);
            messageContainer.style.display = 'block';
            messageContainer.textContent = response.message;

            // Add error styling
            messageContainer.classList.add('error');
            messageContainer.classList.remove('success');

             // Hide the message after 10 seconds
             setTimeout(function() {
                messageContainer.style.display = 'none';
            }, 1000); // 
        }
    };

    // Send the form data (including the uploaded file)
    xhr.send(formData);
}
</script>

    <script>
    // Tab functionality
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.classList.add("active");
    }

    // Set default active tab
    document.getElementsByClassName("tablinks")[0].click();

  //Toggle edit mode for Info section 
    function toggleInfoEditMode() {
        let infoInputs = document.querySelectorAll('#Info input, #Info textarea');
        infoInputs.forEach(input => input.disabled = !input.disabled);

        let editBtn = document.getElementById('edit-info-btn');
        let saveBtn = document.getElementById('save-info-btn');

        if (editBtn.style.display === 'none') {
            editBtn.style.display = 'inline-block';
            saveBtn.style.display = 'none';
        } else {
            editBtn.style.display = 'none';
            saveBtn.style.display = 'inline-block';
        }
    }

    // Toggle edit mode for Contact section
    function toggleContactEditMode() {
        let contactInputs = document.querySelectorAll('#Contact input');
        contactInputs.forEach(input => input.disabled = !input.disabled);

        let editBtn = document.getElementById('edit-contact-btn');
        let saveBtn = document.getElementById('save-contact-btn');

        if (editBtn.style.display === 'none') {
            editBtn.style.display = 'inline-block';
            saveBtn.style.display = 'none';
        } else {
            editBtn.style.display = 'none';
            saveBtn.style.display = 'inline-block';
        }
    }


    // Optional: Function to handle save changes (this would be implemented for AJAX or form submission)
    // Function to handle save changes for both Info and Contact sections
   function saveChanges(formType) {
    // Determine the form to be submitted based on the formType argument
    let form;
    if (formType === 'info') {
        form = document.getElementById('info-form'); // Info form
    } else if (formType === 'contact') {
        form = document.getElementById('contact-form'); // Contact form
    }

    // Submit the appropriate form
    if (form) {
        form.submit();
    }
}


    // Function to handle tab switching
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " active";
    }

    // Hide the success message after 5 seconds
   window.onload = function() {
    var successMessage = document.getElementById('success-message');
    if (successMessage) {
        setTimeout(function() {
            successMessage.style.display = 'none';
        }, 5000); // Hide after 5 seconds
    }
};

</script>
    

</body>
</html>

<?php
} else {
    echo "No profile found.";
}
$conn->close();
?>
