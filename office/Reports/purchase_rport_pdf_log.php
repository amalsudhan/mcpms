<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/********************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name1=$Rows->employeename;
	}
/********************************************************/
$date1=$_REQUEST['datep1'];
if($date1)$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];if($date2)
$db_to=getdbdate($date2);
// $qry=$_SESSION['qry_purcha_rprt'];
$mode_sel=$_SESSION['mode_sel'];

 $qry="select  approve_user, invoice_index, invoiceno, invoice_date,comp_index,comp_id,
                       lrno, amount, sup_index, supplier,rec_date
                       from godown.purchase_invoice_m where invoice_index is not null and rec_date between '$db_from' and '$db_to' and app_status=3 order by invoice_index";


// $company_name=getAfield($conn,"company_name","godown.purchase_invoice_d","where invoiceno='$invoiceno'");
// $company_name=getAfield($conn,"comp_id","parameter.supplier_d","where sup_id='$mnfactre'");

// 	$qry=" AND product_index IN(select product_index FROM parameter.product_m WHERE
// 			      comp_id IN (select comp_id from parameter.supplier_d WHERE sup_id='$distributor'))";


/********************************************************/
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
							//$this->SetFont('','B','9');
							//$this->SetWidths(array(20,40,25,25,40,25));
							//$this->SetAligns(array('L','L','L','L','L','R'));
							//$this->Row(array("Sl No.","Invoice No","Invoice Date","Receipt Date","LR No","Amount"),0);
							//$this->SetFont('','','8');
							//$this->SetAligns(array('L','L','L','L','L','R'));
							
							
							$this->SetFont('','B','9');
							// $this->SetWidths(array(15,30,25,25,30,25,25));
							// $this->SetAligns(array('L','L','L','L','L','L','L'));
							// $this->Row(array("Sl","Invoice No","Invoice Date","Receipt Date","Taxable","Invoice Amount","Payable Amount"),0);
								$this->SetWidths(array(15,30,25,25,30,25,25));
	$this->SetAligns(array('L','L','L','L','L','L','L'));
	$this->Row(array("Sl","Invoice No","Invoice Date","Receipt Date","Payable","Company","User"),1);
							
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
			global $employ_name1;
			$this->SetY(-20);
			$this->SetFont('Arial','I',8);
			$this->Cell(0,10,'Prepared by :'.$employ_name1,0,0,'L');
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
			$title_cnd=$_SESSION['title_purchse_item'];
			$search_value=$_REQUEST['serch_val'];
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
			$this->Ln(2);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			//$this->SetWidths(array(100));
			// $this->Row(array($title_cnd),0);
				
			$this->Ln(3);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
if($date1)
{
  $pdf_qry=pg_query($conn,$qry);
  $numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(15,30,25,25,30,25,25));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
	$pdf->Row(array("Sl","Invoice No","Invoice Date","Receipt Date","Payable","Company","User"),1);
	
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		$mode_sel=1;
		if($mode_sel==1 || $mode_sel==3)
		{
			$invoice_index=$Rows->invoice_index;
			$invoiceno=$Rows->invoiceno;
			$approve_user=$Rows->approve_user;
			$comp_index=$Rows->comp_index;
			$sup_index=$Rows->sup_index;
			// 				$company_name=getAfield($gaSql['link'],"sup_id","parameter.supplier_m","where  sup_index=$sup_index");

		
      $company_name=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index='$sup_index'");

			// $company_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$comp_id'");
			$select_user="SELECT employeename from security.userdetails where userid=$approve_user";
			$result=pg_query($conn,$select_user);
			while($Rows=pg_fetch_object($result))
				{
					 $employ_name=$Rows->employeename;
				}
			$sub_qry="select invoice_date,rec_date,lrno,amount,adj_amount from godown.purchase_invoice_m where invoice_index='$invoice_index'";
			$res_qry=pg_query($conn,$sub_qry);
			if($resl=pg_fetch_object($res_qry))
			{
				$invoice_date=$resl->invoice_date;
				$dis_invce=getdisplaydate($invoice_date);
				$rec_date=$resl->rec_date;
				$dis_rec=getdisplaydate($rec_date);
				$lrno=$resl->lrno;
				$amount=$resl->amount;
				$adj_amount=$resl->adj_amount;
				$payable=$amount-$adj_amount;

				$sql_tax="select round(qty*(supplier_rate*sum(cast(cgst as integer)+cast(sgst as integer)+cast(igst as integer)+cast(ugst as integer))/100),4) as tax_amount from godown.purchase_invoice_d where invoice_index='$invoice_index' group by supplier_rate,qty,product_index";
				 $tax_res=pg_query($conn,$sql_tax);
				 $tot_tax_amount=0;
				 $taxable_amount=0;
				 while($tax_row=pg_fetch_object($tax_res))
				 {
					 	$tax_amount=$tax_row->tax_amount;
					 	$tot_tax_amount=$tot_tax_amount+$tax_amount;
				 }
				 $taxable_amount=$amount-$tot_tax_amount;
			}
			
		}
		else
		{
			$invoice_index=$Rows->invoice_index;
			$invoiceno=$Rows->invoiceno;
			$sub_qry="select invoice_date,rec_date,lrno,amount,adj_amount from godown.purchase_invoice_m where invoice_index='$invoice_index'";
			$res_qry=pg_query($conn,$sub_qry);
			if($resl=pg_fetch_object($res_qry))
			{
				$invoice_date=$resl->invoice_date;
				$dis_invce=getdisplaydate($invoice_date);
				$rec_date=$resl->rec_date;
				$dis_rec=getdisplaydate($rec_date);
				$lrno=$resl->lrno;
				$amount=$resl->amount;
				$adj_amount=$resl->adj_amount;
				$payable=$amount-$adj_amount;
				
				$sql_tax="select round(qty*(supplier_rate*sum(cast(cgst as integer)+cast(sgst as integer)+cast(igst as integer)+cast(ugst as integer))/100),4) as tax_amount from godown.purchase_invoice_d where invoice_index='$invoice_index' group by supplier_rate,qty,product_index";
				 $tax_res=pg_query($conn,$sql_tax);
				 $tot_tax_amount=0;
				 $taxable_amount=0;
				 while($tax_row=pg_fetch_object($tax_res))
				 {
					 	$tax_amount=$tax_row->tax_amount;
					 	$tot_tax_amount=$tot_tax_amount+$tax_amount;
				 }
				 $taxable_amount=$amount-$tot_tax_amount;
			}
		}
		$sum_amnt=$sum_amnt+$amount;
		$tot_payable=$payabl+$tot_payable;
		$pdf->SetFont('','','9');
	$pdf->SetWidths(array(15,30,25,25,30,25,25));
	$pdf->SetAligns(array('L','L','L','L','L','L','L'));
		
		$pdf->Row(array($sl,$invoiceno,$dis_invce,$dis_rec,$payable,$company_name,$employ_name),1);
		$sl++;
		$category=1;
	}
	// $pdf->SetFont('','B','10');
	// $pdf->SetWidths(array(150,25));
	// $pdf->SetAligns(array('C','R'));
	// $pdf->Row(array("Total Amount",$sum_amnt),0);
	
	}
}
$pdf->output();
?>
