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
		if(extra)
		{
				//alert(extra);
		
		}
		/*if(id=="Load_Ord_Prod")
		{
				for(var z=1; z<=10;z++)
				{
				prod = document.getElementById('product_sel'+z); 
				/*for(var j=prod.length; j>0;j--)
				{
						prod.remove(j);
				}*/
				/*}
				if(element.checked==false)
				{
					return false;
				}
		}*/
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
{
		if (xmlHttp.readyState==4)
		{ 
			newDataArr=xmlHttp.responseText;
			if(newDataArr) newDataArr= JSON.parse(newDataArr);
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
						//default : break ;
						case "Load_Supplier" :
						{
							 //alert("hai...".);
								//alert(newDataArr[2]);
								document.getElementById('order_sel_box').innerHTML="";
								for(var i=1;i<array_len-2;i++)
								{
									var value=newDataArr[i][1];
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" onClick=\"loadOrder_details(this.value,'Load_Ord_Det')\" name=\"chk_order_no"+i+"\" value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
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

function loadOrder_details(element,id)
{
	
	switch(id)
	{
		case "Load_Ord_Det" :
		{
				var val=element;
				var data=id;
				document.getElementById('order_no').value=val;
				break;
		}
		
		default : break;
		
	}
	var url="mcpmscheque.php";
	url=url+"?funct="+val+"&dat="+data;
	alert(url);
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

function loadOrder_details_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');
		alert (newDataArr);
		if(newDataArr)
			{
					chk_case=newDataArr[0];
					alert(chk_case);
					//alert('helo'+newDataArr[1]);
					
					//var array_len=newDataArr.length;
						//alert(array_len);
						//switch(chk_case)
						{
								
								//case "Load_Ord_Det" :
								{	
								//alert("in....");
								//alert(newDataArr[1]);
								   document.getElementById("order_det_box").innerHTML=newDataArr;
								
								}
								//break;
								
                   // default : break ;
					
											}
			}
			
	}
}


</script>
