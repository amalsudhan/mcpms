<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_from=getdbdate($date2);
$qry=$_SESSION['qry_sale'];
$rprt_typ=$_REQUEST['rprt'];
$search_by=$_SESSION['search_by'];
$search_type=$_SESSION['search_type'];
$search_value=$_REQUEST['serch_val'];
//$rprt_typ=$_SESSION['rprt_typ'];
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
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							
							
							if($rprt_typ==1)
							{
							$this->SetFont('','B','9');
							$this->SetWidths(array(20,60,25,25,25,25));
							$this->SetAligns(array('C','C','C','C','C','C'));
							$this->Row(array("Sl No.","Product Name","Type","Company Id","Sales Count","Amount"),0);
							$this->SetFont('','','7');
							$this->SetAligns(array('L','L','L','L','L','R'));
							}
							else
							{
							$this->SetFont('','B','9');
							$this->SetWidths(array(10,50,15,20,28,30,18,10,15));
							$this->SetAligns(array('C','C','C','C','C','C','C','C','C'));
							$this->Row(array("Sl No.","Product Name","Type","Company Id","Batch Id","Bill No","Bill Date","Sales qty","Amount"),0);
							$this->SetFont('','','7');
							$this->SetAligns(array('L','L','L','L','L','L','L','L','R'));
							}
							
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
			//$this->WriteHTML(utf8_decode($heading));  
			global $title;
			global $radio;
			$conn=dbconnect();
			$date1=$_REQUEST['datep1'];
			
			$date2=$_REQUEST['datep2'];
			
			$data_head1=array($title);
			$countr_indx=$_REQUEST['countr'];
			if($countr_indx)
			$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
			$title_cnd=$_SESSION['title_cnd'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			if($date1 && $date2)
			{
				if($search_value)
				$this->Row(array("Item Wise Sales Reports Of $countr_id From $date1 To $date2 and ".$title_cnd),0);
				else
				$this->Row(array("Item Wise Sales Reports Of $countr_id From $date1 To $date2"),0);
			}
			else
			{
				if($search_value)
				$this->Row(array("Item Wise Sales Reports Of $countr_id, $date1 and ".$title_cnd),0);
				else
				$this->Row(array("Item Wise Sales Reports Of $countr_id, $date1"),0);
			}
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
	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(20,60,25,25,25,25));
	$pdf->SetAligns(array('L','L','L','L','R','R'));
	if($rprt_typ==1)
	$pdf->Row(array("Sl No.","Product Name","Type","Company Id","Sales Count","Amount"),0);
	else
	{
	$pdf->SetWidths(array(10,50,15,20,28,30,18,10,15));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','R'));
	$pdf->Row(array("Sl No.","Product Name","Type","Company Id","Batch Id","Bill No","Bill Date","Sales qty","Amount"),0);
	}
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		if($rprt_typ==1)
		$count=$Rows->tota;
		else
		$batch_id=$Rows->batch_id;
		$product_index=$Rows->product_index;
		$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
		$billno=$Rows->billno;
		$billdate1=getAfield($conn,"bill_date","counter.sales_m","where billno='$billno'");
		$billdate=getdisplaydate($billdate1);
		$sum_total=$sum_total+$count;
		
		$amount=$Rows->amount;
		$tot_amnt1=$tot_amnt+$amount;
		$tot_amnt=round($tot_amnt1,2);
		$sales1=$Rows->quantity;
		$sales=intval($sales1);
		$sum_total1=$sum_total1+$sales;
		$pdf->SetFont('','','7');
		
		if($rprt_typ==1)
		{
		$pdf->SetWidths(array(20,60,25,25,25,25));
		$pdf->SetAligns(array('L','L','L','L','R','R'));
		$pdf->Row(array($sl,$description,$ptype,$mfgr,$count,$amount),0);
		}
		else
		{
		$pdf->SetWidths(array(10,50,15,20,28,30,18,10,15));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','R'));
		$pdf->Row(array($sl,$description,$ptype,$mfgr,$batch_id,$billno,$billdate,$sales,$amount),0);
		}
		$sl++;
		$category=1;
	}
	if($rprt_typ==1)
	{
		$pdf->SetFont('','B','10');
		$pdf->SetWidths(array(130,25,25));
		$pdf->SetAligns(array('C','R','R'));
		$pdf->Row(array("Total",$sum_total,$tot_amnt),0);
	}
	if($rprt_typ==2)
	{
		$pdf->SetFont('','B','10');
		$pdf->SetWidths(array(154,21,21));
		$pdf->SetAligns(array('C','R','R'));
		$pdf->Row(array("Total",$sum_total1,$tot_amnt),0);
	}
	}
}
$pdf->output();
?>
