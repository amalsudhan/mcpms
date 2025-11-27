f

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
///4 prdct display with company id
function Load_compprdct(chkid,compid,str)
{
	if(document.getElementById(chkid).checked==true)
	{
	if(compid)
	{
		      // str="Load_Invoice_ALL";
			  
			 //  if(document.getElementById("chkcompany"+compid).checked==true)
			 //  {
				 
				var url="../Parameter/mcpmsajaxphp.php";
				url=url+"?funct="+compid+"&dat="+str;  
				xmlHttp=GetXmlHttpObject();
				if (xmlHttp==null)
				{
					alert ("Your browser does not support AJAX!");
					return;
				} 
				//alert(url);
				xmlHttp.onreadystatechange=compny_pdct_rtrn;
				xmlHttp.open("GET",url,true);
				xmlHttp.send(null);
			   //}
	}
	}
	else
	{
		 document.getElementById('pdctdet').style.display='none';
	}
	
}
function compny_pdct_rtrn()
{
		if (xmlHttp.readyState==4)
		{ 
		newDataArr=xmlHttp.responseText.split('|@|');
		
		
		
			//alert('hai);
			//newDataArr1=newDataArr[1].split('|~%|~');
				
				var len=newDataArr[1].length;
				//alert(len);
		if(len)
		{
			
					chk_case=newDataArr[0];
					var array_len=len;
					//alert(chk_case);
					switch(chk_case)
					{

						case "Load_compprdct" :
						{
							
							//alert(newDataArr[1]);
							
								//var value=newDataArr[1][0];
								//var datas=value.split(',');
								//valid=datas[0];
								//index=datas[1];
								//document.getElementById("order_index").value=index;
								//for(var z=1; z<=50;z++)
								//{
								//prod = document.getElementById('product_sel'+z);
								document.getElementById('pdctdet').style.display='block';
								document.getElementById('pdctdet').innerHTML="";
								//for(var i=1;i<array_len;i++)
								//{
									        document.getElementById('pdctdet').innerHTML="<font color='#000000' ><b><u>Product List</b></u></font><br/>";
											document.getElementById('pdctdet').innerHTML+=newDataArr[1]+"";
													//var opt= document.createElement('option');
													//opt.value =newDataArr[i][0];
													//opt.innerHTML =newDataArr[i][1];
													//pdctdet.appendChild(opt);
										//document.getElementById('product_sel1').innerHTML+="<input type=\"checkbox\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod');\" name=\"chk_order_no"+newDataArr[i][0]+"\" value=\"chk_order_no\">"+newDataArr[i][1]+"<br/>";
									//document.getElementById('order_sel_box').innerHTML+=" 
									//hai";
								//}
								//}
						}
						break;

					}
			}
		}
}

function ajaxpagemcpms(fn)
{
	//alert(fn);
	
	if(fn=='Search_text_expire')
	{
		var cnd=document.getElementById("hid_ser").value;
		var ser=document.getElementById("txtsearch").value;
		var type=document.getElementById("hid_type").value;
		valid=cnd+'~'+ser+'~'+type;
		str=fn;
		
	}
	else
	if(fn=='Search_text')
	{
		valid=document.getElementById("txtsearch").value;
		str=fn;
		
	}
	else
	if(fn=='Load_product')
	{
		valid=document.getElementById("supplier").value;
		//alert("hi"+valid);
		document.getElementById("product_num").value="";
		str=fn;
		var j=2;
		for(var k=1;k<=350;k++)
		{
			//alert(j);
			var i;
			var combo=document.getElementById("product_sel"+k); 
			/*for(i=combo.options.length;i>=1;i--)
			{
				combo.remove(i);
			}*/
			document.getElementById("txt_type"+k).value="";
			document.getElementById("txt_bx"+k).value="";
			document.getElementById("txt_qty"+k).value="";
			document.getElementById("txt_bx_qty"+k).value="";
			document.getElementById("txt_inv_no"+k).value="";
			document.getElementById("txt_dat"+k).value="";
			document.getElementById("txt_mnt"+k).value="";
			document.getElementById("txt_avg_sal"+k).value="";
			document.getElementById("txt_cost"+k).value="";
			document.getElementById("txt_lp_qty"+k).value="";
			document.getElementById("txt_stck"+k).value="";
			document.getElementById("txt_cstk"+k).value="";
			document.getElementById("txt_airstk"+k).value="";
			document.getElementById("txt_sales"+k).value="";
			
			if(j<=350)
			document.getElementById('added'+j).style.display="none";
			j++;
		}
		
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
	
	var url="../Parameter/automcpmsajaxphp.php";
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
			case 'Edit_rack':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					document.getElementById("rack_name").value=newDataArr1[1];
					document.getElementById("counter").value=newDataArr1[0];
					document.getElementById("rack_id").value=newDataArr1[2];
					
					document.getElementById("butn_product").value='Update';
					if(document.getElementById("updateval").value==0)
					{
						document.getElementById("butn_product").disabled=true;
						document.getElementById("butn_product").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_product").disabled=false;
						document.getElementById("butn_product").style.backgroundColor="#dfbf9f";
					}
					
				}
				break;
			}
			case 'Edit_product':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				var len=newDataArr1.length;
				
				if(len)
				{
					document.getElementById("prduct_index").value=newDataArr1[0];
					document.getElementById("product_code").value=newDataArr1[1];
					document.getElementById("product_descrpn").value=newDataArr1[2];
					document.getElementById("comp_index").value=newDataArr1[3];
					document.getElementById("company").value=newDataArr1[17];
					
					
					document.getElementById("product_type").value=newDataArr1[4];
					if(document.getElementById("product_type").value==0)
					document.getElementById("product_type").value="";
					document.getElementById("reordr_godown").value=newDataArr1[5];
					if(document.getElementById("reordr_godown").value==0)
					document.getElementById("reordr_godown").value="";
					document.getElementById("reordr_counter").value=newDataArr1[6];
					if(document.getElementById("reordr_counter").value==0)
					document.getElementById("reordr_counter").value="";
					document.getElementById("tax").value=newDataArr1[7];
					if(newDataArr1[8]==1)
						document.getElementById("narcotic").checked=true;
					if(newDataArr1[9]==1)
						document.getElementById("costly").checked=true;
					document.getElementById("case_qntity").value=newDataArr1[10];
					document.getElementById("shelf_life").value=newDataArr1[11];
					document.getElementById("chemicl_name").value=newDataArr1[12];
					document.getElementById("ob").value=newDataArr1[13];
					document.getElementById("ob_date").value=newDataArr1[14];
					document.getElementById("month_requird").value=newDataArr1[15];
					document.getElementById("beg_sls_date").value=newDataArr1[16];
					document.getElementById("butn_product").value='Update';
					if(document.getElementById("updateval").value==0)
					{
						document.getElementById("btn_assign").disabled=true;
						document.getElementById("btn_assign").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("btn_assign").disabled=false;
						document.getElementById("btn_assign").style.backgroundColor="#dfbf9f";
					}
				}
				break;
			}
			
			case 'Edit_company':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1);
				var len=newDataArr1.length;
			
				if(len)
				{
					document.getElementById("company_index").value=newDataArr1[0];
					document.getElementById("cmpany_id").value=newDataArr1[1];
					document.getElementById("cmpany_name").value=newDataArr1[2];
					document.getElementById("company_address").value=newDataArr1[3];
					document.getElementById("city").value=newDataArr1[4];
					document.getElementById("phone").value=newDataArr1[5];
					document.getElementById("pincde").value=newDataArr1[6];
					document.getElementById("cmpany_email").value=newDataArr1[7];
					document.getElementById("cmpany_web").value=newDataArr1[8];
					document.getElementById("licence_no").value=newDataArr1[9];
					document.getElementById("ast_no").value=newDataArr1[10];
					document.getElementById("cst_no").value=newDataArr1[11];
					document.getElementById("dated").value=newDataArr1[12];
					document.getElementById("fax_no").value=newDataArr1[13];
					document.getElementById("rep_name").value=newDataArr1[14];
					document.getElementById("rep_address").value=newDataArr1[15];
					document.getElementById("rep_phone").value=newDataArr1[16];
					document.getElementById("rep_mobile").value=newDataArr1[17];
					document.getElementById("area_manager").value=newDataArr1[18];
					document.getElementById("am_address").value=newDataArr1[19];
					document.getElementById("am_phone").value=newDataArr1[20];
					document.getElementById("am_mobile").value=newDataArr1[21];
					document.getElementById("zonal_managr").value=newDataArr1[22];
					document.getElementById("zm_address").value=newDataArr1[23];
					document.getElementById("zm_phone").value=newDataArr1[24];
					document.getElementById("zm_mobile").value=newDataArr1[25];
					document.getElementById("depot_address").value=newDataArr1[26];
					document.getElementById("cmpany_state").value=newDataArr1[27];
					
					document.getElementById("butn_company").value='Update';
					if(document.getElementById("updateval").value==0)
					{
						document.getElementById("butn_company").disabled=true;
						document.getElementById("butn_company").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_company").disabled=false;
						document.getElementById("butn_company").style.backgroundColor="#dfbf9f";
					}
					
				}
				break;
			}
			case 'Edit_supplier':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1);
				var len=newDataArr1.length;
			
				if(len)
				{
					document.getElementById("supplier_index").value=newDataArr1[0];
					document.getElementById("supplier_id").value=newDataArr1[1];
					document.getElementById("supplier_name").value=newDataArr1[2];
					document.getElementById("supplier_address").value=newDataArr1[3];
					document.getElementById("city").value=newDataArr1[4];
					document.getElementById("phone").value=newDataArr1[5];
					document.getElementById("pincde").value=newDataArr1[6];
					document.getElementById("supplier_email").value=newDataArr1[7];
					document.getElementById("supplier_web").value=newDataArr1[8];
					document.getElementById("licence_no").value=newDataArr1[9];
					document.getElementById("ast_no").value=newDataArr1[10];
					document.getElementById("cst_no").value=newDataArr1[11];
					document.getElementById("dated").value=newDataArr1[12];
					document.getElementById("fax_no").value=newDataArr1[13];
					document.getElementById("rep_name").value=newDataArr1[14];
					document.getElementById("rep_address").value=newDataArr1[15];
					document.getElementById("rep_phone").value=newDataArr1[16];
					document.getElementById("rep_mobile").value=newDataArr1[17];
					document.getElementById("area_manager").value=newDataArr1[18];
					document.getElementById("am_address").value=newDataArr1[19];
					document.getElementById("am_phone").value=newDataArr1[20];
					document.getElementById("am_mobile").value=newDataArr1[21];
					document.getElementById("zonal_managr").value=newDataArr1[22];
					document.getElementById("zm_address").value=newDataArr1[23];
					document.getElementById("zm_phone").value=newDataArr1[24];
					document.getElementById("zm_mobile").value=newDataArr1[25];
					document.getElementById("depot_address").value=newDataArr1[26];
					document.getElementById("supplier_state").value=newDataArr1[27];
					document.getElementById("tin_no").value=newDataArr1[28];
					document.getElementById("butn_supplier").value='Update';
					if(document.getElementById("updateval").value==0)
					{
						document.getElementById("butn_supplier").disabled=true;
						document.getElementById("butn_supplier").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("butn_supplier").disabled=false;
						document.getElementById("butn_supplier").style.backgroundColor="#dfbf9f";
					}
					
				}
				break;
			}
			
			case 'Edit_assign':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					for(j=0;j<len-1;j++)
					{
						chk_indx=newDataArr1[j];
						//alert(chk_indx);
						for(k=1;k<=i-1;k++)
						{
							var cmpany_indx=document.getElementById("cmpany_indx"+k).value;
							if(cmpany_indx==chk_indx)
							{
								document.getElementById("chkcompany"+k).checked=true;
							}
						}
					}
					document.getElementById("btn_assign").value='Update';
					if(document.getElementById("updateval").value==0)
					{
						document.getElementById("btn_assign").disabled=true;
						document.getElementById("btn_assign").style.backgroundColor="#EAEAEA";
					}
					else
					{
						document.getElementById("btn_assign").disabled=false;
						document.getElementById("btn_assign").style.backgroundColor="#dfbf9f";
					}
					
				}
				break;
			}
			
			case 'Search_text':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				//alert(len);
				if(len)
				{
					var i=document.getElementById("txthidi").value;
					
					for(k=1;k<=i-1;k++)
					{
						var cmpany_name=document.getElementById("cmpany_indx"+k).value;
						document.getElementById("label"+k).style.color="#000000";
						if(newDataArr1[0]==cmpany_name)
						{
								
							document.getElementById("chkcompany"+k).focus();
							document.getElementById("label"+k).style.color="#CC3333";
							document.getElementById("txtsearch").focus();
							
						}
					}
					
					
				}
				break;
			}
			
			case 'Load_product':
			{
				newDataArr1=newDataArr[1].split('|*%|*');
				//alert(newDataArr1);
				var len=newDataArr1.length;
				//alert(len);
				
				//document.getElementById("status_div").style.display="";
				if(len)
				{
					
					var newDataArr2=newDataArr[2].split('|~%|~');
					//alert(newDataArr2[0]);
					if(newDataArr2!="")
					{
						document.getElementById('manufctr_div').style.display="";
						document.getElementById('tdintend').innerHTML=newDataArr2[0];
						document.getElementById('tdorddate').innerHTML=newDataArr2[1];
						document.getElementById('tdordqty').innerHTML=newDataArr2[2];
						document.getElementById('tdrecvqty').innerHTML=newDataArr2[3];
						document.getElementById('tdrecvdat').innerHTML=newDataArr2[4];
						document.getElementById('tdstatu').innerHTML=newDataArr2[5];
						document.getElementById('tdinvoice').innerHTML=newDataArr2[6];
						document.getElementById('suppliername').innerHTML=newDataArr2[7];
					}
					if(newDataArr2[0]=="")
					document.getElementById('manufctr_div').style.display='none';
					document.getElementById("product_sel1").focus();
					
					//len=len-1;
					
					var k=1;
					var vlaid="";
					for(var i=1;i<len;i++)
					{
						var product_ds=newDataArr1[i].split('|~%|~');
						//alert(product_ds[1])
						//newDataArr11=newDataArr1[j].split('|~%|~');
						//alert(newDataArr11) 
						
						/*
						if(k==1)
						{
							
							
							var pdt_name=product_ds[1]; 
							var pdt_index=product_ds[0];
							document.getElementById('pdtindex').value+=','+pdt_index; 
							//document.getElementById("product_sel1").value=product_ds[14];
							//document.getElementById("product_sel1").value=newDataArr00[1];
							document.getElementById("product_sel1").value=pdt_name;
							document.getElementById("txt_prod_code1").value=pdt_index;
							//ajaxpagemcpmsval(1,document.getElementById("product_sel1").value);
							/*document.getElementById("txt_qty1").value=product_ds[12];
							document.getElementById("txt_bx1").value=product_ds[13];
							document.getElementById("txt_cost1").value=product_ds[14];
							document.getElementById("txt_airstk1").value=product_ds[15];*/
							
							/*document.getElementById("txt_type1").value=product_ds[2];
							document.getElementById("txt_bx_qty1").value=product_ds[3];
							document.getElementById("txt_inv_no1").value=product_ds[4];
							document.getElementById("txt_dat1").value=product_ds[5];
							document.getElementById("txt_mnt1").value=product_ds[6];
							document.getElementById("txt_avg_sal1").value=product_ds[7];
							document.getElementById("txt_lp_qty1").value=product_ds[8];
							
							
							document.getElementById("cost_hid").value=product_ds[9];
							document.getElementById("txt_stck1").value=product_ds[10];
							document.getElementById("txt_cstk1").value=product_ds[11];
							document.getElementById("txt_qty1").value=product_ds[12];
							document.getElementById("txt_bx1").value=product_ds[13];
							document.getElementById("txt_cost1").value=product_ds[14];
							document.getElementById("txt_airstk1").value=product_ds[15];
							document.getElementById("txt_bx1").value=product_ds[16];
							document.getElementById("txt_qty1").value=product_ds[17];
							
						}
						else
						{ */
							//ajaxpagemcpmsval(k,document.getElementById("product_sel"+k).value);
							var pdt_name=product_ds[1]; 
							var pdt_index=product_ds[0];
							//alert(pdt_index)
							//var type=
							var s=i;
							
							document.getElementById('added'+k).style.display="";
							document.getElementById('pdtindex').value+=','+pdt_index; 
							document.getElementById("product_sel"+k).value=pdt_name;
							document.getElementById("txt_prod_code"+k).value=pdt_index;
							document.getElementById("txt_type"+k).value=product_ds[2];
							document.getElementById("txt_bx_qty"+k).value=product_ds[3];
							document.getElementById("txt_inv_no"+k).value=product_ds[4];
							document.getElementById("txt_dat"+k).value=product_ds[5];
							document.getElementById("txt_mnt"+k).value=product_ds[6];
							document.getElementById("txt_avg_sal"+k).value=product_ds[7];
							document.getElementById("txt_lp_qty"+k).value=product_ds[8];
							document.getElementById("cost_hid").value=product_ds[9];
							document.getElementById("txt_stck"+k).value=product_ds[10];
							document.getElementById("txt_cstk"+k).value=product_ds[11];
							document.getElementById("txt_qty"+k).value=product_ds[12];
							document.getElementById("txt_bx"+k).value=product_ds[13];
							document.getElementById("txt_cost"+k).value=product_ds[14];
							document.getElementById("txt_airstk"+k).value=product_ds[15];
							document.getElementById("txt_bx"+k).value=product_ds[16];
							document.getElementById("txt_qty"+k).value=product_ds[17];
							document.getElementById("rectxt_dat"+k).value=product_ds[18];
							document.getElementById("txt_sales"+k).value=product_ds[19];
							
							/*document.getElementById("txt_bx_qty"+newDataArr[0]).value=newDataArr[2];
				document.getElementById("txt_inv_no"+newDataArr[0]).value=newDataArr[3];
				document.getElementById("txt_dat"+newDataArr[0]).value=newDataArr[4];
				document.getElementById("txt_mnt"+newDataArr[0]).value=newDataArr[5];
				document.getElementById("txt_avg_sal"+newDataArr[0]).value=newDataArr[6];
				document.getElementById("txt_lp_qty"+newDataArr[0]).value=newDataArr[7];
				document.getElementById("cost_hid").value=newDataArr[8];
				document.getElementById("txt_stck"+newDataArr[0]).value=newDataArr[9];
				document.getElementById("txt_cstk"+newDataArr[0]).value=newDataArr[10];*/
							
							
							/*ddocument.getElementById("txt_qty"+k).value=product_ds[4];
							ocument.getElementById("txt_bx_qty"+k).value=product_ds[11];
							
							document.getElementById("txt_dat"+k).value=product_ds[6];
							document.getElementById("txt_mnt"+k).value=product_ds[2];
							document.getElementById("txt_avg_sal"+k).value=product_ds[3];
							document.getElementById("txt_cost"+k).value=product_ds[8];
							document.getElementById("txt_lp_qty"+k).value=product_ds[7];
							document.getElementById("txt_stck"+k).value=product_ds[4];
							document.getElementById("txt_cstk"+k).value=product_ds[9];
							document.getElementById("txt_hid_id"+k).value=product_ds[13];*/
							
							vlaid=vlaid+'~'+k; 
							
						//}
						
						
						k++;document.getElementById("product_num").value=vlaid;
					}
					
				}
				break;
			}
			
			
			case 'Edit_order':
			{
				//alert("inn");
				
				document.getElementById('pdtindex').value="";
				newDataArr1=newDataArr[1].split('|~%|~'); 
				document.getElementById("delt_hid").value="";
				var len=newDataArr1.length;
				
				if(len)
				{
					document.getElementById("order_index").value=newDataArr1[0];
					document.getElementById("intend_num").value=newDataArr1[1];
					document.getElementById("supplier").value=newDataArr1[2];
					document.getElementById("suppliername").value=newDataArr1[8];
					document.getElementById("date_div").style.display="";
					//alert(newDataArr1[3]);
					//alert(newDataArr[4]);
					//alert(newDataArr1[7]);
					var newDataArr22=newDataArr[4].split('|~%|~');
					//alert(newDataArr22);
					if(newDataArr22!="")
					{
					document.getElementById('manufctr_div').style.display="";
					document.getElementById('tdintend').innerHTML=newDataArr22[0];
					document.getElementById('tdorddate').innerHTML=newDataArr22[1];
					document.getElementById('tdordqty').innerHTML=newDataArr22[2];
					document.getElementById('tdrecvqty').innerHTML=newDataArr22[3];
					document.getElementById('tdrecvdat').innerHTML=newDataArr22[4];
					document.getElementById('tdstatu').innerHTML=newDataArr22[5];
					document.getElementById('tdinvoice').innerHTML=newDataArr22[6];
					//document.getElementById('suppliername').innerHTML=newDataArr22[7];
					}
					
					newDataArro=newDataArr[3].split('|*%|*'); 
					var lenn=newDataArro.length;
					if(lenn)
					{
						var m=2;
						for(var k=1;k<=350;k++)
						{
							var i;
							var combo=document.getElementById("product_sel"+k); 
							/*for(i=combo.options.length;i>=1;i--)
							{
								combo.remove(i);
							}*/
							if(m<=350)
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
					//ajaxpagemcpms('Load_product');
					document.getElementById("dated").value=newDataArr1[3];
					document.getElementById("status").value=newDataArr1[4];
					document.getElementById("ord_dated").value=newDataArr1[6];
					//alert("in...");
					
					if(newDataArr1[5]==3 && (newDataArr1[7] > 0) )
					{
						//document.getElementById("intend_num").readonly=true;
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_print_apprv").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_word_apprv").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					if((newDataArr1[5]==3)&& (newDataArr1[7]==0))
					{
						//document.getElementById("intend_num").readonly=false;
						document.getElementById("order_index").value=newDataArr1[0]; 
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_print_apprv").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_word_apprv").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="";
						
					}
					else
					if(newDataArr1[5]==1 || newDataArr1[5]==2)
					{
							
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="";
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_print_apprv").style.display="none";
						document.getElementById("butn_word_apprv").style.display="none";
					}
					//document.getElementById("supplier").focus();
					newDataArr12=newDataArr[2].split('|*%|*');
					//alert(newDataArr12);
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
						/*if(k==1)
						{
							//alert(product_ds[14]);
							var data=product_ds[14]; 
							var val=data.split(',');
							var pdt_name=val[0]; 
							var pdt_index=val[1];
							document.getElementById('pdtindex').value+=','+pdt_index; 
							//document.getElementById("product_sel1").value=product_ds[14];
							//document.getElementById("product_sel1").value=newDataArr00[1];
							document.getElementById("product_sel1").value=pdt_name;
							document.getElementById("txt_prod_code1").value=pdt_index;
							document.getElementById("txt_type1").value=product_ds[10];
							document.getElementById("txt_bx1").value=product_ds[12];
							document.getElementById("txt_qty1").value=product_ds[1];
							document.getElementById("txt_bx_qty1").value=product_ds[11];
							document.getElementById("txt_inv_no1").value=product_ds[5];
							document.getElementById("txt_dat1").value=product_ds[6];
							document.getElementById("txt_mnt1").value=product_ds[2];
							document.getElementById("txt_avg_sal1").value=product_ds[3];
							document.getElementById("txt_cost1").value=product_ds[8];
							document.getElementById("txt_lp_qty1").value=product_ds[7];
							document.getElementById("txt_stck1").value=product_ds[4];
							document.getElementById("txt_cstk1").value=product_ds[9];
							document.getElementById("txt_hid_id1").value=product_ds[13];
							document.getElementById("txt_airstk1").value=product_ds[15];
							//document.getElementById("txt_airstk1").value=product_ds[15];
						}
						else
						{*/
							var data=product_ds[14];
							var val=data.split(',');
							var pdt_name=val[0];
							var pdt_index=val[1];
							document.getElementById('added'+k).style.display="";
							document.getElementById('pdtindex').value+=','+pdt_index; 
							document.getElementById("product_sel"+k).value=pdt_name;
							document.getElementById("txt_prod_code"+k).value=pdt_index;
							//document.getElementById("product_sel"+k).value=newDataArr00[1];
							document.getElementById("txt_type"+k).value=product_ds[10];
							document.getElementById("txt_bx"+k).value=product_ds[12];
							document.getElementById("txt_qty"+k).value=product_ds[1];
							document.getElementById("txt_bx_qty"+k).value=product_ds[11];
							document.getElementById("txt_inv_no"+k).value=product_ds[5];
							document.getElementById("txt_dat"+k).value=product_ds[6];
							document.getElementById("txt_mnt"+k).value=product_ds[2];
							document.getElementById("txt_avg_sal"+k).value=product_ds[3];
							document.getElementById("txt_cost"+k).value=product_ds[8];
							document.getElementById("txt_lp_qty"+k).value=product_ds[7];
							document.getElementById("txt_stck"+k).value=product_ds[4];
							document.getElementById("txt_cstk"+k).value=product_ds[9];
							document.getElementById("txt_hid_id"+k).value=product_ds[13];
							document.getElementById("txt_airstk"+k).value=product_ds[15];
							document.getElementById("rectxt_dat"+k).value=product_ds[16];
							document.getElementById("txt_sales"+k).value=product_ds[17];
							//document.getElementById("txt_airstk"+k).value=product_ds[15];
							
							vlaid=vlaid+'~'+k; 
						//}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
				
					document.getElementById("butn_save").value="Update";
	/////////////////////////////////////////////////////////////////////////////////For privilage checking////////////////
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
			
			
			
			case 'Edit_receipt_order':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("order_index").value=newDataArr1[0];
					document.getElementById("recipt_id").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					
					if(newDataArr1[3]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					else
					if(newDataArr1[3]==1 || newDataArr1[3]==2 || newDataArr1[3]==0)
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
						document.getElementById("txt_mfgr"+k).value="";
						document.getElementById("txt_batch"+k).value="";
						document.getElementById("txt_expiry"+k).value="";
						document.getElementById("txt_sr"+k).value="";
						document.getElementById("txt_rqty"+k).value="";
						document.getElementById("txt_hid_id"+k).value="";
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
							document.getElementById("txt_type1").value=product_ds[1];
							document.getElementById("txt_mfgr1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_expiry1").value=product_ds[4];
							document.getElementById("txt_sr1").value=product_ds[5];
							document.getElementById("txt_rqty1").value=product_ds[6];
							document.getElementById("txt_hid_id"+k).value=product_ds[7];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("txt_mfgr"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_expiry"+k).value=product_ds[4];
							document.getElementById("txt_sr"+k).value=product_ds[5];
							document.getElementById("txt_rqty"+k).value=product_ds[6];
							document.getElementById("txt_hid_id"+k).value=product_ds[7];
							
							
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
			
			
			case 'Edit_raw_issue':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				
				if(len)
				{
					//alert(newDataArr1[4]);
					document.getElementById("order_index").value=newDataArr1[0];
					document.getElementById("issue_id").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					document.getElementById("cmb_counter").value=newDataArr1[4];
					
					if(newDataArr1[3]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					else
					if(newDataArr1[3]==1 || newDataArr1[3]==2 || newDataArr1[3]==0)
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
						document.getElementById("txt_mfgr"+k).value="";
						document.getElementById("txt_batch"+k).value="";
						document.getElementById("txt_expiry"+k).value="";
						document.getElementById("txt_sr"+k).value="";
						document.getElementById("txt_iqty"+k).value="";
						document.getElementById("txt_hid_id"+k).value="";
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
						
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_type1").value=product_ds[1];
							document.getElementById("txt_mfgr1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_expiry1").value=product_ds[4];
							document.getElementById("txt_sr1").value=product_ds[5];
							document.getElementById("txt_iqty1").value=product_ds[6];
							document.getElementById("txt_hid_id"+k).value=product_ds[7];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("txt_mfgr"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_expiry"+k).value=product_ds[4];
							document.getElementById("txt_sr"+k).value=product_ds[5];
							document.getElementById("txt_iqty"+k).value=product_ds[6];
							document.getElementById("txt_hid_id"+k).value=product_ds[7];
							
							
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
			
			case 'Edit_purchase_rm':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("purch_rm_index").value=newDataArr1[0];
					document.getElementById("purch_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					document.getElementById("purchase_detail").value=newDataArr1[3];
					document.getElementById("remark").value=newDataArr1[4];
					
					var m=2;
					for(var k=2;k<=50;k++)
					{
						
						document.getElementById("txt_material"+k).value="";
						document.getElementById("txt_unit"+k).value="";
						document.getElementById("txt_qty"+k).value="";
						document.getElementById("txt_cost"+k).value="";
						document.getElementById("txt_hid_id"+k).value="";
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
						
						if(k==1)
						{
							
							
							document.getElementById("txt_material1").value=product_ds[0];
							document.getElementById("txt_unit1").value=product_ds[2];
							document.getElementById("txt_qty1").value=product_ds[1];
							document.getElementById("txt_cost1").value=product_ds[3];
							document.getElementById("txt_hid_id"+k).value=product_ds[4];
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_material"+k).value=product_ds[0];
							document.getElementById("txt_unit"+k).value=product_ds[2];
							document.getElementById("txt_qty"+k).value=product_ds[1];
							document.getElementById("txt_cost"+k).value=product_ds[3];
							document.getElementById("txt_hid_id"+k).value=product_ds[4];
							
							
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
					
					document.getElementById("product_num").value=vlaid;
					
					document.getElementById("butn_save").value="Update";
					document.getElementById("butn_print_off").style.display="";
					document.getElementById("butn_word_off").style.display="";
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
				}
				break;
			}
			
			case 'Edit_damage_stock':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("exp_trans_index").value=newDataArr1[0];
					document.getElementById("trans_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					document.getElementById("sel_type").value=newDataArr1[3];
					document.getElementById("remark").value=newDataArr1[4];
					document.getElementById("txt_totl").value=newDataArr1[5];
					
					if(newDataArr1[6]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					else
					if(newDataArr1[6]==1 || newDataArr1[6]==2 || newDataArr1[6]==0)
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
						document.getElementById("txt_mfgr"+k).value="";
						document.getElementById("txt_batch"+k).value="";
						document.getElementById("txt_expiry"+k).value="";
						document.getElementById("txt_sr"+k).value="";
						document.getElementById("txt_iqty"+k).value="";
						document.getElementById("txt_amnt"+k).value="";
						document.getElementById("txt_hid_id"+k).value="";
									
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
						//alert(product_ds[10]);
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_type1").value=product_ds[1];
							document.getElementById("txt_mfgr1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_expiry1").value=product_ds[4];
							document.getElementById("txt_sr1").value=product_ds[5];
							document.getElementById("txt_iqty1").value=product_ds[6];
							document.getElementById("txt_amnt1").value=product_ds[7];
							document.getElementById("txt_stock1").value=product_ds[9];
							document.getElementById("txt_hid_id"+k).value=product_ds[8];
							
							
							
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("txt_mfgr"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_expiry"+k).value=product_ds[4];
							document.getElementById("txt_sr"+k).value=product_ds[5];
							document.getElementById("txt_iqty"+k).value=product_ds[6];
							document.getElementById("txt_amnt"+k).value=product_ds[7];
							document.getElementById("txt_hid_id"+k).value=product_ds[8];
							document.getElementById("txt_stock"+k).value=product_ds[9];
													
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
			case 'Edit_damage_stock_godown':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("exp_trans_index").value=newDataArr1[0];
					document.getElementById("trans_num").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					document.getElementById("sel_type").value=newDataArr1[3];
					document.getElementById("remark").value=newDataArr1[4];
					document.getElementById("txt_totl").value=newDataArr1[5];
					
					if(newDataArr1[6]==3)
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_word_off").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById("butn_save").style.display="none";
					}
					else
					if(newDataArr1[6]==1 || newDataArr1[6]==2 || newDataArr1[6]==0)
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
						document.getElementById("txt_mfgr"+k).value="";
						document.getElementById("txt_batch"+k).value="";
						document.getElementById("txt_expiry"+k).value="";
						document.getElementById("txt_sr"+k).value="";
						document.getElementById("txt_iqty"+k).value="";
						document.getElementById("txt_amnt"+k).value="";
						document.getElementById("txt_hid_id"+k).value="";
									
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
						//alert(product_ds[10]);
						if(k==1)
						{
							
							
							document.getElementById("txt_product1").value=product_ds[0];
							document.getElementById("txt_type1").value=product_ds[1];
							document.getElementById("txt_mfgr1").value=product_ds[2];
							document.getElementById("txt_batch1").value=product_ds[3];
							document.getElementById("txt_expiry1").value=product_ds[4];
							document.getElementById("txt_sr1").value=product_ds[5];
							document.getElementById("txt_iqty1").value=product_ds[6];
							document.getElementById("txt_amnt1").value=product_ds[7];
							document.getElementById("txt_stock_god1").value=product_ds[9];
							document.getElementById("txt_hid_id"+k).value=product_ds[8];
							
							
							
							
						}
						else
						{
								
							document.getElementById('added'+k).style.display="";
							document.getElementById("txt_product"+k).value=product_ds[0];
							document.getElementById("txt_type"+k).value=product_ds[1];
							document.getElementById("txt_mfgr"+k).value=product_ds[2];
							document.getElementById("txt_batch"+k).value=product_ds[3];
							document.getElementById("txt_expiry"+k).value=product_ds[4];
							document.getElementById("txt_sr"+k).value=product_ds[5];
							document.getElementById("txt_iqty"+k).value=product_ds[6];
							document.getElementById("txt_amnt"+k).value=product_ds[7];
							document.getElementById("txt_hid_id"+k).value=product_ds[8];
							document.getElementById("txt_stock_god"+k).value=product_ds[9];
													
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
			case 'Search_text_expire':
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
			case 'sales_day':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("txt_id").value=newDataArr1[0];
					document.getElementById("txtdays").value=newDataArr1[1];
					document.getElementById("dated").value=newDataArr1[2];
					
					if(newDataArr1[3]==1)
					document.getElementById("chk_active").checked=true;
					else
					document.getElementById("chk_active").checked=false;
					
					document.getElementById("btnsave").value="Update";
					
				}
				break;
			}
			case 'counter_shift_assign':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("txt_id").value=newDataArr1[0];
					document.getElementById("cmb_counter").value=newDataArr1[1];
					document.getElementById("cmb_shift").value=newDataArr1[2];
					
				
					
					document.getElementById("btnsave").value="Update";
					
				}
				break;
			}
			default : break ;
		}
		
	}
}

</script>
