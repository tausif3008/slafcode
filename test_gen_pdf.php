<?php include_once('header.php');?>
     <div class="container-fluid">
		<div class="row justify-content-md-center">
			<?php include_once('leftside_menu.php');?>
			<div class="col col-lg-8">
			<br/>
			<div class="card">
			<h4>FORM NO. 10BE</h4>
			<hr/>

<form action="submit_form_print_pdf.php" method="POST">

<button id="pdfButton"><b>Click here to Generate PDF</b></button>
<div class="card" id="generatePDF">
<table border=1  style="border-collapse: collapse; border: 0px solid black;">
<tr>
  <td colspan="2"><p>(See rule 18AB) Certificate of donation under clause (ix) of sub-section (5) of section 80G and under clause (ii) to sub-section (1A) of section 35 of the Income-tax Act,1961 Donee</p></td>
</tr>
<tr>
  <td colspan="2"><hr></td>
</tr>
<tr>
  <td colspan="2"><h4>Reporting Person Information</h4></td>
</tr>
<tr>
  <td><label for="reporting_person_pan">PAN of the reporting person:</label><hr></td>
  <td>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="A" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="A" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="U" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="T" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="S" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="3" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="2" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="9" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="9" disabled>
      <input type="text" id="pan" class="pan-input" maxlength="1" value="P" disabled>
  </td><hr>
</tr>
<tr>
  <td><label for="reporting_person_name">Name of the reporting person:</label><hr></td>
  <td><b>Salafiya Education & Welfare Trust</b><hr></td>
</tr>
<tr>
  <td><label for="reporting_person_address">Address of the reporting person:</label><hr></td>
  <td>365, Begum Peth, Solapur Maharashtra - 413001<hr></td>
</tr>
<tr>
  <td width=50%><label for="approval_order_number">Order number granting approval under section 80G or 
    <br>Notification number under section 35(Unique Registration Number):</label><hr></td>
  <td><br><b>AAUTS3299PE20221</b><hr></td>
</tr>
<tr>
  <td><label for="approval_date">Date of approval/Notification:</label></td>
  <td><input type="date" name="approval_date" id="approval_date" required></td>
</tr>
<tr>
  <td colspan="2"><hr></td>
</tr>
<tr>
  <td colspan="2"><h4>Donor and Donations</h4></td>
</tr>
<tr>
  <td><label for="unique_id_number">Unique Identification Number:</label></td>
  <td>
    <div class="row">
        <div class="col-sm-2">PAN</div>
        <div class="col-sm-10">
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">Aadhar</div>
        <div class="col-sm-10">
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">Mobile</div>
        <div class="col-sm-10">
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
            <input type="text" id="pan" class="pan-input" maxlength="1" value="" >
        </div>
    </div>
    <br>

  </td>
</tr>
<tr>
  <td><label for="donor_name">Name of Donor:</label></td>
  <td><input type="text" name="donor_name" id="donor_name" class="form-control" required></td>
</tr>
<tr>
  <td><label for="donor_address">Address of Donor:</label></td>
  <td><br/><textarea name="donor_address" id="donor_address" rows="4" cols="50" required></textarea></td>
</tr>
<tr>
  <td><br/><label for="donation_amount">Amount of donation received:</label></td>
  <td><input type="number" name="donation_amount" id="donation_amount" required></td>
</tr>
<tr>
  <td><label for="financial_year">Financial year in which such donation was received:</label></td>
  <td><input type="date" name="financial_date" id="financial_date" required></td>
</tr>

<tr>
  <td><label for="donation_type">Type of doanation</label></td>
  <td>
      Corpus <input type="checkbox" name="donation_type" id="donation_type" value="Corpus">
      Specific grants <input type="checkbox" name="donation_type" id="donation_type" value="Specific grants">
      Others <input type="checkbox" name="donation_type" id="donation_type" value="others">
      <br/>
  </td>
</tr>

<tr>
  <td><label for="financial_year">Selection under which donation is eligible for deduction</label></td>
  <td>
      Section 80G(5)(vi)c<input type="checkbox" name="donation_type" id="donation_type" value="Section 80G(5)(vi)c">
      Section 35(1)(ii) <input type="checkbox" name="donation_type" id="donation_type" value="Section 35(1)(ii)">
      Section 35(1)(iia) <input type="checkbox" name="donation_type" id="donation_type" value="Section 35(1)(iia)">
      Section 35(1)(iii) <input type="checkbox" name="donation_type" id="donation_type" value="Section 35(1)(iii)">
      <br/>
  </td>
</tr>

</table>
</div>
<hr>

<p>Note:</p>


<input type="submit" value="Submit">
</form>


			</div>
			
			</div>
		</div>
        <script>
      var button = document.getElementById("pdfButton");
      var makepdf = document.getElementById("generatePDF");
      button.addEventListener("click", function () {
         var mywindow = window.open("", "PRINT", "height=600,width=600");
         mywindow.document.write(makepdf.innerHTML);
         mywindow.document.close();
         mywindow.focus();
         mywindow.print();
         return true;
      });
   </script>

		<?php include_once('footer.php');?>



        


   <style>
      /* .container {
         position: fixed;
         top: 20%;
         left: 28%;
         border-radius: 7px;
      }
      .card {
         box-sizing: content-box;
         width: 300px;
         height: 400px;
         padding: 30px;
         border: 1px solid black;
         font-style: sans-serif;
         background-color: #f0f0f0;
      }
      h2 {
         text-align: center;
         color: #24650b;
      } */
   </style>

