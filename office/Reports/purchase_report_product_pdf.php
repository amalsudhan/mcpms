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
		 $employ_name=$Rows->employeename;
	}
/********************************************************/
$date1=$_REQUEST['datep1'];
if($date1)$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];if($date2)
$db_from=getdbdate($date2);
$qry=$_SESSION['qry_purcha_rprt'];
$mode_sel=$_SESSION['mode_sel'];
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
							$this->SetFont('','B','9');
	                        $this->SetWidths(array(10,25,15,15,40,20,15,15,15,15,15,10,10,25));
	                        $this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L','R'));
	                        $this->Row(array("Sl No.","Invoice No","Invoice Date","Receipt Date","Product Name","Batch","Expiry Date","Qnty","SR","MRP","CR","free","Replaced","Amount"),0);
							$this->SetFont('','','8');
	                        $this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L','R'));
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
			$this->Row(array($title_cnd),0);
				
			$this->Ln(3);
			
		 }
}
$pdf=new PDF_MC_Table('L','mm','A4');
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
	$pdf->SetWidths(array(10,25,15,15,40,20,15,15,15,15,15,10,10,25));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L','R'));
	$pdf->Row(array("Sl No.","Invoice No","Invoice Date","Receipt Date","Product Name","Batch","Expiry Date","Qnty","SR","MRP","CR","free","Replaced","Amount"),0);
							
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
			$invoice_index=$Rows->invoice_index;
			$invoiceno=$Rows->invoiceno;
			$prid=$Rows->product_index;
			$pname=getAfield($conn,"description","parameter.product_m","where product_index='$prid'");	
			$expiry=getdisplayexpiry($Rows->expiry_date);
			$amount=$Rows->amount;
			$sum_amnt=$sum_amnt+$amount;
			$qnt1=$Rows->qty;
			$free1=$Rows->free;
			$rep=$Rows->replaced;
			$batch=$Rows->batch_id;
			$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where product_index='$prid' and batch_id='$batch' ");	
			$qnt=$qnt1*$pack;
			$supplier_rate=$Rows->supplier_rate;
			$mrp=$Rows->mrp;
			$cr=round(($Rows->cr),2);
			$free=$free1*$pack;
			$sub_qry="select invoice_date,rec_date,amount from godown.purchase_invoice_m where invoice_index='$invoice_index'";
			$res_qry=pg_query($conn,$sub_qry);
			if($resl=pg_fetch_object($res_qry))
			{
				$invoice_date=$resl->invoice_date;
				$dis_invce=getdisplaydate($invoice_date);
				$rec_date=$resl->rec_date;
				$dis_rec=getdisplaydate($rec_date);
				$lrno=$resl->lrno;
				
			}
		
		
		$pdf->SetFont('','','8');
	    $pdf->SetWidths(array(10,25,15,15,40,20,15,15,15,15,15,10,10,25));
	    $pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L','R'));
		$pdf->Row(array($sl,$invoiceno,$dis_invce,$dis_rec,$pname,$batch,$expiry,$qnt,$supplier_rate,$mrp,$cr,$free,$rep,$amount),0);
		$sl++;
		$category=1;
	}
	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(165,80));
	$pdf->SetAligns(array('C','R'));
	$pdf->Row(array("Total Amount",$sum_amnt),0);
	
	}
}
$pdf->output();
?>
