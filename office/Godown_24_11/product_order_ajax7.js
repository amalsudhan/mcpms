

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
{
	//alert(fn);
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
		for(var k=1;k<=50;k++)
		{
			
			document.getElementById("txt_hid_id"+k).value="";
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_mfg"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_exp"+k).value="";
			document.getElementById("txt_sr"+k).value="";
			document.getElementById("txt_qty"+k).value="";
			if(j<50)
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
		for(var k=1;k<=50;k++)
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
			if(j<50)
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
		for(var k=1;k<=50;k++)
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
			if(j<50)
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
		var supp_id=document.getElementById('supp_id').value.trim();
		//alert(cnd);
		//alert(ser);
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
		for(var k=1;k<=50;k++)
		{
			
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_mfg"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_bx_qty"+k).value="";
			document.getElementById("txt_qty"+k).value="";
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
		
	}
	
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="../Godown/product_order_ajax.php";
	url=url+"?funct="+valid+"&dat="+str+"&supp_id="+supp_id;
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
						//alert(product_ds);
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_mfg1").value=product_ds[1];
							document.getElementById("txt_type1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_bx_qty1").value=product_ds[4];
							document.getElementById("txt_qty1").value=product_ds[5];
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
							document.getElementById("txt_hid_id"+k).value=product_ds[6];
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					
					document.getElementById("butn_save").value="Update";
				}
				break;
			}
			case 'Search_text':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					//alert(i);
					for(k=1;k<=i-1;k++)
					{
							//alert(k);
						var cmpany_name=document.getElementById("prdct_indx"+k).value; 
							document.getElementById("rowida"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("bxqt"+k).style.color="#000000";
							document.getElementById("stock"+k).style.color="#000000";
							document.getElementById("mthly"+k).style.color="#000000";
							document.getElementById("avg"+k).style.color="#000000";
							document.getElementById("invcnum"+k).style.color="#000000";
							document.getElementById("invoicdt"+k).style.color="#000000";
							document.getElementById("qty"+k).style.color="#000000";
							document.getElementById("cst"+k).style.color="#000000";
						//document.getElementById("rowid"+k).style.backgroundColor="#99CCFF";
						//alert(newDataArr1[0]);
						//alert(newDataArr1[0]);
						//alert(cmpany_name);
						if(newDataArr1[0]==cmpany_name)
						{

							window.location.hash = '#rowida'+k;
							document.getElementById("rowida"+k).style.color="#990000";
							document.getElementById("type"+k).style.color="#990000";
							document.getElementById("bxqt"+k).style.color="#990000";
							document.getElementById("stock"+k).style.color="#990000";
							document.getElementById("mthly"+k).style.color="#990000";
							document.getElementById("avg"+k).style.color="#990000";
							document.getElementById("invcnum"+k).style.color="#990000";
							document.getElementById("invoicdt"+k).style.color="#990000";
							document.getElementById("qty"+k).style.color="#990000";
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
				}
				break;
			}
			
			case 'Edit_new_prdct':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1[0]);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					document.getElementById("prduct_index").value=newDataArr1[0];
					document.getElementById("product_descrpn").value=newDataArr1[1];
					document.getElementById("product_type").value=newDataArr1[2];
					
						
					document.getElementById("butn_product").value="Update";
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
							document.getElementById("txt_pr_id1").value=newDataArr11[9];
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
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					document.getElementById("product_num").value=vlaid;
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
							//alert(newDataArr12[2]);
						var product_ds=newDataArr12[i].split('|~%|~');
						//alert(product_ds);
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
							document.getElementById("txt_hid_id1").value=product_ds[8];
							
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
							document.getElementById("txt_hid_id"+k).value=product_ds[8];
							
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
							document.getElementById("txt_qty1").value=product_ds[6];
							document.getElementById("txt_hid_id1").value=product_ds[7];
							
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
							document.getElementById("txt_qty"+k).value=product_ds[6];
							document.getElementById("txt_hid_id"+k).value=product_ds[7];
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					document.getElementById("butn_save").value="Update";
					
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

</script>
