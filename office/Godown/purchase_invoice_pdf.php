<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$invoice_index=$_REQUEST['invoice_index'];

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
						if($category==1)
						{
								$this->SetWidths(array(15,50,20,30,20,20,20,20));
								$this->SetAligns(array('C','C','C','C','C','C','C','C'));
								$this->Row(array("SL No.","Product","Type","Mfgr","Batch No.","Expiry","SR","Issued Qty"));
								$this->SetAligns(array('R','L','L','L','L','L','R','R'));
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
			$this->SetFont('Arial','I',8);
			// Page number
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Cell(0,10,'Date :'.$curnt_date,0,0,'R');
		}
		function Header()
		{
			$data_head1=array($title);
			$this->SetWidths(array(180));
			$this->SetFont('times','B',9);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Services"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->SetFont('times','',8);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln();
$qry=pg_query($conn,"SELECT  invoiceno, invoice_date, 
								   lrno, despatchedby, amount, sup_index, supplier, rec_date, 
								   adj_amount, remarks, taxon FROM godown.purchase_invoice_m where 
								    invoice_index='$invoice_index'");
if($row=pg_fetch_object($qry))
{
		$invoiceno=$row->invoiceno;
		$invoice_date=getdisplaydate($row->invoice_date);
		$lrno=$row->lrno;
		$despatchedby=$row->despatchedby;
		$amount=$row->amount;
		$sup_index=$row->sup_index;
		$supplier=$row->supplier;
		$rec_date=getdisplaydate($row->rec_date);
		$adj_amount=$row->adj_amount;
		$remarks=$row->remarks;
		$taxon=$row->taxon;
		
		
}
$pdf->SetWidths(array(30,10,30,30,10,30));
$pdf->SetAligns(array('L','C','L','L','C','L'));
$pdf->Row(array("Invoice No.",":",$invoiceno,"Invoice Date",":",$invoice_date),0);
$pdf->Row(array("Supplier",":",$supplier,"Received Date",":",$rec_date),0);
//$pdf->Row(array("Supplier",":",$supplier,"Received Date",":",$rec_date),0);
$pdf->SetWidths(array(180));
$pdf->SetAligns(array('C'));
$pdf->SetFont('times','BU',9);
$pdf->Ln(15);
$pdf->Row(array("Product Details"),0);
$pdf->Ln();
$pdf->SetFont('times','B',9);
$data=array("SL No.","Product","Type","Mfgr","Batch No.","Expiry","SR","Issued Qty");
$pdf->SetWidths(array(15,50,20,30,20,20,20,20));
$pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
$pdf->Row($data);
$qry=pg_query($conn,"SELECT    
							product_index , 
							case when product_index is not null then  (select description from parameter.product_m as a where a.product_index=godown.counter_issue_d.product_index) end as product,
							case when product_index is not null then  (select ptype from parameter.product_m as a where a.product_index=godown.counter_issue_d.product_index) end as ptype,
							case when product_index is not null then  (select comp_id from parameter.product_m as a where a.product_index=godown.counter_issue_d.product_index) end as comp_id,
						   batch_id, expiry_date, sr, qty_issued
					  		FROM godown.counter_issue_d where issue_index='$issue_index'");
while($row=pg_fetch_object($qry))
{
		$pdf->SetFont('times','',8);
		$category=1;
		$pdf->SetWidths(array(15,50,20,30,20,20,20,20));
		$pdf->SetAligns(array('R','L','L','L','L','L','R','R'));
		$sl++;
		$product_index=$row->product_index;
		$product=$row->product;
		$ptype=$row->ptype;
		$comp_id=$row->comp_id;
		$batch_id=$row->batch_id;
		$expiry_date=getdisplaydate($row->expiry_date);
		$sr=$row->sr;
		$qty_issued=$row->qty_issued;
		$data=array($sl,$product,$ptype,$comp_id,$batch_id,$expiry_date,$sr,$qty_issued);
		$pdf->Row($data);
		
}
$pdf->output();
?>
