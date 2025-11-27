<script>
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
	   var billfrm=document.getElementById("txt_billno1").value;
	    var billto=document.getElementById("txt_billno2").value;
	   //alert(value);
	   var url="lp_ajax.php";
	   url=url+"?funct="+value+"&dat="+id+"&billfrm="+billfrm+"&billto="+billto;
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
			alert(newDataArr);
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
								valid=datas[0]; alert("valid"+valid);
								index=datas[1];alert("index"+index);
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
									  window.parent.location.href='lp_payment.php';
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
				if(element.checked==true)
				{
					//alert(value+"==="+element.checked);
					var data=id;
					document.getElementById("grid").style.display="block";
				    document.getElementById('order_no').value=val;
					//return true;
				  //document.getElementById('det'+val).style.display="none";
				  var url="mcpmscheque.php";
	url=url+"?funct="+val+"&dat="+data;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=loadOrder_details_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
				  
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
			if(newDataArr)
				{
				  document.getElementById("grid").style.display="block";
				  
				  var tableRef=document.getElementById('mytable').getElementsByTagName('tbody')[0];
                   // Insert a row in the table at the last row
                   var newRow=tableRef.insertRow(tableRef.rows.length);
                   // Insert a cell in the row at index 0
                   var newCell=newRow.insertCell(0);
                    // Append a text node to the cell
                   var newRow=document.createElement('tr');
				   var data=document.getElementById("invoice").value;
				   newRow.id='id'+data;
				   newRow.innerHTML =newDataArr[1];
                   newCell.appendChild(newRow);
				  
				 // document.getElementById("grid").innerHTML+=newDataArr[1];
				 
				}
				else
				{
					//document.getElementById("det").innerHTML="";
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

</script>
