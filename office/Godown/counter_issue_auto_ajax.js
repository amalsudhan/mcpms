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
function load_details(condition,data)
{
		
		var url="counter_issue_auto_ajax.php";
		extra=0;
		switch(condition)
		{
				case "Load_product" :
				{   
				      document.getElementById("issue_qty_box").innerHTML="";
						corder_id=document.getElementById('cmb_order').value;
						id=corder_id;
						if(data )
						id = data;
						//alert(id);
						break;
				}
				case "Load_Counter_Issue" :
				{   
				   
						if(data )
						id = data;
						//alert(id);
						url=url+"?id="+id+"&condition="+condition;
						//alert(url);
						
						break;
				}
				
				case "Load_order":
				{
					//document.getElementById('cmb_order').options.length=1;
					var pindex=document.getElementById('pcode').value;
					//alert(pindex)
						counter_id=document.getElementById('cmb_counter').value;
						
						var search_value=document.getElementById('txt_value').value;
						//alert(search_value);
						
						id=counter_id;
						if(data)
						extra=data;
						//alert(extra);
						break;
				}
				default : break;
				
		}
		url=url+"?id="+id+"&condition="+condition+"&extra_data="+extra+"&pindex="+pindex+"&counter_index="+counter_id+"&search_value="+search_value;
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


function already_issue(id)
{
	var pid=document.getElementById('txt_product_code'+id).value;
	var batch=document.getElementById('txt_batch'+id).value;
	var counter_index=document.getElementById('cmb_counter').value;
	 document.getElementById("already_issue_qty_box").innerHTML='';
	if(batch&& pid && counter_index)
	{
		var url="load_already_issue_details_auto.php";
		url=url+"?batch="+batch+"&pid="+pid+"&counter_index="+counter_index;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=load_issue_qty_dtls_dat;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
	}
	else alert("Please select product");
}
function load_issue_qty_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');
		
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						
						
						 document.getElementById("already_issue_qty_box").innerHTML=newDataArr[1];
						

								
				}
	}
}



function return_details()
{//alert("1");
		if (xmlHttp.readyState==4)
		{ // alert("2");
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);
				//alert (newDataArr);
				//alert (newDataArr[1]);
				if(newDataArr)
				{  
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						//alert(chk_case);
						
						switch(chk_case)
						{
								case "Load_product" :
								{
									//alert("haiiiiiiiiiiiiiii");
										//alert(array_len);
										for(i=1;i<=200;i++)
										{//alert("in");
												document.getElementById('added'+i).style.display="none";
										}
										prod_num="";
										for(var i=1;i<array_len;i++)
										{
												//alert("hahahaha");
												//load_details('Load_Counter_Issue',newDataArr[i][6]);
												//alert(newDataArr[i][6]);
												/*if(newDataArr[i][6])
												{//alert("haii");
												//load_details('Load_Counter_Issue',newDataArr[i][6]);
												//document.getElementById('txt_expiry'+i).value=newDataArr[i][7];
												//document.getElementById('txt_sr'+i).value=newDataArr[i][8];
												//document.getElementById('txt_issu_qty'+i).value=newDataArr[i][9];
												document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='';
												}
												else
												{*/
													 //alert("hahahaha");
													if(i>=1)
													{
												prod_num+='~'+i;
													}
												//alert(newDataArr[i][1]);
												document.getElementById('added'+i).style.display="";
												document.getElementById('txt_product_code'+i).value=newDataArr[i][0];
												document.getElementById('txt_product'+i).value=newDataArr[i][1];
												document.getElementById('txt_type'+i).value=newDataArr[i][2];
												document.getElementById('txt_mfg'+i).value=newDataArr[i][3];
												document.getElementById('txt_batch'+i).value=newDataArr[i][4];
												document.getElementById('txt_ord_qty'+i).value=newDataArr[i][5];
												document.getElementById('txt_rack'+i).value=newDataArr[i][7];
												document.getElementById('txt_expiry'+i).value='';
												document.getElementById('txt_sr'+i).value='';
												document.getElementById('txt_issu_qty'+i).value='';
													
												//}
												
																								
										}
										document.getElementById('product_num').value=prod_num;
										
										break;
								}
								
								
								
								
								
								case "Load_Counter_Issue" :
								{
									//alert("haiiiiii");
									
									document.frm.reset();
										//alert(newDataArr[1][6]);
										//alert(newDataArr[1][9]);
										document.getElementById('cmb_mode').value=newDataArr[1][9];										
										document.getElementById('txt_issue_index').value=newDataArr[1][0];
										document.getElementById('txt_issue_id').value=newDataArr[1][1];
										document.getElementById('txt_issue_date').value=newDataArr[1][2];
										document.getElementById('cmb_counter').value=newDataArr[1][3];
										document.getElementById('txt_app_stat').value=newDataArr[1][7];
										
										//document.getElementById('cmb_order').value=newDataArr[1][6];
										var optn=document.createElement("OPTION");
										optn.text=newDataArr[1][6];
										optn.value=newDataArr[1][5];
										document.getElementById("cmb_order").options.add(optn);
										document.getElementById("cmb_order").value=newDataArr[1][5];
										//load_details('Load_product',newDataArr[1][5]);
										//load_details('Load_order',newDataArr[1][5]);
										//document.getElementById('cmb_order').value=newDataArr[1][6];  
										document.getElementById("cmb_order").value=newDataArr[1][5];
										for(m=1;m<=200;m++)
										{
												document.getElementById('added'+m).style.display='none';
										}
										document.getElementById('product_num').value="";
										for(k=1,j=2;k<=array_len-2;k++,j++)
										{
	
												if(k>=1)
												{
														document.getElementById('added'+k).style.display='';
														document.getElementById('product_num').value+="~"+k;
												}
												
												document.getElementById('txt_product_code'+k).value=newDataArr[j][0];
												document.getElementById('txt_product'+k).value=newDataArr[j][1];
												document.getElementById('txt_batch'+k).value=newDataArr[j][2];
												document.getElementById('txt_expiry'+k).value=newDataArr[j][3];
												document.getElementById('txt_sr'+k).value=newDataArr[j][4];
												document.getElementById('txt_issu_qty'+k).value=newDataArr[j][5];
												document.getElementById('txt_type'+k).value=newDataArr[j][6];
												document.getElementById('txt_mfg'+k).value=newDataArr[j][7];
												document.getElementById('txt_ord_qty'+k).value=newDataArr[j][8];
												document.getElementById('txt_rack'+k).value=newDataArr[j][9];
												document.getElementById('txt_cstock'+k).value=newDataArr[j][11];
												document.getElementById('txt_avail_stock'+k).value=newDataArr[j][10];
												document.getElementById('pdtindex').value=newDataArr[j][0];
												document.getElementById('hdn_txt_issu_qty'+k).value=newDataArr[j][5];
												
												
										}
										//document.getElementById('cmb_order').value=newDataArr[1][5];
										
										 if(newDataArr[1][7] == 3 && newDataArr[1][8] =='C')
										{
												
												document.getElementById('butn_save').style.display='none';
												document.getElementById('btn_approve').style.display='none';
												
										}
										else if(newDataArr[1][7] == 3 && newDataArr[1][8] =='P')
										{
												document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='none';
												if(document.getElementById("updateval").value==0)
												{
													document.getElementById("butn_save").disabled=true;
													document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												}
												else
												{
													//document.getElementById('butn_save').style.display='';
													//document.getElementById('butn_save').value="Update";
													document.getElementById("butn_save").disabled=false;
													document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
												}
										}
										else
										{
												document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='';
												if(document.getElementById("updateval").value==0)
												{
													document.getElementById("butn_save").disabled=true;
													document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												}
												else
												{
													//document.getElementById('butn_save').style.display='';
													//document.getElementById('butn_save').value="Update";
													document.getElementById("butn_save").disabled=false;
													document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
												}
											
											
												if(document.getElementById("hidaprvval").value==0)
												{
												document.getElementById("btn_approve").disabled=true;
												document.getElementById("btn_approve").style.backgroundColor="#EAEAEA";
												}
												else
												{
												document.getElementById('btn_approve').disabled=false;
												document.getElementById("btn_approve").style.backgroundColor="#dfbf9f";
												}
										}
										document.getElementById('btn_print').style.display='';
										break;
										}
								
								
								
								
								
								
								
								
								case "Load_order" :
								{
										order=document.getElementById('cmb_order');
										for(var j=order.length; j>0;j--)
										{
												order.remove(j);
										}
										//alert(newDataArr[1]);
										for(i=2;i<array_len;i++)
										{
												
												 var opt= document.createElement('option');
												opt.value =newDataArr[i][0];
												opt.innerHTML =newDataArr[i][1];
												order.appendChild(opt);
										}
										if(newDataArr[1])
										order.value=newDataArr[1];
										else
										order.value=0;
										break;
								}
								default : break ;
						}
				}
		}
}





function load_details1(condition,data)
{
		
		var url="counter_issue_auto_ajax.php";
		extra=0;
		switch(condition)
		{
				
				case "Load_Counter_Issue" :
				{   
				   
						if(data )
						id = data;
						//alert(id);
						//alert(url);
						
						break;
				}
				
				
				default : break;
				
		}
		url=url+"?id="+id+"&condition="+condition;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_details1;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}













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


function load_details1(condition,data)
{
		
		var url="counter_issue_auto_ajax.php";
		extra=0;
		switch(condition)
		{
				
				case "Load_Counter_Issue" :
				{   
				      document.getElementById("issue_qty_box").innerHTML="";
						if(data )
						id = data;
						//alert(id);
						//alert(url);
						
						break;
				}
				
				
				default : break;
				
		}
		url=url+"?id="+id+"&condition="+condition;
		//alert(url);
		xmlHttp=GetXmlHttpObject();
		if (xmlHttp==null)
		{
			alert ("Your browser does not support AJAX!");
			return;
		} 
		xmlHttp.onreadystatechange=return_details1;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}






function return_details1()
{//alert("1");
		if (xmlHttp.readyState==4)
		{ //alert("2");
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);
				//alert (newDataArr);
				//alert (newDataArr[1]);
				if(newDataArr)
				{  
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						//alert(chk_case);
						
						switch(chk_case)
						{							
								case "Load_Counter_Issue" :
								{
									//alert("haiiiiii");
									
									document.frm.reset();
										//alert(newDataArr[2][10]);
										//alert(newDataArr[1][9]);
										//document.getElementById('cmb_mode').value=newDataArr[1][9];										
										document.getElementById('txt_issue_index').value=newDataArr[1][0];
										document.getElementById('txt_issue_id').value=newDataArr[1][1];
										document.getElementById('txt_issue_date').value=newDataArr[1][2];
										document.getElementById('cmb_counter').value=newDataArr[1][3];
										document.getElementById('txt_app_stat').value=newDataArr[1][7];
										
										//document.getElementById('cmb_order').value=newDataArr[1][6];
										var optn=document.createElement("OPTION");
										optn.text=newDataArr[1][6];
										optn.value=newDataArr[1][5];
										document.getElementById("cmb_order").options.add(optn);
										document.getElementById("cmb_order").value=newDataArr[1][5];
										//load_details('Load_product',newDataArr[1][5]);
										//load_details('Load_order',newDataArr[1][5]);
										//document.getElementById('cmb_order').value=newDataArr[1][6];  
										document.getElementById("cmb_order").value=newDataArr[1][5];
										//alert("1");
										//alert("len"+array_len);
										//alert(newDataArr[2][1]);
										for(m=1;m<=200;m++)
										{
											//alert("in");
												document.getElementById('added'+m).style.display='none';
										}
										document.getElementById('product_num').value="";
										for(k=1,j=2;k<=array_len-2;k++,j++)
										{
											//alert("2");
	
												if(k>=1)
												{		//alert("3");
												
														document.getElementById('added'+k).style.display='';
														document.getElementById('product_num').value+="~"+k;
												}
												
												document.getElementById('txt_product_code'+k).value=newDataArr[j][0];
												document.getElementById('txt_product'+k).value=newDataArr[j][1];
												document.getElementById('txt_batch'+k).value=newDataArr[j][2];
												document.getElementById('txt_expiry'+k).value=newDataArr[j][3];
												document.getElementById('txt_sr'+k).value=newDataArr[j][4];
												document.getElementById('txt_issu_qty'+k).value=newDataArr[j][5];
												document.getElementById('txt_type'+k).value=newDataArr[j][6];
												document.getElementById('txt_mfg'+k).value=newDataArr[j][7];
												document.getElementById('txt_ord_qty'+k).value=newDataArr[j][8];
												document.getElementById('txt_rack'+k).value=newDataArr[j][9];
												document.getElementById('txt_cstock'+k).value=newDataArr[j][11];
												document.getElementById('txt_avail_stock'+k).value=newDataArr[j][10];
												document.getElementById('pdtindex').value=newDataArr[j][0];
												document.getElementById('hdn_txt_issu_qty'+k).value=newDataArr[j][5];
												
										}
										//document.getElementById('cmb_order').value=newDataArr[1][5];
										
										 if(newDataArr[1][7] == 3 && newDataArr[1][8] =='C')
										{
												
												document.getElementById('butn_save').style.display='none';
												document.getElementById('btn_approve').style.display='none';
												
										}
										else if(newDataArr[1][7] == 3 && newDataArr[1][8] =='P')
										{
												document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('butn_save').style.display='none';
												document.getElementById('btn_approve').style.display='none';
												if(document.getElementById("updateval").value==0)
												{
													document.getElementById("butn_save").disabled=true;
													document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												}
												else
												{
													//document.getElementById('butn_save').style.display='';
													//document.getElementById('butn_save').value="Update";
													document.getElementById("butn_save").disabled=false;
													document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
												}
										}
										else
										{
												document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='';
												if(document.getElementById("updateval").value==0)
												{
													document.getElementById("butn_save").disabled=true;
													document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												}
												else
												{
													//document.getElementById('butn_save').style.display='';
													//document.getElementById('butn_save').value="Update";
													document.getElementById("butn_save").disabled=false;
													document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
												}
											
											
												if(document.getElementById("hidaprvval").value==0)
												{
												document.getElementById("btn_approve").disabled=true;
												document.getElementById("btn_approve").style.backgroundColor="#EAEAEA";
												}
												else
												{
												document.getElementById('btn_approve').disabled=false;
												document.getElementById("btn_approve").style.backgroundColor="#dfbf9f";
												}
										}
										document.getElementById('btn_print').style.display='';
										break;
										}
								
								
										default : break ;
						}
				}
		}
}

</script>


