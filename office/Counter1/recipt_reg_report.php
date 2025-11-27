<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$creceipt_index=$_REQUEST['creceipt_index'];
$userid=getAfield($conn,"userid","counter.counter_receipt_m","where creceipt_index='$creceipt_index'");
$select_user="SELECT employeename from security.userdetails where userid=$userid";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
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
			
			$data_head1=array($title);
			
			$this->SetWidths(array(180));
			$this->SetFont('times','B',9);
			$this->SetAligns(array('L'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(3);
$pdf->SetFont('','B','10');
$pdf->SetAligns(array('C'));
$pdf->SetWidths(array(50));
$pdf->Row(array("Receipt Register Report"),0);
//$pdf->Line(10, 30, 220-20, 30);
$pdf->SetAligns(array('L','L','L','L'));
$pdf->SetWidths(array(20,35,12,30));
$pdf->Ln(3);
$creceipt_id=getAfield($conn,"creceipt_id","counter.counter_receipt_m","where creceipt_index=$creceipt_index");
$date=getAfield($conn,"creceipt_date","counter.counter_receipt_m","where creceipt_index=$creceipt_index");
$dis_date=getdisplaydate($date);
$pdf->Row(array("Receipt Id :",$creceipt_id,"Date :",$dis_date),0);
$pdf->SetAligns(array('L','L'));
$pdf->SetWidths(array(20,40));

$corder_id=getAfield($conn,"corder_id","counter.counter_receipt_m","where creceipt_index=$creceipt_index");

$pdf->Row(array("Order Id :",$corder_id),0);
$pdf->SetFont('','B','9');
$pdf->Ln(3);
$pdf->SetWidths(array(15,45,20,20,20,20,20,15,15));
$pdf->SetAligns(array('C','L','C','C','C','C','C','C','C'));
$pdf->Row(array("Sl No.","Product","Type","Comp Id","Qty Ordered","Batch No","Exp Date","SR","Received"),0);
$sql_product="select * from counter.counter_receipt_d where creceipt_index='$creceipt_index' order by creceipt_dep_index";
$sl=1;
$pdf->SetFont('','','9');
$qury_row=pg_query($conn,$sql_product);
while($row=pg_fetch_object($qury_row))
{
		
		$product_index=$row->product_index;
		$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
		$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
		$order_index=getAfield($conn,"corder_index","godown.counter_issue_m","where issue_id='$corder_id'");
		if($order_index)
		$qty_ordered=getAfield($conn,"qty_ordered","counter.counter_order_d","where corder_index='$order_index' and product_index=$product_index");
		$batch_id=$row->batch_id;
		$expiry_date=$row->expiry_date;
		$dis_expire=getdisplayexpiry($expiry_date);
		$sr=$row->sr;
		$qty_received=$row->qty_received;
		
		$pdf->SetWidths(array(15,45,20,20,20,20,20,15,15));
		$pdf->SetAligns(array('C','L','C','C','C','C','C','C','C'));

		$pdf->Row(array($sl,$description,$ptype,$comp_id,$qty_ordered,$batch_id,$dis_expire,$sr,$qty_received),0);
		$sl++;
		
}
$pdf->Ln(3);
$pdf->SetFont('','B','9');
$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(30));
$pdf->Row(array("Prepared By "),0);
$pdf->Ln(5);
$pdf->SetFont('','','9');
$pdf->SetAligns(array('L','L','L'));
$pdf->SetWidths(array(70,70,70));
$pdf->Row(array("Pharmacy Supervisor ","Officer-In-Charge","Supdt.& Secretary"),0);
$pdf->Ln(5);

$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(30));
$pdf->Row(array("Remarks :-"),0);
$pdf->output();
?>
