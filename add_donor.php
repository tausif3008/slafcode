<?php 
//include_once('header.php');
require('fpdf185/fpdf.php');
$pdf=new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(40,10,'Hello World!');
$pdf->Output();

?>
<!-- 

     <div class="container-fluid">
		<div class="row justify-content-md-center">
			<?php include_once('leftside_menu.php');?>
			<div class="col col-lg-8">
			<br/>
			<div class="card">
			<h4>Add Donor Details</h4>
			<hr/>
			
				<form class="login-form">
                    <div class="form-group">
                        <label for="exampleInputemail1" class="text-captialize">Opration number if any</label>
                        <input type="text" class="form-control" placeholder=""  />
                    </div>
                    <div class="form-group">
                        <label for="exampleInputpassword1" class="text-captialize">Messge text</label>
                        <textarea rows="14" cols="72"></textarea>                                 
                    </div>
                    <button type="submit" class="btn btn-update" >Send</button>
				</form>
				



			</div>
			
			</div>
		</div>
		<?php include_once('footer.php');?>

<script>


function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
	return true;
	}

</script> -->
