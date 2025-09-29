<?php
session_start();
include_once('config.php');
$_SERVER['REQUEST_URI'];
$get_url_arr = explode('/',$_SERVER['REQUEST_URI']);
//print_r($get_url_arr);
$get_url_arr_count = 0;
$get_url_arr_count = count($get_url_arr);
$current_page = $get_url_arr[$get_url_arr_count-1];

$page_title = "Salafiya Campus";	

if($current_page == "index.php" || $current_page == "" ) { 
$page_title = 'home';
}
else if (strpos($current_page, 'operations.php') !== false) {
$page_title = 'operations';
}
else if (strpos($current_page, 'about_us.php') !== false) {
$page_title = "about us";
}
else
{
$page_title = "Salafiya Campus";	
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?php echo $page_title; ?></title>
	<link rel="stylesheet" type="text/css" href="Style.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"  crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"  crossorigin="anonymous"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://use.fontawesome.com/13a464eedc.js"></script>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

	<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.3.2/js/dataTables.buttons.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.3.2/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.3.2/js/buttons.print.min.js"></script>

	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.2/css/buttons.dataTables.min.css">

<style>
input.inputs {
	border: 1px solid #ccc;
	width: 25px;
	height: 25px;
	text-transform: uppercase;
	text-align: center;
	font-size: 14px;
	font-weight: bold;
}
</style>

<script>
function allowOnlyNumber(evt)
{
	evt = (evt) ? evt : window.event;
	var charCode = (evt.which) ? evt.which : evt.keyCode;
	if (charCode > 31 && (charCode < 48 || charCode > 57))
	{
		return false;
	}
	return true;
}

function allowOnlyAlphabets(evt)
{
	evt = (evt) ? evt : window.event;
	var charCode = (evt.which) ? evt.which : evt.keyCode;
	//alert(charCode);
	//if (charCode > 122 && (charCode < 97 || charCode > 122))
	if (charCode < 97 || charCode > 122)
	{
		return false;
	}
	return true;
}

</script>
</head>
<body>