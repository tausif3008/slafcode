<?php include_once('header.php');?>
     <div class="container-fluid">
		<div class="row justify-content-md-center">
			<?php include_once('leftside_menu.php');?>
			<div class="col col-lg-8">
			<br/>
			<div class="card">
			<h4>Donor Financial Year Details</h4>
			<hr/>
			<table id="donorTable" class="display" style="width:100%">
				<thead>
					<tr>
						<th>Donor Name</th>
						<th>PAN Number</th>
                        <th>Financial Year</th>
						<th>Donation Amount</th>
						<th>Donation Type</th>
						<th>Donation Section</th>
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
            "ajax": "fetch_financial_details.php",

            "columns": [
                {data: 'donor_name', type: 'string'},
                {data: 'donor_pan_number'},
				{data: 'financial_year'},
				{data: 'donation_amount'},
				{data: 'donation_type'},
                {data: 'donation_section'},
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
