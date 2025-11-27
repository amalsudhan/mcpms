<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
/******************************************************************/
$frm_date = $_SESSION['frm_date'] ;
$to_date = $_SESSION['to_date'];
$comp_index = $_SESSION['comp_index'] ;
$product_index = $_SESSION['prod_index'];
$radvalue=$_SESSION['show_type'];
$sup_index=$_SESSION['sup_index'] ; 
$qry=$_SESSION['qry_gow'];
$main_title=$_SESSION['title'];
//echo $main_title;
if($frm_date <= $to_date )
$ob_date = $frm_date;
else
$ob_date = $to_date;
$dbfrmdate = getdbdate($frm_date);
$dbtodate = getdbdate($to_date);
/******************************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
/*****************************************************************/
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
				global $category,$radvalue;
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($radvalue==1)
			            {
				          $dat_width = array(15,50,20,20,20,20,20,20);
				          $dat_align = array("L","L","L","L","L","L","L","R");
			            }
						else
						{
							$dat_width = array(15,50,20,20,20,20,20);
						    $dat_align = array("L","L","L","L","L","L","R");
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
			global $main_title,$radvalue;
			$this->SetWidths(array(190));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0);
			$this->Ln(1); 
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$this->SetFont('times','',7);
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(1);
			$this->SetFont('times','B',8);
			$this->SetAligns(array('L'));
			$this->Row(array($main_title),0); 
			$this->Ln(2);
			$this->SetAligns(array('L'));
			if($radvalue==1)
			{
				$data = array("SL.No.","Item Name","Type","OB","Purchase","Sales","Bad Stock ","CB");
				$dat_width = array(15,50,10,20,20,20,20,20);
				$dat_align = array("L","L","L","L","L","L","L","L");
			}
			else
			{
			 $data = array("SL.No.","Item Name","Type","OB","Purchase","Sales","Bad Stock ","CB");
			 $dat_width = array(15,50,10,20,20,20,20,20);
			 $dat_align = array("L","L","L","L","L","L","L","R");
			}
			
			$this->SetWidths($dat_width);
			$this->SetAligns($dat_align);
			$this->Row($data);
			$this->SetFont('times','',8);
		 }
}
/***************************************************************/
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$rslt=pg_query($qry);
$sl =0;
//$grand_cost=0;
//$grand_cb=0;
if(pg_num_rows($rslt))
{
	$grand_cost=0;
	$grand_cb=0;
		while($rslt_row=pg_fetch_object($rslt))
		{
			//$sl++;
		    $product_index=$rslt_row -> product_index;
			//$purchase=$rslt_row ->purchase;
			$dbobdate=getdbdate($ob_date);
			//$ob =0;
			
			 $product=getAfield($conn,"description","parameter.product_m","where product_index = $product_index" 
			,"order by description asc");
			
			 $type=getAfield($conn,"ptype","parameter.product_m","where product_index='$product_index'" 
			 ,"order by description asc");
			/******************************************************************************************************/
			
			/****************************************************************************************************/
			$sql=pg_query($conn,"select CR/cast(pack as integer) as cr FROM godown.purchase_invoice_d   where product_index =$product_index");		
			$res=pg_fetch_object($sql);
		    $cr=$res->cr;
		   /******************************************************************************************************/
		    $purchase=0;
			$sql_purchase=pg_query($conn,"select sum((qty + free +replaced)*cast(pack as integer)) as purchase
		     from godown.purchase_invoice_d where product_index=$product_index and invoice_index IN 
	 		( select invoice_index from godown.purchase_invoice_m 
			 where app_status =3 and rec_date>='$dbfrmdate '   and rec_date <='$dbtodate' )");
						
			$res_p=pg_fetch_object($sql_purchase);
			$purchase1=$res_p->purchase;
			$purchase=$purchase+$purchase1;
			  
			$purchase=round($purchase,2);
			$purchase_cost=round(($purchase * $cr),2);
		 /******************************************************************************************************/
			$sq =0;
			$saled_qry = pg_query($conn, "select sum(quantity) as sq from counter.sales_d where bill_index in
				          (select bill_index from counter.sales_m where bill_date>='$dbfrmdate'  and  bill_date<='$dbtodate' )
						    and product_index = $product_index ");
						  
			$selled_qty = pg_fetch_object($saled_qry);
			$sq1 = $selled_qty ->sq;
			$sq=$sq+$sq1;
			$sq=round($sq,2);
			$sq_cost=round(($sq * $cr),2);
		/******************************************************************************************************/

			$dq=0;
			$dam_qry =pg_query($conn, "select sum(quantity) as dq from counter.counter_damaged_stock_d where cdamage_index in (select 
				cdamage_index from counter.counter_damaged_stock_m where cdamage_date>='$dbfrmdate'  and  cdamage_date<='$dbtodate' )
				and product_index = $product_index");
				$dam_qty = pg_fetch_object($dam_qry);
				$dq1=$dam_qty ->dq;
				$dq=$dq+$dq1;
				$dq=round($dq,2);
				$dq_cost= round(($dq * $cr),2);
		/******************************************************************************************************/
		
		/**************finding different CR for Different Batch wise******************************************/
			$current_balance_batch_tot=0;
		    $cost1_batch_tot=0;
		    //$sql_cr="select distinct(batch_id) as batch_id,(CR/cast(pack as integer)) as cr_batch from godown.purchase_invoice_d where product_index=$product_index";
			/*$sql_cr="select distinct(batch_id) as batch_id from godown.purchase_invoice_d where product_index=$product_index";
			$rslt_cr=pg_query($sql_cr);
			while($rslt_row_cr=pg_fetch_object($rslt_cr))
			{
				$batch_id=$rslt_row_cr -> batch_id;
				
				//echo "==cr_batch=".$cr_batch=getAfield($conn,"(CR/cast(pack as integer)) as cr_batch","godown.purchase_invoice_d"," where product_index=$product_index and batch_id='$batch_id'");
				$sql_max_cr="select MAX(CR/cast(pack as integer))  as cr_batch from godown.purchase_invoice_d  where product_index=$product_index and batch_id='$batch_id'";
				$rslt_max_cr=pg_query($sql_max_cr);
				$rslt_row_max_cr=pg_fetch_object($rslt_max_cr);
				$cr_batch=$rslt_row_max_cr -> cr_batch;

				$counter_qty_batch=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
				(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index and batch_id='$batch_id')");
				$godown_qty_batch=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index and batch_id='$batch_id'");
				$not_recpt_qty_batch=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and batch_id='$batch_id' and issue_index in 
				(select issue_index from godown.counter_issue_m where app_status='3' and status='P')");
				$current_balance_batch=$counter_qty_batch + $godown_qty_batch + $not_recpt_qty_batch;
				$current_balance_batch_tot=$current_balance_batch_tot+$current_balance_batch;
				if($current_balance_batch>0)
				{
					$cost1_batch=$current_balance_batch*$cr_batch;
					$cost1_batch_tot=$cost1_batch_tot+$cost1_batch;  
				}
				
				
			}*/
			
			$counter_qty_batch=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
			(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index )");
			$godown_qty_batch=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index ");
			$not_recpt_qty_batch=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and issue_index in 
			(select issue_index from godown.counter_issue_m where app_status='3' and status='P')");
			$current_balance_batch=$counter_qty_batch + $godown_qty_batch + $not_recpt_qty_batch;
			$current_balance_batch_tot=$current_balance_batch_tot+$current_balance_batch;
				
			//$current_balance_batch_tot;
			//$cost_batch=round($cost1_batch_tot,2);
			$cost_batch=0;
			
		   /**************finding different CR for Different Batch wise******************************************/
		   
		   
		$ob=0;
		$counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
 			(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
			$godown_qty=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index");
			$not_recpt_qty=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and issue_index in (select issue_index from godown.counter_issue_m where issue_date between '$dbfrmdate' and '$dbtodate' and app_status='3' and status='P')");
			$current_balance=$counter_qty + $godown_qty + $not_recpt_qty;
			$ob1=$current_balance-$purchase+$sq+$dq;
			$ob=$ob+$ob1;
			$ob=round($ob,2);
			$ob_cost=round(($ob * $cr),2);
			
			if($ob>0 ||  $current_balance>0 ||  $purchase>0 || $sq>0 || dq>0 )
			{
			$sl++;
			$cb1=($ob+$purchase)-($sq+$dq);
			$cost1=$cb1*$cr;
			//$purchase=round($purchase,2);
			//$cb=number_format($cb1,2);
			$grand_cb1=$grand_cb + $cb1;
			$grand_cb=round($grand_cb1,2);
			$cost=round($cost1,2);
			$grand_cost1=$grand_cost+$cost_batch;
			$grand_cost=round($grand_cost1,2);
			
			if($radvalue==1)
			{
				
				$data = array("$sl", "$product","$type","$ob","$purchase","$sq","$dq","$current_balance_batch_tot");
			    $dat_width = array(15,50,10,20,20,20,20,20);
			    $dat_align = array("L","L","L","L","L","L","L","L");
			}
			else
			{
			//$grand_cost=$grand_cost+$cost;
			$data = array("$sl", "$product","$type","$ob_cost","$purchase_cost"," $sq_cost","$dq_cost","$cost");
			$dat_width = array(15,50,10,20,20,20,20,20);
			$dat_align = array("L","L","L","L","L","L","L","R");
			}

			$purchase=0;	
			$cb=0;	
			$pdf->SetWidths($dat_width);
			$pdf->SetAligns($dat_align);
			$pdf->Row($data); 
			}
		
		}
			if($radvalue==1)
			{
			/*$pdf->SetFont('','B','9');
			$pdf->SetWidths(array(165,20));
			$pdf->SetAligns(array('C','R'));
			$pdf->Row(array("Total",$grand_cost),0);*/
			}
			else if($radvalue==2)
			{
			$pdf->SetFont('','B','9');
			$pdf->SetWidths(array(145,20));
			$pdf->SetAligns(array('C','R'));
			$pdf->Row(array("Total",$grand_cost),0);
			}
 }
 
$pdf->output();

?>
