<?php
	if(!isset($_SESSION)) session_start();
	include("../Functions/commonfns.php");
	include("../System/headermaster.php");
	include("../cssncc/datepicker.css");
	include("../Security/loadajax.js");
	include("patientclass.php"); 
	include("../css/style.css");
	
	$conn=dbconnect();	
	$CurPage=basename($_SERVER['PHP_SELF']);
	
	$CurUsId=getCurUserId();
	if($CurUsId)$CurUrDist=getAfield($conn,"district","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_DistId']=$CurUrDist;
	if($CurUsId)$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	if($CurUsId)$CurUrOfftype=getAfield($conn,"officetypecode","security.officedetails","where officeid=$CurUrOffi");
	
	$roleid=$_SESSION['user_role'];
	$functid=17;
	
	if($functid)
	{
	//echo $prev_new=getAfield($conn,"functionid","security.privilagefunctions","where privid=$roleid");
		$sqlpr=pg_query($conn,"select * from security.privilagefunctions where privid=$roleid");
		$flagfunc=0;
		while($rolefn=pg_fetch_array($sqlpr))
		{
			$fnid=$rolefn['functionid'];
			if($fnid==$functid)
			{
				$flagfunc=1;
			}
		}
	
	}
	
	$flag=0;
	$curdate=date('d/m/Y');
	$search=isset($_REQUEST['txtser']) && $_REQUEST['txtser'] ? $_REQUEST['txtser'] : 0;
	if($search==0)
	{
		$search="";
	}
	$CurUsName=$_SESSION['kelerpuser'];
	$date=trim($_POST['txtdate']);
	$petint_name=pg_escape_string(trim($_POST['txtpname']));
	$age=pg_escape_string(trim($_POST['patage']));
	$petint_add=pg_escape_string(trim($_POST['txtpaddress']));
	$pati_incom=pg_escape_string(trim($_POST['income']));
	$op_num=pg_escape_string(trim($_POST['txtopno']));
	$gender=pg_escape_string(trim($_POST['selpgender']));
	$petint_phn=pg_escape_string(trim($_POST['phoneno']));
	$disease=isset($_POST['textarea']) && $_POST['textarea'] ?pg_escape_string( trim($_POST['textarea']) ): "";
	$UsId=pg_escape_string(trim($_POST['hidUId']));
	$email=pg_escape_string(trim($_POST['emailtxt']));
	$ratncrd=pg_escape_string(trim($_POST['ration']));
	$uid1=pg_escape_string(trim($_POST['fuid1']));
	$uid2=pg_escape_string(trim($_POST['suid1']));
	$uid3=pg_escape_string(trim($_POST['tuid1']));
	$uid_number=$uid1.$uid2.$uid3;
	//echo $uid_number;
	$pay_date=getdbdate($date);
	
	$disessel=pg_escape_string(trim($_POST['seldise']));
	if($disessel && $disessel==1)///condition of other diseases
	{
		$pdf_dis=$disease;
	}
	else if($disessel)
	{
		$pdf_dis=getAfield($conn,"diseasename","parameter.op_disease","where diseaseid=$disessel");
	}
	///////////////recipt///////////////////
	
	//////////////////////////////
	
	$reciptNumber=generatereciptnum(); 
	
	//echo $reciptNumber;
	
	/*********************************************************************************/	
		$cyear=date(Y);
		$cmnth=date(m);
		// $cmnth=04;
		if($cmnth<4)
		{
		 $finyear=$cyear-1;
		}
		else
		{
		  $finyear=$cyear;
		}
		$ad_sql=pg_query($conn,"select max(opserial) as ipserial from patient.registration where finyear='$finyear'");
		$ad_sql_rslt=pg_fetch_object($ad_sql);
		$ip_serial=$ad_sql_rslt->ipserial;
		if($ip_serial)
		{
			$nxt_ipserial1=$ip_serial+1;
			$nxt_ipserial = str_pad($nxt_ipserial1, 6, 0, STR_PAD_LEFT);
		}
		else
		$nxt_ipserial='000001';
		
		$op_numbr='1'.$cyear.$cmnth.$nxt_ipserial;
		/**********************************************************************/
			



////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



 // You can set the value however you like.
//$Lmt=rowlimit();
$FromSelVal=isset($_REQUEST['hidFromSel']) && $_REQUEST['hidFromSel'] ? $_REQUEST['hidFromSel'] : 0; 
	$GgloSel=isset($_REQUEST['gloSel']) && $_REQUEST['gloSel'] ? $_REQUEST['gloSel'] : ""; 
	$FirstReg=isset($_REQUEST['txtEntVal']) && $_REQUEST['txtEntVal'] ? $_REQUEST['txtEntVal'] : 0;
	
	
	$ActType=isset($_REQUEST['radioacttype']) && $_REQUEST['radioacttype'] ? $_REQUEST['radioacttype'] : "";
	
	if(isset($_REQUEST['cmbmaxrowdisplay']))
	{
		$_SESSION['maxrowdisplay']=$_REQUEST['cmbmaxrowdisplay'];
	}
	else
	{
	  $_SESSION['maxrowdisplay']=10;
	}
	
	$Lmt=$_SESSION['maxrowdisplay'];
	$gloSortBy=isset($_REQUEST['SortBy']) && $_REQUEST['SortBy'] ? $_REQUEST['SortBy'] : "";
	$gloOrd=isset($_REQUEST['ord']) && $_REQUEST['ord'] ? $_REQUEST['ord'] : "";
	if($gloSortBy && $gloOrd) 
	{
		$_SESSION['Labour_OrderBy']=$gloSortBy;
		$_SESSION['Labour_Ord']=$gloOrd;
		if($gloSortBy==$_SESSION['Labour_preOrdBy'])
		{
			if($_SESSION['Labour_preOrd']=="asc") 
				$_SESSION['Labour_Ord']="desc";
			else 
				$_SESSION['Labour_Ord']="asc";
		}
	}
if($_POST['btnSave']=="Save")
{
	$nameimge=$_POST['hididimge'];
	if($nameimge)
	{
	$dataURL = str_replace('data:image/png;base64,', '', $nameimge);
	$dataURL = str_replace(' ', '+', $dataURL);
	$image = base64_decode($dataURL);
	$filename = 'newImage.png';
	
		$PhotoPath = "../uploads/images/";
		//$filename=basename( $_FILES['txtuploadfile'.$i]['name']); 
		//echo "filename=$filename\n";
		$opipnum=$op_num;
		$attchid=getNextIndex($conn,"regid","patient.registration");
		$n=($attchid+1)%5000;
		$yy=floor($n/100)+11;
		$mm=$n%100+100;
		//$filename=basename( $_FILES['transfile']['name']); 	
		if($filename)
		{
			//$filesize=$_FILES['txtuploadfile'.$i]['size'];
			$filetype='image/png';
			//echo "filesize=$filesize\n";
			//echo $filetype;
			$_SESSION['filetype']=$filetype;
			if(file_exists($PhotoPath.$yy)) 
			{
				$target_path=$PhotoPath.$yy."/";
				
			}
			else
			{ 
				mkdir($PhotoPath.$yy);				
				$target_path=$PhotoPath.$yy."/";
				//print("<br>targetpath 1----------------".$target_path);
			}
			
			if(file_exists($PhotoPath.$yy."/".$mm)) 
				$target_path = $PhotoPath.$yy."/".$mm."/";
			else  
			{ 
				mkdir($PhotoPath.$yy."/".$mm);
				$target_path = $PhotoPath.$yy."/".$mm."/"; 
			}
			if(file_exists($PhotoPath.$yy."/".$mm."/".$opipnum)) 
				$target_path = $PhotoPath.$yy."/".$mm."/".$opipnum."/";
			else  
			{ 
				mkdir($PhotoPath.$yy."/".$mm."/".$opipnum);
				$target_path = $PhotoPath.$yy."/".$mm."/".$opipnum."/"; 
			}
			$PhotoPathOnly=$target_path;
			$_SESSION['PhotoPath']=$PhotoPathOnly;
			
			//$PhotoTempNm=getTempFileid();
				/*if($PhotoTempNm)
				{
					$PhotoTempNm=$PhotoTempNm.$FileExtn;
				}
				$target_path = $target_path . $PhotoTempNm;*/
			$exts=findexts ($filename);
			$insname=$opipnum.'_'.'phto'.'.'.$exts;
			$_SESSION['txtuploadfile']=$insname;
			$target_path = $target_path.$insname;// basename( $_FILES['transfile']['name']);
			//echo $insname;
			$_SESSION['imgpath6']= $target_path;
			file_put_contents($target_path, $image);
			//move_uploaded_file($_FILES['txtuploadfile'.$i]['tmp_name'], $target_path);


	}
}



		if (isset($_POST['select1'])) 
		{
   			
			
			if($date && $petint_name && $age && $petint_add && $op_num && $gender && $petint_phn)
			{
				
				if($_SESSION['txtuploadfile'])$insname=$_SESSION['txtuploadfile'];
				if($_SESSION['PhotoPath'])$PhotoPathOnly=$_SESSION['PhotoPath'];
				
				
				$filenam=$PhotoPathOnly.$insname;
				
					
					$save= new Patient();
					$amnt=10;
					$nameimge=$_POST['hididimge'];
					$paytp=1;
					$mes=InsertQry($conn,"patient.payments","op_ip_number,pay_type,payable_amount,paid_amount,payment_date,payment_userid,receiptno","$op_num,$paytp,$amnt,$amnt,'$pay_date',$CurUsId,$reciptNumber");
					$paymentid=getAfield($conn,"paymentid","patient.payments","where receiptno=$reciptNumber");
					if($nameimge)
					{ 
						$msg=$save->save_Patient($nxt_ipserial,$finyear,$op_num,$petint_name,$age,$petint_add,$pati_incom,$petint_phn,$gender,$date,$disease,$CurUsId,$ratncrd,$email,$filenam,$disessel,$uid_number,$paymentid);
					}
					else
					{	
						$filenam="";
						$msg=$save->save_Patient($nxt_ipserial,$finyear,$op_num,$petint_name,$age,$petint_add,$pati_incom,$petint_phn,$gender,$date,$disease,$CurUsId,$ratncrd,$email,$filenam,$disessel,$uid_number,$paymentid);
					}
					if($mes==true)
					{
					$_SESSION['addrs1']=$petint_add;
					print("<script>window.open('opticket.php?numbr='+'$op_num'+'&name='+'$petint_name'+'&age='+'$age'+'&incom='+'$pati_incom'+'&gendr='+'$gender'+'&dises='+'$pdf_dis'+'&date='+'$date'+'&rtncrd='+'$ratncrd'+'&eml='+'$email'+'&incom='+'$pati_incom');</script>");
					print("<script>window.open('regfepay.php?numbr='+'$op_num'+'&name='+'$petint_name'+'&amont='+'$amnt'+'&date='+'$date'+'&recipt='+'$reciptNumber');</script>");
					print("<script>window.open('barcodegen.php?numbr='+'$op_num');</script>");
					print("<script>alert('Successfully registered & Op Number is : '+'$op_num'); window.parent.location.href='registration.php';</script>");
					}
					else
					{
						print("<script>alert('Registration Failed ... Please Try again!!!!!'); window.parent.location.href='registration.php';</script>");
					}
			}
		}
		else
		{
			print("<script>alert('Please Pay Registration Fee!!');</script>");
		}
}
if($_POST['btnSave']=="Update")
{


	$nameimge=$_POST['hididimge'];
	$dataURL = str_replace('data:image/png;base64,', '', $nameimge);
	$dataURL = str_replace(' ', '+', $dataURL);
	$image = base64_decode($dataURL);
	$filename = 'newImage.png';
	$insname=$_POST['hidimgedit'];
	//echo "hi".$insname;
if($nameimge)
{
	if($insname)
	{
			$opipnum=$op_num;
			$exts=findexts ($filename);
			
			//$_SESSION['txtuploadfile']=$insname;
			$target_path = $insname;// basename( $_FILES['transfile']['name']);
			
			$_SESSION['imgpath6']= $target_path;
			file_put_contents($target_path, $image);
			//move_uploaded_file($_FILES['txtuploadfile'.$i]['tmp_name'], $target_path);

	}
	else
	{

		$PhotoPath = "../uploads/images/";
		//$filename=basename( $_FILES['txtuploadfile'.$i]['name']); 
		//echo "filename=$filename\n";
		$opipnum=$op_num;
		$attchid=getNextIndex($conn,"regid","patient.registration");
		$n=($attchid+1)%5000;
		$yy=floor($n/100)+11;
		$mm=$n%100+100;
		//$filename=basename( $_FILES['transfile']['name']); 	
		if($filename)
		{
			//$filesize=$_FILES['txtuploadfile'.$i]['size'];
			$filetype='image/png';
			//echo "filesize=$filesize\n";
			//echo $filetype;
			$_SESSION['filetype']=$filetype;
			if(file_exists($PhotoPath.$yy)) 
			{
				$target_path=$PhotoPath.$yy."/";
				
			}
			else
			{ 
				mkdir($PhotoPath.$yy);				
				$target_path=$PhotoPath.$yy."/";
				//print("<br>targetpath 1----------------".$target_path);
			}
			
			if(file_exists($PhotoPath.$yy."/".$mm)) 
				$target_path = $PhotoPath.$yy."/".$mm."/";
			else  
			{ 
				mkdir($PhotoPath.$yy."/".$mm);
				$target_path = $PhotoPath.$yy."/".$mm."/"; 
			}
			if(file_exists($PhotoPath.$yy."/".$mm."/".$opipnum)) 
				$target_path = $PhotoPath.$yy."/".$mm."/".$opipnum."/";
			else  
			{ 
				mkdir($PhotoPath.$yy."/".$mm."/".$opipnum);
				$target_path = $PhotoPath.$yy."/".$mm."/".$opipnum."/"; 
			}
			$PhotoPathOnly=$target_path;
			$_SESSION['PhotoPath']=$PhotoPathOnly;
			
			//$PhotoTempNm=getTempFileid();
				/*if($PhotoTempNm)
				{
					$PhotoTempNm=$PhotoTempNm.$FileExtn;
				}
				$target_path = $target_path . $PhotoTempNm;*/
			$exts=findexts ($filename);
			$insname=$opipnum.'_'.'phto'.'.'.$exts;
			$_SESSION['txtuploadfile']=$insname;
			$target_path = $target_path.$insname;// basename( $_FILES['transfile']['name']);
			//echo $insname;
			$_SESSION['imgpath6']= $target_path;
			file_put_contents($target_path, $image);
			//move_uploaded_file($_FILES['txtuploadfile'.$i]['tmp_name'], $target_path);

			//echo $target_path;
	}



}



	}
	
		if($date && $petint_name && $age && $petint_add && $op_num && $gender)
		{
			$update= new Patient();
			if($nameimge)
			{
				$msg=$update->update_Patient($UsId,$petint_name,$age,$petint_add,$pati_incom,$petint_phn,$gender,$date,$disease,$CurUsId,$ratncrd,$email,$target_path,$disessel);
			}
			else
			{
				$target_path="";
				$msg=$update->update_Patient($UsId,$petint_name,$age,$petint_add,$pati_incom,$petint_phn,$gender,$date,$disease,$CurUsId,$ratncrd,$email,$target_path,$disessel);
			}
			print("<script>alert('$msg');</script>");
		}
}
/*if(isset($_POST['btncancel']))
{
		
		//$delete= new Patient();
		//$msg=$delete->delete_Patient($UsId);
			
}		*/

?>

<script type="text/javascript">

// Put event listeners into place
window.addEventListener("DOMContentLoaded", function() {
	// Grab elements, create settings, etc.
	var canvas = document.getElementById("canvas"),
		context = canvas.getContext("2d"),
		video = document.getElementById("video"),
		videoObj = { "video": true },
		errBack = function(error) {
			console.log("Video capture error: ", error.code); 
		};

	// Put video listeners into place
	if(navigator.getUserMedia) { // Standard
		navigator.getUserMedia(videoObj, function(stream) {
			video.src = stream;
			video.play();
		}, errBack);
	} else if(navigator.webkitGetUserMedia) { // WebKit-prefixed
		navigator.webkitGetUserMedia(videoObj, function(stream){
			video.src = window.webkitURL.createObjectURL(stream);
			video.play();
		}, errBack);
	}
	else if(navigator.mozGetUserMedia) { // Firefox-prefixed
		navigator.mozGetUserMedia(videoObj, function(stream){
			video.src = window.URL.createObjectURL(stream);
			video.play();
		}, errBack);
	}
	/*
	  navigator.getMedia =  (navigator.getUserMedia ||
                         navigator.webkitGetUserMedia ||
                         navigator.mozGetUserMedia ||
                         navigator.msGetUserMedia);
	navigator.getMedia(
    {
      video: true,
      audio: false
    },
    function(stream) {
      if (navigator.mozGetUserMedia) {
        video.mozSrcObject = stream;
      } else {
        var vendorURL = window.URL || window.webkitURL;
        video.src = vendorURL.createObjectURL(stream);
      }
      video.play();
    },
    function(err) {
      console.log("An error occured! " + err);
    }
  );*/
	// Trigger photo take
	document.getElementById("snap").addEventListener("click", function() {

	context.drawImage(video, 0, 0, 100, 100);
	var image = new Image();
	image.src = canvas.toDataURL("image/png");
	

	var canvasData = canvas.toDataURL("image/png");
	document.getElementById("hididimge").value=canvasData;

	
});



}, false);

</script>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html >
<head>
<link type="text/css" rel="stylesheet" href="../css/nccstyle.css">
<title>Nature Cure Hospital</title>
<script type="text/javascript" src="../js/snccjsfns.js">

	

</script>
<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>

<script src="../Security/loadajax.js"></script>
<style type="text/css"> 
@import url("../js/jscalendar/calendar-win2k-cold-2.css"); 
</style>
<script type="text/javascript">

function checkvalidat()
{
	
	btn=document.getElementById("btnSave");
	var fe=document.frm.select1.value;
	
	 if(!document.frm.txtpname.value.trim())
	{
		alert("Please Enter Patient Name");
		document.frm.txtpname.focus();
		return false;
	}
	else if(!document.frm.txtdate.value.trim())
	{
		alert("Please Choose a Date from Calender OR Enter a valid Date");
		document.getElementById("txtdate").focus();
		return false;
	}
	else 
	if(!document.frm.patage.value.trim())
	{
		alert("Please Enter Patient Age");
		document.frm.patage.focus();
		return false;
	}
	else if(document.frm.selpgender.value==0)
	{
		alert("Please Choose a Gender ");
		document.frm.selpgender.focus();
		return false;
	}
	else if(!document.frm.txtpaddress.value.trim())
	{
		alert("Please Enter Adress ");
		document.frm.txtpaddress.focus();
		return false;
	}
	else if(!document.frm.phoneno.value.trim())
	{
		alert("Please Enter Phone Number ");
		document.frm.phoneno.focus();
		return false;
	}
	else if(document.frm.fuid1.value.trim() || document.frm.suid1.value.trim() || document.frm.tuid1.value.trim())
	{
		var uid1=document.frm.fuid1.value.trim();
		var uid2=document.frm.suid1.value.trim();
		var uid3=document.frm.tuid1.value.trim();
		var uid_num=uid1+uid2+uid3;
		var len=uid_num.toString().length;
		if(len<12)
		{
			alert("Please Enter Your 12  Digit UID Number ");
			document.frm.select1.focus();
			return false;
		}
	}
	else if(document.frm.select1.checked ==false)
	{
		alert("Please Pay Registration Fee ");
		document.frm.select1.focus();
		return false;
	}
	else
	{
			var button_name = btn.value;
			var  val = show_confirm(button_name);
			
			if(val==true)
			{
				return true;
			}
			else return false;
	}
	//else return false;
}




var digits = "0123456789";
// non-digit characters which are allowed in phone numbers
var phoneNumberDelimiters = "()- ";
// characters which are allowed in international phone numbers
// (a leading + is OK)
var validWorldPhoneChars = phoneNumberDelimiters + "+";
// Minimum no of digits in an international phone no.
var minDigitsInIPhoneNumber = 7;

function isemail(val)
{
	//alert(val);
	if(val)
	{
		if(echeck(val)==false)
		{
				document.frm.emailtxt.value="";
				document.frm.emailtxt.focus();
		}
	}
}

function isnumber1(s)
{  
	//var s=document.frm.income.value;
	
	 var i;
	
    for (i = 0; i < s.length; i++)
    {   
        // Check that current character is number.
        var c = s.charAt(i);
        if ((c < "0") || (c > "9"))
		{
		alert("Enter a valid Ration card Number..!!") ;
		document.frm.ration.value="";
		return false;
		}
    }
    // All characters are numbers.
	if(s.length>10)
	{
		alert("Maximum 10 Digit is possible");
		document.frm.income.value="";
	}
    return true;
}

function govalidation()
{
	
	var Phone=document.frm.phoneno.value;
	//alert(Phone);
	if ((Phone==null)||(Phone=="")){
		alert("Please Enter your Phone Number")
		document.frm.phoneno.focus();
		return false
	}
	if (checkInternationalPhone(Phone)==false){
		alert("Please Enter a Valid Phone Number")
		document.frm.phoneno.value=""
		Phone.focus()
		return false
	}
	return true
}
function checkInternationalPhone(strPhone){
var bracket=3
strPhone=trim(strPhone)
if(strPhone.indexOf("+")>1) return false
if(strPhone.indexOf("-")!=-1)bracket=bracket+1
if(strPhone.indexOf("(")!=-1 && strPhone.indexOf("(")>bracket)return false
var brchr=strPhone.indexOf("(")
if(strPhone.indexOf("(")!=-1 && strPhone.charAt(brchr+2)!=")")return false
if(strPhone.indexOf("(")==-1 && strPhone.indexOf(")")!=-1)return false
s=stripCharsInBag(strPhone,validWorldPhoneChars);
if(s.length>11)
{
	alert("Maximum 11 Digit is possible");
	document.frm.phoneno.value="";
}
return (isPhoneInteger(s) && s.length >= minDigitsInIPhoneNumber);
}
function stripCharsInBag(s,bag)
{

	var i;
    var returnString ="";
    // Search through string's characters one by one.
    // If character is not in bag, append to returnString.
    for (i = 0; i < s.length; i++)
    {   
        var c = s.charAt(i);
        if (bag.indexOf(c) == -1) returnString += c;
    }
    return returnString;
}
function isPhoneInteger(s)
{
	
   var i;
    for (i = 0; i < s.length; i++)
    {   
        // Check that current character is number.
        var c = s.charAt(i);
        if (((c < "0") || (c > "9"))) return false;
    }
    // All characters are numbers.
    return true;
}

function isnumber()
{  
	var s=document.frm.income.value;
	
	var rslt=isNaN(s);
	//alert(rslt);
	if(rslt==true)
	{
		
	
		alert("Income Must Be Number..!!") ;
		document.frm.income.value="";
		return false;
	}
   
    // All characters are numbers.
	if(s.length>10)
	{
		alert("Maximum 10 Digit is possible");
		document.frm.income.value="";
	}
    return true;
}
function isAge()
{  
	var s=document.frm.patage.value;

	 var i;
	
    for (i = 0; i < s.length; i++)
    {   
        // Check that current character is number.
        var c = s.charAt(i);
        if ((c < "0") || (c > "9"))
		{
		alert("Please Enter A valid Age !!") ;
		document.frm.patage.value="";
		//document.getElementById('patage').focus();
		document.frm.patage.focus();
		///document.frm.patage.select();
		return false;
		}
    }
	if(s>120)
	{
		alert("Please Enter A valid Age !!") ;
		document.frm.patage.value="";
		//document.getElementById('patage').focus();
		document.frm.patage.focus();
		return false;
		
	}
   else
	if(s.length>3)
	{
		alert("Maximum 3 Digit is possible");
		
		document.getElementById('patage').focus();
		
		return false;
	}
	else 
	return true;
}




function btnclear1()
{
	//document.getElementById('hidimgedit').value="";
		//document.getElementById('btnSave').value="Save";
		document.location.href="registration.php"
		
		
		
}

function show_confirm(button_name)
{
	if(button_name == "Save")
		var r=confirm("Do you want to Save ..?");
	else if(button_name == "Update")
		var r=confirm("Do you want to Update ..?");
	else if(button_name == "Delete")
		var r=confirm("Do you want to Delete ..?");
	
	if (r==true)
		return true;
	else
		return false;
}
function sbtForm(page,val,totalrec)
{
	var recno=parseInt(document.frm.txtEntVal.value);
	//var Tot=parseInt(document.frm.hidTotDisp.value);
	if(!recno) 
		return false
	else if(!totalrec) 
		return false
	else if(val=="next" || val=="last")
	{
		if(recno>totalrec)
		{
			alert("There are only "+totalrec+" Records")
			return false
		}
		else
		{
			document.frm.action=page+"?gloSel="+val
			document.frm.submit()
		}
	}
	else
	{
		document.frm.action=page+"?gloSel="+val
		document.frm.submit()
	}
}
function loadother_dis()
{
	
	var dis=document.getElementById('seldise').value;
	//alert(dis);
	if(dis==1)
	{
			document.getElementById('othr_dis_lab').style.display="";
			document.getElementById('othr_dis_desc').style.display="";
	}
	else
	{
			document.getElementById('othr_dis_lab').style.display="none";
			document.getElementById('othr_dis_desc').style.display="none";
	}
}

function sbtForm4Serch(val)
{
	
	
	
	var val1=document.frm.txtser.value;
	
	
	document.frm.submit()
	
	document.frm.txtser.value=val1;
	
	
}
function shwvde()
{
	var chk=document.getElementById('chkphto').checked;
	
	if(chk==true)
	{
		document.getElementById('vidid').style.display="";
	}
	else
	{
		document.getElementById('vidid').style.display="none";
	}
	
	
}
function ChangeOnEnter(event, target,val) { 
	var len=val.length; 
	if(len==3)  
document.getElementById(target).focus(); 
return false; 
} 
function stringchknum(vlue,idv)
{
	if (isNaN(vlue))
	{
		document.getElementById(idv).value="";
		alert("Only Numbers are Possible");
		return false;
	}
	else
	{
		return true;
	}
}
</script>

</head>

<body>
<form id="frm" name="frm" method="post" action="">
<input type="hidden" name="hidimgedit" id="hidimgedit" value="">
<input type="hidden" name="hidUId" id="hidUId" value="<?php echo $UsId ?>"/> 
<?php
MasterPageHeader("../");?>
<?php //PlaceBackIcon("secuindex.php","../"); ?>
<br/><br/><br/><br/><br/>
<?php
if($flagfunc)
{
?>
<input type="hidden" name="hididimge" id="hididimge" value="">
<table width="100%">
<tr>
<td align="center" colspan="6">
Take Photo<input type="checkbox" name="chkphto" id="chkphto" onClick="return shwvde();"></td>
</tr>

<tr style="display:none " id="vidid"><td align="center" colspan="6">
<video id="video" width="200" height="200" autoplay="true"></video>
<input type="button" id="snap" value="Snap Photo">

</td>
</tr>

</table>

<table  width="80%" class="tb_main" cellpadding="3" cellspacing="3" border="0" align="center">
  
  <tr class="headerrow">
    <td colspan="6" align="center" ><b>PATIENT REGISTRATION</b></td>
  </tr>
 
  
  <tr>
    <td class="font_style">&nbsp;</td>
    <td nowrap="nowrap" class="font_style">&nbsp;</td>
    <td  >&nbsp;</td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td >&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td width="8%" class="font_style">&nbsp;</td>
    <td width="22%" nowrap="nowrap" class="font_style">PatientName &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td  ><input type="text" maxlength="40" tabindex="1" name="txtpname" style="width:165px; height:20px;" id="txtpname" autofocus="autofocus" class="textboxsmall" <?php print(" value='$txtempname'");?> /></td>
    
	<td class="font_style" nowrap="nowrap">Expected Date   Of Admission&nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td><span class="font_style">
      <input type="text" tabindex="2" name="txtdate" id="txtdate" class="textboxvrysmall" maxlength="10" onBlur="checkDate(this);" value="<?php  print ($curdate);?>"/>
    &nbsp;<img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal5"/>
	<script type="text/javascript">
	Calendar.setup({
	inputField : "txtdate",
	ifFormat : "%d/%m/%Y",
	button : "cal5"
	}); 
	</script></span></td>
	 <td width="7%" class="font_style" align="left"><canvas id="canvas" width="100" height="100" name="canvas"></canvas></td>
  </tr>
  <tr>
    <td class="font_style">&nbsp;</td>
    <td nowrap="nowrap" class="font_style">Patient Age &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td  ><input type="text"  onKeyPress="return numeric(event);" tabindex="3" size="5" name="patage" id="patage" min="1" max="120"  maxlength="3" onBlur="return isAge(); " /></td>
    <td class="font_style" nowrap="nowrap">Patient Gender &nbsp;<span class="mandatry"><font  color="#FF0000">*&nbsp;</font></span></td>
    <td  ><select name="selpgender" tabindex="4" id="selpgender" required="required" onChange="">
	  <option value="0" selected="selected">--Select--</option>
	<?php
		$qrygen="select * from parameter.gender";
		$conn=dbconnect();	
		$sql_gen=pg_query($conn,$qrygen);
		while($gend=pg_fetch_array($sql_gen))
		{
			$genid=$gend['genderid'];
			$gendr=$gend['gender'];
			
			echo "<option value=$genid>$gendr</option>";
		}
	?>
    </select></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style">&nbsp;</td>
	<td width="22%" rowspan="2" nowrap="nowrap" class="font_style">Patient Address &nbsp;<span class="mandatry"><font  color="#FF0000">*</font></span></td>
    <td width="23%" rowspan="2"  ><textarea tabindex="5" style="width:165px; height:55px;" name="txtpaddress" id="txtpaddress" class="textboxsmall" maxlength="200"><?php if($txtempaddress) print("$txtempaddress");?></textarea>      <label></label>    </td>
    <td  rowspan="2" class="font_style" nowrap="nowrap"><p>Phone Number &nbsp;<span class="mandatry"><font  color="#FF0000">*</font></span></p>
      <p>E-Mail ID </p></td>
    <td  rowspan="2"><p>
      <input type="text" style="width:165px; height:20px;" size="22" tabindex="6" onKeyPress="return numeric(event);"  name="phoneno" id="phoneno"  maxlength="11"    onchange="return govalidation();"/>
    </p>
      <p>
        <input type="text" style="width:165px; height:20px;" size="22" tabindex="7" name="emailtxt" maxlength="50" id="emailtxt"  onchange="return isemail(this.value);"/>  
          </p></td>
    <td width="7%" rowspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td class="font_style">&nbsp;</td>
    </tr>
    
  
  
  <tr>
    	<td height="28" class="font_style">&nbsp;</td>
    <td class="font_style" nowrap="nowrap">&nbsp;</td>
    <td>&nbsp;</td>
    <span >
    <td id="othr_dis_lab"  width="18%"  class="font_style" nowrap="nowrap"><span ></span></td>
    <td  id="othr_dis_desc" width="22%" ></td>
	
    <td>&nbsp;</td>
  </tr>
  
  <tr align="center">
    <td colspan="6" align="center">  	</td>
  </tr>
  <tr>
    <td height="34">&nbsp;</td>
    <td>&nbsp;</td>
    <td colspan="3" align="center" >
	
	<input type="submit" tabindex="13" name="btnSave" id="btnSave" value="Save" class="btnstyle" onClick="return checkvalidat();">
    <input type="reset" tabindex="14" name="btncancel2" value="Clear" class="btnstyle"  onclick="return btnclear1();"/>
   <?php ?>
	  </div>	   </td>
	<td>&nbsp;</td>
  </tr>
</table>
<br />
<br />
<?php
		
		$FromSel=isset($_REQUEST['fromSelect']) && $_REQUEST['fromSelect'] ? $_REQUEST['fromSelect'] :0;
	$List=isset($_POST['btnList']) ? 1 :0;
	$ListAll=isset($_POST['btnListAll']) ? 1 :0;
	$Title="Search for ";
	/////////// For Pagination
		$Qry="select * from patient.registration ";
		$TotalRows=pg_num_rows(pg_query($conn,$Qry));
		$_SESSION['STotRows']=$TotalRows;
		
		if(!isset($_SESSION['BalRows'])) $_SESSION['BalRows']=$TotalRows;

		setOffSetAndBalanceRows($GgloSel,$FirstVal,$Lmt,$Lmt,$TotalRows);

		if($search)
		{
			$con=" where regno=$search";
			$Qry=$Qry.$con;
			//msgprint($Qry);
		}
//////////////////////////////////////////////////$_SESSION['Labour_Ord']="desc"////////////////////////////////////////////////////////////////////////////
	
		$Qry.=" order by date_admission desc,regid desc";
	

	if($_SESSION['Type_OrderBy']) $_SESSION['Type_preOrdBy']=$_SESSION['Type_OrderBy'];
	if($_SESSION['Type_Ord']) $_SESSION['Type_preOrd']=$_SESSION['Type_Ord'];
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


		
		
		
		setOffSetAndBalanceRows($GgloSel,$FirstReg,$Lmt,$Lmt,$TotalRows);
		
		$offset=$_SESSION['SOffset'];
		//echo $offset;
	
	$Qry=$Qry." offset ".$_SESSION['SOffset']." limit $Lmt";
	
	//msgprint($Qry);
	$reslt=pg_query($conn,$Qry);
		$FColor="#FFFFFF";
 if($TotalRows){		
	?><table width="75%" border="0" align="center" cellpadding="0" cellspacing="2" style="border-color:#299FA9">
      <tr>
    <th colspan="7" bgcolor="#4d3319" align="left">
	<?php
	$FColor="#FFFFFF";
	displayRptButtons_teaked($_SESSION['SOffset'],$TotalRows,$_SESSION['BalRows'],$_SESSION['STotRows'],"registration.php",$FColor,$Lmt,$_SESSION['maxrowdisplay'],$search);
?>	</th>
    </tr>




  <tr bgcolor="#4d3319" class="tdth">
    <th width="64"  class="tdth"><div align="center">Sl No </div></th>
    <th width="149" class="tdth" align="center">OP Number</th>
    <th width="224" class="tdth" align="center">Patient Name</th>
    <th width="128" class="tdth" align="center">Gender </th>
	<th width="138" class="tdth" align="center">Age </th>
    <th width="128" class="tdth" align="center">Reg date </th>
    <th width="106" class="tdth"><div align="center">Edit</div></th>
</tr>
  
 <?php

   // $SQR=pg_query($conn,"select * from patient.registration  order by regid desc");

	$SlNo=1;
	$color="#C0D5DA";
	while($rs=pg_fetch_object($reslt))
	{
	
		$regid=$rs->regid;
		$opn=$rs->regno;
		$name=$rs->patient_name;
		$genid=$rs->sex;
		$ag=$rs->age;
		$gender=getAfield($conn,"gender","parameter.gender","where genderid=$genid");
		$datead=$rs->date_admission;
		$addte=getdisplaydate($datead);
		
		if($color=="#C0D5DA")
		{
			$color="#ecc6d9";
		}
		else
		{
			$color="#C0D5DA";
		}
		/*if($UserSta==0) $BgColor='#FFFFFF';
		else if($BgColor=='#C0D5DA') $BgColor='#A6B9D0';
		else $BgColor='#C0D5DA';*/
 ?>
 
  <tr bgcolor="<?php echo $color ?>">
    <td class="tdtr" valign="middle" align="center"><?php print("$SlNo");?></td>
    <td width="149" class="tdtr" align="center" valign="middle"><?php print("$opn");?></td>
    <td width="224" class="tdtr" align="center" valign="middle"><?php print("$name");?></td>
    <td width="128" class="tdtr" align="center" valign="middle"><?php print("$gender");?></td>
	<td width="138" class="tdtr" align="center" valign="middle"><?php print("$ag");?></td>
    <td align="center" class="tdtr" valign="middle"><?php print("$addte");?></td>
    <td valign="middle" class="tdtr" align="center" ><img src="../images/bedit.png" title="Click for Edit" <?php print("onClick='Callregistrationedit($regid)'"); ?>/></td>
  </tr>
  <?php 
	  $SlNo++;
  }
  }?>
</table>

</form>
<?php
}
else
{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
}
?>
<?php
 //msgalert($mes);
  DesignBy("../");
?>

</body>
</html>

