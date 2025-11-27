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
function loadOrder_product(element,id,extra)
{
	//alert(element+"======"+id+"==========="+extra);
		if(extra)
		{
				//alert(extra);
		
		}
		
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
										//document.getElementById('product_sel1').innerHTML+="<input type=\"checkbox\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod');\" name=\"chk_order_no"+newDataArr[i][0]+"\" value=\"chk_order_no\">"+newDataArr[i][1]+"<br/>";
									//document.getElementById('order_sel_box').innerHTML+=" 
									//hai";
								}
								}
						}
						break;
						/*case "Edit_cheque" :
						{
								var value=newDataArr[1][0];
								var datas=value.split(',');
								valid=datas[0];
								index=datas[1];
								       document.getElementById('txt_refno_index').value=newDataArr[1][0];
										document.getElementById('ref_num').value=newDataArr[1][1];
										document.getElementById('supplier').value=newDataArr[1][2];
										document.getElementById('sel_type').value=newDataArr[1][3];
										document.getElementById('chq_nmbr').value=newDataArr[1][4];
										document.getElementById('ddno').value=newDataArr[1][5];
										document.getElementById('cheque_date').value=newDataArr[1][6];
										document.getElementById('dd_comm').value=newDataArr[1][7];
										document.getElementById('bank').value=newDataArr[1][8];
										document.getElementById('iss_date').value=newDataArr[1][9];
										document.getElementById('amount').value=newDataArr[1][10];
										document.getElementById('amnt_pay').value=newDataArr[1][11];
										document.getElementById('txt_remarks').value=newDataArr[1][12];
										document.getElementById('txt_app_stat').value=newDataArr[1][12];
										//alert(newDataArr[1][1]);
										
										if(newDataArr[1][12] =='Cleared')
										{
											    document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='';
												
										}
										else
										{
												 document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='';
										//load_details('Load_product',newDataArr[1][5]);
								
								       }
								}
						}
						break;
					*/
						//default : break ;
						case "Load_Supplier" :
						{
							 //alert("hai...".);
								
								document.getElementById('order_sel_box').innerHTML="";
								for(var i=1;i<array_len-2;i++)
								{
									var value=newDataArr[i][1];
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" name=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" onClick=\" addempid(this.value,'Load_Ord_Det',this)\" name=\"chk_order_no"+i+"\"  value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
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

function loadOrder_details(value,id,element)
{
	switch(id)
	{
		case "Load_Ord_Det" :
		{
				var val=value;
				var divflag=0;
				if(element.checked==true)
				{
					//alert(value+"==="+element.checked);
					var data=id;
					document.getElementById("det").style.display="block";
				    document.getElementById('order_no').value=val;
					//return true;
				  //document.getElementById('det'+val).style.display="none";
				}
				if(element.checked==false)
				{
					  document.getElementById("det").style.display="block";
				      document.getElementById('det'+val).innerHTML="";
					 // divflag=1;
					//val="";
				    return false;
                }
				break;
		}
		default : break;
	}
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
/*****************************************************************************/
function loadOrder_details_dat()
{
		if (xmlHttp.readyState==4)
		{
			
			newDataArr=xmlHttp.responseText.split('|@|');
			// var sum=0;
			//alert(newDataArr);
		  //alert(newDataArr[1]);
			if(newDataArr)
				{
				  document.getElementById("det").style.display="block";
				  document.getElementById("det").innerHTML+=newDataArr[1];
				     // sum=parseFloat(sum)+parseFloat(newDataArr[2]);
				  var sum=document.getElementById("tot_amount").value;
				  sum=parseFloat(sum)+parseFloat(newDataArr[2]);
				      //alert (newDataArr[3]);
				  document.getElementById("tot_amount").value=sum; 
			      document.getElementById("amount").value=0;
				}
				else
				{
					document.getElementById("det").innerHTML="";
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
			//alert(newDataArr);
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
							 
								    var reid=newDataArr[2][2];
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
			document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" name=\"chk_order_no"+i+"\"  onClick=\"addempid(this.value,'Load_Ord_Det',this)\"   name=\"chk_order_no"+i+"\"  value="+resDataArr[i][0]+" checked=\"true\"  >"+resDataArr[i][1]+"<br/>";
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
				//alert(editarr);
			    document.getElementById("edit_det").style.display="block";
			    document.getElementById('edit').innerHTML+=editarr;
		}
				 
}

</script>
