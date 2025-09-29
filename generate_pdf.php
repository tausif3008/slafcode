<?php
require('fpdf185/fpdf.php');

class PDF extends FPDF
{
    // Load data
    function LoadData($file)
    {
        // Read file lines
        $lines = $file;//file($file);
        $data = array();
        foreach($lines as $line)
            $data[] = explode(';',trim($line));
        return $data;
    }

    // Simple table
    function BasicTable($header, $data)
    {
        // Header
        foreach($header as $col)
            $this->Cell(40,7,$col,1);
        $this->Ln();

        // Data
        foreach($data as $row)
        {
            foreach($row as $col)
                $this->Cell(40,6,$col,1);
            $this->Ln();
        }
    }
}

$pdf = new PDF();
// Column headings
$header = array('Country', 'Capital', 'Area (sq km)', 'Pop. (thousands)');
// Data loading
$data = $pdf->LoadData($_POST);
$pdf->SetFont('Arial','',14);
$pdf->AddPage();
$pdf->BasicTable($header,$data);
$pdf->Output();
?>


<?php
// require('fpdf185/fpdf.php');

// // Create a new FPDF instance
// $pdf = new FPDF();

// // Add a new page to the PDF
// $pdf->AddPage();

// // Set the font for the PDF
// $pdf->SetFont('Arial','B',14);

// // Add the title of the certificate
// $pdf->Cell(0,10,'Certificate of donation under clause (ix) of sub-section (5) of section 80G and under clause (ii) to sub-section (1A) of section 35 of the Income-tax Act,1961',0,1,'C');

// // Add a horizontal line
// $pdf->Cell(0,10,'',0,1,'C');
// $pdf->Ln();

// // Add the reporting person information
// $pdf->SetFont('Arial','B',12);
// $pdf->Cell(0,10,'Reporting Person Information',0,1,'L');
// $pdf->SetFont('Arial','',12);
// $pdf->Cell(50,10,'PAN of the reporting person: ',0,0,'L');
// $pdf->Cell(140,10,'AAUTS3299PE20221',0,1,'L');
// $pdf->Cell(50,10,'Name of the reporting person: ',0,0,'L');
// $pdf->Cell(140,10,'Salafiya Education & Welfare Trust',0,1,'L');
// $pdf->Cell(50,10,'Address of the reporting person: ',0,0,'L');
// $pdf->Cell(140,10,'365, Begum Peth, Solapur Maharashtra - 413001',0,1,'L');
// $pdf->Cell(50,10,'Order number granting approval under section 80G or Notification number under section 35(Unique Registration Number): ',0,0,'L');
// $pdf->Cell(140,10,'AAUTS3299PE20221',0,1,'L');
// $pdf->Cell(50,10,'Date of approval/Notification: ',0,0,'L');
// $pdf->Cell(140,10,'May 9, 2023',0,1,'L');
// $pdf->Ln();

// // Add a horizontal line
// $pdf->Cell(0,10,'',0,1,'C');
// $pdf->Ln();

// // Add the donor and donation information
// $pdf->SetFont('Arial','B',12);
// $pdf->Cell(0,10,'Donor and Donations',0,1,'L');
// $pdf->SetFont('Arial','',12);
// $pdf->Cell(50,10,'Unique Identification Number:',0,1,'L');
// $pdf->Cell(0,10,'PAN: _____________________ Aadhar: _____________________',0,1,'L');
// $pdf->Ln();

// // Output the PDF
// $pdf->Output();
?>

<?php
// require_once('tcpdf/tcpdf.php');

// // create new PDF document
// $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);

// // set document information
// $pdf->SetCreator('Your Name');
// $pdf->SetAuthor('Your Name');
// $pdf->SetTitle('Table to PDF');

// // set default header data
// $pdf->SetHeaderData('', 0, '', '');

// // set margins
// $pdf->SetMargins(10, 10, 10, true);

// // set font
// $pdf->SetFont('dejavusans', '', 10);

// // add a page
// $pdf->AddPage();

// // get table data from HTML form
// $table_data = $_POST['table_data'];

// // create table from HTML
// $html = '<table>' . $table_data . '</table>';

// // output HTML as PDF
// $pdf->writeHTML($html, true, false, true, false, '');

// // save PDF file
// $pdf->Output('table.pdf', 'D');
?>
