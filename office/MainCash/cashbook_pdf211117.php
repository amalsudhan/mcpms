<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/********************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
$setdate=$_REQUEST['setdate'];
$startdate=$_REQUEST['startdate'];
if($startdate)
		$startdate=getdbdate($startdate);
$enddate=$_REQUEST['enddate'];
if($enddate)
		$enddate=getdbdate($enddate);

 /*$setdate=$_SESSION['setdate'];
 $startdate=$_SESSION['startdate'];
 $enddate=$_SESSION['enddate'];*/
/********************************************************/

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
						$a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'R';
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
				global $flag; 
				//$this->SetY(-20);
				
				//If the height h would cause an overflow, add a new page immediately
				
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						$this->SetX(30);
						
						if($flag==4)
						{
						 $this->SetAligns(array('L'));
						 $this->SetWidths(array(150));
						}					
						if($flag==3)
						{
						 $this->SetAligns(array('L'));
				  		 $this->SetWidths(array("150"));
						}
						
						if($flag==2)
						{
						 $this->SetAligns(array('L','L','R','R','R'));
					     $this->SetWidths(array(40,30,30,25,25));
						}
						
						if($flag==1)
						{
						 $this->SetAligns(array('L','R'));
					     $this->SetWidths(array(125,25));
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
			
			$this->SetWidths(array(150));
			$title=$_SESSION['title'];
			$this->SetWidths(array(150));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			
			
			
			$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(150));
			$this->Row(array($title),0);
				
			$this->Ln(2);
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();





/*$first_date = strtotime($setdate);
$second_date = strtotime($startdate);
$offset = $second_date-$first_date; 
$days= floor($offset/60/60/24);*/

$total_hand=0;
$open_bal=0;
$close_bal=0;




 //$open_bal=$close_bal;
  
$sel_coll_amnt="SELECT sum(shift1+shift2+shift3+shift4) as coll_amnt FROM accounts.daily_collection_d where cdate<'$startdate' ";
$res_coll_amnt=pg_query($conn,$sel_coll_amnt);
$row_coll_amnt=pg_fetch_object($res_coll_amnt);
$coll_amount=$row_coll_amnt->coll_amnt;

$sel_recp_amnt="SELECT sum(amount)  as recp_amnt FROM accounts.daily_receipt_d where rdate<'$startdate' ";
$res_recp_amnt=pg_query($conn,$sel_recp_amnt);
$row_recp_amnt=pg_fetch_object($res_recp_amnt);
$recp_amount=$row_recp_amnt->recp_amnt;  
  
$sel_exp_amnt="SELECT sum(amount) as exp_amnt FROM accounts.daily_expense_d where edate<'$startdate'";
$res_exp_amnt=pg_query($conn,$sel_exp_amnt);
$row_exp_amnt=pg_fetch_object($res_exp_amnt);
$exp_amount=$row_exp_amnt->exp_amnt;

$close_bal=(($coll_amount+$recp_amount)-($exp_amount));
$close_bal=round($close_bal,2);

$open_bal=$close_bal;




/* if($startdate)
{
$date = new DateTime($startdate);
$date->modify('-1 day');
$prevdate=$date->format('Y-m-d');	

			$sel_openingbal="select closing_bal from accounts.opening_balance where c_date='$prevdate'";
			$res_openingbal=pg_query($conn,$sel_openingbal);
			$row_openingbal=pg_fetch_object($res_openingbal);
			$closing_bal=$row_openingbal->closing_bal;
			$open_bal=$closing_bal;
			if($open_bal>0)
			{
			 $open_bal=$open_bal;
			}
			else
			{
			 $open_bal=0;
			}
}*/

		  //$open_bal=1000;
		  
//echo "<br>"."-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------"; 
		    
			$first_date = strtotime($startdate);
			$second_date = strtotime($enddate);
			$offset = $second_date-$first_date; 
		    $days= floor($offset/60/60/24);

			$days=$days+1;
			
		   for($i=0;$i<$days;$i++)
		   { 
		   
			  $total_shift1=0;$total_shift2=0;$total_shift3=0;$total_shift4=0; $main_amount=0;$petty_amount=0;$refund_amount=0;
			  $total_balamount1=0;$total_balamount2=0;$total_balamount3=0;$total_balamount4=0;
			  $ex_cash=0;
			  $ex_chkpen_amt=0;
			
			        $flag=4;
					
			        /*$pdf->SetX(30);
					$pdf->SetAligns(array('L','L','R','R','R'));
					$pdf->SetWidths(array(40,30,30,25,25));
					$pdf->Row(array("Counter_Name","Shift","Amount","Refund","Balance"),1);*/
					
					$pdf->SetX(30);
					$pdf->SetAligns(array('L','R','R','R'));
					$pdf->SetWidths(array(70,30,25,25));
					$pdf->Row(array("Particulars ","Sales" ,"Refund","Balance"),0);
					
					$flag=4;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L'));
					$pdf->SetWidths(array(150));
					$pdf->Row(array("-------------------------------------------------------------------------------------------------------------------------------------------"),0);
					
					$flag=1;
			        $pdf->SetX(30);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(125,25));
					$open_startdate=getdisplaydate($startdate);
					$pdf->Row(array("Opening Balance of Date $open_startdate ",$open_bal),0);
					
					$flag=3;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L'));
					$pdf->SetWidths(array("150"));
					$pdf->Row(array(""),0);  
					
					
					$dailycloseqry="select * from accounts.daily_collection_d where cdate='$startdate'";
					$dailycloseqryrslt=pg_query($conn,$dailycloseqry);
					if(pg_num_rows($dailycloseqryrslt))
						{
						  $close_status=1;
						}
					  else
					  {
					    $close_status=0;
					  }
 			if($close_status==1)
			{
			
			 $col_date1="SELECT * from parameter.counter_m where status='C' order by counter_id";
			 $result=pg_query($conn,$col_date1);
			
				while($row=pg_fetch_object($result))
				{
				    $counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
					$counter_id=$row->counter_id;
					
					$selqry="select sum(total) as tot from counter.sales_m where bill_date='$startdate' and  counter_index= $counter_index and scheme_type is null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)";
					$selqry1=$selqry." and shift='1'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					$amount1=$rowresult1->tot;
					if($amount1)
					{
						$amount1=$amount1;
					}
					else
					{
					 $amount1=0.00;
					}
					
					$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where refund_date='$startdate' and  counter_index= $counter_index";
					$selRfndqry1=$selRfndqry." and shift='1'";
					$selrefndres1=pg_query($conn,$selRfndqry1);
					$rowrfndres1=pg_fetch_object($selrefndres1);
					$refamount1=$rowrfndres1->rfnd_tot;
					if($refamount1)
					{
						$refamount1=$refamount1;
					}
					else
					{
					 $refamount1=0.00;
					}
					
					$selshiftname="select shift_value from parameter.shifttime where shift_id=1";
					$selshiftresult=pg_query($conn,$selshiftname);
					$rowshiftresult=pg_fetch_object($selshiftresult);
					$shiftname=$rowshiftresult->shift_value;
					
					$balamount1=$amount1-$refamount1;
					if($balamount1)
					{
						$balamount1=$balamount1;
					}
					else
					{
					 $balamount1=0.00;
					}
					
					$flag=2;
					$pdf->SetAligns(array('L','L','R','R','R'));
			        $pdf->SetX(30);
					$pdf->SetWidths(array(40,30,30,25,25));
					$pdf->Row(array($counter_id,$shiftname,$amount1,$refamount1,$balamount1),0);
					
					$total_shift1=$total_shift1+$amount1;
					$total_refund_amount1=$total_refund_amount1+$refamount1;
					$total_balamount1=$total_balamount1+$balamount1; 
					 
				}
				
				$flag=3;
				$pdf->SetX(30);
				$pdf->SetAligns(array('L'));
				$pdf->SetWidths(array("150"));
				$pdf->Row(array(""),0);  
				
				$col_date1="SELECT * from parameter.counter_m where status='C'  order by counter_id";
			    $result=pg_query($conn,$col_date1);
				
					while($row=pg_fetch_object($result))
					{
						$counter_name=$row->counter_name;
						$counter_index=$row->counter_index;
						$counter_id=$row->counter_id;
						
						$selqry="select sum(total) as tot from counter.sales_m where bill_date='$startdate' and  counter_index= $counter_index and scheme_type is null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)";
						$selqry1=$selqry." and shift='2'";
						$selresult1=pg_query($conn,$selqry1);
						$rowresult1=pg_fetch_object($selresult1);
						$amount1=$rowresult1->tot;
						if($amount1)
						{
							$amount1=$amount1;
						}
						else
						{
					 		$amount1=0.00;
						}
						
						$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where refund_date='$startdate' and  counter_index= $counter_index";
						$selRfndqry1=$selRfndqry." and shift='2'";
						$selrefndres1=pg_query($conn,$selRfndqry1);
						$rowrfndres1=pg_fetch_object($selrefndres1);
						$refamount1=$rowrfndres1->rfnd_tot;
						if($refamount1)
						{
							$refamount1=$refamount1;
						}
						else
						{
						 $refamount1=0.00;
						}
						
					
						$selshiftname="select shift_value from parameter.shifttime where shift_id=2";
						$selshiftresult=pg_query($conn,$selshiftname);
						$rowshiftresult=pg_fetch_object($selshiftresult);
						$shiftname=$rowshiftresult->shift_value;
						
						
						$balamount1=$amount1-$refamount1;
						if($balamount1)
						{
							$balamount1=$balamount1;
						}
						else
						{
						 $balamount1=0.00;
						}
						
						
						$flag=2;
						$pdf->SetAligns(array('L','L','R','R','R'));
						$pdf->SetX(30);
						$pdf->SetWidths(array(40,30,30,25,25));
						$pdf->Row(array($counter_id,$shiftname,$amount1,$refamount1,$balamount1),0);
						
						$total_shift2=$total_shift2+$amount1;
						$total_refund_amount2=$total_refund_amount2+$refamount1;
						$total_balamount2=$total_balamount2+$balamount1;
						
					}
					$flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);  
				
				
				$col_date1="SELECT * from parameter.counter_m where status='C'  order by counter_id";
			   	$result=pg_query($conn,$col_date1);
				
				$date = new DateTime($startdate);
				$date->modify('+1 day');
				$shiftnextdate=$date->format('Y-m-d');
				
				while($row=pg_fetch_object($result))
				{
				    $counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
					$counter_id=$row->counter_id;
					
					$selqry="select sum(total) as tot from counter.sales_m where created  between  '$startdate 18:00:00'::timestamp and  '$shiftnextdate 08:00:00'  and   counter_index= $counter_index and scheme_type is null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)";
					$selqry1=$selqry." and shift='3'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					$amount1=$rowresult1->tot;
					if($amount1)
					{
						$amount1=$amount1;
					}
					else
					{
					 $amount1=0.00;
					}
					
					$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where created between  '$startdate 18:00:00'::timestamp and  '$shiftnextdate 08:00:00'  and  counter_index= $counter_index";
					$selRfndqry1=$selRfndqry." and shift='3'";
					$selrefndres1=pg_query($conn,$selRfndqry1);
					$rowrfndres1=pg_fetch_object($selrefndres1);
					$refamount1=$rowrfndres1->rfnd_tot;
					if($refamount1)
					{
						$refamount1=$refamount1;
					}
					else
					{
					 $refamount1=0.00;
					}
					
					$selshiftname="select shift_value from parameter.shifttime where shift_id=3";
					$selshiftresult=pg_query($conn,$selshiftname);
					$rowshiftresult=pg_fetch_object($selshiftresult);
					$shiftname=$rowshiftresult->shift_value;
					
					$balamount1=$amount1-$refamount1;
					if($balamount1)
					{
						$balamount1=$balamount1;
					}
					else
					{
					 $balamount1=0.00;
					}
					
					$flag=2;
					$pdf->SetAligns(array('L','L','R','R','R'));
			        $pdf->SetX(30);
					$pdf->SetWidths(array(40,30,30,25,25));
					$pdf->Row(array($counter_id,$shiftname,$amount1,$refamount1,$balamount1),0);
					
					$total_shift3=$total_shift3+$amount1;
					$total_refund_amount3=$total_refund_amount3+$refamount1;
					$total_balamount3=$total_balamount3+$balamount1;
				}
				
				   $flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);  
				   
				$col_date1="SELECT * from parameter.counter_m where status='C'  order by counter_id";
			    $result=pg_query($conn,$col_date1);

				while($row=pg_fetch_object($result))
				{
				    $counter_name=$row->counter_name;
				    $counter_index=$row->counter_index;
					$counter_id=$row->counter_id;
					
					$selqry="select sum(total) as tot from counter.sales_m where bill_date='$startdate' and  counter_index= $counter_index and scheme_type is null and cancel_flag!=3 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)";
					$selqry1=$selqry." and shift='4'";
				    $selresult1=pg_query($conn,$selqry1);
					$rowresult1=pg_fetch_object($selresult1);
					$amount1=$rowresult1->tot;
					if($amount1)
					{
						$amount1=$amount1;
					}
					else
					{
					 $amount1=0.00;
					}
					
					$selRfndqry="select sum(refund_amount) as rfnd_tot from counter.refund_m where refund_date='$startdate' and  counter_index= $counter_index";
					$selRfndqry1=$selRfndqry." and shift='4'";
					$selrefndres1=pg_query($conn,$selRfndqry1);
					$rowrfndres1=pg_fetch_object($selrefndres1);
					$refamount1=$rowrfndres1->rfnd_tot;
					if($refamount1)
					{
						$refamount1=$refamount1;
					}
					else
					{
					 $refamount1=0.00;
					}
					
					$selshiftname="select shift_value from parameter.shifttime where shift_id=4";
					$selshiftresult=pg_query($conn,$selshiftname);
					$rowshiftresult=pg_fetch_object($selshiftresult);
					$shiftname=$rowshiftresult->shift_value;
					
					$balamount1=$amount1-$refamount1;
					if($balamount1)
					{
						$balamount1=$balamount1;
					}
					else
					{
					 $balamount1=0.00;
					}
					
					$flag=2;
					$pdf->SetAligns(array('L','L','R','R','R'));
			        $pdf->SetX(30);
					$pdf->SetWidths(array(40,30,30,25,25));
					$pdf->Row(array($counter_id,$shiftname,$amount1,$refamount1,$balamount1),0);
					
					$total_shift4=$total_shift4+$amount1;
					$total_refund_amount4=$total_refund_amount4+$refamount1;
					$total_balamount4=$total_balamount4+$balamount1;

				}
				
				$totalsalesbalancetotal=$total_balamount1+$total_balamount2+$total_balamount3+$total_balamount4;
				
				   $flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);  
				   
				    $flag=1;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(125,25));
					$pdf->Row(array("Sales Total",$totalsalesbalancetotal),0);
					
				   $flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);  
				  }
					
					$flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array("RECEIPT DETAILS"),0);  
				   
				    $sel_ex_chk_clear="SELECT * FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Cheque' and status='Cleared' ";
		   $sel_ex_chkclear_res=pg_query($conn,$sel_ex_chk_clear);
		   while($row_ex_chkclearres=pg_fetch_object($sel_ex_chkclear_res))
					{
						$particulars=$row_ex_chkclearres->particulars;
						$ex_chk_clear_amt_each=$row_ex_chkclearres->amount;
						
						if($ex_chk_clear_amt_each)
							{
							    $flag=1;
								$pdf->SetX(30);
								$pdf->SetAligns(array('L','R'));
								$pdf->SetWidths(array(125,25));
								$pdf->Row(array($particulars,$ex_chk_clear_amt_each),0);
							}
							else
							{
							 //$ex_chkpen_amt=0.00;
								   $flag=3;
								   $pdf->SetX(30);
								   $pdf->SetAligns(array('L'));
								   $pdf->SetWidths(array("150"));
								   $pdf->Row(array(""),0);  
							}
							$ex_chk_clear_amt=$ex_chk_clear_amt+$ex_chk_clear_amt_each;
					}
				   
					/*$sel_ex_chk="SELECT * FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Cheque' and status='pending' ";
					$sel_ex_chk_res=pg_query($conn,$sel_ex_chk);
					while($ex_chk_row=pg_fetch_object($sel_ex_chk_res))
					{
						$particulars=$ex_chk_row->particulars;
						$amount_chk_pen=$ex_chk_row->amount;
							if($amount_chk_pen)
							{
							    $flag=1;
								$pdf->SetX(30);
								$pdf->SetAligns(array('L','R'));
								$pdf->SetWidths(array(125,25));
								$pdf->Row(array($particulars,$amount_chk_pen),0);
							}
							else
							{
							 //$ex_chkpen_amt=0.00;
								   $flag=3;
								   $pdf->SetX(30);
								   $pdf->SetAligns(array('L'));
								   $pdf->SetWidths(array("150"));
								   $pdf->Row(array(""),0);  
							}
						$ex_chkpen_amt=$ex_chkpen_amt+$amount_chk_pen;
					}*/
					
				   
		   /*$sel_ex_chk="SELECT sum(amount) as ex_chk_pen_amt FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Cheque' and status='pending' ";
		   $sel_ex_chk_res=pg_query($conn,$sel_ex_chk);
		   $row_ex_chkres=pg_fetch_object($sel_ex_chk_res);
		   $ex_chkpen_amt= $row_ex_chkres->ex_chk_pen_amt;
		   $particulars=getAfield($conn,"particulars","accounts.daily_receipt_d","where rdate='$startdate'  and rtype='Cheque' and status='pending'");
		   if($ex_chkpen_amt)
			{
				$ex_chkpen_amt=$ex_chkpen_amt;
				
				$flag=1;
				$pdf->SetX(30);
				$pdf->SetAligns(array('L','R'));
				$pdf->SetWidths(array(125,25));
				$pdf->Row(array($particulars,$ex_chkpen_amt),0);
			}
			else
			{
			 //$ex_chkpen_amt=0.00;
			  	   $flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);  
			}*/
			
			$sel_ex_cah="SELECT *  FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Cash'";
			$sel_ex_cash_res=pg_query($conn,$sel_ex_cah);
			while($row_ex_cashres=pg_fetch_object($sel_ex_cash_res))
					{
						$particulars=$row_ex_cashres->particulars;
						$amount_cash_clear=$row_ex_cashres->amount;
						
						if($amount_cash_clear)
							{
							    $flag=1;
								$pdf->SetX(30);
								$pdf->SetAligns(array('L','R'));
								$pdf->SetWidths(array(125,25));
								$pdf->Row(array($particulars,$amount_cash_clear),0);
							}
							else
							{
							 //$ex_chkpen_amt=0.00;
								   $flag=3;
								   $pdf->SetX(30);
								   $pdf->SetAligns(array('L'));
								   $pdf->SetWidths(array("150"));
								   $pdf->Row(array(""),0);  
							}
						$ex_cash=$ex_cash+$amount_cash_clear;
					}
					
					$flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);  

				   $sel_ex_neft="SELECT *  FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Neft'";
			$sel_ex_neft_res=pg_query($conn,$sel_ex_neft);
			while($row_ex_neftres=pg_fetch_object($sel_ex_neft_res))
					{
						$particulars=$row_ex_neftres->particulars;
						$amount_neft_clear=$row_ex_neftres->amount;
						
						if($amount_neft_clear)
							{
							    $flag=1;
								$pdf->SetX(30);
								$pdf->SetAligns(array('L','R'));
								$pdf->SetWidths(array(125,25));
								$pdf->Row(array($particulars,$amount_neft_clear),0);
							}
							else
							{
							 //$ex_chkpen_amt=0.00;
								   $flag=3;
								   $pdf->SetX(30);
								   $pdf->SetAligns(array('L'));
								   $pdf->SetWidths(array("150"));
								   $pdf->Row(array(""),0);  
							}
						$ex_neft=$ex_neft+$amount_neft_clear;
					}
					
					$flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);

				   $sel_ex_rtgs="SELECT *  FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Rtgs'";
			$sel_ex_rtgs_res=pg_query($conn,$sel_ex_rtgs);
			while($row_ex_rtgsres=pg_fetch_object($sel_ex_rtgs_res))
					{
						$particulars=$row_ex_rtgsres->particulars;
						$amount_rtgs_clear=$row_ex_rtgsres->amount;
						
						if($amount_rtgs_clear)
							{
							    $flag=1;
								$pdf->SetX(30);
								$pdf->SetAligns(array('L','R'));
								$pdf->SetWidths(array(125,25));
								$pdf->Row(array($particulars,$amount_rtgs_clear),0);
							}
							else
							{
							 //$ex_chkpen_amt=0.00;
								   $flag=3;
								   $pdf->SetX(30);
								   $pdf->SetAligns(array('L'));
								   $pdf->SetWidths(array("150"));
								   $pdf->Row(array(""),0);  
							}
						$ex_rtgs=$ex_rtgs+$amount_rtgs_clear;
					}
					
					$flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);
					
					$expence_total_amnt=$ex_chk_clear_amt+$ex_cash+$ex_neft+$ex_rtgs;
					$flag=1;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(125,25));
					$pdf->Row(array("Receipt Total",$expence_total_amnt),0);
			
			        $flag=3;
				   $pdf->SetX(30);
				   $pdf->SetAligns(array('L'));
				   $pdf->SetWidths(array("150"));
				   $pdf->Row(array(""),0);  
				   
				   
		  /* $sel_ex_cah="SELECT sum(amount) as ex_cash_amt  FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Cash'";
		   $sel_ex_cash_res=pg_query($conn,$sel_ex_cah);
		   $row_ex_cashres=pg_fetch_object($sel_ex_cash_res);
		   $ex_cash= $row_ex_cashres->ex_cash_amt;
		   if($ex_cash)
			{
				$ex_cash=$ex_cash;
			}
			else
			{
			 $ex_cash=0.00;
			}*/

			/*$flag=1;
		    $pdf->SetX(30);
		    $pdf->SetAligns(array('L','R'));
		  	$pdf->SetWidths(array(125,25));
		    $pdf->Row(array("EXCESS CASH FROM COUNTER",$ex_cash),0);
			
		   $flag=3;
		   $pdf->SetX(30);
		   $pdf->SetAligns(array('L'));
		   $pdf->SetWidths(array("150"));
		   $pdf->Row(array(""),0);  
		   
		   $flag=1;
		   $pdf->SetX(30);
		   $pdf->SetAligns(array('L','R'));
		   $pdf->SetWidths(array(125,25));
		   $pdf->Row(array("DIFFERENCE IN COMPUTER AMT AND CASH IN HAND",""),0);
		   
		   $flag=3;
		   $pdf->SetX(30);
		   $pdf->SetAligns(array('L'));
		   $pdf->SetWidths(array("150"));
		   $pdf->Row(array(""),0);  */
		   
		   $flag=1;
		   $pdf->SetX(30);
		   $pdf->SetAligns(array('L','R'));
		   $pdf->SetWidths(array(125,25));
		   $pdf->Row(array("TOTAL",($open_bal+$total_balamount1+$total_balamount2+$total_balamount3+$total_balamount4+$ex_chk_clear_amt+$ex_cash+$ex_neft+$ex_rtgs)),0);
		   
		   $flag=3;
		   $pdf->SetX(30);
		   $pdf->SetAligns(array('L'));
		   $pdf->SetWidths(array("150"));
		   $pdf->Row(array(""),0);  
		   
		   $flag=3;
		   $pdf->SetX(30);
		   $pdf->SetAligns(array('L'));
		   $pdf->SetWidths(array("150"));
		   $pdf->Row(array("EXPENSE DETAILS"),0);  
		   
		  /*  $sel_ex_chk_clear="SELECT * FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Cheque' and status='Cleared' ";
		   $sel_ex_chkclear_res=pg_query($conn,$sel_ex_chk_clear);
		   while($row_ex_chkclearres=pg_fetch_object($sel_ex_chkclear_res))
					{
						$particulars=$row_ex_chkclearres->particulars;
						$ex_chk_clear_amt_each=$row_ex_chkclearres->amount;
						
						if($ex_chk_clear_amt_each)
							{
							    $flag=1;
								$pdf->SetX(30);
								$pdf->SetAligns(array('L','R'));
								$pdf->SetWidths(array(125,25));
								$pdf->Row(array($particulars,$ex_chk_clear_amt_each),0);
							}
							else
							{
							 //$ex_chkpen_amt=0.00;
								   $flag=3;
								   $pdf->SetX(30);
								   $pdf->SetAligns(array('L'));
								   $pdf->SetWidths(array("150"));
								   $pdf->Row(array(""),0);  
							}
							$ex_chk_clear_amt=$ex_chk_clear_amt+$ex_chk_clear_amt_each;
					} */
		   
		   
		   /*$sel_ex_chk_clear="SELECT sum(amount) as ex_chk_clear_amt FROM accounts.daily_receipt_d where rdate='$startdate'  and rtype='Cheque' and status='Cleared' ";
		   $sel_ex_chkclear_res=pg_query($conn,$sel_ex_chk_clear);
		   $row_ex_chkclearres=pg_fetch_object($sel_ex_chkclear_res);
		   $ex_chk_clear_amt= $row_ex_chkclearres->ex_chk_clear_amt;
		   $particulars_clr=getAfield($conn,"particulars","accounts.daily_receipt_d","where rdate='$startdate'  and rtype='Cheque' and status='Cleared'");
		   if($ex_chk_clear_amt)
			{
				$ex_chk_clear_amt=$ex_chk_clear_amt;
			}
			else
			{
			 $ex_chk_clear_amt=0.00;
			}
			
			$flag=1;
		    $pdf->SetX(30);
		    $pdf->SetAligns(array('L','R'));
		  	$pdf->SetWidths(array(125,25));
		    $pdf->Row(array($particulars_clr,$ex_chk_clear_amt),0);*/
		   
		   
		   $main_qey="SELECT amount,person,remarks FROM accounts.daily_expense_d where etype='Main' and edate='$startdate'";
           $result=pg_query($conn,$main_qey);
				while($row=pg_fetch_object($result))
				{
					   $person=$row->person;
					   $remarks=$row->remarks;
					   $amount_m=$row->amount;
					   $main_amount=$main_amount+$amount_m;
				  
				   	   $flag=1;
				   
					   $pdf->SetX(30);
					   $pdf->SetAligns(array('L','R'));
					   $pdf->SetWidths(array(125,25));
					   $pdf->Row(array($person."(Main)",$amount_m),0);
					   
					   $flag=3;
				       $pdf->SetX(30);
					   $pdf->SetAligns(array('L'));
					   $pdf->SetWidths(array("150"));
					   $pdf->Row(array($remarks),0);  
					
				}
				/*if($main_amount>0)
				{
					   $flag=3;
					   $pdf->SetX(30);
					   $pdf->SetAligns(array('L'));
					   $pdf->SetWidths(array("150"));
					   $pdf->Row(array("CASH REMMITTED TO BANK"),0);  
				}*/
				
			$flag=3;
		   $pdf->SetX(30);
		   $pdf->SetAligns(array('L'));
		   $pdf->SetWidths(array("150"));
		   $pdf->Row(array(""),0);  
				
				
		   $petty_qey="SELECT amount,person,remarks FROM accounts.daily_expense_d where etype='Petty' and edate='$startdate'";
           $result=pg_query($conn,$petty_qey);
				while($row=pg_fetch_object($result))
				{
					  $person=$row->person;
					  $remarks=$row->remarks;
					  $amount_p=$row->amount;
					  $petty_amount=$petty_amount+$amount_p;
				  
				 	  
				     $flag=1;
				     $pdf->SetX(30);
					 $pdf->SetAligns(array('L','R'));
					 $pdf->SetWidths(array(125,25));
					 $pdf->Row(array($person."(Petty)",$amount_p),0);
					 
					$flag=3;
				    $pdf->SetX(30);
				    $pdf->SetAligns(array('L'));
				    $pdf->SetWidths(array("150"));
				    $pdf->Row(array($remarks),0);  
				}
				/*if($petty_amount>0)
				{
					   $flag=3;
				       $pdf->SetX(30);
					   $pdf->SetAligns(array('L'));
					   $pdf->SetWidths(array("150"));
					   $pdf->Row(array("FOR PETTY EXPENCES"),0);  
			    }*/
				
		   $flag=3;
		   $pdf->SetX(30);
		   $pdf->SetAligns(array('L'));
		   $pdf->SetWidths(array("150"));
		   $pdf->Row(array(""),0);  
			
			
		   $refund_qey="SELECT amount,person FROM accounts.daily_expense_d where etype='Refund' and edate='$startdate'";
           $result=pg_query($conn,$refund_qey);
				while($row=pg_fetch_object($result))
				{
					  $person=$row->person;
					  $remarks=$row->remarks;
					  $amount_r=$row->amount;
					  $refund_amount=$refund_amount+$amount_r;
					  
				     $flag=1;
				     $pdf->SetX(30);
					 $pdf->SetAligns(array('L','R'));
					 $pdf->SetWidths(array(125,25));
					 $pdf->Row(array($person."(Refund)",$amount_r),0);
					 
					$flag=3;
				    $pdf->SetX(30);
				    $pdf->SetAligns(array('L'));
				    $pdf->SetWidths(array("150"));
				    $pdf->Row(array($remarks),0);  
				}
				/*if($refund_amount>0)
				{
				       $flag=3;
				       $pdf->SetX(30);
					   $pdf->SetAligns(array('L'));
					   $pdf->SetWidths(array("150"));
					   $pdf->Row(array("FOR REFUND COUNTER"),0);  
			    }*/
				
		    $flag=3;
			$pdf->SetX(30);
			$pdf->SetAligns(array('L'));
			$pdf->SetWidths(array("150"));
			$pdf->Row(array(""),0);  
			
			
			           $flag=3;
			           $pdf->SetX(30);
					   $pdf->SetAligns(array('L'));
					   $pdf->SetWidths(array("150"));
					   $pdf->Row(array(""),0);  
					   
					   $flag=3;
			           $pdf->SetX(30);
					   $pdf->SetAligns(array('L'));
					   $pdf->SetWidths(array("150"));
					   $pdf->Row(array(""),0);  
			
			            $flag=1;
						$pdf->SetX(30);
					    $pdf->SetAligns(array('L','R'));
					    $pdf->SetWidths(array(125,25));
					    $pdf->Row(array("TOTAL",($main_amount+$petty_amount+$refund_amount)),0);
		   
			           //$close_bal=($open_bal+$total_balamount1+$total_balamount2+$total_balamount3+$total_balamount4+$ex_cash+$ex_chkpen_amt)-($main_amount+$petty_amount+$refund_amount+$ex_chk_clear_amt);
			           $close_bal=($open_bal+$total_balamount1+$total_balamount2+$total_balamount3+$total_balamount4+$ex_cash+$ex_chk_clear_amt+$ex_neft+$ex_rtgs)-($main_amount+$petty_amount+$refund_amount);
					   $flag=1;
			           $pdf->SetX(30);
					   $pdf->SetAligns(array('L','R'));
					   $pdf->SetWidths(array(125,25));
					   $pdf->Row(array("Closing Balance",$close_bal),0);
					   
					   $flag=3;
					   $pdf->SetX(30);
					   $pdf->SetAligns(array('L'));
					   $pdf->SetWidths(array("150"));
					   $pdf->Row(array(""),0);  
					   
					  
			        $open_bal=$close_bal;
			
			 		  $date = new DateTime($startdate);
					  $date->modify('+1 day');
					  $startdate=$date->format('Y-m-d');	
		   }


$pdf->output();
?>
