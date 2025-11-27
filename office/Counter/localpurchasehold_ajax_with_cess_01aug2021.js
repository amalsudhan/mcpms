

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
	if(dataser[1]=='Edit_local_purchase_sale')
	{
		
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
			document.getElementById('txt_cess'+k).value='';
			
						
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
	
	var url="../Counter/localpurchasehold_ajax.php";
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
			
			case 'Edit_local_purchase_sale':
			{
				 //alert(newDataArr[3]);
				document.getElementById('product_num').value="";
				
				newDataArr1=newDataArr[1].split('|~%|~');
				//document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				document.getElementById("bill_index").value =newDataArr1[0];
				document.getElementById("txt_bill_no").value =newDataArr1[1];
				document.getElementById("txt_bill_date").value =newDataArr1[2];
				document.getElementById("txt_patient").value =newDataArr1[3];
				document.getElementById("txt_doctor").value =newDataArr1[4];
				document.getElementById("txt_net_amt").value =newDataArr1[5];
				//document.getElementById("tot_amt").value =newDataArr1[14];
				document.getElementById("txt_ip_num").value =newDataArr1[6];
				document.getElementById("sel_type").value =newDataArr1[7];
				document.getElementById("sel_scheme").value =newDataArr1[8];
				document.getElementById("txt_cess_tot").value =newDataArr1[16];
				if(newDataArr1[8]==31)
				{
				document.getElementById("schmid").style.display ="block";
				document.getElementById("schmreason").value =newDataArr1[13];
				}
				document.getElementById("txt_card_num").value =newDataArr1[9];
				document.getElementById("pay_type").value =newDataArr1[10];
				document.getElementById("deduct").value =newDataArr1[11];
				document.getElementById("remarks").value =newDataArr1[12];
								
				if(len)
				{
					newDataArr12=newDataArr[2].split('|*%|*'); 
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
							//alert(product_ds[7]);
							
							document.getElementById('txt_product1').value=product_ds[0];
							document.getElementById('txt_product_code1').value=product_ds[1];
							document.getElementById('txt_type1').value=product_ds[2];
							document.getElementById('txt_mfg1').value=product_ds[3];
							document.getElementById('txt_batch1').value=product_ds[4];
							document.getElementById('txt_rack1').value=product_ds[5];
							document.getElementById('txt_expiry1').value=product_ds[6];
							document.getElementById('txt_mrp1').value=product_ds[7];
							document.getElementById('txt_rate1').value=product_ds[8];
							document.getElementById('txt_gst1').value=product_ds[13];
							
							document.getElementById('txt_cgst1').value=product_ds[16];
							document.getElementById('txt_sgst1').value=product_ds[17];
							document.getElementById('txt_igst1').value=product_ds[18];
							document.getElementById('txt_ugst1').value=product_ds[19];
							document.getElementById('txt_cess1').value=product_ds[20];
							
							document.getElementById('txt_qty1').value=product_ds[10];
							if(product_ds[10])
							total_amtnew(1);
							document.getElementById('txt_amount1').value=product_ds[11];
							document.getElementById('txt_avail1').value=product_ds[9];
							document.getElementById('txt_index1').value=product_ds[12];
							}
						else
						{
							document.getElementById('added'+k).style.display="";
							document.getElementById('txt_product'+k).value=product_ds[0];
							document.getElementById('txt_product_code'+k).value=product_ds[1];
							document.getElementById('txt_type'+k).value=product_ds[2];
							document.getElementById('txt_mfg'+k).value=product_ds[3];
							document.getElementById('txt_batch'+k).value=product_ds[4];
							document.getElementById('txt_rack'+k).value=product_ds[5];
							document.getElementById('txt_expiry'+k).value=product_ds[6];
							document.getElementById('txt_mrp'+k).value=product_ds[7];
							document.getElementById('txt_rate'+k).value=product_ds[8];
							document.getElementById('txt_qty'+k).value=product_ds[10];
							document.getElementById('txt_gst'+k).value=product_ds[13];
							
							document.getElementById('txt_cgst'+k).value=product_ds[16];
							document.getElementById('txt_sgst'+k).value=product_ds[17];
							document.getElementById('txt_igst'+k).value=product_ds[18];
							document.getElementById('txt_ugst'+k).value=product_ds[19];
							document.getElementById('txt_cess'+k).value=product_ds[20];

							if(product_ds[10])
							total_amtnew(k);
							document.getElementById('txt_amount'+k).value=product_ds[11];
							document.getElementById('txt_avail'+k).value=product_ds[9];
							document.getElementById('txt_index'+k).value=product_ds[12]; 
							
							vlaid=vlaid+'~'+k;
						}
						document.getElementById("tot_amt").value =newDataArr1[15];
						document.getElementById("tot_amt_gst").value =newDataArr1[14];
						k++;
					}
					
					document.getElementById('product_num').value=vlaid;
				}
				if(newDataArr[3]==2 || newDataArr[3]==0 )
				{
					document.getElementById('btn_hold').disabled=true;
					//document.getElementById("btn_save").style.backgroundColor="#EAEAEA";
					//document.getElementById('btn_save').style.backgroundcolor="#CCCCCC";
					document.getElementById('btn_save').disabled=true;
				}
				else if(newDataArr[3]==1)
				{
					document.getElementById("txt_bill_date").value =newDataArr[4];
					document.getElementById('btn_hold').disabled=true;
					document.getElementById('btn_save').disabled=false;
				}
				
				break;
			}
			
			default : break ;
		}
		
	}
}

</script>
