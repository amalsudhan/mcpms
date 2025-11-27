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
			$data_head1=array("GST %","Amount","Tax Amount",'Total Amount');
			$this->SetWidths(array(10,27,27,27));
			$this->SetAligns(array('L','L','L','L'));
			$this->Row($data_head1);
			$this->SetAligns(array('L','L','L','L'));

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

// $salsql="select distinct(product_id),batch_id,mrp from counter.sales_d where
// bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
// and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))  order by product_id";
  		$salsql="select distinct(product_id),sum(quantity*mrp) as sum,batch_id,mrp from counter.sales_d  where
							bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
							and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) group by product_id,batch_id,mrp
							order by product_id ";
$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
		     $product_id=trim($row->product_id);
			   $batch_id=trim($row->batch_id);
			   $mrp=trim($row->mrp);
				 $sum=trim($row->sum);

// 			   $sum=getAfield($conn,"sum(quantity*mrp)","counter.sales_d","where product_id='$product_id' and batch_id='$batch_id'  and mrp='$mrp'
// and bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
// and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0))");


               $sum=round($sum,2);

			   //$sr=getAfield($conn,"sr_temp","godown.stock_godown_m","where product_id='$product_id' and batch_id='$batch_id' and sel_price='$mrp'");

			 // $sr=$mrp*$pack;

              $selqry2="select distinct(cgst),sgst,igst,ugst from counter.sales_d where product_id='$product_id' and batch_id='$batch_id' and mrp='$mrp'
			  and bill_index in(select bill_index from counter.sales_m where bill_date between '$from_date' and '$to_date'
and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) ";

			 //$selqry2="select cgst,sgst,igst,ugst from godown.purchase_invoice_d where product_id='$product_id' and batch_id='$batch_id' order by invoice_dep_index ";
             $selqry_rslt2=pg_query($conn,$selqry2);
			 /*$rowscount = pg_num_rows($selqry_rslt2);
			 if($rowscount>1)
			 {
			   //$print_array = array();
			  while($row3=pg_fetch_object($selqry_rslt2))
				{      echo "<br>"."batch==============".$batch_id;
			           echo "<br>"."product_id==========".$product_id;
						$cgst1=$row3->cgst;
						$sgst1=$row3->sgst;
						$igst1=$row3->igst;
						$ugst1=$row3->ugst;
						$tot_gst1=$cgst1+$sgst1+$igst1+$ugst1;

					  $print_array[] = array($tot_gst1);
						for ($k=0; $k<$rowscount; $k++)
						{
						print_r($print_array[$k][0]);
						}
						echo "=============================";


				}
			  // echo "<br>"."batch==============".$batch_id;
			   //echo "<br>"."product_id==========".$product_id;
			 }*/
											if(pg_num_rows($selqry_rslt2))
											{
													while($row2=pg_fetch_object($selqry_rslt2))
													{
																	$cgst=$row2->cgst;
																	$sgst=$row2->sgst;
																	$igst=$row2->igst;
																	$ugst=$row2->ugst;
																	$tot_gst=$cgst+$sgst+$igst+$ugst;

																	if($tot_gst>=0)
																	{
																					 if($tot_gst==0)
																					 {
																							//$zero_amnt=$row2->amnt;
																							$Ex_zero_total_amount=$Ex_zero_total_amount+$sum;
																					 }
																					  if($tot_gst==5)
																					 {
																							//$five_amnt=$row2->amnt;
																							$Ex_five_total_amount=$Ex_five_total_amount+$sum;
																					 }
																					  if($tot_gst==12)
																					 {
																							//$twelve_amnt=$row2->amnt;
																							$Ex_twelve_total_amount=$Ex_twelve_total_amount+$sum;
																					 }
																					  if($tot_gst==18)
																					 {
																							//$eighteen_amnt=$row2->amnt;
																							$Ex_eighteen_total_amount=$Ex_eighteen_total_amount+$sum;
																					 }
																					  if($tot_gst==28)
																					 {
																							//$twntfour_amnt=$row2->amnt;
																							$Ex_twntfour_total_amount=$Ex_twntfour_total_amount+$sum;
																					 }

																	}

													}
											}

											else
											{
											// echo "<br>".$product_id;
											// echo "<br>".$batch_id;
											}


              $sum1=$sum1+$sum;

			   //echo "<br>".
			  // select * from godown.purchase_invoice_d where product_id='PRD/10021' and batch_id='D971H027'

		}

		// echo "<br>"."sum=======================".$sum1;
		// echo "<br>"."Ex total=======================".($Ex_zero_total_amount+$Ex_five_total_amount+$Ex_twelve_total_amount+$Ex_eighteen_total_amount+$Ex_twntfour_total_amount);

		//echo "<br>"."Ex zero total=======================".($Ex_zero_total_amount);
		//$Ex_five_total_amount;
		//echo "<br>"."Ex 5 total=======================".($Ex_five_total_amount);
		$five_tax=(($Ex_five_total_amount*5)/100);
		$In_total_five_amount=$Ex_five_total_amount+$five_tax;
		//echo "<br>"."tax 5 total=======================".($five_tax);
		//echo "<br>"."in 5 total=======================".($In_total_five_amount);
		//$Ex_twelve_total_amount;
		//echo "<br>"."Ex 12 total=======================".($Ex_twelve_total_amount);
		$twelve_tax=(($Ex_twelve_total_amount*12)/100);
		$In_total_twelve_amount=$Ex_twelve_total_amount+$twelve_tax;
		//echo "<br>"."tax 12 total=======================".($twelve_tax);
		//echo "<br>"."in 12 total=======================".($In_total_twelve_amount);

		//$Ex_eighteen_total_amount;
		//echo "<br>"."Ex 18 total=======================".($Ex_eighteen_total_amount);
		$eighteen_tax=(($Ex_eighteen_total_amount*18)/100);
		$In_total_eighteen_amount=$Ex_eighteen_total_amount+$eighteen_tax;
		//echo "<br>"."tax 18 total=======================".($eighteen_tax);
		//echo "<br>"."in 18 total=======================".($In_total_eighteen_amount);

		//$Ex_twntfour_total_amount;
		//echo "<br>"."Ex 28 total=======================".($Ex_twntfour_total_amount);
		$twntfour_tax=(($Ex_twntfour_total_amount*28)/100);
		$In_total_twntfour_amount=$Ex_twntfour_total_amount+$twntfour_tax;
		//echo "<br>"."tax 28 total=======================".($twntfour_tax);
		//echo "<br>"."in 28 total=======================".($In_total_twntfour_amount);

 //echo "<br>"."Include total=======================".($Ex_zero_total_amount+$In_total_five_amount+$In_total_twelve_amount+$In_total_eighteen_amount+$In_total_twntfour_amount);
 }


$data=array("0",$Ex_zero_total_amount,"0",$Ex_zero_total_amount);
$pdf->Row($data,1);
$data=array("5",$Ex_five_total_amount,$five_tax,$In_total_five_amount);
$pdf->Row($data,1);
$data=array("12",$Ex_twelve_total_amount,$twelve_tax,$In_total_twelve_amount);
$pdf->Row($data,1);
$data=array("18",$Ex_eighteen_total_amount,$eighteen_tax,$In_total_eighteen_amount);
$pdf->Row($data,1);
$data=array("28",$Ex_twntfour_total_amount,$twntfour_tax,$In_total_twntfour_amount);
$pdf->Row($data,1);

$total_amount=$Ex_zero_total_amount + $In_total_five_amount + $In_total_twelve_amount + $In_total_eighteen_amount + $In_total_twntfour_amount;


$data=array("",""," Total",$total_amount);
$pdf->Row($data,1);
//$data=array($five_total_tax_amount);
//$data=array($In_total_five_amount);
//$data=array($Ex_total_amount);

$pdf->output();?>
