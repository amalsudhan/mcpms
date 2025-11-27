<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/********************************************************/
$CurUsId=getCurUserId();
$UsrOffiId=$_SESSION['office_type'];
	if($UsrOffiId==3)
	{
		$counter_indx=$_SESSION['counter_id'];
		
	}



$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
	
	
$date1=$_REQUEST['date1'];
$title_exp=$_SESSION['title_exp'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['date2'];
if($date2)
		$db_to=getdbdate($date2);
		
$counter_index=$_REQUEST['sel_counter'];
$counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counter_index " );

		
		
$qry_bad=$_SESSION['nearing'];
/********************************************************/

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
							
	$this->SetFont('','B','9');
	$this->SetWidths(array(15,60,30,35,30,30));
	$this->SetAligns(array('L','L','L','L','L','L'));
	$this->Row(array("Sl No.","Product Name","Company","Reorder","Sales Quantity"),0);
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
			global $counter_name;
			
			
			$title_exp=$_SESSION['title_exp'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0);
			 $this->SetFont('','B','10');
			//$this->Cell(0,10,'Replaced Items Report',0,1,'L');
			
			
			$this->SetFont('times','',10);
			$this->SetAligns(array('C'));
			$this->Row(array("Slow moving (Automatic) in ".$counter_name),0); 
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));
			
			$this->Row(array($title_exp),0);
				
			$this->Ln(3);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

	$qry1="select a.product_index,
			case when product_index is not null then
			(select description from parameter.product_m as p where p.product_index=a.product_index)end as product,
			case when product_index is not null then
			(select comp_id from parameter.product_m as p where p.product_index=a.product_index)end as company
			from counter.counter_receipt_d a ,counter.counter_receipt_m b where a.creceipt_index=b.creceipt_index
			and a.creceipt_index in(select creceipt_index from counter.counter_receipt_m where receiptid is not null and counter_index='$counter_index' and
			corder_index in (select issue_index from godown.counter_issue_m where counter_index='$counter_index' and app_status=3 and status='C' and 
			corder_id in(select corder_id from counter.counter_order_m where autopostatus=1)))group by a.product_index	order by company,product";

$pdf_qry=pg_query($conn,$qry1);
$numrows=pg_num_rows($pdf_qry);
//echo"</br> numrows--------".$numrows;
if($numrows)
{
	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(15,60,30,35,30,30));
	$pdf->SetAligns(array('L','L','L','L','L','L'));
	$pdf->Row(array("Sl No.","Product Name","Company","Reorder","Sales Quantity"),0);
	$sl=1;
	//echo "in";
	while($Rows=pg_fetch_object($pdf_qry))
	{
		
		//$product=$Rows->product;
		$product_index=$Rows->product_index;
		$product=$Rows->product;
		

		$company=$Rows->company;		
		$type=$Rows->type;		
		//echo"</br> product_index--------".$product_index;
		$recpt_date=getAfield($conn,"date(created)","counter.counter_receipt_m","where counter_index='$counter_index' and corder_id not like 'ISU%' and creceipt_index in
		(select creceipt_index from counter.counter_receipt_d where product_index='$product_index') order by created desc limit 1");	
			
		
		$to_date = date('Y-m-d', strtotime($recpt_date . " + 60 day"));
		$sales_count=getAfield($conn,"sum(quantity)","counter.sales_d","where product_index='$product_index' and  billno in(select billno 
									from counter.sales_m where bill_date between '$recpt_date' and '$to_date' and counter_index='$counter_index') ");
		if(!$sales_count)
		{
		 $sales_count=0;
		}
		else
		{
		 $sales_count=$sales_count;
		}
		
		/*echo"</br> product_index--------".$product;
		echo"</br> product_index--------".$product_index;
		echo"</br> company--------".$company;
		echo"</br> recpt_date--------".$recpt_date;		
		echo"</br> sales_count--------".$sales_count;			*/
		
		//$ret_date=getAfield($conn,"date(created)","counter.counter_receipt_d","where product_index='$product_index' order by created desc ");		
		
		//$Date1 = '2010-09-17';
		//$to_date = date('Y-m-d', strtotime($ret_date . " + 10 day"));
		
		$qry_new = pg_query($conn, "select reorder_level,description from parameter.reorder_level where comp_id='$company' and counter_index='$counter_index' and product_id in
							(select product_id from parameter.product_m where product_index=$product_index)");
		if($row = pg_fetch_object($qry_new)) 
		{
		 $reorder_level = $row ->reorder_level;
		 $description = $row ->description;
		}
		// echo"</br> reorder_level--------".$reorder_level;
		if( $reorder_level > $sales_count && $reorder_level>0 )
		{	
		//echo"</br> -------------------in--------";
		 //$dis_invoice_date=getdisplaydate($invoice_date);
		$pdf->SetFont('','','8');
		$pdf->SetWidths(array(15,60,30,35,30,30));
		$pdf->SetAligns(array('L','L','L','L','L','L'));
		$category=1;
		$pdf->Row(array($sl,$description,$company,$reorder_level,$sales_count),0);
		$sl++;
		}
		//echo"</br> </br>--------------------------------------------------------------------------------------";
		//echo"</br> ";
	}
	
		//$pdf->SetFont('','B','9');
		//$pdf->SetWidths(array(174,20));
		//$pdf->SetAligns(array('R','R'));
		//$pdf->Row(array("Total",$totl_amnt),1);
	
	}

$pdf->output();
?>
