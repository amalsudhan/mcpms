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
 $date1= $_GET['date1'] ;
if($date1)
		$db_from=getdbdate($date1);
$date2= $_GET['date2'] ;
if($date2)
$db_to=getdbdate($date2);
$company= $_GET['company'] ;
//$pdate1=$_GET['pdate']; 
//if($pdate1)$pdate=getdbdate($pdate1);else $pdate="";
//$final=date('Y-m-d', strtotime($pdate. ' - 45 days')); 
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
						$this->SetWidths(array(15,50,35,35));
						$this->SetAligns(array('C','C','C','C'));
						$this->Row(array("Sl No.","Company id","No.Invoices","Adj.Amount"),1); 
						$this->SetAligns(array('L','L','L','R'));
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
		{   $date1= $_GET['date1'] ;
			$date2= $_GET['date2'] ;		
			global $pdate1;
			//$this->WriteHTML(utf8_decode($heading));  
			$this->SetWidths(array(180));
			//$title=$_SESSION['title'];
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS PAYING COUNTER"),0); 
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetAligns(array('C'));
			$this->SetFont('times','B',10);
			$this->Row(array("Payment Pending invoice List From ".$date1."  to ".$date2),0); 
			$this->SetFont('times','B',8);
			$this->Ln();
			$this->Ln(5);
			$this->SetLeftMargin(20);
			$data_head1=array("Sl No.","Company id","No.Invoices","Adj.Amount");
			$this->SetWidths(array(15,50,35,35));
			$this->SetAligns(array('C','C','C','C'));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L','L','R'));
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(20);
$sl=1;
$pdf->SetFont('times','',8);
//$salsql="select comp_id,count(invoiceno) as num,sum(amount) as amount from godown.purchase_invoice_m where invoice_index is not null and invoice_date between '$pdate' and '$final' and chqstatus='P' group by comp_id order by comp_id asc";
//$salsql="select comp_id,invoiceno,amount from godown.purchase_invoice_m where invoice_index is not null and invoice_date between '$pdate' and '$final' and chqstatus='P' order by comp_id asc";

//$salsql="select supplier,count(invoiceno) as num,sum(amount) as amount from godown.purchase_invoice_m where invoice_index is not null and invoice_date between '$final' and '$pdate' and chqstatus='P' group by supplier order by supplier asc";
//$salsql="select supplier,count(invoiceno) as num,sum(amount) as amount from godown.purchase_invoice_m where invoice_index is not null and ('$pdate'::timestamp-invoice_date::timestamp >'45' )and chqstatus='P' group by supplier order by supplier asc";
if($company)
{
$salsql="select supplier,count(invoiceno) as num,sum(amount) as amount from godown.purchase_invoice_m where invoice_index is not null and invoice_date  between '$db_from' and '$db_to'  and chqstatus='P' and app_status=3  and  supplier='$company' group by supplier order by supplier asc";

}
else
{
//echo "========================".$compny;
 $salsql="select supplier,count(invoiceno) as num,sum(amount) as amount from godown.purchase_invoice_m where invoice_index is not null and invoice_date  between '$db_from' and '$db_to' and  app_status=3 and chqstatus='P' group by supplier order by supplier asc";

}

$qry_rslt=pg_query($conn,$salsql);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{
				
				$supplier=$row->supplier;
				$num=$row->num;
				$amount=$row->amount;
				$comp_id=getAfield($conn,"comp_id","parameter.supplier_d","where sup_id='$supplier'"); 
				$sup_index=getAfield($conn,"sup_index","godown.purchase_invoice_m","where supplier='$supplier'"); 
				//$sup_index=getAfield($conn,"sup_index","parameter.","where supplier='$supplier'"); 
				$paid_amount=getAfield($conn,"sum(amount)","accounts.cheque_m ","where supplier_index='$sup_index' and amount in (select paidamount from accounts.cheque_d where invoiceno in 
				((select invoiceno from godown.purchase_invoice_m where invoice_index is not null and invoice_date between '$db_from' and '$db_to'  and chqstatus='P')) ) group by supplier_index");
				if($paid_amount)
				$adj_amount=$amount-$paid_amount;
				else
				$adj_amount=$amount;
				if($comp_id)
				$data=array($sl,$comp_id,$num,$adj_amount);
				else
				$data=array($sl,$comp_id,$num,$adj_amount);
				
				$data=array($sl,$supplier,$num,$adj_amount);
				
				$pdf->Row($data,1);
				$total+=$adj_amount;
		$sl++;
		}
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(100,35));
		$pdf->SetAligns(array('C','R'));
		$pdf->Row(array("Total",$total),1);
}
$pdf->output();
?>
