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

function load_details(condition,str)
{	
		//alert(str);
		var url="newpurchase_order_ajax.php";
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
				case "PRODUCT_SEARCH" :
				{
						category=document.getElementById('cmb_category').value; 
						document.getElementById('searchby').value=category; 
						dataorg= document.getElementById('search_string').value.trim();
						datasplit=dataorg.split('-');
						id=category;
						sup_id=document.getElementById('sup_id').value.trim();
						extra=datasplit[0]; 
						break;
				}
				default : break;
				
		}
		url=url+"?id="+id+"&condition="+condition+"&extra_data="+extra+"&sup_id="+sup_id;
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

function return_details()
{ 
		if (xmlHttp.readyState==4)
		{ 
				newDataArr=xmlHttp.responseText;
				//alert(newDataArr);
				newDataArr= JSON.parse(newDataArr);
				
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						//alert(newDataArr[1]);
						switch(chk_case)
						{
								case "PRODUCT_SEARCH" :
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
														//alert("soo"+newDataArr[j][7]);
														if(newDataArr[j][7]==null && newDataArr[j][8]==null && newDataArr[j][8]==null)
														row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+prod_index+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"',"+newDataArr[j][4]+",'"+newDataArr[j][5]+"','"+newDataArr[j][6]+"',"+newDataArr[j][7]+","+newDataArr[j][8]+","+newDataArr[j][9]+",'"+newDataArr[j][10]+"','"+newDataArr[j][11]+"','"+newDataArr[j][12]+"');");
														
														else
														row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+prod_index+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"',"+newDataArr[j][4]+",'"+newDataArr[j][5]+"','"+newDataArr[j][6]+"','"+newDataArr[j][7]+"','"+newDataArr[j][8]+"','"+newDataArr[j][9]+"','"+newDataArr[j][10]+"','"+newDataArr[j][11]+"','"+newDataArr[j][12]+"');");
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
														 var other = row.insertCell(11);
														 other.innerHTML=newDataArr[j][12];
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
 