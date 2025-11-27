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
function daily_exp_load(condition,data)
{
		
		//alert(data);
		//alert(condition);
		var url="daily_expense_ajax.php";
		switch(condition)
		{
				case "LoadDailyExpense" :
				{
						//alert(data);
						id = data;
						break;
						
						
				}
				case "Edit_collection" :
				{
						//alert(data);
						id = data;
						break;
				
				}
				case "Edit_receipt" :
				{
						//alert(data);
						id = data;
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
		xmlHttp.onreadystatechange=return_details;
		xmlHttp.open("GET",url,true);
		xmlHttp.send(null);
}

function return_details()
{
		if (xmlHttp.readyState==4)
		{  
					newDataArr=xmlHttp.responseText;
				    newDataArr= JSON.parse(newDataArr);
				//alert(newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						
					//alert(newDataArr);
						switch(chk_case)
						{
								case "LoadDailyExpense" :
								{
										var btn_save = document.getElementById('butn_save');
										//var btn_approve = document.getElementById('btn_approve');
										var btn_print = document.getElementById('btn_print');
										
										document.frm.reset();
										document.getElementById("txt_expense_index").value = newDataArr[1][0];
										document.getElementById("cmb_ledger").value = newDataArr[1][1];
										document.getElementById("txt_date").value = newDataArr[1][2];
										//alert(newDataArr[1][2]);
									    document.getElementById("prevdate").value = newDataArr[1][2];

										/*var today = new Date();
										var dd = today.getDate();
										var mm = today.getMonth()+1; //January is 0!
										var yyyy = today.getFullYear();
										
										if(dd<10) {
											dd='0'+dd
										} 
										
										if(mm<10) {
											mm='0'+mm
										} 
										
										today = dd+'/'+mm+'/'+yyyy;*/
										//alert(today);
										
										document.getElementById("txt_amount").value = newDataArr[1][3];
										document.getElementById("cmb_take_person").value = newDataArr[1][4];
										document.getElementById("txt_remarks").value = newDataArr[1][5];
										document.getElementById("txt_ref_no").value = newDataArr[1][6];
										//alert(newDataArr[1][7]);
										if(newDataArr[1][7] == "P")
										{   
										
										        btn_save.value = "Update";
												btn_save.style.display ="";
												btn_print.style.display ="";
												if(document.getElementById("updateval").value==0)
										       {
													btn_save.disabled=true;
													btn_save.style.backgroundColor="#EAEAEA";
										       }
												else
												{
													btn_save.disabled=false;
													btn_save.style.backgroundColor="#dfbf9f";
												}
										}
										else if(newDataArr[1][7] == "C")
										{
											    btn_save.style.display = "none";
												//btn_save.value = "Update";
												btn_print.style.display = "";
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
											
										}
												
										else 
										{
												btn_save.style.display = "none";
												btn_print.style.display = "";
										}
										break;
								}
								
							case "Edit_collection" :
								{
										//var btn_save = document.getElementById('butn_save');
										//var btn_approve = document.getElementById('btn_approve');
										//var btn_print = document.getElementById('btn_print');
										//alert(newDataArr[1][5]);
										//alert(newDataArr[1][6]);
										document.frm.reset();
										document.getElementById("txt_collection_index").value = newDataArr[1][0];
										document.getElementById("txt_date").value = newDataArr[1][1];
										document.getElementById("cmbo_shift").value = newDataArr[1][2];
										document.getElementById("counter").value = newDataArr[1][3];
										document.getElementById("txt_amount").value = newDataArr[1][4];
										document.getElementById("txt_refund").value = newDataArr[1][6];
										document.getElementById("txt_amount_new").value = newDataArr[1][7];
										
									
					if(newDataArr[1][5]==1)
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
						//document.getElementById("btn_print").style.display = "";
					}
				else  if(newDataArr[1][5]==2)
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
												document.getElementById('butn_save').disabled=false;
												document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
											}
					
						//document.getElementById("btn_print").style.display = "";
					}
         else 
		 {
						document.getElementById("butn_save").value="Save";
						document.getElementById("butn_save").style.display="";
		 }
		 
					break;
								}
								
								case "Edit_receipt" :
								{
										var btn_save = document.getElementById('butn_save');
										//var btn_approve = document.getElementById('btn_approve');
										//var btn_print = document.getElementById('btn_print');
										//alert(newDataArr);
										document.frm.reset();
										document.getElementById("txt_receipt_index").value = newDataArr[1][0];
										document.getElementById("cmb_type").value = newDataArr[1][1];
										document.getElementById("txt_date").value = newDataArr[1][2];
										document.getElementById("prevdate").value = newDataArr[1][2];
										document.getElementById("part_txt").value = newDataArr[1][3];
										document.getElementById("ref_no").value = newDataArr[1][4];
										document.getElementById("txt_amount").value = newDataArr[1][5];
										document.getElementById("remark_txt").value = newDataArr[1][6];
										document.getElementById("cmb_chk_type").value = newDataArr[1][7];
										if(newDataArr[1][1]=='Cash')
										{
											document.getElementById("cmb_chk_type").disabled=true;
											document.getElementById("sel_scheme").disabled=true;
										}
										else
										{
											document.getElementById("cmb_chk_type").disabled=false;
											document.getElementById("sel_scheme").disabled=false;
										    document.getElementById("cmb_chk_type").value = newDataArr[1][7];
											 document.getElementById("sel_scheme").value = newDataArr[1][8];
										}
										//alert(newDataArr[1][7]);//if(newDataArr[1][7]=='Pending')
										if(newDataArr[1][7])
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
											//document.getElementById("butn_save").value="Update";
											//document.getElementById("butn_save").style.display="";
											//document.getElementById("btn_print").style.display = "";
										}
										
									/*(else  if(newDataArr[1][7]=='Cleared')
					              {
									document.getElementById("butn_save").value="Update";
									document.getElementById("butn_save").style.display="";*/
									
									/*alert(document.getElementById("updateval").value);
									
									if(document.getElementById("updateval").value==0)
									{
									document.getElementById("butn_save").disabled=true;
									document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
									}
									else
									{
									document.getElementById("butn_save").value="Updateddd";
									document.getElementById("butn_save").style.display="";
									
									//document.getElementById("butn_save").style.backgroundColor="#dfbf9f";
									}*/
									
									//document.getElementById("btn_print").style.display = "";
					/*}
         else 
		 {
						document.getElementById("butn_save").value="Savedd";
						document.getElementById("butn_save").style.display="";
		 }*/
		 
					break;
								}
								
								default : break ;
						}
				}
		}
}
</script>
