<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: apply.php");
    exit();
}

require_once 'settings.php';

if (!isset($conn) || !$conn) {
    die("Database connection failed.");
}

$errors = array();

function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

/* ================= VALIDATION (UNCHANGED) ================= */

$job_ref = sanitize_input($_POST["ref"] ?? "");
$firstname = sanitize_input($_POST["firstname"] ?? "");
$lastname = sanitize_input($_POST["lastname"] ?? "");
$dob = sanitize_input($_POST["dob"] ?? "");
$gender = sanitize_input($_POST["gender"] ?? "");
$unit_number = sanitize_input($_POST["unitnumber"] ?? "");
$building_number = sanitize_input($_POST["buildingnumber"] ?? "");
$street_address = sanitize_input($_POST["streetname"] ?? "");
$zone = sanitize_input($_POST["zone"] ?? "");
$city = sanitize_input($_POST["city"] ?? "");
$email = sanitize_input($_POST["email"] ?? "");
$phone = sanitize_input($_POST["phone"] ?? "");

$skill1 = $_POST["skill1"] ?? NULL;
$skill2 = $_POST["skill2"] ?? NULL;
$skill3 = $_POST["skill3"] ?? NULL;
$skill4 = $_POST["skill4"] ?? NULL;
$other_skills = sanitize_input($_POST["otherskills"] ?? "");

/* ================= ERROR CHECK ================= */

if (!empty($errors)) {
    header("Location: apply.php");
    exit();
}

/* ================= TABLE CREATION ================= */

$create_table_sql = "
CREATE TABLE IF NOT EXISTS eoi (
    EOInumber INT AUTO_INCREMENT PRIMARY KEY,
    job_reference VARCHAR(50),
    first_name VARCHAR(20),
    last_name VARCHAR(20),
    street_address VARCHAR(100),
    suburb_town VARCHAR(40),
    state VARCHAR(10),
    postcode VARCHAR(10),
    email VARCHAR(255),
    phone VARCHAR(12),
    skill1 VARCHAR(50),
    skill2 VARCHAR(50),
    skill3 VARCHAR(50),
    skill4 VARCHAR(50),
    other_skills TEXT,
    status VARCHAR(10) DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $create_table_sql);

/* ================= PREPARE DATA ================= */

$full_street_address = $unit_number . "/" . $building_number . " " . $street_address;

/* Escape data for SQL */
$job_ref = mysqli_real_escape_string($conn, $job_ref);
$firstname = mysqli_real_escape_string($conn, $firstname);
$lastname = mysqli_real_escape_string($conn, $lastname);
$full_street_address = mysqli_real_escape_string($conn, $full_street_address);
$city = mysqli_real_escape_string($conn, $city);
$zone = mysqli_real_escape_string($conn, $zone);
$email = mysqli_real_escape_string($conn, $email);
$phone = mysqli_real_escape_string($conn, $phone);
$skill1 = mysqli_real_escape_string($conn, $skill1);
$skill2 = mysqli_real_escape_string($conn, $skill2);
$skill3 = mysqli_real_escape_string($conn, $skill3);
$skill4 = mysqli_real_escape_string($conn, $skill4);
$other_skills = mysqli_real_escape_string($conn, $other_skills);

/* ================= SIMPLE SQL INSERT ================= */

$insert_sql = "
INSERT INTO eoi (
    job_reference, first_name, last_name,
    street_address, suburb_town, state, postcode,
    email, phone,
    skill1, skill2, skill3, skill4, other_skills, status
) VALUES (
    '$job_ref', '$firstname', '$lastname',
    '$full_street_address', '$city', '$zone', '$zone',
    '$email', '$phone',
    '$skill1', '$skill2', '$skill3', '$skill4',
    '$other_skills', 'New'
)";

if (mysqli_query($conn, $insert_sql)) {
    $eoi_number = mysqli_insert_id($conn);
    echo "<h1>Application Submitted</h1>";
    echo "<p>Your EOI Number is <strong>$eoi_number</strong></p>";
    echo "<a href='index.php'>Return Home</a>";
} else {
    echo "Database Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
