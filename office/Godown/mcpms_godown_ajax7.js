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
function invoice_chk(element,invoiceno)
{
		//alert(invoiceno);
		if(invoiceno)
		value=invoiceno;
		else
		value=element.value.trim();
		if(value)
		{
				
				//alert(value);
				str="Load_Invoice_ALL";
				var url="mcpms_godown_ajaxphp.php";
				url=url+"?funct="+value+"&dat="+str; 
				xmlHttp=GetXmlHttpObject();
				if (xmlHttp==null)
				{
					alert ("Your browser does not support AJAX!");
					return;
				} 
				//alert(url);
				xmlHttp.onreadystatechange=invoice_chk_rtrn;
				xmlHttp.open("GET",url,true);
				xmlHttp.send(null);
		}
		else
		{
			alert("Please Enter a Invoice No");
			element.value="";
			element.focus();
		}
}
function invoice_chk_rtrn()
{
		if (xmlHttp.readyState==4)
		{ 
			
			newDataArr=xmlHttp.responseText;
			newDataArr= JSON.parse(newDataArr);
			//alert (newDataArr);
			if(newDataArr)
			{
					chk_case=newDataArr[0][0];
					
					array_len=newDataArr.length;
					//alert(array_len);
					//alert(array_len);
					switch(chk_case)
					{
						case "Load_Invoice_ALL" :
						{
								for(m=2;m<=46;m++)
								{
										document.getElementById('added'+m).style.display='none';
								}
								chk_stat=newDataArr[0][1];
								//alert(chk_stat);
								if(chk_stat==1)
								{
										document.getElementById("frm").reset();
										var m="";
										document.getElementById('txt_invoice_index').value=newDataArr[1][0];
										document.getElementById('txt_invoice_no').value=newDataArr[1][1];
										document.getElementById('txt_inv_date').value=newDataArr[1][2];
										document.getElementById('txt_lr').value=newDataArr[1][3];
										document.getElementById('txt_despatch').value=newDataArr[1][4];
										document.getElementById('txt_grand_tot_amt').value=newDataArr[1][5];
										document.getElementById('supplier').value=newDataArr[1][7];
										document.getElementById('txt_rcvd_date').value=newDataArr[1][8];
										document.getElementById('txt_adj_amt').value=newDataArr[1][9];
										document.getElementById('txt_remarks').value=newDataArr[1][10];
										document.getElementById('cmb_tax').value=newDataArr[1][11];
										document.getElementById('txt_app_stat').value=newDataArr[1][12];
										app_stat=newDataArr[1][12];
										
										document.getElementById('stck_chckr').value=newDataArr[1][13];
										
										document.getElementById('txt_invoice_no').focus();
																				//alert(newDataArr[2]);
										var mfg=document.getElementById('supplier');
										//loadOrder_product(mfg,'Load_Supplier');
										order_array=new Array();
										for(k=1,j=2;k<=array_len-2;k++,j++) 
										{
											if(k>=2)
											{
											document.getElementById('added'+k).style.display='';
											m+="~"+k;
											document.getElementById('product_num').value=m;
											}
											prod_code=newDataArr[j][0];
											order_index=newDataArr[j][16];
											orderno=newDataArr[j][17];
											order_array.push(order_index);
											var mfg=document.getElementById('supplier');
											 //var mfgnew=mfg +'~' + orderno;
											 //alert(mfg);
											loadOrder_product(mfg,'Load_Supplier',orderno);

											//document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";
											
											/*for(h=1;h<=order_count;h++)
											{
													alert(document.getElementById('chk_order_no'+h).value);
													/*if(document.getElementById('chk_order_no'+h).value=newDataArr[j][16])
													document.getElementById('chk_order_no'+h).selected=true;
													else
													document.getElementById('chk_order_no'+h).selected=false;
											}*/
											//<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">
											prod_order=prod_code+','+order_index; 
											document.getElementById('txt_prod_code'+k).value=prod_order;
											//document.getElementById('txt_product_name'+k).value=newDataArr[j][1];/////////////////////mm comnt
											//document.getElementById('product_sel'+k).style.display='none';/////////////////////mm comnt
											document.getElementById('product_sel'+k).value=newDataArr[j][1];;
											//document.getElementById('txt_product_name'+k).style.display='';/////////////////////mm comnt
											document.getElementById('txt_type'+k).value=newDataArr[j][18];
											document.getElementById('txt_mfg'+k).value=newDataArr[j][19];
											
											//load_invoice_d(k,prod_order);
											document.getElementById('txt_batch'+k).value=newDataArr[j][2];
											document.getElementById('txt_exp_date'+k).value=newDataArr[j][3];
											document.getElementById('txt_pack'+k).value=newDataArr[j][4];
											document.getElementById('txt_qty'+k).value=newDataArr[j][5];
											document.getElementById('txt_free_pack'+k).value=newDataArr[j][6];
											document.getElementById('txt_replace'+k).value=newDataArr[j][7];
											document.getElementById('txt_mrp'+k).value=newDataArr[j][8];
											document.getElementById('txt_c_rate'+k).value=newDataArr[j][9];
											document.getElementById('txt_sr'+k).value=newDataArr[j][10];
											document.getElementById('txt_amt'+k).value=newDataArr[j][11];
											document.getElementById('txt_ex'+k).value=newDataArr[j][12];
											document.getElementById('txt_stax'+k).value=newDataArr[j][13];
											document.getElementById('txt_disc'+k).value=newDataArr[j][14];
											document.getElementById('txt_supr'+k).value=newDataArr[j][15];
											find_tot_qty(k);
											find_tot_tax(k);
											
											//document.getElementById('txt_supr'+k).value=newDataArr[j][17];
										}
										//alert(order_array);
										//loadOrder_product(mfg,'Load_Supplier',order_array);
										document.getElementById('butn_save').value='Update';
										document.getElementById('btn_approve').style.display='';
										if(app_stat==3)
										{
												document.getElementById('butn_save').disabled=true;
												document.getElementById('btn_approve').disabled=true;
										}
										
										
								}
								else
								{
									//alert("Data Not Exist");
									document.getElementById('txt_rcvd_date').focus();
								}
						}
						break;
						default : break ;
					}
			}
		}
}
function load_invoice_d(id,value)
{
	//alert(id);
	//alert(value);
//	if(!document.getElementById('').value)
	if(document.getElementById('product_sel'+id).value !=0 )
	{
		prod_num=document.getElementById('product_num').value;
		prod_array=new Array();
		prod_array=prod_num.split('~');
		prod_array[0]=1;
		prod_status=0;
		for(i=0;i<prod_array.length;i++)
		{
			if(value !=document.getElementById('txt_prod_code'+prod_array[i]).value)
			{
					prod_status=1;
			}
			else
			{
				prod_status=0;
				break;
			}
		}
		if(prod_status==1)
		{
					//var cmb_name=document.getElementById('product_sel'+id).options[ document.getElementById('product_sel'+id).selectedIndex ].text;
					var cmb_name=document.getElementById('product_sel'+id).value;
					document.getElementById('txt_product_name'+id).value=cmb_name;
					document.getElementById('txt_prod_code'+id).value=value;
						
						prod_value=value.split(',');
						str="Load_Invoice_D";
						var data=prod_value[0];
						var fields = data.split(/-/);
						var prdct_name=fields[0]; 
						var product_index = fields[1]; 
						var url="mcpms_godown_ajaxphp.php";
					url=url+"?funct="+product_index+"&dat="+str+"&invoice_d_id="+id; 
					xmlHttp=GetXmlHttpObject();
					if (xmlHttp==null)
					{
						alert ("Your browser does not support AJAX!");
						return;
					} 
					xmlHttp.onreadystatechange=invoice_detail_process;
					xmlHttp.open("GET",url,true);
					xmlHttp.send(null);
		}
		else
		{
					
					/*alert("This Product already selected");
					document.getElementById('product_sel'+id).value=0;
					document.getElementById('txt_type'+id).value='';
					document.getElementById('txt_mfg'+id).value='';
					document.getElementById('txt_pack'+id).value='';
					return false;*/
					//var cmb_name=document.getElementById('product_sel'+id).options[ document.getElementById('product_sel'+id).selectedIndex ].text;
					var cmb_name=document.getElementById('product_sel'+id).value;
					document.getElementById('txt_product_name'+id).value=cmb_name;
					document.getElementById('txt_prod_code'+id).value=value;
						
						prod_value=value.split(',');
						str="Load_Invoice_D";
						var data=prod_value[0];
						var fields = data.split(/-/);
						var prdct_name=fields[0]; 
						var product_index = fields[1]; 
						var url="mcpms_godown_ajaxphp.php";
					url=url+"?funct="+product_index+"&dat="+str+"&invoice_d_id="+id;
					xmlHttp=GetXmlHttpObject();
					if (xmlHttp==null)
					{
						alert ("Your browser does not support AJAX!");
						return;
					} 
					xmlHttp.onreadystatechange=invoice_detail_process;
					xmlHttp.open("GET",url,true);
					xmlHttp.send(null);
		}
	}
}
function invoice_detail_process()
{
		if (xmlHttp.readyState==4)
		{ 
			//alert('hai);
			newDataArr=xmlHttp.responseText;
			newDataArr= JSON.parse(newDataArr);
			//alert (newDataArr);
			if(newDataArr)
			{
					chk_case=newDataArr[0];
					array_len=newDataArr.length;
					//alert(chk_case);
					switch(chk_case)
					{
						case "Load_Invoice_D" :
						{
								var field_id=newDataArr[1];
								document.getElementById("txt_type"+field_id).value=newDataArr[2][0];
								document.getElementById("txt_mfg"+field_id).value=newDataArr[2][1];
								document.getElementById("txt_pack"+field_id).value=newDataArr[2][2];
								//alert(newDataArr[2]);
						}
						break;
						default : break ;
					}
			}
		}
}
function loadOrder_product(element,id,extra)
{
		/*if(extra)
		{
				alert(extra);
		
		}*/
		if(id=="Load_Ord_Prod")
		{
				for(var z=1; z<=10;z++)
				{
				prod = document.getElementById('product_sel'+z); 
				/*for(var j=prod.length; j>0;j--)
				{
						prod.remove(j);
				}*/
				}
				if(element.checked==false)
				{
					return false;
				}
		}
	 var  value=element.value;
	 //alert(value);
	 var url="mcpms_godown_ajaxphp.php";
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
			//alert('hai);
			newDataArr=xmlHttp.responseText;
			newDataArr= JSON.parse(newDataArr);
			//alert ("NEWDATA....."+newDataArr);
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
						/*case "Load_Supplier" :
						{
								//alert(newDataArr[2]);
								document.getElementById('order_sel_box').innerHTML="";
								for(var i=1;i<array_len-2;i++)
								{
									
									var value=newDataArr[i][1];
									var value1=newDataArr[i][2];
									if(value==value1)
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+i+"\" checked=\"true\" value="+newDataArr[i][2]+">"+newDataArr[i][2]+"<br/>";
									else
									{
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+i+"\" value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
									}
									
									//document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+i+"\" value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
									//document.getElementById('order_count').value=i;
								}
									
									//document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+i+"\" checked=\"true\" value="+value1+">"+value1+"<br/>";
								
								
								//alert(newDataArr[2]);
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
						}*/
						case "Load_Supplier" :
						{
								//alert(newDataArr[2]);
								document.getElementById('order_sel_box').innerHTML="";
								for(var i=1;i<array_len-2;i++)
								{
									var value=newDataArr[i][1];
									var value1=newDataArr[i][2];
									//alert("order..."+value);
									//alert("current.."+value1);
									if(value==value1)
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+i+"\" checked=\"true\" value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
									else
									{
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+i+"\" value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
									}
									//document.getElementById('order_sel_box').innerHTML+=" 
									//hai";
										document.getElementById('order_count').value=i;
								}
								//alert(newDataArr[2]);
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
function ajaxpagemcpms(fn)
{
	
	if(fn=='Search_text')
	{
		valid=document.getElementById("txtsearch").value;
		str=fn;
	}
	else
	{
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
	}
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="mcpms_godown_ajaxphp.php";
	url=url+"?funct="+valid+"&dat="+str;
	xmlHttp.onreadystatechange=ajaxdataprocess;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	
}

function ajaxdataprocess() 
{ 
	if (xmlHttp.readyState==4)
	{ 
		newDataArr=xmlHttp.responseText.split('|@|');
		
		switch(FnHere)
		{
			case 'Edit_consignment_receipt':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				var len=newDataArr1.length;
			
				if(len)
				{
					document.getElementById("txt_consignment_index").value=newDataArr1[0];
					document.getElementById("txt_consignment_no").value=newDataArr1[1];
					document.getElementById("cmb_company").value=newDataArr1[2];
					document.getElementById("txt_carrier").value=newDataArr1[3];
					document.getElementById("txt_address").value=newDataArr1[4];
					document.getElementById("txt_city").value=newDataArr1[5];
					document.getElementById("cmb_state").value=newDataArr1[6];
					document.getElementById("txt_freight").value=newDataArr1[7];
					document.getElementById("txt_despatch_date").value=newDataArr1[8];
					document.getElementById("txt_receive_date").value=newDataArr1[9];
					document.getElementById("txt_billno").value=newDataArr1[10];
					document.getElementById("txt_value").value=newDataArr1[11];
					document.getElementById("txt_package").value=newDataArr1[12];
					if(newDataArr1[13]==1)
					document.getElementById("txt_pay").checked=true;
					else
					document.getElementById("txt_pay").checked=false;
					document.getElementById("txt_consignment_no").focus();
					document.getElementById("btn_save").value='Update';
				}
				break;
			}
			
			
			
			default : break ;
		}
		
	}
}

</script>
