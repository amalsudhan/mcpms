<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$reportQry=$_SESSION['sal_pdf'];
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
							$this->SetWidths(array(15,45,60,20,15));
							$this->SetAligns(array('C','C','C','C','C'));
							$this->Row(array("Sl No.","Product Name","Manufacturer","Batch ID","Quantity"),1);					
							$this->SetFont('','','8');
							$this->SetAligns(array('C','L','L','L','L'));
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
			$this->SetWidths(array(180));
			//$title=$_SESSION['title'];
			$this->SetFont('times','B',12);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Services"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);			
			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			$this->Row(array("CURRENT STOCK DETAILS"),0); 

			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			//$this->Row(array($title),0);
				
			$this->Ln(5);
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(25);		
$sl=1;
$qry_rslt=pg_query($conn,$reportQry);
if(pg_num_rows($qry_rslt))
{
			$pdf->SetAligns(array('C','C','C','C','C'));
			$pdf->SetFont('times','',10);
			$data_head1=array("Sl No.","Product Name","Manufacturer","Batch ID","Quantity");
			$pdf->SetWidths(array(15,45,60,20,15));
			$pdf->Row($data_head1); 
			$pdf->SetAligns(array('C','L','L','L','L'));
		while($row=pg_fetch_object($qry_rslt))
		{

				$product_id=$row->product_id;
				$product_index=$row->product_index;
				$pdt_name=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
				$comp_index =getAfield($conn,"comp_index","parameter.product_m","where product_index='$product_index'");
				$manufacturer =getAfield($conn,"company_name","parameter.company_m","where comp_index='$comp_index'");
				$batchid=$row->batch_id;
				$qtyin= $row -> qty_in;
				$qtyout= $row -> qty_out;
				$quantity=($qtyin-$qtyout);
				$pdf->SetFont('times','',8);
				$data=array($sl,$pdt_name,$manufacturer,$batchid,$quantity);
				$pdf->Row($data,1);
					$sl++;
							$category=1;
		}
		
}
else
{
		$pdf->SetWidths(array(180));
		$pdf->SetAligns(array('C'));
		$pdf->Row(array("Data is not available"),1);
}
$pdf->output();
?>
