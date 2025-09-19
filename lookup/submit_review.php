<?php
session_start();
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    header('Location: signin1.php');
    exit();
}

$client_id = $_SESSION['id'];
$planner_id = isset($_GET['planner_id']) ? $_GET['planner_id'] : null;

$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = $_POST['rating'];
    $review_text = $_POST['review_text'];

    // Insert the review into the database
    $query = "INSERT INTO reviews (client_id, planner_id, rating, review_text) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("iiis", $client_id, $planner_id, $rating, $review_text);
        if ($stmt->execute()) {
            $success_message = 'Review submitted successfully!';
        } else {
            $success_message = 'Error submitting your review. Please try again later.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Review</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            color: #444;
            margin-bottom: 20px;
        }

        .notification-banner {
            background-color: #28a745;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            opacity: 1;
            transition: opacity 0.3s ease:
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            margin-bottom: 20px;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            font-size: 2em;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s;
        }

        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ff9800;
        }

        label {
            align-self: flex-start;
            margin: 10px 0 5px;
            font-weight: bold;
        }

        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 1em;
            box-sizing: border-box;
        }

        button {
            background-color: #ff9800;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #e68900;
        }

        .review-button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 15px;
            background-color: #007bff;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 1em;
            transition: background-color 0.3s;
        }

        .review-button:hover {
            background-color: #0056b3;
        }
    </style>
      <script>
        document.addEventListener('DOMContentLoaded', function () {
            const banner = document.querySelector('.notification-banner');
            if (banner) {
                // Hide the banner after 5 seconds
                setTimeout(() => {
                    banner.style.opacity = '0';
                    setTimeout(() => {
                        banner.style.display = 'none';
                    }, 300); // Wait for the fade-out transition to complete
                }, 3000); // Display for 5 seconds
            }
        });
    </script>
</head>
<body>

<div class="container">
    <h1>Submit Your Review</h1>

    <?php if ($success_message): ?>
        <div class="notification-banner"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <form action="submit_review.php?planner_id=<?php echo $planner_id; ?>" method="POST">
        <div class="star-rating">
            <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
            <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
            <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
            <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
            <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
        </div>

        <label for="review_text">Review:</label>
        <textarea id="review_text" name="review_text" rows="4" placeholder="Write your review here..." required></textarea>

        <button type="submit">Submit Review</button>
    </form>

    <a href="client_dashboard.php" class="review-button">Back to Dashboard</a>
</div>

</body>
</html>


</body>
</html>

<?php
$conn->close();
?>


