<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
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
			//$this->WriteHTML(utf8_decode($heading));  
			$this->SetWidths(array(180));
			$this->SetFont('times','B',12);
			$this->SetAligns(array('C'));
			$this->Row(array("Govt.Medical College Hospital"),0); 
			$this->Ln(3);
			$this->SetFont('times','BIU',12);
			$this->Row(array("Collection details"),0); 
			$this->SetFont('times','',8);
			$this->Ln();
			//$data_head1=array("Sl No.","Date","Counter","Shift1","Shift2","Shift3");
			$data_head1=array("Counter","[7am-1pm]","[1pm-7pm]","[7pm-7am]","[9am-4pm]","Total");
			$this->SetWidths(array(40,25,25,25,25,40));
			$this->SetAligns(array(C,C,C,C,C,C));
			$this->Row($data_head1); 
			$this->SetAligns(array(R,L,L,L,R,R));
		 }
}					
$pdf=new PDF_MC_Table('p','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$collection_date=$_REQUEST['collection_date'];
if($collection_date)
		$db_from=getdbdate($collection_date);

/*$reportQry="SELECT collection_index,cdate,counter_id, 
shift1,shift2,shift3
FROM accounts.daily_collection_d  where  cdate='$collection_date'";
*/

//$reportQry="SELECT collection_index,cdate,counter_index,counter_id,shift1,shift2,shift3,user_id,userid,created,updateflg,shift4 FROM accounts.daily_collection_d where cdate='$collection_date'";
$reportQry="SELECT counter_index,counter_id,shift1,shift2,shift3,shift4 FROM accounts.daily_collection_d where cdate='$db_from'";
//echo $reportQry;
$sl=1;



$qry_rslt=pg_query($conn,$reportQry);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{


				//$collection_index=$row->collection_index;
				//$cdate=$row->cdate;
				$counter_index=$row->counter_index;
				$counter_id=$row->counter_id;
				$shift1=$row->shift1;
				$shift2=$row->shift2;
				$shift3=$row->shift3;
				$shift4=$row->shift4;
				
				//$sum=getAfield($conn,"sum(shift1)","accounts.daily_collection_d ","where counter_index='$counter_index' and cdate='$db_from";
						  
				 $tot="SELECT sum(shift1+shift2+shift3+shift4) as total  from accounts.daily_collection_d  where counter_index='$counter_index'and cdate='$db_from'";
				$tot_result=pg_query($conn,$tot);
				$rowresult1=pg_fetch_object($tot_result);
				$sum=$rowresult1->total;
				//echo $sum;
				
				  
				
				
				$data=array($counter_id,$shift1,$shift2,$shift3,$shift4,$sum);
				$pdf->Row($data,1);
				
		$sl++;
		}
		$shift1_tot="SELECT sum(shift1) as tots1  from accounts.daily_collection_d  where cdate='$db_from'";
				$tot_shift1=pg_query($conn,$shift1_tot);
				$tot_shift11=pg_fetch_object($tot_shift1);
				 $sum_shift1=$tot_shift11->tots1;
				 
		 $shift2_tot2="SELECT sum(shift2) as tots2  from accounts.daily_collection_d  where cdate='$db_from'";
				$tot_shift2=pg_query($conn,$shift2_tot2);
				$tot_shift22=pg_fetch_object($tot_shift2);
				 $sum_shift2=$tot_shift22->tots2;
				
		$shift3_tot3="SELECT sum(shift3) as tots3  from accounts.daily_collection_d  where cdate='$db_from'";
				$tot_shift3=pg_query($conn,$shift3_tot3);
				$tot_shift33=pg_fetch_object($tot_shift3);
				 $sum_shift3=$tot_shift33->tots3;
				 
		 $shift4_tot4="SELECT sum(shift4) as tots4  from accounts.daily_collection_d  where cdate='$db_from'";
				$tot_shift4=pg_query($conn,$shift4_tot4);
				$tot_shift44=pg_fetch_object($tot_shift4);
				 $sum_shift4=$tot_shift44->tots4;
				
				$sum_total=$sum_shift1+$sum_shift2+$sum_shift3+$sum_shift4;
				
		$datas1=array("Shift total",$sum_shift1,$sum_shift2,$sum_shift3,$sum_shift4,$sum_total);
		$pdf->Row($datas1,1);
}

else
{
		$pdf->SetWidths(array(280));
		$pdf->SetAligns(array('C'));
		$pdf->Row(array("Data is not available"),1);
}
$pdf->output();
?>
