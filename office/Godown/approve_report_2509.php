<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$CurUsName=$_SESSION['kelerpuser'];
$order_indx=$_REQUEST['ord_index'];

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
						$this->Ln(5);
						$this->SetFont('','B','11');
						$this->SetAligns(array('L'));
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
			$this->SetFont('times','B',17);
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
$pdf->SetFont('','','15');
$pdf->SetAligns(array('C'));
$pdf->SetWidths(array(180));
$pdf->Row(array("Purchase Order"),0);
//$pdf->Line(10, 30, 220-20, 30);
$pdf->SetFont('','','11');
$pdf->SetAligns(array('R','L','R','L'));
$pdf->SetWidths(array(25,35,90,30));
$pdf->Ln(3);
$order_id=getAfield($conn,"order_id","godown.godown_order_m","where order_index=$order_indx");
$date=getAfield($conn,"ord_date","godown.godown_order_m","where order_index=$order_indx");
$dis_date=getdisplaydate($date);
$pdf->Row(array("Order Id :",$order_id,"Date :",$dis_date),0);
$pdf->SetAligns(array('R','L'));
$pdf->SetWidths(array(25,60));
$supplier_index=getAfield($conn,"supplier_index","godown.godown_order_m","where order_index=$order_indx");
$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$supplier_index");
$pdf->Row(array("Supplier :",$supplier_name),0);
$pdf->Ln(5);
$pdf->SetFont('','B','12');
$pdf->SetWidths(array(15,75,22,25));
$pdf->SetAligns(array('C','L','C','C'));
$pdf->Row(array("Sl No.","Descrption","Quantity","Net Rate"),0);
$invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_m","where sup_index=$supplier_index");
$sql_product="select * from godown.godown_order_d where order_index='$order_indx' order by order_dep_index";
$sl=1;
$pdf->SetFont('','','11');
$qury_row=pg_query($conn,$sql_product);
while($row=pg_fetch_object($qury_row))
{
		
		$product_index=$row->product_index;
		$invoiceno=$row->invoiceno;
		$sup_index=getAfield($conn,"sup_index","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
		$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
		//$net_rate=getAfield($conn,"supplier_rate","godown.purchase_invoice_d","where product_index=$product_index and invoiceno='$invoiceno'");
		$net_rate=getAfield($conn,"cr","godown.purchase_invoice_d","where product_index=$product_index and invoiceno='$invoiceno'");
		$net_rate=round($net_rate,2);
		$quantity=$row->quantity;
		$cost=$quantity*$net_rate;
		$pdf->SetWidths(array(15,75,15,25));
		$pdf->SetAligns(array('C','L','C','R'));
		if($sup_index==$supplier_index)
		{
		$newcost=$cost;
		$pdf->Row(array($sl,$description,$quantity,$net_rate),0);
		$sl++;
		$total=$total+$cost;
		}
		else
		{
		$newcost=0;
		$pdf->Row(array($sl,$description,$quantity,$net_rate),0);
		$sl++;
		//$total=0;
		$total=$total+$cost;
		}
		//$pdf->Row(array($sl,$description,$quantity,$newcost),1);
		//$sl++;
		//$total=$total+$cost;
		
}
$pdf->SetWidths(array(105,25));
$pdf->SetAligns(array('C','R'));
$pdf->SetFont('','B','11');
$pdf->Row(array("Total ",$total),0);
$pdf->Ln(3);
$pdf->SetFont('','B','11');
$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(55));
$pdf->Row(array("Prepared By :$CurUsName"),0);
$pdf->Ln(5);
$pdf->SetFont('','','11');
$pdf->SetAligns(array('L','L','L'));
$pdf->SetWidths(array(50,50,50));
$pdf->SetFont('','','12');
$pdf->Row(array("Pharmacy Supervisor ","Officer-In-Charge","Supdt.& Secretary"),0);
$pdf->Ln(15);
$pdf->SetFont('','B','11');
$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(80));
$pdf->Row(array("NB :1  Subjected to all Offers and discounts"),0);
$pdf->Row(array("    2  Net Rate Inclusive Of All Taxes"),0);
$pdf->output();
?>
