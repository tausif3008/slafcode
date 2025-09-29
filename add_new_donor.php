<?php include_once('header.php');?>
<div class="container-fluid">
<div class="row justify-content-md-center">
<?php include_once('leftside_menu.php');?>
<div class="col col-lg-8">
<br/>
<div class="card">
<style>
/* Default stylesheet */
/* Define your regular CSS styles here */

/* Print-specific stylesheet */
@media print {
.no-print {
    display: none;
}
}
/* Print-specific stylesheet */
@media print {
/* Hide default headers and footers */
@page {
    size: auto;
    margin: 0mm;
}
}

input[type="radio"] {
  -webkit-appearance: checkbox;
  -moz-appearance: checkbox;
  appearance: checkbox;
}
</style>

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

<h4 style="text-align:center;">FORM NO. 10BE</h4>
<h5 style="text-align:center;">(See rule 18AB)</h5>

<p><b> Certificate of donation under clause (ix) of sub-section (5) of section 80G and under clause (ii) to sub-section (1A) of section 35 of the Income-tax Act,1961</b></p>

<form action="submit_form_print_pdf.php" method="POST">
<table border=1 id="tableDiv"  style="border-collapse: collapse; border: 0px solid black;">
<!-- <tr><h4>FORM NO. 10BE</h4></tr>
<tr>
  <td colspan="2"><p>(See rule 18AB) Certificate of donation under clause (ix) of sub-section (5) of section 80G and under clause (ii) to sub-section (1A) of section 35 of the Income-tax Act,1961 Donee</p></td>
</tr>
<tr>
  <td colspan="2"><hr></td>
</tr> -->
<tr>
  <td colspan="2"><h4>Donee</h4></td>
</tr>
<tr>
  <td><label for="reporting_person_pan">PAN of the reporting person:</label><hr></td>
  <td>
      <input type="text" id="pan" class="inputs" maxlength="1" value="A" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="A" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="U" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="T" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="S" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="3" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="2" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="9" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="9" disabled>
      <input type="text" id="pan" class="inputs" maxlength="1" value="P" disabled>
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
  <td title="08 Dec 2022">08-12-2022</td>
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
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="1" onkeypress="return allowOnlyAlphabets(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="2" onkeypress="return allowOnlyAlphabets(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="3" onkeypress="return allowOnlyAlphabets(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="4" onkeypress="return allowOnlyAlphabets(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="5" onkeypress="return allowOnlyAlphabets(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="6" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="7" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="8" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="9" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="" tabeindex="10" onkeypress="return allowOnlyAlphabets(event)" required>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">Aadhar</div>
        <div class="col-sm-10">
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="" onkeypress="return allowOnlyNumber(event)" required>
            <input type="hidden" id="hidden_aadhar" class="inputs" maxlength="15" value="" >
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">Mobile</div>
        <div class="col-sm-10">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
            <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="" required onkeypress="return allowOnlyNumber(event)">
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
  <td>
      <!-- <input type="date" name="financial_date" id="financial_date" required> -->
      <select name="financial_date" id="financial_date" required>
        <option>2022-2023</option>
        <option>2023-2024</option>
        <option>2024-2025</option>
      </select>
  </td>
</tr>

<tr>
  <td><label for="donation_type">Type of donation</label></td>
  <td>
      Corpus <input type="radio" name="donation_type" id="donation_type" value="Corpus">
      Specific grants <input type="radio" name="donation_type" id="donation_type" value="Specific grants">
      Others <input type="radio" name="donation_type" id="donation_type" value="others" required>
      <br/>
  </td>
</tr>

<tr>
  <td><label for="financial_year">Selection under which donation is eligible for deduction</label></td>
  <td>
      Section 80G(5)(vi)c<input type="radio" name="section_under" id="section_under" value="Section 80G(5)(vi)c" required>
      Section 35(1)(ii) <input type="radio" name="section_under" id="section_under" value="Section 35(1)(ii)">
      Section 35(1)(iia) <input type="radio" name="section_under" id="section_under" value="Section 35(1)(iia)">
      Section 35(1)(iii) <input type="radio" name="section_under" id="section_under" value="Section 35(1)(iii)">
      <br/>
  </td>
</tr>

</table>
<hr>
<p>&nbsp; I, <b>SHOAIB MOHAMMED </b> Son of <b>TAJODDIN</b> solemnly declare that to the best of my knowledge and and  belief, the information given in the certificate is correct and complete and is in accordance with the provisions of the Income-tax Act, 1961. I further decalare that I am making this certificate in my capacity as <b>TREASURER</b> and I am also competent to issue this certificate. I am holding permanent account number <b>ALNPG9298E.</b>  </p>
<br>
<!-- <p>&nbsp; Date: </p> -->

<input type="submit" value="Submit">
</form>
</div>

</div>
</div>
<?php include_once('footer.php');?>


<script>   
$(".inputs").keyup(function () {
  if (this.value.length == this.maxLength) {
    $(this).next('.inputs').focus();
  }
});
</script>