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

//$serch_val=$_REQUEST['serch_val'];
 //$qry_newprd=$_SESSION['qry_newprd_rprt'];
 $date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_to=getdbdate($date2);
$qnty_grater=$_REQUEST['qnty_grater'];
$txt_value=$_REQUEST['txt_value'];
$counter_sel=$_REQUEST['counter_sel'];
$qry_newprd=$_SESSION['qry_newprd'];
if($counter_sel){
$counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counter_sel");
$counter_str=' in '.$counter_name;
}
else{
$counter_str='';
}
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
							$this->SetWidths(array(10,45,10,20,15,10,20,20,20,20));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L'));
							$this->Row(array("Sl No.","Description","Type","Company","SR","Tax","Qnty","Stock","Reorder","Amount"),0);
							$this->SetFont('','','8');
							//$this->SetWidths(array(10,30,30,30));
							//$this->SetAligns(array('L','L','L','L'));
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
			global $counter_str;
			
			$counter_sel=$_REQUEST['counter_sel'];
			$date1=$_REQUEST['datep1'];
			$date2=$_REQUEST['datep2'];
			$title_exhast=$_SESSION['title_exhast'];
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
			
			
			if($date1 && $date2)
			$this->Row(array("Company wise sales report From ".$date1." To ".$date2.$counter_str),0);
			else
			$this->Row(array("Company wise sales report Date". $date1.$counter_str),0);		
				//$this->Row(array("Company wise sales report  "),0);
				
			$this->Ln(5);
			//$this->SetWidths(array(10,45,10,20,15,10,20,20,20,20));
			//$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L'));
			if(!$counter_sel)
			{
				$this->SetWidths(array(10,20,45,10,20,15,10,15,15,15,15));
			    $this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L'));
				$this->Row(array("Sl No.","Counter","Description","Type","Company","SR","Tax","Quantity","Stock","Reorder","Amount"),0);
			}	
			else
			{
				$this->SetWidths(array(10,45,10,20,15,10,20,20,20,20));
			    $this->SetAligns(array('L','L','L','L','L','L','L','L','L','L'));
				$this->Row(array("Sl No.","Description","Type","Company","SR","Tax","Quantity","Stock","Reorder","Amount"),0);	
			}
			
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
$pdf->SetFont('','B','9');
							$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{		
					 		$product_index = $Rows ->product_index;
							$description = $Rows ->description;
							$ptype = $Rows ->ptype;
                           
                            
							$comp_id1 = $Rows ->comp_id;
							if($txt_value)
							{
							$comp_id=$txt_value;
							}
							else
							{
							$comp_id=$comp_id1;
							}
							
							if($product_index)
							{
							//$mrp1=getAfield($conn,"mrp","counter.sales_d","where product_index='$product_index'");
							//$quantity=getAfield($conn,"sum(quantity)","counter.sales_d","where product_index='$product_index' and DATE(created) between '$db_from' and '$db_to'");
							
							if(!$counter_sel)
							{
							$mrp1=getAfield($conn,"mrp","counter.sales_d","where product_index='$product_index'");
							$counter_name=getAfield($conn,"counter_id","counter.sales_d","where product_index='$product_index'");
							// if($counter_index)
							// $counter_name=getAfield($conn,"counter_id","parameter.sales_d","where product_index='$product_index'");
							// else $counter_name="";
                           // $counter_name = $Rows ->counter_id;

							$quantity=getAfield($conn,"sum(quantity)","counter.sales_d","where product_index='$product_index' and DATE(created) between '$db_from' and '$db_to'");
							$counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
							(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
							$reorder=getAfield($conn,"sum(reorder_level) ","parameter.reorder_level","where product_id in(select product_id from parameter.product_m where product_index=$product_index)");
							}
							else
							{
							$mrp1=getAfield($conn,"mrp","counter.sales_d","where product_index='$product_index' and counter_index=$counter_sel");
							$quantity=getAfield($conn,"sum(quantity)","counter.sales_d","where product_index='$product_index' and DATE(created) between '$db_from' and '$db_to' and counter_index=$counter_sel");
							$counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
							(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index and counter_index=$counter_sel)");
							$reorder=getAfield($conn,"sum(reorder_level) ","parameter.reorder_level","where product_id in(select product_id from parameter.product_m where product_index=$product_index) and counter_index='$counter_sel'");
							}
							$quantity=(int)$quantity;
							$sql_bill="select cgst, sgst, igst, ugst from godown.purchase_invoice_d where
										 product_index='$product_index' order by order_index Desc limit 1";
							$qury_row=pg_query($conn,$sql_bill);
								while($row=pg_fetch_object($qury_row))
								{
								$cgst=$row->cgst;
								$sgst=$row->sgst;
								$igst=$row->igst;
								$ugst=$row->ugst;
								$gst=$cgst+$sgst+$igst+$ugst;
								}
							  $mrp=$mrp1+($mrp1*$gst/100);												
							  $amount=round(($quantity*$mrp),2);
							
							}
							
							
					    
						
						if($qnty_grater<=$quantity)
						{
						
						$amount2=$amount2+$amount;
						$pdf->SetFont('','','9');
						if(!$counter_sel)
						{
						$pdf->SetWidths(array(10,20,45,10,20,15,10,15,15,15,15));
						$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L'));
						//$this->Row(array("Sl No.","Description","Type","Company","SR","Tax","Quantity","Stock","Reorder","Amount"),0);
						$pdf->Row(array($sl,$counter_name,$description,$ptype,$comp_id,$mrp1,$gst,$quantity,$counter_qty,$reorder,$amount),0);
						}
						else{

							$pdf->SetWidths(array(10,45,10,20,15,10,20,20,20,20));
							$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L'));
							//$this->Row(array("Sl No.","Description","Type","Company","SR","Tax","Quantity","Stock","Reorder","Amount"),0);
							$pdf->Row(array($sl,$description,$ptype,$comp_id,$mrp1,$gst,$quantity,$counter_qty,$reorder,$amount),0);
						}
						$sl++;					
						
		
								
						}
						
						
						
					
					

			
		
		
		
		}
		
		
		
	}
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(165,25));
		$pdf->SetAligns(array('C','R'));
		$pdf->Row(array("Total",$amount2),0);

$pdf->output();
?>
