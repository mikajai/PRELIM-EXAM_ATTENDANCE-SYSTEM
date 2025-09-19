<?php
session_start();

require_once '../classes/database.php';
require_once '../classes/attendance.php';
require_once '../classes/letter.php';

// logged in user in the system
$user_id = $_SESSION['user_id'];

// loaders
$databaseConn = new Database();
$pdo = $databaseConn->getConnection();

$attendance = new Attendance();
$student = $attendance->getStudentCourseYear($user_id);
$history = $attendance->getAttendanceList($user_id);

$letter = new Letter();
$student = $letter->getStudentCourseYear($user_id);
$course_id = $student['course_id'];
$year_level = $student['year_level'];



// handles submitting an attendance
if (isset($_POST['submit_attendance'])) {
    $message = $attendance->submittedAttendanceAlready($user_id);
}



///// EXCUSE LETTER MODULE /////

// Handle submitting an excuse letter
if (isset($_POST['submitExcuseBtn'])) {
    $letter_file_path = null;

    if (isset($_FILES['excuse_letter_file']) && $_FILES['excuse_letter_file']['error'] === 0) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            $uploadDir = '../uploads/';
        }

        $filename = basename($_FILES['excuse_letter_file']['name']);
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['excuse_letter_file']['tmp_name'], $targetPath)) {
            $letter_file_path = 'uploads/' . $filename;
        } else {
            $_SESSION['message'] = "Failed to upload the excuse letter.";
            $_SESSION['status'] = "400";
            header("Location: submit-excuse-letter.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "No file selected or there was an error with the file.";
        $_SESSION['status'] = "400";
        header("Location: submit-excuse-letter.php");
        exit();
    }

    // insert function to insert the data into the database
    if ($letter->insertExcuseLetter($user_id, $course_id, $year_level, $letter_file_path)) {
        $_SESSION['message'] = "Excuse letter submitted successfully!";
        $_SESSION['status'] = "200";
    } else {
        $_SESSION['message'] = "Failed to submit the excuse letter.";
        $_SESSION['status'] = "400";
    }

    header("Location: submit-excuse-letter.php");
    exit();
}
?>