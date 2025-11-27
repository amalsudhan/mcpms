<script>
var xmlHttp;
var newDataArr=Array();
var id = 0;
var extra = '';
var condition = '';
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
function load_details(condition,index)
{
		//alert(condition);
		var url="remark_edit_ajax.php";
		switch(condition)
		{
				case "Load_Refund_Items" :
				{
						//id = index;
						//alert(id);
						break;
				}
				case "LoadBillDate" :
				{
								//alert(condition);
						//if(document.getElementById('cmb_counter').value !=0 )
						//{
								if(document.getElementById('txt_billno').value.trim() )
								{
									 var bill_no=document.getElementById('txt_billno').value;
									 //alert(bill_no);
									  var id =bill_no;
									 //alert("bill_number====="+id);
											/*id=document.getElementById('cmb_counter').options[document.getElementById('cmb_counter').selectedIndex].text;
											id +='/'+ document.getElementById('txt_billno').value.trim();
											extra = document.getElementById('cmb_counter').value;*/
								}
								else
								{
											alert("Please Enter a Invoice No");
											document.getElementById('txt_billno').focus();
											return false;
								}
								
						//}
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
				//alert (newDataArr);
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						//alert(chk_case)
						array_len=newDataArr.length;
						//alert(array_len)
						//
						switch(chk_case)
						{
								
								case "LoadBillDate" :
								{
										//alert(newDataArr);
										
										
										//document.getElementById('txt_bill_date').value="";
										//document.getElementById('reason').value="";
										//document.getElementById('txt_bill_date').value=newDataArr[1][1];										
										//document.getElementById('reason').value=newDataArr[1][1];
										
										
										if(newDataArr[1][0].trim() == "EMPTY")
										{
												alert('Please Enter a Valid Invoice Number');
												document.getElementById('txt_billno').value="";
												document.getElementById('reason').value="";
												document.getElementById('invoice_index').value="";
												document.getElementById('txt_billno').focus();
										}
										else
										{
											//alert(newDataArr[1][0]);
										 // alert(newDataArr[1][1]);
										   // alert(newDataArr[1][2]);
												document.getElementById('txt_billno').value =  newDataArr[1][0];
												document.getElementById('reason').value =  newDataArr[1][1];
												document.getElementById('invoice_index').value =  newDataArr[1][2];
										}
										/*prod_num= document.getElementById("product_num").value.split('~') ;
										prod_num[0] = 1;
										//alert(prod_num.length);
										for (j=0; j<prod_num.length; j++)
										{
												if(j>=1)
												document.getElementById('added'+prod_num[j]).style.display = 'none';
												
												document.getElementById('txt_product_code'+prod_num[j]).value = "";
												document.getElementById('txt_product'+prod_num[j]).value = "";
												document.getElementById('txt_type'+prod_num[j]).value = "";
												document.getElementById('txt_mfg'+prod_num[j]).value = "";
												document.getElementById('txt_batch'+prod_num[j]).value = "";
												document.getElementById('txt_expiry'+prod_num[j]).value = "";
												document.getElementById('txt_mrp'+prod_num[j]).value = "";
												document.getElementById('txt_rate'+prod_num[j]).value = "";
												document.getElementById('txt_qty'+prod_num[j]).value = "";
												//document.getElementById('txt_returned'+prod_num[j]).value = "";
												document.getElementById('txt_amount'+prod_num[j]).value = "";
										}
																				
										if(newDataArr[1][0].trim() == "EMPTY")
										{
												alert('Please Enter a Valid Bill No0000.');
												document.getElementById('txt_billno').value = "";
												document.getElementById('txt_bill_date').value = "";
												document.getElementById('txt_billno').focus();
												break;
										}
										
										else
										{
											//	alert(newDataArr[1][0]);
												refund_stat = 0;//////////if stat is '1' reefund is possible
												document.getElementById('txt_bill_date').value =  newDataArr[1][0];
												document.getElementById('txt_patient').value =  newDataArr[1][11];
												document.getElementById('txt_doctor').value =  newDataArr[1][12];
												document.getElementById('txt_user').value =  newDataArr[1][13];
												document.getElementById('txt_net_amount').value =  newDataArr[1][14];
												for( i= 1; i<array_len;i++)
												{
														if( i>=2)
														{
																document.getElementById('added'+i).style.display = '';
																document.getElementById("product_num").value += '~'+i;
														}
														document.getElementById('txt_product_code'+i).value = newDataArr[i][1];
														document.getElementById('txt_product'+i).value = newDataArr[i][2];
														document.getElementById('txt_type'+i).value = newDataArr[i][3];
														document.getElementById('txt_mfg'+i).value = newDataArr[i][4];
														document.getElementById('txt_batch'+i).value = newDataArr[i][5];
														document.getElementById('txt_expiry'+i).value = newDataArr[i][6];
														document.getElementById('txt_mrp'+i).value = newDataArr[i][7];
														document.getElementById('txt_rate'+i).value = newDataArr[i][8];
														document.getElementById('txt_qty'+i).value = newDataArr[i][9];
														//document.getElementById('txt_returned'+i).value = 0;
														document.getElementById('txt_amount'+i).value = newDataArr[i][10];
														//if(newDataArr[i][9] >=1)
														//refund_stat = 1;
														
												}
												
										}
										break;
								*/}
								default : break ;
								return;
						}
				}
		}
}

</script>
