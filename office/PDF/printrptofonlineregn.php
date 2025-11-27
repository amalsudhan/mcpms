<?php
	 include("../office/Functions/sessincfn.php");
	 include('fpdf.php');
	 include("../office/dbconnect.php");
	 include("../web/function.php");
	 $connection=dbconnect();
	 $SelRegno=$GLOBALS['TempRegno'];
	 //require('fpdi1.1/fpdf.php');
	// print("Select Regno".$SelRegno);
	function nomineedet($memtype)
	{
		if($memtype=='1')
		{
			$Det="Yes";
		}
		else if($memtype=='2')
		{
			$Det="No";
		}
		return($Det);
	}
	$qry="select * from onlineregistration.registrationforonline where regno=$SelRegno";
	// print($qry);
	$rslt=pg_query($connection,$qry);
	if(pg_num_rows($rslt))
	{
		while($rows=pg_fetch_object($rslt))
		{
			$name=trim($rows->memname);
			$sex=trim($rows->sex);
			$caste=trim($rows->religion);
			$marital=$rows->matlid; 
			if($marital)
			{
				$SelQry="select marital from onlineregistration.maritalstatus where maritalid=$marital";
				//print($SelQry);
				$Selrslt=pg_query($connection,$SelQry);
				if(pg_num_rows($Selrslt))
				{
					$RW=pg_fetch_object($Selrslt);
					$MaritalStatus=$RW->marital;
				}
			}
			$EmployeeType=$rows->empidd;
			if($EmployeeType)
			{
				$SelQry="select emp from onlineregistration.empstatus where empid=$EmployeeType";
				//print($SelQry);
				$Selrslt=pg_query($connection,$SelQry);
				if(pg_num_rows($Selrslt))
				{
					$RW=pg_fetch_object($Selrslt);
					$EmpType=$RW->emp;
				}
			}
			$fatherorhusband=trim($rows->husbandfather);
			$relation=trim($rows->relationemp);
			if($fatherorhusband)
				$Guard=$fatherorhusband;
			if($relation)
				$Guard=$Guard."(".$relation.")";
			//print("TTTTTTtttt".$Guard);
			$periods=trim($rows->periods);
			$Designation=trim($rows->design);
			$subscription=$rows->subscription;
			$subscription=getdisplaydate($subscription);
			$regdate=$rows->regdate;
			$regdate=getdisplaydate($regdate);
			$joindate=$rows->joindate;
			$joindate=getdisplaydate($joindate);
			$district=$rows->disid;
			if($district)
			{
				$con="";
				$districtname=getnameofcode("onlineregistration.district1",$district,"distname","distcode",$con);
			}
			$taluk=$rows->talid;
			if($taluk)
			{
				$con=" and talukcode=$taluk";
				$TalukName=getnameofcode("onlineregistration.taluk1",$taluk,"talukname","talukcode",$con);
			}	
			$village1=$rows->vilid;
			if($village1)
			{
				$con=" and distcode=$district and talukcode=$taluk";
				$VillName=getnameofcode("onlineregistration.village1",$village1,"villagename","id",$con);
			}
			$otherwel=trim($rows->welfare);
			if($otherwel)
			{
				$con="";
				$OtherWelName=getnameofcode("onlineregistration.welfareboardeng",$otherwel,"welfarename","welfarecode",$con);
			}
			$memname1=trim($rows->memname1);
			//print("memname1------------".$memname1);
			$memage1=trim($rows->memage1);
			$memreln1=trim($rows->memrelation1);
			$memtype1=trim($rows->memnm1);
			if($memtype1) $memtype1=nomineedet($memtype1);
			$mempercent1=trim($rows->memprecentage1);
			
			$memname2=trim($rows->memname2);
			$memage2=trim($rows->memage2);
			$memreln2=trim($rows->memrelation2);
			$memtype2=trim($rows->memnm2);
			if($memtype2) $memtype2=nomineedet($memtype2);
			$mempercent2=trim($rows->mempercentage2);
			
			$memname3=trim($rows->memname3);
			$memage3=trim($rows->memage3);
			$memreln3=trim($rows->memrelation3);
			$memtype3=trim($rows->memnm3);
			if($memtype3) $memtype3=nomineedet($memtype3);
			$mempercent3=trim($rows->mempercentage3); 
			//print("mempercent3------------".$mempercent3);
			$memname4=trim($rows->memname4);
			$memage4=trim($rows->memage4);
			$memreln4=trim($rows->memrelation4);
			$memtype4=trim($rows->memnm4);
			if($memtype4) $memtype4=nomineedet($memtype4);
			$mempercent4=trim($rows->mempercentage4);
			
			$CurAddress=trim($rows->presentaddr);
			$PermantAddress=trim($rows->premanentadd);
			$DtOfBirth=$rows->dateofbirth;
			if($DtOfBirth) $DtOfBirth=getdisplaydate($DtOfBirth);
			$ShopRegno=$rows->shopregno;
			if($ShopRegno) 
			{
				$SelQry="select institutionname from registration.registration where regno='$ShopRegno'";
				//print($SelQry);
				$Selrslt=pg_query($connection,$SelQry);
				if(pg_num_rows($Selrslt))
				{
					$RW=pg_fetch_object($Selrslt);
					//$ShopName=$RW->institutionname;
				}			
			}
			class PDF extends FPDF
			{
				function Header()//Page header
				{
					global $cdate;
					$this->SetFont('Arial','',10);//Arial bold 15
					//$this->SetFillColor(214,214,171);
					$this->SetTextColor(0,0,0);
					$this->Cell(6);
					$this->Cell(199,12,'Kerala Shops and Commercial Workers Welfare Fund Board',0,1,'C',1);
					$this->Ln(8);
				}
				function Footer()//Page footer
				{
					$this->SetY(-15);//Position at 1.5 cm from bottom
					$this->SetFont('Arial','I',9);//Arial italic 8
					$this->SetTextColor(0,0,0);
					$this->Cell(6);
					$this->Cell(199,7,'Page '.$this->PageNo(),0,1,'C',0);
				}
			}
			
			$pdf=new PDF();
			$pdf->SetMargins(0,6,0);
			$pdf->SetFillColor(255,255,255);
			$pdf->AddPage();
			
			//$pdf->setrectangle();
			//$pdf->Ln(2);
			$pdf->SetFont('Times','UB',15);
			$pdf->SetTextColor(0,0,0);
			//Cell($w,$h=0,$txt='',$border=0,$ln=0,$align='',$fill=0,$link='')		
			$pdf->Cell('','','Online Member Registration Details','',1,'C');
			
			$pdf->Ln(9);
			$pdf->SetFont('Times','',10);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Member Name','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$name,'',1,'L');
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Registration Date','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$regdate,'','','L');
			$pdf->Cell(35,7,'','LTR',1,'');	
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Shop Name','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->SetFont('Times','',10);
			$pdf->Cell(70,7,': '.$ShopName,'','','L');
			$pdf->Cell(35,7,'','LR',1,'C');
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Designation','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$Designation,'','','L');
			$pdf->SetFont('Times','',10);
			$pdf->Cell(35,7,'( Affix recent ','LR',1,'C');
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'District','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$districtname,'','','L');
			$pdf->SetFont('Times','',10);
			$pdf->Cell(35,7,' photograph )','LR',1,'C');
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Taluk','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$TalukName,'','','L');
			$pdf->Cell(35,7,'','LR',1,'');
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Village','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$VillName,'','','L');
			$pdf->Cell(35,7,'','LBR',1,'');
				
			//$pdf->Ln(2);
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Gender','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$sex,'','','L'); 
			//$pdf->Cell(35,7,'','LBR',1,'');
			
			//$pdf->Ln(2); DtOfBirth $fatherorhusband $relation 
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Date Of Birth','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$DtOfBirth,'',1,'L'); 
			
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Father/Husband Name with Relation','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			if($fatherorhusband!="")
				$pdf->Cell(70,7,': '.$Guard,'',1,'L');
			else
				$pdf->Cell(70,7,': ','',1,'L');
			
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Religion','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$caste,'',1,'L'); 
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Marital Status','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$MaritalStatus,'',1,'L'); 
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Current Address','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$CurAddress,'',1,'L'); 
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Permanant Address','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$PermantAddress,'',1,'L'); 
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Length of Service (in months)','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$periods,'',1,'L'); 
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Employee / Self Employee','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$EmpType,'',1,'L'); 
			
			$pdf->SetFont('Times','I',11);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Details Of Membership in Other Welfare Board','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,'','',1,'L'); 
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Welfare Board','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$OtherWelName,'',1,'L'); 
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Joining Date','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0); 
			$pdf->Cell(70,7,': '.$joindate,'',1,'L'); 
			
			$pdf->SetFont('Times','',10);
			$pdf->Cell(60,7,'','','','L');			
			$pdf->Cell(30,7,'Subscription Paid Upto','','','R');
			$pdf->SetFont('Times','',12);
			$pdf->SetTextColor(0,0,0);
			$pdf->Cell(70,7,': '.$subscription,'',1,'L'); 
			
			//Cell($w,$h=0,$txt='',$border=0,$ln=0,$align='',$fill=0,$link='')
			$pdf->Ln(3);
			$pdf->SetFont('Times','I',13);
			$pdf->Cell(60,7,'','','','L');	
			$pdf->Cell(30,7,'Family Members Details','',1,'R');
			$pdf->Ln(3);
			$pdf->SetFont('Times','',10);
			$pdf->Cell(40,7,'','','','L');	
			$pdf->Cell(40,7,'Name',1,'','C');
			$pdf->Cell(17,7,'Age',1,'','C');
			$pdf->Cell(25,7,'Relation',1,'','C');
			$pdf->Cell(20,7,'Is Nominee',1,'','C');
			$pdf->Cell(37,7,'Percentage Of Amount',1,1,'C');
			
			$pdf->Cell(40,7,'','','','L');	
			$pdf->Cell(40,7,$memname1,1,'','L');
			$pdf->Cell(17,7,$memage1,1,'','C');
			$pdf->Cell(25,7,$memreln1,1,'','C');
			$pdf->Cell(20,7,$memtype1,1,'','C');
			$pdf->Cell(37,7,$mempercent1,1,1,'C');
			
			$pdf->Cell(40,7,'','','','L');	
			$pdf->Cell(40,7,$memname2,1,'','L');
			$pdf->Cell(17,7,$memage2,1,'','C');
			$pdf->Cell(25,7,$memreln2,1,'','C');
			$pdf->Cell(20,7,$memtype2,1,'','C');
			$pdf->Cell(37,7,$mempercent2,1,1,'C');
			
			$pdf->Cell(40,7,'','','','L');	
			$pdf->Cell(40,7,$memname3,1,'','L');
			$pdf->Cell(17,7,$memage3,1,'','C');
			$pdf->Cell(25,7,$memreln3,1,'','C');
			$pdf->Cell(20,7,$memtype3,1,'','C');
			$pdf->Cell(37,7,$mempercent3,1,1,'C');
			
			$pdf->Cell(40,7,'','','','L');	
			$pdf->Cell(40,7,$memname4,1,'','L');
			$pdf->Cell(17,7,$memage4,1,'','C');
			$pdf->Cell(25,7,$memreln4,1,'','C');
			$pdf->Cell(20,7,$memtype4,1,'','C');
			$pdf->Cell(37,7,$mempercent4,1,1,'C');
			
			$pdf->Ln(37);
			$pdf->Cell(150,7,'','','','L');	
			$pdf->SetFont('Times','',12);
			$pdf->Cell(37,7,'Signature Of Applicant','',1,'C');
			//print("mempercent3------------".$mempercent3);
			$pdf->Output();
		}
	}
	unset($GLOBALS["fcode"]);
?> 