<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$despatch_index=$_REQUEST['despatch_index']; 
$stype=$_GET['sval']; 
$today =  date('d/m/Y');
$despatch_id=getafield($conn,"despatch_id","godown.despatch_m","where despatch_index=$despatch_index"); 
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
		function Row($data,$b=0)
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
				global $category;
				//If the height h would cause an overflow, add a new page immediately
				
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						
						$this->AddPage($this->CurOrientation);
						$this->SetWidths(array(6,30,13,17,12,18,15,20,14,14,15,8,20));
						$this->SetAligns(array('L','C','L','L','L','L','L','L','L','L','L','L','L'));
						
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
			//$this->WriteHTML(utf8_decode($heading));  
			global $title;
			global $radio;
			global $despatch_id;
			$data_head1=array($title);
			
			$this->SetWidths(array(180));
			$this->SetFont('times','B',9);
			$this->SetAligns(array('L'));
			$this->Row(array("No:".$despatch_id),0); 
			$this->SetFont('times','B',9);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Row(array("Trivandrum"),0); 
			$this->Ln(3);
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

$sql_main=pg_query($conn,"select * from godown.despatch_m where despatch_index=$despatch_index");
if($row_ma=pg_fetch_object($sql_main))
{
	$despatch_id=$row_ma->despatch_id;
	$sup_id=$row_ma->suplier_id;
	$despatch_date=$row_ma->despatch_date;
	$dis_date=getdisplaydate($despatch_date);
	$dtype=$row_ma->dtype;
	$comp_id=$row_ma->comp_id;

	$comp_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$comp_id'");
	$address=getAfield($conn,"address","parameter.company_m","where comp_id='$comp_id'");
	$city=getAfield($conn,"city","parameter.company_m","where comp_id='$comp_id'");
	$state=getAfield($conn,"state","parameter.company_m","where comp_id='$comp_id'");
	$pincode=getAfield($conn,"pincode","parameter.company_m","where comp_id='$comp_id'");
	if($sup_id)
	{
		$comp_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$sup_id'");
		$address=getAfield($conn,"address","parameter.supplier_m","where sup_id='$sup_id'");
		$city=getAfield($conn,"city","parameter.supplier_m","where sup_id='$sup_id'");
		$state=getAfield($conn,"state","parameter.supplier_m","where sup_id='$sup_id'");
		$pincode=getAfield($conn,"pincode","parameter.supplier_m","where sup_id='$sup_id'");
	}

	$despatch_mode=$row_ma->despatch_mode;
	$d_type=getAfield($conn,"categoryname","parameter.category","where categoryshort='$dtype'");
	//$disp_type=getAfield($conn,"dtype","godown.despatch_d","where despatch_index='$despatch_index'");
	$receiptno=$row_ma->receiptno;
	$courier_name=$row_ma->courier_name;
	$courier_charge=$row_ma->courier_charge;
}
/*$pdf->Row(array("Despatch Id",": ".$despatch_id,"Date",": ".$dis_date),0);
$pdf->Row(array("Type",": ".$d_type,"Company Id",": ".$comp_id),0);
$pdf->Row(array("Despatch Mode",": ".$despatch_mode,"Receipt No",": ".$receiptno),0);
$pdf->Row(array("Courier Name",": ".$courier_name,"Courier Charge",": ".$courier_charge),0);*/

$pdf->Ln(3);
$pdf->SetFont('times','B',9);
$pdf->SetAligns(array('L'));
$pdf->Row(array("From"),0);
$pdf->SetFont('times','',9);
$pdf->Row(array("      The secretary"),0);
$pdf->Row(array("      HDS, Paying Counter"),0);
$pdf->SetFont('times','B',9);
$pdf->SetAligns(array('L'));
$pdf->Row(array("To"),0);
$pdf->SetFont('times','',8);
$pdf->Row(array("    M/S ".$comp_name),0);
$pdf->Row(array("   ".$address),0);
$pdf->Row(array("   ".$city),0);
$pdf->Row(array("   ".$state),0);
$pdf->Row(array("   ".$pincode),0);
$pdf->Ln(3);
$pdf->SetFont('times','',9);
$pdf->SetAligns(array('L'));
$pdf->Row(array("Sir,"),0);
$pdf->Row(array("    Sub:- ".$d_type." settlement of Medicine - Reg-"),0);
if($stype=='1')
$pdf->Row(array("    Ref:- Nearing Expiry/Banned/Price Revision/Slow moving/Damaged/Without order/Batch Variation"),0);
else
$pdf->Row(array("    Ref:- ".$d_type),0);
$pdf->Row(array("    Please make necessary arrangements to replace / send credit note for the fllowing Date Nearing Expiry/Banned/Price Revision/Slow moving/Damaged/Without order medicines"),0);

$pdf->SetFont('','B','9');
$pdf->Ln(3);
$pdf->SetWidths(array(6,30,13,17,12,18,15,20,14,14,15,8,20));
		$pdf->SetAligns(array('L','C','L','L','L','L','L','L','L','L','L','L','L'));
$pdf->Row(array("Sl no","Product","D-Type","HSN.Code","P.Type","Batch Id","Exp Date","Inv No & Date","Sup.R","Tax","CR","Qty","Amount"),0);
$sql_product="select * from godown.despatch_d where despatch_index='$despatch_index' order by despatch_dep_index";
$sl=1;
$pdf->SetFont('','','8');
//$cdamage_index=getAfield($conn,"cdamage_index","counter.counter_damaged_stock_m","where cdamage_id='$transfer_id'");
$qury_row=pg_query($conn,$sql_product);
while($row_s=pg_fetch_object($qury_row))
{
		
		$product_index=$row_s->product_index;
		if($product_index)
		{
			$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
			$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
			$hsn=getAfield($conn,"hsn_code","parameter.product_m","where product_index='$product_index'");
		}
		$batch_id=$row_s->batch_id;
		$sr=$row_s->sr;
		$expiry_date=getAfield($conn,"expiry_date","godown.exgodown_receipt_d","where product_index='$product_index' and batch_id='$batch_id' ");
		$dis_expire1=getdisplaydate($expiry_date);
		$newdate=split('/',$dis_expire1);
		$dis_expire=$newdate[1].'/'.$newdate[2];
		$invoiceno=$row_s->invoiceno;
		$disp_type=$row_s->dtype;
		$cr=getAfield($conn,"cr","godown.stock_godown_m","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		$supr1=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");

		$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		if($pack>1)
		//$supr=round($supr1/$pack,2);
		$supr=round($supr1/$pack,4);
		else
		$supr=round($supr1,4);
		$disc=getAfield($conn,"discount","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		$tax=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		if($tax==0)
		{
		$tax=getAfield($conn,"st","godown.purchase_invoice_d","where product_index='$product_index' and batch_id='$batch_id' and expiry_date='$expiry_date'");
		}
		if($disc > 0)
		{
		$newsupr=$supr-($supr *( $disc/100));
		}
		else
		{
		$newsupr=$supr;
		}
		$tax_amt=$newsupr * ($tax/100);
		$quantity=$row_s->quantity;
		//$amount=$quantity*($newsupr + $tax_amt);
		$amount=$quantity * $cr;
		$total=$total+$amount;
		
									
        $pdf->SetWidths(array(6,30,13,17,12,18,15,20,14,14,15,8,20));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L'));

		$pdf->Row(array($sl,$description,$disp_type,$hsn,$ptype,$batch_id,$dis_expire,$invoiceno,$newsupr,$tax_amt,$cr,$quantity,$amount),0);
		$sl++;
		if($sl==11)
		$pdf->AddPage();
}
$pdf->SetFont('','B','9');
$pdf->SetWidths(array(135,55));
$pdf->SetAligns(array('C','R'));
$pdf->Row(array("Total",$total),0);
$pdf->Ln(3);
$pdf->SetFont('','','9');
$pdf->SetWidths(array(155));
$pdf->Row(array("If no action is taken on this report within 30 days, the cost of the above items will be deduced from your next due bill."),0);
$pdf->Ln(3);
$pdf->SetWidths(array(170));
$pdf->SetAligns(array('R'));
$pdf->Row(array("Yours Faithfully "),0);
$pdf->Ln(20);
$pdf->Row(array("Office Supdt"." /"." Officer in Charge"),0);
$pdf->Row(array("(for Secretary, HDS)"),0);
$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(30));
$pdf->Row(array($today),0);
$pdf->output();
?>
