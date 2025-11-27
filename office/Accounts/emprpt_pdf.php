<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
require("../PDF/fpdf.php");	
$conn=dbconnect();
$empqry=$_SESSION['empqry'];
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
							$this->SetFont('','B','8');
							$this->SetWidths(array(8,20,20,25,20,20,10,20,20,10,20));
							$this->SetAligns(array('C','C','C','C','C','C','C','C','C','C'));
							$this->Row(array("Sl No.","Employee Name","Designation","Address","Ph.No","Aadhar no","Blood Group","DOB","Date Of Join","Basic","Date of Retirement"),1);
							$this->SetFont('','','8');
							$this->SetAligns(array('C','C','C','C','C','C','C','C','C','C'));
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
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Cell(0,10,'Date :'.$curnt_date,0,0,'R');
		}
		function Header()
		{
			//$this->WriteHTML(utf8_decode($heading));  
			global $title;
			global $radio;
			$conn=dbconnect();
			$title=$_SESSION['title'];
			$this->SetWidths(array(180));
			$this->SetFont('times','B',9);
			$this->SetAligns(array('C'));
			$this->Row(array("HDS Paying Counter"),0); 
			$this->Row(array("Medical College Hospital, Trivandrum"),0); 
			
			$this->SetFont('times','',7);
			$this->SetAligns(array('L'));
			$today=getdisplaydate(date("Y-m-d"));
			$today.=date(" H:i:s A");
			$this->Row(array("Printed on ".$today),0); 
			$this->Ln(3);
			$this->SetFont('times','B',9);
			$this->SetAligns(array('C'));
			$this->Row(array("EMPLOYEE DETAILS"),0); 
			$this->SetFont('','B','8');
			$this->SetAligns(array('C'));
			$this->SetWidths(array(180));
			//$this->Row(array($title),0);
				
			$this->Ln(5);
			
		 }
}
$pdf=new PDF_MC_Table('P','mm','A4');
$pdf->Open();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(16);
	/*   $empqry="select * from  parameter.employee_m where emp_index is not null";
		  if($name)
		   { 
				if($empselect==1)  $empqry.=" and emp_name LIKE '".$name."%' ";
				else if($empselect==2) $empqry.=" and emp_name LIKE '%".$name."%' ";
				
				
			 }
		   
		   if($address)
		   { 
				if($addselect==1)	$empqry.=" and address LIKE '".$address."%' ";
				else if($addselect==2) $empqry.=" and address LIKE '%".$address."%' ";
			}
		   if($design)
		   { 
		        $desig=getAfield($conn,"designation","security.designation","where desigid='$design' ");
    			$empqry.=" and designation='$desig' ";
		   }
		   if($basicpay)
		   { 
				if($basicselect==1) 	$empqry.=" and basic>'$basicpay' ";
				else if($basicselect==2)	$empqry.=" and basic>='$basicpay' and basic<='$basic2' ";
				else if($basicselect==3)	$empqry.=" and basic<'$basicpay' ";
		   }
		    if($dob)
		   { 
				if($dobsel==1) 
				$empqry.=" and dob>'$dob' ";
				else if($dobsel==2)
				{
				$empqry.=" and dob>='$dob' and dob<='$dob2' ";
				}
				else if($dobsel==3) 	$empqry.=" and dob<'$dob' ";
		   }
		   if($qualif)
		   { 
		        $quali=getAfield($conn,"qualif_name","security.qualification","where qualif_id='$qualif' ");
    			$empqry.=" and qualification='$quali' ";
		   }
		   
		    if($doj)
		   { 
		   
		    if($dojsel==1)
			{
				$empqry.=" and djoin>'$doj' ";
			}
			else if($dojsel==2)
			{
				$empqry.=" and djoin>='$doj' and djoin<='$doj2' ";
			}
			else if($dojsel==3)
			{
				$empqry.=" and djoin<'$doj' ";
			}
		   }*/
		//   print($empqry);
$pdf_qry=pg_query($conn,$empqry);
$numrows=pg_num_rows($pdf_qry);
if($numrows>0)
{
	$pdf->SetFont('times','B','8');
	//$pdf->SetWidths(array(10,40,50,30,20,30));
	$pdf->SetWidths(array(8,20,20,25,20,20,10,20,20,10,20));
	$pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C'));
	$pdf->Row(array("Sl No.","Name","Designation","Address","Ph.No","Aadhar no","Blood Group","DOB","Date Of Join","Basic","Date of Retirement"),1);
	
	$sl=1;
	while($Rows=pg_fetch_object($pdf_qry))
	{
		$empname=$Rows->emp_name;
		$designation=$Rows->designation;
		$phone=$Rows->phone;
		$blood_group=$Rows->blood_group;
		$address=$Rows->address;
		$aadharno=$Rows->adhar_no;
		$basic=$Rows->basic;
		$dob=$Rows->dob;
		$dob=getdisplaydate($dob);
		$doj=$Rows->djoin;
		$doj=getdisplaydate($doj);
		$dor=$Rows->date_retirement;
		$dor=getdisplaydate($dor);
		$pdf->SetFont('','','8');
		$pdf->SetWidths(array(8,20,20,25,20,20,10,20,20,10,20));
		$pdf->SetAligns(array('L','L','L','L','L','L'));
		
		$pdf->Row(array($sl,$empname,$designation,$address,$phone,$aadharno,$blood_group,$dob,$doj,$basic,$dor),1);
		$sl++;
		$category=1;
	//}
	
	/*$pdf->SetFont('','B','8');
	$pdf->SetWidths(array(185,10));
	$pdf->SetAligns(array('C','C'));
	$pdf->Row(array("Total Quantity",$tot_qty),1);
	*/
	}
}
$pdf->output();
?>
