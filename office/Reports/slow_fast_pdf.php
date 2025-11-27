<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn= dbconnect();
/***************************************************************/
 $frm_date = $_SESSION['frm_date'] ; 
 $frm_date = getdbdate($frm_date); 
 $to_date = $_SESSION['to_date']; 
 $to_date = getdbdate($to_date);

 $comp_index = $_SESSION['comp_index']; 
 $distributor = $_SESSION['distributor'];
 $sup_index = $_SESSION['sup_index']; 
 // $_SESSION['distributor'] =$distributor;
 $rad_sel = $_SESSION['rad_sel']; 
  
 
 
 
 
 /***************************************************************/
 if($rad_sel==1)
 $main_title= "Slow Moving Register Between ".$frm_date." and ".$to_date;
 if($rad_sel==2)
 $main_title= "Fast Moving Register Between ".$frm_date." and ".$to_date;
 else
 $main_title= "No Sale Register Between ".$frm_date." and ".$to_date;
 $main_title=$_SESSION['title'];
/**********************************************************/
$CurUsId=getCurUserId();
$select_user="SELECT employeename from security.userdetails where userid=$CurUsId";
$result=pg_query($conn,$select_user);
while($Rows=pg_fetch_object($result))
	{
		 $employ_name=$Rows->employeename;
	}
/**********************************************************/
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
				$h=3*$nb;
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
						$this->MultiCell($w,3,$data[$i],0,$a);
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
						$dat_width = array(15,50,30,20,20,20,20,20);
						$dat_align = array("L","L","L","L","R");
						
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
			global $main_title;
			$this->SetWidths(array(180));
			$this->SetFont('times','B',10);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Ln(1);
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			$this->Ln(3);
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(2);
			$this->SetFont('','B','9');
			$this->SetAligns(array('L'));
			$this->Row(array($main_title),0); 
			$this->Ln(4);
			$this->SetAligns(array('L'));
			$data = array("\nSL.No.\n","\nProduct Name","\nCompany ID","\nSales Quantity");
			//$data = array("\nSL.No.\n","\nProduct Name","\nSales Quantity");
			$dat_width = array(15,55,30,30);
			//$dat_width = array(15,55,30);
			$dat_align = array("L","L","L","R");
			//$dat_align = array("L","L","R");
			$this->SetWidths($dat_width);
			$this->SetAligns($dat_align);
			$this->Row($data);
			$this->SetFont('times','',8);
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$sl=0;			

 $comp_index = $_SESSION['comp_index'];
 $distributor = $_SESSION['distributor'];
if($frm_date && $to_date)

{ 
if($rad_sel==3)
		{
			if($distributor && $comp_index)
		 	{
				$qry2="SELECT distinct(product_index),product_index as compid,
				case when product_index is not null then 
				(select description from parameter.product_m as a where a.product_index=godown.stock_godown_m.product_index)end as product FROM godown.stock_godown_m WHERE product_index NOT IN 
				(SELECT product_index FROM counter.sales_d where DATE(created) >'$frm_date' and DATE(created) <'$to_date')
				and stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_d where
				(counter_quantity-sales_quantity>0)group by stock_godown_m_index) AND product_index 
				IN(select product_index FROM parameter.product_m WHERE comp_id IN
				(select a.comp_id FROM parameter.product_m as a, parameter.supplier_d as b ,parameter.supplier_m as c
				WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$distributor' and a.comp_id='$comp_index')) order by product "; 
			}
			if(!$distributor && $comp_index)
		 	{
				$qry2="SELECT distinct(product_index),product_index as compid,
				case when product_index is not null then 
				(select description from parameter.product_m as a where a.product_index=godown.stock_godown_m.product_index)end as product FROM godown.stock_godown_m WHERE product_index NOT IN 
				(SELECT product_index FROM counter.sales_d where DATE(created) >'$frm_date' and
				DATE(created) <'$to_date') and stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_d where
				(counter_quantity-sales_quantity>0)group by stock_godown_m_index) AND product_index IN
				(select product_index FROM parameter.product_m WHERE comp_id IN
				(select comp_id FROM parameter.product_m WHERE comp_id='$comp_index'order by description))  "; 
			}
			if($distributor && !$comp_index)
			 {
			$qry2="SELECT distinct(product_index),product_index as compid,
			case when product_index is not null then 
			(select description from parameter.product_m as a where a.product_index=godown.stock_godown_m.product_index)end as product FROM godown.stock_godown_m WHERE product_index NOT IN 
			(SELECT product_index FROM counter.sales_d where DATE(created) >'$frm_date' and DATE(created) <'$to_date') and
			 stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_d where (counter_quantity-sales_quantity>0)
			 group by stock_godown_m_index) AND product_index IN(select product_index FROM parameter.product_m WHERE comp_id IN
			(select a.comp_id FROM parameter.product_m as a, parameter.supplier_d as b ,parameter.supplier_m as c WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id = '$distributor')) "; 
			}
			if(!$distributor &&! $comp_index)
			 {
			// echo "haii";
			$qry2="SELECT distinct(product_index),product_index as compid,
				case when product_index is not null then 
				(select description from parameter.product_m as a where a.product_index=godown.stock_godown_m.product_index)end as product FROM godown.stock_godown_m WHERE product_index NOT IN
				(SELECT product_index FROM counter.sales_d where DATE(created) >'$frm_date' and DATE(created) <'$to_date') 
				and stock_godown_m_index IN(select stock_godown_m_index from godown.stock_godown_d where
				(counter_quantity-sales_quantity>0)group by stock_godown_m_index) "; 
			}
			$rslt1 = pg_query($conn,$qry2);
			//echo $qry2;
			$s=1;
			while($rows=pg_fetch_object($rslt1))	
			{ 
				// $comp_id=$rows->comp_id; 
				 $product_index=$rows->product_index; 
	             $desc=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
				 $comp_id=getAfield($conn,"comp_id","parameter.product_m","where product_index=$product_index");

				// $total=$rows1->total; 
				 
				 $data = array("\n".$s++, "\n$desc","\n$comp_id","\n 0");
				// $data = array("\n$sl", "\n$desc","\n$total");
				$dat_width = array(15,55,30,30);
				//$dat_width = array(15,55,30);
				$dat_align = array("L","L","L","R");
				//$dat_align = array("L","L","R");
				$pdf->SetWidths($dat_width);
				$pdf->SetAligns($dat_align);
				$pdf->Row($data); 
		
			}  
		}

else
		{
		if(!$distributor && $comp_index)
		{	
    	$qry="select distinct(comp_id),Description,product_index from parameter.product_m where comp_id='$comp_index' and product_index in (select product_index from counter.sales_d) order by comp_id,Description";
		}
		
		else if($distributor && !$comp_index)
		{
    	$qry="select distinct(comp_id),Description,product_index from parameter.product_m where  
		product_index in 
		(select product_index FROM parameter.product_m 
		WHERE  comp_id IN(select a.comp_id FROM parameter.product_m  as a, parameter.supplier_d as b
		,parameter.supplier_m as c
		WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id='$distributor')) order by comp_id,Description";
		}
		
		else if($distributor && $comp_index)
		{//echo "haii";
		$qry="select distinct(comp_id),Description,product_index from parameter.product_m where  
				product_index in(select product_index FROM parameter.product_m 
				WHERE  comp_id IN(select a.comp_id FROM parameter.product_m  as a, parameter.supplier_d as b
				,parameter.supplier_m as c WHERE a.comp_id=b.comp_id and b.sup_id=c.sup_id and c.sup_id='$distributor' and  a.comp_id='$comp_index')) order by comp_id,Description
				";
		}
		
		else if(!$distributor && !$comp_index)
		{
		
    	$qry="select distinct(comp_id),Description,product_index from parameter.product_m where  product_index in 
			(select product_index from counter.sales_d where DATE(created) between '$frm_date' and '$to_date' ) order by comp_id,Description";
		}
		
		
		
	
		
		
		
	$rslt = pg_query($conn,$qry);
	while($rows=pg_fetch_object($rslt))
	{
			//$sl++;
				  $comp_id=$rows->comp_id; 
				  $product_index=$rows->product_index; 
				  
		if($distributor || $comp_index)
			{
				  
				/* $qry1="select  sum(quantity) as total from counter.sales_d where 
						product_index ='$product_index' and bill_index in
						(select bill_index from counter.sales_m where bill_date between '$frm_date' and '$to_date')
						order by total desc"; */
			
			$qry1="select product_index,product_index as compid,sum(quantity) as total from counter.sales_d
					where DATE(created) >'$frm_date' and DATE(created) < '$to_date' AND product_index IN
					(select product_index FROM parameter.product_m WHERE product_index ='$product_index')
					group by product_index";
			}
			
			else
			{
			$qry1="select product_index,product_index as compid,sum(quantity) as total from counter.sales_d where 
			product_index ='$product_index' and DATE(created) >'$frm_date' and DATE(created) < '$to_date'group by product_index order by total asc"; 
			}
			
			
			
 			 $rslt1= pg_query($conn,$qry1);
			while($rows1=pg_fetch_object($rslt1))
			{
			$total=$rows1->total; 
			$total=(int)$total;
			
			
			if($total>0)
			{
			     $sl++;

				  $comp_id=$rows->comp_id; 
				 $product_index=$rows->product_index; 
	             $desc=getAfield($conn,"description","parameter.product_m","where product_index=$product_index");
				 $total=$rows1->total; 
				 
				 $data = array("\n$sl", "\n$desc","\n$comp_id","\n$total");
				// $data = array("\n$sl", "\n$desc","\n$total");
				$dat_width = array(15,55,30,30);
				//$dat_width = array(15,55,30);
				$dat_align = array("L","L","L","R");
				//$dat_align = array("L","L","R");
				$pdf->SetWidths($dat_width);
				$pdf->SetAligns($dat_align);
				$pdf->Row($data); 
		
			}
			
						//echo "<br>";

	}
  
  
	}
	}
}

$pdf->output();

?>
