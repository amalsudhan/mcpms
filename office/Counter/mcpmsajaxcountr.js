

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

function ajaxpagemcpms(fn)
{ //alert(fn);
	var dataser=fn.split(',');
	
	if(fn=='Search_text_expirc')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	else
	if(dataser[1]=='Edit_transfrnote')
	{
		var j=2;
		for(var k=1;k<=200;k++)
		{
			
			document.getElementById("txt_hid_id"+k).value="";
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_mfg"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_exp"+k).value="";
			document.getElementById("txt_sr"+k).value="";
			document.getElementById("txt_qty"+k).value="";
			if(j<200)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
	}
	else
	if(dataser[1]=='Edit_recipt_reg')
	{
		
		var i;
		var combo=document.getElementById("issueid");
		for(i=combo.options.length;i>=1;i--)
		{
			combo.remove(i);
		}
		document.getElementById("product_num").value="";
		var j=2;
		for(var k=1;k<=200;k++)
		{
			
			document.getElementById("txt_hid_id"+k).value="";
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_cmp"+k).value="";
			document.getElementById("txt_qty_ord"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_exp"+k).value="";
			document.getElementById("txt_sr"+k).value="";
			document.getElementById("txt_recived"+k).value="";
			document.getElementById("rack"+k).value="";
			if(j<200)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
		
	}
	else
	if(fn=='Load_prdct_detail')
	{
		document.getElementById("product_num").value="";
		var j=2;
		for(var k=1;k<=200;k++)
		{
			
			document.getElementById("txt_hid_id"+k).value="";
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_cmp"+k).value="";
			document.getElementById("txt_qty_ord"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_exp"+k).value="";
			document.getElementById("txt_sr"+k).value="";
			document.getElementById("txt_recived"+k).value="";
			document.getElementById("rack"+k).value="";
			if(j<200)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var sel=document.getElementById("sel_from").value;
		var issue=document.getElementById("issueid").value;
		valid=sel+'~'+issue;
		str=fn;
		
	}
	else
	if(fn=='Load_issue')
	{
		var i;
		var combo=document.getElementById("issueid");
		for(i=combo.options.length;i>=1;i--)
		{
			combo.remove(i);
		}
		var sel=document.getElementById("sel_from").value;
		valid=sel;
		str=fn;
		
	}
	else
	if(fn=='Search_text')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	else
	if(fn=='Search_text_res')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		
		valid=cnd+'~'+ser;
		str=fn;
		
	}
	else
	if(dataser[1]=='Edit_counter_order')
	{
		
		var j=2;
		for(var k=1;k<=200;k++)
		{
			
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_mfg"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_bx_qty"+k).value="";
			document.getElementById("txt_qty"+k).value="";//alert(dataser[1])
			if(j<200)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
		
	}
	if(dataser[1]=='Edit_counter_auto_order')
	{
		
		//var j=1;
		//for(var k=1;k<=50;k++)
		//{
			
			/*document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_mfg"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_bx_qty"+k).value="";
			document.getElementById("txt_qty"+k).value="";//alert(dataser[1])*/
			//if(j<50)
			//document.getElementById('added'+j).style.display="none";
			//j++;
		//}
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
		
	}
	if(dataser[1]=='Edit_new_prdct')
	{
				
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
		
	}
	if(dataser[1]=='Edit_customer')
	{
				
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
		
	}
	/*if(dataser[1]=='Edit_counter_sale')
	{
		alert("in");
		var j=2;
		for(var k=1;k<=50;k++)
		{
			
			document.getElementById('txt_product'+k).value='';
			document.getElementById('txt_product_code'+k).value='';
			document.getElementById('txt_type'+k).value='';
			document.getElementById('txt_mfg'+k).value='';
			document.getElementById('txt_batch'+k).value='';
			document.getElementById('txt_rack'+k).value='';
			document.getElementById('txt_expiry'+k).value='';
			document.getElementById('txt_mrp'+k).value='';
			document.getElementById('txt_rate'+k).value='';
			document.getElementById('txt_qty'+k).value='';
			document.getElementById('txt_amount'+k).value='';
			document.getElementById('txt_avail'+k).value='';
			document.getElementById('txt_index'+k).value='';
			if(j<50)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
	}
	else
	{
		var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
		
	}*/
	
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="../Counter/mcpmsajaxphp.php";
	url=url+"?funct="+valid+"&dat="+str;
	//alert(url);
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
			case 'Edit_counter_order':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				
				document.getElementById("delt_hid").value="";
				document.getElementById("product_num").value="";
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("corder_index").value=newDataArr1[0];
					document.getElementById("intend_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					//alert(newDataArr1[3]);
					if(newDataArr1[3]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						//document.getElementById("butn_print_apprv").style.display="";
						document.getElementById("butn_word_off").style.display="";
						//document.getElementById("butn_word_apprv").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					else
					if(newDataArr1[3]==2 || newDataArr1[3]==1)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="";
						document.getElementById("butn_save").style.display="";
						document.getElementById("dated").value=newDataArr1[4];
						//document.getElementById("butn_print_apprv").style.display="none";
						//document.getElementById("butn_word_apprv").style.display="none";
					}
					//document.getElementById("supplier").focus();
					newDataArr12=newDataArr[2].split('|*%|*');
					
					var len_lo=newDataArr12.length;
					len_lo=len_lo-1;
					//alert(len_lo);
					var k=1;
					var vlaid="";
					for(var i=0;i<len_lo;i++)
					{
							//alert(newDataArr12[2]);
						var product_ds=newDataArr12[i].split('|~%|~');
						//alert(product_ds[6]);
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_mfg1").value=product_ds[1];
							document.getElementById("txt_type1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_bx_qty1").value=product_ds[4];
							document.getElementById("txt_qty1").value=product_ds[5];
							document.getElementById("txt_product_code1").value=product_ds[7]; 
							document.getElementById("txt_index1").value=product_ds[8];
							document.getElementById("txt_hid_id1").value=product_ds[6];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_mfg"+k).value=product_ds[1];
							document.getElementById("txt_type"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_bx_qty"+k).value=product_ds[4];
							document.getElementById("txt_qty"+k).value=product_ds[5];
							document.getElementById("txt_product_code"+k).value=product_ds[7];
							document.getElementById("txt_index"+k).value=product_ds[8];
							document.getElementById("txt_hid_id"+k).value=product_ds[6];
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					
					document.getElementById("butn_save").value="Update";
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
						document.getElementById("butn_appruv").disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_appruv").disabled=false;
						document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
					}
				}
				break;
			}
			case 'Edit_counter_auto_order':
			{
				//alert("haii");
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert("hi"+newDataArr1);
				document.getElementById("delt_hid").value="";
				//document.getElementById("product_num").value="";
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("corder_index").value=newDataArr1[0];
					document.getElementById("intend_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					//alert(newDataArr1[4]);
					if(newDataArr1[3]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						//document.getElementById("butn_print_apprv").style.display="";
						document.getElementById("butn_word_off").style.display="";
						//document.getElementById("butn_word_apprv").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					else
					if(newDataArr1[3]==2 || newDataArr1[3]==1)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="";
						document.getElementById("butn_save").style.display="none";
						//document.getElementById("butn_save").style.display=""; ////////////////////////////////////////////////////////////hide Update
						document.getElementById("dated").value=newDataArr1[2];
						//document.getElementById("butn_print_apprv").style.display="none";
						//document.getElementById("butn_word_apprv").style.display="none";
					}
					newDataArro=newDataArr[2].split('|*%|*'); 
					var lenn=newDataArro.length;
					if(lenn)
					{
						var m=2;
						for(var k=1;k<=200;k++)
						{
							var i;
							var combo=document.getElementById("product_sel"+k); 
							/*for(i=combo.options.length;i>=1;i--)
							{
								combo.remove(i);
							}*/
							if(m<=200)
							document.getElementById('added'+m).style.display="none";
							m++;
						}
						
						for(var j=1;j<lenn;j++)
						{
							newDataArr00=newDataArro[j].split('|~%|~'); 
							//alert(newDataArr00);
							/*for(var k=1;k<=50;k++)
							{
								
								var optn = document.createElement("OPTION"); 
								optn.text = newDataArr00[1];
								optn.value = newDataArr00[0];
								document.getElementById("product_sel"+k).options.add(optn);
							}*/
						}
					}
					//document.getElementById("supplier").focus();
					newDataArr12=newDataArr[2].split('|*%|*');
					//alert("12"+newDataArr12);
					/*var count=document.getElementById("product_num").value;
					var t_cnt=count.split('~');
				    var cnt=t_cnt.length;
					for(var j=2;j<=cnt;j++)
					{
						document.getElementById('added'+j).style.display="none";
						document.getElementById("txt_product"+j).value="";
						document.getElementById("txt_mfg"+j).value="";
						document.getElementById("txt_type"+j).value="";
						document.getElementById("txt_batch"+j).value="";
						document.getElementById("txt_bx_qty"+j).value="";
						document.getElementById("txt_qty"+j).value="";
						//document.getElementById("txt_product_code1").value=1;
					}*/
					var len_lo=newDataArr12.length;
					len_lo=len_lo-1;
					//alert(newDataArr12);
					var k=1;
					var vlaid="";
					
					
					/*var hdncount=document.getElementById('hidnumrows').value; 
							var endcount=parseInt(hdncount)+1;
							if(hdncount>len_lo)
							{
								var vflag=0;
							//var balncecount=parseInt(hdncount)-parseInt(len_lo);
								for(var s=len_lo+1; s<parseInt(endcount);s++)
								{
									//alert(s);
									
								document.getElementById('added'+s).style.display="none";
								}
							}
							else
							{
								
								var vflag=1;
								for(var g=1;g<50;g++)
								{
									
									document.getElementById("txt_product"+g).value="";
									document.getElementById("txt_mfg"+g).value="";
									document.getElementById("txt_type"+g).value="";
									document.getElementById("txt_batch"+g).value="";
									document.getElementById("txt_bx_qty"+g).value="";
									document.getElementById("txt_qty"+g).value="";
									//document.getElementById('added'+s).style.display="none";
									document.getElementById('added'+g).style.display="";
								}
							}
							
					for(var g=1;g<50;g++)
					{
						
						document.getElementById("txt_product"+g).value="";
						document.getElementById("txt_mfg"+g).value="";
						document.getElementById("txt_type"+g).value="";
						document.getElementById("txt_batch"+g).value="";
						document.getElementById("txt_bx_qty"+g).value="";
						document.getElementById("txt_qty"+g).value="";
						//document.getElementById('added'+s).style.display="none";
						document.getElementById('addedm'+g).style.display="none";
					}*/
					for(var i=0;i<len_lo;i++)
					{
						//alert("in");
						var product_ds=newDataArr12[i].split('|~%|~');
						//alert(product_ds);
						if(k==1)
						{
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_product_code1").value=product_ds[7];
							document.getElementById("txt_mfg1").value=product_ds[1];
							document.getElementById("txt_type1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_bx_qty1").value=product_ds[4];
							document.getElementById("txt_qty1").value=product_ds[5];
													
							document.getElementById("stock1").value=product_ds[8];
							document.getElementById("record1").value=product_ds[9];
							document.getElementById("txt_hid_id1").value=product_ds[6];
							vlaid1=k;
							//alert(product_ds[6]);
						}
						else
						{
							
							//else
							//document.getElementById('added'+k).style.display="none";
							
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_mfg"+k).value=product_ds[1];
							document.getElementById("txt_type"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_bx_qty"+k).value=product_ds[4];
							document.getElementById("txt_qty"+k).value=product_ds[5];
							document.getElementById("txt_product_code"+k).value=product_ds[7];
							//document.getElementById("txt_stock"+k).value=product_ds[6];
							document.getElementById("stock"+k).value=product_ds[8];
							document.getElementById("record"+k).value=product_ds[9];
							document.getElementById("txt_hid_id"+k).value=product_ds[6];
							vlaid1=vlaid1+'~'+k;
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					  document.getElementById("product_num_val_ref").value=vlaid1;
					document.getElementById("product_num").value=vlaid;
					
					//document.getElementById("butn_save").value="Update";
					/*if(document.getElementById("updateval").value==0)
					{
						document.getElementById("butn_save").disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_save").disabled=false;
						document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
					}*/
					if(document.getElementById("hidaprvval").value==0)
					{
						document.getElementById("butn_appruv").disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_appruv").disabled=false;
						document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
					}
				}
				break;
			}
			case 'Edit_counter_sale':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1)
				document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("corder_index").value=newDataArr1[0];
					document.getElementById("intend_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					//alert(newDataArr1[3]);
					if(newDataArr1[3]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						//document.getElementById("butn_print_apprv").style.display="";
						document.getElementById("butn_word_off").style.display="";
						//document.getElementById("butn_word_apprv").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					else
					if(newDataArr1[3]==2 || newDataArr1[3]==1)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="";
						document.getElementById("butn_save").style.display="";
						//document.getElementById("butn_print_apprv").style.display="none";
						//document.getElementById("butn_word_apprv").style.display="none";
					}
					//document.getElementById("supplier").focus();
					newDataArr12=newDataArr[2].split('|*%|*');
					
					var len_lo=newDataArr12.length;
					len_lo=len_lo-1;
					//alert(len_lo);
					var k=1;
					var vlaid="";
					for(var i=0;i<len_lo;i++)
					{
							//alert(newDataArr12[2]);
						var product_ds=newDataArr12[i].split('|~%|~');
						//alert(product_ds[6]);
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_mfg1").value=product_ds[1];
							document.getElementById("txt_type1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_bx_qty1").value=product_ds[4];
							document.getElementById("txt_qty1").value=product_ds[5];
							//document.getElementById("txt_stock1").value=product_ds[6];
							document.getElementById("txt_hid_id1").value=product_ds[6];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_mfg"+k).value=product_ds[1];
							document.getElementById("txt_type"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_bx_qty"+k).value=product_ds[4];
							document.getElementById("txt_qty"+k).value=product_ds[5];
							//document.getElementById("txt_stock"+k).value=product_ds[6];
							document.getElementById("txt_hid_id"+k).value=product_ds[6];
							
							vlaid=vlaid+'~'+k; 
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					
					document.getElementById("butn_save").value="Update";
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
						document.getElementById("butn_appruv").disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_appruv").disabled=false;
						document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
					}
				}
				break;
			}
			case 'Search_text':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1[0]);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					
					for(k=1;k<=i-1;k++)
					{
							
						var cmpany_name=document.getElementById("prdct_indx"+k).value;
							document.getElementById("rowida"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("cmpid"+k).style.color="#000000";
							document.getElementById("bxqt"+k).style.color="#000000";
							document.getElementById("bat"+k).style.color="#000000";
							document.getElementById("exp"+k).style.color="#000000";
							document.getElementById("cst"+k).style.color="#000000";
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						
						
						if(newDataArr1[0]==cmpany_name)
						{
								
							
							window.location.hash = '#rowida'+k;
							document.getElementById("rowida"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("cmpid"+k).style.color="#990000";
							document.getElementById("bxqt"+k).style.color="#990000";
							document.getElementById("bat"+k).style.color="#990000";
							document.getElementById("exp"+k).style.color="#990000";
							document.getElementById("cst"+k).style.color="#990000";
							//document.getElementById("rowid"+k).style.backgroundColor ="#ffb3d9";
							document.getElementById("txtsearch").focus();
							
						}
					}
					
					
				}
				break;
			}
			
			case 'Edit_customer':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1[0]);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					document.getElementById("cust_index").value=newDataArr1[0];
					document.getElementById("custmr_id").value=newDataArr1[1];
					document.getElementById("custmr_name").value=newDataArr1[2];
					document.getElementById("custmr_address").value=newDataArr1[3];
					document.getElementById("phone").value=newDataArr1[4];
						
					document.getElementById("butn_customr").value="Update";
					if(document.getElementById("updateval").value==0)
					{
			
						document.getElementById("butn_customr").disabled=true;
						document.getElementById("butn_customr").style.backgroundColor="#EAEAEA";
					}
					else
					{
						
						document.getElementById("butn_customr").disabled=false;
						document.getElementById("butn_customr").style.backgroundColor="#dfbf9f";
					}
				}
				break;
			}
			
			case 'Edit_new_prdct':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					document.getElementById("prduct_index").value=newDataArr1[0];
					document.getElementById("product_descrpn").value=newDataArr1[1];
					document.getElementById("product_type").value=newDataArr1[2];
					document.getElementById("pdct_date").value=newDataArr1[3];
						
					document.getElementById("butn_product").value="Update";
					if(document.getElementById("updateval").value==0)
					{
						//alert(document.getElementById("updateval").value);
						document.getElementById("butn_product").disabled=true;
						document.getElementById("butn_product").style.backgroundColor="#EAEAEA";
					}
					else
					{
						//alert(document.getElementById("updateval").value);
						document.getElementById("butn_product").disabled=false;
						document.getElementById("butn_product").style.backgroundColor="#dfbf9f";
					}
				}
				break;
			}
			
			case 'Load_issue':
			{
				newDataArr1=newDataArr[1].split('|*%|*');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					for(var j=0;j<len-1;j++)
					{
						newDataArr11=newDataArr1[j].split('|~%|~');
						
							var optn = document.createElement("OPTION");
							optn.text = newDataArr11[1];
							optn.value = newDataArr11[0];
							document.getElementById("issueid").options.add(optn);
						
					}
				}
				break;
			}
			
			case 'Load_prdct_detail':
			{
				newDataArr1=newDataArr[1].split('|*%|*');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var k=1;
					var vlaid="";
					for(var j=0;j<len-1;j++)
					{
						newDataArr11=newDataArr1[j].split('|~%|~');
						if(k==1)
						{
							document.getElementById("txt_hid_id1").value=newDataArr11[0];
							document.getElementById("txt_product1").value=newDataArr11[1];
							document.getElementById("txt_type1").value=newDataArr11[2];
							document.getElementById("txt_cmp1").value=newDataArr11[3];
							document.getElementById("txt_qty_ord1").value=newDataArr11[4];
							document.getElementById("txt_batch1").value=newDataArr11[5];
							document.getElementById("txt_exp1").value=newDataArr11[6];
							document.getElementById("txt_sr1").value=newDataArr11[7];
							document.getElementById("txt_recived1").value=newDataArr11[8];
							document.getElementById("rack1").value=newDataArr11[10];
							document.getElementById("txt_pr_id1").value=newDataArr11[9];
							/*var optn = document.createElement("OPTION"); 
							optn.text = newDataArr11[11];
							optn.value = newDataArr11[10];
							document.getElementById("rack"+k).options.add(optn);*/
							vlaid='~'+1;
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_hid_id"+k).value=newDataArr11[0];
							document.getElementById("txt_product"+k).value=newDataArr11[1];
							document.getElementById("txt_type"+k).value=newDataArr11[2];
							document.getElementById("txt_cmp"+k).value=newDataArr11[3];
							document.getElementById("txt_qty_ord"+k).value=newDataArr11[4];
							document.getElementById("txt_batch"+k).value=newDataArr11[5];
							document.getElementById("txt_exp"+k).value=newDataArr11[6];
							document.getElementById("txt_sr"+k).value=newDataArr11[7];
							document.getElementById("txt_recived"+k).value=newDataArr11[8];
							document.getElementById("txt_pr_id"+k).value=newDataArr11[9];
							document.getElementById("rack"+k).value=newDataArr11[10];
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					document.getElementById("product_num").value=vlaid;
					document.getElementById("butn_save").style.display="";
					document.getElementById("butn_clear").style.display="";
					document.getElementById("butn_print_off").style.display="none";
					document.getElementById("butn_word_off").style.display="none";
				}
				break;
			}
			
			case 'Edit_recipt_reg':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				var len=newDataArr1.length;
				if(len)
				{
					
					document.getElementById("crecipt_index").value=newDataArr1[0];
					document.getElementById("recipt_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					var optn = document.createElement("OPTION");
					optn.text = newDataArr1[4];
					optn.value = newDataArr1[3];
					document.getElementById("issueid").options.add(optn);
					document.getElementById("issueid").value=newDataArr1[3];
					
					newDataArr12=newDataArr[2].split('|*%|*');
					
					var len_lo=newDataArr12.length;
					len_lo=len_lo-1;
					//alert(len_lo);
					var k=1;
					var vlaid="";
					for(var i=0;i<len_lo;i++)
					{
							
							
						var product_ds=newDataArr12[i].split('|~%|~');
						var optnv = document.createElement("OPTION");
						optnv.text = product_ds[8];
						//optnv.value = newDataArr1[3];
						
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_type1").value=product_ds[1];
							document.getElementById("txt_cmp1").value=product_ds[2];
							document.getElementById("txt_qty_ord1").value=product_ds[3];
							document.getElementById("txt_batch1").value=product_ds[4];
							document.getElementById("txt_exp1").value=product_ds[5];
							document.getElementById("txt_sr1").value=product_ds[6];
							document.getElementById("txt_recived1").value=product_ds[7];
							//document.getElementById("rack1").options.add(optnv);
							document.getElementById("rack1").value=product_ds[8];
							document.getElementById("txt_hid_id1").value=product_ds[9];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("txt_cmp"+k).value=product_ds[2];
							document.getElementById("txt_qty_ord"+k).value=product_ds[3];
							document.getElementById("txt_batch"+k).value=product_ds[4];
							document.getElementById("txt_exp"+k).value=product_ds[5];
							document.getElementById("txt_sr"+k).value=product_ds[6];
							document.getElementById("txt_recived"+k).value=product_ds[7];
							//document.getElementById("rack"+k).options.add(optnv);
							document.getElementById("rack"+k).value=product_ds[8];
							document.getElementById("txt_hid_id"+k).value=product_ds[9];
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					document.getElementById("sel_from").value=newDataArr[3];
					document.getElementById("butn_print_off").style.display="";
					document.getElementById("butn_word_off").style.display="";
					document.getElementById("butn_save").style.display="none";
				}
				break;
			}
			
			case 'Edit_transfrnote':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				var len=newDataArr1.length;
				//alert(newDataArr1);
				if(len)
				{
					
					document.getElementById("trnsfr_index").value=newDataArr1[0];
					document.getElementById("trans_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					document.getElementById("sel_from").value=newDataArr1[3];
					document.getElementById("remark").value=newDataArr1[4];
					
					if(newDataArr1[5]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
						
					}
					else
					if(newDataArr1[5]==2 || newDataArr1[5]==1 ||  newDataArr1[5]==0)
					{
						document.getElementById("dated").value=newDataArr1[6];
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="";
						document.getElementById("butn_save").style.display="";
					}
					newDataArr12=newDataArr[2].split('|*%|*');
					//alert(newDataArr);
					var len_lo=newDataArr12.length;
					len_lo=len_lo-1;
					//alert(len_lo);
					var k=1;
					var vlaid="";
					for(var i=0;i<len_lo;i++)
					{
							
						var product_ds=newDataArr12[i].split('|~%|~');
						//alert(product_ds);
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_type1").value=product_ds[1];
							document.getElementById("txt_mfg1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_exp1").value=product_ds[4];
							document.getElementById("txt_sr1").value=product_ds[5];
							document.getElementById("txt_stock1").value=product_ds[6];
							document.getElementById("txt_qty1").value=product_ds[7];
							document.getElementById("txt_product_code1").value=product_ds[9];
							document.getElementById("txt_hid_id1").value=product_ds[8];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("txt_mfg"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_exp"+k).value=product_ds[4];
							document.getElementById("txt_sr"+k).value=product_ds[5];
							document.getElementById("txt_stock"+k).value=product_ds[6];
							document.getElementById("txt_qty"+k).value=product_ds[7];
							document.getElementById("txt_product_code"+k).value=product_ds[9];
							document.getElementById("txt_hid_id"+k).value=product_ds[8];
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					document.getElementById("butn_save").value="Update";
					if(document.getElementById("updateval").value==0)
					{
						document.getElementById("butn_save").disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_save").disabled=false;
					}
					
					if(document.getElementById("hidaprvval").value==0)
					{
						document.getElementById("butn_appruv").disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_appruv").disabled=false;
					}
					
				}
				break;
			}
			
			
			case 'Search_text_res':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1[0]);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					
					for(k=1;k<=i-1;k++)
					{
							
						var cmpany_name=document.getElementById("prdct_indx"+k).value;
							document.getElementById("rowida"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("cmpid"+k).style.color="#000000";
							document.getElementById("bxqt"+k).style.color="#000000";
							document.getElementById("bat"+k).style.color="#000000";
							document.getElementById("exp"+k).style.color="#000000";
							document.getElementById("cst"+k).style.color="#000000";
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						
						
						if(newDataArr1[0]==cmpany_name)
						{
								
							
							window.location.hash = '#rowida'+k;
							document.getElementById("rowida"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("cmpid"+k).style.color="#990000";
							document.getElementById("bxqt"+k).style.color="#990000";
							document.getElementById("bat"+k).style.color="#990000";
							document.getElementById("exp"+k).style.color="#990000";
							document.getElementById("cst"+k).style.color="#990000";
							//document.getElementById("rowid"+k).style.backgroundColor ="#ffb3d9";
							document.getElementById("txtsearch").focus();
							
						}
					}
					
					
				}
				break;
			}
			
			case 'Search_text_expirc':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					
					for(var k=1;k<=i-1;k++)
					{
							
						var cmpany_name=document.getElementById("prdct_indx"+k).value;
						
							document.getElementById("desc"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("bat"+k).style.color="#000000";
							document.getElementById("exp"+k).style.color="#000000";
							document.getElementById("rate"+k).style.color="#000000";
							document.getElementById("qty"+k).style.color="#000000";
							document.getElementById("sr"+k).style.color="#000000";
							document.getElementById("mfg"+k).style.color="#000000";
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						
						//alert(newDataArr1[0]);
						if(newDataArr1[0]==cmpany_name)
						{
								
							
							window.location.hash = '#rowid'+k;
							document.getElementById("desc"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("bat"+k).style.color="#990000";
							document.getElementById("exp"+k).style.color="#990000";
							document.getElementById("rate"+k).style.color="#990000";
							document.getElementById("qty"+k).style.color="#990000";
							document.getElementById("sr"+k).style.color="#990000";
							document.getElementById("mfg"+k).style.color="#990000";
							//document.getElementById("rowid"+k).style.backgroundColor ="#ffb3d9";
							document.getElementById("txtsearch").focus();
							
						}
					}
					
					
				}
				break;
			}
			
			default : break ;
		}
		
	}
}
/********************************************************/
function load_product_details(pname,id)
{
	 //alert('hai');
	var index=document.getElementById("txt_product_code"+id).value; 
	var stock_index=document.getElementById("txt_index"+id).value; 
	var prdct_name=pname; 
	var product_index=index;
	
	var url="stock_note_load.php?prdct_index="+product_index+"&stock_index="+stock_index+"&rowid="+id;
	//alert(url);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
	   alert ("Your browser does not support AJAX!");
	   return;
	} 
	xmlHttp.onreadystatechange=return_pdt_details; 
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
/*********************************************************/
function return_pdt_details()
{
  if (xmlHttp.readyState==4)
  { 
		newDataArr=xmlHttp.responseText;
		newDataArr= JSON.parse(newDataArr);
	    //alert (newDataArr[0][0]);
		if(newDataArr)
		{
			var id=newDataArr[0][0];
			
			document.getElementById("txt_type"+id).value=newDataArr[0][1];
			document.getElementById("txt_mfg"+id).value=newDataArr[0][2];
			document.getElementById("txt_batch"+id).value=newDataArr[0][3];
			document.getElementById("txt_exp"+id).value=newDataArr[0][4];
			document.getElementById("txt_sr"+id).value=newDataArr[0][5];
			document.getElementById("txt_stock"+id).value=newDataArr[0][6];
			document.getElementById('txt_qty'+id).focus();
		}
	    else
        {
			alert("Product not available");
			var field_id=newDataArr[0][0];
			document.getElementById("txt_product_code"+field_id).value="";
			document.getElementById("txt_type"+field_id).value="";
			document.getElementById("txt_mfg"+field_id).value="";
			document.getElementById("txt_batch"+field_id).value="";
			document.getElementById("txt_exp"+field_id).value="";
			document.getElementById("txt_sr"+field_id).value="";
			document.getElementById("txt_stock"+field_id).value="";
			document.getElementById('txt_product'+field_id).focus();
		}
							
		}
}
</script>
