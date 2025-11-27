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
{	//alert(val);
		var url="product_order_ajax.php";
		extra=0;
		if(str=='')
		{
		document.getElementById('loading').style.display="none";
		}
		else
		{
		document.getElementById('loading').style.display="";
		}
		switch(condition)
		{
				case "PRODUCT_SEARCH" :
				{
						category=document.getElementById('cmb_category').value;
						data = document.getElementById('search_string').value.trim();
						supp_id=document.getElementById('supp_id').value.trim();
						//alert(supp_id);
						id=category;
						extra=data;
						break;
				}
				default : break;
				
		}
		url=url+"?id="+id+"&condition="+condition+"&extra_data="+extra+"&sup_index="+supp_id;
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
				newDataArr= JSON.parse(newDataArr);
				alert (newDataArr);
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
														
														row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+prod_index+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"','"+newDataArr[j][7]+"','"+newDataArr[j][8]+"','"+newDataArr[j][10]+"','"+newDataArr[j][9]+"','"+newDataArr[j][11]+"');");
														row.setAttribute("title","Click Here to select this product");
														row.setAttribute("style","cursor : pointer");
														var product = row.insertCell(0);
														 product.innerHTML=newDataArr[j][1];
														
														var ptype = row.insertCell(1);
														 ptype.innerHTML=newDataArr[j][2];
														
														var case_qty = row.insertCell(2);
														 case_qty.innerHTML=newDataArr[j][3];
														 
														 var stock = row.insertCell(3);
														 stock.innerHTML=newDataArr[j][4];
														
														var month_req = row.insertCell(4);
														 month_req.innerHTML=newDataArr[j][5];
														 
														 var avg_sale = row.insertCell(5);
														 avg_sale.innerHTML=newDataArr[j][6];
														
														var invoice_num = row.insertCell(6);
														 invoice_num.innerHTML=newDataArr[j][7];
														
														var invoice_dat = row.insertCell(7);
														 invoice_dat.innerHTML=newDataArr[j][8];
														
														var qntity = row.insertCell(8);
														 qntity.innerHTML=newDataArr[j][9];
														 
														 var cstock = row.insertCell(9);
														 cstock.innerHTML=newDataArr[j][10];
														
														//var cstock = row.insertCell(10);
														// cstock.innerHTML=newDataArr[j][11];
														document.getElementById('loading').style.display="none";
												}
										}
										else
										{
													alert("No Products");
													document.getElementById('loading').style.display="none";
										}
										
										break;
								}
								default : break ;
						}
				}
		}
}
</script>
