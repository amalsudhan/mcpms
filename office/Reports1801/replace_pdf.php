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
$date1=$_REQUEST['datep1'];
$title_exp=$_SESSION['title_replace'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
$distributor=$_SESSION['distributor'];
if($date2)
		$db_from=getdbdate($date2);
$qry_bad=$_SESSION['replaced'];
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
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							$this->SetFont('','B','9');
							
							$this->SetWidths(array(10,18,40,20,23,18,15,25));
							$this->SetAligns(array('L','L','L','L','L','L','L','L'));
							$this->Row(array("Sl No.","Invoice Date","Invoice Number","Product Name","Batch Id","Exp Date","Replaced Quantity","Amount"),1);
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L'));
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
						
			$title_exp=$_SESSION['title_replace'];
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
			 $this->SetFont('','B','10');
			$this->Cell(0,10,'Replaced Items Report',0,1,'L');
			$this->Ln(2);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));
			
			$this->Row(array($title_exp),0);
				
			$this->Ln(3);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
if($date1)
{
$pdf_qry=pg_query($conn,$qry_bad);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(10,18,40,20,23,18,15,25));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L'));
	$pdf->Row(array("Sl No.","Invoice Date","Invoice Number","Product Name","Batch Id","Exp Date","Replaced Quantity","Amount"),1);
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		
		$batch_id=$Rows->batch_id;
		$product_index=$Rows->product_index;
		$invoiceno=$Rows->invoiceno;
		$expiry_date=$Rows->expiry_date;
		$dis_exp=getdisplaydate($expiry_date);
		$replaced=$Rows->replaced;
		$invoice_index=$Rows->invoice_index;
		$cr=$Rows ->cr;
		$comp_id=getAfield($conn,"comp_id","godown.purchase_invoice_m","where invoice_index=$invoice_index");
		$desc=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		$qry_new = pg_query($conn, "select invoice_date from godown.purchase_invoice_m where invoice_index=$invoice_index");
		if($row = pg_fetch_object($qry_new)) 
		 $invoice_date = $row ->invoice_date;
		 $dis_invoice_date=getdisplaydate($invoice_date);
		
		$Amount=$cr * $replaced;
		$tot_amnt=$tot_amnt+$Amount;
		$pdf->SetFont('','','8');
		$pdf->SetWidths(array(10,18,40,20,23,18,15,25));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','R'));
		$category=1;
		$pdf->Row(array($sl,$invoice_date,$invoiceno,$desc,$batch_id,$dis_exp,$replaced,$Amount),1);
		$sl++;
		
	}
	
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(144,25));
		$pdf->SetAligns(array('R','R'));
		$pdf->Row(array("Total",$tot_amnt),1);
	
	}
}
$pdf->output();
?>
