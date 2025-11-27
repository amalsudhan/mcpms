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

 $counter_indx=$_REQUEST['counter'];
 $shift_id=$_REQUEST['shift_id'];
 if($shift_id) $Shiftval=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$shift_id");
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
			$this->Row(array("Counter Wise Sales Bill Report  From $date1 To $date2"),0);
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
//echo "<br>";
 $start_date=$db_from;
  if($db_from && $db_to)
{
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(50 ,50,50,30));
		$pdf->SetAligns(array('L','L','L','L'));
		$pdf->Row(array("Counter","Bill Number From","Bill Number To","Count Of Bills"),1);

		$countr_qry="SELECT * from parameter.counter_m where status='C' order by  counter_index";
		$execute_qry=pg_query($conn,$countr_qry);
		while($row=pg_fetch_object($execute_qry))
		{
			$counter_name=$row->counter_name;
			$counter_index=$row->counter_index;
		 //  echo "counter_name".$counter_name;
		   
				   if($counter_index)
				   {
							$startbillqry="SELECT  billno  FROM counter.sales_m where bill_date  between '$db_from' and '$db_to'   and  counter_index='$counter_index ' and cancel_flag!=3 
													and scheme_type is null and (counter_sale_holdstatus is null  or counter_sale_holdstatus=0) order by billno asc limit 1";
													   
													$startbill=pg_query($conn,$startbillqry);
													$rowstartbillqry=pg_fetch_object($startbill);
													$startbillno=$rowstartbillqry->billno;
															
							$endbillqry="SELECT  billno  FROM counter.sales_m where bill_date between '$db_from' and '$db_to'  and counter_index='$counter_index ' and cancel_flag!=3 
													and scheme_type is null and (counter_sale_holdstatus 
													is null  or counter_sale_holdstatus=0) order by billno desc limit 1";
													   
													$endbill=pg_query($conn,$endbillqry);
													$rowsendbillqry=pg_fetch_object($endbill);
													$endbillno=$rowsendbillqry->billno;
													
													
							$count="SELECT  count(billno ) as count FROM counter.sales_m where bill_date between '$db_from' and '$db_to'  and  counter_index='$counter_index ' and cancel_flag!=3 
													and scheme_type is null and (counter_sale_holdstatus is null  or counter_sale_holdstatus=0) ";
													   
													$counttbill=pg_query($conn,$count);
													$rowstcountqry=pg_fetch_object($counttbill);
													$countbillno=$rowstcountqry->count;
													
													$pdf->Row(array($counter_name,$startbillno,$endbillno,$countbillno),1);
				   }
				
		   
		}
		// Scheme-wise LP sales - Individual schemes based on scheme_index
		// Get distinct scheme_index values from sales_m where scheme_type is L or P
		$scheme_qry="SELECT DISTINCT s.scheme_index, s.scheme_type, l.cname, l.customer_id 
					 FROM counter.sales_m s 
					 LEFT JOIN parameter.lp_customer_m l ON s.scheme_index = l.customer_index 
					 WHERE s.bill_date between '$db_from' and '$db_to' 
					 AND s.cancel_flag!=3 
					 AND (s.scheme_type='L' OR s.scheme_type='P') 
					 AND (s.counter_sale_holdstatus is null OR s.counter_sale_holdstatus=0)
					 AND s.scheme_index IS NOT NULL
					 ORDER BY s.scheme_type, l.cname";
		
		$scheme_result=pg_query($conn,$scheme_qry);
		
		while($scheme_row=pg_fetch_object($scheme_result))
		{
			$scheme_index=$scheme_row->scheme_index;
			$scheme_type=$scheme_row->scheme_type;
			$scheme_name=$scheme_row->cname;
			$customer_id=$scheme_row->customer_id;
			
			// Use customer name if available, otherwise use customer_id, otherwise use scheme_type
			if($scheme_name)
				$display_name=$scheme_name;
			elseif($customer_id)
				$display_name=$customer_id;
			else
				$display_name='Scheme '.$scheme_type;
			
			// Get start bill for this scheme
			$startbillqry_scheme="SELECT billno FROM counter.sales_m 
								  WHERE bill_date between '$db_from' and '$db_to' 
								  AND cancel_flag!=3 
								  AND scheme_index=$scheme_index 
								  AND (counter_sale_holdstatus is null OR counter_sale_holdstatus=0) 
								  ORDER BY billno ASC LIMIT 1";
			
			$startbill_scheme=pg_query($conn,$startbillqry_scheme);
			$rowstartbill_scheme=pg_fetch_object($startbill_scheme);
			$startbillno_scheme=($rowstartbill_scheme) ? $rowstartbill_scheme->billno : '';
			
			// Get end bill for this scheme
			$endbillqry_scheme="SELECT billno FROM counter.sales_m 
								WHERE bill_date between '$db_from' and '$db_to' 
								AND cancel_flag!=3 
								AND scheme_index=$scheme_index 
								AND (counter_sale_holdstatus is null OR counter_sale_holdstatus=0) 
								ORDER BY billno DESC LIMIT 1";
			
			$endbill_scheme=pg_query($conn,$endbillqry_scheme);
			$rowendbill_scheme=pg_fetch_object($endbill_scheme);
			$endbillno_scheme=($rowendbill_scheme) ? $rowendbill_scheme->billno : '';
			
			// Get count for this scheme
			$count_scheme="SELECT count(billno) as count FROM counter.sales_m 
						   WHERE bill_date between '$db_from' and '$db_to' 
						   AND cancel_flag!=3 
						   AND scheme_index=$scheme_index 
						   AND (counter_sale_holdstatus is null OR counter_sale_holdstatus=0)";
			
			$counttbill_scheme=pg_query($conn,$count_scheme);
			$rowcount_scheme=pg_fetch_object($counttbill_scheme);
			$countscheme=($rowcount_scheme) ? $rowcount_scheme->count : 0;
			
			if($countscheme > 0)
			{
				$pdf->Row(array($display_name,$startbillno_scheme,$endbillno_scheme,$countscheme),1);
			}
		}

} 
$pdf->output();
?>
