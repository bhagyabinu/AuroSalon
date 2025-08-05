<?php
header('Content-Type: application/json');
include 'includes/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$date = $data['date'] ?? null;
$services = $data['services'] ?? [];
$nails = $data['nails'] ?? 0;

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

function getAvailableSlots($conn, $date, $duration) {
    $open = strtotime("08:00");
    $close = strtotime("18:00");
    $available = [];

    for ($time = $open; $time + ($duration * 60) <= $close; $time += 1800) {
        $start = date("H:i:s", $time);
        $end = date("H:i:s", $time + ($duration * 60));

        $stmt = $conn->prepare("SELECT * FROM bookings WHERE date = ? AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?))");
        $stmt->bind_param("sssss", $date, $end, $start, $start, $end);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 0) {
            $available[] = date("H:i", $time);
        }
    }

    return $available;
}

if ($date && !empty($services)) {
    $duration = calculateTotalDuration($conn, $services, $nails);
    $slots = getAvailableSlots($conn, $date, $duration);
    echo json_encode($slots);
} else {
    echo json_encode([]);
}
