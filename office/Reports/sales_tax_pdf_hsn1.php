<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");
$conn=dbconnect();
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
{
	 $employ_name=$Rows->employeename;
}

$from_date1=$_GET['fdate'];
$to_date1=$_GET['todate'];
if($from_date1)
$from_date=getdbdate($from_date1);
else
$from_date="";

if($to_date1)
$to_date=getdbdate($to_date1);
else
$to_date="";

$type=$_GET['type'];
if($type==1)
	$str=' product';
elseif($type==2)
	$str=' hsn';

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
		/*function CheckPageBreak($h)
		{
				global $category;
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);

				}
		}*/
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
							$this->SetFont('times','B','8');

							//$this->SetWidths(array(10,18,40,20,23,18,15,25));
							//$this->SetAligns(array('L','L','L','L','L','L','L','L'));
							//$this->Row(array("Sl No.","Invoice Date","Invoice Number","Product Name","Batch Id","Exp Date","Replaced Quantity","Amount"),1);
							$this->SetWidths(array(10,30,20,30,20,40));
							$this->SetAligns(array('L','L','L','L','L','L'));
							$this->Row(array("Sl No.","Bill No","Bill Date","Cancelled Date","Counter","Reason"));
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L'));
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
	/*	function Footer()
		{
			$curnt_date=date('d/m/Y');
			// Position at 1.5 cm from bottom
			$this->SetY(-15);
			// Arial italic 8
			$this->SetFont('Arial','I',8);
			// Page number
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Cell(0,10,'Date :'.$curnt_date,0,0,'R');
		}*/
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
			global $pdate1;
			global $from_date1;
			global $to_date1;
			//$this->WriteHTML(utf8_decode($heading));
			$this->SetWidths(array(180));
			//$title=$_SESSION['title'];
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS PAYING COUNTER"),0);
			$this->SetFont('times','',9);
			$this->Row(array("Medical College Hospital, Trivandrum"),0);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0);
			$this->Ln(3);
			$this->SetAligns(array('C'));
			$this->SetFont('times','B',10);
			$this->Row(array("Sales Tax Report Between ".$from_date1." and ".$to_date1),0);
			$this->SetFont('times','B','8');
			$this->Ln();
			$this->Ln(5);
			$this->SetLeftMargin(20);
			$data_head1=array("Sl","HSN Code","Description","Sales","Amount","GST %","Tax Amount",'Total Amount');
			$this->SetWidths(array(12,23,30,27,27,10,27,27));
			$this->SetAligns(array('L','L','L','L','L','L','L','L'));
			$this->Row($data_head1);
			$this->SetAligns(array('L','L','L','L','L','L','L','L'));

		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(20);
$sl=1;
$pdf->SetFont('times','','8');


$Ex_total_amount=0;
$total_tax_amount=0;
$In_total_amount=0;
$sl=1;

// $salsql="select distinct(product_id) from counter.sales_d where
// bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
// and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))  order by product_id";

$salsql="select distinct(product_id),sum(quantity*mrp) as sum,sum(quantity) as sales,mrp,
					case when product_id is not null then
					(select description from parameter.product_m as p where p.product_id=a.product_id)end as product,
					case when product_id is not null then
					(select hsn_code from parameter.product_m as p where p.product_id=a.product_id)end as hsn
					from counter.sales_d a where
					bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
					and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) group by a.product_id,a.mrp
					order by $str";

$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
						$product_id=trim($row->product_id);
						$description=trim($row->product);
						$qnty=trim($row->sales);
						$hsncode=trim($row->hsn);
						$mrp=trim($row->mrp);
						$sum=trim($row->sum);
					//	$sum=round($sum,2);
						$sum1=$sum1+$sum;

			   // $salsql_gst="SELECT cgst, sgst,igst, ugst FROM godown.purchase_invoice_d where product_id='$product_id' order by invoice_index desc limit 1";
				 $salsql_gst="select distinct(cgst),sgst,igst,ugst from counter.sales_d where product_id='$product_id' and mrp='$mrp'
									 and bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
									 and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) limit 1  ";

				$qry_rslt_gst=pg_query($conn,$salsql_gst);
				if(pg_num_rows($qry_rslt_gst))
				{
					while($row_gst=pg_fetch_object($qry_rslt_gst))
					{
							$cgst=$row_gst->cgst;
							$sgst=$row_gst->sgst;
							$igst=$row_gst->igst;
							$ugst=$row_gst->ugst;
							$tot_gst=$cgst+$sgst+$igst+$ugst;

							if($tot_gst==0)
					 		{
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=($sum*0);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							   $data=array($sl,$hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							   $pdf->Row($data,1);

							}

							if($tot_gst==5)
							 {
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=(($sum*5)/100);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							   $data=array($sl,$hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							   $pdf->Row($data,1);

							 }

							 if($tot_gst==12)
							 {
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=(($sum*12)/100);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							   $data=array($sl,$hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							   $pdf->Row($data,1);
							 }

							  if($tot_gst==18)
							 {
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=(($sum*18)/100);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							   $data=array($sl,$hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							   $pdf->Row($data,1);
							 }

							  if($tot_gst==28)
							 {
							   $Ex_total_amount=$Ex_total_amount+$sum;
							   $tax=(($sum*28)/100);
							   $total_tax_amount=$total_tax_amount+$tax;
							   $totamount=$sum+$tax;
							   $In_total_amount=$In_total_amount+$totamount;
							   $data=array($sl,$hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
							   $pdf->Row($data,1);
							 }
							 $sl++;
					}
				}

				else
				{
					$Ex_total_amount=$Ex_total_amount+$sum;
					$tax=($sum*0);
					$total_tax_amount=$total_tax_amount+$tax;
					$totamount=$sum+$tax;
					$In_total_amount=$In_total_amount+$totamount;
					$data=array($sl,$hsncode,$description,$qnty,$sum,$tot_gst,$tax,$totamount);
					$pdf->Row($data,1);
					$sl++;
				 }
	    }
		}

$data=array("");
$data=array("","","","",$Ex_total_amount,"",$total_tax_amount,$In_total_amount);
$pdf->Row($data,0);
$pdf->output();
?>
