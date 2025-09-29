<?php
include_once('config.php');

// db connection for datatable fetch 
$con = mysqli_connect($servername, $username, $password, $dbname) or die("Error " . mysqli_error($con));

// fetch records
$sql = "select * from donors ORDER BY donor_id";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    
    $array[] = $row;
}

$dataset = array(
    "echo" => 1,
    "totalrecords" => count($array),
    "totaldisplayrecords" => count($array),
    "data" => $array
);

echo json_encode($dataset);
?>