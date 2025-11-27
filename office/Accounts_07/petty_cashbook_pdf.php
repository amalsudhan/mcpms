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
 $startdate=getdbdate($_REQUEST['sdate']);
 $enddate=getdbdate($_REQUEST['edate']);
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
						//$this->SetX(40);
						if($flag==1)
						{
						    //$pdf->SetFont('','B','9');
							$this->SetAligns(array('L','L','R'));
		                    $this->SetWidths(array(25,120,30));
						}
						else if($flag==2)
						{
						    //$pdf->SetFont('','I','8');
							$this->SetAligns(array('L','R'));
		                    $this->SetWidths(array(145,30));
						}
						else if($flag==3)
						{
						   //$pdf->SetFont('','','9');
						   $this->SetAligns(array('L','R'));
						   $this->SetWidths(array(145,30));
						}
						else if($flag==4)
						{
							//$pdf->SetFont('','B','8');
						    $this->SetAligns(array('L','R'));
						    $this->SetWidths(array(145,30));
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
			
			$title="Petty   Cashbook  Report  From   ".getdisplaydate($startdate)."  To  ".getdisplaydate($enddate);
			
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

$total_hand=0;
$open_bal=0;
$close_bal=0;
$maincash=0;
$close_bal=0;
   
   $sql="SELECT petty_cash_m_index,edate FROM accounts.petty_cash_m  WHERE edate BETWEEN  '$startdate' AND  '$enddate' and   
	  approveflg=3 order by edate asc";
   $res=pg_query($conn,$sql);
   if($res)
   {   
   	 while($obj=pg_fetch_object($res))
	 {
	    $open_bal=$open_bal;
	 	$index=$obj->petty_cash_m_index;
	    $edate=$obj->edate;
		$maincash=getAfield($conn,"amount ","accounts.cash_to_office_d","where rdate='$edate' order by rdate asc ");
		$d1 = strtotime($edate);
	    $d2 = strtotime($startdate); 
		$d3=strtotime($date1); 
		if($d1==$d2 &&  $d1!=$d3)
		{
			$dateDiff=1;
		}
		else
		{
			$datetimeObj1 = new DateTime($date1);
			$datetimeObj2 = new DateTime($edate);
			$interval = $datetimeObj1->diff($datetimeObj2);
			$dateDiff = $interval->format('%R%a');
		}
        if($dateDiff != 0)
	    {
		$date=getdisplaydate($edate);
		    
			  $flag=1;
			 
             $pdf->SetAligns(array('L','L','R'));
		     $pdf->SetWidths(array(25,120,30));
			
			 $pdf->SetFont('','B','9');
		     $pdf->Row(array( $date,"Opening Balance" ,$open_bal),1);
			 /*$pdf->SetAligns(array('L'));
		     $pdf->SetWidths(array(175));
		     $pdf->Row(array(""),1);*/
			  if($maincash)
			  {
			       $flag=2;
			      $pdf->SetAligns(array('L','R'));
		          $pdf->SetWidths(array(145,30));
				
				  $pdf->SetFont('','I','8');
			      $pdf->Row(array("Received from Main Cash",$maincash),1);
			  }
			 $sq="select * from  accounts.petty_cash_d   WHERE petty_cash_m_index IN(SELECT petty_cash_m_index  FROM  	
			 accounts.petty_cash_m WHERE  edate='$edate')" ;
			 $ru=pg_query($conn,$sq);
			 if($ru)
			 {
			 	while($row=pg_fetch_object($ru))
				{
				   $particular=$row->particular;
				   $amount=$row->amount;
				   $total_hand=$total_hand+$amount;
				   $close_bal=($open_bal+$maincash)-$total_hand;
				   
				      $flag=3;
				   $pdf->SetAligns(array('L','R'));
		           $pdf->SetWidths(array(145,30));
				
				   $pdf->SetFont('','','9');
				   $pdf->Row(array($particular,$amount),1);
				}
			 }
			 if(!$maincash)$maincash=0;
			 $maincash=$maincash+$open_bal;
			 $flag=4;
			 $pdf->SetAligns(array('L','R'));
		     $pdf->SetWidths(array(145,30));
			
			 $pdf->SetFont('','B','8');
			 $pdf->Row(array("Cash in Hand",$maincash),1);
			 $pdf->Row(array("Total Expenses",$total_hand),1);
			 $pdf->Row(array("Closing Balance",$close_bal),1);
			 $open_bal=$close_bal;
			 $total_hand=0;
        }
		$date1=$edate;
		//$pdf->Ln(2);
	 }
   }
$pdf->output();
?>
