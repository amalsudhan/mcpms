<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/**********************************************************/
 $sdate=getdbdate($_SESSION['frm_date']);
 $edate=getdbdate($_SESSION['to_date']);
 $fdate=$_SESSION['frm_date'];
 $tdate=$_SESSION['to_date'];
 $comp_index=$_SESSION['compny'];
 $sup_index=$_SESSION['sup'];
 $title="Profit Report ";
 if($sdate && $edate)
 {
   $title.="  From : $fdate  To: $tdate";
 }
 if($sup_index)
 {
   $title.="   Distributor : $sup_index ";
 }
 if($comp_index)
 {
    $name=getAfield($conn,"company_name","parameter.company_m","where comp_id ='$comp_index'");
 	$title.="   Company Name: $name ";
 }

/**********************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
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
						
							$this->SetFont('','B','8');
							$this->SetWidths(array(10,20,35,50,10,15,15,20,20));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','R'));
							$this->Row(array("Sl No.","Date","Product Name","Chemical Name","Qty","Sale Rate","Comp Rate","Amount","Profit"),1);
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L','L','L','L','R'));
					
						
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
			$this->SetAligns(array('L'));
			$this->Row(array($title),0);
			$this->Ln(3);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$i=0;
$pdf->SetFont('','B','8');
$pdf->SetWidths(array(10,20,35,50,10,15,15,20,20));
$pdf->SetAligns(array('L','L','L','L','L','L','L','L','R'));
$pdf->Row(array("Sl No.","Date","Product Name","Chemical Name","Qty","Sale Rate","Comp Rate","Amount","Profit"),1);

$sql="SELECT  * FROM godown.purchase_invoice_d  
      WHERE product_index IS NOT NULL  ";

if($sup_index && $comp_index=="")
{
   $sql.="AND product_index IN(SELECT product_index FROM  parameter.product_m WHERE  comp_id 
	      IN (SELECT   comp_id  FROM parameter.supplier_d WHERE sup_id='$sup_index'))";
}
if(!$sup_index && $comp_index)
{
   $sql.="AND product_index IN(SELECT product_index FROM  parameter.product_m WHERE  comp_id 
	      IN (SELECT   comp_id  FROM parameter.supplier_d WHERE comp_id ='$comp_index'))";
}
else if($comp_index && $sup_index)
{
 	$sql.="AND product_index IN(SELECT product_index FROM  parameter.product_m WHERE  comp_id 
	      IN (SELECT   comp_id  FROM parameter.supplier_d WHERE sup_id='$sup_index' and comp_id ='$comp_index'))";
}
if($sdate && $edate)
{
   $sql.="AND  invoice_index IN (select invoice_index from godown.purchase_invoice_m where invoice_date
       between '$sdate' AND '$edate')order by invoice_index asc  ";
}
	// echo $sql;
/****************************************************************************************************/
 $result=pg_query($conn,$sql);
 if($result)
 {
  
 	while($rows=pg_fetch_object($result))
	
	{
	  $i++;
      $pindex=$rows->product_index;
	  $invoindex=$rows->invoice_index;
	  $batchid=$rows->batch_id;
	  
		$cgst=$rows->cgst;
		$ugst=$rows->ugst;
		$igst=$rows->igst;
		$sgst=$rows->sgst;
		$total_gst=$cgst+$ugst+$igst+$sgst;
		
		$qty=$rows->qty;
		$free=$rows->free;
		$replaced=$rows->replaced;
		
		$cr1=$rows->cr;
		$pack=$rows->pack;
		$cr=$cr1/$pack;
		$cr=round(($cr),2);
		
		$sr1=$rows->sr;	  
		$sr2=$sr1/$pack;
		$sr=($sr2+($sr2*($total_gst/100)));
		$sr=round(($sr),2);
		
		$qty1=($qty+$free+$replaced)*$pack;
		$profit1=($sr-$cr)*$qty;
		$profit1=round(($profit1),2);
		$totalprofit=$totalprofit+$profit1;
		$totalprofit=round(($totalprofit),2);
		
	  $date=getAfield($conn,"invoice_date","godown.purchase_invoice_m","where invoice_index='$invoindex'");
      $date=getdisplaydate($date);
	  $s=pg_query($conn,"select description,chemical_name FROM parameter.product_m where product_index='$pindex'");
	  $r=pg_fetch_object($s);
	  $pname=$r->description;
	  $chemical=$r->chemical_name;
	  
	  $amount=$cr*$qty1;
	  $amount=round($amount, 2);
	  //$profit=($sr*$qty1)-$amount;
	//  $profit=($sr-$cr1)*$qty;
	  //$totalprofit=$totalprofit+$profit;
	  //$profit=round($profit, 2);
	  $pdf->SetFont('','','8');
      $pdf->SetWidths(array(10,20,35,50,10,15,15,20,20));
      $pdf->SetAligns(array('L','L','L','L','L','L','L','L','R'));
      $pdf->Row(array($i,$date,$pname,$chemical,$qty1,$sr,$cr,$amount,$profit1),1);
     
	}
	 $pdf->SetFont('','B','8');
      $pdf->SetWidths(array(175,20));
      $pdf->SetAligns(array('C','R'));
      $pdf->Row(array("Total Amount",$totalprofit),1);
 }
	$pdf->output();
?>
