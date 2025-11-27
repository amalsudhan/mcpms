<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$id=$_GET['id'];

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
								$this->SetWidths(array(15,60,15,25,25,25,15));
								$this->SetAligns(array('C','C','C','C','C','C','C'));
								$this->Row(array("SL No.","Product ","Type","Batch No.","SR","Expiry","Rec. Qty"));
								$this->SetAligns(array('R','L','L','L','R','R','R'));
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
			$data_head1=array($title);
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Service"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','BU',8);
			$this->Row(array("Godown Receipt Details From Refund Counter"),0); 
			$this->SetFont('times','',8);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln();
$qry=pg_query($conn,"SELECT  receipt_id, receipt_date, intend_id
									FROM godown.godown_receipt_m where receipt_index = $id");
if($row=pg_fetch_object($qry))
{
		$receipt_id=$row->receipt_id;
		$receipt_date=getdisplaydate($row->receipt_date);
		$intend_id = $row -> intend_id;
}
$pdf->SetWidths(array(30,10,30,30,10,30));
$pdf->SetAligns(array('L','C','L','L','C','L'));
$pdf->Row(array("Receipt No.",":",$receipt_id,"Receipt Date",":",$receipt_date),0);
$pdf->Row(array("Intend No.",":",$intend_id,"","",""),0);
$pdf->SetWidths(array(180));
$pdf->SetAligns(array('C'));
$pdf->SetFont('times','BU',9);
$pdf->Row(array("Product Details"),0);
$pdf->Ln();
$pdf->SetFont('times','B',9);
$data=array("SL No.","Product ","Type","Batch No.","SR","Expiry","Rec. Qty");
$pdf->SetWidths(array(15,60,15,25,25,25,15));
$pdf->SetAligns(array('C','C','C','C','C','C','C'));
$pdf->Row($data);
$qry=pg_query($conn,"SELECT  product_index, 
									case when product_index is not null then (select description from parameter.product_m where product_index = godown.godown_receipt_d.product_index) end as product,
									case when product_index is not null then (select ptype from parameter.product_m where product_index = godown.godown_receipt_d.product_index) end as ptype,
									 batch_id, sr, expiry_date, qty
									FROM godown.godown_receipt_d where receipt_index = $id  ");
$sl = 0;					
while($row=pg_fetch_object($qry))
{
		
		$category=1;
		$pdf->SetFont('times','',8);
		$pdf->SetWidths(array(15,60,15,25,25,25,15));
		$pdf->SetAligns(array('R','L','L','L','R','R','R'));
		$sl++;
		$product=$row->product;
		$ptype=$row->ptype;
		$batch_id=$row->batch_id;
		$sr=$row->sr;
		$expiry_date=getdisplayexpiry($row->expiry_date);
		$quantity=$row->qty;
		$data=array($sl,$product,$ptype,$batch_id,$sr,$expiry_date,$quantity);
		$pdf->Row($data);
		
}
$pdf->output();
?>
