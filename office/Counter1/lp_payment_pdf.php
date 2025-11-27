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
$scheme=$_GET['scheme']; 
if($from_date1)$from_date=getdbdate($from_date1);else $from_date="";
if($to_date1)$to_date=getdbdate($to_date1);else $to_date="";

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
							$this->SetFont('times','B','9');
							
							//$this->SetWidths(array(10,18,40,20,23,18,15,25));
							//$this->SetAligns(array('L','L','L','L','L','L','L','L'));
							//$this->Row(array("Sl No.","Invoice Date","Invoice Number","Product Name","Batch Id","Exp Date","Replaced Quantity","Amount"),1);
							$this->SetWidths(array(20,30,30,30,40,30));
							$this->SetAligns(array('L','L','L','L','L','R'));
							$this->Row(array("Sl No.","Bill No","Cheque No","Cheque Date","Scheme","Amount"));
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L','R'));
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
			$this->Row(array("LP Payment List Between ".$from_date1." and ".$to_date1),0); 
			$this->SetFont('times','B','8');
			$this->Ln();
			$this->Ln(5);
			$this->SetLeftMargin(20);
			$data_head1=array("Sl No.","Bill No","Cheque No","Cheque Date","Scheme","Amount");
			$this->SetWidths(array(20,30,30,30,40,30));
			$this->SetAligns(array('L','L','L','L','L','R'));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L','L','L','L','R'));
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(20);
$sl=1;
$pdf->SetFont('times','','8');
//;$salsql="select  * from counter.counter_sales_cancel_log where bill_cancel_date between '$from_date' and '$to_date' order by bill_cancel_date DESC";
if($scheme)
$salsql="select lp_index,billno,amount from counter.lp_payment_d where lp_index in (select lp_index from counter.lp_payment_m where cheque_date between '$from_date' and '$to_date' and scheme_index='$scheme')";
else
$salsql="select lp_index,billno,amount from counter.lp_payment_d where lp_index in (select lp_index from counter.lp_payment_m where cheque_date between '$from_date' and '$to_date')";
$qry_rslt=pg_query($conn,$salsql);

if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
				$billno=$row->billno;
				$lp_index=$row->lp_index;
				$amount=$row->amount;
				$cheque_no=getAfield($conn,"cheque_no","counter.lp_payment_m","where lp_index = $lp_index");
				$cheque_dt=getAfield($conn,"cheque_date","counter.lp_payment_m","where lp_index = $lp_index");
				$cheque_date=getdisplaydate($cheque_dt);
				$scheme=getAfield($conn,"scheme_index","counter.lp_payment_m","where lp_index = $lp_index");
				$scheme_name=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index=$scheme");
				$total=$total+$amount;
				$data=array($sl,$billno,$cheque_no,$cheque_date,$scheme_name,$amount);
				$pdf->Row($data,0);
		$sl++;
		}
	$pdf->SetFont('','B','10');
      $pdf->SetWidths(array(150,30));
      $pdf->SetAligns(array('C','R'));
      $pdf->Row(array("Total Amount",$total),0);
		
		
}
$pdf->output();
?>
