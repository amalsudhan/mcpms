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
//$pdf->Row(array("Sl No.","Item name","Type","Chemical name","Mfgr","Batch","Expiry","C.Rate","Quantity","Price Revision","Group","Cost"),1);
$serch_val=$_REQUEST['serch_val'];
$qry_newprd=$_SESSION['qry_newprd_rprt'];
//$head="Sl No.,Item name,Type,Chemical name,Mfgr,Batch,Expiry,C.Rate,Quantity,Price Revision,Group,Cost";
$head="Sl.No";
$width='10';
$aligns='L';
$item=$_REQUEST['item']; 
if($item==1)
{
$head=$head.",Item name";
$width=$width.",30";
$aligns=$aligns.",L";
}
$type=$_REQUEST['type'];
if($type==2)
{
$head=$head.",Type";
$width=$width.",20";
$aligns=$aligns.",L";
}
$chem=$_REQUEST['chem'];
if($chem==3)
{
$head=$head.",Chemical Name";
$width=$width.",30";
$aligns=$aligns.",L";
}
$mfgr=$_REQUEST['mfgr'];
if($mfgr==4)
{
$head=$head.",Company";
$width=$width.",30";
$aligns=$aligns.",L";
}
$batch=$_REQUEST['batch'];
if($batch==5)
{
$head=$head.",Batch Id";
$width=$width.",30";
$aligns=$aligns.",L";
}
$expi=$_REQUEST['expi'];
if($expi==6)
{
$head=$head.",Expiry";
$width=$width.",30";
$aligns=$aligns.",L";

}
$cr=$_REQUEST['cr'];
if($cr==7)
{
$head=$head.",C.Rate";
$width=$width.",30";
$aligns=$aligns.",L";
}
$qty=$_REQUEST['qty'];
if($qty==8)
{
$head=$head.",Quantity";
$width=$width.",30";
$aligns=$aligns.",L";
}
$price=$_REQUEST['price'];
if($price==9)
{
$head=$head.",Price Revision";
$width=$width.",30";
$aligns=$aligns.",L";
}
$group=$_REQUEST['group'];
if($group==11)
{
$head=$head.",Group";
$width=$width.",30";
$aligns=$aligns.",L";
}
$costtype=$_REQUEST['cost'];
if($costtype==10)
{
$head=$head.",Cost";
$width=$width.",30";
$aligns=$aligns.",R";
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
				$head="Sl.No";
				$width='10';
				$aligns='L';
				$item=$_REQUEST['item']; 
				if($item==1)
				{
				$head=$head.",Item name";
				$width=$width.",30";
				$aligns=$aligns.",L";
				}
				$type=$_REQUEST['type'];
				if($type==2)
				{
				$head=$head.",Type";
				$width=$width.",20";
				$aligns=$aligns.",L";
				}
				$chem=$_REQUEST['chem'];
				if($chem==3)
				{
				$head=$head.",Chemical Name";
				$width=$width.",30";
				$aligns=$aligns.",L";
				}
				$mfgr=$_REQUEST['mfgr'];
				if($mfgr==4)
				{
				$head=$head.",Company";
				$width=$width.",30";
				$aligns=$aligns.",L";
				}
				$batch=$_REQUEST['batch'];
				if($batch==5)
				{
				$head=$head.",Batch Id";
				$width=$width.",30";
				$aligns=$aligns.",L";
				}
				$expi=$_REQUEST['expi'];
				if($expi==6)
				{
				$head=$head.",Expiry";
				$width=$width.",30";
				$aligns=$aligns.",L";
				
				}
				$cr=$_REQUEST['cr'];
				if($cr==7)
				{
				$head=$head.",C.Rate";
				$width=$width.",30";
				$aligns=$aligns.",L";
				}
				$qty=$_REQUEST['qty'];
				if($qty==8)
				{
				$head=$head.",Quantity";
				$width=$width.",30";
				$aligns=$aligns.",L";
				}
				$price=$_REQUEST['price'];
				if($price==9)
				{
				$head=$head.",Price Revision";
				$width=$width.",30";
				$aligns=$aligns.",L";
				}
				$group=$_REQUEST['group'];
				if($group==11)
				{
				$head=$head.",Group";
				$width=$width.",30";
				$aligns=$aligns.",L";
				}
				$costtype=$_REQUEST['cost'];
				if($costtype==10)
				{
				$head=$head.",Cost";
				$width=$width.",30";
				$aligns=$aligns.",R";
				}
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							$this->SetFont('','B','9');
							//$this->SetWidths(array(10,25,30,30,15,15,10,10,10,10,10,15));
							//$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
							//$this->Row(array("Sl No.","Item name","Type","Chemical name","Mfgr","Batch","Expiry","C.Rate","Quantity","Price Revision","Group","Cost"),1);
							$this->SetWidths(array($width));
							$this->SetAligns(array($aligns));
							$this->Row(array($head),1);
							$this->SetFont('','','8');
							//$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','R'));
							$this->SetAligns(array($aligns),1);
							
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
			
			
			
			$title_exhast=$_SESSION['title_exhast'];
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
			
			$this->Row(array($title_exhast),0);
				
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('L','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf_qry=pg_query($conn,$qry_newprd);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{

	$pdf->SetFont('','B','9');
	//$pdf->SetWidths(array(10,25,30,30,15,15,10,10,10,10,10,15));
	//$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L'));
	//print($head);
	//$pdf->SetWidths(array($width));
	//$pdf->SetAligns(array($aligns));
	//$pdf->Row(array($head),1);
	
	
	$fields=explode(",",$head);
	//$y = 25;//$pdf->GetY();
		foreach($fields as $head_list)
		{
		//$x = $pdf->GetX();
		//$pdf->MultiCell(20,5,$head_list,1,1,'L');
		$pdf->cell(25, 25, "$head_list\n", 1, 0,'L');
		//$pdf->SetXY($x + 20,25 );
		
		}
		//$pdf->cell(1, 25, "$head_list\n", 1, 1,'L');
		$pdf->cell(1, 25, '', 0, 1,'L');
		//$pdf->MultiCell(20,5,'',0,1,'L');
	//$pdf->Row(array("Sl No.","Item name","Type","Chemical name","Mfgr","Batch","Expiry","C.Rate","Quantity","Price Revision","Group","Cost"),1);
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		$batch_id=$Rows->batch_id;
		$product_index=$Rows->product_index;
		$expiry_date=$Rows->expiry_date;
		$dis_exp=getdisplaydate($expiry_date);
		$rate=$Rows->rate;
		$qty_received=$Rows->qty_received;
		$xreceipt_dep_index=$Rows->xreceipt_dep_index;
		$xreceipt_index=$Rows->xreceipt_index;
		$groupnew=getAfield($conn,"ptype","godown.exgodown_receipt_m","where xreceipt_index=$xreceipt_index");
		$pricerevision=getAfield($conn,"pricerevision","godown.stock_godown_m","where product_index='$product_index'");
		//if($qty && $cr)
		//{
		$cost=$rate * $qty_received;
		//}
		//else
		//$cost='';
		$tot_amnt=$tot_amnt+$cost;
		$qry_new = pg_query($conn, "select description,ptype,chemical_name,comp_id from parameter.product_m where product_index=$product_index");
		if($row = pg_fetch_object($qry_new)) 
		 $desc = $row ->description;
		 $ptype = $row ->ptype;
			$chemical_name = $row ->chemical_name;
			 $comp_id = $row ->comp_id;
					
		$pdf->SetFont('','','8');
		//$pdf->SetWidths(array(10,25,30,30,15,15,10,10,10,10,10,15));

			//$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','R'));
			$pdf->SetWidths(array($width));
			$pdf->SetAligns(array($aligns));
	
		$category=1;
		/*if($item==1) $des_name=$desc; else $des_name=''; 
		if($type==2) $type_new=$ptype; else $type_new='';
		if($chem==3) $chemical=$chemical_name; else $chemical='';
		if($mfgr==4) $mfgr_new=$comp_id; else $mfgr_new='';
		if($expi==6) $expi_new=$dis_exp; else $expi_new='';
		if($batch==5) $batch_new=$batch_id; else $batch_new='';
		if($cr==7) $cr_new=$rate; else $cr_new='';
		if($qty==8) $qty_new=$qty_received; else $qty_new='';
		if($price==9) $price_new=$pricerevision; else $price_new='';
		if($group==11) $group_new=$group; else $group_new='';
		if($costtype==10) 
		{
		$cost_new=$cost; 
		$tot_amnt_new=$tot_amnt;
		}
		else 
		{
		$cost_new='';
		$tot_amnt_new='';
		}*/
		$relst=$sl;
		if($item==1) $relst=$relst.",".$desc;
		if($type==2) $relst=$relst.",".$ptype;
		if($chem==3) $relst=$relst.",".$chemical_name;
		if($mfgr==4) $relst=$relst.",".$comp_id;
		if($batch==5) $relst=$relst.",".$batch_id;
		if($expi==6) $relst=$relst.",".$dis_exp;
		if($cr==7) $relst=$relst.",".$rate;
		if($qty==8) $relst=$relst.",".$qty_received;
		if($price==9) $relst=$relst.",".$pricerevision;
		if($group==11) $relst=$relst.",".$groupnew;
		if($costtype==10) $relst=$relst.",".$cost; 
		//$pdf->Row(array($sl,$desc,$ptype,$chemical_name,$comp_id,$batch_id,$dis_exp,$rate,$qty_received,$pricerevision,$group,$cost),1);
		//$pdf->Row(array($relst),1);
		$fieldset=explode(",",$relst);
		$y = $pdf->GetY();
		foreach($fieldset as $resultlist)
		{
		$pdf->MultiCell(25, $y-60, $resultlist, 1, 0);
		$x = $pdf->GetX();
		$x=$x+25;
		$y=$pdf->GetY();
		
		$pdf->SetXY($x,$y-6);
		//$pdf->multicell(20,$y,$resultlist,1,0,'L',1);
		//$pdf->SetXY($x + 25, $y-60);
		//$pdf->Row(array($resultlist),1);
		//$pdf->cell(25, 25, $resultlist, 1, 0,'L');
		}
		//$pdf->cell(1, 25, '', 0, 1,'L');
		$sl++;
		
		
	}
	if($costtype==10)
	{
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(175,15));
		$pdf->SetAligns(array('R','R'));
		$pdf->Row(array("Total",$tot_amnt),1);
	}
	
	
}
$pdf->output();
?>
