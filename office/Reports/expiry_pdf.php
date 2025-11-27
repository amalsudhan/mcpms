<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$frm_date=$_SESSION['frm_date'];
 $to_date=$_SESSION['to_date'];
$comp_index=$_SESSION['comp_index']; 
$sup_index=$_REQUEST['sup_index']; 
$qry=$_SESSION['qry_unsav_issu'];

if($frm_date)
	$db_from=getdbdate($frm_date);
if($to_date)
		$db_to=getdbdate($to_date);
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
						$this->SetFont('','B','9');
						$this->SetWidths(array(10,20,40,20,20,20,20,15,20));
						$this->SetAligns(array('L','L','L','L','L','L','L' ,'L','R'));
						$this->Row(array("Sl No.","Reference No","Product","Despatch Date","Batch Id","Expiry Date","Type","Qunty" ,"Amount"),0);
						$this->SetFont('','','9');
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
			global $employ_name;
			$this->SetY(-20);
			$this->SetFont('Arial','I',8);
			$this->Cell(0,10,'Prepared by :'.$employ_name,0,0,'L');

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
			// $title;
			global $radio;
			$conn=dbconnect();
			$titleee=$_SESSION['title_issue'];
			$search_value=$_REQUEST['serch_val'];
			$frm_date=$_SESSION['frm_date'];
 			$to_date=$_SESSION['to_date'];
			$comp_index=$_SESSION['comp_index'];
			$sup_index=$_REQUEST['sup_index']; 
			$sup_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$sup_index'");
			$comp_name=getAfield($conn,"company_name","parameter.company_m","where comp_index='$comp_index'");
			if($comp_index)
			 $comp=getAfield($conn,"comp_id","parameter.company_m","where comp_index='$comp_index'");
			
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('times','B',9);
			//$this->Row(array("Despatched Items Details"),0);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));
			//$this->Row(array($titleee),0);
			if ($comp_index && $sup_index)
				$this->Row(array("Despatched Item Details Of Distributor ".$sup_name. "And Company " .$comp_name." From ".$frm_date." To".$to_date),0);
			else if(!$comp_index && $sup_index)
				$this->Row(array("Despatched Item Details Of Distributor " .$sup_name." From ".$frm_date." To".$to_date),0);
			else if($comp_index && !$sup_index)
				$this->Row(array("Despatched Item Details Of Company " .$comp_name." From ".$frm_date." To".$to_date),0);
			else 
				$this->Row(array("Despatched Item Details  From ".$frm_date." To".$to_date),0);
			$this->Ln(5);
				
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(2);
$pdf->SetLeftMargin(15);

//if($frm_date)
//{
$pdf_qry=pg_query($conn,$qry);
$numrows=pg_num_rows($pdf_qry);	
if($numrows>0)
{
 $pdf->SetFont('','B','9');
$pdf->SetWidths(array(10,20,40,20,20,20,20,15,20));
$pdf->SetAligns(array('L','L','L','L','L','L','L' ,'L','R'));
$pdf->Row(array("Sl No.","Reference No","Product","Despatch Date","Batch Id","Expiry Date","Type","Qunty" ,"Amount"),0);
$sl=1;
	while($rows=pg_fetch_object($pdf_qry))
	{
	
				$despatch_id = $rows -> despatch_id;
				$despatch_date= $rows -> despatch_date;
				$desp_date=getdisplaydate($despatch_date);
				//$amount =$rows -> amount;
				$ra="select product_id,batch_id,sr,quantity,dtype from godown.despatch_d where despatch_id='$despatch_id'";
			   	$off=pg_query($ra);
				while($obj = pg_fetch_object($off))
		    	{
					$product_id=$obj->product_id;
					//$sr=$obj->sr;
					$batch_id=trim($obj->batch_id);
					$expiry_date_1=getAfield($conn,"expiry_date","godown.exgodown_receipt_d","where product_id='$product_id' and batch_id='$batch_id' ");
					
					$sr=getAfield($conn,"cr","godown.stock_godown_m","where  product_id='$product_id' and batch_id='$batch_id' and expiry_date='$expiry_date_1'");
					$quantity=$obj->quantity;
					$amount=$sr*$quantity;
					$dtype=$obj->dtype;
					$tot_amnt=$tot_amnt+$amount;
					$productname=getAfield($conn,"description","parameter.product_m","where  product_id='$product_id'");
					if($dtype==D) $type="Damaged";
					else if ($dtype==B) $type="Banned";
					else if ($dtype==S) $type="Slow Moving";
					else if ($dtype==E) $type="Expired";
					else $type=$dtype;
					$dateqry="select expiry_date from godown.stock_godown_m where product_id='$product_id' and   batch_id='$batch_id'";
					$off1=pg_query($dateqry);
					while($obj1 = pg_fetch_object($off1))
					{
						$expiry_date = $obj1->expiry_date;
					
					}
					
				//$expiry=getAfield($conn,"expiry_date","godown.stock_godown_m","where product_id='$product_id' and   batch_id='$batch_id' ");//and sr='$sr'
				//$expiry_date=getdisplayexpiry($expiry);
				//$date = getDateIn_DMY($dbobdate);
				//$date = getdisplayexpiry($expiry_date);
				$date=getdisplaydate($expiry_date);
		  
	    $pdf->SetFont('','','8');
		$pdf->SetWidths(array(10,20,40,20,20,20,20,15,20));
		$pdf->SetAligns(array('L','L','L','L','L','L','L' ,'L','R'));
		$pdf->Row(array($sl,$despatch_id,$productname,$desp_date,$batch_id,$date,$type,$quantity,$amount),0);
		$sl++;
		}  
		
		 } 
	$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(165,20));
		$pdf->SetAligns(array('C','R'));
		$pdf->Row(array("Total",$tot_amnt),0);
}
//}
else
{
        $pdf->SetFont('','','8');
		$pdf->SetWidths(array(160));
		$pdf->SetAligns(array('C' ));
		$pdf->Row(array("No Data available"),0);
}

$pdf->output();

?>
