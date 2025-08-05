<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Auro Salon</title>
  <link rel="stylesheet" href="assets/css/index.css" />
  <link rel="stylesheet" href="assets/css/footer.css" />
  <link rel="stylesheet" href="assets/css/booking.css" />
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>

  <link rel="stylesheet" href="header.css" />
  <link rel="stylesheet" href="footer.css" />
    <?php include 'includes/db.php'; ?>
  
</head>
<body>
 <header class="site-header">
  <div class="container">
    <img class="logo" src="assets/images/auro-logo.png"></img>
    
    <input type="checkbox" id="menu-toggle">
    <label for="menu-toggle" class="menu-icon">&#9776;</label>
    
    <nav class="nav">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#about">About</a></li>
        <li><a href="index.php#services">Services</a></li>
        <li><a href="index.php#pricing">Pricing</a></li>
        <li><a href="index.php#contact">Contact</a></li>
        <li><a href="booking.php" class="btn-book">Book Now</a></li>
      </ul>
    </nav>
  </div>
</header>


<?php
include 'includes/db.php';

function getServices($conn) {
    $services = [];
    $result = $conn->query("SELECT * FROM services");
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
    return $services;
}

function calculateTotalDuration($conn, $selectedServices, $nailCount) {
    $totalDuration = 0;

    if (!empty($selectedServices)) {
        $ids = implode(",", array_map('intval', $selectedServices));
        $query = "SELECT * FROM services WHERE id IN ($ids)";
        $result = $conn->query($query);
        while ($row = $result->fetch_assoc()) {
            if ($row['service_name'] === "Nail Art (per nail)") {
                $totalDuration += 10 + (5 * intval($nailCount));
            } else {
                $totalDuration += $row['duration_minutes'];
            }
        }
    }

    return $totalDuration;
}

function isSlotAvailable($conn, $date, $start, $end) {
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE date = ? AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?))");
    $stmt->bind_param("sssss", $date, $end, $start, $start, $end);
    $stmt->execute();
    $result = $stmt->get_result();
    return ($result->num_rows === 0);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST["customer_name"] ?? '';
    $email  = $_POST["customer_email"] ?? '';
    $phone  = $_POST["customer_phone"] ?? '';
    $date   = $_POST["date"];
    $time   = $_POST["start_time"];
    $nails  = intval($_POST["nail_count"] ?? 0);
    $notes  = $_POST["notes"] ?? '';
    $services = $_POST["services"] ?? [];

    $duration = calculateTotalDuration($conn, $services, $nails);
    $start = $time;
    $end = date("H:i:s", strtotime("+$duration minutes", strtotime($start)));

    if (isSlotAvailable($conn, $date, $start, $end)) {
        $stmt = $conn->prepare("INSERT INTO bookings (customer_name, customer_email, customer_phone, date, start_time, end_time, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $email, $phone, $date, $start, $end, $notes);
        if ($stmt->execute()) {
            $success = "Booking confirmed from $start to $end on $date.";
        } else {
            $error = "Failed to book. Try again.";
        }
    } else {
        $error = "Selected time slot is unavailable. Please choose a different time.";
    }
}

$servicesList = getServices($conn);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
</head>
<body>
<h2>Salon Booking</h2>

<?php if (isset($success)) : ?>
  <div class="booking-note success-message">
    <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
    <?php echo htmlspecialchars($success); ?>
  </div>
<?php endif; ?>

<?php if (isset($error)) : ?>
  <div class="booking-note error-message">
    <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>



<!-- Booking Form -->
 <div class="booking-note">
  <strong>Note:</strong> Every booking has a booking fee of 200 LKR.
  <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
</div>
<form id="booking-form" method="POST" action="booking.php">
  <input type="text" name="customer_name" placeholder="Your Name" required>
  <input type="email" name="customer_email" placeholder="Your Email">
  <input type="text" name="customer_phone" placeholder="Your Phone" required>

  <label>Select Services:</label><br>
  <?php
  include 'includes/db.php';
  $res = $conn->query("SELECT * FROM services");
  while ($row = $res->fetch_assoc()) {
      echo '<label><input type="checkbox" name="services[]" value="' . $row['id'] . '"> ' . $row['service_name'] . '</label><br>';
  }
  ?>

  <div id="nail-art-section" style="display:none;">
    <label>Number of Nails for Nail Art:</label>
    <input type="number" name="nails" id="nail-count" value="1" min="1" max="10">
  </div>

  <label>Select Date:</label>
  <input type="date" name="date" id="date-picker" required>

  <label>Available Time Slots:</label>
 <select name="start_time" id="time-slots" required>
  <option value="" disabled selected>-- Select Time --</option>
</select>
  </select>

  <button type="submit">Book Appointment</button>
</form>


    <script>

      document.addEventListener('DOMContentLoaded', function () {
  const dateInput = document.getElementById('date-picker');

  // Set min date to tomorrow
  const today = new Date();
  const tomorrow = new Date(today);
  tomorrow.setDate(today.getDate() + 1);
  const yyyy = tomorrow.getFullYear();
  const mm = String(tomorrow.getMonth() + 1).padStart(2, '0');
  const dd = String(tomorrow.getDate()).padStart(2, '0');
  const minDate = `${yyyy}-${mm}-${dd}`;

  dateInput.setAttribute('min', minDate);

});

document.addEventListener('DOMContentLoaded', function () {
  const serviceCheckboxes = document.querySelectorAll('input[name="services[]"]');
  const dateInput = document.getElementById('date-picker');
  const timeSlotSelect = document.getElementById('time-slots');
  const nailArtSection = document.getElementById('nail-art-section');

  function getSelectedServices() {
    return Array.from(serviceCheckboxes)
      .filter(chk => chk.checked)
      .map(chk => chk.value);
  }

  function updateTimeSlots() {
    const date = dateInput.value;
    const services = getSelectedServices();
    const nails = document.getElementById('nail-count')?.value || 0;

    if (!date || services.length === 0) return;

    fetch('get_slots.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ date, services, nails })
    })
    .then(response => response.json())
    .then(slots => {
      timeSlotSelect.innerHTML = '';
      if (slots.length === 0) {
        timeSlotSelect.innerHTML = '<option value="">No slots available</option>';
      } else {
        slots.forEach(slot => {
          const opt = document.createElement('option');
          opt.value = slot;
          opt.textContent = slot;
          timeSlotSelect.appendChild(opt);
        });
      }
    });
  }

  // Trigger Nail Art field
  serviceCheckboxes.forEach(chk => {
    chk.addEventListener('change', () => {
      const nailArtSelected = Array.from(serviceCheckboxes).some(c => c.nextSibling.textContent.includes("Nail Art"));
      nailArtSection.style.display = nailArtSelected ? 'block' : 'none';
      updateTimeSlots();
    });
  });

  dateInput.addEventListener('change', updateTimeSlots);
  document.getElementById('nail-count').addEventListener('input', updateTimeSlots);
});
</script>



</body>
</html>
