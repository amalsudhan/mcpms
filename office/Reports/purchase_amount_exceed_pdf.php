<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/******************************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
{
	 $employ_name=$Rows->employeename;
}
$date1=$_REQUEST['datep1'];
if($date1)
	$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
	$db_to=getdbdate($date2);
/******************************************************************/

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
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						$this->SetWidths(array(12,50,30));
						$this->SetAligns(array('L','L','R'));
						$this->Row(array("Sl No.","Company","Total Taxable"),1);
						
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
			$conn=dbconnect();
			$date1=$_REQUEST['datep1'];
			$date2=$_REQUEST['datep2'];
			
			$data_head1=array($title);
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetAligns(array('C'));
			$this->Row(array($sel_set),0);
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
			if($date1 && $date2)
				$this->Row(array("Purchase Amount Exceed 5000000 From $date1 To $date2"),0);
			else
				$this->Row(array("Purchase Amount Exceed 5000000 From $date1 To $date2"),0);
			$this->Ln(5);
			
			$this->SetFont('','B','9');
			$this->SetWidths(array(12,50,30));
			$this->SetAligns(array('L','L','R'));
			$this->Row(array("Sl No.","Company","Total Taxable"),1);
	
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();


//459 ALLIANCE
//

if($db_from && $db_to)
{
	$qry1="SELECT * from parameter.supplier_m  order by sup_id asc";
	$pdf_qry=pg_query($conn,$qry1);
	$sl=1;
	// while($Rows=pg_fetch_object($pdf_qry))
	// {
	// 	$sup_id=$Rows->sup_id;	
	// 	$sup_index=$Rows->sup_index;	
	// 	$sql="SELECT ROUND(sum(amount-(qty::numeric * supplier_rate::numeric) * ((cgst::numeric + sgst::numeric) / 100)),2) AS total 
	// 	from godown.purchase_invoice_d where  invoice_index in (select invoice_index from godown.purchase_invoice_m where app_status=3 and invoice_date between '$db_from' and '$db_to' and sup_index=$sup_index)";	
	// 	$sql_res=pg_query($conn,$sql);	
	// 	$rows=pg_fetch_object($sql_res);
	// 	$total=$rows->total;	
	// 	if($total>5000000){
	// 		$pdf->SetFont('','B','9');
	// 		$pdf->SetWidths(array(12,50,30));
	// 		$pdf->SetAligns(array('L','L','R'));
	// 		$pdf->Row(array($sl,$sup_id,$total),1);
	// 		$sl++;
	// 	}
		
	// }

	while($Rows=pg_fetch_object($pdf_qry))
	{
		$sup_taxable_total=0;
		$sup_id=$Rows->sup_id;	
		$sup_index=$Rows->sup_index;	
		$sql="select amount,invoiceno,invoice_index from godown.purchase_invoice_m where app_status=3 and rec_date between '$db_from' and '$db_to' and sup_index=$sup_index";	
		$sql_res=pg_query($conn,$sql);	
		while($rows=pg_fetch_object($sql_res)){
			$amount=$rows->amount;
			$invoiceno=$rows->invoiceno;
			$invoice_index=$rows->invoice_index;

			$sql_tax="select round(qty*(supplier_rate*sum(cast(cgst as integer)+cast(sgst as integer)+cast(igst as integer)+cast(ugst as integer))/100),4) as tax_amount from godown.purchase_invoice_d where invoice_index='$invoice_index' group by supplier_rate,qty,product_index";
			$tax_res=pg_query($conn,$sql_tax);
			$tot_tax_amount=0;
			$taxable_amount=0;
			while($tax_row=pg_fetch_object($tax_res))
			{
				$tax_amount=$tax_row->tax_amount;
				$tot_tax_amount=$tot_tax_amount+$tax_amount;
			}
			$taxable_amount=$amount-$tot_tax_amount;

			$sup_taxable_total=$sup_taxable_total+$taxable_amount;	
		}
		

			if($sup_taxable_total>5000000){
				$pdf->SetFont('','B','9');
				$pdf->SetWidths(array(12,50,30));
				$pdf->SetAligns(array('L','L','R'));
				$pdf->Row(array($sl,$sup_id,$sup_taxable_total),1);
				$sl++;
			}
	}
	
}
$pdf->output();
?>
