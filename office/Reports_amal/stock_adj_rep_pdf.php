<?php
if(!isset($_SESSION)) session_start();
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

$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_from=getdbdate($date2);
$qry=$_SESSION['table_qry_stock_adj'];
$countr_indx=$_REQUEST['counter'];
/********************************************************/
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
				global $category;
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							$this->SetFont('','B','9');
							$this->SetWidths(array(10,15,20,30,15,15,15,20,10,15,10,10));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
							$this->Row(array("Sl No.","Ref.No","Date","Product Name","Type","Batch","Mfgr","Expiry","Rate","Counter","Quantity","Adj.Qty"),1);
							$this->SetFont('','','9');
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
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
			$conn=dbconnect();
			$date1=$_REQUEST['datep1'];
			
			$date2=$_REQUEST['datep2'];
			
			$data_head1=array($title);
			$countr_indx=$_REQUEST['counter']; 
			if($countr_indx)
			$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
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
			//if($date1 && $date2)
			$this->Row(array("Stock Adjustment Details Of $countr_id From $date1 To $date2"),0);
			//else
			//$this->Row(array("Nearing expiry at counter Details Of $countr_id And Date $date1"),0);
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
if($date1)
{
$pdf_qry=pg_query($conn,$qry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	/*$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(10,35,25,25,25,25,20,20));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L'));
	$pdf->Row(array("Sl No.","Product Name","Type","Batch","Company","Expiry","Quantity","C.Rate"),1);*/
	$pdf->SetWidths(array(10,15,20,30,15,15,15,20,10,15,10,10));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
	$pdf->Row(array("Sl No.","Ref.No","Date","Product Name","Type","Batch","Mfgr","Expiry","Rate","Counter","Quantity","Adj.Qty"),1);
	$pdf->SetFont('','','9');
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
	
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		$san_id=$Rows->san_id;
		$san_index=$Rows->san_index;
		$san_date=getAfield($conn,"san_date","godown.san_m","where san_index='$san_index'");
		$counter=getAfield($conn,"counter_id","godown.san_m","where san_index='$san_index'");
		$dis_san=getdisplaydate($san_date);
		$product_index=$Rows->product_index;
		$batch_id=$Rows->batch_id;
		$expiry_date=$Rows->expiry_date;
		$dis_exp=getdisplaydate($expiry_date);
		$sr=$Rows->sr;
		$product_index=$Rows->product_index;
		$desc=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
		$qty_ordered=$Rows->qty_recorded;
		$actual_qty=$Rows->actual_qty;
		$pdf->SetFont('','','8');
		$pdf->SetWidths(array(10,15,20,30,15,15,15,20,10,15,10,10));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
		//$sum_total=$sum_total+$amount;
		$pdf->Row(array($sl,$san_id,$dis_san,$desc,$ptype,$batch_id,$mfgr,$dis_exp,$sr,$counter,$qty_ordered,$actual_qty),1);
		$sl++;
		$category=1;
	}
	/*$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(155,25));
	$pdf->SetAligns(array('R','R'));
	$pdf->Row(array("Total",$sum_total),1);*/
	}
}
$pdf->output();
?>
