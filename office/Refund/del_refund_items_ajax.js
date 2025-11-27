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
		var url="del_refund_items_ajax.php";
		switch(condition)
		{
				case "Load_Refund_Items" :
				{
						id = index;
						//alert(id);
						break;
				}
				case "LoadRefundDate" :
				{
							//alert(condition);
						if(document.getElementById('txt_refund_del_no').value !='')
						{
								if(document.getElementById('txt_refund_no').value.trim() )
								{
											id=document.getElementById('txt_refund_no').value.trim();
								}
								else
								{
											alert("Please Enter Refund No");
											document.getElementById('txt_billno').focus();
											return false;
								}
								
						}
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
						array_len=newDataArr.length;
						//
						switch(chk_case)
						{
								case "Load_Refund_Items" :
								{/*
											
											prod_num= document.getElementById("product_num").value.split('~') ;
											prod_num[0] = 1;
											for (j=1;j<prod_num.length;j++)
											{
													
													document.getElementById('added'+prod_num[j]).style.display = 'none';
											}
											document.getElementById("product_num").value = "";
											document.frm.reset();
											document.getElementById('txt_refund_no').value = newDataArr[1][1];
											document.getElementById('txt_date').value = newDataArr[1][2];
											document.getElementById('cmb_counter').value = newDataArr[1][3];
											document.getElementById('txt_billno').disabled = false;
											document.getElementById('txt_billno').value = newDataArr[1][4];
											document.getElementById('txt_bill_date').value = newDataArr[1][5];
											document.getElementById('txt_deduct').value = newDataArr[1][6];
											document.getElementById('txt_bill_amt').value = newDataArr[1][7];
											document.getElementById('txt_refund_amt').value = newDataArr[1][8];
											document.getElementById('txt_remarks').value = newDataArr[1][9];
											
											
											for(i=2,j=1; i<array_len; i++,j++)
											{
														if( j>=2)
														{
																document.getElementById('added'+j).style.display = '';
																document.getElementById("product_num").value += '~'+j;
														}
														document.getElementById('txt_product_code'+j).value = newDataArr[i][0];
														document.getElementById('txt_product'+j).value = newDataArr[i][1];
														document.getElementById('txt_type'+j).value = newDataArr[i][2];
														document.getElementById('txt_mfg'+j).value = newDataArr[i][3];
														document.getElementById('txt_batch'+j).value = newDataArr[i][4];
														document.getElementById('txt_expiry'+j).value = newDataArr[i][5];
														document.getElementById('txt_mrp'+j).value = newDataArr[i][6];
														document.getElementById('txt_rate'+j).value = newDataArr[i][7];
														document.getElementById('txt_qty'+j).value = newDataArr[i][8];
														document.getElementById('txt_returned'+j).value = newDataArr[i][9];
														document.getElementById('txt_gst'+j).value = newDataArr[i][10]; 
														document.getElementById('txt_cess'+j).value = newDataArr[i][11]; 
														document.getElementById('txt_amount'+j).value = ( newDataArr[i][7]*newDataArr[i][9]).toFixed(2);
														
														if(newDataArr[i][10]>0)
														{
														tot_gst_each=parseFloat(newDataArr[i][7])+parseFloat((newDataArr[i][7]) * newDataArr[i][10]/100);
														//alert(tot_gst_each);
														}
														else
														{
														tot_gst_each=newDataArr[i][7];
														}
														tot1=(tot_gst_each*newDataArr[i][9]);
														//alert(tot1);
														tot1=tot1.toFixed(2);
														tot_withgst_cess=parseFloat(tot1)+parseFloat(newDataArr[i][11]);
														document.getElementById('txt_with_gst_amount'+j).value =tot_withgst_cess.toFixed(2);
														
											}
											toTotalReturned();
											document.getElementById('butn_save').disabled =true;
											document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
											//for(i =0; i< dep_arr
											break;*/
								}
								case "LoadRefundDate" :
								{
										//alert(newDataArr);
										//alert(newDataArr[1][0]);
										//alert(newDataArr[1][11]);
										prod_num= document.getElementById("product_num").value.split('~') ;
										prod_num[0] = 1;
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
												document.getElementById('txt_gst'+prod_num[j]).value = "";
												document.getElementById('txt_returned'+prod_num[j]).value = "";
												document.getElementById('txt_amount'+prod_num[j]).value = "";
										}
										document.getElementById("product_num").value ="";
										document.getElementById('txt_bill_amt').value ="";
										document.getElementById('txt_tot_returned').value ="";
										document.getElementById('txt_ded_amt').value ="";
										document.getElementById('txt_net_amt').value ="";
										document.getElementById('txt_refund_amt').value ="";
										
										if(newDataArr[1][0].trim() == "EMPTY")
										{
												alert('Please Enter a Valid Refund NO.');
												document.getElementById('txt_billno').value = "";
												document.getElementById('txt_bill_date').value = "";
												document.getElementById('txt_refund_date').value ='';
												document.getElementById('billno_index').value ='';
												document.getElementById('txt_billno').focus();
												document.getElementById('txt_deduct').value ='';
												document.getElementById('butn_save').disabled =true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												break;
										}
										else if(newDataArr[1][11]>100)
										{
											 	alert('The Cancelation Time Is Exceed');
												document.getElementById('txt_billno').value = "";
												document.getElementById('txt_bill_date').value = "";
												document.getElementById('txt_refund_date').value ='';
												document.getElementById('billno_index').value ='';
												document.getElementById('txt_billno').focus();
												document.getElementById('txt_deduct').value ='';
												document.getElementById('butn_save').disabled =true;
												document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
												break;
										}
										else
										{
										
											prod_num= document.getElementById("product_num").value.split('~') ;
											prod_num[0] = 1;
											for (j=1;j<prod_num.length;j++)
											{
													document.getElementById('added'+prod_num[j]).style.display = 'none';
											}
											document.getElementById("product_num").value = "";
											document.frm.reset();
											document.getElementById('txt_refund_no').value = newDataArr[1][1];
											document.getElementById('txt_refund_date').value = newDataArr[1][2];
											//document.getElementById('txt_billno').disabled = false;
											document.getElementById('txt_billno').value = newDataArr[1][4];
											document.getElementById('txt_bill_date').value = newDataArr[1][5];
											document.getElementById('txt_deduct').value = newDataArr[1][6];
											document.getElementById('txt_bill_amt').value = newDataArr[1][7];
											document.getElementById('txt_refund_amt').value = newDataArr[1][8];
											document.getElementById('txt_remarks').value = newDataArr[1][9];
											document.getElementById('billno_index').value = newDataArr[1][10];
											document.getElementById('txt_counter_id').value = newDataArr[1][12];
											
											for(i=2,j=1; i<array_len; i++,j++)
											{
														if( j>=2)
														{
																document.getElementById('added'+j).style.display = '';
																document.getElementById("product_num").value += '~'+j;
														}
														document.getElementById('txt_product_code'+j).value = newDataArr[i][0];
														document.getElementById('txt_product'+j).value = newDataArr[i][1];
														document.getElementById('txt_type'+j).value = newDataArr[i][2];
														document.getElementById('txt_mfg'+j).value = newDataArr[i][3];
														document.getElementById('txt_batch'+j).value = newDataArr[i][4];
														document.getElementById('txt_expiry'+j).value = newDataArr[i][5];
														document.getElementById('txt_mrp'+j).value = newDataArr[i][6];
														document.getElementById('txt_rate'+j).value = newDataArr[i][7];
														document.getElementById('txt_qty'+j).value = newDataArr[i][8];
														document.getElementById('txt_returned'+j).value = newDataArr[i][9];
														document.getElementById('txt_gst'+j).value = newDataArr[i][10]; 
														document.getElementById('txt_cess'+j).value = newDataArr[i][11]; 
														document.getElementById('txt_amount'+j).value = ( newDataArr[i][7]*newDataArr[i][9]).toFixed(2);
														
														if(newDataArr[i][10]>0)
														{
														tot_gst_each=parseFloat(newDataArr[i][7])+parseFloat((newDataArr[i][7]) * newDataArr[i][10]/100);
														//alert(tot_gst_each);
														}
														else
														{
														tot_gst_each=newDataArr[i][7];
														}
														tot1=(tot_gst_each*newDataArr[i][9]);
														//alert(tot1);
														tot1=tot1.toFixed(2);
														tot_withgst_cess=parseFloat(tot1)+parseFloat(newDataArr[i][11]);
														document.getElementById('txt_with_gst_amount'+j).value =tot_withgst_cess.toFixed(2);
														
											}
											toTotalReturned();
											
											//document.getElementById('butn_save').disabled =true;
											//document.getElementById("butn_save").style.backgroundColor="#EAEAEA";
										}
										break;
								}
								default : break ;
								return;
						}
				}
		}
}

</script>
