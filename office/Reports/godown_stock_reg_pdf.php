<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$fields_qry = $_SESSION['fields_qry'];
$qry = $_SESSION['main_qry'];
$counter_index = $_GET['counter_type'];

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
			global $conn;
			global $counter_index;
			global $fields_qry;
			$counter_name =  getAfield($conn,"counter_name","parameter.counter_m","where counter_index = $counter_index");
			$this->SetWidths(array(280));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Service"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','BU',8);
			$this->Row(array("Current Stock Details"),0); 
			$this->SetFont('times','B',9);
			$this->Ln();
			$this->SetAligns(array('L'));
			$this->Row(array("Stock at ".$counter_name),0); 
			$this->SetAligns(array('C'));
			$data = array("SL.No.","Item Name","Type","Mfgr","Batch","Expiry");
			$dat_width = array(10,30,10,15,15,15);
			$dat_align = array("R","L",":L","L","L","R");
			if($counter_index)
			{
					array_push($data,"Qty","Reorder");
					array_push($dat_width,15,15);
					array_push($dat_align,"R","R");
			}
			else 
			{
					
						$dis_fields = pg_query($conn,$fields_qry);
						while($row2 = pg_fetch_object($dis_fields))
						{
								$counter_name =  $row2 -> counter_name ;
								array_push($data,$counter_name);
								array_push($dat_width,10);
								array_push($dat_align,"R");
						}
						pg_free_result( $dis_fields); 
						array_push($data,"Total","Gdn.Re.Ord.","Count.Re.Ord.");
						array_push($dat_width,15,15,15);
						array_push($dat_align,"R","R","R");
			}
			array_push($data,"SR","Cost");
			array_push($dat_width,15,15);
			array_push($dat_align,"R","R");
										//echo $data_qry;
										
			$this->SetWidths($dat_width);
			$this->SetAligns($dat_align);
			$this->Row($data);
			$this->SetFont('times','',8);
		 }
}
$pdf=new PDF_MC_Table('L','mm','A4');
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
				$product = $rslt_row -> product;
				$ptype = $rslt_row -> ptype;
				$chemical_name = $rslt_row -> chemical_name;
				$comp_index = $rslt_row -> comp_index;
				$comp_name = getAfield($conn,"company_name","parameter.company_m","where comp_index = $comp_index ");
				$batch_id = $rslt_row -> batch_id;
				$expiry_date = getdisplayexpiry($rslt_row -> expiry_date);
				$sel_price = round($rslt_row -> sel_price);
				$cr = round($rslt_row -> cr);
				$mrp = round($rslt_row -> mrp);
				
				$data = array($sl,$product,$ptype,$comp_name,$batch_id,$expiry_date);
				$dat_width = array(10,30,10,15,15,15);
				$dat_align = array("R","L",":L","L","L","R");
				
		
			if($counter_index)
			{
					if($counter_index == 1)
					{
							
							$quantity = $rslt_row -> quantity;
							$reorder= $rslt_row -> reorder_godown;
							
					}
					else
					{
							$quantity = $rslt_row -> counter_quantity;
							$reorder= $rslt_row -> reorder_counter;
							
					}
					$actual_qty =$quantity; 
					array_push($data,$quantity,$reorder);
					array_push($dat_width,15,15);
					array_push($dat_align,"R","R");
					
			}
			else 
			{
					
					$dis_fields = pg_query($conn,$fields_qry);
					while($row4 = pg_fetch_object($dis_fields))
					{
							 $counter_id =strtolower( $row4 -> counter_id );
							 $counter_qty=$rslt_row -> $counter_id ;
							 if(!$counter_qty)$counter_qty = 0;
							 array_push($data,$counter_qty);
							array_push($dat_width,10);
							array_push($dat_align,"R");
							
					}
					pg_free_result( $dis_fields); 
					$tot_quantity =$rslt_row -> tot_quantity; 
					$actual_qty = $tot_quantity;
					$reorder_godown =$rslt_row -> reorder_godown;
					$reorder_counter =$rslt_row -> reorder_counter;
					array_push($data,$tot_quantity,$reorder_godown,$reorder_counter);
					array_push($dat_width,15,15,15);
					array_push($dat_align,"R","R","R");
					
			}
			$cost = $actual_qty * $sel_price;
			array_push($data,$sel_price,$cost);
			array_push($dat_width,15,15);
			array_push($dat_align,"R","R");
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
