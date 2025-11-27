<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/**********************************************************/

$counter_id=$_REQUEST['countr'];
$date1=$_REQUEST['datep1'];
if($date1)
$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
$db_from=getdbdate($date2);
/**********************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
/**********************************************************/
$empqry=$_SESSION['che_qry'];
$title=$_SESSION['title'];
//echo $empqry;
$fromdate=$_SESSION['fdate'];
$todate=$_SESSION['tdate'];
$sup_id =$_SESSION['name'];
	
//$rprt_typ=$_SESSION['rprt_typ'];
/**********************************************************/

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
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							$this->SetFont('','B','8');
							$this->SetWidths(array(13,20,22,20,25,20,16,20,18,20));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L','R'));
							$this->Row(array("Sl No.","Company","Cheque No","Issue Date","Invoice No","Invoice Date","Deduction","Remarks","Status","Cheque Amount"),1);
							$this->SetFont('','','8');
							//$this->SetAligns(array('L','L','L','L','L','L','L','L','R'));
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
			// Position at 1.5 cm from bottom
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
			global $date1,$date2,$search_value,$counter_id,$search_by;
			
			$conn=dbconnect();
			//$title_cnd=$_SESSION['title_issue_raw'];
			//$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Ln(1);
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(1);
			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			//$this->SetWidths(array(180));
			$this->SetAligns(array('L'));
			$this->Row(array($title),0);
			$this->Ln(3);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$sql=pg_query($conn,$empqry);
$numrows=pg_num_rows($sql);
if($numrows>0)
{

	$pdf->SetWidths(array(13,20,22,20,25,20,16,20,18,20));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','R'));
	$pdf->Row(array("Sl No.","Company","Cheque No","Issue Date","Invoice No","Invoice Date","Deduction","Remarks","Status","Cheque Amount"),1);
	$pdf->SetFont('','','8');
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','R'));
	$sl=1;
	while($Rows=pg_fetch_object($sql))
	{
	    $iss_date=$Rows->issue_date;
		$iss_date=getdisplaydate($iss_date);
		$comp_id=$Rows->comp_id;
		$chqno=$Rows->chq_no;
		$amount=$Rows->amount;
		
		$status=$Rows->status;
		$refno_index=$Rows->refno_index;
		$sup_index=$Rows->supplier_index;
		$sq=pg_query($conn,"select invoiceno,deduction,remarks From accounts.cheque_d WHERE refno_index='$refno_index'");
		 while($row=pg_fetch_object($sq))
		 {
		    $innum.=$row->invoiceno."\n";
		    $in=$row->invoiceno;
			
			//$sup_index=getAfield($conn,"sup_index","parameter.supplier_m","where sup_id ='$sup_id'");
			$qry=pg_query($conn,"select invoice_date from godown.purchase_invoice_m where invoiceno='$in' and sup_index='$sup_index'");
			$re=pg_fetch_object($qry);
			$invoicedate.=getdisplaydate($re->invoice_date)."\n";
			 $deduction.=$row->deduction."\n";
			 $remarks.=$row->remarks."\n";
			 // if($remark) $remarks.=$row->remarks."\n";
			 // else $remarks.=''."\n";
		  }
		$pdf->SetFont('','','7');		
	    $pdf->SetWidths(array(13,20,22,20,25,20,16,20,18,20));
	    $pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','R'));
		$pdf->Row(array($sl,$comp_id,$chqno,$iss_date,$innum,$invoicedate,$deduction,$remarks,$status,$amount),1);
		$innum="";
	    $invoicedate="";
		 $deduction="";
		 $remarks="";
		
		$sl++;
		$total=$total+$amount;
		$category=1;
	}
	 $pdf->SetFont('','B','8');
      $pdf->SetWidths(array(174,20));
      $pdf->SetAligns(array('C','R'));
      $pdf->Row(array("Total Amount",$total),1);
}

$pdf->output();
?>
