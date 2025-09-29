<?php
include_once('config.php');

//db connection for datatable fetch 
$con = mysqli_connect($servername, $username, $password, $dbname) or die("Error " . mysqli_error($con));

//fetch records
$sql = "select fy.financial_year, fy.donation_amount, fy.donation_type, fy.donation_section, d.donor_name, d.donor_pan_number from donors as d INNER JOIN financial_years as fy ON fy.donor_id = d.donor_id";

//$sql = "select * from financial_years";
$result = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($result))
{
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