<?php
if(!isset($_SESSION)) session_start();
include("../Functions/commonfns.php");
include("../System/headermaster.php");
include("../js/snccjsfns.js");
$conn= dbconnect();
$today =  date('d/m/Y');
/*******************************************************************************************************/
// ON CLICK TO SHOW BUTTON 
/*******************************************************************************************************/
if(isset($_POST['show_report']) )
{
 $mode_sel=isset($_POST['rad_wise']) && htmlentities(pg_escape_string(trim($_POST['rad_wise'])))? $_POST['rad_wise'] :1;
 $frm_date  = isset($_POST["frm_date"]) && htmlentities(pg_escape_string( $_POST["frm_date"])) ? test_input($_POST["frm_date"]) : '';
 $to_date  = isset($_POST["to_date"]) && htmlentities(pg_escape_string($_POST["to_date"] ))? test_input($_POST["to_date"]) : '' ;
 $selectby = isset($_POST["sel_by"]) && htmlentities(pg_escape_string($_POST["sel_by"] ))? $_POST["sel_by"] : '' ;
 $selectvalue = isset($_POST["txt_value"]) && htmlentities(pg_escape_string($_POST["txt_value"] ))? $_POST["txt_value"] : '' ;
 $newcomp=isset($_POST["txt_cmp"]) &&  htmlentities(pg_escape_string($_POST["txt_cmp"])) ? $_POST["txt_cmp"] : '';
$newdist=isset($_POST["newdis"]) &&  htmlentities(pg_escape_string($_POST["newdis"])) ? $_POST["newdis"] : '';
if($mode_sel==1)
 {
 $comp_index  = isset($_POST["cmb_cmpny"]) &&  htmlentities(pg_escape_string($_POST["cmb_cmpny"])) ? $_POST["cmb_cmpny"] : 0 ;
 }
 elseif($mode_sel==2)
 {
$comp_index  = isset($_POST["cmb_cmpny1"]) &&  htmlentities(pg_escape_string($_POST["cmb_cmpny1"])) ? $_POST["cmb_cmpny1"] : 0 ;
 }
 if($mode_sel==1|| $mode_sel==2)
 {   
     $product_index = isset($_POST["cmb_prdct1"]) && htmlentities(pg_escape_string($_POST["cmb_prdct1"] ))? $_POST["cmb_prdct1"] : 0 ;
 }
 else
 {
  	 $product_index = isset($_POST["txt_value"]) && htmlentities(pg_escape_string($_POST["txt_value"] ))? $_POST["txt_value"] : 0 ;

 }
 $sup_index=isset($_POST["cmb_supplier"]) &&  htmlentities(pg_escape_string($_POST["cmb_supplier"])) ? $_POST["cmb_supplier"]:0 ;
 $show_type=isset($_POST["rdo_qty_cost"]) &&  htmlentities(pg_escape_string($_POST["rdo_qty_cost"])) ? $_POST["rdo_qty_cost"] : 0;

/****************************************************************************************************/

    $_SESSION['frm_date'] = $frm_date;
	$_SESSION['to_date'] = $to_date;
	$_SESSION['selectby'] = $selectby;
	$_SESSION['prod_index'] =$product_index;
	$_SESSION['show_type'] = $show_type;

	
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
		
		  function go_pdf()
		  {
			window.open ('godown_current_stock_pdf_wo_cost.php');
		  }
		  function go_excel(id)
		  {
					window.open ('godown_current_stock_excel_wo_cost.php');
		  }
		   function fullvalid()
		 {
			var date1s=document.getElementById("frm_date").value;
			var date2s=document.getElementById("to_date").value;
			
			if(!document.getElementById("frm_date").value)
			{
				alert("Please Select The Date");
				document.getElementById("frm_date").focus();
				return false;
			}
			else if(!document.getElementById("to_date").value)
			{
			alert("Please Select The Date");
			document.getElementById("frm_date").focus();
			return false;
			}
			else
			{
			if(date1s && date2s)
			{
				dateFirst = date1s.split('/');
				dateSecond = date2s.split('/');
				var D1 = new Date(dateFirst[2], dateFirst[1], dateFirst[0]); //Year, Month, Date
				var D2 = new Date(dateSecond[2], dateSecond[1], dateSecond[0]);
				
				if(D1>D2)
				{
					alert("Please Enter A Valid Date Differene");
					document.getElementById("frm_date").value='';
					document.getElementById("frm_date").focus();
					return false;
				}
			}
			else
			return true;
			}
		 }
  /*********************************************************************************************************/
          $(function() {
		      
		     $( "#cmb_cmpny" ).autocomplete({
		     source: 'search_cmpany.php',
		     minLength: 1
		    });
			
			$( "#cmb_supplier" ).autocomplete({
			  source: 'searchdistributor.php',
			  minLength:0
			  });
			  $( "#txt_value" ).autocomplete({
			  source: 'search_product.php',
			  minLength:0
			  });
			  
			   var type=$( "#rad_wise" ).val();
		    	if(type==1)
			    {
				    document.getElementById('company').style.display='';
				    document.getElementById('distributor').style.display='none';
					document.getElementById('cmb_cmpny_dis').style.display ='none';
					document.getElementById('txt_value').style.display ='none';
					document.getElementById('cmb_prdct').style.display ='';
					
			    }
			   else if(type==2)
			   {
				     document.getElementById('company').style.display='none';
					 document.getElementById('cmb_prdct').style.display = '';
					 document.getElementById('txt_value').style.display = 'none';
					 document.getElementById('distributor').style.display='';
					 document.getElementById('cmb_cmpny_dis').style.display ='';
			   }
			   else if(type==3)
			   {
				     document.getElementById('company').style.display='none';
				     document.getElementById('distributor').style.display='none';
					 document.getElementById('cmb_cmpny_dis').style.display = 'none';
					 document.getElementById('cmb_prdct').style.display = 'none';
					 document.getElementById('txt_value').style.display = '';
			   }
	       });
 /*****************************************************************************/
		 function loadcompany()
		 {
		 	var distitributor=$( "#cmb_distributor" ).val();
			 
		 }
/*****************************************************************************/
		 function loaddesign()
		 {
		    //alert('ok');
			var type=$( "#rad_wise" ).val();
			  //alert(type);
			if(type==1)
			    {
				    document.getElementById('company').style.display='';
				    document.getElementById('distributor').style.display='none';
					document.getElementById('cmb_cmpny_dis').style.display ='none';
					document.getElementById('txt_value').style.display ='none';
					document.getElementById('cmb_prdct').style.display ='';
					
			    }
			   else if(type==2)
			   {
				     document.getElementById('company').style.display='none';
					 document.getElementById('cmb_prdct').style.display = '';
					 document.getElementById('txt_value').style.display = 'none';
					 document.getElementById('distributor').style.display='';
					 document.getElementById('cmb_cmpny_dis').style.display ='';
			   }
			   else if(type==3)
			   {
				     document.getElementById('company').style.display='none';
				     document.getElementById('distributor').style.display='none';
					 document.getElementById('cmb_cmpny_dis').style.display='none';
					 document.getElementById('cmb_prdct').style.display ='none';
					 document.getElementById('txt_value').style.display ='';
					  document.getElementById('cmb_prdct').value='';
			   }
			
		 }
 /**************************************************************************************/
        function loadProduct(value,id)
        {
		  	switch(id)
			{
				case "Company":
				{  xmlHttp=GetXmlHttpObject();
				   if (xmlHttp==null)
				   {
				       alert ("Your browser does not support AJAX!");
				       return;
				   } 
					 var url="load_Design.php";
					 url=url+"?funct="+value+"&dat="+id; 
					 xmlHttp.onreadystatechange=load_company_result;
					 xmlHttp.open("GET",url,true);
					 xmlHttp.send(null);
					 break;
				 }
				 case "Distributor":
				 {  
				        xmlHttp=GetXmlHttpObject();
				        if (xmlHttp==null)
				        {
				          alert ("Your browser does not support AJAX!");
				          return;
				        } 
						 var url="load_Design.php";
						 url=url+"?funct="+value+"&dat="+id;
						 xmlHttp.onreadystatechange=load_Distributor_result;
						 xmlHttp.open("GET",url,true);
						 xmlHttp.send(null);
						 
						 break;

				 }
				 case "Product":
				 {  
				    xmlHttp=GetXmlHttpObject();
				    if (xmlHttp==null)
				    {
				       alert ("Your browser does not support AJAX!");
				       return;
				    } 
					 var url="load_Design.php";
					 url=url+"?funct="+value+"&dat="+id;
					 //xmlHttp.onreadystatechange=loadresult;
					 xmlHttp.open("GET",url,true);
					 xmlHttp.send(null);
					 					 break;

				 }
				 default:break;

				 
			 }
		}
/**************************************************************************************/
        function load_company_result() 
        { 
	      if (xmlHttp.readyState==4)
	      {
		    newDataArr=xmlHttp.responseText;
			document.getElementById('cmb_prdct').innerHTML=newDataArr;
		  }
	    }
/**************************************************************************************/
      function load_Distributor_result()
      {
	    if (xmlHttp.readyState==4)
	    {
	    //alert('ok');
	     newDataArr=xmlHttp.responseText;
	    //alert(newDataArr);
	    document.getElementById('cmb_cmpny1').innerHTML=newDataArr;
      }
}
/***************************************************************************************/
function load_product(value)
{
		//alert('ok'+value);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
		   alert ("Your browser does not support AJAX!");
		   return;
		} 
		 var url="load_Product.php";
		 url=url+"?funct="+value;
		xmlHttp.onreadystatechange=display;
		 xmlHttp.open("GET",url,true);
		 xmlHttp.send(null);
}
/***************************************************************************************/
   function display()
   {
   	    if (xmlHttp.readyState==4)
	    {
	    //alert('ok');
	     newDataArr=xmlHttp.responseText;
	    //alert(newDataArr);
	    document.getElementById('cmb_prdct').innerHTML=newDataArr;
         }
   }
/***************************************************************************************/

var xmlHttp;
var Gstr;
var FnHere;
var type;
var newDataArr=Array();
function GetXmlHttpObject()
{
	var xmlHttp=null;
	try
	{
		// Firefox, Opera 8.0+, Safari
		xmlHttp=new XMLHttpRequest();
	}
	catch (e)
	{
		// Internet Explorer
		try
		{
			xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
		}
		catch (e)
		{
			xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
		}
	}
	return xmlHttp;
}
function split_company(value)
{
var split_value=value.split('***');
document.getElementById("cmb_cmpny").value=split_value[0];
}
function split_supplier(value)
{
var split_value=value.split('***');
document.getElementById("cmb_supplier").value=split_value[0];
}
function split_product(value)
{
var split_value=value.split('**');
document.getElementById("txt_value").value=split_value[0];
}
function loadvalues(value)
{
var split_value=value.split('***');
document.getElementById("txt_cmp").value=split_value[0];
document.getElementById("cmb_cmpny").value=split_value[0];
}   
function loadvaluescmp(value)
{
var split_value=value.split('***');
document.getElementById("txt_cmp").value=split_value[0];
document.getElementById("cmb_cmpny1").value=split_value[0];
}   
function loaddisvalues(value)
{
var split_value=value.split('***');
document.getElementById("newdis").value=split_value[0];
document.getElementById("cmb_supplier").value=split_value[0];
}  
/**************************************************************************************/
 </script>
  </head>
  <body>
<!-----------------------------------------FORM START-------------------------------------------------------->
 <form action=""  method="post"  id="frm"  name ="frm">
	<?php MasterPageHeader("../");?>
	<br><br><br><br>
	 <table  class="tb_main1m" width="90%" cellpadding="3" cellspacing="3" border="0" align="center">
	   <tr class="headerrow">
		 <td colspan="3">Stock Register </td>
	   </tr>
     <!---------------------------------------------------------------->
      <tr>
         <td width="2%">&nbsp;</td>
         <td width="96%" class="labels">	<fieldset class="fieldsetnew1"  style="width:auto " >
          <table width = "89%">
             <tr>
              <td colspan="2"><legend>Search </legend></td>
            </tr>
         <!---------------------------------------------------------------->
         <tr>
			<td class="fontlabel">Select Choose</td>
			<td colspan="3">
            <select name="rad_wise" id="rad_wise" onChange="loaddesign();" class="txtboxlarge1">
            <option value="1" <?php if($mode_sel==1) print("selected"); ?>>Company Wise</option>
			<option value="2" <?php if($mode_sel==2) print("selected"); ?>>Distributor Wise</option>
            <option value="3" <?php if($mode_sel==3) print("selected"); ?>>Product Wise</option>
			</select>  
			</td>
            <td></td>
			<td></td>
			<td width="10%"></td>
		</tr>
     <!---------------------------------------------------------------->
           <tr>
             <td class="fontlabel">From Date </td>
             <td><input type="text" name="frm_date" id="frm_date" value="<?php if($frm_date ) print($frm_date); else echo  $today;?>" 
             onBlur="checkDate(this);" class="txtboxlarge1">
		      <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
              <script type="text/javascript">
		      Calendar.setup({ inputField : "frm_date",ifFormat : "%d/%m/%Y",button : "cal1"}); 
		      </script>
            </td><td><input type="hidden" name="txt_cmp" id="txt_cmp" value="<?php if($newcmp ) print($newcmp);else echo  $comp_index;?>"></td>
           </tr>
    <!----------------------------------------------------------------------------------------------->
         <tr>
           <td width="29%" class="fontlabel">To Date </td>
           <td width="71%"><input type="text" name="to_date" id="to_date" value="<?php  if($to_date ) print($to_date);
	           else echo  $today;?>" onBlur="checkDate(this);" class="txtboxlarge1">
		     <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
           <script type="text/javascript">
	       Calendar.setup({inputField : "to_date",ifFormat : "%d/%m/%Y",button : "cal2"}); 
		    </script>
          </td>
       </tr>
    <!------------------------------------------------------------------------------------------>
	      <tr  id='company'>  
            <td class="fontlabel">Company name</td>
            <td><input type="text" name="cmb_cmpny" id="cmb_cmpny" class="txtboxlarge1" onChange="loadvalues(this.value);"  onBlur="loadProduct(this.value,'Company');" 
            value="<?php if($comp_index) echo $comp_index; ?>" />
            </td>
        </tr>
   <!------------------------------------------------------------------------------------------>
		 <tr  id='distributor'>
            <td class="fontlabel">Distributor</td>
             <td>
                
                <input type="text" name="cmb_supplier" id="cmb_supplier" 
                 value="<?php if($sup_index) echo $sup_index; ?>" class="txtboxlarge1" 
                     onBlur="loadProduct(this.value,'Distributor');"  onChange="loaddisvalues(this.value);"/>
              </td><td><input type="hidden" id="newdis" name="newdis" value="<?php if($newdist ) print($newdist);else echo  $sup_index;?>"></td>
        </tr>
   <!------------------------------------------------------------------------------------------>
	    <tr id='cmb_cmpny_dis'>
          <td class="fontlabel">Company</td>
          <td>
            <select name="cmb_cmpny1" class="txtboxlarge1" id="cmb_cmpny1" onChange="load_product(this.value);" onBlur="loadvaluescmp(this.value);"  > 
		     <option value="0">--Select--</option>
			<?php  LoadCombo($conn,"parameter.supplier_d ","comp_index","comp_id",$comp_index,''," where sup_id='$newdist'"); ?>
             </select>
			
        </td>
        
       </tr>
   <!------------------------------------------------------------------------------------------>
	   <tr>
        <td class="fontlabel" id='product'>product name:</td>
        <td>
            <select name="cmb_prdct1" class="txtboxlarge1" id="cmb_prdct" >
       			<option value="0">--Select --</option>
			 <?php 
			 if($newdist)
			 {
			  LoadCombo($conn,"parameter.product_m","product_index","description",$product_index,'',"where
					   comp_index IN(select comp_index from parameter.company_m where comp_index='$newcomp')"); 
			 }
			 else if($newcomp)
			 {
			 LoadCombo($conn,"parameter.product_m","product_index","description",$product_index,''," where comp_id='$newcomp'"); 
			 }
			 else
			 {
			 }
			?>
			
			   </select>
            <input type="text" name="txt_value" id="txt_value" value="<?php if($selectvalue) echo $selectvalue; ?>" 
              class="txtboxlarge1" onChange="split_product(this.value);">
      </td>
      </tr>
  <!------------------------------------------------------------------------------------------------------>  
      <tr>
         <td>&nbsp;</td>
         <td><input name="rdo_qty_cost"  id="rdo_qty_cost" type="radio"  value="1" checked/ >
         Show in Quantity
         <input name="rdo_qty_cost" id="rdo_qty_cost"  type="radio" value="2" <?php if($show_type == 2 ) print("checked"); ?>  >
          Show in Cost </td>
      </tr>
    <!------------------------------------------------------------------------------------------------------>  
      <tr>
         <td>&nbsp;</td>
         <td><input name="show_report" type="submit" class="button" id="show_report" value="Show"  onClick="return fullvalid();">
		 <input name="btn_clear" id="btn_clear"  type="reset" class="button"   value="Clear" onClick =	
            "window.parent.location.href='godown_stock_reg_wo_cost.php';" ></td>
      </tr>
   <!------------------------------------------------------------------------------------------------------>  
    </table>
    </fieldset></td>
    <td width="2%">&nbsp;</td>
    </tr>
<!------------------------------------------------------------------------------------------------------>  
    </table>
</table>
<!------------------------------------------------------------------------------------------------------>  
<table width="100%">
<?php
if(isset($_POST['show_report']))
{
?>
<!------------------------------------------------------------------------------------------------------>  

		<tr>
			<td width="73%"></td>
			<td width="19%"></td>
			<td><img src="../images/pdf.png" alt="PDF"  title="Download As PDF" width="30px;" height="30px;" 
                style="cursor:pointer " onClick="go_pdf();">&nbsp;
               <img src="../images/excel_icon1.png" alt="EXcel"  title="Download AS Excel" width="30px;" height="30px;"
               style="cursor:pointer " onClick="go_excel();">&nbsp;&nbsp;</div>
          </td>
     </tr>
	 </table>
  <!------------------------------------------------------------------------------------------------------>  
   <table width="100%" align="center">
		<tr>
		<td>
	    <table width="99%" >
	     <thead>
	     <tr bgcolor="#CC9999">
		
              <?php
			  if($show_type==1)
			  {
			  ?>
			    <th class="tdtr1tab" width="5%">Sl.No</th>
              <th class="tdtr1tab" width="20%">Item Name</th>
              <th class="tdtr1tab" width="15%">OB</th>
              <th class="tdtr1tab" width="15%">Purchase</th>
              <th class="tdtr1tab" width="10%">Sales</th>
              <th class="tdtr1tab" width="10%">Bad Stock </th>
              <th class="tdtr1tab" width="15%">CB</th>
			  <!--<th class="tdtr1tab" width="10%">Cost</th>-->
				  <?php
			  }
			  else if($show_type==2)
			  {
			  ?>
			   <th class="tdtr1tab" width="5%">Sl.No</th>
              <th class="tdtr1tab" width="20%">Item Name</th>
              <th class="tdtr1tab" width="15%">OB</th>
              <th class="tdtr1tab" width="15%">Purchase</th>
              <th class="tdtr1tab" width="15%">Sales</th>
              <th class="tdtr1tab" width="15%">Bad Stock </th>
              <th class="tdtr1tab" width="15%">CB</th>
			<?php
			  }
			  ?>
			
	       </tr>
	    </thead>
	   	</table>
  <!------------------------------------------------------------------------------------------------------>
  <?php
 //$qry = "select  product_index,sum((qty + free +replaced)*cast(pack as integer)) as purchase
		//   //  from godown.purchase_invoice_d where  invoice_index IN ( select invoice_index from godown.purchase_invoice_m 
			// where app_status =3";
	// $god_qury="  where  invoice_index IN ( select invoice_index from godown.purchase_invoice_m where app_status =3";
			
	 if($frm_date && $to_date)
	 {
		$dbfrmdate = getdbdate($frm_date);
		$dbtodate = getdbdate($to_date);
	   // $qry .= "  and invoice_date>='$dbfrmdate' and invoice_date<='$dbtodate' ";
		//$god_qury.= " and invoice_date>='$dbfrmdate' and invoice_date<='$dbtodate'";
		$main_title = "Stock Register Between ".$frm_date." and ".$to_date;
				
	    if($frm_date <= $to_date )
		$ob_date = $frm_date;
		else
		$ob_date = $to_date;
	    //echo $ob_date;
	}
	 //$qry = "select  product_index,description from godown.stock_godown_m where product_index  is not null ";
	 $qry = "select  product_index,description from parameter.product_m where product_index is not null";
		//$god_qury = "select  product_index from godown.stock_godown_m where product_index  is not null ";
	// $god_qury="  where  invoice_index IN ( select invoice_index from godown.purchase_invoice_m where app_status =3";
			
	if($mode_sel==1)
    {
		 if($comp_index)
		 {
			  $qry .= " and comp_id ='$comp_index' and product_index in( select  product_index from godown.stock_godown_m where product_index is not null";
			  $god_qury.= " and comp_id ='$comp_index' and product_index in( select  product_index from godown.stock_godown_m where product_index is not null";
			  $sub_title = "  Company  Name :".$comp_index;
			  $main_title.=$sub_title ;
		  }
	}
	elseif($mode_sel==2)
	{
		    if($sup_index && !$comp_index)
	        {
		       $qry .= " and product_index in ( select  product_index from godown.purchase_invoice_d  where product_index is not null and invoiceno in (select invoiceno from godown.purchase_invoice_m where supplier='$sup_index')";
		       $god_qury.=" and  product_index in( select  product_index from godown.stock_godown_m where product_index is not null  invoiceno in (select invoiceno from godown.purchase_invoice_m where supplier='$sup_index')";
		
		       $sub_title = "     Distributor : ".$sup_index;
		       $main_title.=$sub_title ;
	         }
			 else if($sup_index && $comp_index)
			 {
			   $qry .= " and  comp_index ='$comp_index' and product_index in( select  product_index from godown.purchase_invoice_d  where product_index is not null and invoiceno in (select invoiceno from godown.purchase_invoice_m where supplier='$sup_index')";
		       $god_qury.= " comp_index ='$comp_index' and product_index in( select  product_index from godown.purchase_invoice_d  where product_index is not null and invoiceno in (select invoiceno from godown.purchase_invoice_m where supplier='$sup_index')";
			
			    $comp_name =getAfield($conn,"company_name","parameter.company_m","where comp_index = $comp_index ");
		        $sub_title1 = "  Distributor : ".$sup_index."  Company  Name :".$comp_name;
			    $main_title.=$sub_title1 ;
			 }
	}
	if($product_index)
	{
	   if($mode_sel==1 ||  $mode_sel==2)
       {
			$qry .= " and product_index =$product_index ";
			$god_qury.=" and product_index =$product_index ";
			$prod_name =  getAfield($conn,"description","parameter.product_m","where product_index = $product_index ");
			$sub_title2 .= "  Product Name : ". $prod_name;
			$main_title.=$sub_title2 ;
		}
		else
		{
		    $prod_name = getAfield($conn,"product_index","parameter.product_m","where description = '$product_index' ");
			$qry .= " and (product_index =$prod_name ";
			$god_qury.=" and (product_index =$prod_name ";
			$sub_title3.= "  Product Name : ".$product_index;
			$main_title.=$sub_title3 ;
		
		}
	}
	
    $qry .= " )group By product_index  order by description ";
	//$god_qury.=" )group By product_index ";//, batch_id , sr,invoice_index,invoice_dep_index
	//echo $qry;
  
	//echo $main_title;
	$_SESSION['qry_gow_grid']=$god_qury;
	$_SESSION['qry_gow']= $qry;
	$_SESSION['title']=$main_title;
	//echo $qry;
	//echo "<br>innnnn".$god_qury;
$rslt=pg_query($qry);
$sl =0;
$grand_cost=0;
$grand_cb=0;
if(pg_num_rows($rslt))
{
?>
<div id="disp" style="overflow-y:scroll; height:300; width:100%; background-color:#ffffff">
<table width="100%">
<?php
		while($rslt_row=pg_fetch_object($rslt))
		{
			$product_index=$rslt_row -> product_index;
			$dbobdate=getdbdate($ob_date);
			$product=getAfield($conn,"description","parameter.product_m","where product_index = $product_index" 
			,"order by description asc");
			
			
			//$sql=pg_query($conn,"select AVG(CR/cast(pack as integer)) as cr FROM godown.purchase_invoice_d   where product_index =$product_index");		
			$sql=pg_query($conn,"select CR/cast(pack as integer) as cr FROM godown.purchase_invoice_d   where product_index =$product_index order by invoice_index desc limit 1");		
			$res=pg_fetch_object($sql);
			$cr=$res->cr;
		
		
			$purchase=0;
			$sql_purchase=pg_query($conn,"select sum((qty + free +replaced)*cast(pack as integer)) as purchase
			from godown.purchase_invoice_d where product_index=$product_index and invoice_index IN 
			( select invoice_index from godown.purchase_invoice_m 
			where app_status =3 and rec_date>='$dbfrmdate '   and rec_date <='$dbtodate' )");
			$res_p=pg_fetch_object($sql_purchase);
			$purchase1=$res_p->purchase;
			$purchase=$purchase+$purchase1;
			  
			$purchase=round($purchase,2);
			$purchase_cost=round(($purchase * $cr),2);
		/*********************************************************************************************************************/

			$sq =0;
			$saled_qry = pg_query($conn, "select sum(quantity) as sq from counter.sales_d where bill_index in
			(select bill_index from counter.sales_m where bill_date>='$dbfrmdate'  and  bill_date<='$dbtodate' )
			and product_index = $product_index ");
			
			$selled_qty = pg_fetch_object($saled_qry);
			$sq1 = $selled_qty ->sq;
			$sq=$sq+$sq1;
			$sq=round($sq,2);
			$sq_cost=round(($sq * $cr),2);
		/******************************************************************************************************/

			$dq=0;
			$dam_qry =pg_query($conn, "select sum(quantity) as dq from counter.counter_damaged_stock_d where cdamage_index in (select 
			cdamage_index from counter.counter_damaged_stock_m where cdamage_date>='$dbfrmdate'  and  cdamage_date<='$dbtodate' )
			and product_index = $product_index");
			$dam_qty = pg_fetch_object($dam_qry);
			$dq1=$dam_qty ->dq;
			$dq=$dq+$dq1;
			$dq=round($dq,2);
			$dq_cost= round(($dq * $cr),2);
		   /******************************************************************************************************/
		   
		   
		   
		   /**************finding different CR for Different Batch wise******************************************/
			$current_balance_batch_tot=0;
		    $cost1_batch_tot=0;
		    //$sql_cr="select distinct(batch_id) as batch_id,(CR/cast(pack as integer)) as cr_batch from godown.purchase_invoice_d where product_index=$product_index";
			
			/*$sql_cr="select distinct(batch_id) as batch_id from godown.purchase_invoice_d where product_index=$product_index";
			$rslt_cr=pg_query($sql_cr);
			while($rslt_row_cr=pg_fetch_object($rslt_cr))
			{
				$batch_id=$rslt_row_cr -> batch_id;
				
				//echo "==cr_batch=".$cr_batch=getAfield($conn,"(CR/cast(pack as integer)) as cr_batch","godown.purchase_invoice_d"," where product_index=$product_index and batch_id='$batch_id'");
				$sql_max_cr="select MAX(CR/cast(pack as integer))  as cr_batch from godown.purchase_invoice_d  where product_index=$product_index and batch_id='$batch_id'";
				$rslt_max_cr=pg_query($sql_max_cr);
				$rslt_row_max_cr=pg_fetch_object($rslt_max_cr);
				$cr_batch=$rslt_row_max_cr -> cr_batch;

				$counter_qty_batch=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
				(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index and batch_id='$batch_id')");
				$godown_qty_batch=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index and batch_id='$batch_id'");
				$not_recpt_qty_batch=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and batch_id='$batch_id' and issue_index in 
				(select issue_index from godown.counter_issue_m where app_status='3' and status='P')");
				$current_balance_batch=$counter_qty_batch + $godown_qty_batch + $not_recpt_qty_batch;
				$current_balance_batch_tot=$current_balance_batch_tot+$current_balance_batch;
				if($current_balance_batch>0)
				{
					$cost1_batch=$current_balance_batch*$cr_batch;
					$cost1_batch_tot=$cost1_batch_tot+$cost1_batch;  
				}
				
				
			}*/
				$counter_qty_batch=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
				(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index )");
				$godown_qty_batch=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index ");
				$not_recpt_qty_batch=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and issue_index in 
				(select issue_index from godown.counter_issue_m where app_status='3' and status='P')");
				$current_balance_batch=$counter_qty_batch + $godown_qty_batch + $not_recpt_qty_batch;
				$current_balance_batch_tot=$current_balance_batch_tot+$current_balance_batch;
				
			//$current_balance_batch_tot;
			//$cost_batch=round($cost1_batch_tot,2);
			$cost_batch=0;
			
		   /**************finding different CR for Different Batch wise******************************************/
		   
		   
			$ob =0;
			$counter_qty=getAfield($conn,"sum(counter_quantity-sales_quantity) ","godown.stock_godown_d"," where stock_godown_m_index in
			(select stock_godown_m_index from godown.stock_godown_m where product_index=$product_index)");
			$godown_qty=getAfield($conn,"sum(quantity)","godown.stock_godown_m"," where product_index=$product_index");
			$not_recpt_qty=getAfield($conn,"sum(qty_issued)","godown.counter_issue_d ","where product_index=$product_index and issue_index in (select issue_index from godown.counter_issue_m where issue_date between '$dbfrmdate' and '$dbtodate' and app_status='3' and status='P')");
			$current_balance=$counter_qty + $godown_qty + $not_recpt_qty;
			$ob=$current_balance-$purchase+$sq+$dq;
			$ob=$ob+$ob1;
			
			$ob=round($ob,2);
			$ob_cost=round(($ob * $cr),2);
		/******************************************************************************************************/
        
			if($ob>0 ||  $current_balance>0 ||  $purchase>0 || $sq>0 || dq>0 )
			{
			$sl++;
			$cb1=($ob+$purchase)-($sq+$dq);
			$cost1=$cb1*$cr;                           ///////////////////////

			$grand_cb1=$grand_cb + $cb1;
			$grand_cb=round($grand_cb1,2);
			$cost=round($cost1,2);                     ///////////////////////
			$grand_cost1=$grand_cost+$cost;
			$grand_cost=round($grand_cost1,2);
			
			if($color=="#e6ffee")
				$color="#e0ebeb";
			else
				$color="#e6ffee";
			
			if($show_type==1)
			{
				?>
				<tr bgcolor="<?php echo $color ?>">
				<td align="center" class="tdtr1" width="5%"><?php echo $sl ?></td>
				<td align="left" class="tdtr1" width="20%"><?php echo $product?></td>
				<td align="center" class="tdtr1" width="15%"><?php echo $ob ?></td>
				<td align="center" class="tdtr1" width="15%"><?php echo $purchase ?></td>
				<td align="center" class="tdtr1" width="10%"><?php echo $sq ?></td>
				<td align="center" class="tdtr1" width="10%"><?php echo $dq ?></td>
				<td align="center" class="tdtr1" width="15%"><?php echo $current_balance_batch_tot; ?></td>
				<!--<td align="center" class="tdtr1" width="10%"><?php echo $cost ?></td>
				<td align="center" class="tdtr1" width="10%"><?php echo $cost_batch ?></td>-->
			<?php
				
			}
			else
			{
					?>
			<tr bgcolor="<?php echo $color ?>">
				<td align="center" class="tdtr1" width="5%"><?php echo $sl ?></td>
				<td align="left" class="tdtr1" width="20%"><?php echo $product ?></td>
				<td align="center" class="tdtr1" width="15%"><?php echo $ob_cost ?></td>
				<td align="center" class="tdtr1" width="15%"><?php echo $purchase_cost?></td>
				<td align="center" class="tdtr1" width="15%"><?php echo $sq_cost ?></td>
				<td align="center" class="tdtr1" width="15%"><?php echo $dq_cost ?></td>
				<td align="center" class="tdtr1" width="15%"><?php echo $cost ?></td>
			<?php
			}
			}
			$purchase=0;	
			$cb=0;	
		}
			
 }
   ?>
<!------------------------------------------------------------------------------------------------------>  

	</td>
	</tr>
	</table>
	</div>
	</table>
     <?php 
	 }
	?>
</form>
<!-----------------------------------------END FORM--------------------------------------------------------->
</body>
</html>

