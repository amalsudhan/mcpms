<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/**********************************************************/

$counter_id=$_REQUEST['countr'];
$date1=$_REQUEST['datep1'];
if($date1)
$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
$db_from=getdbdate($date2);
/**********************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
/**********************************************************/
 $qry=$_SESSION['qry_item_issu'];
 $search_by=$_SESSION['search_by'];
 if($search_by==1)
 { $search_by="Product Id"; }
  if($search_by==2)
 { $search_by="Description"; }
  if($search_by==3)
 { $search_by="Product Type"; }
  if($search_by==4)
 { $search_by="Chemical Name"; }
 if($search_by==5)
 { $search_by="Comp Id"; }
 
  $search_type=$_SESSION['search_type'];
  $search_value=$_REQUEST['serch_val'];
//$rprt_typ=$_SESSION['rprt_typ'];
/**********************************************************/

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
							$this->SetFont('','B','8');
							$this->SetWidths(array(10,40,15,25,15,25,20,20,15,10));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L'));
							$this->Row(array("Sl No.","Product Name","Type","Company Id","Issue Date","Counter","Issue Id","Batch","Expiry","Qty"),1);
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L'));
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
			global $date1,$date2,$search_value,$counter_id,$search_by;
			
			$conn=dbconnect();
			$title_cnd=$_SESSION['title_issue_raw'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Ln(1);
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(1);
			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			//$this->SetWidths(array(180));
			$this->SetAligns(array('L'));
			$this->Row(array($title_cnd),0);
			$ptitle="Item Issue Report on : ".$date1."   To   ".$date2;
			$this->Ln(1);
			//$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			//$this->SetWidths(array(180));
			$this->SetAligns(array('L'));
			$this->Row(array($ptitle),0);
			if($search_by)
			{
			 $title_cnd="Search  By  :  ".$search_by;
			}
			$this->Ln(1);
			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetAligns(array('L'));
			$this->Row(array($title_cnd),0);
			if($search_value)
			{
			 $head_sear_val="Search Value  :  ".$search_value;
			}
			$this->Ln(1);
			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetAligns(array('L'));
			$this->Row(array($head_sear_val),0);	
			$this->Ln(3);
			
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
	$pdf->SetFont('','B','8');
	$pdf->SetWidths(array(10,40,15,25,15,25,20,20,15,10));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L'));
	$pdf->Row(array("Sl No.","Product Name","Type","Company Id","Issue Date","Counter","Issue Id","Batch","Expiry","Qty"),1);
	
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		$batch_id=$Rows->batch_id;
		$product_index=$Rows->product_index;
		if($product_index)
		{
			$qry_prodct=pg_query($conn,"select description,ptype,comp_id from parameter.product_m where product_index='$product_index'");
			if($produ=pg_fetch_object($qry_prodct))
			{
				$description=$produ->description;
				$ptype=$produ->ptype;
				$comp_id=$produ->comp_id;
			}
		
		}
		$issue_index=$Rows->issue_index;
		if($issue_index)
		{
			$qry_issu=pg_query($conn,"select issue_date,counter_id,issue_id from godown.counter_issue_m where issue_index='$issue_index'");
			if($issue=pg_fetch_object($qry_issu))
			{
				$issue_date=$issue->issue_date;
				$dis_issue=getdisplaydate($issue_date);
				$issue_id=$issue->issue_id;
				$counter_id=$issue->counter_id;
			}
		}
		$qty_issued=$Rows->qty_issued;
		$expiry_date=$Rows->expiry_date;
		$dis_expire=getdisplaydate($expiry_date);
		
		$tot_qty=$tot_qty+$qty_issued;
		$pdf->SetFont('','','8');
		$pdf->SetWidths(array(10,40,15,25,15,25,20,20,15,10));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','R'));
		
		$pdf->Row(array($sl,$description,$ptype,$comp_id,$dis_issue,$counter_id,$issue_id,$batch_id,$dis_expire,$qty_issued),1);
		$sl++;
		$category=1;
	}
	
	$pdf->SetFont('','B','8');
	$pdf->SetWidths(array(185,10));
	$pdf->SetAligns(array('R','R'));
	$pdf->Row(array("Total Quantity",$tot_qty),1);
	}
}
$pdf->output();
?>
