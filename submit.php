<?php include('./config.php');

// Collect form data safely
$branchName        = $_POST['branch_name'];
$dateOfService     = $_POST['date_of_service'];
$serviceType       = $_POST['service_type'];
$adultAttendance   = $_POST['adult_attendance'];
$childrenAttendance= $_POST['children_attendance'];
$totalAttendance   = $_POST['total_attendance'];
$totalOffering     = $_POST['total_offering'];
$reason            = isset($_POST['reason']) ? $_POST['reason'] : null;

// Handle image upload
$imagePath = null;
if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0) {
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $imagePath = $uploadDir . basename($_FILES['service_image']['name']);
    move_uploaded_file($_FILES['service_image']['tmp_name'], $imagePath);
}

// Insert query
$stmt = $conn->prepare("INSERT INTO members 
    (branchName, `date`, TypeofService, AttendanceAdult, AttendanceChildren, Locations, TotalOfferings, CreatedAt) 
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");

$location = $reason ?? "Service Held"; 

// 7 parameters = s (string), s (string), s (string), i (int), i (int), s (string), d (decimal/float)
$stmt->bind_param("sssiisd", 
    $branchName, 
    $dateOfService, 
    $serviceType, 
    $adultAttendance, 
    $childrenAttendance, 
    $location, 
    $totalOffering
);


if ($stmt->execute()) {
    echo "✅ Data saved successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
