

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

function ajaxpagemcpms(fn,val)
{
	
	
	
	if(fn=='Search_text')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		var ser=val;
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	else
	if(fn=='Search_text_new')
	{//document.getElementById("txtsearch").value;*/
		var cnd=document.getElementById("hid_ser").value;
		var ser=val;
		
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="../Godown/mcpmsajaxgophp.php";
	url=url+"?funct="+valid+"&dat="+str;
	//alert(url);
	xmlHttp.onreadystatechange=ajaxdataprocessnew;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}
function ajaxdataprocessnew()
{
		if (xmlHttp.readyState==4)
		{ 
				newDataArr=xmlHttp.responseText;
				
				newDataArr= JSON.parse(newDataArr);
				
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						
						switch(chk_case)
						{
								case "Search_text_new" :
								{
										var table = document.getElementById('tblpdctid').getElementsByTagName('tbody')[0];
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
														//rwid,prdct,typ,cmp,batch,expi,sr,stock
														row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"','"+newDataArr[j][4]+"','"+newDataArr[j][5]+"','"+newDataArr[j][6]+"','"+newDataArr[j][7]+"');");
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
														 
														 var batch = row.insertCell(3);
														 batch.innerHTML=newDataArr[j][4];
														
														var expiry = row.insertCell(4);
														 expiry.innerHTML=newDataArr[j][5];
														 
														 var sr = row.insertCell(5);
														 sr.innerHTML=newDataArr[j][6];
														
														var staock = row.insertCell(6);
														 staock.innerHTML=newDataArr[j][7];
														 
														/*var expiry = row.insertCell(7);
														 expiry.innerHTML=newDataArr[j][8];
														 var sr = row.insertCell(8);
														 sr.innerHTML=newDataArr[j][9];
														  var stock = row.insertCell(9);
														 stock.innerHTML=newDataArr[j][10];*/
														
														// var index=row.insertCell(12);
														// index.innerHTML=newDataArr[j][12];
														// index.innerHTML.style.display="none";
														
														//document.getElementById('loading').style.display="none";
												}
										}
										
										
										break;
								}
								
								case "Search_text" :
								{
									
										var table = document.getElementById('pdctid').getElementsByTagName('tbody')[0];
										table.innerHTML = "";
										//alert ("test==="+newDataArr);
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
														//alert(table);
														prod_index=newDataArr[j][0];
														//rwid,prdct,typ,cmp,batch,expi,sr,stock
														row. setAttribute("onclick", "setvalues('"+newDataArr[1]+"','"+newDataArr[j][1]+"','"+newDataArr[j][2]+"','"+newDataArr[j][3]+"','"+newDataArr[j][4]+"','"+newDataArr[j][5]+"','"+newDataArr[j][6]+"','"+newDataArr[j][7]+"');");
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
														 
														 var batch = row.insertCell(3);
														 batch.innerHTML=newDataArr[j][4];
														
														/*var expiry = row.insertCell(4);
														 expiry.innerHTML=newDataArr[j][5];
														 
														 var sr = row.insertCell(5);
														 sr.innerHTML=newDataArr[j][6];
														
														var staock = row.insertCell(6);
														 staock.innerHTML=newDataArr[j][7];
														 
														var expiry = row.insertCell(7);
														 expiry.innerHTML=newDataArr[j][8];
														 var sr = row.insertCell(8);
														 sr.innerHTML=newDataArr[j][9];
														  var stock = row.insertCell(9);
														 stock.innerHTML=newDataArr[j][10];*/
														
														// var index=row.insertCell(12);
														// index.innerHTML=newDataArr[j][12];
														// index.innerHTML.style.display="none";
														
														//document.getElementById('loading').style.display="none";
												}
										}
										
										
										break;
								}
								
								
								
								default : break ;
						}
				}
		}
}





/*function ajaxdataprocess() 
{ 

	if (xmlHttp.readyState==4)
	{
		
		newDataArr=xmlHttp.responseText.split('|@|');
		alert(newDataArr);
		var FnHere=newDataArr[0].trim();
		//alert(FnHere);
		switch(FnHere)
		{
			//alert("In");
			case 'Search_text':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1[0]);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					//alert(i);
					for(k=1;k<=i-1;k++)
					{
						var cmpany_name=document.getElementById("prdct_indx"+k).value;
							document.getElementById("rowida"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("cmpid"+k).style.color="#000000";
							document.getElementById("cst"+k).style.color="#000000";
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						if(newDataArr1[0]==cmpany_name)
						{
								
							
							window.location.hash = '#rowida'+k;
							document.getElementById("rowida"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("cmpid"+k).style.color="#990000";
							document.getElementById("cst"+k).style.color="#990000";
							//document.getElementById("rowid"+k).style.backgroundColor ="#ffb3d9";
							document.getElementById("txtsearch").focus();
							
						}
						
					}
					
					
				}
				break;
			}
			
			case 'Search_text_new':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				alert(newDataArr1[0]);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					//alert(i);
					for(k=1;k<=i-1;k++)
					{
							var cmpany_name=document.getElementById("prdct_indx"+k).value;
							document.getElementById("slno"+k).style.color="#000000";
							document.getElementById("rowida"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("cmpid"+k).style.color="#000000";
							document.getElementById("batch"+k).style.color="#000000";
							document.getElementById("exp"+k).style.color="#000000";
							document.getElementById("sr"+k).style.color="#000000";
							document.getElementById("stock"+k).style.color="#000000";
							
							
							
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						
						if(newDataArr1[0]==cmpany_name)
						{
								
							//alert(newDataArr1[0]);
							//alert(cmpany_name);
							window.location.hash = '#rowida'+k;
							document.getElementById("slno"+k).style.color="#990000";
							document.getElementById("rowida"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("cmpid"+k).style.color="#990000";
							document.getElementById("batch"+k).style.color="#990000";
							document.getElementById("exp"+k).style.color="#990000";
							document.getElementById("sr"+k).style.color="#990000";
							document.getElementById("stock"+k).style.color="#990000";
							
							document.getElementById("txtsearch").focus();
							
						}
					}
					
					
				}
				break;
			}
			
			
			default : break ;
		}
		
	}
}*/

</script>
