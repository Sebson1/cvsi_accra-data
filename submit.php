<?php
// Prevent output before JSON
ob_start();
include('./config.php');

// Ensure no extra output is sent
header('Content-Type: application/json; charset=UTF-8');

$response = ['success' => false, 'message' => ''];

try {
    // Validate inputs
    $branch_name = isset($_POST['branch_name']) ? trim($_POST['branch_name']) : '';
    $date_of_service = isset($_POST['date_of_service']) ? trim($_POST['date_of_service']) : '';
    $service_type = isset($_POST['service_type']) ? trim($_POST['service_type']) : '';
    $adult_attendance = isset($_POST['adult_attendance']) ? (int)$_POST['adult_attendance'] : 0;
    $children_attendance = isset($_POST['children_attendance']) ? (int)$_POST['children_attendance'] : 0;
    $total_offering = isset($_POST['total_offering']) ? (float)$_POST['total_offering'] : 0;
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

    if (empty($branch_name) || empty($date_of_service) || empty($service_type)) {
        throw new Exception('Required fields (branch, date, or service type) are missing.');
    }

    if ($service_type !== 'no-service') {
        if ($adult_attendance < 0 || $children_attendance < 0 || $total_offering < 0) {
            throw new Exception('Attendance and offering values cannot be negative.');
        }
        if (!isset($_FILES['service_image']) || $_FILES['service_image']['error'] === UPLOAD_ERR_NO_FILE) {
            throw new Exception('Image upload is required for this service type.');
        }
    } else {
        if (empty($reason)) {
            throw new Exception('Reason is required when no service is selected.');
        }
        $adult_attendance = 0;
        $children_attendance = 0;
        $total_offering = 0;
    }

    // Handle image upload
    $image_path = '';
    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'Uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $image_name = uniqid() . '_' . basename($_FILES['service_image']['name']);
        $image_path = $upload_dir . $image_name;
        if (!move_uploaded_file($_FILES['service_image']['tmp_name'], $image_path)) {
            throw new Exception('Failed to upload image.');
        }
    }

    // Set location field
    $location = $reason ?: 'Service Held';

    // Prepare SQL statement - NOW INCLUDES ImagePath column
    $stmt = $conn->prepare("INSERT INTO members (branchName, `date`, TypeofService, AttendanceAdult, AttendanceChildren, TotalOfferings, Locations, ImagePath, CreatedAt) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    if (!$stmt) {
        throw new Exception('Failed to prepare SQL statement: ' . $conn->error);
    }

    // NOW we have 8 placeholders and 8 variables
    // s = string, i = integer, d = double
    $stmt->bind_param("sssiidss", $branch_name, $date_of_service, $service_type, $adult_attendance, $children_attendance, $total_offering, $location, $image_path);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Data submitted successfully.';
    } else {
        throw new Exception('Failed to save data to database: ' . $stmt->error);
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

// Clear output buffer and send JSON response
ob_end_clean();
echo json_encode($response);
exit;
?>