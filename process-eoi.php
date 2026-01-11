<?php
session_start();

if (!isset($_SESSION['manager_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once 'settings.php';

$conn = mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    die("Database connection failed");
}

$message = "";
$results = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    /* ================= LIST ALL ================= */
    if (isset($_POST['list_all'])) {

        $sort_field = $_POST['sort_field'] ?? "";
        $sort_order = $_POST['sort_order'] ?? "ASC";

        $allowed_fields = array(
            "EOInumber", "first_name", "last_name",
            "job_reference", "status"
        );

        $query = "SELECT * FROM eoi";

        if (in_array($sort_field, $allowed_fields)) {
            $query .= " ORDER BY $sort_field $sort_order";
        }

        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $results[] = $row;
            }
            $message = "Showing all records";
        } else {
            $message = "No records found";
        }
    }

    /* ================= SEARCH BY JOB ================= */
    if (isset($_POST['search_by_job'])) {
        $job_ref = trim($_POST['job_reference']);

        if ($job_ref != "") {
            $job_ref = mysqli_real_escape_string($conn, $job_ref);
            $query = "SELECT * FROM eoi WHERE job_reference='$job_ref'";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $results[] = $row;
                }
                $message = "Results for job reference: $job_ref";
            } else {
                $message = "No matching records";
            }
        } else {
            $message = "Enter a job reference";
        }
    }

    
    if (isset($_POST['search_by_name'])) {
        $first = trim($_POST['first_name']);
        $last  = trim($_POST['last_name']);

        if ($first != "" || $last != "") {
            $conditions = array();

            if ($first != "") {
                $first = mysqli_real_escape_string($conn, $first);
                $conditions[] = "first_name LIKE '%$first%'";
            }

            if ($last != "") {
                $last = mysqli_real_escape_string($conn, $last);
                $conditions[] = "last_name LIKE '%$last%'";
            }

            $query = "SELECT * FROM eoi WHERE " . implode(" AND ", $conditions);
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $results[] = $row;
                }
                $message = "Matching applicants found";
            } else {
                $message = "No matches found";
            }
        } else {
            $message = "Enter a first or last name";
        }
    }

    /* ================= UPDATE STATUS ================= */
    if (isset($_POST['update_status'])) {
        $eoi = trim($_POST['eoi_number']);
        $status = trim($_POST['new_status']);

        if ($eoi != "" && $status != "") {
            $eoi = mysqli_real_escape_string($conn, $eoi);
            $status = mysqli_real_escape_string($conn, $status);

            $query = "UPDATE eoi SET status='$status' WHERE EOInumber='$eoi'";
            mysqli_query($conn, $query);

            if (mysqli_affected_rows($conn) > 0) {
                $message = "Status updated";
            } else {
                $message = "EOI not found";
            }
        } else {
            $message = "Fill in all fields";
        }
    }

    /* ================= DELETE BY JOB ================= */
    if (isset($_POST['delete_by_job'])) {
        $job_ref = trim($_POST['delete_job_reference']);

        if ($job_ref != "") {
            $job_ref = mysqli_real_escape_string($conn, $job_ref);
            $query = "DELETE FROM eoi WHERE job_reference='$job_ref'";
            mysqli_query($conn, $query);

            $count = mysqli_affected_rows($conn);
            $message = "Deleted $count record(s)";
        } else {
            $message = "Enter job reference";
        }
    }
}

mysqli_close($conn);
?>
