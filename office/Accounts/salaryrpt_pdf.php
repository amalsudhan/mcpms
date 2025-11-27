<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$reportQry=$_SESSION['sal_sql'];
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
{
		 $employ_name=$Rows->employeename;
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
			global $employ_name;
			$this->SetY(-20);
			$this->SetFont('Arial','I',8);
			$this->Cell(0,10,'Prepared by :'.$employ_name,0,0,'L');
			// Position at 1.5 cm from bottom
			$this->SetY(-15);
			// Arial italic 8
			$this->SetFont('Arial','I',8);
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Cell(0,10,'Date :'.$curnt_date,0,0,'R');
		}
		function Header()
		{
			//$this->WriteHTML(utf8_decode($heading));  
			$this->SetWidths(array(180));
			//$title=$_SESSION['title'];
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS PAYING COUNTER"),0); 
			$this->SetFont('times','',9);
			$this->Row(array("Medical College, Trivandrum"),0); 
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetAligns(array('C'));
			$this->SetFont('times','B',10);
			$this->Row(array("SALARY  DETAILS"),0); 
			$this->SetFont('times','B',8);
			$this->Ln();
/*			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
*/			//$this->Row(array($title),0);
				
			$this->Ln(5);
			$this->SetLeftMargin(15);
			$data_head1=array("Sl No.","Employee ID","Employee Name","Pay Date","Basic","PF","ESI","Advance","Deductions","Other Deductions","OT","Allowance","Leave","Salary");
			$this->SetWidths(array(12,15,25,17,10,10,13,13,13,13,8,12,10,18));
			$this->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C'));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L','R'));
			
		 }
}					
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(15);
$pdf->SetFont('times','',7);
$sl=1;
$qry_rslt=pg_query($conn,$reportQry);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{

				$emp_id=$row->emp_id;
				$emp_index=$row->emp_index;
			    $emp_name=getAfield($conn,"emp_name","parameter.employee_m","where emp_index=$emp_index");
				$paydate=$row->paydate;
				$paydate=getdisplaydate($paydate);
				$basic=$row->basic;
				$pf=$row->pf;
				$esi=$row->esi;
				$advance=$row->advance;
				$other_deduction=$row->other_deduction;
				$overtime=$row->overtime;
				$leave=$row->leave;
				$tot_leav=$tot_leav+$leave;
				$deduction=$row->deduction;
				$allowances=$row->allowances;
				$salary=$row->salary;
				$tot_sal=$tot_sal + $salary;
				$data=array($sl,$emp_id,$emp_name,$paydate,$basic,$pf,$esi,$advance,$deduction,$other_deduction,$overtime,$allowances,$leave,$salary);
				$pdf->Row($data,1);
				
		$sl++;
		}
		$pdf->SetFont('','B','8');
		$pdf->SetWidths(array(161,10,18));
		$pdf->SetAligns(array('C','R','R'));
		$pdf->Row(array("Total  ",$tot_leav,$tot_sal),1);
		/*$pdf->SetWidths(array(171,18));
		$pdf->SetAligns(array('C','R'));
		$pdf->Row(array("Total Salary",$tot_sal),1);*/
}
else
{
		$pdf->SetWidths(array(180));
		$pdf->SetAligns(array('C'));
		$pdf->Row(array("Data is not available"),1);
}

$pdf->SetWidths(array(170));
$pdf->Ln(30);
$pdf->SetAligns(array('R'));
$pdf->Row(array("Office Supdt"." /"." Officer in Charge"),0);
$pdf->Row(array("(for Secretary, HDS)"),0);
$pdf->output();
?>
