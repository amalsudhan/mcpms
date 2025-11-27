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

$serch_val=$_REQUEST['serch_val'];
$sup_id=$_REQUEST['sup_id'];
 $qry_newprd=$_SESSION['qry_newprd_rprt'];
// $qry_dis=$_SESSION['qry_newprd_rprt'];
 //echo $qry_dis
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
							$this->SetWidths(array(10,60,30,30,20));
							$this->SetAligns(array('L','L','L','L','L'));
	//	$category=1;
		
		//$this->Row(array(SI.NO,Description,Type,Compny),0);
			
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
			
			
			
			//$title_exhast=$_SESSION['title_exhast'];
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
			
			$this->SetAligns(array('C'));
			$this->Row(array(" Distributor Report"),0); 
				
			$this->Ln(5);
			$this->SetWidths(array(10,60,30,30,20,30));
							$this->SetAligns(array('L','L','L','L','L','L'));
		$category=1;
		
		$this->Row(array(Si.no,Description,Type,Compny,Distributor),0);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
		$sl=1;
		if($qry_newprd)
		{
				$pdf_qry=pg_query($conn,$qry_newprd);
				
														
					while($Rows=pg_fetch_object($pdf_qry))
					{
						 $desc = $Rows ->description;
						 $ptype = $Rows ->ptype;
						 $comp_id = $Rows ->comp_id;
						 
						
						$pdf->SetFont('','','9');
						$pdf->SetWidths(array(10,60,30,30,20));
						$pdf->SetAligns(array('L','L','L','L','L'));
						$category=1;
						
						$pdf->Row(array($sl,$desc,$ptype,$comp_id,$serch_val),0);
						$sl++;
						}
		}
		
		else
		{
		//$s1=1;
		//echo "haii";
		$qry_dis=" SELECT sup_id FROM parameter.supplier_m where sup_id not IN
								(select comp_id FROM parameter.company_m ) order by supplier_name";
  
  										
  										$sql_dis=pg_query($conn,$qry_dis);
										$numrows_dis=pg_num_rows($sql_dis);
										
										while($Rows_dis=pg_fetch_object($sql_dis))
										{//echo "haiiii";
											 $sup_id = $Rows_dis ->sup_id;
											 
															$qry_sales="  select description,ptype,comp_id from parameter.product_m where comp_id in 
												(select comp_id from parameter.supplier_d where sup_id='$sup_id') order by comp_id,description";
					
														$sql_pro=pg_query($conn,$qry_sales);
														$numrows=pg_num_rows($sql_pro);
														
														while($Rows1=pg_fetch_object($sql_pro))
														{
														   
															 $desc = $Rows1 ->description;
															 $ptype = $Rows1 ->ptype;
															 $comp_id = $Rows1 ->comp_id;
															 $pdf->SetFont('','','9');
		$pdf->SetWidths(array(10,60,30,30,20));
		$pdf->SetAligns(array('L','L','L','L','L'));
		$category=1;
		
		$pdf->Row(array($sl,$desc,$ptype,$comp_id,$sup_id),0);
		$sl++;
		}
		}
		}
		
		
	
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(165,25));
		$pdf->SetAligns(array('C','R'));
		//$pdf->Row(array("Total",$tot_amnt),0);*/

$pdf->output();
?>
