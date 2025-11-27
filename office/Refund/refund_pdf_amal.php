<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$qry = $_SESSION['ref_qry'];
$counter=$_SESSION['counter'];
$shift_sel=$_SESSION['shift']; 
$fdate = $_SESSION['fdate'];
$tdate=$_SESSION['tdate'];
$select=$_SESSION['pselect'];
$descpn=$_SESSION['descpn'];

//echo "aaaaa". $select;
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
				global $flag;
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						
						if($flag==1)
						{
							$this->SetFont('','B','10');
							$this->SetWidths(array(15,35,15,20,20,25,15,15,20));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L'));
						}
						else if($flag==2)
						{
							$this->SetFont('','','9');
							$this->SetWidths(array(15,35,15,20,20,25,15,15,20));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L'));
						}
						else if($flag==3)
						{
							$this->SetFont('','B','10');
							$this->SetWidths(array(15,35,15,20,20,25,15,15,20));
							$this->SetAligns(array('L','L','L','L','L','L','L','L','L'));
                        }
						else if($flag==4)
						{
					      $this->SetFont('','B','10');
				          $this->SetWidths(array(190));
				         $this->SetAligns(array('L'));
                         }
							//$this->Row(array("Sl No.","Refund ID","Date","Bill No","Deduct %","Amount"),1);
				}
		}
		/*function CheckPageBreak($h)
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
							$this->SetWidths(array(15,25,30,40,25,20));
							$this->SetAligns(array('C','C','C','C','C','C'));
							$this->Row(array("Sl No.","Refund ID","Date","Bill No","Deduct %","Amount"),1);
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L','L'));
						}
						
				}
		}*/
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
			//$this->WriteHTML(utf8_decode($heading));  
			global $title;
			global $radio;
			$conn=dbconnect();
			$title=$_SESSION['title'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(190));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Services"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','',9);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
/*			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
            $this->Row(array("REFUND REPORT"),0); 
*/			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(190));
			$this->Row(array($title),0);
				
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(2);
$pdf->SetLeftMargin(25);
if($select==1)
{
	$qry.="group by counter_index order by counter_index";
	$pdf_qry=pg_query($conn,$qry);
	//echo $qry;
	$numrows=pg_num_rows($pdf_qry);
	if($numrows>0)
	{
	    
		while($rows=pg_fetch_object($pdf_qry))
		{
		           $total=0;
			       $coun_index = $rows -> counter_index;
				   $sl=1;
				 
					  $co_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$coun_index'");
					  $flag=4;
					  $pdf->SetFont('','B','10');
					  $pdf->SetWidths(array(190));
					  $pdf->SetAligns(array('L'));
					  $pdf->Row (array("Counter : ".$co_name),0);
					  if($counter && $shift_sel)
					  {
					  	$cqry="select refund_index,refund_id,refund_date,billno,deduct_percent,refund_amount,(select sum(qty_returned) as ret_qty from counter.refund_d where refund_index=m.refund_index)
						 from  counter.refund_m as m where counter_index='$coun_index' and shift='$shift_sel' and refund_date between '$fdate' and '$tdate'";
					  }
					  else if($counter && !$shift_sel)
					  {
					   $cqry="select refund_index,refund_id,refund_date,billno,deduct_percent,refund_amount,(select sum(qty_returned) as ret_qty from counter.refund_d where  refund_index=m.refund_index)
					    from  counter.refund_m as m where counter_index='$coun_index' and  refund_date between '$fdate' and '$tdate'";
					  }
					  else
					  {
					   $cqry="select refund_index,refund_id,refund_date,billno,deduct_percent,refund_amount,(select sum(qty_returned) as ret_qty from counter.refund_d where refund_index=m.refund_index)
					    from  counter.refund_m as m where  refund_date between '$fdate' and '$tdate' and counter_index='$coun_index' ";
					  }
					  
	        $flag=1;
			$pdf->SetFont('','B','11');
			$pdf->SetWidths(array(15,20,20,28,17,15,20));
			$pdf->SetAligns(array('L','L','L','L','L','L','L'));
			$pdf->Row(array("Sl No.","Refund ID","Date","Bill No","Ret.Qty","Deduct %","Amount"),0);
			$pdf->SetAligns(array('L','L','L','L','L','L'));
	        $pdfqry=pg_query($conn,$cqry);
			while($row=pg_fetch_object($pdfqry))
	        {
			          $refd_id = $row-> refund_id;
					  $refund_index = $row-> refund_index;
					  if($refund_index)
					  {
						  $product_index=getAfield($conn,"product_index","counter.refund_d","where  refund_index=$refund_index and qty_returned>0");
						  if($product_index) { $description=getAfield($conn,"description","parameter.product_m","where  product_index='$product_index'");
						   $batch_id=getAfield($conn,"batch_id","counter.refund_d","where refund_index=$refund_index  and qty_returned>0");
						 
	  
						 }
					  }
					  
					  $ref_date=$row->refund_date;
					  $ref_date=getdisplaydate($ref_date);
				      $billno = $row-> billno;
					  $ret_qty = $row-> ret_qty;
				      $deduct = $row -> deduct_percent;
					  $amount = $row-> refund_amount;
					  $total=$total+$amount;
			$flag=2;		  
		    $pdf->SetFont('','','9');
			$pdf->SetWidths(array(15,20,20,28,17,15,20));
			$pdf->SetAligns(array('L','L','L','L','L','L','L'));
			$pdf->Row(array($sl,$refd_id,$ref_date,$billno,$ret_qty,$deduct,$amount),0);
			$sl++;
		    }
	        $pdf->Ln();	
			$flag=3;  
		    $pdf->SetFont('','B','10');
			$pdf->SetWidths(array(15,25,30,40,25,20));
			$pdf->SetAligns(array('L','L','L','L','L','L'));
			$pdf->Row(array("Total :",$total,'','','',''),0);
	        $pdf->Ln();	  
	   }
	}
	else
	{
	        $pdf->SetFont('','','8');
			$pdf->SetWidths(array(190));
			$pdf->SetAligns(array('C' ));
			$pdf->Row(array("No Data available"),0);
	}

}
if($select==2)
{
$pdf_qry=pg_query($conn,$qry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{   
   	 $flag=1;
	$pdf->SetFont('','B','11');
	$pdf->SetWidths(array(15,35,20,20,20,28,17,15,20));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L'));
	$pdf->Row(array("Sl No.","Product","Batch","Refund ID","Date","Bill No","Ret.Qty"),0);
	
	$sl=1;
    	$flag=2;
	while($rows=pg_fetch_object($pdf_qry))
	{
		          	  $refd_id = $rows -> refund_id;
				  $refund_index = $rows-> refund_index;
				  $ref_date=$rows->refund_date;
				  $ref_date=getdisplaydate($ref_date);
			     	  $billno = $rows -> billno;
				  $ret_qty = $rows-> ret_qty;
			      	  $deduct = $rows -> deduct_percent;
				  $amount = $rows -> refund_amount;

				  $sqlqry_new=" select * from  counter.refund_d where qty_returned>0 and product_index IN(select product_index from parameter.product_m where upper(product_id) LIKE '%".$descpn."%') and refund_index=$refund_index "; 

				  $pdf_qry_new=pg_query($conn,$sqlqry_new);
				  while($rows_new=pg_fetch_object($pdf_qry_new))
				  {
			          	  $product_index = $rows_new -> product_index;
			          	  $product_id	 = $rows_new -> product_id;
			          	  $batch_id = $rows_new -> batch_id;
			          	  $qty_returned = $rows_new -> qty_returned;
			          	  $sr = $rows_new -> sr;


				  if($refund_index)
				  {
					 $product_index=getAfield($conn,"product_index","counter.refund_d","where  refund_index=$refund_index and qty_returned>0");
					  if($product_index) 
					  { $description=getAfield($conn,"description","parameter.product_m","where  product_index='$product_index'");
					   $batch_id=getAfield($conn,"batch_id","counter.refund_d","where refund_index=$refund_index and qty_returned>0");
					 
  
					 }
				  }

				 
	    $pdf->SetFont('','','10');
		$pdf->SetWidths(array(15,35,20,20,20,28,17,15,20));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L'));
		$pdf->Row(array($sl,$description,$batch_id,$refd_id,$ref_date,$billno,$qty_returned),0);
		$sl++;
	}
		
	}
}

else
{
        $pdf->SetFont('','','8');
		$pdf->SetWidths(array(190));
		$pdf->SetAligns(array('C' ));
		$pdf->Row(array("No Data available"),0);
}
}
$pdf->output();

?>
