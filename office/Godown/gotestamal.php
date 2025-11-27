<?php
	if(!isset($_SESSION))  session_start();
	include("../Functions/commonfns.php");
	include("../js/snccjsfns.js");
	include("../Parameter/mcpmsajax.js");
	include("../System/headermaster.php");
	include("../Godown/mcpms_godown_ajaxgrid.js");
	$conn=dbconnect();
	$curnt_date=date('d/m/Y');
	$cur_userid=getCurUserId();
	//$CurUsId=getCurUserId();
	$roleid=$_SESSION['user_role']; 
	//$encripted_menuidies=$_REQUEST['pstr']; 
	if(isset($_REQUEST['pstr']))
	$encripted_menuidies=$_REQUEST['pstr'];
	else
	$encripted_menuidies=$_SESSION['pster_excel'];
	$_SESSION['pster_excel']=$encripted_menuidies;
	$flagfunc=check_permission($encripted_menuidies,$conn,$cur_userid,$roleid); 
	$savefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,2);//save
	$updatefunc=check_permission_action($encripted_menuidies,$conn,$cur_userid,$roleid,3);//update 
	
	$taxvalMRP=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='MRP'");
	$taxvalSR=getAfield($conn,"taxvalue","parameter.taxconstant","where taxon='SR'");
if($_SERVER["REQUEST_METHOD"]=="POST")
{
		$beg_wrk="BEGIN WORK";
		$ret_wrk="ROLLBACK WORK";
		$com_wrk="COMMIT WORK";


		$invoice_index=isset($_POST["txt_invoice_index"]) && $_POST["txt_invoice_index"] ? test_input($_POST["txt_invoice_index"]) : '0';
		$invoiceno=isset($_POST["txt_invoice_no"]) && $_POST["txt_invoice_no"] ? test_input($_POST["txt_invoice_no"]) : '0';
		$invoice_date= isset($_POST["txt_inv_date"]) && $_POST["txt_inv_date"] ?getdbdate( test_input($_POST["txt_inv_date"])) : '0';
		$lrno=isset($_POST["txt_lr"]) && $_POST["txt_lr"] ? test_input($_POST["txt_lr"]) : '0';
		$gst_no=isset($_POST["txt_gst_no"]) && $_POST["txt_gst_no"] ? test_input($_POST["txt_gst_no"]) : '0';
		$despatchedby=isset($_POST["txt_despatch"]) && $_POST["txt_despatch"] ? test_input($_POST["txt_despatch"]) : '0';
		$amount=isset($_POST["txt_grand_tot_amt"]) && $_POST["txt_grand_tot_amt"] ? test_input($_POST["txt_grand_tot_amt"]) : '0';
		$supplier=isset($_POST["supplier"]) && $_POST["supplier"] ? test_input($_POST["supplier"]) : '0';
		$rec_date=isset($_POST["txt_rcvd_date"]) && $_POST["txt_rcvd_date"] ? getdbdate(test_input($_POST["txt_rcvd_date"])) : '0';
		$adj_amount=isset($_POST["txt_adj_amt"]) && $_POST["txt_adj_amt"] ? test_input($_POST["txt_adj_amt"]) : '0';
		$remarks=isset($_POST["txt_remarks"]) && $_POST["txt_remarks"] ? test_input($_POST["txt_remarks"]) : '0';
		//$chqstatus="";
		$taxon=isset($_POST["cmb_tax"]) && $_POST["cmb_tax"] ? test_input($_POST["cmb_tax"]) : '0';
		$userid=$cur_userid;
		$error=0;
		$stock_checked=isset($_POST["stck_chckr"]) && $_POST["stck_chckr"] ? test_input($_POST["stck_chckr"]) : '0';
		

}
?>
<script>  var resultarray=new Array();
var Taxresultarray=new Array();
var Qtyresultarray=new Array();
var ColHeader=new Array();

//var sumArray=0;
</script>
<!doctype html>
<html>
<head>
<style type="text/css">
.cratecs
{
width:-1px;
}
.button-container {
    display: flex;
    justify-content: space-between; /* Distribute buttons between left and right */
    width: 100%; /* Full width of the container */
}

button {
    padding: 10px 20px; /* Optional: You can adjust button size here */
}

</style>
  <meta charset='utf-8'>
 <title>Govt.Medical College Hospital</title>
    <link rel="stylesheet" href="../css/jquery.css">
	<script src="../js/jquery2.js"></script>
	<script src="../js/jquery3.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/jquery.dataTables.js"></script>
	<script type="text/javascript" charset="utf8" src="../DataTables/media/js/dataTables.jqueryui.js"></script>
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/jquery.dataTables.min.css">
	<link rel="stylesheet" type="text/css" href="../DataTables/media/css/dataTables.jqueryui.min.css">

	<script type="text/javascript" src="../js/jscalendar/calendar.js"></script>
	<script type="text/javascript" src="../js/jscalendar/lang/calendar-en.js"></script>
	<script type="text/javascript" src="../js/jscalendar/calendar-setup.js"></script>

	<link type="text/css" rel="stylesheet" href="../css/default_style.css">
	<link type="text/css" rel="stylesheet" href="../css/extstyle.css">



 <link data-jsfiddle="common" rel="stylesheet" media="screen" href="handgrid/dist/handsontable.css">
  <link data-jsfiddle="common" rel="stylesheet" media="screen" href="handgrid/dist/pikaday/pikaday.css">
 <script data-jsfiddle="common" src="handgrid/dist/pikaday/pikaday.js"></script>
   <script data-jsfiddle="common" src="handgrid/dist/moment/moment.js"></script>
  <script data-jsfiddle="common" src="handgrid/dist/zeroclipboard/ZeroClipboard.js"></script>
 <script data-jsfiddle="common" src="handgrid/dist/numbro/numbro.js"></script>
 <script data-jsfiddle="common" src="handgrid/dist/numbro/languages.js"></script>
  <script data-jsfiddle="common" src="handgrid/dist/handsontable.js"></script>
  <!--
 <!-- Loading demo dependencies. They are used here only to enhance the examples on this page
  -->
  <!-- <link rel="stylesheet" media="screen" href="handgrid/demo/css/samples.css"> -->
<script  data-jsfiddle="common" src="handgrid/demo/js/samples.js"></script>
   <script src="handgrid/demo/js/highlight/highlight.pack.js"></script>
  <link rel="stylesheet" media="screen" href="handgrid/demo/js/highlight/styles/github.css">
  <link rel="stylesheet" href="handgrid/demo/css/font-awesome/css/font-awesome.min.css">

  <!--
  Facebook open graph. Don't copy this to your project :)
  -->
  <!--<meta property="og:title" content="Load &amp; Save (Ajax)">
  <meta property="og:description"
        content="Use the onChange callback to track changes made in the table. In the example below, $.ajax is used to load and save grid data.">
  <meta property="og:url" content="http://handsontable.com/demo/ajax.html">
  <meta property="og:image" content="http://handsontable.com/demo/image/og-image.png">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="409">
  <meta property="og:image:height" content="164">
  <link rel="canonical" href="http://handsontable.com/demo/ajax.html">-->

  <!--
  Google Analytics for GitHub Page. Don't copy this to your project :)
  -->
 </script>
 <script>
$(function() {

	$( "#supplier" ).autocomplete({

	source: 'searchsupl_man.php',
	minLength: 1
	});

});


function autosearch(val,kv)
{
	//alert(' v = '+val+' kv '+kv.keyCode);
	//counter_index=document.getElementById('txt_counter_index').value.trim();
	var supp_id=document.frm.supplier.value;
	var func=document.getElementById("order_index").value;
	var i=0;
	if (kv.keyCode == 113) //alert("F2");
	{
	if(func)
	{
		window.open("purchase_pdt_search.php?row_id="+val+"&order_index="+func ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
	}
	else
	alert("Please Choose Order Id!");
	}


}


	function find_pay_amt()
	{
	//alert("amnt")
			adj_amt=grand_amt=grand_amt=pay=0;
			grand_amt=parseFloat(document.getElementById("txt_grand_tot_amt").value);
			if(!grand_amt)
			grand_amt=0;
			adj_amt=parseFloat(document.getElementById("txt_adj_amt").value);
			if(!adj_amt)
			adj_amt=0;
			pay=grand_amt-adj_amt;
			document.getElementById("txt_pay").value=pay.toFixed(2);
	}
	function chk_sr_rate(id)
	{
			var str_check=stringchknum(document.getElementById('txt_sr'+id));
			if(str_check==true)
			{
					sr=parseFloat(document.getElementById('txt_sr'+id).value.trim());
					mrp=parseFloat(document.getElementById("txt_mrp"+id).value.trim());
					supr=parseFloat(document.getElementById("txt_c_rate"+id).value.trim());
					if(mrp >= sr &&  sr >= supr)
					{
						return true;
					}
					else
					{
						document.getElementById('txt_sr'+id).value="";
						alert("Selling Rate must be less than mrp and greater than Supplier rate");
						document.getElementById('txt_sr'+id).focus();
						return false;
					}
			}
			else
			return false;

	}

		function resetall()
		{
			//document.getElementById("butn_company").value='Add Company';hidpastrpurchase_pdt_search.php?row_id="+val
			//var passtring=document.getElementById("hidpastr").value;
			window.parent.location.href='purchase_invoicehandgrid.php?funct='+passtring;
			//window.parent.location.href='purchase_invoicehandgrid.php?pastr='$encripted_menuidies;
		}

		function fullvalid(btnid)
		{
		//alert(btnid)
		// hot.instance.getDataAtCell(row, 5);
		 var Erowcount = hot.countRows();
		// alert(Erowcount)

		var rowcount=Erowcount-1;
		 //alert(Erowcount);
		// var Emptyrowcount = hot.countEmptyRows();
		// var rowcount=Erowcount-Emptyrowcount;
		 //alert(rowcount)

		/* var p1=hot.getDataAtCell(rowcount, 0);
		 var batchid=hot.getDataAtCell(rowcount, 3);
		 var expdate=hot.getDataAtCell(rowcount, 4);
		 var pack=hot.getDataAtCell(rowcount, 5);
		 var qty=hot.getDataAtCell(rowcount, 6);
		  var mrp=hot.getDataAtCell(rowcount, 10);
		  var suprate=hot.getDataAtCell(rowcount, 11);
		   var SellingRate=hot.getDataAtCell(rowcount, 17);*/
		// var Emptyrowcount = hot.countEmptyRows();
		// var rowcount=Erowcount-Emptyrowcount;
		// alert(rowcount)
		
			if(!document.getElementById("txt_invoice_no").value.trim())
			{
				alert("Please Enter A Invoice Number");
				document.getElementById("txt_invoice_no").focus();
				return false;
			}
			else if(!document.getElementById("txt_inv_date").value.trim())
			{
				alert("Please select A Invoice date");
				document.getElementById("txt_inv_date").focus();
				return false;
			}
			else if(!document.getElementById("txt_rcvd_date").value.trim())
			{
				alert("Please select A Received date");
				document.getElementById("txt_rcvd_date").focus();
				return false;
			}
			else if(!document.getElementById("supplier").value.trim())
			{
				alert("Please Enter A Supplier Name");
				document.getElementById("supplier").focus();
				return false;
			}
			else if(!document.getElementById("txt_gst_no").value.trim())
			{
				alert("Please Enter GST Number");
				document.getElementById("txt_gst_no").focus();
				return false;
			}
			

			else if(document.getElementById("stck_chckr").value==0)
			{
				alert("Please Select Stock Checked Person");
				document.getElementById("stck_chckr").focus();
				return false;
			}
			else if(document.getElementById("txt_grand_tot_amt").value==0)
			{
				alert("Please Select atleast One Product");
				//document.getElementById("txt_grand_tot_amt").focus();
				return false;
			}
			else
			{

					for(var i=0;i<rowcount;i++)
					{

					    var p1=hot.getDataAtCell(i, 0);
						var batchid=hot.getDataAtCell(i, 4);
						var expdate=hot.getDataAtCell(i, 5);
						var pack=hot.getDataAtCell(i, 6);
						var qty=hot.getDataAtCell(i, 7);
						var mrp=hot.getDataAtCell(i, 11);
						var suprate=hot.getDataAtCell(i, 12);
						//var Servtax=hot.getDataAtCell(i, 13);
						var SellingRate=hot.getDataAtCell(i, 21);

						if(p1==null)
						{
						alert("Please Choose a product");
						return false;
						}
						else if(batchid==null || batchid==0)
						{
						alert("Please Enter a Batch Id");
						return false;
						}
						else if(expdate==null || expdate=="")
						{
						alert("Please Enter a Expiry Date");
						return false;
						}
						else if(pack==null || pack=="" ||  pack==0)
						{
						alert("Please Enter a Package of Product");
						return false;
						}
						else if(qty==null || qty=="" ||  qty==0)
						{
						alert("Please Enter a Quantity");
						return false;
						}
						else if(mrp==0 )
						{
						alert("MRP is 0");
						//return false;
						}
						else if(suprate==null || suprate=="" ||  suprate==0 )
						{
						alert("Please Enter A Supplier Name");
						return false;
						}
						
						/*else if(SellingRate==null || SellingRate=="" ||  SellingRate==0 )
						{
						alert("Please Enter A Selling Rate");
						return false;
						}*/
					}

			}
			var date_check=check_receive_date();
			 if(date_check==true)
			 {
			    var proceed=confirm("Do you want to Proceed");
            
                   if(proceed==false)
					{
							return false;
					}
					else 
					{
							if(btnid=="approve")
							{
							document.getElementById("approve").disabled=true;
							}
							else 
							document.getElementById("approve").readonly=false;
							
							
							return true;
					}
			}
		}

		
		function go_print()
			{
					var txt_invoice_index=document.getElementById("txt_invoice_index").value;
					if(txt_invoice_index)
					window.open ('counter_issue_pdf.php?invoice_index='+txt_invoice_index);
			}
		
function clearall()
{
document.getElementById('txt_inv_date').value=today;
document.getElementById('txt_lr').value="";
document.getElementById('txt_despatch').value="";
document.getElementById('txt_grand_tot_amt').value="";
document.getElementById('supplier').value="";
document.getElementById('txt_rcvd_date').value=today;
document.getElementById('txt_adj_amt').value="";
document.getElementById('txt_remarks').value="";
document.getElementById('cmb_tax').value="";
document.getElementById('txt_app_stat').value="";
document.getElementById('txt_prod_code1').value="";
document.getElementById('product_sel1').value="";
document.getElementById('hsn1').value="";
document.getElementById('txt_type1').value="";
document.getElementById('txt_mfg1').value="";
document.getElementById('txt_batch1').value="";
document.getElementById('txt_exp_date1').value="";
document.getElementById('txt_pack1').value="";
document.getElementById('txt_qty1').value="";
document.getElementById('txt_free_pack1').value="";
document.getElementById('txt_replace1').value="";
document.getElementById('txt_mrp1').value="";
document.getElementById('txt_c_rate1').value="";
document.getElementById('txt_sr1').value="";
document.getElementById('txt_amt1').value="";
document.getElementById('txt_stax1').value="";
document.getElementById('txt_disc1').value="";
document.getElementById('txt_supr1').value="";
document.getElementById('txt_pay').value="";
document.getElementById('txt_tot_qty1').value="";
document.getElementById('txt_atax_amt1').value="";
document.getElementById('stck_chckr').value=0;
document.getElementById('save').value='Save';
document.getElementById('save').disabled=false;
//document.getElementById('btn_approve').disabled=false;

}
function showIETooltip(cboname)
{
	alert(cboname);
	var obj = document.getElementById(cboname);
	if(cboname=='txt_mrp1')              tooltip =  document.getElementById('dvDiv1');
	tooltip.innerHTML = obj.options[obj.selectedIndex].title;
	//alert(tooltip.innerHTML);
	//alert(tooltip.innerHTML);
	/*  mouseX=e.pageX?e.pageX:e.clientX;
	mouseY=e.pageY?e.pageY:e.clientY;
	tooltip.style.left=mouseX+50;
	tooltip.style.top=mouseY;*/

    tooltip.style.display = 'block';
	var t=setTimeout(function (){tooltip.style.display = 'none';} ,3000);
}
function hideIETooltip(tooltip){
	tooltip.innerHTML = '';
	tooltip.style.display = 'none';
}
function invoicecheck()
{

if(document.getElementById("txt_invoice_no").value=="")
{
alert("Please enter the invoice number");
return false;
}
else
return true;
}

function check_receive_date()
{
   var rec_date=document.getElementById("txt_rcvd_date").value;
   
			var today = new Date();
			var dd = today.getDate();
			var mm = today.getMonth()+1; //January is 0!
			var yyyy = today.getFullYear();
			
			if(dd<10) {
			dd = '0'+dd
			} 
			
			if(mm<10) {
			mm = '0'+mm
			} 
			
			today = dd + '/' + mm + '/' + yyyy;
			//alert(today);
			//alert(rec_date);
			
			

			if(today==rec_date)
			{
			  return true;
			}
			else
			{
			 alert("Please verify the Received On Date");
			   return false;
			}

}

</script>
  <script>
			  //total qty
			    function calculatedColumnRender(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.NumericCell.renderer.apply(this, arguments);
        cellProperties.readOnly = true;

        var pack_qty=0, qty=0,free_pack=0,replace_pack=0;
        pack_qty = instance.getDataAtCell(row, 6);
        qty = instance.getDataAtCell(row, 7);
		free_pack = instance.getDataAtCell(row, 8);
		replace_pack = instance.getDataAtCell(row, 9);
		 if(!free_pack) free_pack=0;
		 if(!replace_pack) replace_pack=0;
		if(!qty) qty=0;
		 tot_qty=0;
		tot_qty=pack_qty * qty;
		tot_qty=tot_qty+(pack_qty*free_pack);
		tot_qty=tot_qty+(pack_qty*replace_pack);
		 cellProperties.readOnly = false;
		//alert(cmb_tax)
		 td.innerHTML = tot_qty;

       //  find_tot_tax(row);
    }
//2nd fun
  function calculatedColumntaxRender(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.NumericCell.renderer.apply(this, arguments);
        cellProperties.readOnly = true;
	     var pack_qty=0, qty=0,free=0;
        pack_qty = instance.getDataAtCell(row, 6);
		free = instance.getDataAtCell(row, 8);
		if(!free) free=0;
		 qty = instance.getDataAtCell(row, 7);
		var cmb_tax=document.getElementById("cmb_tax").value.trim();
		//var excise= instance.getDataAtCell(row, 12);
			//if(!excise) excise=0;
			//var qtywithfree=instance.getDataAtCell(row, 9);
			//var qtywithoutfree=qtywithfree-(free*pack_qty);
			var mrp=supr=stax=tot_qty=crate=amount=0;
			mrp=instance.getDataAtCell(row, 11);
			if(!mrp)mrp=0;
			 supr=instance.getDataAtCell(row, 12);
			 if(!supr)supr=0;
			// stax=instance.getDataAtCell(row, 13);
			 //if(!stax) stax=0;
			 var cgst= instance.getDataAtCell(row, 14);
			  var sgst= instance.getDataAtCell(row, 15);
			   var igst= instance.getDataAtCell(row, 16);
			    var ugst= instance.getDataAtCell(row, 17);
			 if(cgst >0 )
			 cgst=cgst;
			else
			 cgst=0;
			if(sgst >0 )
			 sgst=sgst;
			else
			sgst=0;
			if(ugst >0 )
			ugst=ugst;
			else
			ugst=0;
			if(igst >0 )
			 igst=igst;
			else
			 igst=0;
			 var newval=parseFloat(cgst) + parseFloat(sgst) + parseFloat(igst) +parseFloat(ugst);
			stax=newval;
			 var disc=instance.getDataAtCell(row, 13);
			if(!disc) disc=0;

			 if(cmb_tax=="SR")
			{
			  var newqty=qty;
				
				 if(disc!=0 || disc!="")
				{
				newsupr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc)/100);
				}
				else
				{
				newsupr=parseFloat(supr);
				}
				
					var taxval=document.getElementById("taxvalSr").value;
					tot_qty=newsupr*(stax/100);
					tot_qty=tot_qty/taxval;

				}
			// cellProperties.readOnly = false;

		//alert(cmb_tax)
		//if(tot_qty)tot_qty=round(tot_qty,2);
		 td.innerHTML = tot_qty.toFixed(4);


		
		 
		 value=tot_qty.toFixed(4);
		 Taxresultarray[row]=parseFloat(newqty)*value;
		// Qtyresultarray[row]=newqty;

		var TaxsumArray=0;
		for( var k = 0; k < Taxresultarray.length; k++ ){

				TaxsumArray+=parseFloat(Taxresultarray[k]);
				// var newqty = instance.getDataAtCell(row, 6);

				/*//
				//document.getElementById('hidden_grand_tot_amt').value=sumArray.toFixed(2);*/
				// if(newqty) var sqty=newqty;
				//var taxt=sqty*TaxsumArray;
				if(TaxsumArray) 
				{
				document.getElementById('txt_tot_taxvalue').value=TaxsumArray.toFixed(2);
				document.getElementById('txt_total_tax').value=TaxsumArray.toFixed(2);
				}
				//else
				//document.getElementById('txt_tot_taxvalue').value=TaxsumArray.toFixed(2);
				}
				
				/*taxabl_value=parseFloat(newsupr)*parseFloat(newqty);
				 Taxresultarraynew[row]=taxabl_value;
				var TaxablesumArray=0;
			`for( var k = 0; k < Taxresultarraynew.length; k++ ){

				TaxablesumArray+=parseFloat(TaxablesumArray[k]);
				if(TaxablesumArray) 
				{
				document.getElementById('txt_taxable_amt').value=TaxablesumArray.toFixed(2);
				
				}
				
				}*/

       find_tot_taxable();
    }
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////added for taxable amount calculation
function find_tot_taxable()
{
 var total_tax=document.getElementById('txt_tot_taxvalue').value ;
 var grant_total=document.getElementById('txt_grand_tot_amt').value ;
var taxable_amt=parseFloat(grant_total)-parseFloat(total_tax);
if(taxable_amt > 0)
document.getElementById("txt_taxable_amt").value=taxable_amt.toFixed(2);
else
document.getElementById("txt_taxable_amt").value=0;
}
	//2nd fun
  function calculatedColumncrate(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.NumericCell.renderer.apply(this, arguments);

		//alert(cellProperties.className)
		/*if(col==16 && prop=='ratecol' && row==0)
		{
		cellProperties.editor = 'text';
		}
		/*else */
		//cellProperties.editor = false;

        cellProperties.readOnly = false;
		//cellProperties.allowInvalid = true;
        var pack_qty=0, qty=0,free=0;
        pack_qty = instance.getDataAtCell(row, 6);
		var ratecol=instance.getColHeader(20);


		//alert(instance.getDataAtCell(1, 15));
		free = instance.getDataAtCell(row, 8);
		if(!free) free=0;
		 qty = instance.getDataAtCell(row, 7);
		 if(!qty) qty=0;
//		var qtywithfree=(free*pack_qty)+(qty*pack_qty);
//		var qtywithoutfree=qtywithfree-(free*pack_qty);


		var cmb_tax=document.getElementById("cmb_tax").value.trim();
		
			var mrp=supr=stax=tot_qty=crate=amount=0;
			mrp=instance.getDataAtCell(row, 11);
			if(!mrp)mrp=0;
			 supr=instance.getDataAtCell(row, 12);
			 if(!supr)supr=0;
			// stax=instance.getDataAtCell(row, 13);
			 //if(!stax) stax=0;
			 var cgst= instance.getDataAtCell(row, 14);
			  var sgst= instance.getDataAtCell(row, 15);
			   var igst= instance.getDataAtCell(row, 16);
			    var ugst= instance.getDataAtCell(row, 17);
			 if(cgst >0 )
			 cgst=cgst;
			else
			 cgst=0;
			if(sgst >0 )
			 sgst=sgst;
			else
			sgst=0;
			if(ugst >0 )
			ugst=ugst;
			else
			ugst=0;
			if(igst >0 )
			 igst=igst;
			else
			 igst=0;
			 var newval=parseFloat(cgst) + parseFloat(sgst) + parseFloat(igst) +parseFloat(ugst);
			stax=newval;
			 var disc=instance.getDataAtCell(row, 13);
			if(!disc) disc=0;

			 if(cmb_tax=="SR")
			{
			  var newqty=qty;
				
				 if(disc!=0 || disc!="")
				{
				newsupr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc)/100);
				}
				else
				{
				newsupr=parseFloat(supr);
				}
				
					var taxval=document.getElementById("taxvalSr").value;
					tot_qty=newsupr*(stax/100);
					tot_qty=tot_qty/taxval;

			}
			ax=tot_qty.toFixed(4);
			if(!ax)
			ax=0;
			crate1=parseFloat(newsupr)+parseFloat(ax);
			free = instance.getDataAtCell(row, 8);
			if(!free) free=0;
			qty = instance.getDataAtCell(row, 7);
			if(!qty) qty=0;
			var qtywithfree=parseFloat(free)+parseFloat(qty);
			var qtywithoutfree=parseFloat(qty);
			var crate_new=parseFloat(crate1) * parseFloat(qtywithoutfree);
			var crate_new1=parseFloat(crate_new)/parseFloat(qtywithfree);
			crate=crate_new1;//parseFloat(newsupr)+parseFloat(ax);
			var appstatus=document.getElementById("hiddenstatus").value;
			if(crate > 0)
			 td.innerHTML = crate.toFixed(4);
			else
			td.innerHTML =0;
		
    }
	

	////3rd function for Selling rate with Tax --readonly on 151121

  function calculatedColumnSrTax(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.NumericCell.renderer.apply(this, arguments);

		//alert(cellProperties.className)
		/*if(col==16 && prop=='ratecol' && row==0)
		{
		cellProperties.editor = 'text';
		}
		/*else */
		//cellProperties.editor = false;

        cellProperties.readOnly = false;
		//cellProperties.allowInvalid = true;
        var pack_qty=0, qty=0,free=0;
        pack_qty = instance.getDataAtCell(row, 6);
		var ratecol=instance.getColHeader(20);


		//alert(instance.getDataAtCell(1, 15));
		free = instance.getDataAtCell(row, 8);
		if(!free) free=0;
		 qty = instance.getDataAtCell(row, 7);
		 if(!qty) qty=0;
//		var qtywithfree=(free*pack_qty)+(qty*pack_qty);
//		var qtywithoutfree=qtywithfree-(free*pack_qty);


		var cmb_tax=document.getElementById("cmb_tax").value.trim();
		
			var mrp=supr=stax=tot_qty=crate=amount=0;
			mrp=instance.getDataAtCell(row, 11);
			if(!mrp)mrp=0;
			 supr=instance.getDataAtCell(row, 12);
			 if(!supr)supr=0;
			// stax=instance.getDataAtCell(row, 13);
			 //if(!stax) stax=0;
			 var cgst= instance.getDataAtCell(row, 14);
			  var sgst= instance.getDataAtCell(row, 15);
			   var igst= instance.getDataAtCell(row, 16);
			    var ugst= instance.getDataAtCell(row, 17);
			 if(cgst >0 )
			 cgst=cgst;
			else
			 cgst=0;
			if(sgst >0 )
			 sgst=sgst;
			else
			sgst=0;
			if(ugst >0 )
			ugst=ugst;
			else
			ugst=0;
			if(igst >0 )
			 igst=igst;
			else
			 igst=0;
			 var newval=parseFloat(cgst) + parseFloat(sgst) + parseFloat(igst) +parseFloat(ugst);
			stax=newval;
			 var disc=instance.getDataAtCell(row, 13);
			if(!disc) disc=0;

			 if(cmb_tax=="SR")
			{
			  var newqty=qty;
				
				 if(disc!=0 || disc!="")
				{
				newsupr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc)/100);
				}
				else
				{
				newsupr=parseFloat(supr);
				}
				
					var taxval=document.getElementById("taxvalSr").value;
					tot_qty=newsupr*(stax/100);
					tot_qty=tot_qty/taxval;

			}
			ax=tot_qty.toFixed(4);
			if(!ax)
			ax=0;
//new
var appstatus=document.getElementById("hiddenstatus").value;
if(appstatus==3)
{

		 var sell_rate= instance.getDataAtCell(row, 20);
      if(!sell_rate) sell_rate=0;
 }
 else
 {
 	var sell_rate= instance.getDataAtCell(row, 21);
      if(!sell_rate) sell_rate=0;
  }

if(sell_rate)
{

	var sel_counter_rate=(sell_rate+((sell_rate*stax)/100));
}
else sel_counter_rate=0;

			crate1=parseFloat(sell_rate)+parseFloat(ax);
			free = instance.getDataAtCell(row, 8);
			if(!free) free=0;
			qty = instance.getDataAtCell(row, 7);
			if(!qty) qty=0;
			var qtywithfree=parseFloat(free)+parseFloat(qty);
			var qtywithoutfree=parseFloat(qty);
			var crate_new=parseFloat(crate1) * parseFloat(qtywithoutfree);
			var crate_new1=parseFloat(crate_new)/parseFloat(qtywithfree);
			crate=crate_new1;//parseFloat(newsupr)+parseFloat(ax);
			var appstatus=document.getElementById("hiddenstatus").value;
			if(sel_counter_rate > 0)
			 td.innerHTML = sel_counter_rate.toFixed(4);
			else
			td.innerHTML =0;
		
    }



	/////end
	
	
	  function calculatedColumnamount(instance, td, row, col, prop, value, cellProperties) {
      Handsontable.NumericCell.renderer.apply(this, arguments);
		//alert(value+"===="+cellProperties);
		//var grandtot=0;
      //  cellProperties.readOnly = true;

	 // var result = [];

		c_rate=qty=amt=free=pack_qty=0;
		 pack_qty = instance.getDataAtCell(row, 6);
		free = instance.getDataAtCell(row, 8);
		if(!free) free=0;
		//var qtywithfree=instance.getDataAtCell(row, 9);
		 qty = instance.getDataAtCell(row, 7);
		 if(!qty) qty=0;
		var totqty4amount=(qty*pack_qty);
		if(!totqty4amount)totqty4amount=0;
		//var colnhdntot=instance.setDataAtCell(row, 19, 10);
		////crate
		//  var free_pack=0,replace_pack=0;
     //   pack_qty = instance.getDataAtCell(row, 5);
		//free = instance.getDataAtCell(row, 7);
		//if(!free) free=0;
		//var qtywithfree=instance.getDataAtCell(row, 9);
		// qty = instance.getDataAtCell(row, 6);
		// if(!qty) qty=0;
		var qtywithfree=(free*pack_qty)+(qty*pack_qty);

		var qtywithoutfree=qtywithfree-(free*pack_qty);


		var cmb_tax=document.getElementById("cmb_tax").value.trim();
			mrp=instance.getDataAtCell(row, 11);
			if(!mrp)mrp=0;
			 supr=instance.getDataAtCell(row, 12);
			 if(!supr) supr=0;
			 var cgst= instance.getDataAtCell(row, 14);
			  var sgst= instance.getDataAtCell(row, 15);
			   var igst= instance.getDataAtCell(row, 16);
			    var ugst= instance.getDataAtCell(row, 17);
			 if(cgst >0 )
			 cgst=cgst;
			else
			 cgst=0;
			if(sgst >0 )
			 sgst=sgst;
			else
			sgst=0;
			if(ugst >0 )
			ugst=ugst;
			else
			ugst=0;
			if(igst >0 )
			 igst=igst;
			else
			 igst=0;
			 var newval=parseFloat(cgst) + parseFloat(sgst) + parseFloat(igst) +parseFloat(ugst);
			stax=newval;
			
			 var disc=instance.getDataAtCell(row, 13);
			if(!disc) disc=0;

		 if(cmb_tax=="SR")
			{
			  var newqty=qty;
				
				 if(disc!=0 || disc!="")
				{
				newsupr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc)/100);
				}
				else
				{
				newsupr=parseFloat(supr);
				}
				
					var taxval=document.getElementById("taxvalSr").value;
					tot_qty=newsupr*(stax/100);
					tot_qty=tot_qty/taxval;

			}
			var edcramount=instance.getDataAtCell(row, 20);
			//var ax=instance.getDataAtCell(row, 14);
			//if(!ax)ax=0;
			//alert(ax)
			//var newsup=document.getElementById("txt_newsupr"+id).value;
			if(edcramount)
			{
			c_rate=parseFloat(edcramount);
			}
			else
			{
			free = instance.getDataAtCell(row, 8);
			if(!free) free=0;
			//var qtywithfree=instance.getDataAtCell(row, 9);
		 	qty = instance.getDataAtCell(row, 7);
			 if(!qty) qty=0;
			if(free>0)
			{
			crate1=parseFloat(newsupr)+parseFloat(tot_qty);
			
			var qtywithfree=parseFloat(free)+parseFloat(qty);
			var qtywithoutfree=parseFloat(qty);
			
			var crate_new=parseFloat(crate1) * parseFloat(qtywithoutfree);
			var crate_new1=parseFloat(crate_new)/parseFloat(qtywithfree);
			c_rate=crate_new1;
			
			}
			else
			{
			 c_rate=parseFloat(newsupr)+parseFloat(tot_qty);
			 }
			}
			if(free>0) var newwqty=parseFloat(qty)+parseFloat(free);
			else
			var newwqty=parseFloat(qty);
			
			amt=parseFloat(newwqty)*parseFloat(c_rate);		
			td.innerHTML = amt.toFixed(2);
		
		 value=amt.toFixed(2);
		 resultarray[row]=value;

		var sumArray=0;
		var final_taxable_value=0;
		for( var m = 0; m < resultarray.length; m++ ){

				sumArray+=parseFloat(resultarray[m]);
							
				document.getElementById('txt_grand_tot_amt').value=sumArray.toFixed(2);
				var adjamnt=document.getElementById('txt_adj_amt').value;
				if(adjamnt)
				{
				//document.getElementById('txt_adj_amt').value="";
				document.getElementById('txt_pay').value=sumArray.toFixed(2)-parseFloat(adjamnt).toFixed(2);
				}
				else
				{
				// document.getElementById('txt_adj_amt').value="";
				// document.getElementById('txt_pay').value="";
				document.getElementById('txt_pay').value=sumArray.toFixed(2);
				}
				//document.getElementById('hidden_grand_tot_amt').value=450;
				//total += someArray[i]
				}

}

 function calculatedColumnamountnew(instance, td, row, col, prop, value, cellProperties) {
      Handsontable.NumericCell.renderer.apply(this, arguments);


		c_rate=qty=amt=free=pack_qty=0;
		 pack_qty = instance.getDataAtCell(row, 6);
		free = instance.getDataAtCell(row, 8);
		if(!free) free=0;
		//var qtywithfree=instance.getDataAtCell(row, 9);
		 qty = instance.getDataAtCell(row, 7);
		 if(!qty) qty=0;
		var totqty4amount=(qty*pack_qty);
		if(!totqty4amount)totqty4amount=0;
		
		var qtywithfree=(free*pack_qty)+(qty*pack_qty);

		var qtywithoutfree=qtywithfree-(free*pack_qty);


		var cmb_tax=document.getElementById("cmb_tax").value.trim();
			mrp=instance.getDataAtCell(row, 11);
			if(!mrp)mrp=0;
			 supr=instance.getDataAtCell(row, 12);
			 if(!supr) supr=0;
			 var cgst= instance.getDataAtCell(row, 14);
			  var sgst= instance.getDataAtCell(row, 15);
			   var igst= instance.getDataAtCell(row, 16);
			    var ugst= instance.getDataAtCell(row, 17);
			 if(cgst >0 )
			 cgst=cgst;
			else
			 cgst=0;
			if(sgst >0 )
			 sgst=sgst;
			else
			sgst=0;
			if(ugst >0 )
			ugst=ugst;
			else
			ugst=0;
			if(igst >0 )
			 igst=igst;
			else
			 igst=0;
			 var newval=parseFloat(cgst) + parseFloat(sgst) + parseFloat(igst) +parseFloat(ugst);
			stax=newval;
			
			 var disc=instance.getDataAtCell(row, 13);
			if(!disc) disc=0;
			
			 if(cmb_tax=="SR")
				{
				  var newqty=qty;
					
					 if(disc!=0 || disc!="")
					{
					newsupr=parseFloat(supr)-(parseFloat(supr)*parseFloat(disc)/100);
					}
					else
					{
					newsupr=parseFloat(supr);
					}
					
						var taxval=document.getElementById("taxvalSr").value;
						tot_qty=newsupr*(stax/100);
						tot_qty=tot_qty/taxval;
	
				}
			var edcramount=instance.getDataAtCell(row, 19);
			//var ax=instance.getDataAtCell(row, 14);
			//if(!ax)ax=0;
			//alert(ax)
			//var newsup=document.getElementById("txt_newsupr"+id).value;
			if(edcramount)
			{
			c_rate=parseFloat(edcramount);
			}
			else
			{
			crate1=parseFloat(newsupr)+parseFloat(ax);
			free = instance.getDataAtCell(row, 8);
			if(!free) free=0;
			qty = instance.getDataAtCell(row, 7);
			if(!qty) qty=0;
			var qtywithfree=parseFloat(free)+parseFloat(qty);
			var qtywithoutfree=parseFloat(qty);
			if(free>0)
			{
			var crate_new=parseFloat(crate1) * parseFloat(qtywithoutfree);
			var crate_new1=parseFloat(crate_new)/parseFloat(qtywithfree);
			c_rate=crate_new1;
			
			}
			else
		 c_rate=parseFloat(newsupr)+parseFloat(tot_qty);
			// c_rate=parseFloat(newsupr)+parseFloat(tot_qty);
			}
			if(free>0) var newwqty=(qty)+parseFloat(free);
			else
			var newwqty=parseFloat(qty);
			amt=parseFloat(newwqty)*c_rate;
			
		 td.innerHTML = amt.toFixed(2);
		//if(amt>0)
		//{
		 value=amt.toFixed(2);
		 resultarray[row]=value;

		var sumArray=0;
		for( var m = 0; m < resultarray.length; m++ ){

				sumArray+=parseFloat(resultarray[m]);
				// alert(sumArray);
				//document.getElementById('hidden_grand_tot_amt').value=sumArray.toFixed(2);
				document.getElementById('txt_grand_tot_amt').value=sumArray.toFixed(2);
				var adjamnt=document.getElementById('txt_adj_amt').value;
				if(adjamnt)
				{
				//document.getElementById('txt_adj_amt').value="";
				document.getElementById('txt_pay').value=sumArray.toFixed(2)-parseFloat(adjamnt).toFixed(2);
				}
				else
				{
				 document.getElementById('txt_adj_amt').value="";
				 document.getElementById('txt_pay').value="";
				}
				//document.getElementById('hidden_grand_tot_amt').value=450;
				//total += someArray[i]
				}

}

	 $(document).on('click', '.close', function(){
        $(this).parent().hide(400);
    });

	 function split_supplier(value)
		{
		var split_value=value.split('***');
		document.getElementById("supplier").value=split_value[0];
		}



	</script>
<style type="text/css">
	.mandatory
	{
		color:red;
	}
	.verysmalltxtexp {
	background-image:url(images/form_bg.jpg);
	background-repeat:repeat-x;
	border:1px solid #d1c7ac;
	width: 57px;
	color:#333333;
	font-size:12px;
	padding:3px;
	margin-right:4px;
	margin-bottom:8px;
	font-family:Arial, Helvetica, sans-serif;
	}
	.close {
    float: right;
    color: #f00;
    cursor:pointer;


	font-size:20px;
}
	</style>
	<style type="text/css">
	@import url("../js/jscalendar/calendar-win2k-cold-2.css");
	</style>
	<style type="text/css">
	@import url("../css/mcpmsstyle.css");
	</style>
</head>

<body>
<?php
	MasterPageHeader("../");
	?>
<br><br><br><br>
		<?php
		//$flagfunc=1;
	if($flagfunc)
	{
	?>
	<form id="frm" name="frm" method="post" >
	<div id="loading" align="center" style="
			width: 100%;
		   height: 100%;
		   top: 0px;
		   left: 0px;
		   position: fixed;
		   display: none;
		   opacity: 0.7;
		   background-color: #fff;
		   z-index: 100;
		   text-align: center;" >
	  <p align="center" style="font-size: large; top:50px; left:30px;">

		<img align="" src="../images/processing.gif" width="5%" height="5%" style="position: absolute;
  top: 350px;
  left: 520px;
  z-index: 100; ">

	  </p>
</div>
<input type="hidden" name="txt_invoice_index" id="txt_invoice_index" value="">
	<input type="hidden" name="product_num" id="product_num" value="">
	<input type="hidden" name="txt_app_stat" id="txt_app_stat" value="">
	<input type="hidden" name="hidsaveval" id="hidsaveval" value="<?php print($savefunc)?>">
	<input type="hidden" name="updateval" id="updateval" value="<?php print($updatefunc)?>">
	<input type="hidden" name="hiddeleteval" id="hiddeleteval" value="<?php print($deletefunc)?>">
	<input type="hidden" name="hidaprvval" id="hidaprvval" value="<?php print($approvfunc)?>">
<table width="90%" cellpadding="3" cellspacing="3" border="0" align="center" class="tb_main1m">
		<tr class="headerrow">
			<td colspan="6" align="center"><b>PURCHASE INVOICE </b></td>
		</tr>
		<tr>
		<td colspan="4" >
		       <!--   <fieldset  class="fieldsetnew1" >-->
			    <fieldset  class="fieldsetnew" >

		        <table width="100%" border='0' >
                  <tr>
                    <td colspan="6" ><legend style="width:50% ">Invoice Details</legend>
                    </td>
                  </tr>
                  <tr>
                    <td width="88" align="left">Invoice No <span class="mandatory">*</span></td>
                    <td width="3">:</td>
                    <td width="164" ><input type="text" name="txt_invoice_no" id="txt_invoice_no" class="txtbox" value=""  maxlength="20" autofocus="autofocus" onChange="invoice_chk(this)" ></td>
                    <td width="34" rowspan="5" align="left">Order No. </td>
                    <td width="4" rowspan="5" >:</td>
                    <td width="20%" rowspan="5" align="justify">
					<input type="hidden" id="order_count"/>
					<div id="order_sel_box" style='
					height:200px;
					display: block;
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					width: 70%;'>
                     </div></td>
					 <td width="211" rowspan="6" align="left"><input type="hidden" name="order_no" id="order_no">
					<div id="order_det_box" style="display:block;
					padding: 8px 20px 5px
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					overflow: auto;
					height:200px;
					width: 98%;'" >

					</div>
					</td>

                  </tr>
                  <tr>
                    <td align="left"> Invoice Date <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_inv_date" id="txt_inv_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
                        <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal1"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_inv_date",
				ifFormat : "%d/%m/%Y",
				button : "cal1"
				});
			    </script></td>
                  </tr>
                  <tr>
                    <td  align="left">Received On <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_rcvd_date" id="txt_rcvd_date" value="<?php echo $curnt_date;?>" onBlur="checkDate(this);" class="txtbox"  maxlength="10">
                        <img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                        <script type="text/javascript">
				Calendar.setup({
				inputField : "txt_rcvd_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				});
			</script></td>
                  </tr>
                  <tr>
                    <td  align="left"> Supplier Id <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="supplier" id="supplier" class="txtbox"  maxlength="20" onClick="return invoicecheck();" onChange="split_supplier(this.value);" onBlur="loadOrder_product(document.getElementById('supplier'),'Load_Supplier');">
					<input type="hidden" name="order_index" id="order_index" value="">

					</td>
                  </tr>
                  <tr>
                  <!--  <td  align="left"> LR No. <span class="mandatory">*</span></td>-->
				  <td  align="left"> LR No.</td>
                    <td >:</td>
                    <td ><input type="text" name="txt_lr" id="txt_lr" class="txtbox"  maxlength="20"/></td>
                  </tr>
				   <tr>
                  <!--  <td  align="left"> LR No. <span class="mandatory">*</span></td>-->
				  <td  align="left">GST No.<span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><input type="text" name="txt_gst_no" id="txt_gst_no" class="txtbox"  maxlength="20" onClick="gstnum(document.getElementById('supplier'));"/></td>
                  </tr>
                  <tr>
                    <td  align="left"> Tax on <span class="mandatory">*</span></td>
                    <td >:</td>
                    <td ><select name="cmb_tax" id="cmb_tax"  onChange="tax_Change(this.value);">
                      <?php ?>
                     <!-- <option value="MRP">MRP</option>-->
					    <option value="SR">SR</option>
                      </select>
                    </td>
			        <td align="left"> Desp By. </td>
			        <td >:</td>
			        <td ><input name="txt_despatch" id="txt_despatch" type="text"></td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td></td>
                    <td><input type="hidden" name="taxvalMrp" id="taxvalMrp" value=<?php echo $taxvalMRP ?>></td>
					<td><input type="hidden" name="taxvalSr" id="taxvalSr" value=<?php echo $taxvalSR ?>></td>

                    <td>&nbsp;</td>
                    <td></td>
                  </tr>
                </table>
          </fieldset>
         </td>

  </tr>

		<tr >
			<td width="17%" >&nbsp;</td>
			<td width="1%"><input type="hidden" id="pak_index" name="pak_index"><input type="hidden" id="hdninvoice" name="hdninvoice"></td>
			<td width="36%" align="right"><!--<input  type="submit" name="butn_save" id="butn_save" value="Save" onClick="return fullvalid(this.id);" <?php //if($savefunc<>1) { echo "class='button1'";  echo 'disabled'; } else echo "class='button1m'";?>>-->
			<input name="btn_approve" id="btn_approve" class="button1m" type="submit" style="display:none;" value="Approve"></td>
			 <input type="Button" name="btn_print" id="btn_print" class="button1m" value="Print" onClick="go_print();" style=" display : none "></td>
			<td width="40%" align="left"><input type="submit" name="butn_clear" id="butn_clear" class="button1m" value="Clear" onClick="return clearall();"/></td></td>
			<td width="5%">&nbsp;</td>
			<td width="1%"></td>

		</tr>
		</table>
	</form>
	 <div id="order_qty_box" style="display:none;
					padding: 8px 15px 5px ;
					border: 2px #dadada solid;
					background-color:#FFFFFF;
					overflow: hidden;
					height:70px;
					width: 50%;'" ><span id='close' class="close" title="close">X</span> </div>
					<!--<div id="prev_det_box" style="display:none;
					padding: 8px 20px 5px 10px;
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					width: 400px;'"  align="center">

					</div>-->
<div class="wrapper">

  <div class="wrapper-row">


    <div id="container">
      <div class="columnLayout">

        <div class="rowLayout">
         <fieldset   class="fieldsetnew1">
		    <div class="descLayout">
		    <div class="pad" data-jsfiddle="example1">

		   <legend >Product Details</legend>

<div class="button-container">
   <button name="save" id="save">Save</button>
				 <button name="update" id="update"  disabled  st>Update</button>
				  <button name="approve" id="approve" disabled >Approve</button>
                <label><input type="checkbox" name="autosave" id="autosave" checked="checked" autocomplete="off"> Autosave</label></div>

			  <p>
               <!-- <button name="load" id="load" disabled>Load</button>onClick="return fullvalid(this.id);"-->
              
              </p>



              <pre id="example1console" class="console"></pre>
              <div id="example1"></div>
            </div>
           </div>

          <div class="codeLayout">
            <div class="pad">

				<div align="center"><font class="txtnewhead">Total Tax</font><input type="text" name="txt_tot_taxvalue" id="txt_tot_taxvalue" class="bigsmall" readonly="readonly"></div>
<div ><fieldset  class="fieldsetnew2" >
            <table align="center" width="100%" >
              <tr>
                <td colspan="4" >
                    </td>
              </tr>
              <tr>
                <td width="444" align="left">Remarks</td>
                <td width="96" align="left">&nbsp;</td>
                <td width="3"  ></td>
                <td width="145" >&nbsp;</td> <!--<td width="100"><input type="hidden" name="order_no" id="order_no">
					<div id="prev_det_box" style="display:block;
					padding: 8px 20px 5px
					border: 1px #dadada solid;
					background-color:#FFFFFF;
					width: 200px;'" >

					</div></td>-->
              </tr>
              <tr>
                <td rowspan="3" align="left"><textarea  cols="50" rows="7" id="txt_remarks" name="txt_remarks" ></textarea></td>
           <!--     <td width="96" align="left">Total Amount </td>
                <td width="3" >:</td>
				<script type="text/javascript">
				/*alert("test"+resultarray.length);
				var sumArray=0;
				for( var i = 0; i < =resultarray.length; i++ ){
				sumArray+=resultarray[i];
				//document.getElementById('hidden_grand_tot_amt').value=sumArray;
				document.getElementById('hidden_grand_tot_amt').value=450;
				//total += someArray[i]
				}*/
				</script>
                <td width="145"  ><input name="txt_grand_tot_amt" id="txt_grand_tot_amt" type="text" readonly="true">
				<input name="hidden_grand_tot_amt" id="hidden_grand_tot_amt" type="hidden"><input name="last_grand_tot_amt" id="last_grand_tot_amt" type="hidden"><input name="hiddenstatus" id="hiddenstatus" type="hidden"></td>
				-->
				<td width="96" align="left">Taxable Amount </td>
				 <td width="145"  ><input name="txt_taxable_amt" id="txt_taxable_amt" type="text" readonly="true">
              </tr>
			  <tr>
			  <td width="96" align="left">Total tax</td>
				 <td width="145"  ><input name="txt_total_tax" id="txt_total_tax" type="text" readonly="true">
			  </tr>
			  <tr>
			  <td width="96" align="left">Total Amount </td>
               	<script type="text/javascript">
				/*alert("test"+resultarray.length);
				var sumArray=0;
				for( var i = 0; i < =resultarray.length; i++ ){
				sumArray+=resultarray[i];
				//document.getElementById('hidden_grand_tot_amt').value=sumArray;
				document.getElementById('hidden_grand_tot_amt').value=450;
				//total += someArray[i]
				}*/
				</script>
                <td width="145"  ><input name="txt_grand_tot_amt" id="txt_grand_tot_amt" type="text" readonly="true">
				<input name="hidden_grand_tot_amt" id="hidden_grand_tot_amt" type="hidden"><input name="last_grand_tot_amt" id="last_grand_tot_amt" type="hidden"><input name="hiddenstatus" id="hiddenstatus" type="hidden"></td>
			  </tr>
              <tr>
                <td  width="145" align="left"></td>
                <td width="145" >Adjusted Amount </td>
			 <td width="145" ><input name="txt_adj_amt" id="txt_adj_amt" onChange="return stringchknum(this),find_pay_amt();" type="text"></td>
              </tr>
              <tr>
			  <td  width="145" align="left"></td>
                <td width="145"  align="left">Payable Amount </td>
                 <td width="145" ><input name="txt_pay" id="txt_pay" type="text" readonly="false"  ></td>
              </tr>
			    <tr>
                <td colspan="4" align="center">

              </tr>
			  <tr>
                <td colspan="1" align="right">Stock Checked By <span class="mandatory">*</span> :</td>
				<td colspan="1" align="center"><select name="stck_chckr" id="stck_chckr" onChange="">
				<option value="0" selected>--Select--</option>
				<?php  LoadCombo($conn,"security.userdetails","userid","employeename",'',"order by employeename asc"); ?>
				</select></td>
				<td colspan="1" align="center"></td>
				<td colspan="1" align="center"></td>
              </tr>
            </table>
		    </fieldset></div>

              <script data-jsfiddle="example1">

                 var
              $container = $("#example1"),
              $console = $("#exampleConsole"),

              $parent = $container.parent(),
              autosaveNotification,
              hot;

			 // $appstatus=3;
			//  if($appstatus==3)
			  var ColHeader=[{
				type: 'autocomplete',

		 		source: function (query, process) {
				//alert(process)

				 $.ajax({

		  url: 'supauto.php?order_index=' + $('#order_index').val(),
		// url: 'json/autocomplete.json',
		   minLength: 1,
            dataType: 'json',
            data: {
              query: query,
            },

            success: function (response) {
			//alert(response.data);
			var pdctArray=new Array();
			var pdctidArray=new Array();
			var selection = hot.getSelected();

			  var rws=selection[0];
			  for (var i = 0; i<response.data.length; i++) {

			 pdctArray[i]=response.data[i];

			 process(pdctArray);

			 }


            }

			///////////


          });//ajax end


		  ////////////
		 }
       // ,strict: true
		//
		/* ,title:'Product'}, {title:'Type',data: 'product',type: 'text'}, {title:'Mfgr',data: 'type'},{title:'Batch',data: 'mfr',type: 'text'},{title:'Expiry',type: 'date', dateFormat: 'MM-YY'},{title:'Pack',data: 'packcol',type: 'numeric',  format: '0'},{title:'Quantity',data: 'qtycol',type: 'numeric',  format: '0'},{title:'Free',data: 'frcol',type: 'numeric',  format: '0'},{title:'Replace',data: 'repcol',type: 'numeric',  format: '0'},{title:'Total',data: 'totcol',type:{ renderer: calculatedColumnRender },  format: '0'},{title:'MRP',data: 'mrpcol',type: 'numeric',  format: '0.00'},{title:'Supplier Rate',data: 'srcol',type: 'numeric',  format: '0.00'},{title:'Ex',data: 'excol',type: 'numeric',  format: '0.00'},{title:'Service Tax',data: 'stcol',type: 'numeric',  format: '0.00'},{title:'Discount',data: 'discol',type: 'numeric',  format: '0.00'},{title:'Tax Amount',data: 'tmcol',type:{ renderer: calculatedColumntaxRender },  format: '0.0'},{title:'CRate',data: 'ratecol',type:{ renderer: calculatedColumncrate },format: '0.0000'},{title:'Ed-CRate',data: 'edratecol',type:'numeric',  format: '0.0000'},{title:'Selling Rate',data: 'selRatelcol',type: 'numeric',  format: '0.00'},{title:'Amount',data: 'amountcol',type:{ renderer: calculatedColumnamount },  format: '0.00'}];
			*/
			,title:'Product'},{title:'HSN.Code',data: 'hsn',type: 'text'},{title:'Type',data: 'product',type: 'text'},{title:'Mfgr',data: 'type'},{title:'Batch',data: 'mfr',type: 'text'},{title:'Expiry',type: 'date', dateFormat: 'MM-YY'},
			{title:'Pack',data: 'packcol',type: 'numeric',  format: '0'},{title:'Quantity',data: 'qtycol',type: 'numeric',  format: '0'},{title:'Scheme.Qty',data: 'frcol',type: 'numeric',  format: '0'},{title:'Replace',data: 'repcol',type: 'numeric',  format: '0'},
			{title:'Total',data: 'totcol',type:{ renderer: calculatedColumnRender },  format: '0'},{title:'MRP',data: 'mrpcol',type: 'numeric',  format: '0.00'},{title:'Supplier Rate',data: 'srcol',type: 'numeric',  format: '0.00'},{title:'Discount',data: 'discol',type: 'numeric',  format: '0.00'},
			{title:'CGST',data: 'stcol1',type: 'numeric',  format: '0.00'},{title:'SGST',data: 'stcol2',type: 'numeric',  format: '0.00'},{title:'IGST',data: 'stcol3',type: 'numeric',  format: '0.00'},{title:'UGST',data: 'stcol4',type: 'numeric',  format: '0.00'},{title:'Tax Amount',data: 'tmcol',type:{ renderer: calculatedColumntaxRender },  format: '0.0'},
			{title:'CRate',data: 'ratecol',type:{ renderer: calculatedColumncrate },format: '0.0000'},{title:'Ed-CRate',data: 'edratecol',type:'numeric',  format: '0.00000'},
			{title:'Selling Rate',data: 'selRatelcol',type: 'numeric',  format: '0.00'},
			{title:'Counter S Rate',data: 'CountselRatelcol',type:{ renderer: calculatedColumnSrTax },  format: '0.00'},{title:'Amount',data: 'amountcol',type:{ renderer: calculatedColumnamount },  format: '0.00'}];
			// else
 /* var ColHeader=[{
				type: 'autocomplete',

		 		source: function (query, process) {
				//alert(process)

				 $.ajax({

		  url: 'supauto.php?order_index=' + $('#order_index').val(),
		// url: 'json/autocomplete.json',
		   minLength: 1,
            dataType: 'json',
            data: {
              query: query,
            },

            success: function (response) {
			//alert(response.data);
			var pdctArray=new Array();
			var pdctidArray=new Array();
			var selection = hot.getSelected();

			  var rws=selection[0];
			  for (var i = 0; i<response.data.length; i++) {

			 pdctArray[i]=response.data[i];

			 process(pdctArray);

			 }


            }

			///////////


          });//ajax end


		  ////////////
		 }
       // ,strict: true
		//
		 ,title:'Product'}, {title:'Type',data: 'product',type: 'text'}, {title:'Mfgr',data: 'type'},{title:'Batch',data: 'mfr',type: 'text'},{title:'Expiry',type: 'date', dateFormat: 'MM-YY'},{title:'Pack',data: 'packcol',type: 'numeric',  format: '0'},{title:'Quantity',data: 'qtycol',type: 'numeric',  format: '0'},{title:'Free',data: 'frcol',type: 'numeric',  format: '0'},{title:'Replace',data: 'repcol',type: 'numeric',  format: '0'},{title:'Total',data: 'totcol',type:{ renderer: calculatedColumnRender },  format: '0'},{title:'MRP',data: 'mrpcol',type: 'numeric',  format: '0.00'},{title:'Supplier Rate',data: 'srcol',type: 'numeric',  format: '0.00'},{title:'Ex',data: 'excol',type: 'numeric',  format: '0.00'},{title:'Service Tax',data: 'stcol',type: 'numeric',  format: '0.00'},{title:'Discount',data: 'discol',type: 'numeric',  format: '0.00'},{title:'Tax Amount',data: 'tmcol',type:{ renderer: calculatedColumntaxRender },  format: '0.0'},{title:'CRate',data: 'ratecol',type:{ renderer: calculatedColumncrate },format: '0.0000'},{title:'Selling Rate',data: 'selRatelcol',type: 'numeric',  format: '0.00'},{title:'Amount',data: 'amountcol',type:{ renderer: calculatedColumnamount },  format: '0.00'}]; */
		            hot = new Handsontable($container[0], {
                  startRows: 1,
                  startCols: 24,
                  rowHeaders: true,
				  

				//  contextMenu: ['remove_col'],
				//  colWidths: ["200","50","50","50","50","50","50","50","50","50","50","50","50","50","50","80","50","80","60","80","50","80","50"],
				// colWidths: ["150","10","50","10","50","50","50","50","10","10","50","50","50","50","50","80","50","80","10","80","50","80","50"],
				 colWidths: ["150","15","50","15","80","80","50","50","20","15","50","60","60","50","50","50","50","15","15","80","60","60","80","80"],
				  manualColumnResize: true,
          		  manualRowResize: false,
				  columns:ColHeader,
				    width:1380,
			      height: 500,

				   //  contextMenu: true,
                 // colHeaders: ['Product', 'Type', 'Mfgr','Batch','Expiry','Pack','Quantity','Free','Replace','Total','MRP','Supplier Rate','Ex','Service Tax','Discount','Tax Amount','CRate','Ed-CRate','Selling Rate','Amount'],
				/*columns: [
                {
			//type: 'autocomplete',
				type: 'autocomplete',

		 		source: function (query, process) {
				//alert(process)

				 $.ajax({

		  url: 'supauto.php?order_index=' + $('#order_index').val(),
		// url: 'json/autocomplete.json',
		   minLength: 1,
            dataType: 'json',
            data: {
              query: query,
            },

            success: function (response) {
			//alert(response.data);
			var pdctArray=new Array();
			var pdctidArray=new Array();
			var selection = hot.getSelected();

			  var rws=selection[0];
			  for (var i = 0; i<response.data.length; i++) {

			 pdctArray[i]=response.data[i];

			 process(pdctArray);

			 }


            }

			///////////


          });//ajax end


		  ////////////
		 }
       // ,strict: true
		//
		  },{data: 'product',type: 'text'},{data: 'type'},
				{data: 'mfr',type: 'text'},
				{type: 'date', dateFormat: 'MM-YY'},
                {data: 'packcol',type: 'numeric',  format: '0'},//pack
                {data: 'qtycol',type: 'numeric',  format: '0'},//qty
				{data: 'frcol',type: 'numeric',  format: '0'},//free
				{data: 'repcol',type: 'numeric',  format: '0'},//repalce
                {data: 'totcol',type:{ renderer: calculatedColumnRender },  format: '0'},//total
                {data: 'mrpcol',type: 'numeric',  format: '0.00'},
				{data: 'srcol',type: 'numeric',  format: '0.00'},
				{data: 'excol',type: 'numeric',  format: '0.00'},
                {data: 'stcol',type: 'numeric',  format: '0.00'},
				{data: 'discol',type: 'numeric',  format: '0.00'},
				 {data: 'tmcol',type:{ renderer: calculatedColumntaxRender },  format: '0.0'},

				{data: 'ratecol',type:{ renderer: calculatedColumncrate },  format: '0.0000'},
				{data: 'edratecol',type:'numeric',  format: '0.0000'},
				{data: 'selRatelcol',type: 'numeric',  format: '0.00'},
				{data: 'amountcol',type:{ renderer: calculatedColumnamount },  format: '0.00'}

				 ], */
                  minSpareRows: 1,
                  contextMenu: true,
                  afterChange: function (change, source) {
				//  alert(source);
				   var data;

                    if (!autosave.checked) {
                      return;
                    }
					if(change) { data = change[0];



				if(data[1]==0)//prdct column
				{
				var prdtStr=data[3];
				if(prdtStr) var ArrayPrdctStr=prdtStr.split('*');
				var prdctindex=ArrayPrdctStr[0];
				   $.ajax({
                  url: 'gettypemfr.php',
                  dataType: 'json',
                  type: 'POST',
                  data: {changes: prdctindex}, // data[3]contains changed cells' data
                  success: function (res) {
				   var reslt=res;
				   var resArray=reslt.split(',');
				   var txt_type=resArray[0];
				   var txt_mfg=resArray[1];
				    var txt_hsn=resArray[3];
				 //  alert(txt_mfg)
				var row = data[0];
				//alert(row)
               var col = data[1];
				if(txt_type) hot.setDataAtCell(row, 2, txt_type);
				if(txt_mfg) hot.setDataAtCell(row, 3, txt_mfg);
				if(txt_hsn) hot.setDataAtCell(row, 1, txt_hsn);

                  }
                });


				}

				//expiry
				if(data[1]==5)//exp
				{
				 var row=data[0];
				  var col = data[1];
				  var expdate=hot.getDataAtCell(row, 5);
				 if(expdate)
				 {
						var match=expdate.match(/^\s*(0?[1-9]|1[0-2])\-(\d\d|\d{4})\s*$/);

						if (!match){
						alert('Expiration date format is invalid!!\n          Expiration date format :- MM-YYYY ')
						return false;
						}
						var exp = new Date(normalizeYear(1*match[2]),1*match[1]-1,1).valueOf();
						var now=new Date();
						var currMonth = new Date(now.getFullYear(),now.getMonth(),1).valueOf();
						if (exp<=currMonth){
						 alert('Expired');
						// hot.setDataAtCell(row, col, "");
						/*element.value = "";
						element.focus();*/
						return false;
                         }
				 }

				}

				var txt_app_stat=document.getElementById('txt_app_stat').value;
				if(txt_app_stat!=1 && txt_app_stat!=2 && txt_app_stat!=3)
				{
					if(hot.getDataAtCell(data[0], 4)) //batchid
					{
						var row_batch=data[0];
					 var batchid=hot.getDataAtCell(row_batch, 4);
					 var txt_app_stat=document.getElementById('txt_app_stat').value;
					 if(batchid && (txt_app_stat!=2 || txt_app_stat!=3))
					 {
							var row=data[0];
							var prdtStr=hot.getDataAtCell(row, 0);
   						var ArrayPrdctStr=prdtStr.split('*');
							var prdctindex=ArrayPrdctStr[0];
							$.ajax({
							url:'batch_existancy_check.php?batch_id='+batchid,
							dataType: 'json',
							type: 'POST',
							data: {changes: prdctindex}, // data[3]contains changed cells' data
							success: function (res) {
								if(res>0){

									alert("Batch Already Exist");
									hot.setDataAtCell(row_batch, 4, "");
								}
								else
								{

								}
						
							}
							});

					 }//end
					}
				}

					/////batchid
				//if(data[1]==0 || data[1]=='mrpcol')//batchid
		if(data[1]==0 || data[1]=='mrpcol' || data[1]=='srcol' || data[1]=='discol' || data[1]=='stcol1' ||  data[1]=='stcol2' || data[1]=='stcol3' || data[1]=='stcol4' || data[1]=='tmcol' ||  data[1]=='ratecol'  || data[1]=='edratecol' ||  data[1]=='selRatelcol'  || data[1]=='amountcol'  ) //batchid
				{
					// var row_batch=data[0];
					//  var batchid=hot.getDataAtCell(row_batch, 4);
					//  var txt_app_stat=document.getElementById('txt_app_stat').value;
					//  if(batchid && (txt_app_stat!=2 || txt_app_stat!=3))
					//  {
					// 		var row=data[0];
					// 		var prdtStr=hot.getDataAtCell(row, 0);
   		// 				var ArrayPrdctStr=prdtStr.split('*');
					// 		var prdctindex=ArrayPrdctStr[0];
					// 		$.ajax({
					// 		url:'batch_existancy_check.php?batch_id='+batchid,
					// 		dataType: 'json',
					// 		type: 'POST',
					// 		data: {changes: prdctindex}, // data[3]contains changed cells' data
					// 		success: function (res) {
					// 			if(res>0){

					// 				alert("Batch Already Exist");
					// 				hot.setDataAtCell(row_batch, 4, "");
					// 			}
					// 			else
					// 			{

					// 			}
						
					// 		}
					// 		});

					//  }//end

				 var row=data[0];

				 var prdtStr=hot.getDataAtCell(row, 0);
				// var batchid=hot.getDataAtCell(row, 3);
				  //alert(prdtStr);


				 var ArrayPrdctStr=prdtStr.split('*');
				 var prdctindex=ArrayPrdctStr[0];
				 var order_index=ArrayPrdctStr[2];
				 if(order_index)
				 {
				   $.ajax({
                  url:'load_qty_detailsjson.php?order_index=' +order_index ,
				 // url=url+"?funct="+prdctindex+"&index="+order_index,
                  dataType: 'json',
                  type: 'POST',
                  data: {changes: prdctindex}, // data[3]contains changed cells' data
                  success: function (res) {
				 var newDataArr=res.split('|@|');
				 if(newDataArr)
				   {
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(newDataArr[1]);
						document.getElementById("order_qty_box").style.display='block';

						 document.getElementById("order_qty_box").innerHTML="<span id='close' class=\"close\">X</span>"+newDataArr[1];

 						//document.getElementById("prev_det_box").innerHTML=newDataArr[2];

				   }

                  }
                });


				 }


				}

				 }
                clearTimeout(autosaveNotification);
            $.ajax({
                  url: '../php/save.php',
                  dataType: 'json',
                  type: 'POST',
                  data: {changes: change}, // contains changed cells' data
                  success: function () {

                    $console.text('Autosaved (' + change.length + ' cell' + (change.length > 1 ? 's' : '') + ')');



                    autosaveNotification = setTimeout(function () {
                      $console.text('Changes will be autosaved');



                    }, 1000);
                  }
                });
              }




            });



			 $parent.find('button[name=save]').click(function () {

			 var savechk=fullvalid('save');
			 if(savechk==true)
			 {

			//alert("nbnnnn"+hot.getData())//order_index=' + $('#order_index').val()+'&order_index='+ $('#order_index').val()
              $.ajax({

               url: '../php/save.php?invoiceno=' + $('#txt_invoice_no').val(),
              //data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val()}, // returns all cells' data
                 data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val(),txt_invoice_index:$("#txt_invoice_index").val(),txt_inv_date:$("#txt_inv_date").val(),txt_lr:$("#txt_lr").val(),txt_despatch:$("#txt_despatch").val(),txt_grand_tot_amt:$("#txt_grand_tot_amt").val(),supplier:$("#supplier").val(),txt_rcvd_date:$("#txt_rcvd_date").val(),txt_adj_amt:$("#txt_adj_amt").val(),txt_remarks:$("#txt_remarks").val(),stck_chckr:$("#stck_chckr").val(),txt_gst_no:$('#txt_gst_no').val()}, // returns all cells' data

			    dataType: 'json',
                type: 'POST',
                success: function (res) {
				  alert(res);
				  if(res=='Purchase Invoice details saved successfully')
				   window.parent.location.href='gotest.php';
                  if (res.result === 'ok') {
                    $console.text('Data saved');
                  }
                  else {
				//  alert("test1");
				   //alert(res.result)
                 $console.text('Save error');
                  }
                },
                error: function () {
				//  alert("test");
				// alert(res.result)
                 $console.text('Save error');
                }
              });
			  }
            });

			////Update/////////////////
			 $parent.find('button[name=update]').click(function () {
			var upchk=fullvalid('update');
			 if(upchk==true)
			 {
			  var JSONObject= {"invoiceno":$('#txt_invoice_no').val()};

		      var invoiceno = JSONObject['invoiceno'];

			   //var order_index= $('#order_index').val();
			  // var order_index = JSONObject['order_index'];
			   //alert(order_index);
			//alert("nbnnnn"+hot.getData())//order_index=' + $('#order_index').val()+'&order_index='+ $('#order_index').val()
              $.ajax({

               url: "../php/update.php?invoiceno=" + invoiceno,
              //data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val()}, // returns all cells' data
               data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val(),txt_invoice_index:$("#txt_invoice_index").val(),txt_inv_date:$("#txt_inv_date").val(),txt_lr:$("#txt_lr").val(),txt_despatch:$("#txt_despatch").val(),txt_grand_tot_amt:$("#txt_grand_tot_amt").val(),supplier:$("#supplier").val(),txt_rcvd_date:$("#txt_rcvd_date").val(),txt_adj_amt:$("#txt_adj_amt").val(),txt_remarks:$("#txt_remarks").val(),stck_chckr:$("#stck_chckr").val(),txt_gst_no:$('#txt_gst_no').val()}, // returns all cells' data

			    dataType: 'json',
                type: 'POST',
                success: function (res) {

				 alert(res);
				 if(res=='Purchase Invoice details Updated Successfully')
				   window.parent.location.href='gotest.php';
                  if (res.result === 'ok') {
                    $console.text('Data saved');
                  }
                  else {
				//  alert("test1");
				   //alert(res.result)
                 $console.text('Save error');
                  }
                },
                error: function () {
				//  alert("test");
				// alert(res.result)
                 $console.text('Save error');
                }
              });
			  }
            });
			////Update/////////////////
			 $parent.find('button[name=approve]').click(function () {
			  var aprvchk=fullvalid('approve');

			  if(aprvchk==true)
			 {
			  var JSONObject= {"invoiceno":$('#txt_invoice_no').val()};

		      var invoiceno = JSONObject['invoiceno'];

			   //var order_index= $('#order_index').val();
			  // var order_index = JSONObject['order_index'];
			   //alert(order_index);
			//alert("nbnnnn"+hot.getData())//order_index=' + $('#order_index').val()+'&order_index='+ $('#order_index').val()
              $.ajax({

               url: "../php/approve.php?invoiceno=" + invoiceno,
              //data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val()}, // returns all cells' data
               data: {data: hot.getData(),order_index:$("#order_index").val(),cmb_tax:$("#cmb_tax").val(),taxvalSr:$("#taxvalSr").val(),txt_invoice_index:$("#txt_invoice_index").val(),txt_inv_date:$("#txt_inv_date").val(),txt_lr:$("#txt_lr").val(),txt_despatch:$("#txt_despatch").val(),txt_grand_tot_amt:$("#txt_grand_tot_amt").val(),supplier:$("#supplier").val(),txt_rcvd_date:$("#txt_rcvd_date").val(),txt_adj_amt:$("#txt_adj_amt").val(),txt_remarks:$("#txt_remarks").val(),stck_chckr:$("#stck_chckr").val(),txt_gst_no:$('#txt_gst_no').val()}, // returns all cells' data

			    dataType: 'json',
                type: 'POST',
                success: function (res) {

				 alert(res);
				  if(res=='Purchase Invoice details Approved successfully')
				  var invoiceno=document.getElementById("txt_invoice_no").value;
				  window.open('consignment_receipt_pdf.php?invoiceno='+invoiceno); 
				   window.parent.location.href='gotest.php';

                  if (res.result === 'ok') {
                    $console.text('Data saved');
                  }
                  else {
				//  alert("test1");
				   //alert(res.result)
                 $console.text('Save error');
                  }
                },
                error: function () {
				//  alert("test");
				// alert(res.result)
                 $console.text('Save error');
                }
              });
			  }
            });




                $parent.find('button[name=reset]').click(function () {
			//alert("reset")
              $.ajax({
                url: 'php/reset.php',
                success: function () {
                  $parent.find('button[name=load]').click();
                },
                error: function () {
                  $console.text('Data reset failed');
                }
              });
            });







                Handsontable.Dom.addEvent(autosave, 'click', function() {
                  if (autosave.checked) {
                    exampleConsole.innerText = 'Changes will be autosaved';
                  }
                  else {
                    exampleConsole.innerText ='Changes will not be autosaved';
                  }
                });


			hot.updateSettings({

			beforeKeyDown: function (e) {
			var selection = hot.getSelected();

				if (e.keyCode == 113 ) //alert("F2");
				{
				   Handsontable.dom.stopImmediatePropagation(e);
				  // hot.spliceCol(selection[1], selection[0], 1);
				//alert(data[1]);

				//alert(selection);
				var ordind=$('#order_index').val();
				if(ordind)
				{
				window.open("purchase_pdt_searchgrid.php?row_id="+1+"&order_index="+$('#order_index').val()+"&hot="+hot+"&sel="+selection ,"_blank",'scrollbars=yes,resizable=yes,width=900,height=400');
				}
				else
				alert("Please Choose Order Id");
				}/**/
				}
				});




              </script>
<table width="90%" align="center">
		<tr>
			<td ><table id="purchase_order_grid" class="display"  cellspacing="0" width="100%" >
	<thead>
	  <tr >
		<th >Invoice Number</th>
		<th >Invoice Date</th>
		<th >Supplier Id</th>
		<th >Received Date</th>
		<th >Amount</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	 </thead>
	 <tfoot>
	  <tr >
		<th >Invoice Number</th>
		<th >Invoice Date</th>
		<th >Supplier Id</th>
		<th >Received Date</th>
		<th >Amount</th>
		<th >Approve Status</th>
		<th>Edit</th>
	</tr>
	</tfoot>
	</table></td>
		</tr>
		</table>
	<script type="text/javascript">
		$(document).ready(
		function(){
				$('#purchase_order_grid').DataTable({
					 "order": [ 1, 'desc' ],

					 "processing": true,
					"serverSide": true,
					 "columnDefs": [{ "orderable": false, "searchable": false, "targets": 6 }],
					"sAjaxSource": "purchase_invoice_grid.php"
				});

		  		$('#purchase_order_grid thead').css(
				{
				'cursor':'pointer',
				'font-size':'small'
				}
				);
				$('#purchase_order_grid tbody,tfoot').css(
				{

				'font-size':'small'
				}

				);

		});

	</script>
	 <!-- </fieldset> --></div>
      </div>
	  </fieldset>
    </div>


      </div>

    </div>

</div>


<div id="outside-links-wrapper"></div>
		   <!-- </fieldset>
	</div>-->
	</div>
	<?php
	}
	else
	{
	print("<script>alert('Not Sufficient Previlege!!');</script>");
	}
	?>
</body>
</html>
