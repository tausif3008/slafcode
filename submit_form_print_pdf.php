<?php
include_once('config.php');
//print_r($_POST);
?>
<style>
/* Default stylesheet */
/* Define your regular CSS styles here */
.no-print {
    color: green;
}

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

input.inputs {
	border: 1px solid #ccc;
	width: 25px;
	height: 25px;
	text-transform: uppercase;
	text-align: center;
	font-size: 14px;
	font-weight: bold;
}

table tr td{
  padding-left:10px;
  padding-top:5px;
  padding-bottom:5px;
}
</style>

<div class="no-print">
  <button id="print_button" onclick="printPage()">Print PDF</button>
  <!-- Print button -->
  <!-- <button onclick="printDiv('tableDiv')">Print Table</button> -->
  <div></div>
</div>

<?php
if(isset($_POST['donor_name']))
{
    $donor_name = $_POST['donor_name'];
    $donor_address = $_POST['donor_address'];
    $donor_pan_number = "";
    $donor_aadhar_number = "";
    $donor_mobile_number = "";
    $financial_year = $_POST['financial_date'];
    $donation_section = $_POST['section_under'];

    if(isset($_POST['pan_number']))
    {
        $pan_number_arr = $_POST['pan_number'];

        //echo count($pan_number_arr);

        if(count($pan_number_arr) == 10)//total count 10
        {
            foreach($pan_number_arr as $pan_num)
            {
                $donor_pan_number .= strtoupper($pan_num);
            }
        }
        else
        {   
            $error_message = "Invalid PAN Number";
        }
    }

    if(isset($_POST['mobile_number']))
    {
        $mobile_number_arr = $_POST['mobile_number'];
        if(count($mobile_number_arr) == 10)//total count 10
        {
            foreach($mobile_number_arr as $mobile_num)
            {
                $donor_mobile_number .= $mobile_num;
            }
        }
        else
        {   
            $error_message = "Invalid PAN Number";
        }
    }

    if(isset($_POST['aadhar_number']))
    {
        $aadhar_number_arr = $_POST['aadhar_number'];
        if(count($aadhar_number_arr) == 12)//total count 10
        {
            foreach($aadhar_number_arr as $aadhar_num)
            {
                $donor_aadhar_number .= $aadhar_num;
            }
        }
        else
        {   
            $error_message = "Invalid Aadhar Number";
        }
    }

    $donation_amount = $_POST['donation_amount'];
    $financial_date = $_POST['financial_date'];
    $donation_type = $_POST['donation_type'];
    
    if($donor_name != "" && $donor_pan_number != "" && $donor_aadhar_number != "" && $donation_amount != "" && $financial_date != "")
    {
        $pan_chk_query = "select donor_id, donor_pan_number from donors WHERE donor_pan_number ='".$donor_pan_number."'";
        $pan_chk_result = $conn->query($pan_chk_query);
        if ($pan_chk_result->num_rows > 0)
        {
            //echo "<h4>Already have pan user.</h4>";
            $pan_row = mysqli_fetch_assoc($pan_chk_result);
            $donor_id = $pan_row['donor_id'];
            $sql_insert = "INSERT INTO financial_years (donor_id,financial_year,donation_amount,donation_type,donation_section)
            VALUES ('".$donor_id."','".$financial_year."','".$donation_amount."','".$donation_type."','".$donation_section."')";
            if ($conn->query($sql_insert) === TRUE)
            {
                echo "<h4 class='no-print'>Donor PAN Number is alrady exists, finincial details added successfully on same donor record.</h4>";
            }
            else
            {
                echo "<h4 class='no-print'>error while adding in financial_years</h4>";exit;
            }
        }
        else
        {
            $sql_insert = "INSERT INTO donors (donor_name,donor_pan_number,donor_aadhar_number,donor_mobile_number,donor_address)
            VALUES ('".$donor_name."','".$donor_pan_number."','".$donor_aadhar_number."','".$donor_mobile_number."','".$donor_address."')";
            if ($conn->query($sql_insert) === TRUE)
            {
                //echo "<h4>inserted successfully..</h4>";
                //$pan_row = mysqli_fetch_assoc($pan_chk_result);
                $donor_id = $conn->insert_id;

                $sql_insert = "INSERT INTO financial_years (donor_id,financial_year,donation_amount,donation_type,donation_section)
                VALUES ('".$donor_id."','".$financial_year."','".$donation_amount."','".$donation_type."','".$donation_section."')";
                if ($conn->query($sql_insert) === TRUE)
                {
                    echo "<h4 class='no-print'>New Donor added successfully..</h4>";
                }
                else
                {
                    echo "<h4 class='no-print'>error while adding financial_years</h4>";
                }
            }
            else
            {
                echo "<h4 class='no-print'>error while adding user</h4>";exit;
            }
        }        
    }
    else
    {
        echo "<h4 class='no-print'>please fill the required details.</h4>";
    }
}
else
{
    header("Location:add_new_donor.php");
}
?>
<div id="print_pdf_div" style="display:block;">
<h4 style="text-align:center;">FORM NO. 10BE</h4>
<h5 style="text-align:center;">(See rule 18AB)</h5>

<p><b> Certificate of donation under clause (ix) of sub-section (5) of section 80G and under clause (ii) to sub-section (1A) of section 35 of the Income-tax Act,1961</b></p>

<table border=1 id="tableDiv"  style="border-collapse: collapse; border: 0px solid black;">

<tr>
  <td colspan="2"><h4>Donee</h4></td>
</tr>
<tr>
  <td><label for="reporting_person_pan">PAN of the reporting person:</label></td>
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
  </td>
</tr>
<tr>
  <td><label for="reporting_person_name">Name of the reporting person:</label></td>
  <td><b>Salafiya Education & Welfare Trust</b></td>
</tr>
<tr>
  <td><label for="reporting_person_address">Address of the reporting person:</label></td>
  <td>365, Begum Peth, Solapur Maharashtra - 413001</td>
</tr>
<tr>
  <td width=50%><label for="approval_order_number">Order number granting approval under section 80G or 
    <br>Notification number under section 35(Unique Registration Number):</label></td>
  <td><br><b>AAUTS3299PE20221</b></td>
</tr>
<tr>
  <td><label for="approval_date">Date of approval/Notification:</label></td>
  <td> 08-12-2022</td>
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
            <?php
            if(count($pan_number_arr) == 10)//total count 10
            {
                foreach($pan_number_arr as $pan_num)
                {
                    $donor_pan_number .= strtoupper($pan_num);
                    ?>
                    <input type="text" name="pan_number[]" class="inputs" maxlength="1" value="<?php echo strtoupper($pan_num);?>" tabeindex="1" onkeypress="return allowOnlyAlphabets(event)">
                    <?php
                }
            }
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">Aadhar</div>
        <div class="col-sm-10">
            <?php
            if(count($aadhar_number_arr) == 12)//total count 10
            {
                foreach($aadhar_number_arr as $aadhar_num)
                {
                    $donor_aadhar_number .= $aadhar_num;
                    ?>
                    <input type="text" name="aadhar_number[]" class="inputs" maxlength="1" value="<?php echo $aadhar_num;?>" tabeindex="1" onkeypress="return allowOnlyNumber(event)">
                    <?php
                }
            }
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">Mobile</div>
        <div class="col-sm-10">
            <?php
                if(count($mobile_number_arr) == 10)//total count 10
                {
                    foreach($mobile_number_arr as $mobile_num)
                    {
                        $donor_mobile_number .= $mobile_num;
                        ?>
                        <input type="text" id="mobile_number" name="mobile_number[]" class="inputs" maxlength="1" value="<?php echo $mobile_num; ?>" onkeypress="return allowOnlyNumber(event)">
                        <?php
                    }
                }
            ?>
        </div>
    </div>
    <br>
  </td>
</tr>
<tr>
  <td><label for="donor_name">Name of Donor:</label></td>
  <td><?php echo $donor_name;?></td>
</tr>
<tr>
  <td><label for="donor_address">Address of Donor:</label></td>
  <td><br/><?php echo $donor_address;?></td>
</tr>
<tr>
  <td><br/><label for="donation_amount">Amount of donation received:</label></td>
  <td><?php echo $donation_amount;?></td>
</tr>
<tr>
  <td><label for="financial_year">Financial year in which such donation was received:</label></td>
  <td><?php echo $financial_date;?></td>
</tr>

<tr>
  <td><label for="donation_type">Type of donation</label></td>
  <td>
      Corpus<input type="checkbox" name="donation_type" id="donation_type" value="Corpus" <?php if($donation_type == "Corpus"){ echo "checked";}?>>&nbsp;&nbsp;
      Specific grants<input type="checkbox" name="donation_type" id="donation_type" value="Specific grants" <?php if($donation_type == "Specific grants"){ echo "checked";}?>>&nbsp;&nbsp;
      Others<input type="checkbox" name="donation_type" id="donation_type" value="others" <?php if($donation_type == "others"){ echo "checked";}?>>
      <br/>
  </td>
</tr>

<tr>
  <td><label for="financial_year">Selection under which donation is eligible for deduction</label></td>
  <td>
      Section 80G(5)(vi)c<input type="checkbox" name="section_under" id="section_under" value="Section 80G(5)(vi)c" <?php if($donation_section == "Section 80G(5)(vi)c"){ echo "checked";}?>>&nbsp;&nbsp;
      Section 35(1)(ii)<input type="checkbox" name="section_under" id="section_under" value="Section 35(1)(ii)" <?php if($donation_section == "Section 35(1)(ii)"){ echo "checked";}?>>&nbsp;&nbsp;
      Section 35(1)(iia)<input type="checkbox" name="section_under" id="section_under" value="Section 35(1)(iia)" <?php if($donation_section == "Section 35(1)(iia)"){ echo "checked";}?>>&nbsp;&nbsp;
      Section 35(1)(iii)<input type="checkbox" name="section_under" id="section_under" value="Section 35(1)(iii)" <?php if($donation_section == "Section 35(1)(iii)"){ echo "checked";}?>>
      <br/>
  </td>
</tr>
</table>

<p>&nbsp; I, <b>SHOAIB MOHAMMED </b> Son of <b>TAJODDIN</b> solemnly declare that to the best of my knowledge and and  belief, the information given in the certificate is correct and complete and is in accordance with the provisions of the Income-tax Act, 1961. I further decalare that I am making this certificate in my capacity as <b>TREASURER</b> and I am also competent to issue this certificate. I am holding permanent account number <b>ALNPG9298E.</b>  </p>
<br>
<p>&nbsp; Date: 

</div>
<script>
document.getElementById("print_button").addEventListener("click", printPage());

function printPage()
{
    //document.getElementById("print_pdf_div").style.display="block";
    window.print();
    //document.getElementById("print_pdf_div").style.display="none";
    //window.location.href="home.php";
}
</script>