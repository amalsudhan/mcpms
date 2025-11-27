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

$c_index=pg_query($conn,"select counter_index from parameter.counter_m where counter_index!=1 order by counter_name asc");
while($cot=pg_fetch_object($c_index))
{
   $countarr1=$cot->counter_index;
   array_push($countarr,$countarr1);
}
for($i=0;$i<count($countarr);$i++)
{
   $s=$i+1;
   $totalprofit=0;
   $totalamount=0;
   
	$sql="select product_index,batch_id,mrp,bill_index from counter.sales_d 
	where bill_index IN( select bill_index  from  counter.sales_m
	where  bill_date>='$sdate' and bill_date<='$edate'  and  counter_index='$countarr[$i]')";
		  
	if($sup_index && $comp_index=="")
	{
	   $sql.="AND product_index IN(SELECT product_index FROM  parameter.product_m WHERE  comp_id 
		      IN (SELECT   comp_id  FROM parameter.supplier_d WHERE sup_id='$sup_index'))";
	}
	if(!$sup_index && $comp_index)
	{
	   $sql.="AND product_index IN(SELECT product_index FROM  parameter.product_m WHERE  comp_id 
		      IN (SELECT   comp_id  FROM parameter.supplier_d WHERE comp_id ='$comp_index'))";
	}
	else if($comp_index && $sup_index)
	{
	 	$sql.="AND product_index IN(SELECT product_index FROM  parameter.product_m WHERE  comp_id 
		      IN (SELECT   comp_id  FROM parameter.supplier_d WHERE sup_id='$sup_index' and comp_id ='$comp_index'))";
	}

	// echo $sql;
/****************************************************************************************************/
 	  
	$result=pg_query($conn,$sql);
	if($result)
	{
		while($rows=pg_fetch_object($result))
		{
			$pindex=$rows->product_index;				  
			$bill_index=$rows->bill_index;
			$batchid=trim($rows->batch_id);
			$sr1=$rows->mrp;
				  
			$sql1= "select * from godown.purchase_invoice_d where product_index='$pindex' and batch_id='$batchid' order by invoice_index   desc limit 1";
			$result1=pg_query($conn,$sql1);
			while($rows=pg_fetch_object($result1))
			{		
				$cgst=$rows->cgst;
				$ugst=$rows->ugst;
				$igst=$rows->igst;
				$sgst=$rows->sgst;
				$total_gst=$cgst+$ugst+$igst+$sgst;				

				$cr1=$rows->cr;
				$pack=$rows->pack;
				$cr=$cr1/$pack;
				$cr=round(($cr),2);	
			}	
			$sr=($sr1+($sr1*($total_gst/100)));
			$sr=round(($sr),2);
			$qut_sql=pg_query($conn,"select sum(quantity) as qunty from counter.sales_d where product_index='$pindex'
			and batch_id='$batchid' and bill_index='$bill_index'");
			$qty=pg_fetch_object($qut_sql);
			$qunty=$qty->qunty;
		        
			/*$sq="select cr from godown.stock_godown_m where product_index='$pindex' and batch_id='$batchid' and sel_price='$sr'";					                  
			$sql_cr=pg_query($conn,$sq);
			if($sql_cr)
			{
			$cr_row=pg_fetch_object($sql_cr);
			$cr=$cr_row->cr;*/
						 
			$amount=$cr*$qunty;
			$profit=($sr-$cr)*$qunty;


			$totalprofit=round($totalprofit+$profit,2);
			$totalamount=round($totalamount+$amount,2);
			//$cr=$cr1/$pack;
			// } 
      }//while($rows=pg_fetch_object($result))
   }//if($result)
	  
	$counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$countarr[$i]' order by counter_name asc");

	$pdf->SetFont('','','8');
	$pdf->SetWidths(array(10,30,30,30));
	$pdf->SetAligns(array('L','L','L','R'));
	$pdf->Row(array($s,$counter_name, $totalamount,$totalprofit),1);
	$grand_totalprofit=round($totalprofit+$grand_totalprofit,2);
	$grand_totalamount=round($totalamount+$grand_totalamount,2);
}//for loop

$pdf->SetFont('','B','8');
$pdf->SetWidths(array(70,30));
$pdf->SetAligns(array('R','R'));
$pdf->Row(array("Total Profit Amount",$grand_totalprofit),0);
$pdf->output();
?>
