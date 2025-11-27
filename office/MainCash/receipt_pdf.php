<?php
if(!isset($_SESSION)) session_start();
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
 $reportQry=$_SESSION['rcp_qry'];
 $rtype=$_SESSION['rtype'];
//print($reportQry);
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
							$this->SetAligns(array('L'));
							$this->SetWidths(array(180));
						}
						else if($flag==2)
						{
						$this->SetAligns(array('L','L','L','L','L','R'));
						$this->SetWidths(array(20,30,30,35,35,20));
            			
						 }
						else if($flag==3)
						{
						    $this->SetAligns(array('L'));
							$this->SetWidths(array(180));
						}
						else if($flag==4)
						{
						$this->SetAligns(array('L','L','L','L','L','R'));
						$this->SetWidths(array(20,30,30,35,35,20));
						 }
						else if($flag==5)
						{
						    $this->SetAligns(array('L'));
							$this->SetWidths(array(180));
						}
						
						else if($flag==6)
						{
						//$this->SetAligns(array('L','L','L','L','L','R'));
						//$this->SetWidths(array(20,30,30,35,35,20));
						$this->SetWidths(array(20,30,30,90));
            	        $this->SetAligns(array('L','L','L','R'));
						 }
						 
						else if($flag==8)
						{
						 	$this->SetFont('times','B','10');
							$this->SetAligns(array('L','L','L','L','L','R'));
						$this->SetWidths(array(20,30,30,35,35,20));

						 }
						else if($flag==7)
						{
						    $this->SetAligns(array('L'));
							$this->SetWidths(array(180));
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
			$main_title=$_SESSION['title'];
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
			 
			$this->Ln();
			$this->SetAligns(array('L'));
			$this->SetFont('times','B',10);
			$this->Row(array($main_title),0);
			$this->Ln(5);
		
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
//$pdf->Ln(5);
$pdf->SetLeftMargin(25);
$reportQry.="group by  rdate order by rdate";
//echo $reportQry;
$qry_rslt=pg_query($conn,$reportQry);
if(pg_num_rows($qry_rslt))
{
     //$pdf->SetFont('','B','9');
		while($row=pg_fetch_object($qry_rslt))
		{
                $total=0;
				$sl=1;
			    $r_date=$row->rdate;
				if($rtype)
				{	
				  $rqry="select * from  accounts.daily_receipt_d where rtype='$rtype' and rdate='$r_date'";
				}
				else
				{
				  $rqry="select * from  accounts.daily_receipt_d where rdate='$r_date'"; 
				}  
				$r_date=getdisplaydate($r_date);
				$flag=1;
				$pdf->SetFont('','B','10');
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
				$pdf->Row (array("Receipt details on ".$r_date),0);
				$pdf->SetFont('','','9');
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("----------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $flag=2;
				$pdf->SetWidths(array(20,30,30,35,35,20));
            	$pdf->SetAligns(array('L','L','L','L','L','R'));
	            $pdf->Row(array("Sl No.","Type","Head","Particulars","Remarks","Amount"),0);
				$flag=3;
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("----------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $flag=4;
			   $pdf->SetWidths(array(20,30,30,35,35,20));
            	$pdf->SetAligns(array('L','L','L','L','L','R'));
				 $pdfqry=pg_query($conn,$rqry);
			    while($rows=pg_fetch_object($pdfqry))
		        {
					$scheme_id=$rows->scheme_id;
					if($scheme_id)
					$cname=getAfield($conn,"cname","parameter.lp_customer_m","where customer_index='$scheme_id'");
					else
					$cname='';
					 $type=$rows->rtype;
					 $chk_type=$rows->status;
					 $status=$type."-".$chk_type;
					$amount=$rows->amount;
					$remarks=$rows->remarks;
					$partic=$rows->particulars;
				    $total=$total+$amount;
	        	$pdf->SetWidths(array(20,30,30,35,35,20));
            	$pdf->SetAligns(array('L','L','L','L','L','R'));
				$data=array($sl,$status,$cname,$partic,$remarks,$amount);
				$pdf->Row($data,0);
				$sl++;
		       }
			   $flag=5;
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("----------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $flag=6;
			    $pdf->SetWidths(array(20,30,30,90));
            	$pdf->SetAligns(array('L','L','L','R'));
				$data=array('','','Total',$total);
				$pdf->Row($data,0);
				$flag=7;
			    $pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("----------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $g_total=$g_total+$total;
				$pdf->Ln(5);
		}
	 $flag=8;	
	$pdf->SetFont('times','B','10');
	$pdf->SetWidths(array(20,30,30,35,35,20));
    $pdf->SetAligns(array('L','L','L','L','L','R'));
	$data=array('','','Grant Total',$g_total);
	$pdf->Row($data,0);
	/*$pdf->Ln(3);
	$pdf->SetFont('times','B','10');
	$pdf->SetWidths(array(20,40,40,30));
	$pdf->SetAligns(array('R','R','R','R'));
    $pdf->Row(array('',"Grant Total",$g_total,'',''),0);*/
}
else
{
		$pdf->SetWidths(array(180));
		$pdf->SetAligns(array('C'));
		$pdf->Row(array("No Data available"),1);
}
$pdf->output();
?>
