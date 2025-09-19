<?php
session_start();

// Check if the event planner is logged in
if (!isset($_SESSION['event_planner_id'])) {
    echo "<p>Unauthorized. Please log in as an event planner.</p>";
    exit();
}

$event_planner_id = $_SESSION['event_planner_id'];
include 'db.php';
header('Content-Type: text/html');

// Fetch events
if (isset($_POST['view_events'])) {
    try {
        $stmt = $pdo->prepare("SELECT e.id, e.event_name, e.budget_range, l.location 
                               FROM events e 
                               LEFT JOIN event_locations l ON e.id = l.event_id 
                               WHERE e.event_planner_id = ?");
        $stmt->execute([$event_planner_id]);
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo '<link rel="stylesheet" type="text/css" href="style.css">';

        if ($events && count($events) > 0) {
            $events_by_id = [];
            foreach ($events as $event) {
                $events_by_id[$event['id']]['event_name'] = $event['event_name'];
                $events_by_id[$event['id']]['budget_range'] = $event['budget_range'];
                $events_by_id[$event['id']]['locations'][] = $event['location'];
            }

            echo "<h2>Your Events:</h2>";
            echo "<table border='1'>
                    <tr>
                        <th>Event Name</th>
                        <th>Budget Range</th>
                        <th>Locations</th>
                        <th>Actions</th>
                    </tr>";

            foreach ($events_by_id as $event_id => $event_data) {
                $locations = isset($event_data['locations']) && !empty($event_data['locations'])
                    ? implode(', ', $event_data['locations'])
                    : 'No locations available';
                $event_name = htmlspecialchars($event_data['event_name'] ?? 'N/A');
                $budget_range = htmlspecialchars($event_data['budget_range'] ?? 'N/A');

                echo "<tr data-event-id='" . $event_id . "'>
    <td class='editable' data-column='event_name'>" . $event_name . "</td>
    <td class='editable' data-column='budget_range'>" . $budget_range . "</td>
    <td class='editable' data-column='locations'>
        <span class='locations-text'>" . htmlspecialchars($locations) . "</span>
        <div class='locations-container' style='display:none;'></div> <!-- Hidden by default -->
    </td>
    <td class='action-buttons'>
        <button class='edit-btn' onclick='enableEditing(this)'>Edit</button>
        <button class='save-btn' style='display:none;' onclick='saveEdit($event_id, this)'>Save</button>
        <button class='cancel-btn' style='display:none;' onclick='cancelEdit(this)'>Cancel</button>
        <button onclick='deleteEvent($event_id)'>Delete</button>
    </td>
</tr>
";
            }
            echo "</table>";
        } else {
            echo "<p>No events found.</p>";
        }
    } catch (PDOException $e) {
        echo "<p>Database error: " . $e->getMessage() . "</p>";
    }
}

// Update event inline
// Update event inline
if (isset($_POST['update_event_inline'])) {
    $event_id = $_POST['event_id'];
    $updated_data = json_decode($_POST['updated_data'], true);

    $allowed_columns = ['event_name', 'budget_range'];
    $update_query = [];
    $params = [];

    // Process updated columns (event_name, budget_range)
    foreach ($updated_data as $column => $new_value) {
        if (in_array($column, $allowed_columns)) {
            $update_query[] = "$column = ?";
            $params[] = htmlspecialchars($new_value);
        }
    }

    // Get event ID and event planner ID
    $params[] = $event_id;
    $params[] = $event_planner_id;

    if ($update_query) {
        $update_sql = "UPDATE events SET " . implode(", ", $update_query) . " WHERE id = ? AND event_planner_id = ?";
        try {
            $stmt = $pdo->prepare($update_sql);
            if ($stmt->execute($params)) {
                // Process locations if provided
                if (isset($updated_data['location']) && is_array($updated_data['location'])) {
                    // Delete existing locations
                    $delete_locations_sql = "DELETE FROM event_locations WHERE event_id = ?";
                    $pdo->prepare($delete_locations_sql)->execute([$event_id]);

                    // Insert new locations (including added ones)
                    $insert_location_sql = "INSERT INTO event_locations (event_id, location) VALUES (?, ?)";
                    $stmt = $pdo->prepare($insert_location_sql);
                    foreach ($updated_data['location'] as $location) {
                        $stmt->execute([$event_id, htmlspecialchars($location)]);
                    }
                }
                echo json_encode(["success" => true, "message" => "Event updated successfully!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Failed to update event."]);
            }
        } catch (PDOException $e) {
            echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
        }
    }
    exit;
}

// Delete event
if (isset($_POST['delete_event'])) {
    $event_id = $_POST['event_id'];
    try {
        $delete_locations_sql = "DELETE FROM event_locations WHERE event_id = ?";
        $pdo->prepare($delete_locations_sql)->execute([$event_id]);

        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ? AND event_planner_id = ?");
        if ($stmt->execute([$event_id, $event_planner_id])) {
            echo json_encode(["success" => true, "message" => "Event and related locations deleted successfully!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to delete event."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        #message {
            display: none;
            color: white;
            background-color: #28a745;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            position: fixed;
            width: 100%;
            top: 10px;
            right: 10px;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        #message.show {
            display: block;
            opacity: 1;
        }
        .editable { cursor: pointer; }
        .edit-row { outline: 1px solid #007bff; }
        .action-buttons { display: flex; gap: 5px; }
        .locations-container div {
    margin-bottom: 10px; /* Adds space between input fields */
}

.locations-container button {
    margin-top: 10px; /* Adds space above the 'Add Location' button */
}

    </style>
</head>
<body>

<div id="message"></div>

<script>
    function showMessage(message, isSuccess = true) {
        const messageDiv = document.getElementById('message');
        messageDiv.innerHTML = message;
        messageDiv.style.backgroundColor = isSuccess ? '#28a745' : '#dc3545';
        messageDiv.classList.add('show');
        setTimeout(() => messageDiv.classList.remove('show'), 3000);
    }

    function enableEditing(button) {
    const row = button.closest('tr');
    const locationsText = row.querySelector('.locations-text');
    const locationsContainer = row.querySelector('.locations-container');

    // If editing is already enabled, exit to prevent multiple edit modes
    if (row.classList.contains('edit-row')) {
        return;
    }

    locationsText.dataset.original = locationsText.innerText;
    

    // Split existing locations into individual inputs
    const locations = locationsText.innerText.split(', ').filter(location => location.trim() !== '');
    locationsContainer.innerHTML = ''; // Clear previous location inputs

    // Create an input field for each existing location
    locations.forEach(location => {
        const inputWrapper = document.createElement('div'); // Wrapper for each input
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'location[]';
        input.value = location;
        inputWrapper.appendChild(input);
        locationsContainer.appendChild(inputWrapper);
    });

    // Add a new input field above the "Add Location" button
    const addLocationButton = document.createElement('button');
    addLocationButton.type = 'button';
    addLocationButton.textContent = 'Add Location';
    addLocationButton.addEventListener('click', () => {
        const inputWrapper = document.createElement('div'); // Wrapper for each new input
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'location[]'; // Name for backend processing
        inputWrapper.appendChild(input);
        locationsContainer.insertBefore(inputWrapper, addLocationButton); // Insert above the button
    });

    locationsContainer.appendChild(addLocationButton);

    // Toggle visibility of locations and inputs
    locationsText.style.display = 'none';
    locationsContainer.style.display = 'block';

    row.classList.add('edit-row');
    row.querySelectorAll('.editable').forEach(cell => {
        cell.setAttribute('contenteditable', 'true');
        cell.dataset.original = cell.innerText;
    });

    // Show save and cancel buttons, hide edit button
    button.style.display = 'none';
    row.querySelector('.save-btn').style.display = 'inline';
    row.querySelector('.cancel-btn').style.display = 'inline';
}

function cancelEdit(button) {
    const row = button.closest('tr');
    const locationsText = row.querySelector('.locations-text');
    const locationsContainer = row.querySelector('.locations-container');

    // Revert the text content of each editable cell
    row.querySelectorAll('.editable').forEach(cell => {
        cell.innerText = cell.dataset.original; // Restore original content
        cell.removeAttribute('contenteditable'); // Disable contenteditable
    });

    // Show the original locations text and hide the location input
    if (locationsText) {
        // Revert the location text to its original value
        locationsText.style.display = 'inline'; // Show the text element
        if (locationsText.dataset.original) {
            locationsText.innerText = locationsText.dataset.original; // Revert to original location text
        } else {
            locationsText.innerText = locationsText.dataset.original; // Default text in case no original is set
        }
    }

    if (locationsContainer) {
        locationsContainer.style.display = 'none'; // Hide input fields
        locationsContainer.innerHTML = ''; // Clear any input fields
    }

    // Reset the row's editing state
    row.classList.remove('edit-row');

    // Show the "Edit" button and hide "Save" and "Cancel" buttons
    row.querySelector('.edit-btn').style.display = 'inline';
    row.querySelector('.save-btn').style.display = 'none';
    row.querySelector('.cancel-btn').style.display = 'none';
}


function saveEdit(eventId, button) {
    const row = button.closest('tr');
    const updatedData = {};

    // Collect updated data from the editable cells
    row.querySelectorAll('.editable').forEach(cell => {
        updatedData[cell.dataset.column] = cell.innerText.trim();
    });

    // Collect all location input values from the .locations-container
    const locationsContainer = row.querySelector('.locations-container');
    const locationInputs = locationsContainer.querySelectorAll('input[name="location[]"]');
    const locations = Array.from(locationInputs).map(input => input.value);

    updatedData['location'] = locations;

    // Convert the updatedData object to a JSON string
    const formData = new FormData();
    formData.append('event_id', eventId);
    formData.append('update_event_inline', 'true');
    formData.append('updated_data', JSON.stringify(updatedData));

    // Send the data using fetch
    fetch('', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        showMessage(data.message, data.success);

        if (data.success) {
            // Update locations text with the new values immediately
            const locationsText = row.querySelector('.locations-text');
            locationsText.innerText = updatedData['location'].join(', ');
            locationsText.style.display = 'inline'; // Ensure the text is shown
            locationsContainer.style.display = 'none';

            // Disable editing and revert buttons to the original state
            row.querySelectorAll('.editable').forEach(cell => {
                cell.dataset.original = cell.innerText;
                cell.removeAttribute('contenteditable');
            });

            cancelEdit(button); // Revert the buttons and row state
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage("An error occurred while updating the event.", false);
    });
}


    function deleteEvent(eventId) {
        if (confirm("Are you sure you want to delete this event?")) {
            const formData = new FormData();
            formData.append('event_id', eventId);
            formData.append('delete_event', true);

            fetch('', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    showMessage(data.message, data.success);
                    if (data.success) {
                        document.querySelector(`tr[data-event-id='${eventId}']`).remove();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showMessage("An error occurred while deleting the event.", false);
                });
        }
    }
</script>
</body>
</html>
