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

$serch_val=$_REQUEST['search_value'];
//$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$serch_val'");

$supplier_name=getAfield($conn,"supplier_name","parameter.supplier_m","where sup_id='$serch_val'");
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
							/*$this->SetFont('','B','9');
		$this->SetWidths(array(8,40,10,15,17,17,17,17,17,17,17));
		$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L'));
		$this->Row(array("Sl","Item Name","Type","Comp","Counter1","Counter2","Counter3","Counter4","Emergency Counter","Extension Counter","Staff"),1);*/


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
			global $serch_val;
			global $supplier_name;
				
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			//$this->Row(array("HDS Paying Counter"),0); 
			//$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			//$this->Ln(3);
			//$this->Row(array("Reorder At All Counter"),0); 
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			//$this->Row(array("Printed on ".$today),0); 
			//$this->Ln(3);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->SetWidths(array(180));
			//$this->Row(array("Supplier :".$supplier_name),0);
			$this->Row(array($title_exhast),0);
			$this->SetFont('','','11');
			//$this->Ln(5);
						
			$this->SetFont('','B','9');
		    $this->SetWidths(array(8,40,10,15,17,17,17,17,17,17,17));
			$this->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L'));
			//$this->Row(array("Sl","Item Name","Type","Comp","C1","C2","SSB","C4","Emergency ","Extension ","Staff"),1);
			$this->SetFont('','','9');
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
//$pdf_qry=pg_query($conn,$qry_newprd);
//$numrows=pg_num_rows($pdf_qry);
//if($numrows>0)
//{
$serch_val=$_REQUEST['search_value'];
		
            $pdf->SetWidths(array(180));
  			$pdf->SetFont('times','B',10);
			$pdf->SetAligns(array('C'));
			$pdf->Row(array("HDS Paying Counter"),0); 
			$pdf->Row(array("Medical College Hospital, Trivandrum"),0); 
			$pdf->Ln(3);
			$pdf->Row(array("Reorder At All Counter"),0); 
			$pdf->Ln(3);
			$pdf->SetFont('times','',7);
			$pdf->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$pdf->Row(array("Printed on ".$today),0); 
			$pdf->Ln(3);
			$pdf->SetFont('','B','9');
			$pdf->SetAligns(array('L'));
			$pdf->SetWidths(array(180));
			$pdf->Row(array("Supplier :".$supplier_name),0);
			$pdf->Ln(3);
			
			$pdf->SetFont('','B','9');
		    $pdf->SetWidths(array(8,40,10,15,17,17,17,17,17,17,17));
			$pdf->SetAligns(array('L','L','L','L','L','L','L','L','L','L','L'));
			$pdf->Row(array("Sl","Item Name","Type","Comp","Counter1","Counter2","Counter3","Counter4","Emergency Counter","Extension Counter","Staff"),1);
			
					 $qry_sale="select distinct(product_id),description,ptype,comp_id   from parameter.reorder_level where product_id is not null and comp_id='$serch_val'  order by description ";
					// echo "<br>".$qry_sale;
					 $i=1;
					 $sql_pro=pg_query($conn,$qry_sale);
					 $numrows=pg_num_rows($sql_pro);					
					while($Rows=pg_fetch_object($sql_pro))
						{
							    
								  $desc = $Rows ->description;
								  $product_id = $Rows ->product_id;
								 $ptype = $Rows ->ptype;
								 $comp_id = $Rows ->comp_id;
								 
								 if($ptype=='')
									{
									 $product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' ");	
									} 
									else
									{			 
									 $product_id=getAfield($conn,"product_id","parameter.product_m","where product_id='$product_id' and ptype='$ptype'");
									}
									//echo "<br>Product". $product_id;
									$reorder_level_c1=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='8' and product_id='$product_id'");														
										if($reorder_level_c1 >0)
										$reorder_level_c1=$reorder_level_c1 ;
										else												
										$reorder_level_c1 =0;
										
										$reorder_level_c2=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='10' and product_id='$product_id'");														
										if($reorder_level_c2 >0)
										$reorder_level_c2=$reorder_level_c2 ;
										else												
										$reorder_level_c2 =0;
										
										$reorder_level_c3=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='11' and product_id='$product_id'");														
										if($reorder_level_c3 >0)
										$reorder_level_c3=$reorder_level_c3 ;
										else												
										$reorder_level_c3 =0;
										
										$reorder_level_c4=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='12' and product_id='$product_id'");														
										if($reorder_level_c4 >0)
										$reorder_level_c4=$reorder_level_c4 ;
										else												
										$reorder_level_c4 =0;
										
										$reorder_level_emer=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='13' and product_id='$product_id'");														
										if($reorder_level_emer >0)
										$reorder_level_emer=$reorder_level_emer ;
										else												
										$reorder_level_emer =0;
										
										$reorder_level_ext=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='14'  and product_id='$product_id'");														
										if($reorder_level_ext >0)
										$reorder_level_ext=$reorder_level_ext ;
										else												
										$reorder_level_ext =0;
										
										$reorder_level_staff=getAfield($conn,"reorder_level","parameter.reorder_level","where counter_index='9' and product_id='$product_id'");														
										if($reorder_level_staff>0)
										$reorder_level_staff=$reorder_level_staff;
										else												
										$reorder_level_staff =0;
										
										
										

									
									
									
		$pdf->Row(array( $i,$desc , $ptype,$comp_id,$reorder_level_c1,$reorder_level_c2,$reorder_level_c3, $reorder_level_c4,$reorder_level_emer,$reorder_level_ext,$reorder_level_staff),1);
    $i=$i+1;
       }
$pdf->output();
?>
