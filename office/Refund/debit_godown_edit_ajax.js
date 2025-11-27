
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


function ajaxpagemcpms_debit(fn)
{
   
	    var datas=fn.split(',');
		valid=datas[0];
		str=datas[1];
	
		//alert(">>"+str);
	xmlHttp=GetXmlHttpObject();
	FnHere=str;
	Gstr=valid;
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	
	var url="debit_godown_edit_ajax.php";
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
			case 'Edit_debit_note':
			{
			newDataArr1=newDataArr[1].split('|~%|~'); 
			document.getElementById("delt_hid").value="";
			//alert(newDataArr1);
			var len=newDataArr1.length;

			if(len)
				{
					document.getElementById("txt_debit_no").value=newDataArr1[0];
					document.getElementById("txt_date").value=newDataArr1[1];
					document.getElementById("txt_invoice_no").value=newDataArr1[2];
					document.getElementById("txt_invoice_date").value=newDataArr1[3];
					document.getElementById("suppliername").value=newDataArr1[4];
					document.getElementById("txt_bank_name").value=newDataArr1[5];
					document.getElementById("txt_account_no").value=newDataArr1[7];
					document.getElementById("txt_ifsc_code").value=newDataArr1[6];
					document.getElementById("txt_remarks").value=newDataArr1[8];
					document.getElementById("supplier").value=newDataArr1[14];
					document.getElementById("txt_tot_gst").value=newDataArr1[12];
					document.getElementById("txt_net_amt").value=newDataArr1[13];
					document.getElementById("txt_net_amt").value=newDataArr1[13];
					document.getElementById("masterid_hid").value=newDataArr1[9];
					document.getElementById("txt_supaddress").value=newDataArr1[15];

					// if(newDataArr1[11])
					// {

					// 	ajaxpagemcpms('Load_product');
					// }
					

					if(newDataArr1[10]==1)//save
					{
						document.getElementById("btn_approve").style.display="";
						//document.getElementById("butn_save").value="Update";
						document.getElementById("butn_save").style.display="none";
						document.getElementById("butn_print_off").style.display="none";
						document.getElementById("butn_excel").style.display="none";
						
					}
					else
					{
						document.getElementById("butn_print_off").style.display="";
						document.getElementById("butn_excel").style.display="";
						document.getElementById("btn_approve").style.display="none";
						document.getElementById("butn_save").style.display="none";
						//document.getElementById("butn_save").value="";

					}
					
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
							if(k==1)
							{
								
								var data=product_ds[14]; 

								var val=data.split(',');
								var pdt_name=val[0]; 
								var pdt_index=val[1];
								document.getElementById('product_num').value=''; 
							
								document.getElementById("txt_product1").value=pdt_name;
								document.getElementById("txt_product_code1").value=pdt_index;
								document.getElementById("txt_qty1").value=product_ds[2];
								document.getElementById("txt_hsn1").value=product_ds[3];
								document.getElementById("txt_sr1").value=product_ds[4];
								document.getElementById("txt_stock1").value=product_ds[5];
								document.getElementById("txt_taxable1").value=product_ds[6];
								document.getElementById("txt_cgst_rate1").value=product_ds[7];
								document.getElementById("txt_cgst_amount1").value=product_ds[8];
								document.getElementById("txt_sgst_rate1").value=product_ds[9];
								document.getElementById("txt_sgst_amount1").value=product_ds[10];
								document.getElementById("txt_igst_rate1").value=product_ds[11];
								document.getElementById("txt_igst_amount1").value=product_ds[12];
								document.getElementById("total_amount1").value=product_ds[13];

                                document.getElementById("txt_uom1").value=product_ds[15];
                                document.getElementById("txt_disc1").value=product_ds[16];
                                document.getElementById("txt_batch1").value=product_ds[17];
                                document.getElementById("remarks1").value=product_ds[18];
                                document.getElementById("txt_expiry1").value=product_ds[19];
                                document.getElementById("txt_disc_val1").value=product_ds[20];
                                
                                //alert(product_ds[0])
								document.getElementById("txt_hid_id1").value=product_ds[0];
							}
							else
							{
								var data=product_ds[14];
								var val=data.split(',');
								var pdt_name=val[0];
								var pdt_index=val[1];
								document.getElementById('added'+k).style.display="";
								document.getElementById("product_num").value += '~'+k;
								document.getElementById("txt_product"+k).value=pdt_name;
  							    document.getElementById("txt_product_code"+k).value=pdt_index;
								document.getElementById("txt_qty"+k).value=product_ds[2];
								document.getElementById("txt_hsn"+k).value=product_ds[3];
								document.getElementById("txt_sr"+k).value=product_ds[4];
								document.getElementById("txt_stock"+k).value=product_ds[5];
								document.getElementById("txt_taxable"+k).value=product_ds[6];
								document.getElementById("txt_cgst_rate"+k).value=product_ds[7];
								document.getElementById("txt_cgst_amount"+k).value=product_ds[8];
								document.getElementById("txt_sgst_rate"+k).value=product_ds[9];
								document.getElementById("txt_sgst_amount"+k).value=product_ds[10];
								document.getElementById("txt_igst_rate"+k).value=product_ds[11];
								document.getElementById("txt_igst_amount"+k).value=product_ds[12];
								document.getElementById("total_amount"+k).value=product_ds[13];
                                document.getElementById("txt_uom"+k).value=product_ds[15];
                                document.getElementById("txt_disc"+k).value=product_ds[16];
                                document.getElementById("txt_batch"+k).value=product_ds[17];
                                document.getElementById("remarks"+k).value=product_ds[18];
                                document.getElementById("txt_expiry"+k).value=product_ds[19];
                                document.getElementById("txt_disc_val"+k).value=product_ds[20];

								document.getElementById("txt_hid_id"+k).value=product_ds[0];
								vlaid=vlaid+'~'+k; 
							}
							k++;
						}

								
				}


			break;
		    }
			
		}
	}
}

</script>
