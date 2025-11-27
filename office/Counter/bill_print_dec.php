<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn= dbconnect();
$billindex=$_REQUEST['billid'];
$mrp_tot_both=0;
//echo "hii".$billno;
$patient=getAfield($conn,"patient","counter.sales_m ","where bill_index=$billindex" );
$doctor=getAfield($conn,"doctor","counter.sales_m ","where bill_index=$billindex" );
$billno=getAfield($conn,"billno","counter.sales_m ","where bill_index=$billindex" );
$date=date("d-m-Y");
$time=date("h:i:sa"); 
$billdt=$date." ".$time;

class PDF extends FPDF
	{  
		var $widths;
		var $aligns;
		var $lMargin;
	
		function setColNames($cols)
		{
			$this->colnames=$cols;
		}
	
		function paintColNames($header)
		{
			//Colors, line width and bold font
			$this->SetFillColor(255,255,255);
			$this->SetLineWidth(0.1);
			$this->SetDrawColor(0,0,0);
			$this->SetX(18);
			$this->SetFont('Times','B','6');
			//Header
			for($i=0;$i<count($header);$i++)
			{
			$this->Cell($this->widths[$i],10,$header[$i],1,0,$this->aligns[$i],1);
			//$this->MultiCell($this->widths[$i],7,$header[$i],1,0,'C',1);
			}
			$this->Ln();
		}
	
		function printMiddle($str)
		{
			$w=$this->GetStringWidth($str);
			//$this->SetX($this->midvidth);
			$this->SetX(($this->w-$w)/2);
			$this->Cell($w,7,$str,1,0,'C',0);
			$this->Ln(1);
		}
		
		function Header()//Page header
		{
			$date=date("d-m-Y");
			$time=date("h:i:sa"); 
			$billdt=$date." ".$time;
			global $patient;
			global $doctor;
			global $billno;
			global $toatl_amt;
			global $save_rupees;
			$this->SetFillColor(214,214,171);
			$this->SetTextColor(0,0,0);
			//$this->Cell(180,8,'',0,1,'C');
			$this->SetFont('Times','B',8);
			$this->Cell(174,22,'',0,1,'C');
			$this->SetFont('Times','','6');
			$this->Cell(25,4,'',0,0,'L');
			$this->Cell(40,4,$billdt,0,0,'L');
			$this->Cell(35,4,'',0,0,'L');
			$this->Cell(65,4,$patient,0,1,'L');
			$this->Cell(25,4,'',0,0,'L');
			$this->Cell(40,4,$billno,0,0,'L');
			$this->Cell(35,4,'',0,0,'L');
			$this->Cell(65,4,$doctor,0,1,'L');
			$this->Cell(174,4,'',0,1,'L');
			//$this->Cell(174,45,'',1,1,'C');
			/*$this->Cell(114,50,'You Have Saved Rs.'.$save_rupees,0,0,'C');
			$this->Cell(35,50,'',0,0,'C');
			$this->SetFont('Times','B','6');
			$this->Cell(65,50,$toatl_amt,0,1,'C');*/

		}
		
		function BasicTable($header,$data)
		{
			$this->Cell(40,7,$col,1);$this->Cell(40,7,$col,1); $this->Cell(40,7,$col,1);$this->Cell(40,7,$col,1);
			$this->Ln();
			$this->Cell(40,6,$col,1);$this->Cell(40,7,$col,1);$this->Cell(40,7,$col,1);$this->Cell(40,7,$col,1);
			$this->Ln();
		}
	
		function SetMargins($left,$top,$right=-1)
		{
			//Set left, top and right margins
			$this->lMargin=$left;
			$this->tMargin=$top;
			if($right==-1)
			$right=$left;
			$this->rMargin=$right;
		} 
		 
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
			$h=4.8*$nb;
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
			//If the height h would cause an overflow, add a new page immediately
			if($this->GetY()+$h>$this->PageBreakTrigger)
			$this->AddPage($this->CurOrientation);
		}
		
		function Footer()
		{
			/*global $toatl_amt;
			global $save_rupees;
			//Position at 1 cm from bottom
			$this->SetY(-15);
			//Arial italic 8
			$this->SetFont('Times','B',8);
			//Page number
			$this->Cell(114,5,'You Have Saved Rs.'.$save_rupees,0,0,'C');
			$this->Cell(35,5,'',0,0,'C');
			$this->SetFont('Times','B','6');
			$this->Cell(65,5,$toatl_amt,0,1,'C');*/
		}
	function customRow($arr,$lineh=4)
	{  
	
	   $this->CheckPageBreak($h);
	   $this->SetX(($this->w-$this->totwidth)/2);
	   $maxh=$this->setUpArrayAndGetHeight($arr,$lineh);
	   for($i=0;$i<count($arr);$i++)
	   {
		  $basex=$this->GetX();
		  $basey=$this->GetY();
		  $totw=$this->widths[$i];
		  $a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
		  $this->Rect($basex,$basey,$totw,$maxh);
		  if(!is_array($arr[$i]))  /////if upper array is only atring.
		  {
				$this->Rect($basex,$basey,$totw,$maxh);
				//Print the text
				$this->MultiCell($totw,$lineh,$arr[$i],0,$a);
				//Put the position to the right of the cell
				$this->SetXY($basex+$totw,$basey);
		  }	
		  else if(!is_array($arr[$i][0])) //////if it is a plain array.
		  {
				$this->Rect($basex,$basey,$totw,$maxh);
				//Print the text
				$this->MultiCell($totw,$lineh,$arr[$i][0],0,$a);
				//Put the position to the right of the cell
				$this->SetXY($basex+$totw,$basey);
		  }
		  else
		  {
			$currx=$basex;
			$curry=$basey;
			for($j=0;$j<count($arr[$i]);$j++)
			{
			  ///if horizondal array
			  if(is_array($arr[$i][$j][0]))
			  {
	
				 for($k=0;$k<count($arr[$i][$j]);$k++)
				 {
				 	global $rotated;
				   if($j==(count($arr[$i])-1))
					$drawh=$maxh-($curry-$basey);
					else
					$drawh=$arr[$i][$j]['h'];
					$this->Rect($currx,$curry,$arr[$i][$j][$k][1],$drawh);
					if($rotated==0)
					{
						//Print the text
						$this->MultiCell($arr[$i][$j][$k][1],$lineh,$arr[$i][$j][$k][0],0,$a);
						//Put the position to the right of the cell
						$currx=$currx+$arr[$i][$j][$k][1];
						$this->SetXY($currx,$curry);

					}
					else if ($rotated==1)//to rotate the text
					{
						$this->Rotate(90,$currx,$curry+$drawh);
						$this->SetXY($currx,$curry+$drawh);
						$this->MultiCell($drawh,$lineh,$arr[$i][$j][$k][0],0,'L');
						$this->Rotate(0);
						//Put the position to the right of the cell
						$currx=$currx+$arr[$i][$j][$k][1];
						$this->SetXY($currx+$totw,$curry);
					}
				 }
				 $currx=$basex;
				 $curry=$curry+$arr[$i][$j]['h'];
				 $this->SetXY($currx,$curry);
			  }
			  else  //if  vertical array only.....
			  {
					if($j==(count($arr[$i])-1))
					$drawh=$maxh-($curry-$basey);
					else
					$drawh=$arr[$i][$j]['h'];
						
					$this->Rect($currx,$curry,$totw,$drawh);
					//Print the text
					$this->MultiCell($totw,$lineh,$arr[$i][$j][0],0,$a);
					//Put the position to the right of the cell
					$curry=$curry+$arr[$i][$j]['h'];						
					$this->SetXY($currx,$curry);
			  }
			}//end for
		  }//end else
		  $this->SetXY(($basex+$totw),$basey);
	   }
	   $this->SetY($basey+$maxh);
	}
	
	function setUpArrayAndGetHeight(&$arr,$heightperline)
	{  
		$maxh=0;
		for($i=0;$i<count($arr);$i++)///for all columns in the column row do loop
		{
			if(!is_array($arr[$i]))  /////if the array value is not an array and if its only a string
			{
				$nl=$this->NbLines($this->widths[$i],$arr[$i]);
				$calc_h=$nl*$heightperline;
			}	
			else if(!is_array($arr[$i][0])) //////if it is only an one dimensional array.
			{
				$nl=$this->NbLines($this->widths[$i],$arr[$i][0]);
				$calc_h=$nl*$heightperline;
			}
			else ////if its a mutidimensional array having spans.
			{
				$toth=0;
				for($j=0;$j<count($arr[$i]);$j++) ///for all the arrays in the specified array.
				{
					///if horizondal array
					if(is_array($arr[$i][$j][0]))
					{
						$maxsub=0;
						for($k=0;$k<count($arr[$i][$j]);$k++) ////for all the horizontal array find the max height possible and set it as the horizontal array height.
						{
							$n2=$this->NbLines($arr[$i][$j][$k][1],$arr[$i][$j][$k][0]);
							$hsubh=$n2*$heightperline;
							$maxsub=max($hsubh,$maxsub);
						}
						$arr[$i][$j]['h']=$maxsub;
						$toth+=$maxsub; ///add the height  to total height for this spanned row.
					}
					else  //if  vertical array.....
					{
						$nl=$this->NbLines($this->widths[$i],$arr[$i][$j][0]);
						$subh=$nl*$heightperline;
						$arr[$i][$j]['h']=$subh;
						$toth+=$subh;
					}
				}//end for
				$calc_h=$toth;
			}//end else
			$maxh=max($maxh,$calc_h);///set maximum
		}
		return $maxh;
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
		$this->x=$this->lMargin;
		if(is_string($h))
		$this->y+=$this->lasth;
		else
		$this->y+=$h;
	}
	}
//$pdf=new PDF('P','mm','A4');
$pdf=new PDF('P','mm',array(210,105));
$pdf->Open();
$pdf->SetMargins(7.5,6,5);
$pdf->AliasNbPages();
$pdf->AddPage();

$sql_bill="select product_index,batch_id,amount,mrp,quantity,created from counter.sales_d where bill_index=$billindex order by oid asc";
	$sl=1;
	$qury_row=pg_query($conn,$sql_bill);
		while($row=pg_fetch_object($qury_row))
			{
					$product_index=$row->product_index;
					$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
					$comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");
					$batch_id=$row->batch_id;
					$amount=$row->amount;
					$rate=$row->mrp; /////////////////////////mrp in table represents selling price
					$quantity=$row->quantity;
					$quantity=(int)$quantity;
					$create_dt=$row->created;
					$sel_rate=($amount/$quantity);
					$Stock_godown_index=getAfield($conn,"stock_godown_m_index","godown.stock_godown_m","where product_index = $product_index and batch_id = '$batch_id' and sel_price = '$rate' " );	
					$expiry_date=getAfield($conn,"expiry_date","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp=getAfield($conn,"mrp","godown.stock_godown_m","where stock_godown_m_index = $Stock_godown_index " );
					$mrp_tot_each=$quantity*$mrp;
					$mrp_tot_both+=$mrp_tot_each;
					$month = date("m",strtotime($expiry_date));
					$year = date("y",strtotime($expiry_date)); 
					$Exp_month =$month."-".$year; 
					//$data = array("$quantity","$description","$comp_id","$Exp_month","$batch_id","$mrp","$rate","$amount");
					//$dat_width = array(15,50,30,20,20,15,15,20);
					//$dat_align = array("L","L","L","L","L","C","C","C");
					//$pdf->SetWidths($dat_width);
					//$pdf->SetAligns($dat_align);
					//$pdf->Row($data); 
					$pdf->SetFont('Times','','6');
					//$pdf->Cell(174,1,'',0,1,'R',0,'');
					$pdf->Cell(8.5,4.8,$quantity,0,0,'C',0,'');
					$pdf->Cell(67,4.8,$description,0,0,'L',0,'');
					$pdf->Cell(15,4.8,$comp_id,0,0,'C',0,'');
					$pdf->Cell(14,4.8,$Exp_month,0,0,'C',0,'');
					$pdf->Cell(20,4.8,$batch_id,0,0,'L',0,'');
					$pdf->Cell(16,4.8,$mrp,0,0,'C',0,'');
					$pdf->Cell(14,4.8,$rate,0,0,'C',0,'');
					$pdf->Cell(18,4.8,$amount,0,1,'C',0,'');
				}
				$toatl_amt=getAfield($conn,"total","counter.sales_m","where bill_index='$billindex'");
				$save_rupees=($mrp_tot_both-$toatl_amt);
				$pdf->Cell(114,5,'You Have Saved Rs.'.$save_rupees,0,0,'C',0,'');
				$pdf->Cell(34,5,'',0,0,'L',0,'');
				$pdf->SetFont('Times','B','6');
				$pdf->Cell(30,5,$toatl_amt,0,1,'C',0,'');
				
				//$pdf->Cell(174,85,'',0,1,'C',0,'');
				
$pdf->output();

?>
