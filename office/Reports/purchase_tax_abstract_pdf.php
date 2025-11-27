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
			$this->SetLeftMargin(20);
			$data_head1=array("GST %","Amount","Tax Amount","Total Amount");
			$this->SetWidths(array(30,30,30,30));
			$this->SetAligns(array('L','L','L','L'));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L','L','L'));
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(20);
$sl=1;
$pdf->SetFont('times','','8');

												 $total_zero_amount=0;
												  $total_five_amount=0;
												  $total_eighteen_amount=0;
												  $total_twelve_amount=0;
												  $total_twentyeight_amount=0;
												  
												 $zero_tot_discount_tax_amount=0;
												 $five_tot_discount_tax_amount=0;
												 $twelve_tot_discount_tax_amount=0;
												  $eighteen_tot_discount_tax_amount=0;
												   $twentyeight_tot_discount_tax_amount=0;
												 
												  $total_five_tax_amount=0;
												  $total_twelve_tax_amount=0;
												  $total_eighteen_tax_amount=0;
												  $total_twentyeight_tax_amount=0;
												  
$salsql="SELECT invoice_index, invoiceno,invoice_date, amount,rec_date,sup_index FROM godown.purchase_invoice_m where rec_date between '$from_date' and '$to_date' and app_status=3 
order by invoice_index asc";
// $salsql="SELECT invoice_index, invoiceno,invoice_date, amount,rec_date,sup_index FROM godown.purchase_invoice_m where  invoiceno='5111906046' ";

$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
		        $invoice_index=trim($row->invoice_index);
			  // $invoiceno=trim($row->invoiceno);
			   //$amount=trim($row->amount);
			 //  $tot_amount=$tot_amount+$amount;
			  // $rec_date=trim($row->rec_date);
			 //  $invoice_date=trim($row->invoice_date);
			  //  $invoice_date=getdisplaydate($invoice_date);
				// $sup_index=trim($row->sup_index);
				//$gst_number=getAfield($conn,"gst_number","parameter.supplier_m","where sup_index=$sup_index");
				//$sup_id=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$sup_index");
$salsql_gst="SELECT  pack, qty, mrp, cr, sr, 
				amount,supplier_rate,discount,cgst, sgst, igst, ugst
				FROM godown.purchase_invoice_d where 
				invoice_index=$invoice_index";
			   $qry_rslt_gst=pg_query($conn,$salsql_gst);
				
					while($row_gst=pg_fetch_object($qry_rslt_gst))
					{
					 		$pack=$row_gst->pack;
							$qty=$row_gst->qty;
							$mrp=$row_gst->mrp;
							$cr=$row_gst->cr;
							$sr=$row_gst->sr;
							$amount1=$row_gst->amount;
							$supplier_rate=$row_gst->supplier_rate;
							$discount=$row_gst->discount;
							
							$cgst=$row_gst->cgst;
							$sgst=$row_gst->sgst;
							$igst=$row_gst->igst;
							$ugst=$row_gst->ugst;
							
							$tot_gst=$cgst+$sgst+$igst+$ugst;
							
							 if($tot_gst==0)
							 {
							   $total_zero_amount=$total_zero_amount+$amount1;
							   
							   //$five_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   	$zero_discount_tax_amount=($discount)/100;
								$zero_tot_discount_tax_amount=$zero_tot_discount_tax_amount+$zero_discount_tax_amount;
							   }
							  // $total_five_tax_amount=$total_five_tax_amount+$five_tax_amount;
							 }
							
							
							 if($tot_gst==5)
							 {
							   $total_five_amount=$total_five_amount+$amount1;
							   
							   $five_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   	$five_discount_tax_amount=($five_tax_amount*$discount)/100;
								$five_tot_discount_tax_amount=$five_tot_discount_tax_amount+$five_discount_tax_amount;
								$five_tax_amount=$five_tax_amount-$five_discount_tax_amount;
							   }
							   else
							   {
							    $five_tax_amount=$five_tax_amount;
							   }
							 
							   $total_five_tax_amount=$total_five_tax_amount+$five_tax_amount;
							 }
							 if($tot_gst==12)
							 {
							$total_twelve_amount=$total_twelve_amount+$amount1;
							   
							  $twelve_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   $twelve_discount_tax_amount=($twelve_tax_amount*$discount)/100;
								$twelve_tot_discount_tax_amount=$twelve_tot_discount_tax_amount+$twelve_discount_tax_amount;
								$twelve_tax_amount=$twelve_tax_amount-$twelve_discount_tax_amount;
							   }
							   else
							   {
							    $twelve_tax_amount=$twelve_tax_amount;
							   }
							   
								$total_twelve_tax_amount=$total_twelve_tax_amount+$twelve_tax_amount;
							 }
							
							  if($tot_gst==18)
							 {
							   $total_eighteen_amount=$total_eighteen_amount+$amount1;
							   
							   $eighteen_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   	$eighteen_discount_tax_amount=($eighteen_tax_amount*$discount)/100;
								$eighteen_tot_discount_tax_amount=$eighteen_tot_discount_tax_amount+$eighteen_discount_tax_amount;
								$eighteen_tax_amount=$eighteen_tax_amount-$eighteen_discount_tax_amount;
							   }
							   else
							   {
							    $eighteen_tax_amount=$eighteen_tax_amount;
							   }
							   $total_eighteen_tax_amount=$total_eighteen_tax_amount+$eighteen_tax_amount;
							 }
							 if($tot_gst==28)
							 {
							   $total_twentyeight_amount=$total_twentyeight_amount+$amount1;
							   
							   $twentyeight_tax_amount=(($supplier_rate*$qty)*($tot_gst/100));
							   if($discount>0)
							   {
							   	$twentyeight_discount_tax_amount=($twentyeight_tax_amount*$discount)/100;
								$twentyeight_tot_discount_tax_amount=$twentyeight_tot_discount_tax_amount+$twentyeight_discount_tax_amount;
								$twentyeight_tax_amount=$twentyeight_tax_amount-$twentyeight_discount_tax_amount;
							   }
							   else
							   {
							    $twentyeight_tax_amount=$twentyeight_tax_amount;
							   }
							   $total_twentyeight_tax_amount=$total_twentyeight_tax_amount+$twentyeight_tax_amount;
							 }
							
				}
				
				
				 
				// echo "<br>total_five_amount====".$total_five_amount;
			  //   $total_five_tax_amount=($total_five_tax_amount-$five_tot_discount_tax_amount);
				 $total_five_tax_amount=round($total_five_tax_amount,2);
				 $total_five_Ex_amount=$total_five_amount-$total_five_tax_amount;
				 $total_five_Ex_amount=round($total_five_Ex_amount,2);
				 
				 //echo "<br>******************************************************";
				 
				  //echo "<br>total_twelve_amount====".$total_twelve_amount;
			     //$total_twelve_tax_amount=($total_twelve_tax_amount-$twelve_tot_discount_tax_amount);
			$total_twelve_tax_amount=round($total_twelve_tax_amount,2);
				 $total_twelve_Ex_amount=$total_twelve_amount-$total_twelve_tax_amount;
				 $total_twelve_Ex_amount=round($total_twelve_Ex_amount,2);
				 
				//echo "<br>******************************************************";
				 
				// echo "<br>total_eighteen_amount====".$total_eighteen_amount;
			   //  $total_eighteen_tax_amount=($total_eighteen_tax_amount-$eighteen_tot_discount_tax_amount);
				  $total_eighteen_tax_amount=round($total_eighteen_tax_amount,2);
				 $total_eighteen_Ex_amount=$total_eighteen_amount-$total_eighteen_tax_amount;
				  $total_eighteen_Ex_amount=round($total_eighteen_Ex_amount,2);
				 
				 //echo "<br>******************************************************";
				 
				 //echo "<br>total_twentyeight_amount====".$total_twentyeight_amount;
			    // $total_twentyeight_tax_amount=($total_twentyeight_tax_amount-$twentyeight_tot_discount_tax_amount);
				 $total_twentyeight_tax_amount=round($total_twentyeight_tax_amount,2);
				 $total_twentyeight_Ex_amount=$total_twentyeight_amount-$total_twentyeight_tax_amount;
				 $total_twentyeight_Ex_amount=round($total_twentyeight_Ex_amount,2);
			      
				 //echo "<br>******************************************************";
				  
				
			   
	    }
		
		//$data2=array("TOTAL","","","",($tot_amount-$total_tax_amount_tot),$total_tax_amount_tot,$tot_amount);
		///$pdf->Row($data2,0);
}

$data=array("0",$total_zero_amount,"0",$total_zero_amount);
$pdf->Row($data,1);
$data=array("5",$total_five_Ex_amount,$total_five_tax_amount,$total_five_amount);
$pdf->Row($data,1);
$data=array("12",$total_twelve_Ex_amount,$total_twelve_tax_amount,$total_twelve_amount);
$pdf->Row($data,1);
$data=array("18",$total_eighteen_Ex_amount,$total_eighteen_tax_amount,$total_eighteen_amount);
$pdf->Row($data,1);
$data=array("28",$total_twentyeight_Ex_amount,$total_twentyeight_tax_amount,$total_twentyeight_amount);
$pdf->Row($data,1);

$total_ex_amount=$total_zero_amount+$total_five_Ex_amount + $total_twelve_Ex_amount + $total_eighteen_Ex_amount + $total_twentyeight_Ex_amount ;
$total_tax_amount=$total_five_tax_amount + $total_twelve_tax_amount + $total_eighteen_tax_amount + $total_twentyeight_tax_amount ;
$total_in_amount=$total_zero_amount+$total_five_amount + $total_twelve_amount + $total_eighteen_amount + $total_twentyeight_amount ;

$pdf->SetFont('times','B','10');
$data=array("Total",$total_ex_amount,$total_tax_amount,$total_in_amount);
$pdf->Row($data,1);

$pdf->output();

?>
