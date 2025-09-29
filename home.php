<?php include_once('header.php');?>
     <div class="container-fluid">
		<div class="row justify-content-md-center">
			<?php include_once('leftside_menu.php');?>
			<div class="col col-lg-8">
			<br/>
			<div class="card">
			<h4>Donor Details</h4>
			<hr/>
			<table id="donorTable" class="display" style="width:100%">
				<thead>
					<tr>
						<th>Donor Name</th>
						<th>PAN Number</th>
						<th>Aadhar Number</th>
						<th>Phone Number</th>
						<th>Address</th>
					</tr>
				</thead>
			</table>
			</div>
			
			</div>
		</div>
		<?php include_once('footer.php');?>

<script>
$(document).ready(function() {

table = $('#donorTable').DataTable( {

			columnDefs: [{
			"defaultContent": "-",
			targets: 1,
      		//render: DataTable.render.moment( 'Do MMM YYYY' )
		}],
        "processing": true,
            "ajax": "fetch_donor_details.php",

            "columns": [
                {data: 'donor_name', type: 'string'},
				{data: 'donor_pan_number'},
				{data: 'donor_aadhar_number'},
				{data: 'donor_mobile_number'},
                {data: 'donor_address'},
            ],
			
    } );
} );


function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
	return true;
	}

</script>
