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


 //$counter_indx=$_REQUEST['counter'];
// $shift_id=$_REQUEST['shift_id'];
 //if($shift_id) $Shiftval=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$shift_id");
 //echo $Shiftval;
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
				global $category;
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						
							$this->SetFont('','','8');
							$this->SetWidths(array(20 ,30,40,40,15,15,15));
							$this->SetAligns(array('L','L','L','L','L','L','L'));
							$this->Row(array("Date","Shift","Bill Number From","Bill Number To","Sales","Refund","Balance"),0);
							
						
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
			$countr_indx=$_REQUEST['counter'];
			if($countr_indx)
			$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
			$this->SetWidths(array(180));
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
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));
			if($date1 && $date2)
			$this->Row(array("Collection  Report Of $countr_id From $date1    To     $date2"),0);
			else
			$this->Row(array("Sales Ledger Details Of $countr_id And Date $date1"),0);
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

$date_from=date_create($db_from);
$date_to=date_create($db_to);
$diff=date_diff($date_from,$date_to);
$days=$diff->format("%R%a days");
$days=$days+1;
//$start_date=$db_from;
 
 
 
 
 $start_date=$db_to;
$start_date;

 $shiftnextdate = date ("Y-m-d", strtotime("+1 days", strtotime($start_date)));


if($db_from && $db_to )
{
		

	$counterqry="SELECT *  FROM parameter.counter_m where status='C'order by counter_id";
	$counter_qry=pg_query($conn,$counterqry);
	//$rowshiftqry=pg_fetch_object($shift_qry);

	$pdf->SetFont('','B','12');
	$pdf->SetWidths(array(40 ,30,40,40,40));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
	$pdf->Row(array("counter_name","no","Sales","Refund","Balance"),1);





		while($Rows=pg_fetch_object($counter_qry))
		{$sale=0;
		$refund=0;
		$balance=0;
		$numbill=0;
		$counter_index=$Rows->counter_index;
		$counter_name=$Rows-> counter_name;
		//echo "counter_index===============================".$counter_index;echo"<br>" ;
		//echo "counter_name===============================".$counter_name."=============================================";echo"<br>" ;
		
			 $shiftqry="SELECT shiftid  FROM parameter.counter_shift where counter_index='$counter_index'";
			$shift_qry=pg_query($conn,$shiftqry);
		//$rowshiftqry=pg_fetch_object($shift_qry);

			while($Rows1=pg_fetch_object($shift_qry))
			{
		
				$shift_id=$Rows1->shiftid;//echo "<br>";
				//echo"shift============".$shift_id;
				
				
				
				
		   if($shift_id=='1' || $shift_id=='2' || $shift_id=='4')
				{//echo 'hai'.$counter_index.$shift_id.$date_from.$date_to;
				 $selqry1="SELECT sum(total) as tot FROM counter.sales_m where counter_index='$counter_index' 
							and cancel_flag!=3 and shift='$shift_id' and scheme_type is null and bill_date between '$db_from' and '$db_to' 
							and (counter_sale_holdstatus  is null  or counter_sale_holdstatus=0)";
				//echo "<br>";echo "<br>";
			 	$selRfndqry1="select sum(refund_amount) as rfnd_tot  from counter.refund_m where refund_date between '$db_from' and '$db_to' and  
								counter_index= '$counter_index ' and shift='$shift_id' ";   
			   
			 	$endbillqry="SELECT  count(*) as rows FROM counter.sales_m where bill_date between '$db_from' and '$db_to'  and counter_index='$counter_index ' and cancel_flag!=3 
						    and shift='$shift_id' and scheme_type is null and (counter_sale_holdstatus 
						    is null  or counter_sale_holdstatus=0)";
																
				}
				else
				{
				
				
				 $selqry1="select sum(total) as tot from counter.sales_m where created  between  '$db_from 18:00:00'::timestamp and  
			       		'$shiftnextdate 08:00:00'  and   counter_index= $counter_index and scheme_type is null and cancel_flag!=3 
			          	 and (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and shift='$shift_id'";
			
				 $selRfndqry1="select sum(refund_amount) as rfnd_tot from counter.refund_m where created between 
	 						 '$db_from 18:00:00'::timestamp and  '$shiftnextdate 08:00:00'  and  counter_index= '$counter_index' and shift='$shift_id'";
			 $endbillqry="select count(*) as rows from counter.sales_m where created  between  '$db_from 18:00:00'::timestamp and  
								'$shiftnextdate 08:00:00'  and   counter_index='$counter_index' and scheme_type is null and cancel_flag!=3 
								and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)and shift='$shift_id'";
			
			
			
			}
					$selresult1=pg_query($conn,$selqry1);
								$rowresult1=pg_fetch_object($selresult1);
								$amount1=$rowresult1->tot;
								if($amount1)
								{
										$amount1=$amount1;
										$sale=$sale+$amount1;
								//echo "<br>";echo "amount================".$amount1;echo "<br>";
								}
								else
								{
								 $amount1=0.00;
								 //echo "<br>";
								//echo "amount================".$amount1;echo "<br>";
								}
				
				
				
				$selrefndres1=pg_query($conn,$selRfndqry1);
								$rowrfndres1=pg_fetch_object($selrefndres1);
								$refamount1=$rowrfndres1->rfnd_tot;
								if($refamount1)
								{
									$refamount1=$refamount1;
									$refund=$refund+$refamount1;
									//echo "<br>";echo "refund amount================".$refamount1;echo "<br>";
								}
								else
								{
								$refamount1=0.00;
								//echo "refund amount================".$refamount1;echo "<br>";
								}
								
								//$balance=$amount1-$refamount1;
    							//echo "balance=========================".$balance;
			
			
					$endbill=pg_query($conn,$endbillqry);
								$rowsendbillqry=pg_fetch_object($endbill);
								 $endbillno=$rowsendbillqry->rows;
								if($endbillno)
								{
									$endbillno=$endbillno;
									$numbill=$numbill+$endbillno;
									//echo "refund amount================".$refamount1;echo "<br>";
								}
								else
								{
								$endbillno=0.00;
								//echo "refund amount================".$refamount1;echo "<br>";
								}
			
	  //echo"sale===================".$endbillno;echo "<br>";
								
								
			
			$balance=$sale-$refund;
			$tot_sale=$sale+$tot_sale;
			
			}//while 222222
															
		//echo "<br>";echo "sale=====================".$sale;echo "<br>";
		//echo "<br>";echo "refund=====================".$refund;echo "<br>";
		//echo "<br>";
		//$balance=$sale-$refund;
     $pdf->SetFont('','','12');
	$pdf->SetWidths(array(40,30,40,40,40));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
	$pdf->Row(array("$counter_name","$numbill","$sale","$refund","$balance"),1);
				$total=$total+$balance;
		}//while 11111
		$pdf->SetFont('','B','11');
	$pdf->SetWidths(array(150,40));
	$pdf->SetAligns(array('R','L'));
	$pdf->Ln(3);
	$pdf->Row(array("Total collection ",$total),0);
	
}//ifffffff



$pdf->output();
?>

