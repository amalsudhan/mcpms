
<?php
if(!isset($_SESSION))  session_start();
include("../Functions/commonfns.php");
include("../js/snccjsfns.js");
include("../Godown/mcpms_godown_ajax.js");
include("../System/headermaster.php");
include("../Counter/edit_color_change.js");
$conn=dbconnect();
$curnt_date=date('d/m/Y');
$cur_userid=getCurUserId();
$curnt_datedb=date('Y-m-d');
$activitytime=date('H:i:s');
$client_ip=$_SERVER['REMOTE_ADDR'];
$sel_officeid=$_SESSION['office_id'];
$counter_index = $_SESSION['counter_id'];
$UsrOffiId=$_SESSION['office_type'];
if($counter_index=="") $counter_index =0;
?>
 <!DOCTYPE html>
<html>
<body>
<?php MasterPageHeader("../"); ?>
</body>
<input type="submit" name="btn_save" id="btn_save" value="Show Help" onClick="pagegodown();" >
<script type="text/javascript">
function pagegodown()
{
 //alert("haii");
 
 //var docLocation = 'godown_pdf.pdf';
// window.open(docLocation,"resizeable,scrollbar"); 

   //var page = window.location.href;
 // window.open('http://192.168.3.10/mcpms/office/System/home.php',"resizeable,scrollbar"); 
 
  var url='godown_pdf.pdf';
  var win = window.open(url, '_blank');
  win.focus();
  
  //window.opener.location.reload();
  //close();
  
  //window.close('http://192.168.3.10/mcpms/office/Godown/godown_help.php?pstr=MjAwQDQxQDU=');
  
  

}
</script>




</html> 