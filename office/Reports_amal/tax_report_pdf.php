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

$reportQry=$_SESSION['sal_sql'];
$pdate1=$_GET['pdate']; 
if($pdate1)$pdate=getdbdate($pdate1);else $pdate="";
$final=date('Y-m-d', strtotime($pdate. ' - 45 days')); 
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
						$this->SetFont('times','B',8);
						$this->SetWidths(array(90,90));
						$this->SetAligns(array('L','L'));
						$data_head1=array("Rate Of Tax","Closing Stock Valuation");
						$this->SetWidths(array(90,90));
						$this->SetAligns(array('L','L'));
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
			//$this->WriteHTML(utf8_decode($heading));  
			$this->SetWidths(array(180));
			//$title=$_SESSION['title'];
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS PAYING COUNTER"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetAligns(array('C'));
			$this->SetFont('times','B',10);
			$this->Row(array("Tax Report"),0); 
			$this->SetFont('times','B',8);
			$this->Ln();
			$this->Ln(5);
			$this->SetLeftMargin(20);
			$this->SetAligns(array('L','L'));
			$data_head1=array("Rate Of Tax","Closing Stock Valuation");
			$this->SetWidths(array(90,90));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L'));
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(20);
$final_amount=0;
//$salsql="select distinct(st) from godown.purchase_invoice_d where st > 0 order by st asc";

$salsql="select distinct(cgst::float+sgst::float+igst::float+ugst::float) as st  from godown.purchase_invoice_d where (cgst::float+sgst::float+igst::float+ugst::float) > 0";
$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
				$tax=$row->st;
				$grand_tot=0;
				$salsql1="select product_index,batch_id from godown.purchase_invoice_d where (cgst::float+sgst::float+igst::float+ugst::float) ='$tax'";
				$qry_rslt1=pg_query($conn,$salsql1);
				if(pg_num_rows($qry_rslt1))
				{
						while($row1=pg_fetch_object($qry_rslt1))
						{
						
						$product_index=$row1->product_index;
						$batch_id=trim($row1->batch_id);
						
							$salsql2="select * from godown.stock_godown_m where product_index='$product_index' and batch_id='$batch_id'";
							$qry_rslt2=pg_query($conn,$salsql2);
							if(pg_num_rows($qry_rslt2))
							{
									while($row2=pg_fetch_object($qry_rslt2))
									{
									$stock_m_index=$row2->stock_godown_m_index;
									$cr=$row2->cr;
									$quantity=$row2->quantity;
									$counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity)","godown.stock_godown_d","where stock_godown_m_index='$stock_m_index'");
									$total=$quantity + $counter_qty;
									if($total > 0)
									{
									$amount= $cr * $total;
									}
									else
									$amount=0;
									$grand_tot1=$grand_tot + $amount;
									$grand_tot=round($grand_tot1,2);
									
									}
									//$grand_tot1=$grand_tot + $amount;
									//$grand_tot=round($grand_tot1,2);
							}
						}
				}
				
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(90,90));
		$pdf->SetAligns(array('L','R'));
		$pdf->Row(array($tax,$grand_tot),1);
		$final_amount=$final_amount+$grand_tot;
		}
		$pdf->SetWidths(array(90,90));
		$pdf->SetAligns(array('L','R'));
		$pdf->Row(array('Total Tax ',$final_amount),1);
}
$pdf->output();
?>
