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

 $db_from=$_REQUEST['datep1'];
 $db_to=$_REQUEST['datep2'];
//if($date1)
		//$db_from=getdbdate($date1);
//$date2=$_REQUEST['datep2'];
//if($date2)
//$db_from=getdbdate($date2);
 $qry_bad=$_SESSION['qry_expire_stc'];
$counter_sel=$_SESSION['counter_sel'];
$counter_sel=1;
//echo $qry_bad;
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
						$this->MultiCell($w,3,$data[$i],0,$a);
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
							$this->SetWidths(array(15,55,15,25,25,25,20));
							$this->SetAligns(array('L','L','L','L','L','L','R'));
							$this->Row(array("Sl No.","Product Name","Type","Batch Id","Exp Date","Company Id","Qty"),0);
							$this->SetFont('','','8');
							$this->SetAligns(array('L','L','L','L','L','L','R'));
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
			
			
			
			$title_exp=$_SESSION['title_expire'];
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
			$this->SetAligns(array('L'));
			
			
			$this->Row(array("Nearing Expiry ".$title_exp),0);
				
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
if($db_from)
{
$pdf_qry=pg_query($conn,$qry_bad);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(15,55,15,25,25,25,20));
	$pdf->SetAligns(array('L','L','L','L','L','L','R'));
	$pdf->Row(array("Sl No.","Product Name","Type","Batch Id","Exp Date","Company Id","Qty"),0);
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		
		$stock_godown_m_index=$Rows->stock_godown_m_index;
		$batch_id=$Rows->batch_id;
		$sel_price=$Rows->sel_price;
		$product_index=$Rows->product_index;
		$sql=pg_query($conn,"select description,ptype,comp_id from  parameter.product_m where product_index=$product_index order by description asc");
		$row=pg_fetch_object($sql);
		$description=$row->description;
		$ptype=$row->ptype;
		$mfgr=$row->comp_id;
		
		//$description=getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
		//$ptype=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
		//$mfgr=getAfield($conn,"comp_id","parameter.product_m","where product_index='$product_index'");
		
		$expiry_date=$Rows->expiry_date;
		$dis_exp=getdisplayexpiry($expiry_date);
		/*$year=substr($dis_exp,6,4);
		$month=substr($dis_exp,3,2);
		$disp=$month."/".$year;*/
		if($counter_sel==1)
		$quantity=$Rows->quantity;
		else
		{
		$quantity=getAfield($conn,"counter_quantity-sales_quantity","godown.stock_godown_d","where 
					   stock_godown_m_index='$stock_godown_m_index' and  counter_index=$counter_sel ");
	    }
		if($quantity<0)
		$quantity=0;
		$qntity_sum=$qntity_sum+$quantity;
		$pdf->SetFont('','','8');
		$pdf->SetWidths(array(15,55,15,25,25,25,20));
		$pdf->SetAligns(array('L','L','L','L','L','L','R'));
		$category=1;
		$pdf->Row(array($sl,$description,$ptype,$batch_id,$dis_exp,$mfgr,$quantity,),0);
		$sl++;
		
	}
	
		$pdf->SetFont('','B','10');
		$pdf->SetWidths(array(150,20));
		$pdf->SetAligns(array('C','R'));
		$pdf->Row(array("Total",$qntity_sum),0);
	
	}
}
$pdf->output();
?>
