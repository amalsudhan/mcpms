<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/********************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
/********************************************************/

$serch_val=$_REQUEST['serch_val'];
 $qry_newprd=$_SESSION['qry_newprd_rprt'];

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
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							$this->SetFont('','B','9');
							$this->SetWidths(array(10,25,30,30,15,15,10,10,10,10,10,15));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
							$this->Row(array("Sl No.","Item name","Type","Chemical name","Mfgr","Batch","Expiry","C.Rate","Quantity","Price Revision","Group","Cost"),0);
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','R'));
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
			global $employ_name;
			$this->SetY(-20);
			
			$this->SetFont('Arial','I',8);
			$this->Cell(0,10,'Prepared by :'.$employ_name,0,0,'L');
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
			
			
			
			$title_exhast=$_SESSION['title_exhast'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));
			
			$this->Row(array($title_exhast),0);
				
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf_qry=pg_query($conn,$qry_newprd);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{

	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(10,25,15,30,15,15,15,15,15,15,15,15));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
	$pdf->Row(array("SNo.","Item name","Type","Chemical","Mfgr","Batch","Exp","CR","Qty","Price Rev","Group","Cost"),0);
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		$batch_id=trim($Rows->batch_id);
		$product_index=$Rows->product_index;
		$expiry_date=$Rows->expiry_date;
		$dis_exp=getdisplaydate($expiry_date);
		$rate=$Rows->rate;
		
//$qty_received=$Rows->qty_received;
//$xreceipt_dep_index=$Rows->xreceipt_dep_index;
//$xreceipt_index=$Rows->xreceipt_index;
//$group=getAfield($conn,"ptype","godown.exgodown_receipt_m","where xreceipt_index=$xreceipt_index");
		
		$qty_received=getAfield($conn,"sum(qty_received)","godown.exgodown_receipt_d","where despatch_stat=0 and batch_id='$batch_id'
					and product_index='$product_index' ");
					
		$qty_despatch=getAfield($conn,"sum(quantity)","godown.despatch_d","where batch_id='$batch_id' and product_index='$product_index'");
		
		$blnz_qty=$qty_received-$qty_despatch;
		if($blnz_qty > 0)
		{
		$group=getAfield($conn,"ptype","godown.exgodown_receipt_m","where xreceipt_index in (select xreceipt_index from godown.exgodown_receipt_d where batch_id='$batch_id'
					and product_index='$product_index' and rate='$rate')");
		$pricerevision=getAfield($conn,"pricerevision","godown.stock_godown_m","where product_index='$product_index'");
		$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id  from parameter.product_m where product_index=$product_index");
		
		if($row = pg_fetch_object($qry_new)) 
		 $desc = $row ->description;
		$ptype = $row ->ptype;
			$chemical_name = $row ->chemical_name;
			 $comp_id = $row ->comp_id;
		
		$pdf->SetFont('Times','','7');
		$pdf->SetWidths(array(10,25,15,30,15,15,15,15,15,15,15,13));
		$cost=$rate * $qty_received;
		$tot_amnt=$tot_amnt+$cost;
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
		$category=1;
		
		$pdf->Row(array($sl,$desc,$ptype,$chemical_name,$comp_id,$batch_id,$dis_exp,$rate,$qty_received,$pricerevision,$group,$cost),0);
		$sl++;
		}
		
		
		
	}
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(165,25));
		$pdf->SetAligns(array('C','R'));
		$pdf->Row(array("Total",$tot_amnt),0);
		
	
	
}
$pdf->output();
?>
