<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$categry=$_REQUEST['categ'];
$type=$_REQUEST['type'];
$srvalue=$_REQUEST['svalue'];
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
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							$this->SetFont('','B','9');
							$this->SetWidths(array(15,25,35,20,15,40,30));
	                        $this->SetAligns(array('C','C','C','C','C','C'));
	                        $this->Row(array("Sl No.","Product Id","Product Name","HSN Code","Product Type","Chemical Name","Company"),0);
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L','L','L'));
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
			
			$data_head1=array($title);
			
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Ln();
			$this->Row(array("Product Details"),0); 
			$this->Row($data_head1,0); 
			$this->Ln();
			$data_head1=array("Sl No.","Product Id","Product Name","HSN Code","Product Type","Chemical Name","Company");
			$this->SetWidths(array(15,25,35,20,15,40,30));
			$this->SetAligns(array('C','C','C','C','C','C','C'));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L','L','L','L','L','L'));
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$table_quey="select * from parameter.product_m";
if($categry!=0 &&  $type && $srvalue)
{
	if($type==1)
	{
		$strup = strtoupper($srvalue);
		$strlw = strtolower($srvalue);
		$strfir = ucfirst($srvalue);
		if($categry==1)
			$table_quey.="  where product_id like '$strup%' or product_id like '$strlw%' or product_id like '$strfir%'";
		else
		if($categry==2)
			$table_quey.="  where description like '$strup%' or description like '$strlw%' or description like '$strfir%'";
	}
	else
	{
		$strup = strtoupper($srvalue);
		$strlw = strtolower($srvalue);
		$strfir = ucfirst($srvalue);
		if($categry==1)
			$table_quey.="  where product_id='$strup' or product_id='$strlw' or product_id='$strfir'";
		else
		if($categry==2)
			$table_quey.="  where description='$strup' or description='$strlw' or description='$strfir'";
		
	
	}
	
}
$table_quey.=" order by description";
$qury_row=pg_query($conn,$table_quey);
$sl=1;
$pdf->SetFont('','','8');
while($row=pg_fetch_object($qury_row))
{
		
		$product_id=$row->product_id;
		$description=$row->description;
		$comp_id=$row->comp_id;
		$ptype=$row->ptype;
		$hsn_code=$row->hsn_code;
		$comp_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$comp_id'");
		$chemical=$row->chemical_name;
		$pdf->SetAligns(array('L','L','L','L','L','L','L'));
		$pdf->SetWidths(array(15,25,35,20,15,40,30));
		$pdf->Row(array($sl,$product_id,$description,$hsn_code,$ptype,$chemical,$comp_name),0);
		$sl++;
}


$pdf->output();
?>
