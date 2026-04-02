<?php
include "../config/db.php";

$date = $_GET['date'] ?? null;
if (!$con) {
    echo json_encode([]);
    exit;
}
$date = $_GET['date'] ?? '';

if ($date == '') {
    echo json_encode([]);
    exit;
}

// Step 1: All possible slots
$all_slots = ["09:00 AM","10:00 AM","10:30 AM","11:30 AM","12:30 PM","01:00 PM","02:00 PM","03:30 PM","04:00 PM","04:30 PM","05:00 PM","06:00 PM"];

// Step 2: Get booked slots
$result = pg_query_params(
  $con,
  "SELECT appoint_time FROM appointments 
   WHERE appoint_date = $1 
   AND status='booked'",
  [$date]
);

$bookedslots = [];
while ($row = pg_fetch_assoc($result)) {
    $bookedslots[] = $row['appoint_time'];
}

// Step 3: Remove booked slots
$available = array_diff($all_slots, $bookedslots);

// Step 4: Send result
echo json_encode(array_values($available));
?>