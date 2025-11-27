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
							
							 document.getElementById("prev_det_box").innerHTML="";
						 	document.getElementById("order_det_box").innerHTML="";
							 document.getElementById("order_qty_box").innerHTML="";
							
								
								chk_stat=newDataArr[0][1];
								//alert(chk_stat);
								
								if(chk_stat==1 )
								{document.getElementById('order_sel_box').innerHTML="";
									for(m=2;m<=20;m++)
								{
										document.getElementById('added'+m).style.display='none';
								}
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
										document.getElementById('txt_gst_no').value=newDataArr[1][16];
										app_stat=newDataArr[1][12];
										
										document.getElementById('stck_chckr').value=newDataArr[1][13];
										document.getElementById('suppliername').value=newDataArr[1][7]+'***'+newDataArr[1][14];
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
											//loadOrder_product(mfg,'Load_Supplier'); //////////////////commented by mm

											//document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";///coomented by mm to avoid loop
											
											/*for(h=1;h<=order_count;h++)
											{
													alert(document.getElementById('chk_order_no'+h).value);
													/*if(document.getElementById('chk_order_no'+h).value=newDataArr[j][16])
													document.getElementById('chk_order_no'+h).selected=true;
													else
													document.getElementById('chk_order_no'+h).selected=false;
											}*/
											//<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">;
											prod_order=prod_code+','+order_index; 
											document.getElementById('txt_prod_code'+k).value=prod_order; 
											var pdt_name=newDataArr[j][1]; 
											var datas=pdt_name.split('**');
											valid=datas[0];
											str=datas[1];
											name=str.split('/'); 
											pdtname=datas[0];
											ord_id=datas[1];
											newdata=ord_id.split('/');
											neworderid=newdata[1];
											//document.getElementById('txt_product_name'+k).value=newDataArr[j][1];/////////////////////commented by mm
											//document.getElementById('product_sel'+k).style.display='none';/////////////////////commented by mm
											//document.getElementById('product_sel'+k).value=newDataArr[j][1];;/////////////mon
											//document.getElementById('txt_product_name'+k).style.display='';/////////////////////commented by mm
											document.getElementById('product_sel'+k).value=valid;
											//document.getElementById('product_sel'+k).value=newDataArr[j][1];
											document.getElementById('txt_type'+k).value=newDataArr[j][18];
											document.getElementById('txt_mfg'+k).value=newDataArr[j][19];
											document.getElementById('txt_hsn'+k).value=newDataArr[j][23];
											//alert(newDataArr[j][20])
											if(newDataArr[j][20]==1)
											{
											document.getElementById('chkcompany'+k).checked=true;
											chkmannualEntry(k);
											}
											else 
											{
												chkmannualEntry(k);
											document.getElementById('chkcompany'+k).checked=false;
											}
											//load_invoice_d(k,prod_order);
											
											document.getElementById('txt_batch'+k).value=newDataArr[j][2];
											document.getElementById('txt_exp_date'+k).value=newDataArr[j][3];
											document.getElementById('txt_pack'+k).value=newDataArr[j][4];
											document.getElementById('txt_qty'+k).value=newDataArr[j][5];
											document.getElementById('txt_free_pack'+k).value=newDataArr[j][6];
											document.getElementById('txt_replace'+k).value=newDataArr[j][7];
											document.getElementById('txt_mrp'+k).value=newDataArr[j][8];
											
											document.getElementById('txt_supr'+k).value=newDataArr[j][9];//sr
											//document.getElementById('txt_supr'+k).value=newDataArr[j][15];
											document.getElementById('txt_sr'+k).value=newDataArr[j][10];
											document.getElementById('txt_amt'+k).value=newDataArr[j][11];
											//document.getElementById('txt_ex'+k).value=newDataArr[j][12];
											//document.getElementById('txt_stax'+k).value=newDataArr[j][13];
											document.getElementById('txt_disc'+k).value=newDataArr[j][14];
											document.getElementById('txt_c_rate'+k).value=newDataArr[j][15];//cr
											document.getElementById('txt_cgst'+k).value=newDataArr[j][24];//cr
											document.getElementById('txt_sgst'+k).value=newDataArr[j][25];//cr
											document.getElementById('txt_igst'+k).value=newDataArr[j][26];//cr
											document.getElementById('txt_ugst'+k).value=newDataArr[j][27];//cr
											document.getElementById("tot_gst"+k).value= newDataArr[j][28];
											//alert(newDataArr[j][28]);
											if(newDataArr[j][20]==1)
											{
											document.getElementById('txt_tot_qty'+k).value=newDataArr[j][21];
											//document.getElementById('txt_atax_amt'+k).value=newDataArr[j][22];
											find_tot_tax_new(k);
											document.getElementById('txt_pay').value=newDataArr[1][15];
											}
											else
											{
											find_tot_qty(k);find_tot_tax(k);
											//find_tot_tax(k);
											}
											//find_tot_qty(k);
											//find_tot_tax(k);
											
											//document.getElementById('txt_c_rate'+k).value=100000;//cr
											//document.getElementById('txt_c_rate'+k).value=newDataArr[j][15];//cr
											
											
											//document.getElementById('txt_supr'+k).value=newDataArr[j][17];
										}
										
										document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" onClick=\"loadOrder_details(this,'Load_Ord_Det',neworderid)\" name=\"chk_order_no\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";
										//alert(order_array);
										//loadOrder_product(mfg,'Load_Supplier',order_array);
										document.getElementById('butn_save').value='Update';
										
										document.getElementById('btn_approve').style.display='';
										if(document.getElementById("updateval").value==0)
										{
											document.getElementById("butn_save").disabled=true;
											document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
										}
										else
										{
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
											document.getElementById("btn_approve").disabled=false;
											document.getElementById("btn_approve").style.backgroundColor="#dfbf9f";
										}
										if(app_stat==3)
										{
												document.getElementById('butn_save').disabled=true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												document.getElementById('btn_approve').disabled=true;
												document.getElementById("btn_approve").style.backgroundColor="#EAEAEA";
										}
										if(app_stat==2)
										{
											if(document.getElementById("updateval").value==0)
											{
												document.getElementById("butn_save").disabled=true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
											}
											else
											{
												document.getElementById('butn_save').disabled=false;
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
										
								}
								else
								{
									
									 	/*document.getElementById('txt_invoice_index').value=newDataArr[1][0];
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
											//loadOrder_product(mfg,'Load_Supplier'); //////////////////commented by mm

											//document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";///coomented by mm to avoid loop
											
											/*for(h=1;h<=order_count;h++)
											{
													alert(document.getElementById('chk_order_no'+h).value);
													/*if(document.getElementById('chk_order_no'+h).value=newDataArr[j][16])
													document.getElementById('chk_order_no'+h).selected=true;
													else
													document.getElementById('chk_order_no'+h).selected=false;
											}*/
											//<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">;
											/*prod_order=prod_code+','+order_index; 
											document.getElementById('txt_prod_code'+k).value=prod_order; 
											var pdt_name=newDataArr[j][1]; 
											var datas=pdt_name.split('-');
											valid=datas[0];
											str=datas[1];
											name=str.split('/'); 
											pdtname=datas[0];
											ord_id=datas[1];
											newdata=ord_id.split('/');
											neworderid=newdata[1];
											//document.getElementById('txt_product_name'+k).value=newDataArr[j][1];/////////////////////commented by mm
											//document.getElementById('product_sel'+k).style.display='none';/////////////////////commented by mm
											//document.getElementById('product_sel'+k).value=newDataArr[j][1];;/////////////mon
											//document.getElementById('txt_product_name'+k).style.display='';/////////////////////commented by mm
											document.getElementById('product_sel'+k).value=valid;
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
										
										document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" onClick=\"loadOrder_details(this,'Load_Ord_Det',neworderid)\" name=\"chk_order_no\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";
										//alert(order_array);
										//loadOrder_product(mfg,'Load_Supplier',order_array);
										document.getElementById('butn_save').value='Update';
										
										document.getElementById('btn_approve').style.display='';
										if(document.getElementById("updateval").value==0)
										{
											document.getElementById("butn_save").disabled=true;
											document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
										}
										else
										{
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
											document.getElementById("btn_approve").disabled=false;
											document.getElementById("btn_approve").style.backgroundColor="#dfbf9f";
										}
										if(app_stat==3)
										{
												document.getElementById('butn_save').disabled=true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												document.getElementById('btn_approve').disabled=true;
												document.getElementById("btn_approve").style.backgroundColor="#EAEAEA";
										}
										if(app_stat==2)
										{
											if(document.getElementById("updateval").value==0)
											{
												document.getElementById("butn_save").disabled=true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
											}
											else
											{
												document.getElementById('butn_save').disabled=false;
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
										*/
									//alert("Data Not Exist");
									/*var today = new Date();
									var dd = today.getDate();
									var mm = today.getMonth()+1; //January is 0!
									
									var yyyy = today.getFullYear();
									if(dd<10){
										dd='0'+dd
									} 
									if(mm<10){
										mm='0'+mm
									} 
									var today = dd+'/'+mm+'/'+yyyy;
										//document.getElementById("DATE").value = today;
										//document.getElementById('txt_invoice_index').value="";
										//document.getElementById('txt_invoice_no').value="";
										document.getElementById('txt_inv_date').value=today;
										document.getElementById('txt_lr').value="";
										document.getElementById('txt_despatch').value="";
										document.getElementById('txt_grand_tot_amt').value="";
										document.getElementById('supplier').value="";
										document.getElementById('txt_rcvd_date').value=today;
										document.getElementById('txt_adj_amt').value="";
										document.getElementById('txt_remarks').value="";
										//document.getElementById('cmb_tax').value="";
										document.getElementById('txt_app_stat').value="";
										document.getElementById('txt_prod_code1').value="";
										document.getElementById('product_sel1').value="";
										document.getElementById('txt_type1').value="";
										document.getElementById('txt_mfg1').value="";
										document.getElementById('txt_batch1').value="";
										document.getElementById('txt_exp_date1').value="";
										document.getElementById('txt_pack1').value="";
										document.getElementById('txt_qty1').value="";
										document.getElementById('txt_free_pack1').value="";
										document.getElementById('txt_replace1').value="";
										document.getElementById('txt_mrp1').value="";
										document.getElementById('txt_c_rate1').value="";
										document.getElementById('txt_sr1').value="";
										document.getElementById('txt_amt1').value="";
										document.getElementById('txt_ex1').value="";
										document.getElementById('txt_stax1').value="";
										document.getElementById('txt_disc1').value="";
										document.getElementById('txt_supr1').value="";
										document.getElementById('txt_pay').value="";
										document.getElementById('txt_tot_qty1').value="";
										document.getElementById('txt_atax_amt1').value="";
										document.getElementById('stck_chckr').value=0;
										document.getElementById('butn_save').value='Save';
										document.getElementById('butn_save').disabled=false;
										document.getElementById('btn_approve').disabled=false;
										if(document.getElementById("updateval").value==0)
											{
												document.getElementById("butn_save").disabled=true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
											}
											else
											{
												document.getElementById('butn_save').disabled=false;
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
											}*/
										//document.getElementById('supplier').focus();
										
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
	//alert(value);
//	if(!document.getElementById('').value)
	var value=document.getElementById('txt_prod_code'+id).value; 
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
					//document.getElementById('txt_prod_code'+id).value=value;
						
						prod_value=value.split(',');
						str="Load_Invoice_D";
						var product_index=prod_value[0];
						var order_index = prod_value[1]; 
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
					//document.getElementById('txt_prod_code'+id).value=value;
						
						prod_value=value.split(',');
						str="Load_Invoice_D";
						var product_index=prod_value[0];
						var order_index = prod_value[1]; 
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
								document.getElementById("product_sel"+field_id).value=newDataArr[2][3];
								document.getElementById("txt_hsn"+field_id).value=newDataArr[2][4];
								document.getElementById("txt_batch"+field_id).focus();
						}
						break;
						default : break ;
					}
			}
		}
}
///////////////////////////////////////////////////////////////for showing the product details when click on order number
function loadOrder_details(element,id,order)
{

	//alert("inn"+order);
	/*if(element.checked==true)
	{
	
	alert("hii"+ind);
	}*/
	//spltval=element.split('-');
	//order_index=spltval[0];
	//order_id=spltval[1];
	switch(id)
	{
		case "Load_Ord_Det" :
		{
				//category=document.getElementById('cmb_category').value;
				//data = document.getElementById('search_string').value.trim();
				if(element.checked==true)
				{
				
				var val=order;
				//var val=order_index;
				var data=id;
				document.getElementById('order_no').value=val;
				}
				if(element.checked==false)
				{
					 document.getElementById("order_det_box").innerHTML="";
					 return false;
				}
				
				break;
		}
		
		default : break;
		
	}
	var url="loadOrder_details.php";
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
function loadOrder_product(element,id,extra)
{
	//alert(element);
		if(extra)
		{
				//alert(extra);
		
		}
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
						case "Load_Supplier" :
						{
								
								document.getElementById('order_sel_box').innerHTML="";
								//document.getElementById('txt_gst_no').value=
								for(var i=1;i<array_len-3;i++) //for(var i=1;i<array_len-2;i++)
								{
									var value=newDataArr[i][1];
									//alert("...."+newDataArr[i+1][1]);
									var order_id=newDataArr[i+1][1];
									document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" onClick=\"loadOrder_details(this,'Load_Ord_Det',value)\" name=\"chk_order_no"+i+"\" value="+newDataArr[i][0]+">"+newDataArr[i][1]+"<br/>";
									document.getElementById('order_count').value=i;
									
								}
								
								//alert(value1);
								//if(value1!='undefined')
								//document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+i+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+i+"\" checked=\"true\" value="+value1+">"+value1+"<br/>";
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
function loadOrder_details_dat()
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
						switch(chk_case)
						{
								
								case "Load_Ord_Det" :
								{	
									
								  	 document.getElementById("order_det_box").innerHTML=newDataArr[1];
								  	
									/*for(var i=1;i<array_len;i++)
									{
									document.getElementById("order_det_box").style.display ='block';
									document.getElementById("Prdt_nm").value=newDataArr[i][2];
									document.getElementById("type").value=newDataArr[i][3];
									document.getElementById("comp").value=newDataArr[i][4];
									document.getElementById("orderdt").value=newDataArr[i][5];
									document.getElementById("quantity").value=newDataArr[i][6];
									}*/
									
									/*for(var i=1;i<=array_len;i++)
									{
										alert(newDataArr[i][2]);
									document.getElementById("order_det_box").style.display ="";
									document.getElementById("Prdt_nm").innerHTML=newDataArr[i][2];
									document.getElementById("type").innerHTML=newDataArr[i][3];
									document.getElementById("comp").innerHTML=newDataArr[i][4];
									document.getElementById("orderdt").innerHTML=newDataArr[i][5];
									document.getElementById("quantity").innerHTML=newDataArr[i][6];
									}*/
									
								}
								
								break;
							
								
								default : break ;
						}
				}
		}
}
function ajaxpagemcpms(fn)
{
	//alert(fn);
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
					document.getElementById("txt_carrier").value=newDataArr1[3].trim();
					document.getElementById("txt_address").value=newDataArr1[4].trim();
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
					if(document.getElementById("updateval").value==0)
					{
						document.getElementById("btn_save").disabled=true;
						document.getElementById("btn_save").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("btn_save").disabled=false;
					}
				}
				break;
			}
			
			
			
			default : break ;
		}
		
	}
}
////////////////////////////////////////////////////////////////for loading previous price details of product
function load_prev_dtls(id)
{
	if(document.getElementById('product_sel'+id).value)
	{
	var val=document.getElementById('txt_prod_code'+id).value; 
	if(val)
	{
		var datas=val.split(',');
		valid=datas[0];
		index=datas[1];
	}
	var url="load_prev_details.php";
	url=url+"?funct="+valid+"&id="+id;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_prev_dtls_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	}
	else alert("Please select product");
}
function load_prev_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');
		
			/*if (xmlHttp.readyState==4)
		      { 
				newDataArr=xmlHttp.responseText;
				newDataArr= JSON.parse(newDataArr);*/
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(array_len);
						
						 document.getElementById("prev_det_box").innerHTML=newDataArr[1];
						

								
				}
	}
}
function hide_prev_dtls(id)
{
	 document.getElementById("prev_det_box").innerHTML="";
}
function gstnum(id)
{
	id= document.getElementById("supplier").value;
	if(id)
	{
	var value=id;
	var url="load_gst_details.php"; 
	url=url+"?funct="+value;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_gst_dtls_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	}
}
function load_gst_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{
		
			newDataArr=xmlHttp.responseText.split('|@|');
			document.getElementById('txt_gst_no').value=newDataArr[1]; 
	}
}

function qtydetails(id)
{
	if(document.getElementById('product_sel'+id).value)
	{
	var val=document.getElementById('txt_prod_code'+id).value; 
	//var index=document.getElementById("order_index").value;alert(index);
	if(val)
	{
		var datas=val.split(',');
		valid=datas[0];
		index=datas[1];
		
		
	}
	var url="load_qty_details.php";
	url=url+"?funct="+valid+"&id="+id+"&index="+index;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	xmlHttp.onreadystatechange=load_qty_dtls_dat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
	}
	else alert("Please select product");
}
function load_qty_dtls_dat()
{
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');
		
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						var array_len=newDataArr.length;
						//alert(array_len);
						
						 document.getElementById("order_qty_box").innerHTML=newDataArr[1];
						

								
				}
	}
}

</script>
