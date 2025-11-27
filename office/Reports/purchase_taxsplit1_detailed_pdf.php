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
if($from_date1)
$from_date=getdbdate($from_date1);
else 
$from_date="";

if($to_date1)
$to_date=getdbdate($to_date1);
else 
$to_date="";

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
							$this->SetFont('times','B','8');
							
							//$this->SetWidths(array(10,18,40,20,23,18,15,25));
							//$this->SetAligns(array('L','L','L','L','L','L','L','L'));
							//$this->Row(array("Sl No.","Invoice Date","Invoice Number","Product Name","Batch Id","Exp Date","Replaced Quantity","Amount"),1);
							$this->SetWidths(array(10,30,20,30,20,40));
							$this->SetAligns(array('L','L','L','L','L','L'));
							$this->Row(array("Sl No.","Bill No","Bill Date","Cancelled Date","Counter","Reason"));
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L'));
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
			$this->Row(array("Purchase Tax Report Between ".$from_date1." and ".$to_date1),0); 
			$this->SetFont('times','B','8');
			$this->Ln();
			$this->Ln(5);
			$this->SetLeftMargin(10);
			$data_head1=array("Company","Invoice No","Invoice Date ","Recive Date","GST No","Amount","Tax Amount","Total Invoice Amount","Credit Amt","Debit Amt","Payable Amount");
			$this->SetWidths(array(25,20,15,15,20,20,20,15,18,12,12,30));
			$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L'));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L'));
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(10);
$sl=1;
$pdf->SetFont('times','','8');

$tot_amount=0;

/*$salsql="SELECT invoice_index, invoiceno,invoice_date, amount,rec_date,sup_index FROM godown.purchase_invoice_m where rec_date
   		between '$from_date' and '$to_date' and app_status=3 order by invoice_index asc ";*/
		$salsql="SELECT sup_index,
case when sup_index is not null then (select supplier_name from parameter.supplier_m as a where a.sup_index=godown.purchase_invoice_m.sup_index)end as supplier,
invoice_index, invoiceno,invoice_date, amount,rec_date,adj_amount FROM godown.purchase_invoice_m where rec_date
   		between '$from_date' and '$to_date' and app_status=3 order by rec_date,supplier limit 1";
//$salsql="SELECT invoice_index, invoiceno,invoice_date, amount,rec_date,sup_index FROM godown.purchase_invoice_m where invoiceno='5111906046'";

$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
				$invoice_index=trim($row->invoice_index);
				$invoiceno=trim($row->invoiceno);
				$debit=getAfield($conn,"amount","accounts.debitnote","where invoiceno='$invoiceno'");
				$creditnote=getAfield($conn,"amount","accounts.creditnote","where invoiceno='$invoiceno'");
				if($debit)
				$debit=$debit;
				else
				$debit=0;
				if($creditnote)
				$creditnote=$creditnote;
				else
				$creditnote=0;
				
				$amount=trim($row->amount);
				$tot_amount=$tot_amount+$amount;
				$rec_date=trim($row->rec_date);
				$rec_date=getdisplaydate($rec_date);
				$adj_amount=$row->adj_amount;
				$invoice_date=trim($row->invoice_date);
				$invoice_date=getdisplaydate($invoice_date);
				$sup_index=trim($row->sup_index);
				$gst_number=getAfield($conn,"gst_number","parameter.supplier_m","where sup_index=$sup_index");
				$sup_id=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$sup_index");
				$salsql_gst="SELECT  pack, qty, mrp, cr, sr,amount,supplier_rate,cgst, sgst, igst, ugst,discount FROM godown.purchase_invoice_d where invoice_index=$invoice_index";
				$qry_rslt_gst=pg_query($conn,$salsql_gst);
				
					while($row_gst=pg_fetch_object($qry_rslt_gst))
					{
					 		$pack=$row_gst->pack;
							echo "<br>qty=".$qty=$row_gst->qty;
							$mrp=$row_gst->mrp;
							$cr=$row_gst->cr;
							$sr=$row_gst->sr;
					        $discount=$row_gst->discount;
						    //$discount=10;
							echo "<br>amount1=".$amount1=$row_gst->amount;
							echo "<br>supplier_rate=".$supplier_rate=$row_gst->supplier_rate;
							
							echo "<br>=".$cgst=$row_gst->cgst;
							echo "<br>=".$sgst=$row_gst->sgst;
							echo "<br>=".$igst=$row_gst->igst;
							echo "<br>=".$ugst=$row_gst->ugst;
							//$igst=28;
							//$ugst=18;
							if($cgst>0)
							{ 
							 echo "<br>total_cgst_amount=".$total_cgst_amount=$total_cgst_amount+$amount1;
							 echo "<br>cgst_tax_amount=".$cgst_tax_amount=(($supplier_rate*$qty)*($cgst/100));
							  if($discount>0)
							   {
							   	echo "<br>cgst_discount_tax_amount=".$cgst_discount_tax_amount=($cgst_tax_amount*$discount)/100;
								echo "<br>cgst_tot_discount_tax_amount=".$cgst_tot_discount_tax_amount=$cgst_tot_discount_tax_amount+$cgst_discount_tax_amount;
								echo "<br>cgst_tax_amount=".$cgst_tax_amount=$cgst_tax_amount-$cgst_discount_tax_amount;
							   }
							}
                         echo "<br>====================================================================================";
							if($sgst>0)
							{ 
							 echo "<br>total_sgst_amount=".$total_sgst_amount=$total_sgst_amount+$amount1;
							 echo "<br>sgst_tax_amount=".$sgst_tax_amount=(($supplier_rate*$qty)*($sgst/100));
							  if($discount>0)
							   {
							   	echo "<br>sgst_discount_tax_amount=".$sgst_discount_tax_amount=($sgst_tax_amount*$discount)/100;
								echo "<br>sgst_tot_discount_tax_amount=".$sgst_tot_discount_tax_amount=$sgst_tot_discount_tax_amount+$sgst_discount_tax_amount;
								echo "<br>sgst_tax_amount=".$sgst_tax_amount=$sgst_tax_amount-$sgst_discount_tax_amount;
							   }
							}
							
						echo "<br>====================================================================================";
							if($igst>0)
							{ 
							 echo "<br>total_igst_amount=".$total_igst_amount=$total_igst_amount+$amount1;
							 echo "<br>igst_tax_amount=".$igst_tax_amount=(($supplier_rate*$qty)*($igst/100));
							  if($discount>0)
							   {
							   	echo "<br>igst_discount_tax_amount=".$igst_discount_tax_amount=($igst_tax_amount*$discount)/100;
								echo "<br>igst_tot_discount_tax_amount=".$igst_tot_discount_tax_amount=$igst_tot_discount_tax_amount+$igst_discount_tax_amount;
								echo "<br>igst_tax_amount=".$igst_tax_amount=$igst_tax_amount-$igst_discount_tax_amount;
							   }
							}
							
						echo "<br>====================================================================================";
							if($ugst>0)
							{ 
							 echo "<br>total_ugst_amount=".$total_ugst_amount=$total_ugst_amount+$amount1;
							 echo "<br>ugst_tax_amount=".$ugst_tax_amount=(($supplier_rate*$qty)*($ugst/100));
							  if($discount>0)
							   {
							   	echo "<br>ugst_discount_tax_amount=".$ugst_discount_tax_amount=($ugst_tax_amount*$discount)/100;
								echo "<br>ugst_tot_discount_tax_amount=".$ugst_tot_discount_tax_amount=$ugst_tot_discount_tax_amount+$ugst_discount_tax_amount;
								echo "<br>ugst_tax_amount=".$ugst_tax_amount=$ugst_tax_amount-$ugst_discount_tax_amount;
							   }
							}

					    echo "<br>====================================================================================";
		                   if($cgst==0 && $sgst==0 && $igst==0 && $ugst==0)
						   { 
						   
							   echo "<br>total_zero_amount=".$total_zero_amount=$total_zero_amount+$amount1;
							   if($discount>0)
							   {
							   	echo "<br>zero_discount_tax_amount=".$zero_discount_tax_amount=($discount)/100;
								echo "<br>zero_tot_discount_tax_amount=".$zero_tot_discount_tax_amount=$zero_tot_discount_tax_amount+$zero_discount_tax_amount;
							   }
							  // $total_five_tax_amount=$total_five_tax_amount+$five_tax_amount;
						   }
							
				}				
				
				echo "<br>gst_tax_amount=".$gst_tax_amount=$cgst_tax_amount+$sgst_tax_amount+$igst_tax_amount+$ugst_tax_amount;
				echo "<br>amount=".$amount;
				echo "<br>tot_invoice=".$tot_invoice=$amount-$gst_tax_amount;
				
				$data=array($sup_id,$invoiceno,$invoice_date,$rec_date,$gst_number,$tot_invoice,$total_tax_amount,$tot_invoice_amount,$adj_amount,$debit,$payable);
				$pdf->Row($data,1);
				
				//$tot_creditnote=$tot_creditnote+$creditnote;

				//$debit=0;
			   
	    }
		$pdf->SetFont('times','B','10');
		$data2=array("TOTAL","","","","",($tot_amount-$total_tax_amount_tot),$total_tax_amount_tot,$grant_tot_invoice_amount,$tot_adj_amount,$tot_debit,$tot_payable);
		$pdf->Row($data2,0);
}

//$pdf->Row($data,0);
$pdf->output();

?>
