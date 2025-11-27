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
		var url="counter_sales_ajax.php";
		extra=0;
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
						if(document.getElementById('search_string').value)
						dataorg= document.getElementById('search_string').value.trim();
						//alert(dataorg);
						datasplit=dataorg.split('-');
						id=category;
						extra=datasplit[0]; 
						counter_index=document.getElementById('counter_index').value;
						break;
				}
				case "PRODUCT_SEARCHC" :
				{
						category=document.getElementById('cmb_category').value;
						document.getElementById('searchby').value=category;
						
						if(document.getElementById('search_string').value)
						dataorg= document.getElementById('search_string').value.trim();
						else
						{
						alert("Please Enter the Product for view the Counter");
						document.getElementById('search_string').focus();
						}
						datasplit=dataorg.split('-');
						id=category;
						extra=datasplit[0]; 
						counter_index=document.getElementById('counter_index').value;
						break;
				}
				default : break;
				
		}
		url=url+"?id="+id+"&condition="+condition+"&extra_data="+extra+"&counter_index="+counter_index;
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
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						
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
														/*if(i % 2 == 0)
														{ 
																row.className = "even"; 
														}
														else
														{ 
																row.className = "odd"; 
														}    */
														row.className = "odd"; 
														
														prod_index=newDataArr[j][0];
														
														row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+prod_index+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"','"+newDataArr[j][8]+"','"+newDataArr[j][9]+"','"+newDataArr[j][11]+"','"+newDataArr[j][10]+"','"+newDataArr[j][5]+"','"+newDataArr[j][12]+"','"+newDataArr[j][13]+"','"+newDataArr[j][14]+"','"+newDataArr[j][15]+"','"+newDataArr[j][16]+"','"+newDataArr[j][17]+"','"+newDataArr[j][18]+"');");
														row.setAttribute("title","Click Here to select this product");
														row.setAttribute("style","cursor : pointer");
														row.setAttribute("onMouseOver", "background-color:red")
														//row.hover.className= "even"; 
														//row.setAttribute("style","onmouseover : background-color: green");
														//row.setAttribute("onmouseover","background-color: green");
														//row.setAttribute("style","hover:background-color: green");
														
														var product = row.insertCell(0);
														 product.innerHTML=newDataArr[j][1];
														
														var type = row.insertCell(1);
														 type.innerHTML=newDataArr[j][2];
														
														var mfgr = row.insertCell(2);
														 mfgr.innerHTML=newDataArr[j][3];
														 
														 var chem = row.insertCell(3);
														 chem.innerHTML=newDataArr[j][4];
														
														var costly = row.insertCell(4);
														 costly.innerHTML=newDataArr[j][5];
														 
														 var narcotic = row.insertCell(5);
														 narcotic.innerHTML=newDataArr[j][6];
														
														var batch = row.insertCell(6);
														 batch.innerHTML=newDataArr[j][7];
														
														var ex_date = row.insertCell(7);
														 ex_date.innerHTML=newDataArr[j][8];
														
														var price = row.insertCell(8);
														 price.innerHTML=newDataArr[j][9];
														 
														 var mrp = row.insertCell(9);
														 mrp.innerHTML=newDataArr[j][10];
														
														var stock = row.insertCell(10);
														 stock.innerHTML=newDataArr[j][11];
														 var rack = row.insertCell(11);
														 rack.innerHTML=newDataArr[j][12];
														 var index=row.insertCell(12);
														  var gst_rate=row.insertCell(13);
														  
														  
														// index.innerHTML=newDataArr[j][12];
														// index.innerHTML.style.display="none";
														
														document.getElementById('loading').style.display="none";
												}
										}
										else
										{
													//alert("No Products");
							
													document.getElementById('loading').style.display="none";
										}
										
										break;
								}
								case "PRODUCT_SEARCHC" :
								{
									document.getElementById('disp').style.display='none';
									   document.getElementById('pcounter').style.display='block';
										var table = document.getElementById('product_storec').getElementsByTagName('tbody')[0];
										//alert("test"+array_len);
										table.innerHTML = "";
										if(array_len-2)
										{
												for(i=0,j=2;i<array_len -2;i++,j++)
												{
														var row = table.insertRow(i);
														/*if(i % 2 == 0)
														{ 
																row.className = "even"; 
														}
														else
														{ 
																row.className = "odd"; 
														}    */
														row.className = "odd"; 
														
														prod_index=newDataArr[j][0];
														
														/*row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+prod_index+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"','"+newDataArr[j][7]+"','"+newDataArr[j][8]+"','"+newDataArr[j][10]+"','"+newDataArr[j][9]+"','"+newDataArr[j][11]+"','"+newDataArr[j][12]+"','"+newDataArr[j][13]+"');");
														row.setAttribute("title","Click Here to select this product");
														row.setAttribute("style","cursor : pointer");
														row.setAttribute("onMouseOver", "background-color:red")*/
														//row.hover.className= "even"; 
														//row.setAttribute("style","onmouseover : background-color: green");
														//row.setAttribute("onmouseover","background-color: green");
														row.setAttribute("style","hover:background-color: green");
														
														var counter = row.insertCell(0);
														 counter.innerHTML=newDataArr[j][14];
														
														var product = row.insertCell(1);
														 product.innerHTML=newDataArr[j][1];
														
														var type = row.insertCell(2);
														 type.innerHTML=newDataArr[j][2];
														
														var mfgr = row.insertCell(3);
														 mfgr.innerHTML=newDataArr[j][3];
														 
														 var chem = row.insertCell(4);
														 chem.innerHTML=newDataArr[j][4];
														var stock = row.insertCell(5);
														 stock.innerHTML=newDataArr[j][11];
														
														var ex_date = row.insertCell(6);
														 ex_date.innerHTML=newDataArr[j][8];
														
														var batch = row.insertCell(7);
														 batch.innerHTML=newDataArr[j][7];
														
														
														var price = row.insertCell(8);
														 price.innerHTML=newDataArr[j][9];
														 
														 var mrp = row.insertCell(9);
														 mrp.innerHTML=newDataArr[j][10];
														var costly = row.insertCell(10);
														 costly.innerHTML=newDataArr[j][5];
														 
														 var narcotic = row.insertCell(11);
														 narcotic.innerHTML=newDataArr[j][6];
														
														 
														 
														 var rack = row.insertCell(12);
														 rack.innerHTML=newDataArr[j][12];
														 var index=row.insertCell(13);
														 var gst_rate=row.insertCell(14);
														 
														 
														 
														// index.innerHTML=newDataArr[j][12];
														// index.innerHTML.style.display="none";
														
														document.getElementById('loading').style.display="none";
												}
										}
										else
										{
													//alert("No Products");
							
													document.getElementById('loading').style.display="none";
										}
										
										break;
								}
								default : break ;
						}
				}
		}
}
////////////////////////////////////////////////////////////////for loading previous price details of product
function load_expense_dtls(type,index)
{
	
	var bill_dt=document.getElementById('txt_bill_date').value;
	/*if(document.getElementById('product_sel'+id).value)
	{
	var val=document.getElementById('txt_prod_code'+id).value;*/ 
	var url="load_expense_details_07062024.php";
	url=url+"?funct="+bill_dt+"&type="+type+"&index="+index;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_expense_dtls_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}


function load_expense_dtls_medisep(scheme_id)
{
	var bill_dt=document.getElementById('txt_bill_date').value;
    var type=document.getElementById('sel_type').value;

    
	/*if(document.getElementById('product_sel'+id).value)
	{
	var val=document.getElementById('txt_prod_code'+id).value;*/ 
	var url="load_expense_details_lp.php";
	url=url+"?funct="+bill_dt+"&type="+type+"&scheme_id="+scheme_id;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_expense_dtls_dat_lp;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}
function load_expense_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{

		newDataArr=xmlHttp.responseText.split('|@|');
		
			/*if (xmlHttp.readyState==4)
		{ 
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);*/
				
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(array_len);
						 document.getElementById("order_det_box").innerHTML=newDataArr[1];
						document.getElementById("txt_bill_no").value=newDataArr[2];

								
				}
				else
				{
				document.getElementById("txt_bill_no").value=newDataArr[2];
				document.getElementById('order_det_box').style.display = "none";
				}
	}
}
function load_expense_dtls_dat_lp()
{
    
	if (xmlHttp.readyState==4)
	{

		newDataArr=xmlHttp.responseText.split('|@|');

        
		
			/*if (xmlHttp.readyState==4)
		{ 
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);*/
				
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						
                      
                       var id=document.getElementById('sel_scheme').value;
                        if(id==47 || id==50)
                        {
                            document.getElementById('order_det_box1').style.display = "block";
                            document.getElementById("order_det_box1").innerHTML=newDataArr[1];
                            document.getElementById('medisep_RegDiv').style.display = "block";
                        }
                        else
                        {
                        document.getElementById('order_det_box1').style.display = "none";
						document.getElementById('medisep_RegDiv').style.display = "none";

                        }
                        document.getElementById("txt_bill_no").value=newDataArr[2];


								
				}
				else
				{
				document.getElementById('order_det_box1').style.display = "none";
                document.getElementById("txt_bill_no").value=newDataArr[2];

				}
	}
}



</script>
 