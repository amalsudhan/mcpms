<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$debit_index=$_REQUEST['id'];

function convertToWords($number) {
    $words = array(
        '0' => '', '1' => 'one', '2' => 'two', '3' => 'three',
        '4' => 'four', '5' => 'five', '6' => 'six', '7' => 'seven',
        '8' => 'eight', '9' => 'nine', '10' => 'ten', '11' => 'eleven',
        '12' => 'twelve', '13' => 'thirteen', '14' => 'fourteen',
        '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
        '18' => 'eighteen', '19' => 'nineteen', '20' => 'twenty',
        '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
        '60' => 'sixty', '70' => 'seventy', '80' => 'eighty',
        '90' => 'ninety'
    );

    $levels = array(
        '', 'thousand', 'million', 'billion', 'trillion', 'quadrillion'
    );

    // Split the number into rupees and paise parts
    $parts = explode('.', number_format($number, 2, '.', ''));
    $rupees = intval($parts[0]);
    $paise = intval($parts[1]);

    $rupeesInWords = convertIntegerToWords($rupees, $words, $levels);
    $paiseInWords = convertIntegerToWords($paise, $words, $levels);

    $result = ucfirst(trim($rupeesInWords)) . ' rupees';

    if ($paise > 0) {
        $result .= ' and ' . trim($paiseInWords) . ' paise';
    }
	 $result .= ' Only';

    return $result;
}

function convertIntegerToWords($number, $words, $levels) {
    if ($number == 0) {
        return '';
    }

    $number = str_pad($number, ceil(strlen($number) / 3) * 3, '0', STR_PAD_LEFT);
    $parts = str_split($number, 3);

    $wordParts = array();
    foreach ($parts as $index => $part) {
        $hundreds = intval($part[0]);
        $tens = intval($part[1]);
        $units = intval($part[2]);

        $wordsArray = array();

        if ($hundreds > 0) {
            $wordsArray[] = $words[$hundreds] . ' hundred';
        }

        if ($tens > 1) {
            $wordsArray[] = $words[$tens * 10];
            if ($units > 0) {
                $wordsArray[] = $words[$units];
            }
        } else {
            $wordsArray[] = $words[$tens * 10 + $units];
        }

        if (!empty($wordsArray)) {
            $wordParts[] = implode(' ', $wordsArray) . ' ' . $levels[count($parts) - $index - 1];
        }
    }

    return implode(' ', $wordParts);
}


if($debit_index) {

    $sql="SELECT * FROM manualdebitnote.godown_debit_note WHERE id=$debit_index";
    $exc=pg_query($conn,$sql);
    $rows=pg_fetch_object($exc);
    $supplier_index=$rows->supplier_index;
	$supplier_address=$rows->supplier_address;
	

    if($supplier_index) {
        //$sup_name=getAfield($conn,"sup_id","parameter.supplier_m","WHERE sup_index =$supplier_index");
		$sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","WHERE sup_index =$supplier_index");
        $sup_gst=getAfield($conn,"gst_number","parameter.supplier_m","WHERE sup_index =$supplier_index");
    }
    $created_user_id=$rows->userid;
    if($created_user_id!=4) //4 is admin
    {
        $created_user=getAfield($conn,"employeename","security.userdetails","WHERE userid =$created_user_id");
        $created_desigid=getAfield($conn,"designation","security.userdetails","WHERE userid =$created_user_id");
        if($created_desigid) 
        {
            $created_designation=getAfield($conn,"designation","security.designation","WHERE desigid =$created_desigid");
            if($created_designation) $created_designation="($created_designation)"; else $created_designation="";
        }
    }
    else $created_user="";


    $debit_noteno=$rows->debit_noteno;
    $debit_notedate=$rows->debit_notedate;
    $debit_notedate=getdisplaydate($debit_notedate);

    $invoiceno=$rows->invoiceno;
    $invoicedate=$rows->invoicedate;
    $invoicedate=getdisplaydate($invoicedate);

    $accountnumber=$rows->accountnumber;
    $bankname=$rows->bankname;
    $ifsccode=$rows->ifsccode;
    $remarks=$rows->remarks;
}


class PDF_MC_Table extends FPDF
{

		var $widths;
		var $aligns;
		function SetWidths($w)
		{
				//Set the array of column widths
				$this->widths=$w;
		}
		function SetAligns($a)
		{
				//Set the array of column alignments
				$this->aligns=$a;
		}
		function Row($data,$b=1)
		{
				//Calculate the height of the row
				$nb=0;
				for($i=0;$i<count($data);$i++)
						$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
				$h=5*$nb;
				//Issue a page break first if needed
				$this->CheckPageBreak($h);
				//Draw the cells of the row
				for($i=0;$i<count($data);$i++)
				{
						$w=$this->widths[$i];
						$a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
						//Save the current position
						$x=$this->GetX();
						$y=$this->GetY();
						//Draw the border
						if($b==1)
								$this->Rect($x,$y,$w,$h);
						//Print the text
						$this->MultiCell($w,5,$data[$i],0,$a);
						//Put the position to the right of the cell
						$this->SetXY($x+$w,$y);
				}
				//Go to the next line
				$this->Ln($h);
		}
		function CheckPageBreak($h)
		{
				global $flag;
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($flag==1)
						{

							$this->SetWidths(array(10, 35, 20,10,15,15, 15, 13,15, 20, 25, 25,25,20,23)); 
							$this->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));
							$this->Row(array("SL","Description","HSN Code","UOM","Batch","Exp","Qty","Rate","Dis Val","Amount","CGST","SGST","IGST","Remarks","Total"),1);
                           
						}
						if($flag==2)
						{
							$this->SetWidths(array(200, 15, 15, 15, 15, 25)); 
							$this->SetAligns(array('C','C','C','C','C','C','C','C','C'));
						}
						if($flag==3)
						{
							$this->SetWidths(array(10, 35, 20,10,15,15, 15, 13,15, 20,10,15,10, 15, 10, 15,20,23)); 
							$this->SetAligns(array('C','C','C','C','C','C','R','R','R','R','R','R','R','R','R','R','R','R'));
						}
						if($flag==4)
						{
							$this->SetWidths(array(105, 15, 13,15, 20,10,15,10, 15, 10, 15,20,23)); 
							$this->SetAligns(array('R','R','R','R','R','R','R','R','R','R','R','R','R','R','R','R','R','R'));
						}
						if($flag==5)
						{

							$this->SetWidths(array(155,55)); 
							$this->SetAligns(array('L','R'));
						}
						if($flag==6)
						{

							$this->SetWidths(array(260)); 
							$this->SetAligns(array('C'));
						}
						
				}
		}
		function NbLines($w,$txt)
		{
				//Computes the number of lines a MultiCell of width w will take
				$cw=&$this->CurrentFont['cw'];
				if($w==0)
						$w=$this->w-$this->rMargin-$this->x;
				$wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
				$s=str_replace("\r",'',$txt);
				$nb=strlen($s);
				if($nb>0 and $s[$nb-1]=="\n")
						$nb--;
				$sep=-1;
				$i=0;
				$j=0;
				$l=0;
				$nl=1;
				while($i<$nb)
				{
						$c=$s[$i];
						if($c=="\n")
						{
								$i++;
								$sep=-1;
								$j=$i;
								$l=0;
								$nl++;
								continue;
						}
						if($c==' ')
								$sep=$i;
						$l+=$cw[$c];
						if($l>$wmax)
						{
								if($sep==-1)
								{
										if($i==$j)
												$i++;
								}
								else
										$i=$sep+1;
								$sep=-1;
								$j=$i;
								$l=0;
								$nl++;
						}
						else
								$i++;
				}
				return $nl;
		}
		function Ln1()
		{
				//Line feed; default value is last cell height
				$this->x=$this->lMargin;
				if(is_string($h))
						$this->y+=$this->lasth;
				else
						$this->y+=$h;
		}
		function Footer()
		{
			$curnt_date=date('d/m/Y');
			// Position at 1.5 cm from bottom
			$this->SetY(-15);
			// Arial italic 8
			$this->SetFont('Arial','I',8);
			// Page number
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Cell(0,10,'Date :'.$curnt_date,0,0,'R');
		}
		function Header()
		{
			
			$data_head1=array($title);
			$this->SetWidths(array(285));
			$this->SetFont('times','B',11);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Services (Paying Counter)"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
            $this->Row(array("Tel: +91 0471-2443850"),0); 
            $this->Row(array("GSTIN:-32AABTT9657R1ZK"),0); 
            $this -> Ln();
			$this->SetFont('times','B',10);
			$this->Row(array("DEBIT NOTE"),0); 
			$this->SetFont('times','',10);
			
		 }
}
$pdf=new PDF_MC_Table('L','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln();




$pdf->SetWidths(array(100,92,93));
$pdf->SetAligns(array('L','C','L'));
$pdf->Row(array("INVOICE TO (DETAILS OF RECEIVER)",":",""),0);
$pdf->Row(array("$sup_name $supplier_address","GST No:$sup_gst","Debit Note No:$debit_noteno"),0);
$pdf->Row(array("","","Date of Issue:$debit_notedate"),0);
$pdf->Row(array("","","Invoice No:$invoiceno"),0);
//$pdf->Row(array(" "),0);
$pdf->Row(array("DETAILS OF DELIVER TO","","Date of Invoice:$invoicedate"),0);
$pdf->Row(array("Paying Counter Medical College Hospital Thiruvananthapuram 695011,Kerala(32)","GST No:32AABTT9657R1ZK",""),0);
//$pdf->Row(array("State: Kerala","",""),0);
//$pdf->Row(array("State Code: 32","",""),0);
//$pdf->Row(array(" "),0);

// Assuming an A4 page with a usable width of 277mm
$flag=1;
$pdf->SetWidths(array(10, 35, 20,10,15,15, 10, 13,12, 18, 25, 25,25,20,28)); 
$pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));
$pdf->SetFont('Arial','',9);
$pdf->Row(array("SL","Description","HSN Code","UOM","Batch","Exp","Qty","Rate","Dis Val","Amount","CGST","SGST","IGST","Remarks","Total"),1);
$flag=2;
$pdf->SetWidths(array(158,10,15,10, 15, 10, 15,20,28)); 
$pdf->Row(array("","Rate","Amount","Rate","Amount","Rate","Amount","",""),1);
$flag=3;
$pdf->SetWidths(array(10, 35, 20,10,15,15, 10, 13,12, 18, 10,15,10,15, 10,15,20,28)); 
$pdf->SetAligns(array('C','C','C','C','C','C','R','R','R','R','R','R','R','R','R','R','R','R'));


$sl = 1;
$subqry = "SELECT * FROM manualdebitnote.godown_debit_note_d WHERE debit_note_index=$debit_index";
$pdfqry = pg_query($conn, $subqry);
$tot_qty = 0;
$tot_amount = 0;
$tot_taxable = 0;
$tot_cgst = 0;
$tot_sgst = 0;
$tot_igst=0;
$netamount = 0;
while ($row = pg_fetch_object($pdfqry)) {
$id = $row->id;
$product_index = $row->product_index;

if ($product_index) {
    $description = getAfield($conn, "description", "parameter.product_m", "WHERE product_index='$product_index'");
}

$hsn = $row->hsn;
$qty = $row->qty;
$sr = $row->sr;
$amount = $row->amount;
$taxable_value = $row->taxable_value;
$cgst_rate = $row->cgst_rate;
$cgst_amount = $row->cgst_amount;
$sgst_rate = $row->sgst_rate;
$sgst_amount = $row->sgst_amount;
$igst_rate = $row->igst_rate;
$igst_amount = $row->igst_amount;
$total_amount = $row->total_amount;

	$uom = $row->uom;
	$discount = $row->discount;
	$expiry_date = $row->expiry_date;
	if($expiry_date) { $disp_expiry_date=getdisplaydate($expiry_date); $disp_exp=date('m/Y',strtotime($expiry_date)); }

	$disc = $row->discount_amount;
	$remarks = $row->remarks;
	$batch = $row->batch;

$tot_qty += $qty;
$tot_amount += $amount;
$tot_taxable += $taxable_value;
$tot_cgst += $cgst_amount;
$tot_sgst += $sgst_amount;
$tot_igst += $igst_amount;
$netamount += $total_amount;
$net_round=round($netamount);
$pdf->Row(array("$sl","$description","$hsn","$uom","$batch","$disp_exp","$qty","$sr","$disc","$amount","$cgst_rate","$cgst_amount","$sgst_rate","$sgst_amount","$igst_rate","$igst_amount","$remarks","$total_amount"),1);
$sl++;
         
}
$flag=4;


$pdf->SetWidths(array(105, 10, 13,12, 18,10,15,10, 15, 10, 15,20,28)); 
$pdf->SetAligns(array('R','R','R','R','R','R','R','R','R','R','R','R','R','R','R','R','R','R'));
$pdf->SetFont('times','B',9);
$pdf->Row(array("Total","$tot_qty","","","$tot_amount","","$tot_cgst","","$tot_sgst","","$tot_igst","","$netamount"),1);
//$pdf->Row(array(" "),0);
$net = convertToWords($net_round);
$flag=5;
$pdf->SetWidths(array(260)); 
$pdf->SetAligns(array('R'));

//$pdf->Row(array(" "),0);
$totgst=$tot_cgst + $tot_sgst+$tot_igst;
//$pdf->Row(array("",""),0);
$pdf->Row(array("Total Taxable Amt:$tot_taxable                  Total GST:$totgst"),0);
$invoice_total=$net_round;

$formateed_no=number_format($invoice_total, 2);
$pdf->SetWidths(array(155,55)); 
$pdf->SetAligns(array('L','R'));

$pdf->Row(array("Total amount in words:$net","Invoice Total:$formateed_no"),0);
$flag=6;
$pdf->SetWidths(array(260)); 
$pdf->SetAligns(array('R'));
$pdf->SetFont('times','',8);
$pdf->Row(array("Ceritified that the particulars given above are true and correct"),0);
$pdf->Row(array("For Paying Counter"),0);
$pdf->Row(array(""),0);
$pdf->Row(array("Godown Incharge"),0);
//$pdf->SetWidths(array(210)); 



//$pdf->SetWidths(array(55,155)); 
// $pdf->SetFont('times','',12);
// $pdf->Row(array("Remarks:$remarks",""),0);
// $pdf->Row(array("Bank Name:$bankname",""),0);
// $pdf->Row(array("Bank A/C:$accountnumber",""),0);
// $pdf->Row(array("Bank IFSC:$ifsccode",""),0);
// $pdf->Row(array("Terms & Conditions","$created_user.$created_designation"),0);

$pdf->output();
?>
