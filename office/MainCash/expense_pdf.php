<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/******************************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}

$reportQry=$_SESSION['exp_qry'];
$etype=$_SESSION['ctype'];
//print($reportQry);
/******************************************************************/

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
						 $this->SetAligns(array('C','C','C','C','C'));
						 $this->SetWidths(array(20,30,40,30,40));
						 }
						else if($flag==3)
						{
						    $this->SetAligns(array('L'));
							$this->SetWidths(array(180));
						}
						else if($flag==4 || $flag=6)
						{
						 $this->SetAligns(array('C','C','C','C','C'));
						 $this->SetWidths(array(20,30,40,30,40));
						 }
				    	else if($flag==8)
						{
						 $this->SetFont('','B','9');
						 $this->SetAligns(array('C','C','L','C','C'));
						 $this->SetWidths(array(20,40,40,30,30));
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
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(5);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));			//$this->Row(array($title_cnd),0);
			$this->Row(array($main_title),0);
            $this->Ln();
            $this->Ln();

/*			$this->SetFont('','B','10');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			$this->Row(array($main_title),0);
*/			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln();

$pdf->SetLeftMargin(20);
$reportQry.="group by  edate order by edate";
$qry_rslt=pg_query($conn,$reportQry);
if(pg_num_rows($qry_rslt))
{
     /*$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(13,20,45,40,25));
	$pdf->SetAligns(array('C','C','C','C','C'));*/
	//$pdf->Row(array("Sl No.","Reference No","Type","Amount","Person"),1);
		while($row=pg_fetch_object($qry_rslt))
		{
                $e_date=$row->edate;
				$total=0;
				$sl=1;
				if($etype)
				{	
				  $eqry="select * from  accounts.daily_expense_d where etype='$etype' and edate='$e_date'";
				}
				else
				{
				  $eqry="select * from  accounts.daily_expense_d where edate='$e_date'"; 
				}  
				$e_date=getdisplaydate($e_date);
				$flag=1;
				$pdf->SetFont('','B','9');
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
				$pdf->Row (array("Expense Details on ".$e_date),0);
				$pdf->SetFont('','','9');
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("------------------------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $flag=2; 
			    $pdf->SetWidths(array(20,30,40,30,40));
	            $pdf->SetAligns(array('C','C','C','C','C'));
				$pdf->Row(array("Sl No.","Reference No","Type","Amount","Person"),0);
				$flag=3; 
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("------------------------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $flag=4; 
			    $pdf->SetWidths(array(20,30,40,30,40));
	            $pdf->SetAligns(array('C','C','C','C','C'));
				 $pdfqry=pg_query($conn,$eqry);
			    while($rows=pg_fetch_object($pdfqry))
		        {
					$ref_no=$rows->refno;
					$type=$rows->etype;
					$amount=$rows->amount;
					$person=$rows->person;
				    $total=$total+$amount;
				$pdf->SetFont('','','8');
	        	$pdf->SetWidths(array(20,30,40,30,40));
		        $pdf->SetAligns(array('C','C','C','C','C'));
				$data=array($sl,$ref_no,$type,$amount,$person);
				$pdf->Row($data,0);
				$sl++;
				
				}
				$flag=3; 
				$pdf->SetFont('','','9');
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("------------------------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $flag=6;
			    $pdf->SetWidths(array(20,30,40,30,40));
		        $pdf->SetAligns(array('C','C','C','C','C'));
				$data=array('','','Total',$total,'');
				$pdf->Row($data,0);
				$flag=3;
			    $pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("------------------------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $g_total=$g_total+$total;
				$pdf->Ln(5);
	
		}
	$flag=8;	
	$pdf->Ln(3);
	$pdf->SetFont('times','B','10');
	 $pdf->SetWidths(array(20,30,40,30,40));
	$pdf->SetAligns(array('C','C','C','C','C'));
	$data=array('','','GRAND TOTAL :',$g_total,'');
	$pdf->Row($data,0);
	/*$pdf->SetWidths(array(20,40,40,30,30));
	$pdf->SetAligns(array('C','R','R','C','C'));
    $pdf->Row(array('',"GRAND TOTAL : ",$g_total,'',''),0);*/
}
else
{
		$pdf->SetWidths(array(180));
		$pdf->SetAligns(array('C'));
		$pdf->Row(array("No Data available"),1);
}
$pdf->output();
?>
