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
$empqry=$_SESSION['col_qry'];
//print($empqry);
$title=$_SESSION['title'];
$counter=$_SESSION['counter'];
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
/*		function Rowwithbrd($data,$b=0)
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
*/		function Row($data,$b=1)
		{
				//Calculate the height of the row
				$nb=0;
				for($i=0;$i<count($data);$i++)
						$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
				$h=5*$nb;
				//Issue a page break first if needed
				$this->CheckPageBreak($h);
				
               //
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
						if($flag==1 || $flag==3 || $flag==5)
						{
							$this->SetAligns(array('L'));
							$this->SetWidths(array(180));
						}
						else if($flag==2 || $flag==4)
						{
						 $this->SetAligns(array('C','C','C','C','C','C'));
						 $this->SetWidths(array(20,30,40,30,30,30));
						 }
						else if($flag==6)
						{
						    $this->SetFont('','B','10');
						    $this->SetAligns(array('C','C','C','C','C','C'));
							$this->SetWidths(array(20,30,40,30,30,30));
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
			$conn=dbconnect();
			$title_cnd=$_SESSION['title_issue_raw'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(5);
			$this->Ln(3);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));			//$this->Row(array($title_cnd),0);
			$this->Row(array($title),0);
			$this->Ln(5);
		 
		   
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');                         
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(5);	
$pdf->SetLeftMargin(17);
$empqry.="group by  cdate order by cdate";
$pdf_qry=pg_query($conn,$empqry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	
	//$pdf->Row(array("Sl No.","Counter","Date","Shift1","Shift2","Shift3","Total"),1);
	
		while($row=pg_fetch_object($pdf_qry))
		{
                $c_date=$row->cdate;
				$t_shift1=$t_shift2=$t_shift3=$t_total=0;
				$sl=1;
				if($counter)
				{	
				  $cqry="select * from  accounts.daily_collection_d where counter_index=$counter and cdate='$c_date'";
				  $co_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$counter'");
				  $pdf->SetFont('','B','10');
				  $pdf->SetWidths(array(180));
				  $pdf->SetAligns(array('L'));
				  $pdf->Row (array("Counter : ".$co_name),0);
				}
				else
				{
				  $cqry="select * from  accounts.daily_collection_d where cdate='$c_date'"; 
				}  
				$c_date=getdisplaydate($c_date);
				$pdf->SetFont('','B','10');
				$flag=1;
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
				$pdf->Row (array("Collection Report on ".$c_date),0);
				$pdf->SetFont('','','9');
				$pdf->SetWidths(array(180));
               $pdf->SetAligns(array('L'));
              $pdf->Row(array("------------------------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
				
/*			    $pdf->SetWidths(array(20,30,40,30,30,30));
	          $pdf->SetAligns(array('R','L','C','C','C','C'));
				$pdf->Row(array("Sl No.","Counter","[7AM to 1PM]"," [1PM to 7PM]","[7PM to 7AM]","Total"),0);
*/				$pdf->Row(array("Sl No.                 Counter                    [7AM to 1PM]            [1PM to 7PM]             [7PM to 7AM]         [9PM to 4AM]         Total"),0);
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("------------------------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $flag=2;
			    $pdf->SetWidths(array(10,45,8,45,15,37,10));
	            $pdf->SetAligns(array('C','C','C','C','C','C'));
				 $pdfqry=pg_query($conn,$cqry);
			    while($rows=pg_fetch_object($pdfqry))
		        {
					$c_id=$rows->counter_id;
					$shft1=$rows->shift1;
					$shft2=$rows->shift2;
					$shft3=$rows->shift3;
					$shft4=$rows->shift4;
					$total=$shft1+$shft2+$shft3+$shft4;
					$t_shift1=$t_shift1+$shft1;
					$t_shift2=$t_shift2+$shft2;
					$t_shift3=$t_shift3+$shft3;
					$t_shift4=$t_shift4+$shft4;
					$t_total=$t_total+$total;
				     //$pdf->Row(array($sl,                     $c_id,                                    $shft1,                                     $shft2 ,                           $shft3,                           $total),0);
					$data=array($sl,$c_id,$shft1,$shft2,$shft3,$shft4,$total);
					$pdf->Row($data,0);	
	   
		         $sl++;
		        }
				 $flag=3;
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("------------------------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
			    $flag=4;
				$pdf->SetWidths(array(10,45,8,45,15,37,35));
	            $pdf->SetAligns(array('C','C','C','C','C','C'));
				
				//$pdf->Row(array("Sl No.                      Counter                                    Shift1                                     Shift2                            Shift3                           Total"),0);
                $pdf->Row(array('','',$t_shift1,$t_shift2,$t_shift3,$t_shift4,$t_total),0);
				$flag=5;
				$pdf->SetWidths(array(180));
                $pdf->SetAligns(array('L'));
                $pdf->Row(array("------------------------------------------------------------------------------------------------------------------------------------------------------------------------"),0); 
	           $g_total=$g_total+$t_total;
			   $g_shift1=$g_shift1+$t_shift1;
			   $g_shift2=$g_shift2+$t_shift2;
			   $g_shift3=$g_shift3+$t_shift3;
			   $g_shift4=$g_shift4+$t_shift4;
		       $pdf->Ln(3);
	}
	$flag=6;
	$pdf->Ln(3);
	$pdf->SetFont('','B','10');
	$pdf->SetWidths(array(10,45,8,45,15,37,35));
	$pdf->SetAligns(array('C','C','C','C','C','C'));
    $pdf->Row(array('',"Grant Total",$g_shift1,$g_shift2,$g_shift3,$g_shift4,$g_total),0);
}
else
{
        $pdf->SetFont('','','8');
		$pdf->SetWidths(array(180));
		$pdf->SetAligns(array('C' ));
		
		$pdf->Row(array("No Data available"),1);
}
$pdf->output();

?>
