<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$order_indx=$_REQUEST['ord_index'];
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
		function Row($data,$b=0)
		{
				//Calculate the height of the row
				$nb=0;
				for($i=0;$i<count($data);$i++)
						$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
				$h=7*$nb;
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
			global $title;
			global $radio;
			
			$data_head1=array($title);
			
			$this->SetWidths(array(180));
			$this->SetFont('times','B',16);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0);
			$this->SetFont('times','B',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
            $today.=date(" H:i:s A");
            $this->Row(array("Printed on ".$today),0);

 
			$this->Ln(1);
			$this->SetWidths(array(50,50,50));
		    $this->SetAligns(array('L','L','L'));
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
//$pdf->Ln(3);
$pdf->SetFont('','','11');
$pdf->SetAligns(array('C'));
$pdf->SetWidths(array(180));
$pdf->Row(array("Purchase Indent"),0);
//$pdf->Line(10, 30, 220-20, 30);
$pdf->SetAligns(array('R','L','L','R','L'));
$pdf->SetWidths(array(25,30,80,30,20));
//$pdf->Ln(1);
$order_id=getAfield($conn,"order_id","godown.godown_order_m","where order_index=$order_indx");
$autopo_status=getAfield($conn,"autopo_status","godown.godown_order_m","where order_index=$order_indx");

$date=getAfield($conn,"intend_date","godown.godown_order_m","where order_index=$order_indx");

$date_indent= new DateTime($date);
$date_indent->modify('-40 days');
$prevdate=$date_indent->format('Y-m-d');

$pdf->SetFont('','','9');
$dis_date=getdisplaydate($date);
if($autopo_status==1)
{
$pdf->Row(array("Order Id :",$order_id,"(computer generated automatic purchase order)","Indent Date :",$dis_date),0);
/*$pdf->SetAligns(array('R'));
$pdf->SetWidths(array(100));
$pdf->Row(array("  (computer generated automatic purchase order)"),0);*/
}
else
{
$pdf->Row(array("Order Id :",$order_id,"Indent Date :",$dis_date),0);
}


$pdf->SetFont('','','11');
$pdf->SetAligns(array('R','L'));
$pdf->SetWidths(array(25,100));
$supplier_index=getAfield($conn,"supplier_index","godown.godown_order_m","where order_index=$order_indx");

$rec_date=getAfield($conn,"rec_date","godown.purchase_invoice_m","where order_index=$order_indx");

$sup_id=getAfield($conn,"sup_id","parameter.supplier_m","where sup_index=$supplier_index");

$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$supplier_index");
$pdf->Row(array("Supplier :",$supplier_name),0);
$pdf->SetFont('','B','9');
$pdf->SetWidths(array(8,60,17,15,30,20,20,15,15));
$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L'));

$pdf->Row(array("Sl","Descrption","Quantity","Tstock","Invoice No","Invoice Date","Rce Date","LP Qty","Sales"),0);
$sql_product="select * from godown.godown_order_d where order_index='$order_indx' order by order_dep_index";
$sl=1;
$pdf->SetFont('','','9');
$qury_row=pg_query($conn,$sql_product);
$num_rows=pg_num_rows($qury_row);
while($row=pg_fetch_object($qury_row))
{
		
		$product_index=$row->product_index;
		$description=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
		$type=getAfield($conn,"ptype","parameter.product_m","where product_index=$product_index");
		if($type=='0')
		$type="    ";
		if($type=='')
		$type="    ";
		/*$saleqry="select sum(sales_quantity) as sales from godown.stock_godown_d where stock_godown_m_index in(select stock_godown_m_index from godown.stock_godown_m where 
					product_index=$product_index)";*/
		  $saleqry="SELECT  sum(quantity) as sales
			  FROM counter.sales_d where product_index=$product_index and created between '$prevdate' and 
			  '$date' ";
		$qury_row1=pg_query($conn,$saleqry);
		while($rows=pg_fetch_object($qury_row1))
		{
		$sales=$rows->sales;
		$sales=floor($sales);
		}
		$quantity=$row->quantity;
		$stock1=$row->stock;
		//$pack=$row->pack;
		// $invoice_indx=get_invoice($supplier_index,$product_index);
		//$pack=getAfield($conn,"pack","godown.purchase_invoice_d","where product_index=$product_index and invoice_index=$invoice_indx");
		$cstock=$row->counter_stock;
		$air_stock=get_air_stock($product_index);
		if($air_stock<0)
		$air_stock=0;
		$stock=$stock1+$air_stock+$cstock;
		$invoiceno=$row->invoiceno;
		//echo "<br>jjj".$invoiceno;
		$rec_date=getAfield($conn,"rec_date","godown.purchase_invoice_m","where invoiceno='$invoiceno'");
		$rec_date=getdisplaydate($rec_date);
		//echo "haiii".$rec_date;
		$invoice_date=$row->invoice_date;
		$dis_inv_dat=getdisplaydate($invoice_date);
		$lp_qty=$row->lp_qty;
		//$lp_qty1=$row->lp_qty;
		//$lp_qty=$lp_qty1*$pack;
		$pdf->SetFont('','','7');
		$pdf->SetWidths(array(8,60,17,15,30,20,20,15,15));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L'));


		$pdf->Row(array($sl,$type."     ".$description,$quantity,$stock,$invoiceno,$dis_inv_dat,$rec_date,$lp_qty,$sales),0);
		
		
		if(($sl%28)==0 && $num_rows==$sl)
		{
			$pdf->Ln(3);
			$pdf->SetFont('','B','11');
			$pdf->SetAligns(array('L'));
			$pdf->SetWidths(array(180));
			$pdf->Row(array("Prepared By : ".$employ_name),0);
			$pdf->Ln(10);
			$pdf->SetFont('','','11');
			$pdf->SetAligns(array('L','L','L'));
			$pdf->SetWidths(array(50,50,50));
			$pdf->Row(array("Pharmacy Supervisor ","Officer-In-Charge","Supdt.& Secretary"),0);
			
			$botttom=1;
		
		}
		else if(($sl%28)==0)
		{
		$pdf->AddPage();
		$pdf->Ln(5);
		$botttom=1;
		}
		
		
		else
		{
		$botttom=0;
		}
		$sl++;
		
}

if($botttom !=1)
{//echo "inn";
//echo $botttom;

			$pdf->Ln(3);
			$pdf->SetFont('','B','11');
			$pdf->SetAligns(array('L'));
			$pdf->SetWidths(array(180));
			$pdf->Row(array("Prepared By : ".$employ_name),0);
			$pdf->Ln(10);
			$pdf->SetFont('','','11');
			$pdf->SetAligns(array('L','L','L'));
			$pdf->SetWidths(array(50,50,50));
			$pdf->Row(array("Pharmacy Supervisor ","Officer-In-Charge","Supdt.& Secretary"),0);
			
}
$pdf->output();
?>
