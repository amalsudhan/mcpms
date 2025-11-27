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

function load_all_pdt(condition)
{	
		var url="all_order_ajax.php";
		document.getElementById('loading').style.display="";
		//extra=0;
		//if(str=='')
		//{
		//document.getElementById('loading').style.display="none";
		//}
		//else
		//{
		//document.getElementById('loading').style.display="";
		//}
		switch(condition)
		{
				case "LOAD_ALLPRODUCTS" :
				{
						var sup_id=document.getElementById("sup_id").value;
						break;
				}
				default : break;
				
		}
		url=url+"?sup_id="+sup_id+"&condition="+condition;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_all_details;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
		
}

function return_all_details()
{ 
		if (xmlHttp.readyState==4)
		{ 
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);
				//alert(newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0]; 
						array_len=newDataArr.length;
						//alert(newDataArr[1]);
						switch(chk_case)
						{
								case "LOAD_ALLPRODUCTS" :
								{
										
										var table = document.getElementById('product_store').getElementsByTagName('tbody')[0];
										table.innerHTML = "";
										if(array_len-2)
										{
												for(i=0,j=2;i<array_len -2;i++,j++)
												{
														var row = table.insertRow(i);
														if(i % 2 == 0)
														{ 
																row.className = "even"; 
														}
														else
														{ 
																row.className = "odd"; 
														}      
														prod_index=newDataArr[j][0]; 
														
														//row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+prod_index+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"','"+newDataArr[j][4]+"','"+newDataArr[j][5]+"','"+newDataArr[j][6]+"','"+newDataArr[j][7]+"','"+newDataArr[j][8]+"','"+newDataArr[j][9]+",'"+newDataArr[j][10]+"');");
														row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+prod_index+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"',"+newDataArr[j][4]+",'"+newDataArr[j][5]+"','"+newDataArr[j][6]+"','"+newDataArr[j][7]+"','"+newDataArr[j][8]+"','"+newDataArr[j][9]+"','"+newDataArr[j][10]+"','"+newDataArr[j][11]+"');");
														row.setAttribute("title","Click Here to select this product");
														row.setAttribute("style","cursor : pointer");
														var product = row.insertCell(0);
														 product.innerHTML=newDataArr[j][1];
														
														var type = row.insertCell(1);
														 type.innerHTML=newDataArr[j][2];
														
														var mfgr = row.insertCell(2);
														 mfgr.innerHTML=newDataArr[j][11];
														 
														var box = row.insertCell(3);
														 box.innerHTML=newDataArr[j][3];
														 
														 var stock = row.insertCell(4);
														 stock.innerHTML=newDataArr[j][4];
														
														var monthly = row.insertCell(5);
														 monthly.innerHTML=newDataArr[j][5];
														 
														 var average = row.insertCell(6);
														 average.innerHTML=newDataArr[j][6];
														
														var invoicenum = row.insertCell(7);
														 invoicenum.innerHTML=newDataArr[j][7];
														
														var inv_date = row.insertCell(8);
														 inv_date.innerHTML=newDataArr[j][8];
														
														var lastpQty = row.insertCell(9);
														 lastpQty.innerHTML=newDataArr[j][9];
														 
														 var cstock = row.insertCell(10);
														 cstock.innerHTML=newDataArr[j][10];
														
														//var stock = row.insertCell(10);
														// stock.innerHTML=newDataArr[j][11];
														// var index=row.insertCell(11);
														// index.innerHTML=newDataArr[j][12];
														// index.innerHTML.style.display="none";
														document.getElementById('loading').style.display="none";
												}
										}
										/*else
										{
													alert("No Products");
							
													document.getElementById('loading').style.display="none";
										}*/
																				
										break;
								}
								default : break ;
						}
				}
		}
}

</script>
 