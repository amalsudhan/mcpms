<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
 $frm_date = $_SESSION['frm_date'] ;
 $to_date = $_SESSION['to_date'];
 $comp_index = $_SESSION['comp_index'] ;
 $product_index = $_SESSION['prod_index'];
$show_type = $_SESSION['show_type'];
$sup_index=$_SESSION['sup_index'] ; 
$invoice_index_qry ="select invoice_index from godown.purchase_invoice_m where invoice_date";
		$qry = "select  product_index,batch_id,sr ,sum((qty + free +replaced)*cast(pack as integer)) as purchase ,
		case when product_index is not null then (select description from parameter.product_m where product_index = godown.purchase_invoice_d.product_index ) end as 
		product
		 from godown.purchase_invoice_d where  invoice_index in( select invoice_index from godown.purchase_invoice_m where app_status = 3 ";
		if($frm_date && $to_date)
		{
				$dbfrmdate = getdbdate($frm_date);
				$dbtodate = getdbdate($to_date);
				$qry .= " and invoice_date between '$dbfrmdate' and '$dbtodate' ";
				$main_title = "Stock Register Between ".$frm_date." and ".$to_date;
				
				if($frm_date <= $to_date )
				$ob_date = $frm_date;
				else
				$ob_date = $to_date;
				
				//echo $ob_date;
		}
		if($sup_index)
		{
				$qry .= " and sup_index in( select  sup_index from parameter.supplier_d where sup_index = $sup_index )";
				$comp_name =  getAfield($conn,"comp_index","parameter.supplier_d","where sup_index = $sup_index ");
				$sub_title = "Company :".$comp_name;
		}
		if($comp_index )
		{
				$qry .= " and sup_index in( select  sup_index from parameter.supplier_d where comp_index = $comp_index )";
				$comp_name =  getAfield($conn,"comp_index","parameter.company_m","where comp_index = $comp_index ");
				$sub_title = "Company :".$comp_name;
		}
		
		if($product_index)
		{
				$qry .= " and product_index = $product_index ";
				$prod_name =  getAfield($conn,"description","parameter.product_m","where product_index = $product_index ");
				$sub_title .= " ,Product Name : ". $prod_name;
		}
		$qry .= " )group By product_index, batch_id , sr";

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
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						$dat_width = array(15,50,30,20,20,20,20,20);
						$dat_align = array("R","L",":L","R","R","R","R","R");
						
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
			$this->SetY(-15);
			// Arial italic 8
			$this->SetFont('Arial','I',8);
			// Page number
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Cell(0,10,'Date :'.$curnt_date,0,0,'R');
		}
		function Header()
		{
			global $main_title;
			$this->SetWidths(array(190));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Service"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','BU',8);
			$this->Row(array("Current Stock Details"),0); 
			$this->SetFont('times','B',9);
			$this->Ln();
			$this->SetAligns(array('C'));
			$this->Row(array($main_title),0); 
			$this->SetAligns(array('C'));
			$data = array("SL.No.","Item Name","Batch ID","OB","Purchase","Sales","Bad Stock ","CB");
			$dat_width = array(15,50,30,20,20,20,20,20);
			$dat_align = array("C","C",":C","C","C","C","C","C");
			$this->SetWidths($dat_width);
			$this->SetAligns($dat_align);
			$this->Row($data);
			$this->SetFont('times','',8);
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$rslt = pg_query($qry);
$sl =0;
if(pg_num_rows($rslt))
{
		while($rslt_row = pg_fetch_object($rslt))
		{
			$sl++;
				$product_index = $rslt_row -> product_index;
				$product =  $rslt_row -> product;
				$batch_id = $rslt_row -> batch_id;
				$sr = $rslt_row -> sr;
				$purchase = $rslt_row -> purchase;
				$dbobdate = getdbdate($ob_date);

				$ob_qry =pg_query($conn,"select sum((qty + free +replaced)*cast(pack as integer)) as ob from godown.purchase_invoice_d where invoice_index in (select invoice_index from 
				godown.purchase_invoice_m where app_status = 3 and invoice_date < '$dbobdate ' )  and product_index = $product_index and batch_id = '$batch_id' and sr = '$sr' ");
				if($ob_data = pg_fetch_object($ob_qry))
				$ob1= $ob_data -> ob;
				$ob = $ob+$ob1;
				
				$saled_qry = pg_query($conn, "select sum(quantity) as sq from counter.sales_d where bill_index in (select bill_index from counter.sales_m where bill_date between '$dbfrmdate'  and  '$dbtodate' )  and
				product_index = $product_index and batch_id = '$batch_id' and mrp ='$sr' ");
				if($selled_qty = pg_fetch_object($saled_qry))
						$sq1 = $selled_qty -> sq;
						$sq = $sq + $sq1;
				
				$dam_qry =pg_query($conn, "select sum(quantity) as dq from counter.counter_damaged_stock_d where cdamage_index in (select 
				cdamage_index from counter.counter_damaged_stock_m where cdamage_date between '$dbfrmdate'  and  '$dbtodate' ) and
				product_index = $product_index and batch_id = '$batch_id' and rate ='$sr'");
		 		if($dam_qty = pg_fetch_object($dam_qry))
						$dq1 = $dam_qty -> dq; /////////////////////damaged qty
						$dq = $dq+ $dq1; //////////////////////////////damaged qty
						$cb = ($ob+ $purchase )-($sq + $dq);
						
						$data = array("$sl", "$product","$batch_id","$ob","$purchase","$sq","$dq","$cb");
						$dat_width = array(15,50,30,20,20,20,20,20);
			$dat_align = array("R","L",":L","R","R","R","R","R");
			$pdf->SetWidths($dat_width);
			$pdf->SetAligns($dat_align);
			$pdf->Row($data); 
		}
			
 }
  else
  {
  		
  }

$pdf->output();

?>
