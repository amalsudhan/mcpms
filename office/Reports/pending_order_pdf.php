<?php
if(!isset($_SESSION)) session_start();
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

$date1=$_REQUEST['datep1'];
if($date1)
		$db_from=getdbdate($date1);
$date2=$_REQUEST['datep2'];
if($date2)
		$db_from=getdbdate($date2);
$qry=$_SESSION['table_qry'];
$countr_indx=$_REQUEST['counter'];
/********************************************************/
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
							$this->SetFont('','','10');
		$this->SetWidths(array(25,45));
		$this->SetAligns(array('L','L'));
							//$this->SetAligns(array('L','L','L','L','L','R'));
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
			global $db_from;
			global $db_to;
			$conn=dbconnect();
			$date1=$_REQUEST['datep1'];
				$db_from=getdbdate($date1);			
				$date2=$_REQUEST['datep2'];
				$db_to=getdbdate($date2);		
			
			$data_head1=array($title);
			$countr_indx=$_REQUEST['counter'];
			if($countr_indx)
			$countr_id=getAfield($conn,"counter_id","parameter.counter_m","where counter_index=$countr_indx");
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
			if($date1 && $date2)
			$this->Row(array(" pending Orders   From $date1 To $date2"),0);
			else
			$this->Row(array(" pending Orders   From $date1 To $date2"),0);
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
//$date1='2017-11-11';
if($date1)
{
//echo $date2=$_REQUEST['datep2'];
				//echo $db_to=getdbdate($date2);		

$qry=" select distinct(comp_id),comp_index  from parameter.supplier_d where sup_index is not null and 
			comp_id in (select distinct(comp_id) from parameter.reorder_level as a where reorder_level>0) order by comp_id";

$pdf_qry=pg_query($conn,$qry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('','B','12');
	$pdf->SetWidths(array(25,45));
	$pdf->SetAligns(array('L','L'));
	$pdf->Row(array("Sl No.","Compny"),0);
	
	
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		//$sup_index=$Rows->sup_index;
		
		$comp_index=$Rows->comp_index;
		//echo "<br>company_index".$comp_index;	
		$comp_id=$Rows->comp_id;
		//echo "<br>company_index".$comp_index;

		 $order_index=getAfield($conn,"order_index","godown.godown_order_m ","where supplier_index  in(select sup_index  from parameter.supplier_d where comp_index='$comp_index') 
		 														and  autopo_status=1  and  DATE(created) between '$db_from'  and '$db_to' " );
				
	//echo "<br>comp_id------".$comp_id."*************" .$comp_index."*************" .$order_index."************<br> <br>*" ;

				
		//$order_index=getAfield($conn,"order_index","godown.godown_order_m ","where supplier_index='$sup_index' and  autopo_status=1  and  DATE(created) between '$db_from'  and '$db_to' " );

		//echo $r="select  order_index from godown.godown_order_m  where supplier_index='$sup_index' and  autopo_status=1  and  DATE(created) between '$db_from'  and '$db_to' ";
		
//echo "haiiii";
		if(!$order_index)
		{
		//echo "innnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnn";
		$pdf->SetFont('','','10');
		$pdf->SetWidths(array(25,45));
		$pdf->SetAligns(array('L','L'));
		$pdf->Row(array($sl,$comp_id,),0);
		$sl++;
		$category=1;
		}
		
		
	}
	
	}
}
$pdf->output();
?>
