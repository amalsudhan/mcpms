<script type="text/javascript">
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
/*************************************************************************/
function loadOrder_product(element,id,extra)
{
//alert(element+"======"+id+"==========="+extra);
		
	   var  value=element.value;
	   //alert(value);
	   var url="mcpmscheque.php";
	   url=url+"?funct="+value+"&dat="+id+"&extra_data="+extra;
	   //alert(url);
	   
	   xmlHttp=GetXmlHttpObject();
		   if (xmlHttp==null)
		   {
			 alert ("Your browser does not support AJAX!");
			 return;
		   } 
	  xmlHttp.onreadystatechange=load_purchase_dat;
	  xmlHttp.open("GET",url,true);
	  xmlHttp.send(null);
	// alert(id);
}
/*************************************************************************/

function load_purchase_dat()
{    // alert("hai");
		if (xmlHttp.readyState==4)
		{ 
			newDataArr=xmlHttp.responseText;
			//alert(newDataArr);
			if(newDataArr)newDataArr=JSON.parse(newDataArr);
			if(newDataArr)
			{
					chk_case=newDataArr[0];
					array_len=newDataArr.length;
					//alert(chk_case);
					switch(chk_case)
					{

						case "Load_Ord_Prod" :
						{
								var value=newDataArr[1][0];
								var datas=value.split(',');
								valid=datas[0];
								index=datas[1];
								document.getElementById("order_index").value=index;
								for(var z=1; z<=50;z++)
								{
								prod = document.getElementById('product_sel'+z);
								for(var i=1;i<array_len;i++)
								{
									var opt= document.createElement('option');
									opt.value =newDataArr[i][0];
									opt.innerHTML =newDataArr[i][1];
									prod.appendChild(opt);
								}
								}
						}
						break;
						
						case "Load_Supplier" :
						{
							 //alert("hai...".) onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" ;
								
								//alert(array_len);
								
								document.getElementById('order_sel_box').innerHTML="";
								for(var i=1;i<array_len;i++)
								{
									var value=newDataArr[i][1];
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" name=\"chk_order_no"+i+"\"onClick=\" addempid(this.value,'Load_Ord_Det',this)\" name=\"chk_order_no"+i+"\"  value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
									document.getElementById('order_count').value=i;
									
								}
								
								if(newDataArr[2]==1)
								{
									var proceed=confirm("Already a Purchase Invoice :"+newDataArr[3]+" Saved In This Supplier Do you want Proceed??");
									if(proceed==true)
									{
											return true;
									}
									else
									{
									  window.parent.location.href='purchase_invoice.php';
									}
								}
						}
						break;
						default : break ;
					}
			}
			//alert (newDataArr[2][1]);
		}
}
///third div in chequedetails page
/*****************************************************************************/

function loadOrder_details(value,id,element)
{
	
	switch(id)
	{
		case "Load_Ord_Det" :
		{
				//alert('ok');
		var val=value;
		var divflag=0;
		
		/*var times=document.getElementById("product_num_val").value;
		var times1=document.getElementById("product_num_val_ref").value;
				if(times=="" || times1=="")
				{
					timesdis=2;
					timesdis1=2;
					document.getElementById("product_num_val").value=timesdis;
					document.getElementById("product_num_val_ref").value=timesdis1;
				}
				else
				{
					var sp_vlu=times.split('~');
					var len=sp_vlu.length;
					var vlaid=sp_vlu[len-1];
					timesdis=parseInt(vlaid);
					timesdis=timesdis+1;
					vlaid=times+'~'+timesdis;
					document.getElementById("product_num_val").value=timesdis;
					
					var sp_vlu1=times1.split('~');
					var len1=sp_vlu1.length;
					var vlaid1=sp_vlu1[len1-1];
					timesdis1=parseInt(vlaid1);
					timesdis2=timesdis1+1;
					vlaid2=times1+'~'+timesdis2;
					document.getElementById("product_num_val_ref").value=vlaid2;
					document.getElementById('added'+timesdis).style.display="";
					
				}*/
		
					
					//vlaid=times+'~'+timesdis;
					
					
		if(element.checked==true)
		{
			
			
		//alert(value+"==="+element.checked);
		var data=id;
		document.getElementById('order_no').value=val;
		var url="mcpmscheque.php";
	url=url+"?funct="+val+"&dat="+data;
	//alert(url);
	FnHere=data;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=loadOrder_details_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
			var times=document.getElementById("product_num_val").value;
		var times1=document.getElementById("product_num_val_ref").value;
				if(times=="" || times1=="")
				{
					timesdis=1;
					timesdis1=1;
					document.getElementById("product_num_val").value=timesdis;
					document.getElementById("product_num_val_ref").value=timesdis1;
				}
				else
				{
					var sp_vlu=times.split('~');
					var len=sp_vlu.length;
					var vlaid=sp_vlu[len-1];
					timesdis=parseInt(vlaid);
					timesdis=timesdis+1;
					vlaid=times+'~'+timesdis;
					document.getElementById("product_num_val").value=timesdis;
					
					var sp_vlu1=times1.split('~');
					var len1=sp_vlu1.length;
					var vlaid1=sp_vlu1[len1-1];
					timesdis1=parseInt(vlaid1);
					timesdis2=timesdis1+1;
					vlaid2=times1+'~'+timesdis2;
					document.getElementById("product_num_val_ref").value=vlaid2;
					document.getElementById('added'+timesdis).style.display="";
					
				}	  
	}
				if(element.checked==false)
				{  
						//alert(value+"==="+element.checked)
						
					    document.getElementById("grid").style.display="block";
						var data=document.getElementById("invoice").value;
						var edit=document.getElementById("invoiceedit").value;
						
					    if(data!="")
						{ //alert('hai');
					      var table=document.getElementById('mytable');
					      var rowIndex=document.getElementById('id'+data).rowIndex;
                          table.deleteRow(rowIndex);
						  
						}
						else if(edit!="")
						{
						  //alert(edit);
						  var table1=document.getElementById('mytable2');
						  var rowIndex1=document.getElementById('ei'+edit).rowIndex;
						  //alert(rowIndex1);
						  table1.deleteRow(rowIndex1);
						}
                }
		}
		default : break;
	}
	
}
/*****************************************************************************/
function loadOrder_details_dat()
{ 

		if (xmlHttp.readyState==4)
		{
		
		newDataArr=xmlHttp.responseText.split('|@|'); 
		
		switch(FnHere)
		{
			case 'Load_Ord_Det':
			{
				newDataArr1=newDataArr[1].split('|~%|~'); 
				var len=newDataArr1.length;
				k=document.getElementById("product_num_val").value;
				
				//alert(len);
				if(len)
				{
					if(k==1)
					{
					document.getElementById("txt_inv1").value=newDataArr1[0];
					document.getElementById("txt_inv_date1").value=newDataArr1[1];
					document.getElementById("txt_rec_date1").value=newDataArr1[2];
					document.getElementById("txt_inv_amnt1").value=newDataArr1[3];
					//document.getElementById("txt_deduct1").value=newDataArr1[3];
					document.getElementById("txt_paid_amnt1").value=newDataArr1[4];
					document.getElementById("txt_bal_amnt1").value=newDataArr1[5];
					document.getElementById("txt_bal_amnt_new1").value=newDataArr1[5];
					document.getElementById("txt_product_code1").value=1;
					}
					else if(k>1)
					{
					document.getElementById("txt_inv"+k).value=newDataArr1[0];
					document.getElementById("txt_inv_date"+k).value=newDataArr1[1];
					document.getElementById("txt_rec_date"+k).value=newDataArr1[2];
					document.getElementById("txt_inv_amnt"+k).value=newDataArr1[3];
					//document.getElementById("txt_deduct1").value=newDataArr1[3];
					document.getElementById("txt_paid_amnt"+k).value=newDataArr1[4];
					document.getElementById("txt_bal_amnt"+k).value=newDataArr1[5];
					document.getElementById("txt_bal_amnt_new"+k).value=newDataArr1[5];
					document.getElementById("txt_product_code"+k).value=k;
					}
					//document.getElementById("txt_pay_amnt1").value=newDataArr1[3];
					//document.getElementById("txt_remark1").value=newDataArr1[3];
					
				}
				break;
			}
		}
}
}
/*********************************************************************/

function loadOrder_product_Edit(suppid,ref_index)
{
	//alert(suppid+"======"+ref_index);
	 var  value=suppid;
	 var str="Load_Supplier";
	//alert(value);
	 var url="accountedit.php";
	 url=url+"?funct="+value+"&dat="+str+"&refer="+ref_index;
	 //alert(url);
	 xmlHttp=GetXmlHttpObject();
	 if (xmlHttp==null)
	 {
		alert ("Your browser does not support AJAX!");
		return;
	 } 
	xmlHttp.onreadystatechange=load_purchase_dat_Edit;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	// alert(id);
}
/*******************************************************************************************/
function load_purchase_dat_Edit()
{    // alert("hai");
		if (xmlHttp.readyState==4)
		{ 
			newDataArr=xmlHttp.responseText;
		  // alert(newDataArr);
			if(newDataArr) newDataArr= JSON.parse(newDataArr);
			//alert(newDataArr);
			if(newDataArr)
			{
					chk_case=newDataArr[0];
					array_len=newDataArr.length;
					//alert("array length"+array_len);
					switch(chk_case)
					{

						case "Load_Supplier" :
						{
							        //alert(newDataArr[1][2]);
								    var reid=newDataArr[1][2];
								    //alert(reid);
									document.getElementById('txtregid').value=reid;
								    var url="getindexfromcheque_m.php";
									url=url+"?reno="+reid;
									xmlHttp=GetXmlHttpObject();
	                                xmlHttp.open("GET",url,true);
									xmlHttp.onreadystatechange=edit_Details;
									xmlHttp.send(null);
									
								            
								 /**************************************************************************************************/
								if(newDataArr[2]==1)
								{
									var proceed=confirm("Already a Purchase Invoice :"+newDataArr[3]+" Saved In This Supplier Do you want Proceed??");
									if(proceed==true)
									{
											return true;
									}
									else
									{
									  window.parent.location.href='purchase_invoice.php';
									}
								}
						}
						break;
						default : break ;
					}
			}
			//alert (newDataArr[2][1]);
		}
}
/**********************************************************************************/
function edit_Details()
{
	//alert("ok");
	if (xmlHttp.readyState==4)
		{
			var resDataArr=xmlHttp.responseText;
			resDataArr= JSON.parse(resDataArr);
			rearray_len=resDataArr.length;
			document.getElementById('order_sel_box').innerHTML="";
			var i=0;
			while(i<rearray_len)
			{
			var value=resDataArr[i][0];
			document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" name=\"chk_order_no"+i+"\"  onClick=\"addempid_edit(this.value,'Load_Ord_Det',this)\"   name=\"chk_order_no"+i+"\"  value="+resDataArr[i][0]+" checked=\"true\"  >"+resDataArr[i][1]+"<br/>";
			document.getElementById('order_count').value=i;
			/*****************************************************************************/
			var id=document.getElementById('txthidden').value;
			if(id=="")
			{
			document.getElementById('txthidden').value=resDataArr[i][0]+"~";
			}
			else
			{
			DataArr=id.split('~');
			var arrlen=DataArr.length;
			for(var j=0;j<=arrlen;j++)
			{
			EachId=DataArr[j];
			if(EachId)
			{
			if(parseInt(resDataArr[i][0])!=parseInt(EachId))
			{
			var newhedval=id+resDataArr[i][0]+"~";
			document.getElementById('txthidden').value=newhedval;
			}
			}
			}//for
			}
			/****************************************************************************/
			i++;
			}//while
			
				var regid=document.getElementById('txtregid').value;
				if(regid)
				{   //alert(regid);
					var url="invoice_edit_display.php";
					url=url+"?fn="+regid;
					xmlHttp=GetXmlHttpObject();
					xmlHttp.open("GET",url,true);
					xmlHttp.onreadystatechange =Display_Details; 
					xmlHttp.send(null);
				}
				}
		}	
/**********************************************************************************************************************/
function Display_Details()
{
	
		if (xmlHttp.readyState==4)
		{
			var editarr=xmlHttp.responseText;
		    var editarr=xmlHttp.responseText;
			editarr= JSON.parse(editarr);
			 //alert(editarr[0][1]);
			editarr_len=editarr.length;
		    //alert(editarr_len);
		      document.getElementById("edit_det").style.display="block";
			   for(var i=0;i<editarr_len;i++)
				{
			     //alert(i);
				  document.getElementById('txtedit').value=editarr[i][1];
				   var tableRef=document.getElementById('mytable2').getElementsByTagName('tbody')[0];
                   // Insert a row in the table at the last row
                   var newRow=tableRef.insertRow(tableRef.rows.length);
                   // Insert a cell in the row at index 0
                   var newCell=newRow.insertCell(0);
                    // Append a text node to the cell
					var data=editarr[i][1].split(',');
					
                     var newRow=document.createElement('tr');
				     newRow.id='ei'+data[i];
					 newRow.innerHTML=editarr[i][0];
				     newCell.appendChild(newRow);
					
				}
			  
		}
				 
}
/**************************************************************************/
function loadDetails()
{
	var id= document.getElementById("cmb_issue_ref").value;
	//alert(id);
	if(id!=0)
	{
		var url="loadpetty.php";
		url=url+"?fn="+id;
		xmlHttp=GetXmlHttpObject();
		xmlHttp.open("GET",url,true);
		xmlHttp.onreadystatechange =Display_petty_Details; 
		xmlHttp.send(null);

    }
}
/**********************************************************************************************************************/
function Display_petty_Details()
{
	
	if (xmlHttp.readyState==4)
	{
		var editarr=xmlHttp.responseText;
	    editarr= JSON.parse(editarr);
	   //alert(editarr);
		document.getElementById("issue_date").value=editarr[0];
		document.getElementById("txt_person").value=editarr[1];
		document.getElementById("txt_amountissue").value=editarr[2];
			
			
    }
}
/**************************************************************************/
function account_receipt(id)
{
	var url="cash_receipt_ajax.php";
	url=url+"?id="+id;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_details;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
	
}
/**************************************************************************/
function return_details()
{
	if (xmlHttp.readyState==4)
	{ 
		newDataArr=xmlHttp.responseText;
		newDataArr= JSON.parse(newDataArr);
		if(newDataArr)
		{
		//alert(newDataArr);
		document.getElementById('ref_num').value = newDataArr[0][1];
		document.getElementById('txt_receive_index').value = newDataArr[0][0];
		document.getElementById('txt_date').value = newDataArr[0][2];
		//alert( newDataArr[0][3]);
		if(newDataArr[0][3]){
		document.getElementById('cmb_issue_ref').style.display='none';
		document.getElementById('txt_issue_ref').style.display='';
		document.getElementById('txt_issue_ref').value = newDataArr[0][3];
		}
		//document.getElementById('cmb_issue_ref').value = newDataArr[1][3];
		document.getElementById('issue_date').value = newDataArr[0][4];
		document.getElementById('txt_person').value = newDataArr[0][5];
		document.getElementById('txt_amountissue').value = newDataArr[0][6];
		document.getElementById('txt_amount').value = newDataArr[0][7];
		
		document.getElementById('butn_save').style.display='none';
		document.getElementById('btn_print').style.display='';
		
		
		
	}
  }
}
 /*****************************************************************************/
        function loadProduct(value,id)
        {
		    //alert("value=="+value+"id=="+id);
			switch(id)
			{
				case "Company":
				{  xmlHttp=GetXmlHttpObject();
				   if (xmlHttp==null)
				   {
				       alert ("Your browser does not support AJAX!");
				       return;
				   } 
					 var url="../Reports/load_Design.php";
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
						 var url="../Reports/load_Design.php";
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
					 var url="../Reports/load_Design.php";
					 url=url+"?funct="+value+"&dat="+id;
					 //xmlHttp.onreadystatechange=loadresult;
					 xmlHttp.open("GET",url,true);
					 xmlHttp.send(null);
					 					 break;

				 }
				 default:break;

				 
			 }
		}
/*******************************************************************************************/		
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
function loadcompanyname(cmpid)
{
	var split_value=cmpid.split('***');
    document.getElementById("txt_cmpany_id").value=split_value[0];
	
	var url="company.php";
	url=url+"?id="+split_value[0];
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=display_Company;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
	
}
/**************************************************************************/
function display_Company()
{
	if (xmlHttp.readyState==4)
	{ 
		newDataArr=xmlHttp.responseText;
		newDataArr= JSON.parse(newDataArr);
		//alert(newDataArr);
		if(newDataArr)
		{
		  document.getElementById("cmpname").value = newDataArr;
		}
	}
}
/***************************************************************************/
function loadproduct_details(pid)
{
	var url="productdetails.php";
	url=url+"?id="+pid;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=display_productdetails;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}
/**************************************************************************/
function display_productdetails()
{
	if (xmlHttp.readyState==4)
	{ 
		newDataArr=xmlHttp.responseText;
		newDataArr= JSON.parse(newDataArr);
		//alert(newDataArr);
		if(newDataArr)
		{
		  document.getElementById("productname").value = newDataArr[0];
		  document.getElementById("ptype").value = newDataArr[1];
		  document.getElementById("batchid").innerHTML = newDataArr[2];
		  document.getElementById("mrp").value = newDataArr[3];
		  
		}
	}
}
/***************************************************************************/
function loadsellprice_exdate(id)
{
	//alert(id);
	var url="loadsellprice.php";
	url=url+"?id="+id;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=display_loadsellprice_exdate;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}
/***************************************************************************/
function display_loadsellprice_exdate()
{
	if (xmlHttp.readyState==4)
	{ 
		newDataArr=xmlHttp.responseText;
		newDataArr= JSON.parse(newDataArr);
		//alert(newDataArr);
		if(newDataArr)
		{
		  document.getElementById("sellprice").innerHTML =newDataArr;
		  //document.getElementById("edate").innerHTML =newDataArr[2];
		}
	}
}
/******************************************************************/
function loadexdate(id)
{
	var url="loadexpiry.php";
	url=url+"?id="+id;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=display_exdate;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
	
}
/***************************************************************************/
function display_exdate()
{
	if (xmlHttp.readyState==4)
	{ 
		newDataArr=xmlHttp.responseText;
		newDataArr= JSON.parse(newDataArr);
		//alert(newDataArr);
		if(newDataArr)
		{
		  document.getElementById("edate").value =newDataArr[0];
		   document.getElementById("mrp").value =newDataArr[1];
		}
	}
}
/***************************************************************************/
function loadproduct_details_name(pid)
{
	var url="productdetails_name.php";
	url=url+"?id="+pid;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=display_productdetails_name;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}
/**************************************************************************/
function display_productdetails_name()
{
	if (xmlHttp.readyState==4)
	{ 
		newDataArr=xmlHttp.responseText;
		newDataArr= JSON.parse(newDataArr);
		//alert(newDataArr);
		if(newDataArr)
		{
		  document.getElementById("txt_prdct").value = newDataArr[0];
		  document.getElementById("ptype").value = newDataArr[1];
		  document.getElementById("batchid").innerHTML = newDataArr[2];
		  //document.getElementById("mrp").value = newDataArr[3];
		  
		}
	}
}
/***************************************************************************/

</script>
