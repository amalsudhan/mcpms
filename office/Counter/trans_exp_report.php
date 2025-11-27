<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$CurUsId=getCurUserId();
$expir_indx=$_REQUEST['expir_indx'];
$userid=getAfield($conn,"userid","counter.counter_damaged_stock_m","where cdamage_index='$expir_indx'");
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		$employ_name=$Rows->employeename;
	}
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
						$this->SetWidths(array(10,45,10,30,25,20,18,12,20));
						$this->SetAligns(array('C','L','L','L','L','L','L','L','L'));

						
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
			//$this->Cell(0,10,'Prepared by :'.$employ_name,0,0,'L');
			// Position at 1.5 cm from bottom
			$this->SetY(-15);
			// Arial italic 8
			$this->SetFont('Arial','I',8);
			// Page number
			
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			//$this->Cell(0,10,'Date :'.$curnt_date,0,0,'R');
		}
		function Header()
		{
			//$this->WriteHTML(utf8_decode($heading));  
			global $title;
			global $radio;
			
			$data_head1=array($title);
			
			$this->SetWidths(array(180));
			$this->SetFont('times','B',9);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			
		 }
}

$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(3);
$pdf->SetFont('','B','9');
$pdf->SetAligns(array('C'));
$pdf->SetWidths(array(50));
$pdf->Row(array("Transfer To Expiry Godown"),0);
//$pdf->Line(10, 30, 220-20, 30);
$pdf->SetAligns(array('L','L','L','L'));
$pdf->SetWidths(array(20,35,12,30));
$pdf->Ln(3);
$cdamage_id=getAfield($conn,"cdamage_id","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$date=getAfield($conn,"cdamage_date","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$dis_date=getdisplaydate($date);
$pdf->Row(array("Transfer Id :",$cdamage_id,"Date :",$dis_date),0);
$pdf->SetAligns(array('L','L'));
$pdf->SetWidths(array(20,40));
$dtype=getAfield($conn,"dtype","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$dtype_dis=getAfield($conn,"categoryname","parameter.category","where categoryshort='$dtype'");

$remarks=getAfield($conn,"remarks","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$total=getAfield($conn,"total","counter.counter_damaged_stock_m","where cdamage_index=$expir_indx");
$pdf->Row(array("Type :",$dtype_dis),0);
$pdf->SetFont('','B','9');
$pdf->SetWidths(array(10,45,10,30,25,20,18,12,20));
		$pdf->SetAligns(array('C','L','L','L','L','L','L','L','L'));

$pdf->Row(array("Sl No.","Product Name","Type","Comp Id","Batch Id","Expiry","Rate","Qty","Amount(Rs)"),1);
$sql_product="select * from counter.counter_damaged_stock_d where cdamage_index='$expir_indx' order by cdamage_dep_index";
$sl=1;
$pdf->SetFont('','','10');
$qury_row=pg_query($conn,$sql_product);
while($row=pg_fetch_object($qury_row))
{
		
		$product_index=$row->product_index;
		$batch_id=$row->batch_id;
		$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
		$expiry_date=$row->expiry_date;
		$dis_expir=getdisplaydate($expiry_date);
		$rate=$row->rate;
		$quantity=$row->quantity;
		$amount=$quantity*$rate;
		$pdf->SetWidths(array(10,45,10,30,25,20,18,12,20));
		$pdf->SetAligns(array('C','L','L','L','L','L','L','L','L'));

		$pdf->Row(array($sl,$description,$ptype,$comp_id,$batch_id,$dis_expir,$rate,$quantity,$amount),1);
		$sl++;
		$total1=$total1+$amount;
		
}
$pdf->SetWidths(array(157,27));
$pdf->SetAligns(array('C','R'));
$pdf->SetFont('','B','10');
$pdf->Row(array("Total ",$total1),0);
$pdf->Ln(3);
$pdf->SetFont('','B','9');
$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(30));
$pdf->Cell(0,10,'Prepared by :'.$employ_name,0,0,'L');
$pdf->Ln(5);
$pdf->SetFont('','','9');

$pdf->SetAligns(array('L','L','L'));
$pdf->SetWidths(array(50,50,50));
//$pdf->Row(array("Pharmacy Supervisor ","Officer-In-Charge","Supdt.& Secretary"),0);
$pdf->Ln(5);
$pdf->SetFont('','B','9');
$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(80));
$pdf->output();
?>
