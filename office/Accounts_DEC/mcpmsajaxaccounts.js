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

/*function invoice_chk(supindex)
{
	alert("in....".);
	   alert("value..........".supindex);
		if(supindex)
		{
				
				alert(value);
				str="Load_Invoice_ALL";
				var url="mcpms_accounts_ajaxphp.php";
				url=url+"?funct="+supindex+"&dat="+str;
				alert(url);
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
		
		newDataArr=xmlHttp.responseText.split('|@|');
		 alert(newDataArr);
			if(newDataArr)
			{
					chk_case='Load_Invoice_ALL';
					
										array_len=newDataArr.length;
					alert(array_len);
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
								alert(chk_stat);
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
										//alert(newDataArr[1][13])
										document.getElementById('stck_chckr').value=newDataArr[1][13];
										
										document.getElementById('txt_invoice_no').focus();
																				//alert(newDataArr[2]);
										var mfg=document.getElementById('supplier');
										loadOrder_product(mfg,'Load_Supplier');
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
											document.getElementById('order_sel_box').innerHTML+="<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">"+orderno+"<br/>";
											
											for(h=1;h<=order_count;h++)
											{
													alert(document.getElementById('chk_order_no'+h).value);
													if(document.getElementById('chk_order_no'+h).value=newDataArr[j][16])
													document.getElementById('chk_order_no'+h).selected=true;
													else
													document.getElementById('chk_order_no'+h).selected=false;
											}
											<input type=\"checkbox\" id=\"chk_order_no"+k+"\" onBlur=\"loadOrder_product(this,'Load_Ord_Prod')\" name=\"chk_order_no"+k+"\" checked=\"true\" value="+order_index+">";
											prod_order=prod_code+','+order_index;
											document.getElementById('txt_prod_code'+k).value=prod_order;
											document.getElementById('txt_product_name'+k).value=newDataArr[j][1];
											document.getElementById('product_sel'+k).style.display='none';
											document.getElementById('txt_product_name'+k).style.display='';
											document.getElementById('txt_type'+k).value=newDataArr[j][18];
											document.getElementById('txt_mfg'+k).value=newDataArr[j][19];
											
											load_invoice_d(k,prod_order);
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

*/



function ajaxpagemcpms(fn)
{
	//alert("in...");
	//alert(fn);
    var dataser=fn.split(',');
	var datas=fn.split(',');
	valid=datas[0];
	str=datas[1];
	//alert(dataser);
	
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="mcpms_accounts_ajaxphp.php";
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
		//alert(newDataArr);
		switch(FnHere)
		{
			case 'Edit_employee':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//newDataArr2=newDataArr[2].split('|~%|~');
				document.getElementById("employee_index").value="";
				
				var len=newDataArr1.length;
				//alert(newDataArr1); 
				
				if(len)
				{
					document.getElementById("employee_index").value=newDataArr1[0];
					document.getElementById("empid").value=newDataArr1[1];
					document.getElementById("empname").value=newDataArr1[2];
					document.getElementById("address").value=newDataArr1[3];
					document.getElementById("joindt").value=newDataArr1[4];
					document.getElementById("designation").value=newDataArr1[5];
					document.getElementById("basicpay").value=newDataArr1[6];
					document.getElementById("phoneno").value=newDataArr1[7];
					document.getElementById("dob").value=newDataArr1[8];
					document.getElementById("remarks").value=newDataArr1[9];
					
					
					//alert(newDataArr1[10]);
					if(newDataArr1[10]==1)
					{
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_appruv").style.display="";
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
					else if(newDataArr1[10]==2)
					{
						//document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_appruv").style.value="Approve";
						document.getElementById("butn_appruv").style.display="";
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
											document.getElementById("butn_appruv").disabled=true;
											document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
											}
											else
											{
											document.getElementById('butn_appruv').disabled=false;
											document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
											}
					}
					else if(newDataArr1[10]==3)
					{
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.display="none";
					    document.getElementById('butn_save').disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
						document.getElementById('butn_appruv').disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
			
					}
					else 
					{
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						
					}
					
					//alert(newDataArr1[10]);
					newDataArro=newDataArr[2].split('|*%|*'); 
					//alert(newDataArr[2]);
					var lenn=newDataArro.length;
					//alert(lenn);
					var count=document.getElementById("q_num").value;
			      //alert (count);
					var t_cnt=count.split('~');
				    var cnt=t_cnt.length;
					//var cnt=t_cnt[1];
					//alert ();
					for(var j=2;j<=cnt;j++)
					{
						document.getElementById('added'+j).style.display="none";
						document.getElementById("qualif1").value="";
					    document.getElementById("univer1").value="";
						document.getElementById("com_date1").value="";
						document.getElementById("insti_name1").value="";
						document.getElementById("mark1").value="";
					}
				    if(lenn)
				    {
					lenn=lenn-1;
					var k=1;
					var vlaid="";
					//document.getElementById('added2').style.display="none";
					
			        for(var i=0;i<lenn;i++)
					{
							
						var q_details=newDataArro[i].split('|~%|~');
						//alert(q_details);
					//alert(k);
						if(k==1)
						{
							
							document.getElementById("qualif1").value=q_details[0];
							document.getElementById("univer1").value=q_details[1];
							document.getElementById("com_date1").value=q_details[2];
							document.getElementById("insti_name1").value=q_details[3];
							document.getElementById("mark1").value=q_details[4];
							document.getElementById("q_index1").value=q_details[5];
						}
						else
						{
								//alert(k);
							document.getElementById('added'+k).style.display="";
							document.getElementById("qualif"+k).value=q_details[0];
							document.getElementById("univer"+k).value=q_details[1];
							document.getElementById("com_date"+k).value=q_details[2];
							document.getElementById("insti_name"+k).value=q_details[3];
							document.getElementById("mark"+k).value=q_details[4];
							document.getElementById("q_index"+k).value=q_details[5];
							vlaid=vlaid+'~'+k;
						}
						k++;
						//alert(vlaid);
						
						//alert(document.getElementById("q_num").value);

					}
					
				    document.getElementById("q_num").value=vlaid;
				}
					
				}
				break;
			}
			
			case 'Edit_customer':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//document.getElementById("contact_index").value="";
				var len=newDataArr1.length;
				
				if(len)
				{
					document.getElementById("usr_id").value=newDataArr1[0];
					document.getElementById("usr_name").value=newDataArr1[1];
					document.getElementById("usr_add").value=newDataArr1[2];
					document.getElementById("usr_mob").value=newDataArr1[3];
					document.getElementById("usr_land").value=newDataArr1[4];
					document.getElementById("contact_indx").value=newDataArr1[5];
					//alert(newDataArr1[6]);
					if(newDataArr1[6]==1)
					{
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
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
				else  if(newDataArr1[6]==2)
					{
						document.getElementById("butn_save").value="";
						document.getElementById("butn_save").style.display="none";
					}
               else 
		      {
						document.getElementById("butn_save").value="Save";
						document.getElementById("butn_save").style.display="";
		       }
					
					//document.getElementById("butn_edit").value='Edit';
				}
				break;
			}
				case 'Edit_credit':
			{
				newDataArr1=newDataArr[1].split('|~%|~');

                                  
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("ref_no").value=newDataArr1[0];
					document.getElementById("idate").value=newDataArr1[1];
					document.getElementById("com_name").value=newDataArr1[2];
					document.getElementById("amo").value=newDataArr1[3];
					document.getElementById("rems").value=newDataArr1[4];
                    document.getElementById("refno_indx").value=newDataArr1[5];

					if(newDataArr1[6]==1)
					{
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="";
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
					else if(newDataArr1[6]==2)
					{
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.value="Approve";
						document.getElementById("butn_appruv").style.display="";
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
											document.getElementById("butn_appruv").disabled=true;
											document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
											}
											else
											{
											document.getElementById('butn_appruv').disabled=false;
											document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
											}
					}
					else if(newDataArr1[6]==3)
					{
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById('butn_save').disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
						document.getElementById('butn_appruv').disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
			
						
					}
					else 
					{
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						
					}
				}
				break;
			}
			case 'Edit_debit':
			{
				newDataArr1=newDataArr[1].split('|~%|~');

                                  
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("ref_no").value=newDataArr1[0];
					document.getElementById("idate").value=newDataArr1[1];
					document.getElementById("com_name").value=newDataArr1[2];
					document.getElementById("amo").value=newDataArr1[3];
					document.getElementById("rems").value=newDataArr1[4];
                    document.getElementById("refno_indx").value=newDataArr1[5];
                   
					if(newDataArr1[6]==1)
					{
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="";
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
					else if(newDataArr1[6]==2)
					{
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.value="Approve";
						document.getElementById("butn_appruv").style.display="";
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
											document.getElementById("butn_appruv").disabled=true;
											document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
											}
											else
											{
											document.getElementById('butn_appruv').disabled=false;
											document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
											}
					}
					else if(newDataArr1[6]==3)
					{
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.display="none";
						document.getElementById('butn_save').disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
						document.getElementById('butn_appruv').disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
			
						
					}
					else 
					{
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						
					}
				}
				break;
			
			}
			case 'Edit_pettycash':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				var len=newDataArr1.length;
				
				if(len)
				{
					document.getElementById("petty_index").value=newDataArr1[0];
					document.getElementById("date1").value=newDataArr1[1];
					document.getElementById("amount").value=newDataArr1[2];
					document.getElementById("particular").value=newDataArr1[3];
					document.getElementById("remarks").value=newDataArr1[4];
					//alert(newDataArr1[5]);
					if(newDataArr1[5]==1)
					{
						/*document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="";
						//document.getElementById("butn_appruv").style.display="";*/
						
						
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="";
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
					else if(newDataArr1[5]==2)
					{
			             document.getElementById("butn_save").style.display="none";
						 document.getElementById("butn_appruv").style.value="Approve";
						 document.getElementById("butn_appruv").style.display="";
						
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
											document.getElementById("butn_appruv").disabled=true;
											document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
											}
											else
											{
											document.getElementById('butn_appruv').disabled=false;
											document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
											}
					
					}
					else if(newDataArr1[5]==3)
					{
						/*document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.display="none";*/
						
						
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.display="none";
					    document.getElementById('butn_save').disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
						document.getElementById('butn_appruv').disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
			
						
					}
					else 
					{
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						
					}
				}
				break;
			}
			
			case 'Edit_salary':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				var len=newDataArr1.length;
			   // alert(newDataArr);
				
				if(len)
				{
					document.getElementById("paydate").value=newDataArr1[0];
					document.getElementById("empname").value=newDataArr1[1];
					document.getElementById("leave").value=newDataArr1[2];
					document.getElementById("allow").value=newDataArr1[3];
					document.getElementById("days").value=newDataArr1[4];
					document.getElementById("deduction").value=newDataArr1[5];
					document.getElementById("basicpay").value=newDataArr1[6];
					document.getElementById("salary").value=newDataArr1[7];	
					document.getElementById("month").value=newDataArr1[8];
					document.getElementById("year").value=newDataArr1[9];
					document.getElementById("sl_index").value=newDataArr1[10];
					/*document.getElementById("completedt").value=newDataArr1[11];
					document.getElementById("remarks").value=newDataArr1[12];*/
					//alert(newDataArr1[8]);
					if(newDataArr1[11]==1)
					{
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="";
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
					
						//document.getElementById("butn_appruv").style.display="";
					}
					else if(newDataArr1[11]==2)
					{
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.value="Approve";
						document.getElementById("butn_appruv").style.display="";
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
											document.getElementById("butn_appruv").disabled=true;
											document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
											}
											else
											{
											document.getElementById('butn_appruv').disabled=false;
											document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
											}
					
					}
					else if(newDataArr1[11]==3)
					{
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.display="none";
						 document.getElementById('butn_save').disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
						document.getElementById('butn_appruv').disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
						
					}
					else 
					{
						document.getElementById("butn_save").style.display="";
						document.getElementById("butn_appruv").style.display="none";
						
					}
				}
				break;
			}
			case 'Edit_correspondence':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//document.getElementById("contact_index").value="";
				var len=newDataArr1.length;
				if(len)
				{
					
					document.getElementById("corr_id").value=newDataArr1[0];
					document.getElementById("cor_date").value=newDataArr1[1];
					document.getElementById("frm_to").value=newDataArr1[2];
					document.getElementById("med").value=newDataArr1[3];
					document.getElementById("purpose").value=newDataArr1[4];
					//document.getElementById("correspondence_index").value=newDataArr1[5];
					document.getElementById("correspondence_dep_index").value=newDataArr1[5];
					//alert(newDataArr1[3]);
					
					if(newDataArr1[6]==1)
					{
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
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
					}
				else  if(newDataArr1[6]==2)
					  {
					 	document.getElementById("butn_save").value="";
						document.getElementById("butn_save").style.display="none";
					  }
                   else 
		              {
						document.getElementById("butn_save").value="Save";
						document.getElementById("butn_save").style.display="";
					  }
					
					//document.getElementById("butn_edit").value='Edit';
				}
				break;
			}
			
			//////////////////////////////////////////EDIT CHEQUE TESTING/////////////////////////////////
			case 'Edit_cheque':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//alert (newDataArr1[11]);
				//document.getElementById("contact_index").value="";
				var len=newDataArr1.length;
				if(len)
				{                       
				              
				                        document.getElementById('det').style.display="none";
										document.getElementById('edit').innerHTML="";
										document.getElementById('butn_save').style.display="none";
			                            document.getElementById('butn_update').style.display="inline";
										
				                        document.getElementById('txt_refno_index').value=newDataArr1[0];
										document.getElementById('ref_num').value=newDataArr1[1];
										document.getElementById('supplier').value=newDataArr1[2];
										 if(newDataArr1[2]){loadOrder_product_Edit(newDataArr1[2],newDataArr1[0]); }
										document.getElementById('chq_nmbr').value=newDataArr1[3];
										if(newDataArr1[3]!=0){document.getElementById('sel_type').value=1; cheque(1);}
										document.getElementById('cheque_date').value=newDataArr1[4];
										document.getElementById('ddno').value=newDataArr1[5];
										if(newDataArr1[5]!=0){document.getElementById('sel_type').value=2; cheque(2);}
										document.getElementById('dd_comm').value=newDataArr1[6];
										document.getElementById('bank').value=newDataArr1[7];
										document.getElementById('iss_date').value=newDataArr1[8];
										document.getElementById('amount').value=newDataArr1[9];
										document.getElementById('amnt_pay').value=newDataArr1[9];
										
									    document.getElementById('tot_amount').value=newDataArr1[11];
										document.getElementById('CLEARANCE').value=newDataArr1[11];
										
										//document.getElementById('txtinno').value=newDataArr1[12];
										//document.getElementById('txtinamount').value=newDataArr1[13];
										//document.getElementById('txtpayamt').value=newDataArr1[14];
									    //document.getElementById('txtremark').value=newDataArr1[15];
										
										//alert(newDataArr1[16]);
										
										
										/*if(newDataArr1[12] =='Cleared')
										{
											    
												document.getElementById('btn_approve').style.display='';
												
										}
										else
										{
												 document.getElementById('butn_save').style.display='';
												document.getElementById('butn_save').value="Update";
												document.getElementById('btn_approve').style.display='';
										}*/
			}
			break;
			}
	   default : break ;
		}
		
	}
}

</script>
