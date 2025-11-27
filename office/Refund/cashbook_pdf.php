<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
 $cash_Qry=$_SESSION['cashsql'];
$daily_Qry=$_SESSION['dailysql'];
$sel=$_SESSION['selrefund'];
$cnt=$_SESSION['count'];
$selqry=$_SESSION['selqry'];
 $setdate=$_SESSION['setdate'] ;
$startdate=$_SESSION['startdate'] ;
$enddate=$_SESSION['enddate'] ;
////$startdate_date=$getdisplaydate($startdate);
//$newDate = date("d-m-Y", strtotime($startdate));
//echo $cnt;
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
				global $category;
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						 $this->SetWidths(array(100,80));
						$this->SetAligns(array('L','R'));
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
			$this->SetWidths(array(200));
			$title=$_SESSION['title'];
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS PAYING COUNTER"),0); 
			$this->Ln();
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetFont('times','BU',10);
			$this->Row(array("Cash Book"),0); 
			$this->SetFont('times','',8);
			$this->Ln();
			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			//$this->Row(array($title),0);
				
			$this->Ln(5);
			//$data_head1=array("Sl No.","Employee ID","Employee Name","Pay Date","Basic","Leave","Deduction","Allowance","Salary");
			$this->SetWidths(array(30,50,80,20));
			//$this->SetAligns(array(C,C,C,C,C,C,C,C,C));
			//$this->Row($data_head1); 
			$this->SetAligns(array('C','C','R','C'));
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

$total_hand=0;
$open_bal=0;
$close_bal=0; 
//$days=dayCount($setdate,$startdate); 
$first_date = strtotime($setdate);
$second_date = strtotime($startdate);
$offset = $second_date-$first_date; 
$days= floor($offset/60/60/24); 
for($j=0;$j<$days;$j++)
{
//echo "<br>"."haiiiiiiiiiii".$j;
$open_bal=$open_bal+$close_bal;
//echo "<br>"."<br>"."Opening Balance--------------------------------".$open_bal;
$close_bal=0;


 $sel="select sum(amount) as tot from  accounts.cash_to_refund_d where rdate='$setdate' ";//refno_index is not null
				
		$res=pg_query($conn,$sel);
		$row=pg_fetch_object($res);
		$am=$row->tot;
$sel_main_amt="select sum(refund_amount) as amt from counter.refund_m where refund_date='$setdate' ";
			
		$selmainsult=pg_query($conn,$sel_main_amt);
		$rowresultmain=pg_fetch_object($selmainsult);
		$main_amt=$rowresultmain->amt;
		
	$close_bal=($open_bal+($am-$main_amt));
		 
		 
		  $date = new DateTime($setdate);
		  $date->modify('+1 day');
		  $setdate=$date->format('Y-m-d');	
		  
		 $open_bal=0;
		
//echo "<br>"."<br>"."Opening Balance--------------------------------of 29-01-2017".$open_bal=($am)-($main_amt+$petty_amt+$refund_amt);
	
			
} 
 $open_bal=$close_bal;
		//  echo "<br>"."-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------"; 
		    
		 //  $days=dayCount($startdate,$enddate); 
		 $first_date = strtotime($startdate);
		$second_date = strtotime($enddate);
		$offset = $second_date-$first_date; 
		$days= floor($offset/60/60/24); 
		$days=$days+1;   

for($i=0;$i<$days;$i++)
		   { 
		   $newDate = date("d-m-Y", strtotime($startdate));
		    $tot_amount=0;  $tot_refund_amount=0; 
			$pdf->SetWidths(array(100,80));
			$pdf->SetAligns(array('L','R'));
			$pdf->SetFont('','B','9');
			$pdf->Row(array($newDate. '          Opening balance',$open_bal),1);
			
			 $sql="select * from  accounts.cash_to_refund_d where rdate='$startdate' ";//refno_index is not null
			 $result=pg_query($conn,$sql);
			
				while($row=pg_fetch_object($result))
				{
				    $amount=$row->amount;
					$tot_amount=$tot_amount+$amount;
				    $refno=$row->refno;
					$person=getAfield($conn,"person","accounts.daily_expense_d","where refno='$refno'");
					$pdf->SetWidths(array(100,80));
					$pdf->SetAligns(array('L','R'));
					$pdf->SetFont('','','8');
					$pdf->Row(array('Received From Main cash ',$amount),1);
					$pdf->SetWidths(array(180));
					$pdf->SetAligns(array('L'));
					$pdf->Row(array($person),1);
					
				}
				
				$selrefund="select refund_amount,billno from counter.refund_m where refund_date='$startdate' ";//refund_index is not null and refund_date is not null
				$result1=pg_query($conn,$selrefund);
					 while($rows1=pg_fetch_object($result1))
					 {
					   $refund_amount=$rows1->refund_amount;
					   $tot_refund_amount= $tot_refund_amount+$refund_amount;
					   $billno=$rows1->billno;
					   $pdf->SetWidths(array(100,80));
						$pdf->SetAligns(array('L','R'));
						$pdf->SetFont('','','8');
						$pdf->Row(array('Refund Bill Counter      '.$billno,$refund_amount),1);
					 				   
					}
					$pdf->SetWidths(array(100,80));
					$pdf->SetAligns(array('L','R'));
					$pdf->Row(array('Total Receipt',$tot_amount),1);
					$pdf->Row(array('Total Expenses',$tot_refund_amount),1);
					$closing_bal=($tot_amount-$tot_refund_amount)+($open_bal);
					$pdf->SetFont('','B','9');
					$pdf->Row(array('Closing Balance',$closing_bal),1);
					
					$open_bal=$closing_bal;
			
			 		  $date = new DateTime($startdate);
					  $date->modify('+1 day');
					  $startdate=$date->format('Y-m-d');	
	        }



		
$pdf->output();
?>
