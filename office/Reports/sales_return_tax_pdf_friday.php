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
			$this->Row(array("Sales Returns Tax Report Between ".$from_date1." and ".$to_date1),0); 
			$this->SetFont('times','B','10');
			$this->Ln();
			$this->Ln(5);
			$this->SetLeftMargin(20);
			$data_head1=array("GST %","Amount","Tax Amount",'Total Amount','Deduct Amount','Refund Amount');
			$this->SetWidths(array(20,27,27,27,27,27));
			$this->SetAligns(array('L','L','L','L','L','L'));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L','L','L','L'));
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(20);
$sl=1;
$pdf->SetFont('times','','8');


$Ex_zero_total_amount=0; 
$Ex_zero_total_amount=0; 				
$deduct_zero=0; 
$refund_amount_zero=0;

$Ex_five_total_amount=0;
$five_tax=0;			
$In_total_five_amount=0;
$deduct_five_tot=0;
$refund_amount_five=0;
		
$Ex_twelve_total_amount=0; 
$twelve_tax=0;				
$In_total_twelve_amount=0; 
$deduct_twelve_tot=0;
$refund_amount_twel=0;

$Ex_eighteen_total_amount=0; 
$eighteen_tax=0;				
$In_total_eighteen_amount=0;
$deduct_eighteen_tot=0;
$refund_amount_eighteen=0;

$Ex_twntfour_total_amount=0;
$twntfour_tax=0;			
$In_total_twntfour_amount=0;
$deduct_twnt_tot=0;
$refund_amount_twnt=0;

 $salsql="select product_id,batch_id,sr,refund_index from counter.refund_d where   
		refund_index in(select refund_index from counter.refund_m where refund_date between '$from_date' and '$to_date' ) order by refund_index";
$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
		      $product_id=trim($row->product_id);
			/// $product_id= 'PRD/1058';
			   $batch_id=trim($row->batch_id);
			   $sr=trim($row->sr);
			   $refund_index=trim($row->refund_index);
			   $bill_index=getAfield($conn,"bill_index","counter.refund_m","where  refund_index='$refund_index'");
			   $sum=getAfield($conn,"sum(qty_returned*sr)","counter.refund_d","where product_id='$product_id' and batch_id='$batch_id'  and refund_index='$refund_index' and
									refund_index in(select refund_index from counter.refund_m where refund_date between '$from_date' and '$to_date' )");
			 $deduct_percent=getAfield($conn,"deduct_percent","counter.refund_m","where  refund_index='$refund_index'");
          	// echo " <br>";
			  //echo " <br>".$product_id."---".$sum;
			 // $sum=round($sum);
			   
			$pre_date = date ("Y-m-d", strtotime("-20 days", strtotime($from_date)));
      	    $selqry2="select cgst,sgst,igst,ugst from counter.sales_d where product_id='$product_id' and batch_id='$batch_id' and mrp='$sr' and bill_index='$bill_index'";
			         
             $selqry_rslt2=pg_query($conn,$selqry2);
			
		if(pg_num_rows($selqry_rslt2))
		{
						while($row2=pg_fetch_object($selqry_rslt2))
							{     
											$cgst=$row2->cgst;
											$sgst=$row2->sgst;
											$igst=$row2->igst;
											$ugst=$row2->ugst;
											$tot_gst=$cgst+$sgst+$igst+$ugst;
										 // echo "<br>";echo "<br>";
											
									if($tot_gst>=0)
									{
											if($tot_gst==0)
											 {
													//$zero_amnt=$row2->amnt;
													$Ex_zero_total_amount=round(($Ex_zero_total_amount+$sum),2);																							
													$a=$sum;																
													$deduct_zero=(($a*$deduct_percent)/100);																							
													$deduct_zero_tot=($deduct_zero_tot+$deduct_zero);
													
													//echo "<br>"."Ex_zero_total_amount===".$Ex_zero_total_amount;
													//echo "<br>"."sum===".$a;
													//echo "<br>".$deduct_zero."=====0===========".$deduct_zero_tot;
													
													//echo "<br>"."deduct_zero0==".$deduct_zero;

													
											 }
															  if($tot_gst==5)
															 {//echo "5%===================================";
															 //echo "<br>";
																	//$five_amnt=$row2->amnt;
																	$Ex_five_total_amount=$Ex_five_total_amount+$sum;
																	 $a=$sum+(($sum*5)/100);
																	
																	$five_tax=(($Ex_five_total_amount*5)/100);
																	$In_total_five_amount=round(($Ex_five_total_amount+$five_tax),2);																							
																	//echo "<br>"."5==".$=(($a*$deduct_percent)/100);
																	 $deduct_five=(($a*$deduct_percent)/100);
																	$deduct_five_tot=$deduct_five_tot+$deduct_five;
																	
																	//echo "<br>"."Ex_five_total_amount===".$Ex_five_total_amount;
																	//echo "<br>"."sum===".$a;
																	//echo "<br>"."deduct_five==".$deduct_five;
																	//echo "<br>".$deduct_five."========5========".$deduct_five_tot;
															 }
															  if($tot_gst==12)
															  {
															 //echo "12%===================================";
															 //echo "<br>";
																	//$twelve_amnt=$row2->amnt;
																	//echo "<br>";
																	//echo "<br>";
																	//echo "<br>"."sum==".$sum;
																	//echo "<br>";
																	//echo "<br>"."refund_index==".$refund_index;
																	//echo "<br>";
																	$Ex_twelve_total_amount=$Ex_twelve_total_amount+$sum;
																	$a=$sum+(($sum*12)/100);
																	//echo "<br>"."sum==".$a;
																	//echo "<br>";
																	$twelve_tax=(($Ex_twelve_total_amount*12)/100);
																	//echo "<br>";
																	$In_total_twelve_amount=$Ex_twelve_total_amount+$twelve_tax;
																	//echo "<br>";
																	 $deduct_twelve=(($a*$deduct_percent)/100);
																	 $deduct_twelve=round(($deduct_twelve),2);
																	//echo "<br>"."12==".$deduct_twelve=(($a*$deduct_percent)/100);
																	//echo "<br>";
																	 $deduct_twelve_tot=$deduct_twelve_tot+$deduct_twelve;
																	 $deduct_twelve_tot=round(($deduct_twelve_tot),2);
																	//echo "<br>";
																	//echo "*******************";
																	//echo "<br>"."Ex_twelve_total_amount===".$Ex_twelve_total_amount;
																	//echo "<br>"."sum===".$a;
																	//echo "<br>"."deduct_twelve==".$deduct_twelve;
																	//echo "<br>".$deduct_twelve."======12==========".$deduct_twelve_tot;
																	

															 }
															
															  if($tot_gst==18)
															 {
																	//$eighteen_amnt=$row2->amnt;
																	$Ex_eighteen_total_amount=$Ex_eighteen_total_amount+$sum;
																	$a=$sum+(($sum*18)/100);
																	$eighteen_tax=(($Ex_eighteen_total_amount*18)/100);
																	$In_total_eighteen_amount=$Ex_eighteen_total_amount+$eighteen_tax;
																	
																	$deduct_eighteen=(($a*$deduct_percent)/100);
																	//echo "<br>"."18==".$deduct_eighteen=(($a*$deduct_percent)/100);
																	$deduct_eighteen_tot=$deduct_eighteen_tot+$deduct_eighteen;
																	//echo "<br>".$product_id;
																	$deduct_eighteen."======18==========".$deduct_eighteen_tot;
															 }
															  if($tot_gst==28)
															 {
																	//$twntfour_amnt=$row2->amnt;
																	$Ex_twntfour_total_amount=$Ex_twntfour_total_amount+$sum;
																	$a=$sum+(($sum*28)/100);
																	$twntfour_tax=(($Ex_twntfour_total_amount*28)/100);			
																	$In_total_twntfour_amount=$Ex_twntfour_total_amount+$twntfour_tax;
																	
																	$deduct_twnteight=(($a*$deduct_percent)/100);
																	$deduct_twnt_tot=$deduct_twnt_tot+$deduct_twnteight;
																	//echo "<br>".$deduct_twnteight."========28========".$deduct_twnt_tot;
															 }
															 //echo "<br>====================";
												 
											}
									
							}
											}
              $sum1=$sum1+$sum;
			   
		}
		
		
		/*$five_tax=(($Ex_five_total_amount*5)/100);
		$In_total_five_amount=$Ex_five_total_amount+$five_tax;
		
		$twelve_tax=(($Ex_twelve_total_amount*12)/100);
		$In_total_twelve_amount=$Ex_twelve_total_amount+$twelve_tax;
		
		
		$eighteen_tax=(($Ex_eighteen_total_amount*18)/100);
		$In_total_eighteen_amount=$Ex_eighteen_total_amount+$eighteen_tax;
		
		$twntfour_tax=(($Ex_twntfour_total_amount*28)/100);
		$In_total_twntfour_amount=$Ex_twntfour_total_amount+$twntfour_tax;*/
		
 		$refund_amount_zero=$Ex_zero_total_amount-$deduct_zero_tot;
		$refund_amount_five=$In_total_five_amount-$deduct_five_tot;
		$refund_amount_twel=$In_total_twelve_amount-$deduct_twelve_tot;
		$refund_amount_eighteen=$In_total_eighteen_amount-$deduct_eighteen_tot;
		$refund_amount_twnt=$In_total_twntfour_amount-deduct_twnt_tot;
		
		
				$Ex_zero_total_amount=round(($Ex_zero_total_amount),2); 
				$Ex_zero_total_amount=round(($Ex_zero_total_amount),2); 				
				$deduct_zero_tot=round(($deduct_zero_tot),2); 
				$refund_amount_zero=round(($refund_amount_zero),2); 
		
		
				$Ex_five_total_amount=round(($Ex_five_total_amount),2); 
				$five_tax=round(($five_tax),2); 				
				$In_total_five_amount=round(($In_total_five_amount),2); 
				$deduct_five_tot=round(($deduct_five_tot),2); 
				$refund_amount_five=round(($refund_amount_five),2); 
						
				$Ex_twelve_total_amount=round(($Ex_twelve_total_amount),2); 
				$twelve_tax=round(($twelve_tax),2); 				
				$In_total_twelve_amount=round(($In_total_twelve_amount),2); 
				$deduct_twelve_tot=round(($deduct_twelve_tot),2); 
				$refund_amount_twel=round(($refund_amount_twel),2); 
				
				$Ex_eighteen_total_amount=round(($Ex_eighteen_total_amount),2); 
				$eighteen_tax=round(($eighteen_tax),2); 				
				$In_total_eighteen_amount=round(($In_total_eighteen_amount),2); 
				$deduct_eighteen_tot=round(($deduct_eighteen_tot),2); 
				$refund_amount_eighteen=round(($refund_amount_eighteen),2); 

				$Ex_twntfour_total_amount=round(($Ex_twntfour_total_amount),2); 
				$twntfour_tax=round(($twntfour_tax),2); 				
				$In_total_twntfour_amount=round(($In_total_twntfour_amount),2); 
				$deduct_twnt_tot=round(($deduct_twnt_tot),2); 
				$refund_amount_twnt=round(($refund_amount_twnt),2); 




$data=array("0",$Ex_zero_total_amount,"0",$Ex_zero_total_amount,$deduct_zero_tot,$refund_amount_zero);
$pdf->Row($data,1);
$data=array("5",$Ex_five_total_amount,$five_tax,$In_total_five_amount,$deduct_five_tot,$refund_amount_five);
$pdf->Row($data,1);
$data=array("12",$Ex_twelve_total_amount,$twelve_tax,$In_total_twelve_amount,$deduct_twelve_tot,$refund_amount_twel);
$pdf->Row($data,1);
$data=array("18",$Ex_eighteen_total_amount,$eighteen_tax,$In_total_eighteen_amount,$deduct_eighteen_tot,$refund_amount_eighteen);
$pdf->Row($data,1);
$data=array("28",$Ex_twntfour_total_amount,$twntfour_tax,$In_total_twntfour_amount,$deduct_twnt_tot,$refund_amount_twnt);
$pdf->Row($data,1);

$total_Ex_amount=$Ex_zero_total_amount+$Ex_five_total_amount+$Ex_twelve_total_amount+$Ex_eighteen_total_amount+$Ex_twntfour_total_amount;
$total_amount=$Ex_zero_total_amount + $In_total_five_amount + $In_total_twelve_amount + $In_total_eighteen_amount + $In_total_twntfour_amount;
$total_refund_amount=round(($refund_amount_zero+$refund_amount_five+$refund_amount_twel+$refund_amount_eighteen+$refund_amount_twnt),2);
$deduct_tot=$deduct_zero_tot+$deduct_five_tot+$deduct_twelve_tot+$deduct_eighteen_tot+$deduct_twnt_tot;
$tot_tax=$five_tax+$twelve_tax+$eighteen_tax+$twntfour_tax;

$data=array("Total",$total_Ex_amount,$tot_tax,$total_amount,$deduct_tot,$total_refund_amount);
$pdf->Row($data,1);
//$data=array($five_total_tax_amount);
//$data=array($In_total_five_amount);
//$data=array($Ex_total_amount);
}

$pdf->output();?>
