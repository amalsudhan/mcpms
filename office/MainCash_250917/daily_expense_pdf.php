<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$expense_index=$_REQUEST['expense_index'];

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
			$this->SetWidths(array(180));
			$this->SetFont('times','B',12);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Services"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln();
$pdf->SetFont('times','B',10);
$pdf->SetWidths(array(180));
$pdf->SetAligns(array('L'));
$pdf->Row(array("Cash Issue"),0); 
$pdf->Row(array("-------------------------------------------------------------------------------------------------------"),0); 
$pdf->SetFont('times','',10);
$qry=pg_query($conn,"SELECT  edate, etype, amount, person, remarks, 
       						refno,(case status when 'P' then 'Pending' when 'C' then 'Completed' end) as status
  							FROM accounts.daily_expense_d where 
								    expense_index='$expense_index'");
if($row=pg_fetch_object($qry))
{
		$edate=getdisplaydate($row->edate);
		$etype=$row->etype;
		$amount=$row->amount;
		$person=$row->person;
		$remarks=$row->remarks;
		$refno=$row->refno;
		$status=$row->status;
		
}
$pdf->SetWidths(array(50,10,120));
$pdf->SetAligns(array('L','C','L'));
$pdf->Row(array("Ref No.",":",$refno),0);
$pdf->Row(array("Type",":",$etype),0);
$pdf->Row(array("Expense Date",":",$edate),0);
$pdf->Row(array("Amount",":",$amount),0);
$pdf->Row(array("Person (Remitter)",":",$person),0);
$pdf->Row(array("Remarks",":",$remarks),0);
$pdf->SetFont('times','B',10);
$pdf->SetWidths(array(180));
$pdf->SetAligns(array('L'));
$pdf->Row(array("-------------------------------------------------------------------------------------------------------"),0); 
$pdf->Row(array("Remitted to Bank"),0);

//$pdf->Row(array("Supplier",":",$supplier,"Received Date",":",$rec_date),0);

$pdf->output();
?>
