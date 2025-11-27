<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$empqry=$_SESSION['int_qry'];
//echo $empqry;
	/*$dob  =$_SESSION['sdob'];
	$name=$_SESSION['sname'];
	$address =$_SESSION['saddress'];
	$basicpay =$_SESSION['sbasicpay'];
	$design =$_SESSION['sdesign'];
	$doj =$_SESSION['sdoj'];
	$qualif  = $_SESSION['squalif'];
	$empselect =$_SESSION['sempselect'];
	$addselect =$_SESSION['saddselect'];
	$basicselect =$_SESSION['sbasicselect'];
	$dobsel=$_SESSION['sdobsel'];
	$dojsel=$_SESSION['sdojsel'];
	$basic2=$_SESSION['sbasic2'];
	$dob2 =$_SESSION['sdob2'];
	$doj2 =$_SESSION['sdoj2'];*/
	
	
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
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							$this->SetFont('','B','9');
							$this->SetWidths(array(13,20,45,40,20,20,15));
							$this->SetAligns(array('L','C','L','L','C','C','C'));
							$this->Row(array("Sl No.","Intend ID","Description","Manufacture","Batch","Expiry Date","Quantity"),1);
							$this->SetFont('','','8');
							$this->SetAligns(array('L','C','L','L','L','C','L'));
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
			//$this->WriteHTML(utf8_decode($heading));  
			global $title;
			global $radio;
			$conn=dbconnect();
			$title=$_SESSION['title'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("PHARMACY MANAGEMENT SYSTEM"),0); 
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0);
/*			$this->SetFont('','B','9');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180)); 
			$this->Row(array("INTEND REPORT"),0); 
*/			$this->Ln(3);
			$this->SetFont('','B','10');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			$this->Row(array($title),0);
				
			$this->Ln(5);
			$this->Ln();
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(20);		
//$pdf->Ln(2);	
$pdf_qry=pg_query($conn,$empqry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('','B','9');
	$pdf->SetWidths(array(13,20,45,40,20,20,15));
	$pdf->SetAligns(array('C','C','C','C','C','C','C'));
	$pdf->Row(array("Sl No.","Intend ID","Description","Manufacture","Batch","Expiry Date","Quantity"),1);
	
	$sl=1;
	while($rows=pg_fetch_object($pdf_qry))
	{
		          $int_id = $rows -> intend_id;
				  $pro_index=$rows->product_index;
				  $com_id=getAfield($conn,"comp_id","parameter.product_m","where product_index='$pro_index'");
				  $com_name=getAfield($conn,"company_name","parameter.company_m","where comp_id='$com_id'");
			      $p_id = $rows -> product_id;
			      $batch_id = $rows -> batch_id;
			      $pro_name=getAfield($conn,"description","parameter.product_m","where product_id='$p_id'");
			      $pro_type=getAfield($conn,"ptype","parameter.product_m","where product_id='$p_id'");
				  $exp = $rows -> expiry_date;
				  $exp=getdisplaydate($exp);
				  $qty = $rows -> quantity;		
			      $mfr = $com_name;			
	    $pdf->SetFont('','','8');
		$pdf->SetWidths(array(13,20,45,40,20,20,15));
		$pdf->SetAligns(array('L','C','L','L','L','C','L'));
		
		$pdf->Row(array($sl,$int_id, $pro_type." ".$pro_name,$mfr,$batch_id,$exp,$qty),1);
		$sl++;
		$category=1;
	
	}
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
