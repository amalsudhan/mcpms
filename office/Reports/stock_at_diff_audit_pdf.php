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

$serch_val=$_REQUEST['serch_val'];
$qry_newprd=$_SESSION['qry_stock_diff'];
$counter_index=$_REQUEST['counter_index'];
$cuntr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$counter_index");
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
							//$this->SetWidths(array(10,50,10,20,30,15,17,20,25));
		//$this->SetAligns(array('L','L','L','L','L','L','L','L','L','R'));
	//$this->Row(array("SlNo.","Item Name","Type","Hsn Code","Mfgr","Batch","Qty","C.Rate","Cost"),0);
	
							//$this->SetFont('','','8');
							//$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','R'));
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
			global $cuntr_id;
			
			
			$title_exhast=$_SESSION['title_stock_diff'];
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
			$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));
			$this->Row(array("Stock Report Of ".$cuntr_id),0);
				
			$this->Ln(5);
			$this->SetFont('','B','9');
			$this->SetWidths(array(10,50,10,20,25,15,17,17,25,8));
			$this->SetAligns(array('L','L','L','L','L','L','L','L','L','R','L'));
			$this->Row(array("SlNo.","Item Name","Type","Hsn Code","Mfgr","Batch","Qty","C.Rate","Cost","gst"),0);
	
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf_qry=pg_query($conn,$qry_newprd);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{

	$sl=1;
	while($Rows_l=pg_fetch_object($pdf_qry))
	{
		$product_index=$Rows_l->product_index;
		$hsn=getAfield($conn,"hsn_code","parameter.product_m","where product_index=$product_index");

		if($counter_index==1)
		$qry_pdt="select  * from godown.stock_godown_m where stock_godown_m_index is not null and quantity > 0 and product_index=$product_index";
		else
		 $qry_pdt="select * from godown.stock_godown_m where stock_godown_m_index is not null and stock_godown_m_index in
					(select stock_godown_m_index from godown.stock_godown_d where counter_index=$counter_index and counter_quantity - sales_quantity >0) 
				and product_index =$product_index";
		$rslt=pg_query($qry_pdt);
		if(pg_num_rows($rslt))
		{
				
		while($Rows=pg_fetch_object($rslt))
		{
		$stock_godown_m_index=$Rows->stock_godown_m_index;
		$batch_id=trim($Rows->batch_id);
		$expiry=$Rows->expiry_date;
		$dis_exp=getdisplayexpiry($expiry);
		if($counter_index==1)
		$qty=$Rows->quantity;
		else
		$qty=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where stock_godown_m_index=$stock_godown_m_index and counter_index=$counter_index");
		$cr=$Rows->cr;
		$sel_price1=$Rows->sel_price;
		$gst_rate=getAfield($conn,"(cgst::float+sgst::float+igst::float+ugst::float)","godown.purchase_invoice_d","where  product_index = $product_index and batch_id = '$batch_id' " );	
		$sel_price=$sel_price1+($sel_price1 * $gst_rate/100);
		$sel_price=round($sel_price,2);
		$mrp=round(($Rows->mrp/$Rows->packet),2);
		$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id,reorder_godown,reorder_counter from parameter.product_m where product_index=$product_index");
		if($row = pg_fetch_object($qry_new)) 
		 $desc = $row ->description;
		 $ptype = $row ->ptype;
		 $chemical = $row ->chemical_name;
		 $comp_id = $row ->comp_id;
		if($counter_index==1)
		 {
		 $reorder=$row ->reorder_godown;
		 }
		 else
		 {
		  $reorder=$row ->reorder_counter;
		  }
		 $cost1=round($qty*$cr,2);
		
		$cost= $cost1;		
		$tax_amount=$cost*($gst_rate/100);
		$amount_include_tax=$cost+$tax_amount;
			
		 $totl_amnt=$totl_amnt+$cost;
		 $totl_tax_amnt=$totl_tax_amnt+$tax_amount;
		 $total_amount_include_tax=$total_amount_include_tax+$amount_include_tax;
		
		
		$pdf->SetFont('','','8');
		$pdf->SetWidths(array(10,35,10,20,25,17,12,15,20,8,20,20));
			$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','R','L','L','L'));
	$category=1;
		$pdf->Row(array($sl,$desc,$ptype,$hsn,$comp_id,$batch_id,$qty,$cr,$cost,$gst_rate,$totl_tax_amnt,$total_amount_include_tax),0);
		$sl++;
		}
		
	}
	}
		
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(170,25));
		$pdf->SetAligns(array('C','R'));
		$pdf->Row(array("Total",$totl_amnt),0);
	
	
	
}
$pdf->output();
?>
