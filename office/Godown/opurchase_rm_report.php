<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$purch_rm_index=$_REQUEST['purch_rm_index'];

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
			$this->SetFont('times','B',10);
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
$pdf->Row(array("Raw Meterial Purchase Details"),0);
//$pdf->Line(10, 30, 200-20, 30);
$pdf->SetFont('','','8');
$pdf->SetAligns(array('L','L','L','L'));
$pdf->SetWidths(array(25,35,20,30));
$pdf->Ln(3);
$purchase_no=getAfield($conn,"purchase_no","godown.rm_purchase_m","where purchase_id=$purch_rm_index");
$date=getAfield($conn,"puchase_date","godown.rm_purchase_m","where purchase_id=$purch_rm_index");
$dis_date=getdisplaydate($date);
$pdf->Row(array("Purchase No :",$purchase_no,"Date :",$dis_date),0);
$purchase_details=getAfield($conn,"purchase_details","godown.rm_purchase_m","where purchase_id=$purch_rm_index");
$remarks=getAfield($conn,"remarks","godown.rm_purchase_m","where purchase_id=$purch_rm_index");
$pdf->Row(array("Purchase Detail :",$purchase_details,"Remarks :",$remarks),0);
$pdf->SetFont('','B','8');
$pdf->SetWidths(array(15,60,15,15,15));
$pdf->SetAligns(array('C','L','C','C','C'));
$pdf->Row(array("Sl No.","Meterial","Quantity","Unit","Total Cost"),0);
$sql_product="select * from godown.rm_purchase_d where purchase_id='$purch_rm_index' order by purchase_dep_id";
$sl=1;
$pdf->SetFont('','','8');
$qury_row=pg_query($conn,$sql_product);
while($row=pg_fetch_object($qury_row))
{
		
		$material=$row->material;
		$quantity=$row->quantity;
		$unit=$row->unit;
		$material_cost=$row->material_cost;
		$pdf->SetWidths(array(15,60,15,15,15));
		$pdf->SetAligns(array('C','L','C','C','C'));

		$pdf->Row(array($sl,$material,$quantity,$unit,$material_cost),0);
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
$pdf->SetWidths(array(50,50,50));
$pdf->Row(array("Pharmacy Supervisor ","Officer-In-Charge","Supdt.& Secretary"),0);
$pdf->Ln(5);

$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(30));
$pdf->Row(array("Remarks :-"),0);
$pdf->output();
?>
