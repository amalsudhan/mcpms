<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../Accounts/mcpmscheque.js");
include("../js/snccjsfns.js");
$conn= dbconnect();
$today =  date('d/m/Y');
/*******************************************************************************************************/
// ON CLICK TO SHOW BUTTON 
/*******************************************************************************************************/
if(isset($_POST['show_report']) )
{
  $frm_date  = isset($_POST["frm_date"]) && htmlentities(pg_escape_string( $_POST["frm_date"])) ? test_input($_POST["frm_date"]) : '';
  $to_date  = isset($_POST["to_date"]) && htmlentities(pg_escape_string($_POST["to_date"] ))? test_input($_POST["to_date"]) : '' ;
  $comp_index  = isset($_POST["cmb_cmpny1"]) &&  htmlentities(pg_escape_string($_POST["cmb_cmpny1"])) ? $_POST["cmb_cmpny1"] : 0 ;
  $sup_index=isset($_POST["cmb_supplier"]) &&  htmlentities(pg_escape_string($_POST["cmb_supplier"])) ? $_POST["cmb_supplier"]:0 ;
  $_SESSION['frm_date']=$frm_date;
  $_SESSION['to_date']=$to_date;
  $_SESSION['compny']= $comp_index ;
  $_SESSION['sup']=$sup_index;
  print"<script type=text/javascript>window.open ('counter_profit_pdf.php');</script>";
}	

?>
<!-----------------------------------------DESIGN PART -------------------------------------------------------->
<!doctype html>
<html >
 <head>
  <title>MCPMS</title>
  
    <link rel="stylesheet" href="../css/jquery.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">
	<link type="text/css"  rel="stylesheet" href="../css/mcpmsstyle.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">
    <link type="text/css"  rel="stylesheet" href="../js/jscalendar/calendar-win2k-cold-2.css">
    
  <!-----------------------------------------DESIGN PART -------------------------------------------------------->
  
        <script src="../js/jquery2.js"></script>
	    <script src="../js/jquery3.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
		<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
		<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	    <script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
        
        
	    <script type="text/javascript">
		 
          $(function() {
			$( "#cmb_supplier" ).autocomplete({
			  source: '../Reports/searchdistributor.php',
			  minLength:0
			  });
	       });
		function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("cmb_supplier").value=split_value[0];
		}
		/************************************************************/
		 function type_autocomplete()
	     {
				  $(function()
				   {
					 $( "#cmb_cmpny1" ).autocomplete({
					 source: function(request, response) {
					 $.getJSON
					 (
						"load_company.php",
						{ term:request.term, type:$('#cmb_supplier').val() }, 
						 response
						);
					},
					minLength: 0
				});
			});
		  }
   /************************************************************/
		
 /**************************************************************************/
       function split_company(value)
	   {
		var split_value=value.split('***');
		document.getElementById("cmb_cmpny1").value=split_value[0];
	}
 		
 /********************************************************************/
      </script>
  </head>
  <body>
<!-----------------------------------------FORM START-------------------------------------------------------->
 <form action=""  method="post"  id="frm"  name ="frm">
	<?php MasterPageHeader("../");?>
	<br><br><br><br>
	 <table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
	   <tr class="headerrow">
		 <td colspan="3">COUNTER WISE PROFIT REPORT</td>
	   </tr>
     <!---------------------------------------------------------------->
      <tr>
         <td width="2%">&nbsp;</td>
         <td width="96%" class="labels"><fieldset class="fieldsetnew1"  style="width:auto " >
          <table width = "89%">
             <tr>
              <td colspan="2"><legend>Counter wise Profit Report</legend></td>
            </tr>
    <!---------------------------------------------------------------->
   
           <tr>
             <td class="fontlabel">From Date </td>
             <td><input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date ) print($frm_date); else echo  $today;?>" 
             onBlur="checkDate(this);">
		      <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
              <script type="text/javascript">
		      Calendar.setup({ inputField : "frm_date",ifFormat : "%d/%m/%Y",button : "cal1"}); 
		      </script>            </td>
           </tr>
    <!----------------------------------------------------------------------------------------------->
         <tr>
           <td width="29%" class="fontlabel">To Date </td>
           <td width="71%"><input type="text" name="to_date" id="to_date" value="<?php  if($to_date ) print($to_date);
	           else echo  $today;?>" onBlur="checkDate(this);">
		     <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
           <script type="text/javascript">
	       Calendar.setup({inputField : "to_date",ifFormat : "%d/%m/%Y",button : "cal2"}); 
		    </script>          </td>
       </tr>
	   
	  <!--  <tr  id='distributor'>
            <td class="fontlabel">Distributor</td>
             <td>
                
                <input type="text" name="cmb_supplier" id="cmb_supplier" 
                 value="<?php if($sup_index) echo $sup_index; ?>" class="txtboxlarge1" 
                 onClick="loadProduct(this.value,'Distributor');" onChange="split_supplier(this.value);"/>
              </td>
        </tr> -->
   <!------------------------------------------------------------------------------------------>
	   <!--  <tr id='cmb_cmpny_dis'>
          <td class="fontlabel">Company</td>
          <td>
           <input type="text" name="cmb_cmpny1" id="cmb_cmpny1" 
                 value="<?php if($comp_index) echo $comp_index; ?>" class="txtboxlarge1" 
                     onClick="type_autocomplete();" onChange="split_company(this.value);"/>
         
            <select name="cmb_cmpny1" class="combo_small" id="cmb_cmpny1"  onBlur="load_product(this.value);">
		     <option value="0">--Select--</option>
             </select>
        </td>
        
       </tr> -->
   <!------------------------------------------------------------------------------------------
	    <tr id='cmb_cmpny_dis'>
          <td class="fontlabel">Counter Id</td>
          <td>
          <select name="sel_counter" id="sel_counter">
			<option value="0" selected>--Select--</option>
			<?php /* LoadCombo($conn,"parameter.counter_m","counter_index","counter_id",$counter_sel,"where status='C' 
			order by counter_id asc"); */?>
			
			</select>        </td>
       </tr>
   
    <!------------------------------------------------------------------------------------------------------>  
      <tr>
         <td>&nbsp;</td>
         <td><input name="show_report" type="submit" class="button" id="show_report" value="Show" >
		 <input name="btn_clear" id="btn_clear"  type="reset" class="button"   value="Clear" onClick =	
            "window.parent.location.href='counterwise_profit_report.php';" ></td>
      </tr>
   <!------------------------------------------------------------------------------------------------------>  
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
    </tr>
<!------------------------------------------------------------------------------------------------------>  
    </table>
</table>
</form>
<!-----------------------------------------END FORM--------------------------------------------------------->
</body>
</html>

