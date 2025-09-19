<?php
session_start();

if (!isset($_SESSION['event_planner_id'])) {
    echo "<script>alert('Unauthorized access'); window.location.href = '../signin1.php';</script>";
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Overview</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Notification banner styles */
        .notification {
            display: none; /* Hidden by default */
            background-color: #4CAF50; /* Green background */
            color: white; /* White text */
            text-align: center; /* Centered text */
            padding: 15px; /* Padding */
            position: fixed; /* Fixed at the top */
            top: 0; /* At the top */
            left: 0; /* Left aligned */
            width: 100%; /* Full width */
            z-index: 1000; /* Sit on top */
        }
        .notification-success { background-color: #4CAF50; } /* Green */
        .notification-error { background-color: #f44336; } /* Red */

        #uploadContainer {
            display: none; /* Hidden by default */
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
        }
        /* Additional styling for the event form */
        /* General form styling */
.event-form {
    background-color: #FBF8D7;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    max-width: 600px;
    margin: 30px auto;
    font-family: Arial, sans-serif;
}

/* Title styling */
.event-form h2 {
    font-size: 24px;
    text-align: center;
    margin-bottom: 20px;
}

/* Input styling */
.event-form input,
.event-form select {
    display: block;
    width: 80%;
    padding: 12px;
    margin: 10px 0;
    border: 2px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

/* Input focus effect */
.event-form input:focus,
.event-form select:focus {
    border-color: #1c2672;
    outline: none;
}

/* Add button styling */
.button-container {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    margin-top: 20px;
}

.button-container button {
    flex: 1;
    padding: 14px;
    font-size: 16px;
    background-color: #1c2672;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.button-container button:hover {
    background-color: #3c4f92;
}

/* Add a 'clear' button */
.clear-button {
    background-color: #f44336;
}

.clear-button:hover {
    background-color: #d32f2f;
}

/* Label styles for better accessibility */
.event-form label {
    font-weight: bold;
    margin-bottom: 5px;
    font-size: 14px;
    display: block;
}

/* Add some spacing between inputs */
.event-form input, .event-form select {
    margin-bottom: 15px;
}

/* Responsive design */
@media (max-width: 768px) {
    .event-form {
        padding: 15px;
    }

    .button-container button {
        font-size: 14px;
    }
}


        /* Upload Form Styles */
        .upload-form {
            display: none; /* Initially hide the upload form */
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #FBF8D7;
        }
        .upload-form input {
            margin-bottom: 20px;
            width: 50%;
            padding: 10px;
        }
        #photoModal img {
    max-height: 80vh;
    object-fit: contain;
}

#photoModal div {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

    </style>
</head>
<body>

<?php if (isset($messageType) && isset($messagetext)): ?>
    <div class="notification notification-<?= htmlspecialchars($messageType) ?>">
     <?= htmlspecialchars($messagetext) ?>
</div>

    <?php endif; ?>


    <div class="notification" id="notificationBanner"></div>

    <div class="header">
        <a href="notifications.php"><i class="fas fa-bell"></i> Notifications</a>
                <a href="http://localhost/eventconnect\Registration\logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    <div class="main-content">
        <video autoplay muted loop>
            <source src="ehome.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="welcome-text">WELCOME</div>
        <div class="event-overview">Event Overview</div>
        <div class="nav-tabs">
            <a href="#" id="eventButton"><i class="fas fa-calendar-alt"></i> Events</a>
            <a href="#" id="uploadButton"><i class="fas fa-upload"></i> Upload Photos</a>
            <a href="e_bookings.php?planner_id=<?php echo $_SESSION['event_planner_id']; ?>" class="view-details"><i class="fas fa-book"></i> Booking</a>
            <a href="profile.php?planner_id=<?php echo $_SESSION['event_planner_id']; ?>" class="contact-us-button"><i class="fas fa-user"></i>Profile</a>

             <a href="#"><i class="fas fa-comment-dots"></i> Feedback</a>
        </div>
         <!-- Event Form (Initially hidden) -->
         <div class="event-form" id="eventForm">
         <h2>Add New Event</h2>
            <form id="addEventForm" method="POST" action="add_event.php">
                <input type="text" id="event_name" name="event_name" placeholder="Event Name" required>
<!-- Replace the Budget Range input field with a dropdown -->
           <select id="budget_range" name="budget_range" required>
          <option value="">Select Budget Range</option>
         <option value="10000-50000">₹30,000 - ₹50,000</option>
         <option value="50000-100000">₹50,000 - ₹1,00,000</option>
          <option value="100000-500000">₹1,00,000 - ₹3,00,000</option>
         <option value="500000-1000000">₹3,00,000 - ₹5,00,000</option>
        <option value="1000000-5000000">₹5,00,000 - ₹70,00,00</option>
        <option value="5000000+">₹7,00,000 and above</option>
     </select>
               
                <div id="locationsContainer">
        <input type="text" name="location[]" placeholder="Location 1" required>
    </div>
      

            <div class="button-container">
                <button type="button" id="addLocationBtn">Add More Locations</button>
                <button type="button" id="submitEventButton">Add Event</button>
</form>
                <form action="view_events.php" method="POST">
                    <button type="submit" name="view_events">View Events</button>
                </form>
            </div>
        
        </div>



<script>
document.getElementById("addLocationBtn").addEventListener("click", function() {
    var locationInput = document.createElement("input");
    locationInput.type = "text";
    locationInput.name = "location[]";  // This ensures multiple locations are collected as an array
    locationInput.placeholder = "New Location";
    document.getElementById("locationsContainer").appendChild(locationInput);
});

</script>


     <!-- Loading Spinner -->
        <div class="loading" id="loadingSpinner"></div>

        <!-- Upload Photos Form (Initially hidden) -->
        <div class="upload-form" id="uploadForm">
            <form id="photoUploadForm" method="POST" enctype="multipart/form-data">
                <input type="file" id="photo" name="photo" accept="image/*" required>
                <input type="text" id="description" name="description" placeholder="Description" required>
                <button type="button" id="uploadPhotoButton">Upload Photo</button>
            </form>
       <!-- dashboard.html or gallery.html -->
<div id="gallery">
    <h2>Event Gallery</h2>
    <div id="photosContainer" style="display: flex; flex-wrap: wrap; gap: 10px;"></div>
       </div>
</div>
 </div>

    <!-- Profile Modal -->
<div id="profileModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.8); z-index: 1000;">
    <div style="position: relative; margin: auto; width: 80%; max-width: 600px; padding: 20px; background-color: white; border-radius: 8px; text-align: left;">
        <span onclick="closeProfileModal()" style="position: absolute; top: 10px; right: 20px; cursor: pointer; font-size: 24px;">&times;</span>
        <h2>Event Planner Profile</h2>
        <p><strong>First Name:</strong> <span id="profileFirstName"></span></p>
        <p><strong>Last Name:</strong> <span id="profileLastName"></span></p>
        <p><strong>Phone:</strong> <span id="profilePhone"></span></p>
        <p><strong>Company Name:</strong> <span id="profileCompany"></span></p>
        <p><strong>Email:</strong> <span id="profileEmail"></span></p>
        <p><strong>Website:</strong> <span id="profileWebsite"></span></p>
        <p><strong>License ID:</strong> <span id="profileLicense"></span></p>
        <p><strong>GSTIN:</strong> <span id="profileGstin"></span></p>
        <p><strong>Address:</strong> <span id="profileAddress"></span></p>
        <p><strong>Years of Experience:</strong> <span id="profileExperience"></span></p>
        <p><strong>About Us:</strong> <span id="profileAbout"></span></p>
        <p><strong>Username:</strong> <span id="profileUsername"></span></p>
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
    fetch('gallery.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                displayPhotos(data.photos);
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error('Error fetching gallery:', error));
});


function displayPhotos(photos) {
    const photosContainer = document.getElementById('photosContainer');
    photosContainer.innerHTML = ''; // Clear existing photos

    photos.forEach(photo => {
        const photoDiv = document.createElement('div');
        photoDiv.style.width = '150px';
        photoDiv.style.textAlign = 'center';

        const img = document.createElement('img');
        img.src = 'uploads/' + photo.filename;
        img.alt = photo.description;
        img.style.width = '100%';
        img.style.borderRadius = '8px';
        img.style.cursor = 'pointer';
        img.onclick = () => openModal(photo); // Open modal on click

        const desc = document.createElement('p');
        desc.textContent = photo.description;

        photoDiv.appendChild(img);
        photoDiv.appendChild(desc);
        photosContainer.appendChild(photoDiv);
    });
}

// Open the modal with photo details
function openModal(photo) {
    document.getElementById('modalImage').src = 'uploads/' + photo.filename;
    document.getElementById('modalDescription').textContent = photo.description;
    document.getElementById('modalUploadTime').textContent = `Uploaded on: ${new Date(photo.upload_time).toLocaleDateString()}`;
    document.getElementById('photoModal').style.display = 'block';

    // Store the reference to the photo element's parent
    const photoDiv = document.querySelector(`img[src='uploads/${photo.filename}']`).parentElement; // Get the parent div of the image
    const deleteButton = document.getElementById('deleteModalButton');

    // Update the delete button's click event to use the stored photoDiv reference
    deleteButton.onclick = () => deletePhoto(photo.id, photoDiv); // Pass the photoDiv reference
}


// Close the modal
function closeModal() {
    document.getElementById('photoModal').style.display = 'none';
}


function deletePhoto(photoId, photoDiv) {
    if (confirm("Are you sure you want to delete this photo?")) {
        fetch('delete_photo.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: photoId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showNotification('Photo deleted successfully!'); // Notify the user
                closeModal();  // Close the modal
                
                // Remove the photo element from the DOM
                if (photoDiv) {
                    photoDiv.remove(); // Remove the photo div directly
                }
            } else {
                showNotification(data.message); // Show error message if deletion fails
            }
        })
        .catch(error => console.error('Error:', error)); // Handle any fetch errors
    }
}



function loadGallery() {
    fetch('gallery.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                displayPhotos(data.photos);
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error('Error fetching gallery:', error));
}






</script>

    <script>
       // Show the notification banner
       function showNotification(message) {
    var notificationBanner = document.getElementById("notificationBanner");
    notificationBanner.textContent = message;
    notificationBanner.style.display = "block"; // Show the notification

    // Hide the notification after 3 seconds
    setTimeout(function() {
        notificationBanner.style.display = "none";
    }, 3000);
}

      // Show/hide the event form
      document.getElementById("eventButton").onclick = function(event) {
            event.preventDefault(); // Prevent default link behavior
            var eventForm = document.getElementById("eventForm");
            eventForm.style.display = (eventForm.style.display === "none" || eventForm.style.display === "") ? "block" : "none"; // Toggle form visibility
        };

        // Handle form submission using AJAX for events
        document.getElementById("submitEventButton").onclick = function(event) {
            event.preventDefault(); // Prevent form submission
            var formData = new FormData(document.getElementById("addEventForm"));
            var loadingSpinner = document.getElementById("loadingSpinner");
            loadingSpinner.style.display = "block"; // Show loading spinner

            fetch('add_event.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                showNotification(data.message); // Show the message in the notification banner
                if (data.status === "success") { // Check against 'status'
                    // Clear the form fields
                    document.getElementById("addEventForm").reset();

                    // Optionally reset Locations conatiner if it has dynamic fields
                    const locationsContainer = document.getElementById("locationsContainer");
            while (locationsContainer.children.length > 1) { // Assuming the first input is always there
                locationsContainer.removeChild(locationsContainer.lastChild);
                }

            // Show the event form again (this might already be showing, but we ensure it)
            document.getElementById("eventForm").style.display = "block";

                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification("Event added Successfully .");
                document.getElementById("addEventForm").reset();
            })
            .finally(() => {
                loadingSpinner.style.display = "none"; // Hide loading spinner
            });
        };


      
        // Show/hide the upload form
        document.getElementById("uploadButton").onclick = function(event) {
            event.preventDefault(); // Prevent default link behavior
            var uploadForm = document.getElementById("uploadForm");
            uploadForm.style.display = (uploadForm.style.display === "none" || uploadForm.style.display === "") ? "block" : "none"; // Toggle upload form visibility
        };

      // Handle photo upload using AJAX
document.getElementById("uploadPhotoButton").onclick = function(event) {
    event.preventDefault(); // Prevent form submission
    var formData = new FormData(document.getElementById("photoUploadForm"));
    var loadingSpinner = document.getElementById("loadingSpinner");
    loadingSpinner.style.display = "block"; // Show loading spinner

    fetch('upload_photos.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        showNotification(data.message); // Show notification message
        if (data.status === "success") {
            // Clear form fields
            document.getElementById("photoUploadForm").reset();

            // Create new photo element and add it to the gallery
            addPhotoToGallery(data.photo); // Call the function to add the new photo
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification("An error occurred while uploading the photo.");
    })
    .finally(() => {
        loadingSpinner.style.display = "none"; // Hide loading spinner
    });
};

// Function to add photo to the gallery
function addPhotoToGallery(photo) {
    const photosContainer = document.getElementById('photosContainer');

    // Create a new div for the photo
    const photoDiv = document.createElement('div');
    photoDiv.style.width = '150px';
    photoDiv.style.textAlign = 'center';

    // Create the img element
    const img = document.createElement('img');
    img.src = 'uploads/' + photo.filename; // Use the filename returned by the server
    img.alt = photo.description;
    img.style.width = '100%';
    img.style.borderRadius = '8px';
    img.style.cursor = 'pointer';
    img.onclick = () => openModal(photo); // Open modal on click

    // Create the description paragraph
    const desc = document.createElement('p');
    desc.textContent = photo.description;

    // Append the img and description to the photoDiv
    photoDiv.appendChild(img);
    photoDiv.appendChild(desc);

    // Append the photoDiv to the photosContainer
    photosContainer.appendChild(photoDiv);
}

    </script>
    <script>
    // Function to open the profile modal and load data
function showProfile() {
    fetch('fetch_profile.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Populate the modal with profile information
                document.getElementById('profileFirstName').textContent = data.profile.first_name;
                document.getElementById('profileLastName').textContent = data.profile.last_name;
                document.getElementById('profilePhone').textContent = data.profile.phone;
                document.getElementById('profileCompany').textContent = data.profile.company_name;
                document.getElementById('profileEmail').textContent = data.profile.email;
                document.getElementById('profileWebsite').textContent = data.profile.website;
                document.getElementById('profileLicense').textContent = data.profile.license_id;
                document.getElementById('profileGstin').textContent = data.profile.gstin;
                document.getElementById('profileAddress').textContent = data.profile.address;
                document.getElementById('profileExperience').textContent = data.profile.experience;
                document.getElementById('profileAbout').textContent = data.profile.about;
                document.getElementById('profileUsername').textContent = data.profile.username;
                
                // Show the profile modal
                document.getElementById('profileModal').style.display = 'block';
            } else {
                alert('Failed to load profile.');
            }
        })
        .catch(error => console.error('Error fetching profile:', error));
}

// Function to close the profile modal
function closeProfileModal() {
    document.getElementById('profileModal').style.display = 'none';
}
</script>
    <!-- Modal for Viewing and Deleting Photo -->
<div id="photoModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.8); z-index: 1000;">
    <div style="position: relative; margin: auto; width: 80%; max-width: 600px; padding: 20px; background-color: white; border-radius: 8px; text-align: center;">
        <span onclick="closeModal()" style="position: absolute; top: 10px; right: 20px; cursor: pointer; font-size: 24px;">&times;</span>
        <img id="modalImage" src="" alt="Photo" style="width: 100%; border-radius: 8px;">
        <p id="modalDescription"></p>
        <small id="modalUploadTime"></small>
        <button id="deleteModalButton" style="margin-top: 15px; padding: 10px 20px; background-color: red; color: white; border: none; cursor: pointer;">Delete Photo</button>
    </div>
</div>

</body>
</html>

