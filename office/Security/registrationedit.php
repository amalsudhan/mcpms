<?php
include("../Functions/commonfns.php");
$conn=dbconnect();
if(!isset($_SESSION)) session_start();
{
	/////////////////////////////////////Edit on registration//////////////////////////////////////////
	{
	$id=$_REQUEST['data'];
	
	if($id)
	{
	$conn=dbconnect();
	//echo "hai".$id;
		
	$retarray41=array();
	
	
		
	$qry1="select * from patient.registration where regid=$id";
	
	$qresult=pg_query($conn,$qry1);
		
	while($result=pg_fetch_array($qresult))
	{
		$rid=$result['regid'];
		$reg=$result['regno'];
		
		$name=$result['patient_name'];
		$ag=$result['age'];
		$addr=$result['address'];
		$incm=$result['income'];
		$phn=$result['phoneno'];
		$sex=$result['sex'];
		$addt=$result['date_admission'];
		$dses=$result['diseas_det'];
		$ratncrd=$result['rationcard'];
		$email=$result['email'];
		$paysta=$result['pay_stst'];
		$image=$result['picture_name'];
		$disessel=$result['diseaseid'];
	}
	$disdate=getdisplaydate($addt);
	print("$reg|~%|~$name|~%|~$ag|~%|~$addr|~%|~$incm|~%|~$phn|~%|~$sex|~%|~$disdate|~%|~$dses|~%|~$dses|~%|~$rid|~%|~$ratncrd|~%|~$email|~%|~$paysta|~%|~$image|~%|~$disessel");
	}

}
}
///////////fetching the vital data///////////////////
$op=$_REQUEST['op'];
if($op)
{
	$tst_qry=pg_query($conn,"select * from patient.admission_record where op_regno='$op' and discharge_stat=0");
	if(!pg_num_rows($tst_qry))
	{
			$detqry="select * from patient.registration where regno='$op'";
			$detrslt=pg_query($conn,$detqry);
			if(pg_num_rows($detrslt))
			{
					if($detrow=pg_fetch_object($detrslt))
					{
							$id=$detrow->regid;
							$name=$detrow->patient_name;
							$age=$detrow->age;
							$sex=$detrow->sex;
							$address=$detrow->address;
							$ration=$detrow->rationcard;
							$income=$detrow->income;
							$phone=$detrow->phoneno;
					}
					$xyz=pg_query($conn,"select weight,height from patient.vital_data_record where regno= '$op' order by created asc");
					if($datrow=pg_fetch_object($xyz))
					{
							$wt=$datrow->weight;
							$ht=$datrow->height;
					}
					print("in|~%|~$id|~%|~$name|~%|~$age|~%|~$sex|~%|~$address|~%|~$ration|~%|~$income|~%|~$phone|~%|~$wt|~%|~$ht");
			}
			else
			{
				print("not|~%|~");
			}
	}
	else
	{
	print("out|~%|~");
	}
}
////////////////////////test data edit///////////////////////
$numtest=$_REQUEST['tdata'];
if($numtest)
{
	$chk_qry=pg_query($conn,"select * from parameter.laboratory_sub where lab_subid=$numtest");
	
	while($result=pg_fetch_object($chk_qry))
	{
			$id=$result->lab_subid;
			$tstyp=$result->main_labid;
			$test=$result->lab_desc;
			$unit=$result->lab_unit;
			$nrmlvlue=$result->lab_normal;
			$testrate=$result->lab_rate;
			$activeflag=$result->active;
	}
	print("$id|~%|~$tstyp|~%|~$test|~%|~$unit|~%|~$nrmlvlue|~%|~$testrate|~%|~$activeflag");
}

////////////fetchadmission form data////////////////
$admtn=$_REQUEST['admn_recordid'];
if($admtn)
{
	$tst_qry=pg_query($conn,"select * from patient.admission_record where recordid='$admtn' ");
	if($detrow=pg_fetch_object($tst_qry))
	{
			$id=$detrow->recordid;
			$admn_no=$detrow->admissionno;
			$admn_date=getdisplaydate($detrow->admissiondate);
			$op_no=$detrow->op_regno;
			
			$detqry="select * from patient.registration where regno='$op_no'";
			$detrslt=pg_query($conn,$detqry);
			if($detrow2=pg_fetch_object($detrslt))
			{
				$name=$detrow2->patient_name;
				$sex=$detrow2->sex;
				$age=$detrow2->age;
				$rationcard=$detrow2->rationcard;
				$income=$detrow2->income;
			}
			$guard_name=$detrow->name_guardian;
			$rel_guard=$detrow->relation_guardian;
			$height=$detrow->height;
			$weight=$detrow->weight;
			$present_address=$detrow->present_address;
			$present_pin=$detrow->present_pin;
			$present_telno=$detrow->present_telno;
			$present_email=$detrow->present_email;
			$perm_address=$detrow->perm_address;
			$perm_pin=$detrow->perm_pin;
			$perm_telno=$detrow->perm_telno;
			$perm_email=$detrow->perm_email;
			$mob1=$detrow->mob1;
			$mob2=$detrow->mob2;
			$mob3=$detrow->mob3;
			$mob2_name=$detrow->mob2_name;
			$mob2_relation=$detrow->mob2_relation;
			$mob3_name=$detrow->mob3_name;
			$mob3_relation=$detrow->mob3_relation;
			$prov_diagnosis=$detrow->prov_diagnosis;
			$rmtyp=$detrow->roomtypeid;
			$paysta=$detrow->pay_stat;
			
			
	}
	print("$id|~%|~$admn_no|~%|~$admn_date|~%|~$op_no|~%|~$name|~%|~$sex|~%|~$age|~%|~$rationcard|~%|~$income|~%|~$guard_name|~%|~$rel_guard|~%|~$height|~%|~$weight|~%|~$present_address|~%|~$present_pin|~%|~$present_telno|~%|~$present_email|~%|~$perm_address|~%|~$perm_pin|~%|~$perm_telno|~%|~$perm_email|~%|~$mob1|~%|~$mob2|~%|~$mob3|~%|~$mob2_name|~%|~$mob2_relation|~%|~$mob3_name|~%|~$mob3_relation|~%|~$prov_diagnosis|~%|~$rmtyp|~%|~$paysta");
}
$admissionformload=$_REQUEST['formloadop'];
if($admissionformload)
{
	$tst_qry=pg_query($conn,"select * from patient.admission_record where op_regno='$admissionformload' and discharge_stat=0");
	if(pg_num_rows($tst_qry))
	{
			$row=pg_fetch_object($tst_qry);
			$admission_no=$row->admissionno;
			$weight=$row->weight;
			$adndate=$row->admissiondate;
			
			$detqry="select * from patient.registration where regno='$admissionformload'";
			$detrslt=pg_query($conn,$detqry);
			if($detrow=pg_fetch_object($detrslt))
			{
					$id=$detrow->regid;
					$name=$detrow->patient_name;
					$age=$detrow->age;
					$sex=$detrow->sex;
					
			}
			$sqldise=pg_query($conn,"select * from patient.diseasedetails where ipno=$admission_no");
			if(pg_num_rows($sqldise))
			{
				while($dises=pg_fetch_array($sqldise))
				{
					$disesid=$dises['diseaseid'];
					$disesdetl.=$disesid."|*%|*";
				}
				//
			}
			$chk_qry=pg_query($conn,"select * from patient.admission_details where admission_no='$admission_no' ");
			if(pg_num_rows($chk_qry))
			{
				
				if($row=pg_fetch_array($chk_qry))
				{
						$fields=pg_num_fields($chk_qry);
						for($i=0;$i<$fields;$i++)
						{
							if($i==13 || $i==14 || $i==54)
							$row[$i]=getdisplaydate($row[$i]);
							$data.=$row[$i]."|~%|~";
						}
						$habit_qry=pg_query($conn,"select * from patient.habits where admissionid='$admission_no' order by habit asc ");
						while($hab=pg_fetch_array($habit_qry))
						{
								$habitid=$hab['habitid'];
								$habit=$hab['habit'];
								$qnty=$hab['qnty'];
								$hunit=$hab['hunit'];
								$othr_desc=$hab['other_desc'];
								$data.=$habitid.'|~%|~'.$habit.'|~%|~'.$qnty.'|~%|~'.$hunit.'|~%|~'.$othr_desc.'|~%|~';
						}
				}
				print("$admissionformload|~%|~$name|~%|~$age|~%|~$sex|~%|~$weight|~%|~$admission_no|~%|~$adndate|~%|~$data");
			}
			else
			{
			
			print("$admissionformload|~%|~$name|~%|~$age|~%|~$sex|~%|~$weight|~%|~$admission_no|~%|~$adndate|~%|~");
			}
		
		print("$disesdetl");
	}
	else
	{
		
		print("null|~%|~");
	}
}
//////////////////////////////////////////////////////////////////
$trtmentid=$_REQUEST['trtmnt'];
if($trtmentid)
{
	//$chk_qry=pg_query($conn,"select * from patient.admission_details where op_regno='$admissionformload' and discharge_stat=0");
	$trt_qry=pg_query($conn,"select * from patient.treatment where treatmentid=$trtmentid");
	if($trtresult=pg_fetch_object($trt_qry))
	{
			
			$tid=$trtresult->treatmentid;
			$dte=$trtresult->treatmentdate;
			
			$cmpl=$trtresult->complaint_investigation;
			$disdte=getdisplaydate($dte);
	}
	$trt_dt=pg_query($conn,"select * from patient.diet_details where treatmentid=$trtmentid order by foodtiming_id asc");
	
	while($dtresult=pg_fetch_object($trt_dt))
	{
		$fudtim=$dtresult->foodtiming_id;
		$dttype=$dtresult->diettype_id;
		$fdstat=$dtresult->diet_stat;
		$dietidfr=$dtresult->dietid;
		$fdnam=getAfield($conn,"fooditem","parameter.food_menu","where  foodid=$dttype");
		if($fud !=$fudtim)
		{
			$data.='|*%|*'.$fudtim.'|~%|~'.$dttype;
			$fud=$fudtim;
		}
		else
		$data .='|~%|~'.$dttype;
		$stafd .='|~%|~'.$fdstat;
		$fdnmdis .='|~%|~'.$fdnam;
		$dieti .='|~%|~'.$dietidfr;
	}
	$trt_trt=pg_query($conn,"select * from patient.treatment_details where treatmentid=$trtmentid order by treatment_time asc");
	while($trresult=pg_fetch_object($trt_trt))
	{
		$trt_time=$trresult->treatment_time;
		$trt_name=$trresult->treatmentname;
		$trtmdet=getAfield($conn,"treatment","parameter.treatment_master","where  treatmentid=$trt_name");
		$trtstatus=$trresult->treatment_stat;
		$spot=$trresult->spot_treatment;
		
		if($trt !=$trt_time)
		{
			$trtdata.='|*%|*'.$trt_time.'|~%|~'.$trt_name;
			$trt=$trt_time;
		}
		else
		$trtdata .='|~%|~'.$trt_name;
		$trtstatu.='|~%|~'.$trtstatus;
		$trtname.='|~%|~'.$trtmdet;
		$spotst.='|~%|~'.$spot;
	}
print("$tid|~%|~$disdte|~%|~$cmpl|#%|#$data|#%|#$trtdata|#%|#$trtstatu|#%|#$stafd|#%|#$trtname|#%|#$spotst|#%|#$fdnmdis|#%|#$dieti");
}
//////////////////////////////////////////////Investigation edit/////////////////////////////////////////
$invtestop=$_REQUEST['labtestnum'];
$invtestlbdt=$_REQUEST['labdattinv'];
if($invtestop && $invtestlbdt)
{
	$dislab=getdisplaydate($invtestlbdt);
	//$chk_qry=pg_query($conn,"select * from patient.admission_details where op_regno='$admissionformload' and discharge_stat=0");
	$lab_qry=pg_query($conn,"select * from patient.laboratory where op_ip_number=$invtestop and labdate='$invtestlbdt' order by main_labid");
	$qury=pg_query($conn,"select * from parameter.laboratory_main");
	$totRows=pg_num_rows($qury);
	
	while($labresult=pg_fetch_object($lab_qry))
	{
			
			$lid=$labresult->labtestid;
			$ldte=$labresult->labdate;
			$lbid=$labresult->labid;
			$disdte=getdisplaydate($ldte);
			$mnlid=$labresult->main_labid;
			$sblid=$labresult->sub_labid;
			$resst=$labresult->result_val;
			
			
			$loop.="|#%|#".$sblid."|~%|~".$resst;
		
		
		
	}
		print("$dislab|*%|*$loop");
	
		
	
}
///////////////////////////////////////////////////////Lab Test///////////////////////////////////////
$opnum=$_REQUEST['labtest'];
$labdted=$_REQUEST['labdatt'];

if($opnum && $labdted)
{
	$dislab=getdisplaydate($labdted);
	//$chk_qry=pg_query($conn,"select * from patient.admission_details where op_regno='$admissionformload' and discharge_stat=0");
	$lab_qry=pg_query($conn,"select * from patient.laboratory where op_ip_number=$opnum and labdate='$labdted' order by main_labid");
	$qury=pg_query($conn,"select * from parameter.laboratory_main");
	$totRows=pg_num_rows($qury);
	
	while($labresult=pg_fetch_object($lab_qry))
	{
			
			$lid=$labresult->labtestid;
			$ldte=$labresult->labdate;
			$lbid=$labresult->labid;
			$disdte=getdisplaydate($ldte);
			$mnlid=$labresult->main_labid;
			$sblid=$labresult->sub_labid;
			$resst=$labresult->result_val;
			
			
			$loop.="|#%|#".$mnlid."|~%|~".$sblid."|~%|~".$lid."|~%|~".$resst;
		
		
		
	}
		print("$opnum|*%|*$totRows|*%|*$dislab$loop|*%|*$lbid");
	
		
	
}

/////////parameter treatment loading//////
$trtdata=$_REQUEST['trtdata'];
if($trtdata)
{
	$chk_qry=pg_query($conn,"select * from parameter.treatment_master where treatmentid=$trtdata");
	
	while($result=pg_fetch_object($chk_qry))
	{
			$id=$result->treatmentid;
			$treatment=$result->treatment;
			$flag=$result->active;
			$rate=$result->treatmentcost;
	}
	print("$id|~%|~$treatment|~%|~$rate|~%|~$flag");
}
//////////////////find total treatment rate////////////////////
$trtrate=$_REQUEST['trtrate'];
$chkra=$_REQUEST['chklen'];
if($trtrate && $chkra)
{
	
	
	print("$trtrate|~%|~$chkra");
	
}
///////////////////////////Lab Result Edit//////////////////////////
$rsltnum=$_REQUEST['labrsltnum'];
$rsltdate=$_REQUEST['labrsltdt'];
if($rsltnum && $rsltdate)
{
	$lres_qry=pg_query($conn,"select * from patient.laboratory where op_ip_number=$rsltnum and result_date='$rsltdate' and paid_stat=1 order by labtestid");
	
	while($result=pg_fetch_object($lres_qry))
	{
			$id=$result->labtestid;
			$labid=$result->labid;
			$result_val=$result->result_val;
			//$rate=$result->treatmentcost;
			$loop.="|#%|#".$id."|~%|~".$result_val;
	}
	print("$loop");
}
////////////////////////////////////////load time select////////////////////////

?>
