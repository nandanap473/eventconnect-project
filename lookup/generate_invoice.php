<?php
require_once('../vendor/autoload.php'); // Assuming your 'generate_invoice.php' is in the 'lookup' folder
// Path to the TCPDF library (if you are using TCPDF)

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

// Fetch bill details from the database
if (isset($_GET['bill_id'])) {
    $bill_id = $_GET['bill_id'];

    $query = "SELECT b.*, e.event_name, bk.client_name
              FROM bills b
              JOIN bookings bk ON b.booking_id = bk.id
              JOIN events e ON bk.event_id = e.id
              WHERE b.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $bill_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $bill = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
} else {
    die("Bill ID not provided.");
}

// Check if the bill details were found
if (!$bill) {
    die("No bill found.");
}

// Create the PDF document
$pdf = new TCPDF();
$pdf->AddPage();

// Set document information
$pdf->SetTitle('Invoice');
$pdf->SetFont('helvetica', '', 12);

// Add logo
$pdf->Image('logo.png', 10, 10, 30, 30);  // You can replace this with your logo image

// Add the title
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Payment Invoice', 0, 1, 'C');

// Add bill details
$pdf->SetFont('helvetica', '', 12);
$pdf->Ln(10);

$pdf->Cell(100, 10, 'Event Name: ' . $bill['event_name']);
$pdf->Ln();
$pdf->Cell(100, 10, 'Client Name: ' . $bill['client_name']);
$pdf->Ln();
$pdf->Cell(100, 10, 'Base Amount: ₹' . number_format($bill['base_amount'], 2));
$pdf->Ln();
$pdf->Cell(100, 10, 'Amount per Attendee: ₹' . number_format($bill['per_attendee_amount'], 2));
$pdf->Ln();
$pdf->Cell(100, 10, 'Additional Requirements: ₹' . number_format($bill['additional_amount'], 2));
$pdf->Ln();
$pdf->Cell(100, 10, 'Total Amount: ₹' . number_format($bill['total_amount'], 2));

$pdf->Ln(10);
$pdf->Cell(0, 10, 'Payment Status: ' . ucfirst($bill['payment_status']), 0, 1, 'C');

// Footer
$pdf->Ln(15);
$pdf->Cell(0, 10, 'Thank you for choosing EventConnect!', 0, 1, 'C');

// Output PDF
$pdf->Output('invoice_' . $bill['id'] . '.pdf', 'D');  // 'D' for download, 'I' for inline viewing
exit;
?>
