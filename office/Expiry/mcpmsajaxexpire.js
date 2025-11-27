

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
	if(fn=='Search_text')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		var type=document.getElementById("hid_type").value;
		var cmpany=document.getElementById("hid_cmp").value;
		valid=cnd+'~'+ser+'~'+type+'~'+cmpany;
		str=fn;
		
	}
	else
	if(fn=='Address_dtls')
	{
		var comp1=document.getElementById("txt_cmpany").value;
		var comp2=comp1.split('***');
		valid=comp2[0];
		str=fn;
	}
	else
	if(fn=='Load_transfrid')
	{
		var i;
		var combo=document.getElementById("transfrid");
		for(i=combo.options.length;i>=1;i--)
		{
			combo.remove(i);
		}
		var sel=document.getElementById("sel_from").value;
		valid=sel;
		str=fn;
		
	}
	else
	if(fn=='Load_company')
	{
		var i;
		var combo=document.getElementById("cmb_cmpny1");
		for(i=combo.options.length;i>=1;i--)
		{
			combo.remove(i);
		}
		var sel=document.getElementById("cmb_supplier").value;
		valid=sel;
		str=fn;
		
	}
	else
	if(fn=='Load_prdct_detail')
	{
		document.getElementById("product_num").value="";
		document.getElementById("txt_totl").value="";
		var j=2;
		for(var k=1;k<=200;k++)
		{
			
			document.getElementById("txt_hid_id"+k).value="";
			document.getElementById("txt_product"+k).value="";
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_cmp"+k).value="";
			document.getElementById("txt_batch"+k).value="";
			document.getElementById("txt_exp"+k).value="";
			document.getElementById("txt_cr"+k).value="";
			document.getElementById("txt_issued"+k).value="";
			document.getElementById("txt_recived"+k).value="";
			document.getElementById("txt_amout"+k).value="";
			if(j<200)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		var sel=document.getElementById("sel_from").value;
		var issue=document.getElementById("transfrid").value;
		valid=sel+'~'+issue;
		str=fn;
		
	}
	else
	if(fn=='suplierAddress_dtls')
	{
		var comp1=document.getElementById("suppliername").value;
		var comp2=comp1.split('***');
		// alert(comp1)
		valid=comp2[0];
		// valid=comp1;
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
	
	var url="../Expiry/mcpmsajaxphp.php";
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
		//alert(FnHere);
		newDataArr=xmlHttp.responseText.split('|@|');
		switch(FnHere)
		{
			
			
			
			case 'Load_transfrid':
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
							document.getElementById("transfrid").options.add(optn);
							
					}
				}
				break;
			}
			case 'Address_dtls':
			{
				newDataArr1=newDataArr[1].split('|*%|*');
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					for(var j=0;j<len-1;j++)
					{
						newDataArr11=newDataArr1[j].split('|~%|~');
						document.getElementById("txt_address").value=newDataArr11[0];
						document.getElementById("txt_city").value=newDataArr11[1];
						document.getElementById("txt_state").value=newDataArr11[2];
						document.getElementById("txt_pincode").value=newDataArr11[3];
							
					}
				}
				break;
			}
			case 'Load_company':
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
							document.getElementById("cmb_cmpny1").options.add(optn);
							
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
							document.getElementById("txt_batch1").value=newDataArr11[4];
							document.getElementById("txt_exp1").value=newDataArr11[5];
							document.getElementById("txt_cr1").value=newDataArr11[6];
							document.getElementById("txt_issued1").value=newDataArr11[7];
							document.getElementById("txt_product_code1").value=newDataArr11[8];
							document.getElementById("txt_index1").value=newDataArr11[9];
							
							vlaid='~'+1;
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_hid_id"+k).value=newDataArr11[0];
							document.getElementById("txt_product"+k).value=newDataArr11[1];
							document.getElementById("txt_type"+k).value=newDataArr11[2];
							document.getElementById("txt_cmp"+k).value=newDataArr11[3];
							document.getElementById("txt_batch"+k).value=newDataArr11[4];
							document.getElementById("txt_exp"+k).value=newDataArr11[5];
							document.getElementById("txt_cr"+k).value=newDataArr11[6];
							document.getElementById("txt_issued"+k).value=newDataArr11[7];
							document.getElementById("txt_product_code"+k).value=newDataArr11[8];
							document.getElementById("txt_index"+k).value=newDataArr11[9];
							
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					document.getElementById("butn_save").style.display="";
					document.getElementById("butn_print_off").style.display="none";
					document.getElementById("butn_word_off").style.display="none";
					document.getElementById("product_num").value=vlaid;
				}
				break;
			}
			case 'Edit_recipt_badstock':
			{
			// alert ("hai");
				 //alert ("hai"+newDataArr1[2]);
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				var len=newDataArr1.length;
				var i;
				var combo=document.getElementById("transfrid");
				for(i=combo.options.length;i>=1;i--)
				{
					combo.remove(i);
				}
				document.getElementById("product_num").value="";
				document.getElementById("frm").reset();
				
				for(var k=2;k<50;k++)
				{
					
					document.getElementById('added'+k).style.display="none";
					
				}
				if(len)
				{   
				  //  alert ("hai"+newDataArr1[2]);
					
					document.getElementById("crecipt_index").value=newDataArr1[0];
					document.getElementById("recipt_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					document.getElementById("sel_from").value=newDataArr1[3];
					var optn = document.createElement("OPTION");
					optn.text = newDataArr1[4];
					optn.value = newDataArr1[5];
					document.getElementById("transfrid").options.add(optn);
					document.getElementById("transfrid").value=newDataArr1[5];
					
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
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_exp1").value=product_ds[4];
							document.getElementById("txt_cr1").value=product_ds[5];
							document.getElementById("txt_issued1").value=product_ds[6];
							document.getElementById("txt_recived1").value=product_ds[7];
							document.getElementById("txt_amout1").value=product_ds[8];
							document.getElementById("txt_product_code1").value=product_ds[9];
							document.getElementById("txt_index1").value=product_ds[10];
							
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("txt_cmp"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_exp"+k).value=product_ds[4];
							document.getElementById("txt_cr"+k).value=product_ds[5];
							document.getElementById("txt_issued"+k).value=product_ds[6];
							document.getElementById("txt_recived"+k).value=product_ds[7];
							document.getElementById("txt_amout"+k).value=product_ds[8];
							document.getElementById("txt_product_code"+k).value=product_ds[9];
							document.getElementById("txt_index"+k).value=product_ds[10];
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					document.getElementById("txt_totl").value=newDataArr[3];
					document.getElementById("butn_print_off").style.display="";
					document.getElementById("butn_word_off").style.display="";
					document.getElementById("butn_retransfer").style.display="";
					document.getElementById("butn_save").style.display="none";
				}
				break;
			}
			case 'Edit_despatch_stock':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("desp_index").value=newDataArr1[0];
					document.getElementById("refr_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					document.getElementById("txt_cmpany").value=newDataArr1[3];
					document.getElementById("sel_type_top").value=newDataArr1[4];
					document.getElementById("desp_mode").value=newDataArr1[5];
					document.getElementById("txt_recpt_num").value=newDataArr1[6];
					document.getElementById("txt_courier").value=newDataArr1[7];
					document.getElementById("txt_charge").value=newDataArr1[8];
					document.getElementById("txt_remark").value=newDataArr1[9];
					document.getElementById("txt_address").value=newDataArr1[11];
					document.getElementById("txt_city").value=newDataArr1[12];
					document.getElementById("txt_state").value=newDataArr1[13];
					document.getElementById("txt_pincode").value=newDataArr1[14];
					//alert(newDataArr1[10]);
					if(newDataArr1[10]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_edit").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					else
					if(newDataArr1[10]==1 || newDataArr1[10]==2 || newDataArr1[10]==0)
					{
						
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="";
						document.getElementById("butn_save").style.display="";
						
					}
					var m=2;
					for(var k=2;k<=50;k++)
					{
						
						document.getElementById("txt_product"+k).value="";
						document.getElementById("txt_type"+k).value="";
						document.getElementById("txt_batch"+k).value="";
						document.getElementById("txt_expiry"+k).value="";
						document.getElementById("txt_invdat"+k).value="";
						document.getElementById("txt_cr"+k).value="";
						document.getElementById("txt_cr_act"+k).value="";
						document.getElementById("txt_qty"+k).value="";
						document.getElementById("txt_amnt"+k).value="";
						document.getElementById("txt_product_code"+k).value="";
						document.getElementById('added'+k).style.display="none";
						
					}
					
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
							document.getElementById("txt_hsn1").value=product_ds[12];
							document.getElementById("txt_type1").value=product_ds[1];
							document.getElementById("sel_type1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_expiry1").value=product_ds[4]; 
							document.getElementById("txt_invdat1").value=product_ds[5];
							document.getElementById("txt_cr1").value=product_ds[6];
							document.getElementById("txt_cr_act1").value=product_ds[14];
							document.getElementById("txt_qty1").value=product_ds[7];
							document.getElementById("txt_amnt1").value=product_ds[8];
							document.getElementById("txt_stock1").value=product_ds[9];
							document.getElementById("txt_hid_id1").value=product_ds[10];
							document.getElementById("txt_product_code1").value=product_ds[11];
							//document.getElementById("txt_index1").value=product_ds[12];
							document.getElementById('txt_tax1').value=product_ds[13];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_hsn"+k).value=product_ds[12];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("sel_type"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_expiry"+k).value=product_ds[4];
							document.getElementById("txt_invdat"+k).value=product_ds[5];
							document.getElementById("txt_cr"+k).value=product_ds[6];
							document.getElementById("txt_cr_act"+k).value=product_ds[14];
							document.getElementById("txt_qty"+k).value=product_ds[7];
							document.getElementById("txt_amnt"+k).value=product_ds[8];
							document.getElementById("txt_stock"+k).value=product_ds[9];
							document.getElementById("txt_hid_id"+k).value=product_ds[10];
							document.getElementById("txt_product_code"+k).value=product_ds[11]; 
							document.getElementById('txt_tax'+k).value=product_ds[13];
							//document.getElementById("txt_index"+k).value=product_ds[12];
							
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					document.getElementById("txt_totl").value=newDataArr[3];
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
					//alert(i);
					for(k=1;k<=i-1;k++)
					{
						var cmpany_name=document.getElementById("prdct_indx"+k).value;
						//alert(cmpany_name);
							document.getElementById("desc"+k).style.color="#000000";
							document.getElementById("type"+k).style.color="#000000";
							document.getElementById("bat"+k).style.color="#000000";
							document.getElementById("exp"+k).style.color="#000000";
							document.getElementById("invadat"+k).style.color="#000000";
							document.getElementById("cr"+k).style.color="#000000";
							document.getElementById("qty"+k).style.color="#000000";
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
							document.getElementById("invadat"+k).style.color="#990000";
							document.getElementById("cr"+k).style.color="#990000";
							document.getElementById("qty"+k).style.color="#990000";
							document.getElementById("mfg"+k).style.color="#990000";
							//document.getElementById("rowid"+k).style.backgroundColor ="#ffb3d9";
							document.getElementById("txtsearch").focus();
							
						}
						
					}
					
					
				}
				break;
			}
			case 'suplierAddress_dtls':
			{
				newDataArr1=newDataArr[1].split('|*%|*');
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					for(var j=0;j<len-1;j++)
					{
						newDataArr11=newDataArr1[j].split('|~%|~');
						document.getElementById("txt_address").value=newDataArr11[0];
						document.getElementById("txt_city").value=newDataArr11[1];
						document.getElementById("txt_state").value=newDataArr11[2];
						document.getElementById("txt_pincode").value=newDataArr11[3];
							
					}
				}
				break;
			}
			default : break ;
		}
		
	}
}

</script>
