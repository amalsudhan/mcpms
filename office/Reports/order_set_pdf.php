<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/******************************************************************/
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
		$db_to=getdbdate($date2);
		 $qry=$_SESSION['table_qry'];
$sel_set=$_REQUEST['sel_set'];
/******************************************************************/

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
							$this->SetWidths(array(12,28,50,25,25,25,25));
							$this->SetAligns(array('L','L','L','L','L','L','L','R'));
							$this->Row(array("Sl No.","order_id","compny","Current Order Date","Last Order Date","Reciver Date","Remark"),1);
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
			$conn=dbconnect();
			$date1=$_REQUEST['datep1'];
			$sel_set=$_REQUEST['sel_set'];
			
			if($sel_set=="1"){$sel_set=SET1;}
			if($sel_set=="2"){$sel_set=SET2;}
			if($sel_set=="3"){$sel_set=SET3;}
			if($sel_set=="4"){$sel_set=SET4;}
			if($sel_set=="5"){$sel_set=SET5;}
			
			
			
			
			
			
			
			$date2=$_REQUEST['datep2'];
			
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
			$this->SetAligns(array('C'));
			$this->Row(array($sel_set),0);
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
			$this->Row(array("Purchase Order  Details Of $countr_id From $date1 To $date2"),0);
			else
			$this->Row(array("Purchase Order from $countr_id And Date $date1"),0);
			$this->Ln(5);
			
	$this->SetFont('','B','9');
	$this->SetWidths(array(12,28,50,25,25,25,25));
	$this->SetAligns(array('L','L','L','L','L','L','L','R'));
	$this->Row(array("Sl No.","order_id","compny","Current Order Date","Last Order Date","Reciver Date","Remark"),1);
	
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

if($db_from && $db_to)
{
$qry1="SELECT order_index, order_id, comp_index, comp_id, ord_date, status, 
    	   supplier_index, intend_date,approve_date FROM godown.godown_order_m where
		     DATE(approve_date) between '$db_from' and '$db_to'  order by 
		   order_id asc";
			
		$pdf_qry=pg_query($conn,$qry1);
		$numrows=pg_num_rows($pdf_qry);
		if($numrows)
		{
		//cho"11111";


	//$pdf->SetFont('','B','9');
	//$pdf->SetWidths(array(12,28,50,25,25,25,25));
	//$pdf->SetAligns(array('L','L','L','L','L','L','L','R'));
	//$pdf->Row(array("Sl No.","order_id","compny","Current Order Date","Last Order Date","Reciver Date","Remark"),1);
	
	$sl=1;
	
	while($Rows=pg_fetch_object($pdf_qry))
	{
	
	//echo"-------------------------------------------------";
		$order_id=$Rows->order_id;			
		$order_index=$Rows->order_index;
		 $supplier_index=$Rows->supplier_index;
		//$supplier_index=522;
	 	$ord_date=$Rows->ord_date;
	   	$compny=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_index=$supplier_index");
		 $invoice_index=getAfield($conn,"invoice_index","godown.purchase_invoice_d","where order_index=$order_index");
		 $recive_date=getAfield($conn,"DATE(approve_date)","godown.purchase_invoice_m","where invoice_index=$invoice_index");
	   // $last_ord_intex=getAfield($conn,"order_index","godown.godown_order_m","where supplier_index='$supplier_index'  and order_index<'$order_index' order by order_index desc  limit 1 ");
		$last_ord_date=getAfield($conn,"ord_date","godown.godown_order_m","where order_index in (select order_index from godown.godown_order_m where supplier_index='$supplier_index'  and order_index<'$order_index'  order by order_index desc  limit 1 )");
		 
		//SELECT MAX((order_index)-1)  FROM godown.godown_order_m where supplier_index=493 
		
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(12,28,50,25,25,25,25));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','R'));
		$pdf->Row(array($sl,$order_id,$compny,getdisplaydate($ord_date),getdisplaydate($last_ord_date),getdisplaydate($recive_date),""),1);
		$sl++;
		
		
		
		
		//$pdf->Row(array($sl,$billno,$dis_bill_dat,$bill_time,$total),0);
		//$sl++;
		//$category=1;
	}
	
	}
}
$pdf->output();
?>
