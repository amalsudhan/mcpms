<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
//$counter_index=$_REQUEST['counter_index'];
//$shiftid=$_REQUEST['shiftid'];
/******************************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
	
 echo $date1=$_REQUEST['date1'];
if($date1)
		 $db_from=getdbdate($date1);
		 
echo $date2=$_REQUEST['date2'];
if($date2)
		 $db_to=getdbdate($date2);

 echo $countr_indx=$_REQUEST['counter_sel'];
 echo $shift_id=$_REQUEST['shift_sel'];


/******************************************************************/
if($shift_id) $Shiftval=getAfield($conn,"shift_value","parameter.shifttime","where shift_id=$shift_id");
//$date1=$_REQUEST['userdat'];
$splitdate=explode('/',$date1);
$newdate=$splitdate[0].'-'.$splitdate[1].'-'.$splitdate[2];
if($date1)
	$db_from=getdbdate($date1);

//$qry=$_SESSION['qry_sale'];
//$rprt_typ=$_REQUEST['rprt'];
//$search_by=$_SESSION['search_by'];
//$search_type=$_SESSION['search_type'];
//$search_value=$_REQUEST['serch_val'];
//$rprt_typ=$_SESSION['rprt_typ'];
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
				$h=4*$nb;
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
						$this->MultiCell($w,.25,$data[$i],0,$a);
						//Put the position to the right of the cell
						$this->SetXY($x+$w,$y);
				}
				//Go to the next line
				$this->Ln($h);
		}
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
							/*$this->SetFont('','B','9');
							$this->SetWidths(array(15,50,20,25,25,25));
							$this->SetAligns(array('C','C','C','C','C','C'));*/
							$this->SetFont('','','8');
							$this->SetWidths(array(20 ,30,40,40,15,15,15));
							$this->SetAligns(array('L','L','L','L','L','L'));
							$this->Row(array("Sl No.","Product Name","Type","Company Id","Batch Id","Sales qty","Amount"),0);

							
							/*$this->Row(array("Sl No.","Product Name","Type","Company Id","Batch Id","Amount"),1);
							$this->SetFont('','','9');
							$this->SetAligns(array('C','L','C','C','C'));*/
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
			global $title;
			global $radio;
			global $Shiftval;
			$conn=dbconnect();
			//$date1=$_REQUEST['userdat'];
			
			//$date2=$_REQUEST['datep2'];
			
			//$data_head1=array($title);
			/*$countr_indx=$_REQUEST['countr'];
			if($countr_indx)
			$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");*/
			$title_cnd=$_SESSION['title_cnd'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',12);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS PAYING COUNTER"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('times','',10);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetFont('','B','10');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			if($date1)
			{
				$this->SetAligns(array('L'));
				$this->Row(array("Shift Wise Sales Reports Of $Shiftval on $date1"),0);
				
			}
			
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
//$prev_date='2017-09-24';
$date = new DateTime($newdate);
			  $date->modify('-1 day');
			  $prev_date=$date->format('Y-m-d');	

/*if($date1)
{
if($shift_id=='3')
{

	  // $salestarttime=getAfield($conn,"bill_time","counter.sales_m","where bill_date='$prev_date' and counter_index='$countr_indx' and shift='$shift_id' order by billno asc limit 1 ");
	  $salestarttime='18:00:00';
	  //echo "time".$salestarttime;
//$prev_date_time=$prev_date." ".$salestarttime;
 $qry="select batch_id,quantity,product_index,amount from counter.sales_d where bill_index IN (select bill_index from counter.sales_m where shift='$shift_id' and counter_index=$countr_indx  and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and created  between 
						  '$prev_date $salestarttime'::timestamp and  '$db_from 08:00:00'::timestamp and scheme_type is null and cancel_flag!='3')";
 

$pdf_qry=pg_query($conn,$qry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('','B','8');
	//$pdf->SetWidths(array(15,60,20,25,25,25));
	//$pdf->SetAligns(array('C','C','C','C','C','C'));
	
	$pdf->SetWidths(array(20 ,30,40,40,15,15,15));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
	$pdf->Row(array("Date","Shift","Bill Number From","Bill Number To","Sales","Refund","Balance"),0);
	
	//$sl=1;
	$tot_amnt=0;
	$sumc=0;
	
	while($Rows=pg_fetch_object($pdf_qry))
	{
		
		//$batch_id=$Rows->batch_id;
		//$product_index=$Rows->product_index;
		//$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		//$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		//$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
		//$sum_total=$sum_total+$count;
		$amount=$Rows->amount;
		//$tot_amnt=$tot_amnt+$amount;
		 $tot_amnt=getAfield($conn,"sum(total)","counter.sales_m"," where shift='$shift_id' and counter_index=$countr_indx and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and created  between 
						  '$prev_date $salestarttime'::timestamp and   '$db_from 08:00:00'::timestamp and scheme_type is null and cancel_flag!='3'");
		$sales=$Rows->quantity;
		
		$sumc+=$count;
		$pdf->SetFont('','','8');
		//$pdf->SetWidths(array(15,60,20,25,25,25));
		//$pdf->SetAligns(array('C','L','C','C','C','C'));
		
		//$pdf->SetWidths(array(15,60,20,25,30,20,25));
		//$pdf->SetAligns(array('L','L','L','L','L','L','C'));
		//$pdf->Row(array($sl,$description,$ptype,$mfgr,$batch_id,$sales,$amount),0);
		
		//$sl++;
		$category=1;
		$refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
						(select bill_index  from counter.sales_m where counter_index=$countr_indx and scheme_type is null and cancel_flag!='3') and  created  between 
						  '$prev_date $salestarttime'::timestamp and   '$db_from 08:00:00'::timestamp  and shift='$shift_id'");
	 if($refund>0)
	 {
	 	$refund=$refund;
	 }
	 else
	 {
	  $refund=0.00;
	 }
	$net=$tot_amnt - $refund;
	}
	
	/*echo "hiiiii". $refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
						(select bill_index  from counter.sales_m where counter_index=$counter_index and scheme_type is null and cancel_flag!='3') and  created  between 
						  '$prev_date 19:00:00'::timestamp and   '$db_from 08:00:00'::timestamp and shift='$shift_id'");
	 if($refund>0)
	 {
	 	$refund=$refund;
	 }
	 else
	 {
	  $refund=0.00;
	 }
	$net=$tot_amnt - $refund;
	
	*/
 /*$qry_bill_from="SELECT bill_index,billno FROM counter.sales_m where created  between 
						  '$prev_date $salestarttime'::timestamp and  '$db_from 08:00:00'::timestamp and counter_index='$countr_indx' and shift='$shift_id'  and scheme_type is null and cancel_flag!='3' order by bill_index asc limit 1";
 $pdf_qry_from=pg_query($conn,$qry_bill_from);
while($Rowfrom=pg_fetch_object($pdf_qry_from))
	{
		
		$billno_from=$Rowfrom->billno;
	}
	
$qry_bill_to="SELECT bill_index,billno FROM counter.sales_m where created  between 
						  '$prev_date $salestarttime'::timestamp and  '$db_from 08:00:00'::timestamp and counter_index='$countr_indx' and shift='$shift_id'  and scheme_type is null and cancel_flag!='3' order by bill_index desc limit 1";
 $pdf_qry_to=pg_query($conn,$qry_bill_to);
while($Rowto=pg_fetch_object($pdf_qry_to))
	{
		
		$billno_to=$Rowto->billno;
	}
	$pdf->SetFont('','','8');
	$pdf->SetWidths(array(20,30,40,40,15,15,15));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
	$pdf->Row(array("$date1","$Shiftval","$billno_from","$billno_to","$tot_amnt","$refund","$net"),0);
	
		/*$pdf->SetFont('','B','8');
		$pdf->SetWidths(array(170,25));
		$pdf->SetAligns(array('R','C'));
		$pdf->Row(array("Sales Total",$tot_amnt),0);
		
		$pdf->SetFont('','B','8');
		$pdf->SetWidths(array(170,25));
		$pdf->SetAligns(array('R','C'));
		$pdf->Row(array("Refund Amount",$refund),0);
		
		$pdf->SetFont('','B','8');
		$pdf->SetWidths(array(170,25));
		$pdf->SetAligns(array('R','C'));
		$pdf->Row(array("Net Amount",$net),0);*/
		
		
	/*}
	}
	else
	{
	  $qry="select batch_id,quantity,product_index,amount from counter.sales_d where bill_index IN (select bill_index from counter.sales_m where shift='$shift_id' and counter_index=$countr_indx  and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and 
	bill_date='$db_from' and scheme_type is null and cancel_flag!='3')";
 

$pdf_qry=pg_query($conn,$qry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('','B','8');
	//$pdf->SetWidths(array(15,60,20,25,25,25));
	//$pdf->SetAligns(array('C','C','C','C','C','C'));
	
	$pdf->SetWidths(array(20,30,40,40,15,15,15));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
	$pdf->Row(array("Date","Shift","Bill Number From","Bill Number To","Sales","Refund","Balance"),0);
	
	//$sl=1;
	$tot_amnt=0;
	$sumc=0;
	
	while($Rows=pg_fetch_object($pdf_qry))
	{
		
		//$batch_id=$Rows->batch_id;
		//$product_index=$Rows->product_index;
		//$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		//$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		//$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
		//$sum_total=$sum_total+$count;
		$amount=$Rows->amount;
		//$tot_amnt=$tot_amnt+$amount;
		 $tot_amnt=getAfield($conn,"sum(total)","counter.sales_m"," where shift='$shift_id' and counter_index=$countr_indx and  (counter_sale_holdstatus is null or counter_sale_holdstatus=0) and bill_date='$db_from' and scheme_type is null and cancel_flag!='3'");
		$sales=$Rows->quantity;
		
		$sumc+=$count;
		$pdf->SetFont('','','8');
		//$pdf->SetWidths(array(15,60,20,25,25,25));
		//$pdf->SetAligns(array('C','L','C','C','C','C'));
		
		//$pdf->SetWidths(array(15,60,20,25,30,20,25));
		//$pdf->SetAligns(array('L','L','L','L','L','L','C'));
		//$pdf->Row(array($sl,$description,$ptype,$mfgr,$batch_id,$sales,$amount),0);
		
		//$sl++;
		$category=1;
	}
	
	  $refund=getAfield($conn,"sum(refund_amount)","counter.refund_m","where bill_index in 
						(select bill_index  from counter.sales_m where  counter_index=$countr_indx and  scheme_type is null and cancel_flag!='3') and  refund_date='$db_from' and shift='$shift_id'");
	 if($refund>0)
	 {
	 	$refund=$refund;
	 }
	 else
	 {
	  $refund=0.00;
	 }
	$net=$tot_amnt - $refund;
	
	
   $qry_bill_from="SELECT bill_index,billno FROM counter.sales_m where bill_date='$db_from' and counter_index='$countr_indx' and shift='$shift_id'  and scheme_type is null and cancel_flag!='3' order by bill_index asc limit 1";
 $pdf_qry_from=pg_query($conn,$qry_bill_from);
while($Rowfrom=pg_fetch_object($pdf_qry_from))
	{
		
		$billno_from=$Rowfrom->billno;
	}
	
  $qry_bill_to="SELECT bill_index,billno FROM counter.sales_m where  bill_date='$db_from' and counter_index='$countr_indx' and shift='$shift_id'  and scheme_type is null and cancel_flag!='3' order by bill_index desc limit 1";
 $pdf_qry_to=pg_query($conn,$qry_bill_to);
while($Rowto=pg_fetch_object($pdf_qry_to))
	{
		
		$billno_to=$Rowto->billno;
	}
	$pdf->SetFont('','','8');
	$pdf->SetWidths(array(20 ,30,40,40,15,15,15));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
	$pdf->Row(array("$date1","$Shiftval","$billno_from","$billno_to","$tot_amnt","$refund","$net"),0);
	
		/*$pdf->SetFont('','B','8');
		$pdf->SetWidths(array(170,25));
		$pdf->SetAligns(array('R','C'));
		$pdf->Row(array("Sales Total",$tot_amnt),0);
		
		$pdf->SetFont('','B','8');
		$pdf->SetWidths(array(170,25));
		$pdf->SetAligns(array('R','C'));
		$pdf->Row(array("Refund Amount",$refund),0);
		
		$pdf->SetFont('','B','8');
		$pdf->SetWidths(array(170,25));
		$pdf->SetAligns(array('R','C'));
		$pdf->Row(array("Net Amount",$net),0);*/
		
		
	/*}
	}
}*/
$pdf->output();
?>
