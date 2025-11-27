<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$issue_index=$_REQUEST['issue_index'];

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
						if($category==1)
						{
								$this->SetWidths(array(15,40,25,20,15,33,17,20,25));
								$this->SetAligns(array('L','L','L','L','L','L','L','L','L'));
								$this->Row(array("SL No.","Product","Type","Mfgr","Rack","Batch No.","Expiry","SR","Iss.Qty"));
								$this->SetAligns(array('L','L','L','L','L','L','L','L','L'));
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
			// Position at 1.5 cm from bottom
			$this->SetY(-15);
			// Arial italic 8
			$this->SetFont('Arial','I',11);
			// Page number
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Cell(0,10,'Date :'.$curnt_date,0,0,'R');
		}
		function Header()
		{
			$data_head1=array($title);
			$this->SetWidths(array(180));
			$this->SetFont('times','',17);
			$this->SetAligns(array('C'));
			//$this->Row(array("HDS Paying Counter"),0); 
			//$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			
			$this->SetFont('times','',11);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(7);
$qry=pg_query($conn,"SELECT issue_id, issue_date, counter_index,
						   corder_id
					  		FROM godown.counter_issue_m where issue_index='$issue_index'");
if($row=pg_fetch_object($qry))
{
		$issue_id=$row->issue_id;
		$issue_date=getdisplaydate($row->issue_date);
		$counter_index=$row->counter_index;
		if($counter_index)
		$Counter_name=getAfield($conn,"counter_name","parameter.counter_m","where counter_index='$counter_index'");
		else
		$Counter_name="";
		$corder_id=$row->corder_id;
}
$pdf->SetWidths(array(30,15,50,30,15,50));
$pdf->SetAligns(array('L','C','L','L','C','L'));
$pdf->Row(array("Issue ID",":",$issue_id,"Issue Date",":",$issue_date),0);
$pdf->Row(array("Counter Name",":",$Counter_name,"Order No",":",$corder_id),0);
$pdf->SetWidths(array(180));
$pdf->SetAligns(array('C'));
$pdf->SetFont('times','BU',12);
$pdf->Ln(15);
$pdf->Row(array("Product Details"),0);
$pdf->Ln();
$pdf->SetFont('times','B',10);
$data=array("SL No.","Product","Type","Mfgr","Rack","Batch No.","Expiry","SR","Iss.Qty");
// $pdf->SetWidths(array(15,40,15,30,15,33,17,20,25));
$pdf->SetWidths(array(15,40,25,20,15,33,17,20,25));
$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L'));
$pdf->Row($data);
$pdf->Ln(5);
$qry=pg_query($conn,"SELECT    
							product_index , 
							case when product_index is not null then  (select description from parameter.product_m as a where a.product_index=godown.counter_issue_d.product_index) end as product,
							case when product_index is not null then  (select ptype from parameter.product_m as a where a.product_index=godown.counter_issue_d.product_index) end as ptype,
							case when product_index is not null then  (select comp_id from parameter.product_m as a where a.product_index=godown.counter_issue_d.product_index) end as comp_id,
						   batch_id, expiry_date, sr, qty_issued
					  		FROM godown.counter_issue_d where issue_index='$issue_index' order by comp_id,product asc");
while($row=pg_fetch_object($qry))
{
		$pdf->SetFont('times','',10);
		$category=1;
		$pdf->SetWidths(array(15,40,25,20,15,33,17,20,25));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L'));
		$sl++;
		$product_index=$row->product_index;
		$product=$row->product;
		$ptype=$row->ptype;
		$comp_id=$row->comp_id;
		$rack=getAfield($conn,"rack_name","parameter.rack_details","where comp_id='$comp_id' and counter_index='1'");
		$batch_id=$row->batch_id;
		$expiry_date1=getdisplaydate($row->expiry_date);
		$exp_date1=explode('/',$expiry_date1);
		$expiry_date=$exp_date1[1].'/'.$exp_date1[2];
		$sr=$row->sr;
		$qty_issued=$row->qty_issued;
		$data=array($sl,$product,$ptype,$comp_id,$rack,$batch_id,$expiry_date,$sr,$qty_issued);
		$pdf->Row($data);
		$pdf->Ln(5);
}
$pdf->Row(array(),1);
$pdf->output();
?>
