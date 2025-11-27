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

$startdate=$_REQUEST['startdate'];
if($startdate)
		$startdate=getdbdate($startdate);
$enddate=$_REQUEST['enddate'];
if($enddate)
		$enddate=getdbdate($enddate);
	
 //$setdate=$_SESSION['setdate'];
 //$startdate=$_SESSION['startdate'];
// $enddate=$_SESSION['enddate'];
 
 $startdate1=$startdate;
 $startdate2=getdisplaydate($startdate1);
 $enddate1=$enddate;
 $enddate2=getdisplaydate($enddate1);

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
				
				global $flag; 
				//$this->SetY(-20);
				
				//If the height h would cause an overflow, add a new page immediately
				
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						//$this->SetX(30);
						
						if($flag==4)
						{
						$this->SetX(30);
						$this->SetAligns(array('L'));
						$this->SetWidths(array(150));
						
						
						}					
						/*if($flag==3)
						{
						 $this->SetAligns(array('L'));
				  		 $this->SetWidths(array("150"));
						}*/
						
						if($flag==2)
						{
							$this->SetX(60);
							$this->SetAligns(array('L','R'));
							$this->SetWidths(array(80,40));
						}
						
						if($flag==1)
						{
							$this->SetX(30);
							$this->SetAligns(array('L','R'));
							$this->SetWidths(array(110,40));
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
			global $startdate,$enddate;
			$this->SetWidths(array(150));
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
			
			$title="Petty Cashbook Report From ".getdisplaydate($startdate)." To ".getdisplaydate($enddate);
			
			$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(150));
			$this->Row(array($title),0);
				
			$this->Ln(2);
			
		 }
}
/******************************************************************************/					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

$first_date = strtotime($setdate);
$second_date = strtotime($startdate);
$offset = $second_date-$first_date; 
$days= floor($offset/60/60/24);

$open_bal=0;
$close_bal=1354.25;
$tot_recpt_perd=0;
$tot_payment_perd=0;
$open_bal_perd=0;
$balance_period=0;
$cash_hand=0;
    
/*for($j=0;$j<$days;$j++)
{
  $open_bal=$open_bal+$close_bal;
  $close_bal=0;
  $amt=0;
  
		 $sel_recp="select sum(amount) as tot from accounts.cash_to_office_d where rdate='$setdate'";//total receipt amount
		 $res=pg_query($conn,$sel_recp);
		 $row=pg_fetch_object($res);
		 $tot=$row->tot;
		 
		 $sel_petty_pay__amt="SELECT petty_cash_m_index,edate FROM accounts.petty_cash_m WHERE edate='$setdate' and approveflg=3"; //Total expence
		 $selpetty_pay_sult=pg_query($conn,$sel_petty_pay__amt);
		  while($rowresult_petty_pay=pg_fetch_object($selpetty_pay_sult))
		   {
			  $petty_cash_m_index=$rowresult_petty_pay->petty_cash_m_index;
			
				$sel="SELECT sum(amount) as amt FROM accounts.petty_cash_d WHERE petty_cash_m_index=$petty_cash_m_index";
				$res=pg_query($conn,$sel);
				$row=pg_fetch_object($res);
				$am=$row->amt;
				$amt=$amt+$am;
		   }
		   
	  $close_bal=($open_bal)+($tot-$amt);
  
	  $date = new DateTime($setdate);
	  $date->modify('+1 day');
	  $setdate=$date->format('Y-m-d');	
	  
	 $open_bal=0; 
}*/

$sel_recp="SELECT sum(amount) as recp_amnt FROM accounts.cash_to_office_d where rdate<'$startdate' ";
$res=pg_query($conn,$sel_recp);
$row=pg_fetch_object($res);
$tot=$row->recp_amnt;

$sel_petty_pay_amt="SELECT sum(amount) as exp_amnt FROM accounts.petty_cash_d where petty_cash_m_index in(select petty_cash_m_index  from accounts.petty_cash_m  where edate<'$startdate')"; 
$res=pg_query($conn,$sel_petty_pay_amt);
$row=pg_fetch_object($res);
$amt=$row->exp_amnt;

$close_bal=$close_bal+($open_bal)+($tot-$amt);
$close_bal_for_last=$close_bal;


		   
$open_bal=$close_bal;
			//$open_bal=885;
   $open_bal_perd= $open_bal; // for talling the total amount for a period
			
		    // echo "<br>"."-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------"; 
    $first_date = strtotime($startdate);
	$second_date = strtotime($enddate);
	$offset = $second_date-$first_date; 
	$days= floor($offset/60/60/24);

	$days=$days+1;
	
	
	 for($i=0;$i<$days;$i++)
		   { 
		    		$tot_recpt=0; $tot_payment=0;$tot=0;$am=0;
			
			//echo "<br>"."<br>"."Opening Balance===============================================".$open_bal;
			//$close_bal
			//echo "<br>";
			//echo "<br>";
					$flag=4;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L'));
					$pdf->SetWidths(array(150));
					$pdf->Row(array("-------------------------------------------------------------------------------------------------------------------------------------------"),0);
					
					$flag=1;
			        $pdf->SetX(30);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(110,40));
					$open_startdate=getdisplaydate($startdate);
					$pdf->Row(array("Opening Balance of Date $open_startdate ",$open_bal),0);
					
					$flag=4;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L'));
					$pdf->SetWidths(array(150));
					$pdf->Row(array("-------------------------------------------------------------------------------------------------------------------------------------------"),0);
			
					 $sel_recp="select sum(amount) as tot from accounts.cash_to_office_d where rdate='$startdate'";//total receipt amount
				     $res=pg_query($conn,$sel_recp);
					 $row=pg_fetch_object($res);
					 $tot=$row->tot;
					 if(!$tot)
					 {
					 	 $tot=0.00;
					 }
					 $tot_recpt=$tot_recpt+$tot;
					 $cash_hand=$tot_recpt+$open_bal;
					 $tot_recpt_perd=$tot_recpt_perd+$tot_recpt;
					 
					 //echo "<br>"."<br>"."Receive dfrom Maincash===============================================".$tot;
					 $flag=2;
			        $pdf->SetX(60);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(80,40));
					$pdf->Row(array("Receive dfrom Maincash ",$tot),0);
					
					
					
			       $sel_petty_pay__amt="SELECT petty_cash_m_index,edate FROM accounts.petty_cash_m WHERE edate='$startdate' and approveflg=3"; //Total expence
					 $selpetty_pay_sult=pg_query($conn,$sel_petty_pay__amt);
					  while($rowresult_petty_pay=pg_fetch_object($selpetty_pay_sult))
					   {
					       $petty_cash_m_index=$rowresult_petty_pay->petty_cash_m_index;
						
							 $sel="SELECT amount,particular,remarks FROM accounts.petty_cash_d WHERE petty_cash_m_index=$petty_cash_m_index";
							 $respay=pg_query($conn,$sel);
							 while($rowresult_pay=pg_fetch_object($respay))
					  			 {
									 $am=$rowresult_pay->amount;
									 $particular=$rowresult_pay->particular;
									 $remarks=$rowresult_pay->remarks;
									 
									$flag=4;
									$pdf->SetX(30);
									$pdf->SetAligns(array('L'));
									$pdf->SetWidths(array("150"));
									$pdf->Row(array(""),0);  
									 
									 //echo "<br>"."<br>".$particular."==============================".$am;
									 $flag=2;
									$pdf->SetX(60);
									$pdf->SetAligns(array('L','R'));
									$pdf->SetWidths(array(80,40));
									$pdf->Row(array($particular,$am),0);
									
									$flag=2;
									$pdf->SetX(60);
									$pdf->SetAligns(array('L','R'));
									$pdf->SetWidths(array(80,40));
									$pdf->Row(array($remarks),0);
									 
									 //$amt=$amt+$am;
									 $tot_payment= $tot_payment+$am;
									 
							    }
					   } 
					   
				  $tot_payment_perd= $tot_payment_perd+ $tot_payment;   
					   
				 //echo "<br>"."<br>"."-----------------------------------------------------------------------------------------------------------------------";
				    $flag=4;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L'));
					$pdf->SetWidths(array(150));
					$pdf->Row(array("-------------------------------------------------------------------------------------------------------------------------------------------"),0);
					
				  //echo "<br>"."<br>"."Total Rceipts==============================".$tot_recpt;
				    $flag=2;
				    $pdf->SetX(60);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(80,40));
					$pdf->Row(array("Cash In Hand",$cash_hand),0);
									
				// echo "<br>"."<br>"."Total Expenses==============================".$tot_payment;
				    $flag=2;
				    $pdf->SetX(60);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(80,40));
					$pdf->Row(array("Total Expenses",$tot_payment),0);
					
				  //echo "<br>"."<br>"."Balance==============================".$balance=($tot_recpt-$tot_payment);
				    $balance=($tot_recpt-$tot_payment);
					/*$flag=2;
				    $pdf->SetX(60);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(80,40));
					$pdf->Row(array("Balance",$balance),0);*/
					
				 //echo "<br>"."<br>"."Closing Balance====================".$close_bal=($open_bal)+($tot_recpt-$tot_payment);
				    $close_bal=($open_bal)+($tot_recpt-$tot_payment);
					$flag=2;
				    $pdf->SetX(60);
					$pdf->SetAligns(array('L','R'));
					$pdf->SetWidths(array(80,40));
					$pdf->Row(array("Closing Balance",$close_bal),0);
									
				    $flag=4;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L'));
					$pdf->SetWidths(array(150));
					$pdf->Row(array("-------------------------------------------------------------------------------------------------------------------------------------------"),0);
					
					
					$flag=4;
					$pdf->SetX(30);
					$pdf->SetAligns(array('L'));
					$pdf->SetWidths(array(150));
					
					
			 	$open_bal=$close_bal;
			 
			  $date = new DateTime($startdate);
			  $date->modify('+1 day');
			  $startdate=$date->format('Y-m-d');	
	     }
		 
	$flag=4;
	$pdf->SetX(30);
	$pdf->SetAligns(array('L'));
	$pdf->SetWidths(array("150"));
	$pdf->Row(array(""),0);  
		
	$flag=4;
	$pdf->SetX(30);
	$pdf->SetAligns(array('L'));
	$pdf->SetWidths(array(150));
	$pdf->Row(array("-------------------------------------------------------------------------------------------------------------------------------------------"),0); 

	$flag=1;
	$pdf->SetX(30);
	$pdf->SetAligns(array('L','R'));
	$pdf->SetWidths(array(110,40));
	$open_startdate=getdisplaydate($startdate);
	$pdf->Row(array("Opening Balance As On  $startdate2 ",$close_bal_for_last),0);	 
	
	$sel_recp="SELECT sum(amount) as recp_amnt FROM accounts.cash_to_office_d where rdate between '$startdate1' and '$enddate1' ";
	$res=pg_query($conn,$sel_recp);
	$row=pg_fetch_object($res);
	$tot=$row->recp_amnt;

	$flag=1;
	$pdf->SetX(30);
	$pdf->SetAligns(array('L','R'));
	$pdf->SetWidths(array(110,40));
	$open_startdate=getdisplaydate($startdate);
	$pdf->Row(array("Cash Received From Maincash As On $startdate2 to $enddate2",$tot),0);	
	
	$tot_cash_hand=number_format(($close_bal_for_last+$tot),2);
	$flag=1;
	$pdf->SetX(30);
	$pdf->SetAligns(array('L','R'));
	$pdf->SetWidths(array(110,40));
	$open_startdate=getdisplaydate($startdate);
	$pdf->Row(array("Cash Received From Maincash As On $startdate2 to $enddate2",$tot_cash_hand),0);	
	
	$sel_petty_pay_amt="SELECT sum(amount) as exp_amnt FROM accounts.petty_cash_d where petty_cash_m_index in(select petty_cash_m_index  from accounts.petty_cash_m  where edate  between '$startdate1' and '$enddate1')"; 
	$res=pg_query($conn,$sel_petty_pay_amt);
	$row=pg_fetch_object($res);
	$amt=$row->exp_amnt;
	
	$flag=1;
	$pdf->SetX(30);
	$pdf->SetAligns(array('L','R'));
	$pdf->SetWidths(array(110,40));
	$open_startdate=getdisplaydate($startdate);
	$pdf->Row(array("Petty Expenses As On $startdate2 to $enddate2",$amt),0);	 
	
	$flag=1;
	$pdf->SetX(30);
	$pdf->SetAligns(array('L','R'));
	$pdf->SetWidths(array(110,40));
	$open_startdate=getdisplaydate($startdate);
	$pdf->Row(array("Closing Balance As On $enddate2",($close_bal_for_last+$tot)-($amt)),0);	 







$pdf->output();
?>