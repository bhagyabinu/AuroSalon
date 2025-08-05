<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

session_start();
if (!isset($_SESSION['receipt'])) {
    echo "No receipt data found.";
    exit;
}

$data = $_SESSION['receipt'];
$serviceList = implode(', ', $data['services']);
$nailInfo = $data['nails'] > 0 ? "<p><strong>Nail Art:</strong> {$data['nails']} nails</p>" : "";

// HTML content for the PDF
$html = "
<style>
  body { font-family: Arial, sans-serif; padding: 20px; }
  h2 { text-align: center; }
  .receipt-box { border: 1px solid #ccc; padding: 20px; }
  p { margin: 5px 0; }
</style>
<div class='receipt-box'>
  <h2>Salon Booking Receipt</h2>
  <p><strong>Booking ID:</strong> {$data['booking_id']}</p>
  <p><strong>Name:</strong> {$data['name']}</p>
  <p><strong>Email:</strong> {$data['email']}</p>
  <p><strong>Phone:</strong> {$data['phone']}</p>
  <p><strong>Date:</strong> {$data['date']}</p>
  <p><strong>Time:</strong> {$data['time']}</p>
  
  $nailInfo

  <p style='margin-top: 20px;'>Thank you for your booking!</p>
</div>
";

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A5', 'portrait');
$dompdf->render();
$dompdf->stream("booking_receipt_{$data['booking_id']}.pdf", ["Attachment" => false]);

// Optional: clear session data after printing
unset($_SESSION['receipt']);
