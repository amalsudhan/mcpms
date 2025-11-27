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
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hostpital, Trivandrum"),0); 
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("Supplier Details"),0); 
			$this->Row($data_head1,0); 
			$this->Ln();
			$this->SetFont('times','B',9);
			$data_head1=array("Sl No.","Supplier Id","Supplier Name","Address","Phone","Licence");
			$this->SetWidths(array(15,25,50,50,30,25));
			$this->SetAligns(array('C','L','C','C','C','C'));
			$this->Row($data_head1); 
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$table_quey="select * from parameter.supplier_m";
if($categry!=0 &&  $type && $srvalue)
{
	if($type==1)
	{
		$strup = strtoupper($srvalue);
		$strlw = strtolower($srvalue);
		$strfir = ucfirst($srvalue);
		if($categry==1)
			$table_quey.="  where sup_id like '$strup%' or sup_id like '$strlw%' or sup_id like '$strfir%'";
		else
		if($categry==2)
			$table_quey.="  where supplier_name like '$strup%' or supplier_name like '$strlw%' or supplier_name like '$strfir%'";
	}
	else
	{
		$strup = strtoupper($srvalue);
		$strlw = strtolower($srvalue);
		$strfir = ucfirst($srvalue);
		if($categry==1)
			$table_quey.="  where sup_id='$strup' or sup_id='$strlw' or sup_id='$strfir'";
		else
		if($categry==2)
			$table_quey.="  where supplier_name='$strup' or supplier_name='$strlw' or supplier_name='$strfir'";
		
	
	}
	
}
$table_quey.=" order by supplier_name";
$qury_row=pg_query($conn,$table_quey);
$sl=1;
$pdf->SetFont('','','8');
while($row=pg_fetch_object($qury_row))
{
		
		//$comp_index=$row->comp_index;
		$sup_id=$row->sup_id;
		$supplier_name=$row->supplier_name;
		$address=$row->address;
		$phone=$row->phone;
		$license=$row->license;
		$pdf->SetAligns(array('C','C','L','L','C','C'));
		$pdf->SetWidths(array(15,25,50,50,30,25));
		$pdf->SetFont('','','6');
		$pdf->Row(array($sl,$sup_id,$supplier_name,$address,$phone,$license),0);
		$sl++;
}


$pdf->output();
?>
