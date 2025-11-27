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
			$this->SetFont('times','B',9);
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
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('times','B',12);
			$this->Row(array("Consignment details"),0); 
			$this->SetFont('times','B',10);
			$this->Ln();
			$data_head1=array("Sl No.","Consignment No","Company Name","Carrier","Bill No","Packages","Freight","Value","Address","Despatch Date","Received Date","Pay Status");
			$this->SetWidths(array(10,30,30,30,25,15,20,20,40,20,20,20));
			$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
			$this->Row($data_head1); 
			$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
		 }
}					
$pdf=new PDF_MC_Table('L','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$reportQry="SELECT  consignment_no, comp_index,carrier, 
address, city, state, freight, despatch_date, received_date, 
billno, value, packages, topay, state_id
FROM godown.consignment_m order by consignment_no";
$sl=1;

$qry_rslt=pg_query($conn,$reportQry);
if(pg_num_rows($qry_rslt))
{
		while($row=pg_fetch_object($qry_rslt))
		{

				$consignment_no=$row->consignment_no;
				$comp_index=$row->comp_index;
				if($comp_index) $company_name=getAfield($conn,"company_name","parameter.company_m","where comp_index=$comp_index");
				$carrier=$row->carrier;
				$address=$row->address;
				$city=$row->city;
				$state_id=$row->state_id;
				if($state_id)
				$stae=getAfield($conn,"statename","parameter.state_details","where state_id=$state_id");
				else
				$state="";
				//$state=$row->state;
				$address=$address.", \n".$city.", \n".$stae;
				$freight=$row->freight;
				$despatch_date=getdisplaydate($row->despatch_date);
				$received_date=getdisplaydate($row->received_date);
				$billno=$row->billno;
				$value=$row->value;
				$packages=$row->packages;
				$topay=$row->topay;
				if($topay==1)
				$topay_stat="Paid";
				else
				$topay_stat="Not Paid";
				$pdf->SetFont('times','',10);
				$data=array($sl,$consignment_no,$company_name,$carrier,$billno,$packages,$freight,$value,$address,$despatch_date,$received_date,$topay_stat);
				$pdf->Row($data,0);
				
		$sl++;
		}
}
else
{
		$pdf->SetWidths(array(180));
		$pdf->SetAligns(array('C'));
		$pdf->Row(array("Data is not available"),1);
}
$pdf->Ln(3);
$pdf->SetFont('','B','12');
$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(30));
$pdf->Row(array("Prepared By "),0);
$pdf->Ln(5);
$pdf->SetFont('','','12');
$pdf->SetAligns(array('L','L','L'));
$pdf->SetWidths(array(50,50,50));
$pdf->Row(array("Pharmacy Supervisor ","Officer-In-Charge","Supdt.& Secretary"),0);
$pdf->Ln(5);
$pdf->SetAligns(array('L'));
$pdf->SetWidths(array(30));
$pdf->Row(array("Remarks :-"),0);
$pdf->output();
?>
