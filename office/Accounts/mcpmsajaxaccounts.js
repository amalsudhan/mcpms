<script>
var xmlHttp;
var Gstr;
var FnHere;
var type;
var newDataArr=Array();
/***********************************************************/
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
/******************************************************************************/
function ajaxpagemcpms(fn)
{
	//alert(fn);
	//alert(fn);
    var dataser=fn.split(',');
	var datas=fn.split(',');
	valid=datas[0];
	str=datas[1];
   //alert(valid);
	//document.getElementById("txtedit").value=valid;
	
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
/******************************************************************************/

function ajaxdataprocess() 
{ 
	if (xmlHttp.readyState==4)
	{
		newDataArr=xmlHttp.responseText.split('|@|');
		
		switch(FnHere)
		{
			case 'Edit_employee':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				//newDataArr2=newDataArr[2].split('|~%|~');
				document.getElementById("employee_index").value="";
				document.getElementById("butn_delete").disabled=false;
				document.getElementById('butn_delete').className = 'button1m';
				
						document.getElementById("qualif1").value="";
					    document.getElementById("univer1").value="";
						document.getElementById("com_date1").value="";
						document.getElementById("insti_name1").value="";
						document.getElementById("mark1").value="";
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
					
					document.getElementById("gender").value=newDataArr1[11];
					document.getElementById("blood").value=newDataArr1[12];
					document.getElementById("date_ret").value=newDataArr1[13];
					document.getElementById("aadhar").value=newDataArr1[14];
					
					//alert(newDataArr1[10]);
					if(newDataArr1[10]==1)
					{
						document.getElementById("butn_save").value="Update";
						//document.getElementById("butn_appruv").style.display="";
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
										/*if(document.getElementById("hidaprvval").value==0)
										{
											
											document.getElementById("butn_appruv").disabled=true;
											document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
										}
										else
										{
											document.getElementById("butn_appruv").disabled=false;
											document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
										}*/
					}
					else if(newDataArr1[10]==2)
					{
						//document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_save").value="Update";
						//document.getElementById("butn_appruv").style.value="Approve";
						//document.getElementById("butn_appruv").style.display="";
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
											
											
											/*if(document.getElementById("hidaprvval").value==0)
											{
											document.getElementById("butn_appruv").disabled=true;
											document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
											}
											else
											{
											document.getElementById('butn_appruv').disabled=false;
											document.getElementById("butn_appruv").style.backgroundColor="#dfbf9f";
											}*/
					}
					/*else if(newDataArr1[10]==3)
					{
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_appruv").style.display="none";
					    document.getElementById('butn_save').disabled=true;
						document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
						document.getElementById('butn_appruv').disabled=true;
						document.getElementById("butn_appruv").style.backgroundColor="#EAEAEA";
			
					}*/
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
					document.getElementById("gender").value=newDataArr1[7];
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
						/*document.getElementById("butn_save").value="";
						document.getElementById("butn_save").style.display="none";*/
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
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
					document.getElementById("credit_amount").value=newDataArr1[3];
					document.getElementById("rems").value=newDataArr1[4];
                    document.getElementById("refno_indx").value=newDataArr1[5];
					document.getElementById("invoiceno").value=newDataArr1[7];
					document.getElementById("invoice_amount").value=newDataArr1[8];
					if(newDataArr1[6])
					{
						document.getElementById("butn_save").value="Update";
						
					}
					/*if(newDataArr1[6]==1)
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
						
					}*/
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
					document.getElementById("invoiceno").value=newDataArr1[7];
					document.getElementById("invoice_amount").value=newDataArr1[8];
					if(newDataArr1[6])
					{
						document.getElementById("butn_save").value="Update";
						
					}
                   
					/*if(newDataArr1[6]==1)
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
						
					}*/
				}
				break;
			
			}
			case 'Edit_pettycash':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				var len=newDataArr1.length;
				//alert(newDataArr1);
				if(len)
				{
					
					document.getElementById("date1").value=newDataArr1[0];
					document.getElementById("petty_index").value=newDataArr1[3];
					
					if(newDataArr1[1]==1)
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
					else if(newDataArr1[1]==2)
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
					else if(newDataArr1[1]==3)
					{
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
					//alert(newDataArr1[2]);
					newDataArro=newDataArr1[2].split('|*%|*'); 
					//alert(newDataArro);
					var lenn=newDataArro.length;
					//alert(lenn);
					var count=document.getElementById("q_num").value;
			        //alert (count);
					var t_cnt=count.split('~');
				    var cnt=t_cnt.length;
					for(var j=2;j<=cnt;j++)
					{
						document.getElementById('added'+j).style.display="none";
						document.getElementById("particular1").value="";
					    document.getElementById("amount1").value="";
						document.getElementById("remarks1").value="";
						document.getElementById("index1").value="";
						document.getElementById("txt_net_amt").value="";
					}
				    if(lenn)
				    {
					  lenn=lenn-1;
					  var k=1;
					  var vlaid="";
			          for(var i=0;i<lenn;i++)
					  {
							
						var q_details=newDataArro[i].split('|*%|~');
						//alert(q_details);
					     //alert(k);
						if(k==1)
						{
							document.getElementById("particular1").value=q_details[0];
					        document.getElementById("amount1").value=q_details[1];
						    document.getElementById("remarks1").value=q_details[2];
							document.getElementById("index1").value=q_details[3];
							document.getElementById("txt_net_amt").value=q_details[4];
						}
						else
						{
								//alert(k);
							document.getElementById('added'+k).style.display="";
							document.getElementById("particular"+k).value=q_details[0];
					        document.getElementById("amount"+k).value=q_details[1];
						    document.getElementById("remarks"+k).value=q_details[2];
							document.getElementById("index"+k).value=q_details[3];
							document.getElementById("txt_net_amt").value=q_details[4];
							vlaid=vlaid+'~'+k;
						}
						k++;
					}
				    document.getElementById("q_num").value=vlaid;
				}
				}
				break;
			}
			
			case 'Edit_salary':
			{
				newDataArr1=newDataArr[1].split('|~%|~');
				var len=newDataArr1.length;
			    //alert(newDataArr1);
				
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
					document.getElementById("pf").value=newDataArr1[12];
					document.getElementById("esi").value=newDataArr1[13];
					document.getElementById("advance").value=newDataArr1[14];
					document.getElementById("overtime").value=newDataArr1[15];
					document.getElementById("other").value=newDataArr1[16];
					document.getElementById("blood").value=newDataArr1[17];
					document.getElementById("gender").value=newDataArr1[18];
					document.getElementById("sl_index").value=newDataArr1[10];
					//document.getElementById("remarks").value=newDataArr1[12];
					
					//alert(newDataArr1[11]);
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
					document.getElementById("txttype").value=newDataArr1[7];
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
					 	/*document.getElementById("butn_save").value="";
						document.getElementById("butn_save").style.display="none";*/
						document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="";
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
				newDataArr1=newDataArr[1].split('|*%|~');
				
				
				//document.getElementById("contact_index").value="";
				var len=newDataArr1.length;
				/*if(len)
				{              var inid=document.getElementById("txtedit").value;   
				                //alert(inid);
				                if(inid)
								{
								         var table=document.getElementById('mytable2');
										  var rowCount=table.rows.length;
                                          for (var i = rowCount - 1; i >0; i--)
										  {
                                            table.deleteRow(i);
                                          }
								}
				                        document.getElementById('grid').style.display="none";
										document.getElementById('butn_save').style.display="none";
			                         //   document.getElementById('butn_update').style.display="inline";
										
				                        document.getElementById('txt_refno_index').value=newDataArr1[0];
										document.getElementById('ref_num').value=newDataArr1[1];
										document.getElementById('supplier').value=newDataArr1[2];
										if(newDataArr1[2]){loadOrder_product_Edit(newDataArr1[2],newDataArr1[0]); }
										 
										document.getElementById('bank').value=newDataArr1[7];
										document.getElementById('iss_date').value=newDataArr1[8];
										document.getElementById('amount').value=newDataArr1[9];
										document.getElementById('amnt_pay').value=newDataArr1[9];
									   
										document.getElementById('CLEARANCE').value=newDataArr1[11];
										
										 
										document.getElementById('chq_nmbr').value=newDataArr1[3];
										if(newDataArr1[3]!=0){document.getElementById('sel_type').value=1;cheque(1);}
										document.getElementById('cheque_date').value=newDataArr1[4];
										document.getElementById('ddno').value=newDataArr1[5];
										if(newDataArr1[5]!=0){document.getElementById('sel_type').value=2;cheque(2);}
										//alert(newDataArr1[12]);
										document.getElementById('dd_comm').value=newDataArr1[6];
										document.getElementById('txtinno').value=newDataArr1[12]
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
			//}
					if(len)
					{
					
									 	document.getElementById('txt_refno_index').value=newDataArr1[0];
										document.getElementById('ref_num').value=newDataArr1[1];
										document.getElementById('supplier').value=newDataArr1[2];
										if(newDataArr1[2]){loadOrder_product_Edit(newDataArr1[2],newDataArr1[0]); }
										 
										document.getElementById('bank').value=newDataArr1[7];
										document.getElementById('iss_date').value=newDataArr1[8];
										document.getElementById('amount').value=newDataArr1[9];
										document.getElementById('amnt_pay').value=newDataArr1[9];
									   
										document.getElementById('CLEARANCE').value=newDataArr1[11];
										
										 
										document.getElementById('chq_nmbr').value=newDataArr1[3];
										if(newDataArr1[3]!=0){document.getElementById('sel_type').value=1;cheque(1);}
										document.getElementById('cheque_date').value=newDataArr1[4];
										document.getElementById('ddno').value=newDataArr1[5];
										if(newDataArr1[5]!=0){document.getElementById('sel_type').value=2;cheque(2);}
										//alert(newDataArr1[12]);
										document.getElementById('dd_comm').value=newDataArr1[6];
										document.getElementById('txtinno').value=newDataArr1[12]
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
									
									if(document.getElementById("hiddel").value==0)
										{
											
											document.getElementById("butn_del").disabled=true;
											document.getElementById("butn_del").style.backgroundColor="#EAEAEA";
										}
										else
										{
											document.getElementById("butn_del").disabled=false;
											document.getElementById("butn_del").style.backgroundColor="#dfbf9f";
										}
					}
					//newDataArr2=newDataArr[2].split('|*%|*');  
					
					newDataArr12=newDataArr[2].split('|*%|*'); 
					var count=document.getElementById("product_num_val_ref").value;
			     	// alert (count);
					var t_cnt=count.split('~');
				    var cnt=t_cnt.length;
					for(var j=2;j<=cnt;j++)
					{
						document.getElementById('added'+j).style.display="none";
						document.getElementById("txt_inv1").value="";
						document.getElementById("txt_inv_date1").value="";
						document.getElementById("txt_rec_date1").value="";
						document.getElementById("txt_inv_amnt1").value="";
						document.getElementById("txt_deduct1").value="";
						document.getElementById("txt_paid_amnt1").value="";
						document.getElementById("txt_pay_amnt1").value="";
						document.getElementById("txt_remark1").value="";
						document.getElementById("txt_bal_amnt1").value="";
						document.getElementById("txt_bal_amnt_new1").value="";
						//document.getElementById("txt_product_code1").value=1;
					}
					var len_lo=newDataArr12.length; 
					len_lo=len_lo-1;
					//alert(len_lo);
					var k=1;
					var vlaid="";
					var vlaid1="";
					for(var i=0;i<len_lo;i++)
					{
					
					var product_ds=newDataArr12[i].split('|*%|~');
					if(k==1)
					{
							
					document.getElementById("txt_inv1").value=product_ds[0];
					document.getElementById("txt_inv_date1").value=product_ds[1];
					document.getElementById("txt_rec_date1").value=product_ds[2];
					document.getElementById("txt_inv_amnt1").value=product_ds[3];
					document.getElementById("txt_deduct1").value=product_ds[6];
					document.getElementById("txt_paid_amnt1").value=product_ds[4];
					document.getElementById("txt_pay_amnt1").value=product_ds[8];
					document.getElementById("txt_remark1").value=product_ds[5];
					document.getElementById("txt_bal_amnt1").value=product_ds[7];
					document.getElementById("txt_bal_amnt_new1").value=product_ds[7];
					document.getElementById("txt_product_code1").value=1;
					vlaid1=k;
					document.getElementById("txt_pay_amnt1").disabled=true;
					document.getElementById("txt_deduct1").disabled=true;
					document.getElementById("mydel1").style.display='none'
						}
						else
						{
					document.getElementById('added'+k).style.display="";
					document.getElementById("txt_inv"+k).value=product_ds[0];
					document.getElementById("txt_inv_date"+k).value=product_ds[1];
					document.getElementById("txt_rec_date"+k).value=product_ds[2];
					document.getElementById("txt_inv_amnt"+k).value=product_ds[3];
					document.getElementById("txt_deduct"+k).value=product_ds[6];
					document.getElementById("txt_paid_amnt"+k).value=product_ds[4];
					document.getElementById("txt_pay_amnt"+k).value=product_ds[8];
					document.getElementById("txt_bal_amnt"+k).value=product_ds[7];
					document.getElementById("txt_bal_amnt_new"+k).value=product_ds[7];
					document.getElementById("txt_bal_amnt"+k).value=document.getElementById("txt_bal_amnt_new"+k).value;
					document.getElementById("txt_remark"+k).value=product_ds[5];
					document.getElementById("txt_product_code"+k).value=k;
					vlaid=vlaid+'~'+k;
					vlaid1=vlaid1+'~'+k;
					
					document.getElementById("txt_pay_amnt"+k).disabled=true;
					document.getElementById("txt_deduct"+k).disabled=true;
					document.getElementById("mydel"+k).style.display='none'
						}
						k++;
					}
					    document.getElementById("product_num_val_ref").value=vlaid1;
				
			break;
			}
	   default : break ;
		}
		
	}
}
</script>
