<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$qry=$_SESSION['main_qry']  ;
 
$frm_date=$_SESSION['frm_date']  ;
$to_date=$_SESSION['to_date'] ;
$comp_index=$_SESSION['comp_index'] ;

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
							$this->SetFont('','B','9');
							$this->SetWidths(array(15,25,30,40,25,20));
							$this->SetAligns(array('C','C','C','C','C','C'));
						}
						else if($flag==2)
						{
							$this->SetFont('','','8');
							$this->SetWidths(array(15,25,30,40,25,20));
							$this->SetAligns(array('L','C','C','C','C','C'));
						}
						else if($flag==3)
						{
							$this->SetFont('','B','10');
							$this->SetWidths(array(15,25,30,40,25,20));
							$this->SetAligns(array('L','C','C','C','C','C'));
                        }
						else if($flag==4)
						{
					      $this->SetFont('','B','10');
				          $this->SetWidths(array(180));
				         $this->SetAligns(array('L'));
                         }
							//$this->Row(array("Sl No.","Refund ID","Date","Bill No","Deduct %","Amount"),1);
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
			global $title;
			global $radio;
			$conn=dbconnect();
			//$title=$_SESSION['title'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("PHARMACY MANAGEMENT SYSTEM"),0); 
			$this->SetFont('times','B',9);
			$this->Row(array("Despatched Items Details"),0);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
/*			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
            $this->Row(array("REFUND REPORT"),0); 
*/			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			//$this->Row(array($title),0);
				
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(2);
$pdf->SetLeftMargin(25);
   $qry.=" order by despatch_id";
$pdf_qry=pg_query($conn,$qry);
$numrows=pg_num_rows($pdf_qry);	

if($numrows>0)
{
    $pdf->SetFont('','B','9');
$pdf->SetWidths(array(15,25,25,25,25,20,20,20));
$pdf->SetAligns(array('C','C','C','C','C','C' ,'C','C'));
$pdf->Row(array("Sl No.","Reference No","Product","Batch Id","Expirt Date","Quantity" ,"Amount","Type"),1);
$sl=1;
	while($rows=pg_fetch_object($pdf_qry))
	{
	
				$despatch_id = $rows -> despatch_id;
				$product_index = getAfield($conn,"product_index","godown.despatch_d","where despatch_id='$despatch_id'");
				$product =getAfield($conn,"description","parameter.product_m","where product_index='$product_index'");
				$product_type=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'");
				$batch_id = getAfield($conn,"batch_id","godown.despatch_d","where despatch_id='$despatch_id'");
				$quantity = getAfield($conn,"quantity","godown.despatch_d","where despatch_id='$despatch_id'");
				$dbobdate=$rows -> despatch_date;
				$amount =$rows -> amount;
				$date = getDateIn_DMY($dbobdate);
				
		  
	    $pdf->SetFont('','','8');
	$pdf->SetWidths(array(15,25,25,25,25,20,20,20));
	$pdf->SetAligns(array('C','C','C','C','C','C' ,'C','C'));
		$pdf->Row(array($sl,$despatch_id,$product,$batch_id,$date,$quantity,$amount,$product_type),1);
		$sl++;
	    }
  // $pdf->Ln();	
}

else
{
        $pdf->SetFont('','','8');
		$pdf->SetWidths(array(160));
		$pdf->SetAligns(array('C' ));
		$pdf->Row(array("No Data available"),1);
}

$pdf->output();

?>
