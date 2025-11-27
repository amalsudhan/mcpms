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

$serch_val=$_REQUEST['serch_val'];
$qry_newprd=$_SESSION['qry_stock_diff'];
$fields_qry=$_SESSION['fields_qry'] ;
$counter_index=1;
function setOffSetAndBalanceRows4Off($GgloSel,$FirstCase,$Lmt,$RecLmt,$TotalRows)
	{
		if($GgloSel=="pre")
		{	
			$_SESSION['SOffset']-=$Lmt;
			$_SESSION['BalRows']+=$Lmt;
			
			if($_SESSION['SOffset']<0)
			{
				$_SESSION['SOffset']=0;
				$_SESSION['BalRows']=$_SESSION['STotRows'];
			}
		}
		else if($GgloSel=="next")
		{	
			$cuoffset=$_SESSION['SOffset']+1;
			
			if($cuoffset==$FirstCase)
			{	
				if(isset($_SESSION['BalRows']) && $_SESSION['BalRows'])
				{	
					if($_SESSION['BalRows']>$Lmt)
					{		
						$_SESSION['SOffset']+=$Lmt;
						$_SESSION['BalRows']-=$Lmt;
					}
					else
					{
						$_SESSION['SOffset']+=$_SESSION['BalRows'];
						$_SESSION['BalRows']=0;
					}
				}
				//else msgprint("IN 1st ELSE");
			}
			else
			{
				if($FirstCase)  
				{
					if($FirstCase<=$Lmt)
					{
						$_SESSION['SOffset']=0;
						$_SESSION['BalRows']=$_SESSION['STotRows'];
					}
					else
					{
						$_SESSION['SOffset']=$FirstCase-1;
						$_SESSION['BalRows']=$_SESSION['STotRows']-$_SESSION['SOffset'];
					}
				}
				//else msgprint("IN 2nd ELSE");
			}
		}
		else if($GgloSel=="first")
		{
			$_SESSION['SOffset']=0;
			$_SESSION['BalRows']=$_SESSION['STotRows'];
		}
		else if($GgloSel=="last")
		{
			if($TotalRows>$Lmt)
				$_SESSION['SOffset']=$TotalRows-$Lmt;
			else $_SESSION['SOffset']=0;
			$_SESSION['BalRows']=0;
		}
		else $_SESSION['SOffset']=0;
		
		$_SESSION['mysec']=$_SESSION['SOffset'];
		$_SESSION['mybalrows']=$_SESSION['BalRows'];
	}
  
   function displayRptButtons4Off($secOffset,$TotalRows,$secBalRows,$secTotRows,$spage,$FColor,$Lmt,$OffType)
	{
		if($TotalRows)
		{
		
		    //echo $TotalRows;//10
			$blnctotal=$secOffset+$secBalRows;//0
			
			$sval="next";
			$fromnum=$secOffset+1;//1
			$tonum=$fromnum+$Lmt-1;//5
			if($tonum>$TotalRows) $tonum=$TotalRows;
			}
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
				$rprt_typ=$_REQUEST['rprt'];
				//If the height h would cause an overflow, add a new page immediately
				if($this->GetY()+$h>$this->PageBreakTrigger)
				{
						$this->AddPage($this->CurOrientation);
						if($category==1)
						{
							$this->SetFont('','B','9');
							$this->SetWidths(array(5,25,15,25,15,15,15,10,10,10,10,15,25));
							$this->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C'));
							$this->Row(array("Sl No.","Item Name","Type","Chemical Name","Mfgr","Batch","Expiry","Quantity","Reorder","C.Rate","SR","MRP","Cost"),1);
							$this->SetFont('','','8');
							$this->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C'));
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
//$pdf_qry=pg_query($conn,$qry_newprd);
//$numrows=pg_num_rows($pdf_qry);
//if($numrows>0)
//{
$dis_fields = pg_query($conn,$fields_qry);
			while($row2 = pg_fetch_object($dis_fields))
					{
					$counter_name =$row2 -> counter_name; 
					$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(3,20,5,20,10,10,10,5,5,5,5,5,5,5,5,5,5,5,5,5));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L'));
	//$pdf->Row(array("Sl \nNo.","Item Name","Type","Chemical Name","Mfgr","Batch","Expiry","Quantity","Reorder","C.Rate","SR","MRP","Cost"),1);
	$pdf->Row(array("Sl\nNo.","Item Name","Type","Chemical Name","Mfgr","Batch","Expiry","Godown","Counter1","Counter2","Counter3","Counter4","Emergency Counter","Extension Counter","Gdn.Re.Ord","Count.Re.Ord","CR","SR","MRP"),1);
     }
	/*$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(3,20,5,20,10,10,10,5,5,5,5,5,5,5,5,5,5,5,5,5));
	$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L'));
	//$pdf->Row(array("Sl \nNo.","Item Name","Type","Chemical Name","Mfgr","Batch","Expiry","Quantity","Reorder","C.Rate","SR","MRP","Cost"),1);
	$pdf->Row(array("Sl\nNo.","Item Name","Type","Chemical Name","Mfgr","Batch","Expiry","Godown","Counter1","Counter2","Counter3","Counter4","Emergency Counter","Extension Counter","Gdn.Re.Ord","Count.Re.Ord","CR","SR","MRP"),1);
	*/
	 if($counter_index )
	  {
	  $data_qry = "SELECT stock_godown_m_index, product_index, 
  							case when product_index is not null then
							(select description from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as product , 
  							case when product_index is not null then
							(select ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as ptype, 
  							case when product_index is not null then
							(select chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as chemical_name, 
  							case when product_index is not null then
							(select comp_index from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as comp_index,
							batch_id, expiry_date,
							sel_price,  cr, mrp";
							
							
							if($counter_index && $counter_index == 1) ////case of godown
							{
									$data_qry .= " ,quantity ,case when product_index is not null then
									(select reorder_godown from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_godown";
							}
							else  //////////////////case of counters
							{
									$data_qry .= " ,case when stock_godown_m_index is not null then
									(SELECT  counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = $counter_index )
									 end as counter_quantity,case when product_index is not null then
									(select reorder_counter from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_counter";
							}
							$data_qry .=" FROM godown.stock_godown_m ";
		}
		else
		{
				$data_qry = "SELECT stock_godown_m_index, product_index, 
  							case when product_index is not null then
							(select description from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as product , 
  							case when product_index is not null then
							(select ptype from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as ptype, 
  							case when product_index is not null then
							(select chemical_name from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as chemical_name, 
  							case when product_index is not null then
							(select comp_index from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
							end as comp_index,
							batch_id, expiry_date,
							sel_price,  cr, mrp,
							case when product_index is not null then
									(select reorder_godown from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_godown,case when product_index is not null then
									(select reorder_counter from parameter.product_m where product_index = godown.stock_godown_m.product_index) 
									end as reorder_counter ,tot_quantity
									 ";
									 $dis_fields = pg_query($conn,$fields_qry);
							while($row3 = pg_fetch_object($dis_fields))
							{
									$counter_index2 = $row3 -> counter_index;
									$counter_id = $row3 -> counter_id;
									if($counter_index2 == 1)
									{
											$data_qry .= " ,quantity as  $counter_id";
									}
									else
									{
									$data_qry .= "  ,case when stock_godown_m_index is not null then
									(SELECT  counter_quantity from godown.stock_godown_d where stock_godown_m_index = godown.stock_godown_m.stock_godown_m_index and counter_index = $counter_index2 )
									 end as $counter_id ";
									 }
							}
							pg_free_result( $dis_fields);
							 $data_qry .=" FROM godown.stock_godown_m  ";
		}
		 if($select_field)
		{
				switch($select_field)
				{
						case "2" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(description) like lower('$key_wrd%' )) ";
							break;
						}
						case "3" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(ptype) like lower('$key_wrd%' )) ";
							break;
						}
						case "4" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where lower(chemical_name) like lower('$key_wrd%' )) ";
							break;
						}
						case "5" :
						{
							$data_qry .="  where product_index in(select product_index from parameter.product_m where comp_index in ( select comp_index from parameter.company_m where lower(comp_id) like lower('$key_wrd%' ))) ";
							break;
						}
						/*case "batch" :
						{
							$data_qry .="  where batch_id  lower(batch_id) like lower('$key_wrd%' ) ";
							break;
						}
						case "exp" :
						{
							$data_qry .="  where to_char(expiry_date,'mm/yyyy')  like lower('$key_wrd%' ) ";
							break;
						}
						*/
						
						default : break;
				}
				
		} 
					$_SESSION['main_qry'] = $data_qry;
							 $TotalRows=pg_num_rows(pg_query($conn,$data_qry));//gi
							$_SESSION['STotRows']=$TotalRows;//gi
							if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;//gi
                    		setOffSetAndBalanceRows4Off($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);//gi
							if($_SESSION['OffDet_OrderBy']) $_SESSION['OffDet_preOrdBy']=$_SESSION['OffDet_OrderBy'];//gi
							if($_SESSION['OffDet_Ord']) $_SESSION['OffDet_preOrd']=$_SESSION['OffDet_Ord'];//gi
							
						    //$data_qry=$data_qry."order by product_index,expiry_date"." offset ".$_SESSION['SOffset']." limit $Lmt";	
							$data_qry=$data_qry."order by product_index,expiry_date limit 10";	
							//echo $data_qry;
							$rslt = pg_query($data_qry);
							$_SESSION['STotRows']=$TotalRows;//gi
							$FColor="#000000";//gi
		                    
	if(pg_num_rows($rslt))
	{
	$SlNo=$_SESSION['SOffset']+1;//gi
			while($rslt_row = pg_fetch_object($rslt))
		{	
				$product = $rslt_row -> product;
				$ptype = $rslt_row -> ptype;
				$chemical_name = $rslt_row -> chemical_name;
				$comp_index = $rslt_row -> comp_index;
				$comp_name = getAfield($conn,"company_name","parameter.company_m","where comp_index = $comp_index ");
				$batch_id = $rslt_row -> batch_id;
				$expiry_date = getdisplayexpiry($rslt_row -> expiry_date);
				 $sel_price = round($rslt_row -> sel_price);
				$cr = round($rslt_row -> cr);
				$mrp = round($rslt_row -> mrp);
			   ?>
		<!--  <tr>
		  <td scope="col"><?php echo $SlNo;?></td>
			<td scope="col"><?php echo $product;?></td>
			<td scope="col"><?php echo $ptype; ?></td>
			<td scope="col"><?php echo $chemical_name;?></td>
			<td scope="col"><?php echo $comp_name;?></td>
			<td scope="col"><?php echo $batch_id;?></td>
			<td scope="col"><?php echo $expiry_date;?></td>-->
					<?php 
			if($counter_index)
			{
					if($counter_index == 1)
					{
							$quantity = $rslt_row -> quantity;
							$reorder= $rslt_row -> reorder_godown;
					}
					else
					{
							$quantity = $rslt_row -> counter_quantity;
							$reorder= $rslt_row -> reorder_counter;
					}
					$actual_qty =$quantity; ?>
					<!--<td scope="col"><?php echo $quantity;?></td>
					<td scope="col"><?php echo $reorder;?></td>-->
					<?php 
			}
			else 
			{
					
					$dis_fields = pg_query($conn,$fields_qry);
					while($row4 = pg_fetch_object($dis_fields))
					{
							 $counter_id =strtolower( $row4 -> counter_id );
							 $counter_qty=$rslt_row -> $counter_id ;
							?>
							<!--<td scope="col"><?php if($counter_qty)echo $counter_qty ; else echo "0";?></td>-->
							<?php 
					}
					pg_free_result( $dis_fields); 
					$tot_quantity =$rslt_row -> tot_quantity; 
					 $actual_qty = $tot_quantity;
					$reorder_godown =$rslt_row -> reorder_godown;
					$reorder_counter =$rslt_row -> reorder_counter;
					?>
					<!--<td scope="col"><?php echo $tot_quantity;?></td>
					<td scope="col"><?php echo $reorder_godown;?></td>
					<td scope="col"><?php echo $reorder_counter;?></td>-->
			<?php
			 }
			 $cost = $actual_qty * $sel_price;
			 
			   
		$pdf->SetFont('','B','7');
		$pdf->SetWidths(array(3,20,5,20,10,10,10,5,5,5,5,5,5,5,5,5,5,5,5,5));
		$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L'));
		$pdf->Row(array($SlNo,$product,$ptype, $chemical_name,$comp_name,$batch_id,$expiry_date,),1);
			 
			?> 
			 
			 
			 
			 
			<!--<td scope="col"><?php echo $cr;?></td>
			<td scope="col"><?php echo $sel_price;?></td>
			<td scope="col"><?php echo $mrp;?></td>
			<td scope="col"><?php echo $cost;?></td>
		  </tr>-->
		  <?php 
		$SlNo++;
		  }
 }
  else
  {?>
  <!--<tr><td colspan ="50" align="center">Nothing to Display</td></tr> -->
  		
 
<?php	
		 }
		$pdf->SetFont('','B','9');
		$pdf->SetWidths(array(170,25));
		$pdf->SetAligns(array('R','R'));
		$pdf->Row(array("Total",$totl_amnt),1);
	
	
	
//}
$pdf->output();
?>
