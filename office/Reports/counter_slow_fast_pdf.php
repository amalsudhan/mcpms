<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn= dbconnect();
 $frm_date = $_SESSION['frm_date'] ; 
 $to_date = $_SESSION['to_date']; 
 $rad_sel = $_SESSION['rad_sel']; 
$counter_sel=$_SESSION['sel_counter'];
 $counter_name=getAfield($conn,"counter_name","parameter.counter_m"," where counter_index='$counter_sel' ");

 if($rad_sel==1)
 $main_title = "Slow Moving Register in ".$counter_name." Between ".$frm_date." and ".$to_date ;
 if($rad_sel==2)
 $main_title = "Fast Moving Register in ".$counter_name. " Between ".$frm_date." and ".$to_date;
 else
 $main_title = "No Sale Register in ".$counter_name." Between  ".$frm_date." and ".$to_date;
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
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','BU',8);
			$this->Row(array("Slow/ Fast Moving Product Details"),0); 
			$this->SetFont('times','B',9);
			$this->Ln();
			$this->SetAligns(array('C'));
			$this->Row(array($main_title),0); 
			$this->SetAligns(array('C'));
			$data = array("SL.No.","Product Name","Company","Sales Quantity");
			$dat_width = array(15,55,55,30);
			$dat_align = array("C","C","C","C");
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
$sl =0;				//$qry="select distinct(product_index),batch_id,mrp from counter.sales_d where DATE(created) >'$dbfrmdate' and DATE(created) < '$dbtodate'";
/*if($frm_date && $to_date)
{
	$dbfrmdate = getdbdate($frm_date); 
				$dbtodate = getdbdate($to_date);
				if($frm_date <= $to_date )
				$ob_date = $frm_date;
				else
				$ob_date = $to_date;
	if($rad_sel==1)
	 $qry="select product_index,sum(quantity) as total from counter.sales_d where 
 counter_index='$counter_sel' and bill_index in
 (select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate')
  group by product_index order by total asc";
	else if($rad_sel==2)
	 $qry="select product_index,sum(quantity) as total from counter.sales_d where 
 counter_index='$counter_sel' and bill_index in
 (select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate')
  group by product_index order by total desc";
    else
	$qry="SELECT product_index,stock_godown_m_index,sel_price as mrp,batch_id FROM godown.stock_godown_m WHERE product_index NOT IN (SELECT product_index FROM counter.sales_d where DATE(created) >'$dbfrmdate' and 
		  DATE(created) < '$dbtodate' ) and stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d
		  where (counter_quantity-sales_quantity>0 and counter_index='$counter_sel') group by stock_godown_m_index)";
		  
		  
	$rslt = pg_query($conn,$qry);
	while($rows=pg_fetch_object($rslt))
	{
	$sl++;
	$product_index=$rows->product_index; 
	$desc=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
	//$batch_id=$rows->batch_id; 
	//$sr=$rows->mrp; 
	$sale_qty=$rows->total; 
	$sale_qty=(int)$sale_qty;
	$data = array("$sl", "$desc","$sale_qty");
	$dat_width = array(15,55,30);
	$dat_align = array("C","L","R");
	$pdf->SetWidths($dat_width);
	$pdf->SetAligns($dat_align);
	$pdf->Row($data); 
	}
			
 }
  else
  {
  		
  }*/
  
  
  if($frm_date && $to_date)
{
$dbfrmdate = getdbdate($frm_date); 
$dbtodate = getdbdate($to_date);
	if($rad_sel==2)
	{
				$qry="select distinct(comp_id) from parameter.product_m order by comp_id";
				$rslt = pg_query($conn,$qry);
				while($rows=pg_fetch_object($rslt))
				{
					$comp_id=$rows->comp_id; 
					
							   $qry1="select product_index,description from parameter.product_m where comp_id='$comp_id' and product_index in
							   (select product_index from counter.sales_d where bill_index in(select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate' and cancel_flag!=3) and counter_index='$counter_sel' )
							    order by description";
                               $rslt1= pg_query($conn,$qry1);
								while($rows1=pg_fetch_object($rslt1))
								{
										$product_index=$rows1->product_index; 
										$description=$rows1->description; 
										
											$qry2="select sum(quantity) as total from counter.sales_d 
											where bill_index in(select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate' and cancel_flag!=3 ) and product_index='$product_index' and counter_index='$counter_sel' ";
											 $rslt2= pg_query($conn,$qry2);
											 while($rows2=pg_fetch_object($rslt2))
												{
												    $sl++;
												    $total=$rows2->total; 
			     									$total=(int)$total;
													if($total>0)
													{
													$data = array("$sl", "$description","$comp_id","$total");
													$dat_width = array(15,55,55,30);
													$dat_align = array("C","L","R");
													$pdf->SetWidths($dat_width);
													$pdf->SetAligns($dat_align);
													$pdf->Row($data); 
													}
												}
											
								}
  
				 }
	}
	
	
	
	else if($rad_sel==1)
	{
				$qry="select distinct(comp_id) from parameter.product_m order by comp_id";
				$rslt = pg_query($conn,$qry);
				while($rows=pg_fetch_object($rslt))
				{
					$comp_id=$rows->comp_id; 
					
							   $qry1="select product_index,description from parameter.product_m where comp_id='$comp_id' and product_index in
							   (select product_index from counter.sales_d where bill_index in(select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate' and cancel_flag!=3) and counter_index='$counter_sel' )
							    order by description";
                               $rslt1= pg_query($conn,$qry1);
								while($rows1=pg_fetch_object($rslt1))
								{
										$product_index=$rows1->product_index; 
										$description=$rows1->description; 
										
											$qry2="select sum(quantity) as total from counter.sales_d 
											where bill_index in(select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate' and cancel_flag!=3 ) and product_index='$product_index' and counter_index='$counter_sel' ";
											 $rslt2= pg_query($conn,$qry2);
											 while($rows2=pg_fetch_object($rslt2))
												{
												    $sl++;
												    $total=$rows2->total; 
			     									$total=(int)$total;
													if($total>0)
													{
													$data = array("$sl", "$description","$comp_id","$total");
													$dat_width = array(15,55,55,30);
													$dat_align = array("C","L","R");
													$pdf->SetWidths($dat_width);
													$pdf->SetAligns($dat_align);
													$pdf->Row($data); 
													}
												}
											
								}
  
				 }
	}
	
	
else if($rad_sel==3)
	{
				$qry="select distinct(comp_id) from parameter.product_m order by comp_id ";
				//$qry="select distinct(comp_id) from parameter.product_m where comp_id='MICRO'";
				$rslt = pg_query($conn,$qry);
				while($rows=pg_fetch_object($rslt))
				{
					$comp_id=$rows->comp_id; 
					
							    $qry1="SELECT product_index,stock_godown_m_index,sel_price as mrp,batch_id FROM godown.stock_godown_m WHERE product_index NOT IN 
(SELECT product_index FROM counter.sales_d where bill_index in
 (select bill_index from counter.sales_m where bill_date between '$dbfrmdate' and '$dbtodate' and cancel_flag!=3))
 and stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_d
where (counter_quantity-sales_quantity>0 and counter_index='$counter_sel')group by stock_godown_m_index) 
and product_index in (select product_index from parameter.product_m where comp_id='$comp_id' order by description)";
                               $rslt1= pg_query($conn,$qry1);
								while($rows1=pg_fetch_object($rslt1))
								{
										$product_index=$rows1->product_index; 
									    $description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
										
													 $total=0;
												    $sl++;
													$data = array("$sl", "$description","$comp_id","$total");
													$dat_width = array(15,55,55,30);
													$dat_align = array("C","L","R");
													$pdf->SetWidths($dat_width);
													$pdf->SetAligns($dat_align);
													$pdf->Row($data);  
											
								}
  
				 }
	}

}
			

$pdf->output();

?>
