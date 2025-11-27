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
$date1=$_REQUEST['date1'];
if($date1)
		  $db_from=getdbdate($date1);
$date2=$_REQUEST['date2'];
if($date2)
		  $db_to=getdbdate($date2);
$scheme_sel=$_REQUEST['scheme_sel'];
$type_sel=$_REQUEST['type_sel'];

		 
//echo $qry=$_SESSION['table_qry'];
//$countr_indx=$_REQUEST['counter'];
//$shift=$_SESSION['shift'];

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
		function Row($data,$b=0)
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
						if($category==1)
						{
							$this->SetFont('','B','9');
							$this->SetWidths(array(15,30,75,30,30));
							$this->SetAligns(array('L','L','L','L','R'));
							$this->Row(array("Sl No.","Date","Scheme Name","Status","Amount"),0);
							$this->SetFont('','','9');
							$this->SetAligns(array('L','L','L','L','R'));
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
			$conn=dbconnect();
			$date1=$_REQUEST['date1'];
			$date2=$_REQUEST['date2'];
            $scheme_sel=$_REQUEST['scheme_sel'];
            $type_sel=$_REQUEST['type_sel'];
			
			//$data_head1=array($title);
			//$countr_indx=$_REQUEST['counter'];
			//if($countr_indx)
			//$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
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
			$this->Row(array("Scheme Wise Report of Date Between $date1 and $date2"),0);
			$this->Ln(3);
			if($scheme_sel)
			{
			         $sel_scheme_name="select cname from parameter.lp_customer_m where customer_index=$scheme_sel";
			         $schemeresult=pg_query($conn,$sel_scheme_name);
			         $row=pg_fetch_object($schemeresult);
					 $scheme_name=$row->cname;
			$this->Row(array("Scheme Name: $scheme_name"),0);
			}
			$this->Ln(3);
			if($type_sel)
			$this->Row(array("Status: $type_sel"),0);
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

if($date1)
{

	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(15,30,75,30,30));
	$pdf->SetAligns(array('L','L','L','L','R'));
	$pdf->Row(array("Sl No.","Date","Scheme Name","Status","Amount"),0);
	$slno=1;
	
	
	if($scheme_sel && $type_sel )  //&& date_from && date_to
			{
			   $slno=1;
			   $selqry="select scheme_id,amount,status,rdate from accounts.daily_receipt_d where scheme_id=$scheme_sel and status='$type_sel' and rdate between '$db_from' and '$db_to' order by rdate";
			   $result=pg_query($conn,$selqry);
			 
			  while($row=pg_fetch_object($result))
				{
				     $scheme_id=$row->scheme_id;
					 $amount=$row->amount;
					 $status=$row->status;
					 $date=getdisplaydate($row->rdate);
					 
					 $sel_scheme_name="select cname from parameter.lp_customer_m where customer_index=$scheme_id";
			         $schemeresult=pg_query($conn,$sel_scheme_name);
			         $row=pg_fetch_object($schemeresult);
					 $scheme_name=$row->cname;
					 
					  $total=$total+$amount;
					 $pdf->SetFont('','','8');
					  $pdf->Row(array("$slno","$date","$scheme_name","$status","$amount"),0);
					  $slno++;
					 
			  }
			}
			
			
			if($scheme_sel  && !($type_sel))    //&& $date_from && $date_to
			{
			   $slno=1;
			   $selqry="select scheme_id,amount,status,rdate from accounts.daily_receipt_d where scheme_id=$scheme_sel and rdate between '$db_from' and '$db_to' order by rdate";
			   $result=pg_query($conn,$selqry);
			 
			  while($row=pg_fetch_object($result))
				{
				     $scheme_id=$row->scheme_id;
					 $amount=$row->amount;
					 $status=$row->status;
					 $date=getdisplaydate($row->rdate);
					 
					 $sel_scheme_name="select cname from parameter.lp_customer_m where customer_index=$scheme_id";
			         $schemeresult=pg_query($conn,$sel_scheme_name);
			         $row=pg_fetch_object($schemeresult);
					 $scheme_name=$row->cname;
					 
					 $total=$total+$amount;
					 $pdf->SetFont('','','8');
					 $pdf->Row(array("$slno","$date","$scheme_name","$status","$amount"),0);
					 
					 $slno++;
					 
			  }
			}
	
					   
					    $pdf->SetWidths(array(180));
						$pdf->SetAligns(array());
					    $pdf->Row(array(""),0);
					    $pdf->SetFont('','B','8');
						$pdf->SetWidths(array(150,30));
						$pdf->SetAligns(array('C','R'));
					    $pdf->Row(array("Total","$total"),0);
					   
	
}
$pdf->output();
?>
