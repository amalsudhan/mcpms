<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/********************************************************/

$counter_index=$_REQUEST['counterid'];
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
    if($counter_index)
     $counter_index_cond="and counter_index=$counter_index"; 
    else $counter_index_cond="and counter_index>0";

$sel_qry="select (counter_quantity-sales_quantity) as neg_qty,stock_godown_m_index,counter_index from
 godown.stock_godown_d where counter_index>0 $counter_index_cond group by (counter_quantity-sales_quantity),counter_index,stock_godown_m_index 
having  (counter_quantity-sales_quantity)<0 ";

$result=pg_query($conn,$sel_qry);


//$rprt_typ=$_SESSION['rprt_typ'];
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
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						
                        $this->SetX(25);
                        $this->SetFont('','B','12');
                        $this->SetWidths(array(10,30,40,25,25));
                        $this->SetAligns(array('C','L','L','C','R'));
                      //  $this->Row(array("Sl","Counter Name","Product","Batch Id","Qty"),1);

                        $this->SetFont('','','12');
						
						
				}
                // $this->SetX(25);
                // $this->SetFont('','B','12');
                // $this->SetWidths(array(10,30,40,25,25));
                // $this->SetAligns(array('C','L','L','C','R'));
                // $this->Row(array("Sl","Counter Name","Product","Batch Id","Qty"),1);

                // $this->SetFont('','','12');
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
			
			
			
			$title_blnz=$_SESSION['title_blnz'];
			$search_value=$_REQUEST['serch_val'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("Community Pharmacy Services"),0); 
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
			$this->Row(array($title_blnz),0);
				
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$sl=1;
$pdf->SetX(25);
$pdf->SetFont('','B','12');
$pdf->SetWidths(array(10,30,40,25,25));
$pdf->SetAligns(array('C','C','C','C','R'));	
$pdf->Row(array("Sl","Counter Name","Product","Batch Id","Qty"),1);
$pdf->SetFont('','','12');

while($Rows=pg_fetch_object($result))
	{
		 $neg_qty=$Rows->neg_qty;
         $stock_godown_m_index=$Rows->stock_godown_m_index;
         $selcounter_index=$Rows->counter_index;

         if($stock_godown_m_index)
         {
                $product_index=getAfield($conn,"product_index","godown.stock_godown_m","where  stock_godown_m_index=$stock_godown_m_index");
                $batch_id=getAfield($conn,"batch_id","godown.stock_godown_m","where  stock_godown_m_index=$stock_godown_m_index");
                $product_name=getAfield($conn,"description","parameter.product_m","where  product_index=$product_index");
                $counter_name=getAfield($conn,"counter_name","parameter.counter_m","where  counter_index=$selcounter_index");
                $pdf->SetFont('','','12');
                $pdf->SetWidths(array(10,30,40,25,25));
                $pdf->SetAligns(array('C','L','L','C','R'));	
                $pdf->SetX(25);
                $pdf->Row(array($sl,$counter_name,$product_name,$batch_id,$neg_qty),1);
                $sl++;

         }

	}


$pdf->output();
?>
