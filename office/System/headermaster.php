<?php
//include('../agent.php');

function MasterPageHeader($filepath)
{
//unset($_SESSION['shift_id_sess']);
$curdate=date('d/m/Y');
$curtime=date('h:i:s a');
if(!isset($_SESSION)) session_start();
if(!$_SESSION['kelerpuser'])
	print("<meta http-equiv='refresh' content='0;url=".$filepath."index.php'>");
	else
	{
 ?>
     <style type="text/css">
#menumcpms
 {
	position:relative;
	width:100%;
	height:auto;

	 }
#menumcpms li
{
	list-style:none;
	float:left;
	text-align:center;
	margin-left:1%;
	margin-top:2%;
	padding:1px;
	width:80px;
	height:32px;
	font-size:12px;
	font-weight:bold;
	color:#FFFFFF;
	cursor:pointer;
	font-family:Verdana, Arial, Helvetica, sans-serif;
	border-top-right-radius:25px;
	border-bottom-left-radius:25px;
	border-top-left-radius:25px;
	border-bottom-right-radius:25px;
	-webkit-box-shadow: 0 10px 6px -6px #777;
	   -moz-box-shadow: 0 10px 6px -6px #777;
	        box-shadow: 0 10px 6px -6px #777;
	        box-shadow: 0 10px 6px -6px #777;
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#b4ddb4+0,83c783+17,52b152+33,008a00+62,005700+99,002400+100 */
background: #b4ddb4; /* Old browsers */
background: -moz-linear-gradient(top, #b4ddb4 0%, #83c783 17%, #52b152 33%, #008a00 62%, #005700 99%, #002400 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top, #b4ddb4 0%,#83c783 17%,#52b152 33%,#008a00 62%,#005700 99%,#002400 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom, #b4ddb4 0%,#83c783 17%,#52b152 33%,#008a00 62%,#005700 99%,#002400 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#b4ddb4', endColorstr='#002400',GradientType=0 ); /* IE6-9 */
}
#menumcpms li p
{
margin-top:10%;
}

#menumcpms li:hover
{


background: rgba(98,125,77,1);
background: -moz-linear-gradient(left, rgba(98,125,77,1) 0%, rgba(86,143,36,1) 100%);
background: -webkit-gradient(left top, right top, color-stop(0%, rgba(98,125,77,1)), color-stop(100%, rgba(86,143,36,1)));
background: -webkit-linear-gradient(left, rgba(98,125,77,1) 0%, rgba(86,143,36,1) 100%);
background: -o-linear-gradient(left, rgba(98,125,77,1) 0%, rgba(86,143,36,1) 100%);
background: -ms-linear-gradient(left, rgba(98,125,77,1) 0%, rgba(86,143,36,1) 100%);
background: linear-gradient(to right, rgba(98,125,77,1) 0%, rgba(86,143,36,1) 100%);
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#627d4d', endColorstr='#568f24', GradientType=1 );


}
#menumcpms ol
{
	list-style:none;
	float:left;
	text-align:center;
	margin-left:1%;
	margin-top:2%;
	padding:1px;
	width:80px;
	height:32px;
	font-size:12px;
	font-weight:bold;
	color:#000000;
	cursor:pointer;
	font-family:Verdana, Arial, Helvetica, sans-serif;
	border-top-right-radius:25px;
	border-bottom-left-radius:25px;
	border-top-left-radius:25px;
	border-bottom-right-radius:25px;
	-webkit-box-shadow: 0 10px 6px -6px #777;
	   -moz-box-shadow: 0 10px 6px -6px #777;
	        box-shadow: 0 10px 6px -6px #777;

/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#c9de96+18,398235+99 */
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#b4df5b+0,b4df5b+100;Green+Semi+Flat */
background: #b4df5b; /* Old browsers */
background: -moz-linear-gradient(top, #b4df5b 0%, #b4df5b 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top, #b4df5b 0%,#b4df5b 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom, #b4df5b 0%,#b4df5b 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#b4df5b', endColorstr='#b4df5b',GradientType=0 ); /* IE6-9 */

}
#menumcpms ol p
{
margin-top:10%;
}
#menumcpms ol:hover
{
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#fefcea+0,f1da36+100;Gold+3D */
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#f1e767+0,feb645+100;Yellow+3D */
/* Permalink - use to edit and share this gradient: http://colorzilla.com/gradient-editor/#bfd255+0,8eb92a+50,9ecb2d+100 */
background: #bfd255; /* Old browsers */
background: -moz-linear-gradient(top, #bfd255 0%, #8eb92a 50%, #9ecb2d 100%); /* FF3.6-15 */
background: -webkit-linear-gradient(top, #bfd255 0%,#8eb92a 50%,#9ecb2d 100%); /* Chrome10-25,Safari5.1-6 */
background: linear-gradient(to bottom, #bfd255 0%,#8eb92a 50%,#9ecb2d 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#bfd255', endColorstr='#9ecb2d',GradientType=0 ); /* IE6-9 */
color:#FFFFFF;
}
</style>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $_SESSION['projname']; ?></title>
<link type="text/css" rel="stylesheet" <?php print("href=\"".$filepath."cssncc/style.css\"");?>>
<link type="text/css" rel="stylesheet" href="<?php print($filepath)?>css/style_tab.css">
<script type="text/javascript" src="<?=$filepath?>js/script.js"></script>
<script type="text/javascript" src="<?=$filepath?>snccjsfns.js"></script>
<script type="text/javascript" src="<?=$filepath?>nccjs/SpryTabbedPanels.js"></script>
 <style type='text/css'>
          <?php
          for ($i=0; $i<=600; $i++) {
             echo "#time$i {
                position: absolute;
                visibility: hidden;
                -moz-animation: time$i 1s;
                -moz-animation-delay: " . $i . "s;
                }";
             if ($i == 600) {
                echo "@-moz-keyframes time$i {
                   0%     { visibility: visible;}
                   100%    { visibility: visible;}
                   }";
				   /* Chrome, Safari, Opera */
				 echo "@-webkit-keyframes time$i {
					 0%     { visibility: visible;}
					   100%    { visibility: visible;}
				}";
				/* Standard syntax */
				 echo "@keyframes time$i {
					 0%     { visibility: visible;}
					   100%    { visibility: visible;}
				}";
             }
             else {
                echo "@-moz-keyframes time$i {
                   0%     { visibility: visible;}
                   100%    { visibility: hidden;}
                   }";
				    echo "@-webkit-keyframes time$i {
					 0%     { visibility: visible;}
					   100%    { visibility: hidden;}
				}";
				/* Standard syntax */
				 echo "@keyframes time$i {
					 0%     { visibility: visible;}
					   100%    { visibility: hidden;}
				}";
             }
          }
    ?>
       </style>
<style type="text/css">
.txtbox {width:175px;}
.add {color: #663366; font-weight: bold; font-size: 9px; font-family:Tahoma;
}
.style96 {color: #CC0000; font-family: tahoma; font-weight: bold; font-size: 13px; }
a:link {
		text-decoration: none;
		color:#000000;
	}
	a:visited {
		text-decoration: none;
		color:#000000;
	}
	a:hover {
		text-decoration: none;
		color:#000000;
	}
	a:active {
		text-decoration: none;
		color:#000000;
	}
	a.subhead:link, a.subhead:visited
	{
		color:#000011;
		font-weight: bold;
		text-decoration:none;
		font-size:13px;
		font-family:Tahoma;
		cursor:pointer;
	}
	a.subhead:hover
	{
		color:#000011;
		font-weight: bold;
		text-decoration:none;
		font-size:13px;
		font-family:Tahoma;
		cursor:pointer;
	}
	.legend
	{
	font:14px bold Arial, Helvetica, sans-serif;
	color:#137E1E;
	font-weight:bold;
	}
	.fieldset
	{
	width:100%;
	border-style: solid;
	border-width:thin;
	border-color:#9E9E9E;
	}
.button
{
	font-size: 12px;
	color: #000000;
	font-family:tahoma;
	background-color: #F9F2E3;
	font-weight: bold;
}
.fieldsetstyle1
{
 background-color:#F3F3F3;
 border-color:#CC6666;
 border-width:2px;
 border-style:solid;
}
.legendstyle
{
 background-color: #FFFFFF;
 border-color:#CC6666;
 border-width:2px;
 border-style:solid;
}

.fieldsetstyle11 {
background-color:#F2F2F2;
border-color:#F1E0BC;
border-width:1px;
border-style:solid;
}
.style34 {font-family: Tahoma; color: #000033; font-weight: bold; font-size: 12px; }
.style35 {color: #000033}
.txtbox {width:175px;}

.clsdiv {
color: #993300;
width: 245px;
white-space: normal;
}
.textstyle { font-size: 12px; font-weight: bold; font-family:Tahoma;}

.style34 {font-family: Tahoma; color: #000033; font-weight: bold; font-size: 12px; }
.style35 {color: #000033}

.font2 {font:10px  Arial, Helvetica, sans-serif;
color:#9A6801;
font-weight:bold;
}
.style97 {color: #FF0033}
.style98 {color: #FF0000}

table.stats
{text-align: center;
font-family: Verdana, Geneva, Arial, Helvetica, sans-serif ;
font-weight: normal;
font-size: 11px;
color: #fff;

background-color: #666;
border: 0px;
border-collapse: collapse;
border-spacing: 0px;}

table.stats td
{background-color: #CCC;
color: #000;
padding: 4px;
text-align: center;
border: 1px #fff solid;}

table.stats td.hed
{background-color: #804040;
color: #fff;
padding: 4px;
text-align: center;
border-bottom: 2px #fff solid;
font-size: 12px;
font-weight: bold;}
</style>
<link rel="stylesheet" href="<?=$filepath?>css/style.css" type="text/css" />
<link rel="stylesheet" href="<?=$filepath?>css/nccstyle.css" type="text/css" />

<style type="text/css">
ul.menu {list-style:none; margin:0; padding:0}
ul.menu * {margin:0; padding:0}
ul.menu a {display:block; color:#000; text-decoration:none}
ul.menu li {position:relative; float:left; margin-right:2px}
ul.menu ul {position:absolute; left:0; background:#d1d1d1; display:none; opacity:0; list-style:none}
ul.menu ul li {position:relative; border-bottom:0.5px solid #CCC;border-top:0.5px solid #CCC; border-top:none; width:125px; margin:0}
ul.menu ul li a {display:block; padding:3px 7px 5px; background-color:#5AC872}
ul.menu ul li a:hover {background-color:#5AC872}
ul.menu ul ul {left:125px; top:-1px}
ul.menu .menulink {border:0px solid #aaa; padding:5px 7px 7px; font-weight:bold;
 color:#FFFFFF; border-right:1px solid #FFF;
 width:125px} /*120px*/
ul.menu .menulink:hover, ul.menu.menuhover {color:#0033FF;}
ul.menu .sub {background-color:#3AB254;}
ul.menu .mainmenulink {border:0px solid #aaa; padding:5px 7px 7px; font-weight:bold;
 color:#FFFFFF; border-right:1px solid #FFF;
 width:125px} /*120px*/
ul.menu .mainmenulink:hover, ul.menu.menuhover {color:#0033FF;}
</style>

<script type="text/javascript" src="<?=$filepath?>js/date.js"></script>
<script type="text/javascript" src="<?=$filepath?>js/basiccalendar.js"></script>

<style type="text/css">
<!--
body {
	font: 100% Verdana, Arial, Helvetica, sans-serif;

	margin: 0; /* it's good practice to zero the margin and padding of the body element to account for differing browser defaults */
	padding: 0;
	text-align: left; /* this centers the container in IE 5* browsers. The text is then set to the left aligned default in the #container selector */
	color: #000000;
	position: relative;
	font:11px Verdana,Arial;
}
html, body {
  height: 100%;
}
<!--background: #FFFFFF;-->

.oneColLiqCtrHdr #container {
	width: 100%;  /* this will create a container 80% of the browser width */
	height:100%;
	background: #FFFFFF;
	margin: 0 auto; /* the auto margins (in conjunction with a width) center the page */
	border: 1px solid #000000;
	text-align: left; /* this overrides the text-align: center on the body element. */
}
.oneColLiqCtrHdr #header {
	background:#FFF;
	padding: 0 0px 0 0px;  /* this padding matches the left alignment of the elements in the divs that appear beneath it. If an image is used in the #header instead of text, you may want to remove the padding. */
}
.oneColLiqCtrHdr #header h1 {
	margin: 0; /* zeroing the margin of the last element in the #header div will avoid margin collapse - an unexplainable space between divs. If the div has a border around it, this is not necessary as that also avoids the margin collapse */
	padding: 0px 0; /* using padding instead of margin will allow you to keep the element away from the edges of the div */
}
.oneColLiqCtrHdr #mainContent {
	/*padding: 0 20px;*/
	background: #FFFFFF;
	/* min-height: 100%;*/

}
#mainContent, #footer {
	position: relative;
}

.oneColLiqCtrHdr #footer {
	padding: 0 10px; /* this padding matches the left alignment of the elements in the divs that appear above it. */
	background:#DDDDDD;

	 width: 95%;

  border-top: 1px solid #fff;
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
   font-size:12px;
  color:#663;

}
* html #footer {
  position: absolute;
  width: 100%;/*IE5.5*/
  bottom: -382px;
  left: -6px;
  overflow: visible;
}

.oneColLiqCtrHdr #footer p {
	margin: 0; /* zeroing the margins of the first element in the footer will avoid the possibility of margin collapse - a space between divs */
	padding: 0px 0; /* padding on this element will create space, just as the the margin would have, without the margin collapse issue */
}-->
a{
color:darkblue;
border-style:none;
}

a:hover{
color:red;
}
</style>
<script>
function showmenu(menuval,filepath)
{
	/*var obj=document.getElementById(menuval);
	obj.style.borderStyle='groove';*/

//agent.call('','menucall','callbackmenu',menuval)
if (menuval.length==0)
  {
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {

  if(xmlhttp.readyState==4 && xmlhttp.status==200 )//|| xmlhttp.status==404)
    {
		var pa=filepath+"System/home.php";
		window.location.href=pa;
    }
  }

xmlhttp.open("GET",filepath+"System/assignmenu.php?q="+menuval,true);
xmlhttp.send();
}
// JavaScript Document
function sbtForm(page,val,totalrec)
{
	//echo "hai"
	var recno=parseInt(document.frm.txtEntVal.value)
	//alert(recno);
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
			//alert("hey"+totalrec);
			document.frm.submit()
		}
	}
	else
	{
		document.frm.action=page+"?gloSel="+val
		document.frm.submit()
	}
}
</script>
</head>
<?php
//echo 'kelerpuser'.$_SESSION['kelerpuser'];

	$CurUsName=$_SESSION['kelerpuser'];
	$CurPage=basename($_SERVER['PHP_SELF']);
	$CurUsId=getCurUserId();
	$Cuid=$CurUsId;
	$conn=dbconnect();

	//echo 'CurUsId==='.$CurUsId;
	if($CurUsId)
	{

	$Seatid=1;
	if(!$_SESSION['Seatid']) $_SESSION['Seatid']=$Seatid;
	else  $_SESSION['Seatid']=$_SESSION['Seatid'];
	$Seatid=$_SESSION['Seatid'];
	$_SESSION['seat_id_sess']=$Seatid;
	$CurUrOffi=getAfield($conn,"offid","security.userdetails","where userid=$CurUsId");
	$_SESSION['kelerp_OffId']=$CurUrOffi;
	$CurUsType=getAfield($conn,"usrtype","security.userdetails","where userid=$CurUsId");
    $CurEmpName=getAfield($conn,"employeename","security.userdetails","where userid=$CurUsId");
   	$Desigid=getAfield($conn,"designation","security.userdetails","where userid=$CurUsId");
	$Desig=getAfield($conn,"designation","security.designation","where desigid=$Desigid");
	$user_offtype_id=$_SESSION['office_type'];
	$sel_officeid=$_SESSION['office_id'];
	if($sel_officeid)
	$UsrOffi=strtoupper(getAfield($conn,"category","security.officetype","where catid=$user_offtype_id"));
	else if($CurUrOffi && $_SESSION['user_role']==1000)
	$UsrOffi=strtoupper(getAfield($conn,"category","security.officetype","where catid=$CurUrOffi"));
	if($user_offtype_id==3 && $sel_officeid)
	{
	$counterid=getAfield($conn,"counter_index","security.officedetails","where officeid=$sel_officeid");
	$_SESSION['counter_id']=$counterid;
	$UsrOffi=getAfield($conn,"counter_name","parameter.counter_m","where counter_index=$counterid");

	}


}
//////////////////////////////////////////////////////
	 if(!$_SESSION['ModuleSel'])
	 {
	 if($user_offtype_id)
		$_SESSION['ModuleSel']=getAfield($conn,"moduleid","system.moduleassign","where officetypeid=$user_offtype_id and status=1 order by moduleid");
		else if ($_SESSION['user_role']==1000)
		$_SESSION['ModuleSel']=	4;//admin module
	 }
    $Sessionmoduleid=$_SESSION['ModuleSel'];
?>
<body class="oneColLiqCtrHdr" >
<div >
<table border="1" width="100%" background="#FFFFFF" ><tr><div style="margin-left:-3%;"><div style="margin-left:0%; ">
<?php
	//$Qry="select modulename,modulefilepath,id from kelerp.modulemaster  where id in(select moduleid from kelerp.activemodules where activeflag=1) order by module_order";
  $set_flag="";
	if($Seatid)
	{
		if($user_offtype_id)
		{//

	 $Qry="select modulename,modulefilepath,id from system.modulemaster
	where id in(select moduleid from system.activemodules where activeflag=1 and moduleid in (select moduleid from system.moduleassign where officetypeid=$user_offtype_id and status=1))
	order by module_order";//and id='2'and (id in(select distinct(moduleid) from security.privilagefunctions where privid='$role_id' and status='1') or id in(select distinct(moduleid) from security.functionasgnseat where seatid='$Seatid')) or  id='5'
		}
		else
		{

	$Qry="select modulename,modulefilepath,id from system.modulemaster
	where id in(select moduleid from system.activemodules where activeflag=1)
	order by module_order";//and id in(select distinct(moduleid) from security.functionasgnseat where seatid='$Seatid')  or  id='5'
		}
	$SelExc=pg_query($conn,$Qry);
	$i=1;
	while($rslt=pg_fetch_object($SelExc))
	{
	$Selmodule=$rslt->modulename;
	$imagfilepath=$rslt->modulefilepath;
	//print "file path===".$imagfilepath;
	$SelModuleid=$rslt->id;
	//$_SESSION['Ncc_ModuleSelid']=$SelModuleid;
  //print $filepath.$imagfilepath;
?>



    <?php
	if($Sessionmoduleid==$SelModuleid)//$_SESSION['Ncc_ModuleSel']=='file'
	 {
		?>
        <a href="#" <?php print("onclick=\"showmenu('$SelModuleid','$filepath')\""); ?> title="<?php print($Selmodule); ?>"><ul id="menumcpms"><ol><p><?php print($Selmodule); ?> </p></li></ul></a>
        <!-- <div class="menun"><img id=<?php print($SelModuleid); ?>  src="<?php print($filepath.$imagfilepath);?>"      style="border-style:groove; border-color:#000000" width="60" height="50"  > </div>-->
        <?php
	 }
	 else
	 {
		?>
         <a href="#" <?php print("onclick=\"showmenu('$SelModuleid','$filepath')\""); ?> title="<?php print($Selmodule); ?>"><ul id="menumcpms"><li><p><?php print($Selmodule); ?></p></li></ul></a>
        <!-- <div class="toolbar"><img id=<?php print($SelModuleid); ?> src="<?php print($filepath.$imagfilepath);?>" alt="<?php print($Selmodule); ?>"  style="border-style:hidden;border-color:#FFFFFF" width="60" height="50" > </div>-->
        <?php
	 }
	?>

	<?php }//while
	$pname=$_SESSION['projname'];
	$Bannerimg=getBanner($pname);//get banner
	//$Bannerimg=getBanner("Law Automation & Monitoring System");//get banner
?>

 </div> <div align="right" style="margin-top:0%"> <img src="<?php print($filepath.$Bannerimg);?>" width="300px" height="75px"/></div>
    </div> </tr></table>
      <div id="menubar" style="width:100%; background:#3AB254; top:0; bottom:0; left:0; right:0;">
	<table width="100%" border="0">
	<tr><td width="3%" style="border-right:1px solid #FFFFFF;"><a href="<?php echo $filepath.'System/home.php';?>">
	<img border="0" <?php print("src=\"".$filepath."images/module/Home.png\"");?> width="30" height="30" title="Home"/></a></td>
	<td width="94%" align="left" ><ul class="menu" id="menu">
     <?php
	 //mainmenu($Sessionmoduleid);
 //////////////////////////////Main menu add//////////////////////////
	if($Sessionmoduleid)
	{
	$Qry2="select mainmenuname,mainmenuid,mainmenufilename from system.mainmenu  where moduleid=$Sessionmoduleid and activeflag=1 order by menu_order,mainmenuid";
	// print $Qry2;
	$SelExc2=pg_query($conn,$Qry2);
	$i=1;
	while($rslt2=pg_fetch_object($SelExc2))
	{
		 $mainmenu=$rslt2->mainmenuname;
		 $mainmenuid=$rslt2->mainmenuid;
		 $mainmenufile=$rslt2->mainmenufilename;//file name eg:notice.php
		 //echo ++$j;

		 ?>
			<li><a href="<?php if($mainmenufile) print($filepath.$mainmenufile); else print("#");?>" class="mainmenulink"><?php print($mainmenu);?></a>

            <?php
			   ////////////////////////////Sub menu addition//////////////////////////
			if($mainmenuid)
			{

			  $Sel2="select submenuid,submenuname,submenufilename from system.submenu where mainmenuid=$mainmenuid and moduleid=$Sessionmoduleid and activeflag=1 order by  menu_order,mainmenuid";
			//print  $Sel2;

			  $Es2=pg_query($conn,$Sel2);
			  $Numrws=pg_num_rows($Es2);
			  if($Numrws)
			  {
			      print("<ul>");
				  while($Rs2=pg_fetch_object($Es2))
				   {
					   $Submenuid=$Rs2->submenuid;
					   $SubmenuName=$Rs2->submenuname;
					   $Subfilename=$Rs2->submenufilename;
					  $encripted_value=base64_encode($Submenuid.'@'.$mainmenuid.'@'.$Sessionmoduleid);
				?>
		  <li> <a href="<?php print($filepath.$Subfilename.'?pstr='.$encripted_value);?>" class="menulink"><?php print($SubmenuName);?></a></li>
				<?php
				   }?>
				  </ul>
			<?php }
			}//num
			?>

            </li>
		<?php

		 //print "<br/>".$Sel2;
	 $i++;}

	 ?>
</ul></td><td width="3%" align="right"><a href="<?php echo $filepath.'Security/logout.php';?>"><img border="0" <?php print("src=\"".$filepath."images/module/Exit.png\"");?> width="30" height="30" title="Log Out" /></a></td>
</tr>
</table>
<script type="text/javascript">
	var menu=new menu.dd("menu");
	menu.init("menu","menuhover");
</script>
</div>
<?php
	 } ?>
	<table width="100%"  bgcolor="#FCFCFC" align="left" border="0">
	<tr>
	  <td width="23%" rowspan="2" align="center" nowrap="nowrap"><div align="center"><font class="cndispHear">Office</font><br/><font class="cndispNorl"><?php print($UsrOffi); ?></font><font class="cndispHear">&nbsp;</font></div></td>
	  <td width="19%" align="left" nowrap="nowrap"><div align="center"><font class="cndispHear">Date</font><br/><font class="cndispNorl"><?php print($curdate); ?></font><font class="cndispHear">&nbsp;</font></div></td>
	  <td width="20%" align="left" nowrap="nowrap"><div align="left"><font class="cndispHear">&nbsp;&nbsp;&nbsp;Time</font><br/><font class="cndispNorl"&nbsp;&nbsp;><?php print(display_time()); ?></font><font class="cndispHear">&nbsp;</font></div></td>
      <td width="15%" rowspan="2" align="center" nowrap="nowrap"><div align="center"><font class="cndispHear">Designation</font><br/><font class="cndispNorl5"><?php print($Desig); ?></font><font class="cndispHear">&nbsp;</font></div></td>
	  <td width="0%" rowspan="2" align="center" nowrap="nowrap"><!-- <div align="center"><font class="cndispHear">Department</font><br/><font class="cndispNorl"><?php print($DeptName); ?></font><font class="cndispHear">&nbsp;</font></div> --></td>


	  <td width="9%" align="left" nowrap="nowrap">&nbsp;</td>
	  <td width="7%" rowspan="2" align="center" nowrap="nowrap"><div align="center"><font class="cndispHear">User</font><br /><font class="cndispNorl5"><?php print($CurUsName);?></font></div></td>
	  <td width="7%" rowspan="2" align="left" nowrap="nowrap">&nbsp;</td>
  </tr>

</table>

<?php

		}
		else
		{
		echo '<script language="javascript">';
		echo 'alert("Please Contact ADMINISTRATOR ")';
		echo '</script>';
		echo '<script type="text/javascript">';
		echo 'window.parent.location.href='.$filepath.'"login.php"';
		echo '</script>';
		}//if($seatid)
	}
}


function DesignBy($filepath)
{ ?>
</td></tr></table>
<!-- end #mainContent --></div>
</td>
  </tr>
  <tr align="center">
   <div id="footer" align="center">
    <p> <img src="<?=$filepath?>images/keltron.jpg" width="14" height="13"/>&nbsp;&nbsp;&copy;2016-17 Designed,Developed and Maintained by KELTRON</p>
  <!-- end #footer --></div>

</tr>
  </table>
<!-- end #container --></div>
</body>
</html>

<?php

}
?>



<?php
function display_time()
    {
        $hour = date("g");
        $minute = date("i");
       $second = date("s");
        $ampm = date("a");
		 // echo "$hour:$minute:$second $ampm";
       for ($i=0; $i<=600; $i++){
          $minute = sprintf('%02d', $minute);
          $second = sprintf('%02d', $second);
		  //echo "$hour:$minute:$second $ampm";
          echo "<li class='link' id='time$i'>$hour:$minute:$second $ampm </li>";
          $second++;
          if ($second == 60) {
             $second = 0;
             $minute++;
          }
          if ($minute == 60) {
             $minute = 0;
             $hour++;
          }
          if ($hour == 13) {
             $hour = 1;
          }
       }
    }

?>
