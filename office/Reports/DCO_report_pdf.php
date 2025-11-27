<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/********************************************************/
$CurUsId=getCurUserId();

$startdate=getdbdate($_GET['startdate']);
$enddate=getdbdate($_GET['enddate']);

$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}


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
						$this->SetFont('','','10');
						$this->SetWidths(array(20,30,25,40,30,25,40));
						$this->SetAligns(array('L','L','L','L','L','L','L'));
					//$this->SetAligns(array('L','L','L','L','L','R'));
											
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
			global $db_from;
			global $db_to;
			$conn=dbconnect();
			
			
			$data_head1=array($title);
			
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
			$this->Row(array("Deleted Automatic Counter Orders"),0);
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

 $qry=" select * from godown.delete_aco where delete_date between '$startdate' and '$enddate'";

$pdf_qry=pg_query($conn,$qry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('','B','10');
	$pdf->SetWidths(array(20,30,25,40,30,25,40));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
	$pdf->Row(array("Sl No.","Delete ID","Delete Date","Order NO","Comp ID","Order Date","User Name"),0);
	
	
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		$delete_id=$Rows->delete_id;
		$delete_date=$Rows->delete_date;
		$delete_date=getdisplaydate($delete_date);
		$corder_id=$Rows->corder_id;
		$corder_index=$Rows->corder_index;
		$userid=$Rows->userid;
		$username=getAfield($conn,"employeename","security.userdetails","where userid=$userid " );
		$corder_date=getAfield($conn,"corder_date","counter.counter_order_m","where corder_id='$corder_id' " );
		$corder_date=getdisplaydate($corder_date);
		$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index in
		(select product_index from counter.counter_order_d where corder_index=$corder_index) order by product_index limit 1 " );
		//$supplier_id=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$supplier_index");
		
		$pdf->SetFont('','','10');
	    $pdf->SetWidths(array(20,30,25,40,30,25,40));
	    $pdf->SetAligns(array('L','L','L','L','L','L','L'));
		$pdf->Row(array($sl,$delete_id,$delete_date,$corder_id,$comp_id,$corder_date,$username),0);
		$sl++;
		$category=1;
		
		
	}
	
	}
$pdf->output();
?>
