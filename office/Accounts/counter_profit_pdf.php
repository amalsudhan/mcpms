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
	$title.="   Distributor Name: $sup_index ";
}
if($comp_index)
{
	$name=getAfield($conn,"comp_id","parameter.supplier_d","where comp_id ='$comp_index'");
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
							$this->SetWidths(array(10,30,30,30));
                            $this->SetAligns(array('L','L','L','R'));
                            $this->Row(array("Sl No.","Counter name","Amount","Profit"),1);

							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','R'));
					
						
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
$pdf->SetWidths(array(10,30,30,30));
$pdf->SetAligns(array('L','L','L','R'));
$pdf->Row(array("Sl No.","Counter name","Amount","Profit"),1);

$countarr=array();

$s=1;
$tot_balance=0;
$sum_tot_profit_amount=0;

$counterqry="SELECT *  FROM parameter.counter_m where status='C'  order by counter_id";
$counter_qry=pg_query($conn,$counterqry);
while($Rows=pg_fetch_object($counter_qry))
{

	$tot_sale_profit_amount=0;
	$tot_return_profit_amount=0;
	$tot_profit_amount=0;

	$counter_index=$Rows->counter_index;
	$counter_name=$Rows->counter_name;
	
	$s1="SELECT sum(total) as tot FROM counter.sales_m where counter_index='$counter_index' 
	and cancel_flag!=3 and scheme_type is null and bill_date between '$sdate' and '$edate' 
	and (counter_sale_holdstatus  is null  or counter_sale_holdstatus=0)";
	$r1=pg_query($conn,$s1);
	$row1=pg_fetch_object($r1);
	$tot=$row1->tot;

	$r1="SELECT sum(refund_amount) as rfnd_tot  from counter.refund_m where refund_date between '$sdate' and '$edate' and counter_index= '$counter_index ' "; 
	$res1=pg_query($conn,$r1);
	$row2=pg_fetch_object($res1);
	$rfnd_tot=$row2->rfnd_tot; 

	$balance=$tot-$rfnd_tot;

	$selqry1="select bill_index,billno,product_index,product_id,batch_id,counter_index,quantity,amount, (select round(((sr-supplier_rate)/CAST (pack AS INTEGER)),2) from godown.purchase_invoice_d where batch_id=counter.sales_d.batch_id and product_index=counter.sales_d.product_index order by invoice_dep_index desc limit 1) as profit1 from counter.sales_d where bill_index in(SELECT bill_index FROM counter.sales_m where counter_index='$counter_index' and cancel_flag!=3 and scheme_type is null and bill_date between '$sdate' and '$edate' and (counter_sale_holdstatus is null or counter_sale_holdstatus=0)) order by bill_index";
	$selresult1=pg_query($conn,$selqry1);
	while($rowresult1=pg_fetch_object($selresult1))
	{
		$profit1=$rowresult1->profit1;
		$sale_quantity=$rowresult1->quantity;
		$sale_profit_amount=$profit1*$sale_quantity;
		$tot_sale_profit_amount=$tot_sale_profit_amount+$sale_profit_amount;
	}

	$selRfndqry1="select product_index,batch_id,qty_returned,
	(select round(((sr-supplier_rate)/CAST (pack AS INTEGER)),2) from godown.purchase_invoice_d where batch_id=counter.refund_d.batch_id and product_index=counter.refund_d.product_index order by invoice_dep_index desc limit 1) as profit2 from counter.refund_d where qty_returned>0 and refund_index in(SELECT refund_index from counter.refund_m where refund_date between '$sdate' and '$edate' and counter_index= '$counter_index')";
				
	$selrefndres1=pg_query($conn,$selRfndqry1);
	while($rowrfndres1=pg_fetch_object($selrefndres1))
	{
		$profit2=$rowrfndres1->profit2;
		$qty_returned=$rowrfndres1->qty_returned;
		$return_profit_amount=$profit2*$qty_returned;
		$tot_return_profit_amount=$tot_return_profit_amount+$return_profit_amount;
	}
	
	$tot_profit_amount=$tot_sale_profit_amount-$tot_return_profit_amount;
	
	$pdf->SetFont('','','8');
	$pdf->SetWidths(array(10,30,30,30));
	$pdf->SetAligns(array('L','L','L','R'));
	$pdf->Row(array($s,$counter_name, $balance,$tot_profit_amount),1);

	$s=$s+1;
	$sum_tot_profit_amount+=$tot_profit_amount;
	$tot_balance+=$balance;
}



$pdf->SetFont('','B','8');
$pdf->SetWidths(array(40,30,30));
$pdf->SetAligns(array('L','L','R'));
$pdf->Row(array("Total",$tot_balance,$sum_tot_profit_amount),1);

$profit_percentage=($sum_tot_profit_amount*100)/$tot_balance;

$pdf->SetFont('','B','8');
$pdf->SetWidths(array(70,30));
$pdf->SetAligns(array('R','R'));
$pdf->Row(array("Profit Percentage",$profit_percentage),0);



$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$i=0;
$pdf->SetFont('','B','8');
$pdf->SetWidths(array(10,30,30,30));
$pdf->SetAligns(array('L','L','L','R'));
$pdf->Row(array("Sl No.","Counter name","Amount","Profit"),1);

$countarr=array();

$pdf->output();
?>
