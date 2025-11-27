<?php
include("../Functions/commonfns.php");
$conn=dbconnect();
if(!isset($_SESSION)) session_start();
{
	/////////////////////////////////////Edit on registration//////////////////////////////////////////
	$times=$_REQUEST['data'];
	if($times)
	{
	$retarray41=array();
	$retarray41="<div id='right_div'>
		<table  width='81%' class='tbldisy' cellpadding='3' cellspacing='3' border='0' align='center'>
		
		<tr>
			<td width='24%'></td>
			<td width='10%'>
			<select name='txtmed$times' id='txtmed$times'  autofocus='autofocus'>
	 <option value='0' selected='selected'>--Select--</option>
	";
		$qrymed="select * from parameter.medicine_details where status=1 order by medicine_name";
		$sql_med=pg_query($conn,$qrymed);
		while($medresult=pg_fetch_object($sql_med))
		{
			$medid=$medresult->medicineid;
			$medcne=$medresult->medicine_name;
			
			$retarray41=$retarray41."<option value='$medid'>$medcne</option>";
		}
	
	$retarray41=$retarray41."</select>
			
			</td>
			<td></td>
			<td width='23%' align='left'><input type='text' name='dos$times' id='dos$times' size='10'  maxlength='10'/></td>
			
			
		 <td width='50%' align='left'><input type='button' name='delet$times' id='delet$times' value='Delete' onclick='return decCount($times);'></td>
	</tr>
		
		</table>
		</div>
		";
	
		
		print("$retarray41");
	}
}
//////////////////////////////delete////////////////////////////
$deletedtl=$_REQUEST['datadelet'];
if($deletedtl)
{
	$retarray41=array();
	$retarray41="<div id='right_div'>
	</div>
		";
	print("$retarray41");
}
///////////////////////////////medicine edit////////////////////////////////
$med_id=$_REQUEST['medicid'];
if($med_id)
{
	$med_qry=pg_query($conn,"select * from patient.medicine_details where medicineid=$med_id order by medicineid");
	$meddte=getAfield($conn,"medicinedate","patient.medicine","where  medicineid=$med_id");
	$disdte=getdisplaydate($meddte);
	$retarray41=array();
	$timesno=1;
	while($medresult=pg_fetch_object($med_qry))
	{
			
			$medicin=$medresult->medid;
			$dose=$medresult->medicine_dos;
			$data.=$medicin.'|~%|~'.$dose.'|*%|*';
			
			$retarray41="<div id='right_div'>
		<table  width='81%' class='tbldisy' cellpadding='3' cellspacing='3' border='0' align='center'>
		
		<tr>
			<td width='24%'></td>
			<td width='10%'><select name='txtmed$timesno' id='txtmed$timesno'  autofocus='autofocus'>
	 <option value='0' selected='selected'>--Select--</option>
	";$qrymed="select * from parameter.medicine_details order by medicine_name";
		$sql_med=pg_query($conn,$qrymed);
		while($medresult=pg_fetch_object($sql_med))
		{
			$medid=$medresult->medicineid;
			$medcne=$medresult->medicine_name;
			
			$retarray41=$retarray41."<option value='$medid'>$medcne</option>";
		}
	
	$retarray41=$retarray41."</select></td>
			
			<td></td>
			<td width='23%'><input type='text' name='dos$timesno' id='dos$timesno' size='10'  maxlength='10'/></td>
			
			
		 <td width='50%'><input type='button' name='delet$timesno' id='delet$timesno' value='Delete' onclick='return decCount($timesno);'></td>
	</tr>
		
		</table>
		</div>
		";
		$timesno++;
		$dataret.='|~%|~'.$retarray41;
	}
	
	
		print("$disdte|*%|*$dataret|*%|*$timesno|#%|#$data|#%|#$med_id");
	
}


//////////////////////////////////////Attachement///////////////////////////////////////////////////////////////////////
	$attachtime=$_REQUEST['atchdata'];
	if($attachtime)
	{
	$retarray41=array();
	$retarray41="<div id='right_div'>
		<table  width='70%' class='tbldisy' cellpadding='3' cellspacing='0' border='0' align='center'>
		
		<tr class='darker'>
			<td align='center'><input name='txtflname$attachtime' type='text' id='txtflname$attachtime'/></td>
			<td width='25%' align='center'><input name='txtuploadfile$attachtime' type='file' id='txtuploadfile$attachtime'/></td>
			<td width='25%'><input type='button' name='delet$attachtime' id='delet$attachtime' value='Delete' onclick='return deleteattach($attachtime);'></td>
	</tr>
		
		</table>
		</div>
		";
	
		
		print("$retarray41");
	}
/////////////dlete///////////////////////
$deletedtdtil=$_REQUEST['attchdelet'];
if($deletedtdtil)
{
	$retarray41=array();
	$retarray41="<div id='right_div'>
	</div>
		";
	print("$retarray41");
}
////////////////////////////////////////attach update frm//////////////////////////////////////////////////
$oporip=$_REQUEST['opipnum'];
if($oporip)
{
	$med_qry=pg_query($conn,"select * from patient.attachdetails where op_ip_number=$oporip");
	//$meddte=getAfield($conn,"medicinedate","patient.attachdetails","where  medicineid=$med_id");
	
	$retarray41=array();
	$timesno=1;
	while($medresult=pg_fetch_object($med_qry))
	{
			
			$fileattch=$medresult->attach_file;
			$aatchname=$medresult->attach_name;
			$dte=$medresult->attach_date;
			$data.=$fileattch.'|~%|~'.$aatchname.'|*%|*';
			
			$retarray41="<div id='right_div'>
		<table  width='70%' class='tbldisy' cellpadding='3' cellspacing='0' border='0' align='center'>
		
		<tr class='darker'>
			<td align='center'><input name='txtflname$timesno' type='text' id='txtflname$timesno'/></td>
			<td width='25%' align='center'><input name='txtuploadfile$timesno' type='file' id='txtuploadfile$timesno'/></td>
			<td width='25%'><input type='button' name='delet$timesno' id='delet$timesno' value='Delete' onclick='return deleteattach($timesno);'></td>
	</tr>
		
		</table>
		</div>
		";
		$timesno++;
		$dataret.='|~%|~'.$retarray41;
	}
	$disdte=getdisplaydate($dte);
	
		print("$oporip|*%|*$dataret|*%|*$timesno|#%|#$data|#%|#$dte");
	
}
///////////////////////////feedback///////////////////////////
$fdbckid=$_REQUEST['feedbckid'];
if($fdbckid)
{
	$fed_qry=pg_query($conn,"select * from patient.feedback where feedid=$fdbckid");
	if($fedresult=pg_fetch_object($fed_qry))
	{
		$fdid=$fedresult->feedid;
		$date=$fedresult->feedbackdate;
		$disdate=getdisplaydate($date);
		$fdbck=$fedresult->feedback;
		$fdbckfil=$fedresult->filename;
	}
	print("$disdate|~%|~$fdbck|~%|~$fdbckfil|~%|~$fdid");
}
////////////////////parameter medicine///////////////////////
$medcupdata=$_REQUEST['medupid'];
if($medcupdata)
{
	$chk_qry=pg_query($conn,"select * from parameter.medicine_details where medicineid=$medcupdata");
	
	while($result=pg_fetch_object($chk_qry))
	{
			$id=$result->medicineid;
			$medicine=$result->medicine_name;
			$flag=$result->status;
			
	}
	print("$id|~%|~$medicine|~%|~$flag");
}
///////////////////////parameter add dietcount//////////////////////////
$dietupdata=$_REQUEST['dietupid'];
if($dietupdata)
{
	$chk_qry=pg_query($conn,"select * from parameter.diet_count where id=$dietupdata");
	
	while($result=pg_fetch_object($chk_qry))
	{
			$dietid=$result->id;
			$dietcnt=$result->dietcount;
			$dietdate=$result->effectivedate;
			$disdate=getdisplaydate($dietdate);
			$flag=$result->status;
			
	}
	print("$dietid|~%|~$dietcnt|~%|~$disdate|~%|~$flag");
}
///////////////////////////parameter add yoga fee//////////////
$ygachrupdata=$_REQUEST['yogachrupid'];
if($ygachrupdata)
{
	$chk_qry=pg_query($conn,"select * from parameter.yoga_charge where id=$ygachrupdata");
	
	while($result=pg_fetch_object($chk_qry))
	{
			$ygid=$result->id;
			$ygchrg=$result->yoga_charge;
			$ygdate=$result->effctivedate;
			$disdate=getdisplaydate($ygdate);
			$flag=$result->status;
			
	}
	print("$ygid|~%|~$ygchrg|~%|~$disdate|~%|~$flag");
}
/////////////////////machine status edit//////////////////////////////
$statidmac=$_REQUEST['machstat'];
if($statidmac)
{
	$stat_qry=pg_query($conn,"select * from patient.machine_status where statid=$statidmac");
	if($staresult=pg_fetch_object($stat_qry))
	{
		$staid=$staresult->statid;
		$date=$staresult->stat_date;
		$disdate=getdisplaydate($date);
		$machine=$staresult->machineid;
		$status=$staresult->machine_stat;
		$remrk=$staresult->remark ;
	}
	print("$disdate|~%|~$machine|~%|~$status|~%|~$remrk|~%|~$staid");
}
//////////////////Expected discharge////////////////////
$expectid=$_REQUEST['expecid'];
if($expectid)
{
	$exp_qry=pg_query($conn,"select * from patient.expect_discharge where expectid=$expectid");
	if($exresult=pg_fetch_object($exp_qry))
	{
		$exaid=$exresult->expectid;
		$date=$exresult->expect_date;
		$disdate=getdisplaydate($date);
		
	}
	print("$disdate|~%|~$exaid");
}
//////////////////Machine Update////////////////////
$machindup=$_REQUEST['setmacid'];
if($machindup)
{
	$mac_qry=pg_query($conn,"select * from parameter.machine_details where id=$machindup");
	if($mcresult=pg_fetch_object($mac_qry))
	{
		$mcid=$mcresult->id;
		$machin=$mcresult->machine;
		
		
	}
	print("$mcid|~%|~$machin");
}
//////////////////Food Ingredient Update////////////////////
$fdingid=$_REQUEST['upingid'];
if($fdingid)
{
	$fdin_qry=pg_query($conn,"select * from parameter.food_ingredient where fid=$fdingid");
	if($inresult=pg_fetch_object($fdin_qry))
	{
		$fdid=$inresult->fid;
		$fdmnid=$inresult->foodmenuid;
		$ingred=$inresult->ingredient;
		$qntit=$inresult->quantity;
		$unit=getAfield($conn,"unit","parameter.ingredient","where ingredient_id=$ingred");
		$unitdis=getAfield($conn,"unitname","parameter.food_unit","where unitid=$unit");
		
		
	}
	print("$fdid|~%|~$fdmnid|~%|~$ingred|~%|~$qntit|~%|~$unit");
}
/////////////Ingredient Unit update//////////////
$unitid=$_REQUEST['setuniid'];
if($unitid)
{
	$un_qry=pg_query($conn,"select * from parameter.food_unit where unitid=$unitid");
	if($unesult=pg_fetch_object($un_qry))
	{
		$funitid=$unesult->unitid;
		$funit=$unesult->unitname;
		
		
	}
	print("$funitid|~%|~$funit");
}
////////////////////////////fud ingredient name update///////////
$fdingidname=$_REQUEST['upingnmid'];
if($fdingidname)
{
	$fdin_qry=pg_query($conn,"select * from parameter.ingredient where ingredient_id=$fdingidname");
	if($inresult=pg_fetch_object($fdin_qry))
	{
		$fdid=$inresult->ingredient_id;
		$ingred=$inresult->ingredient_name;
		$unit=$inresult->unit;
		
		
	}
	print("$fdid|~%|~$ingred|~%|~$unit");
}
//////////////////change unit/////////////////
$unitchng=$_REQUEST['chngun'];
if($unitchng)
{
	$unitin=getAfield($conn,"unit","parameter.ingredient","where ingredient_id=$unitchng");
	$unitdis=getAfield($conn,"unitname","parameter.food_unit","where unitid=$unitin");
	print("$unitin|~%|~$unitdis");
}
?>