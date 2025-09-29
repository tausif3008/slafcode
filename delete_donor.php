<?php
include_once('header.php'); // make sure you have your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['panNumber'])) {
    $panNumber = $_POST['panNumber'];

    // SQL to delete the record
    $sql = "DELETE FROM donors WHERE donor_pan_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $panNumber);

    if ($stmt->execute()) {
        echo "Donor Deleted Successfully";
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
