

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

function ajaxpagemcpms(fn,val)
{  
	/*var prev=document.getElementById("img_id").value;
	if(prev=="")
	{
		var myframe = document.getElementById('img'+val);
	    //alert(myframe);
        myframe.style.backgroundColor = "green";
		document.getElementById("img_id").value=val;
    }
	else
	{
		var prev=document.getElementById("img_id").value;
		var myframe1= document.getElementById('img'+prev);
        myframe1.style.backgroundColor = "";
		var myframe= document.getElementById('img'+val);
        myframe.style.backgroundColor = "green";
		document.getElementById("img_id").value=val;
	}*/
	//alert(prev);
	//alert("prev"+prev+"curnt"+val);
	/*if(prev!=val)
	{
	  var myframe = document.getElementById('img'+val);
	//alert(myframe);
   myframe.style.backgroundColor = "green";
   var myframe1= document.getElementById('img'+prev);
    myframe1.style.backgroundColor = "red";
	
	}
	
	document.getElementById("img_id").value=val;
 	var prev=document.getElementById("img_id").value;*/
	var dataser=fn.split(',');
	if(dataser[1]=='Edit_counter_sale')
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
	
	var url="../Counter/mcpmsajaxphpsale.php";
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
			
			case 'Edit_counter_sale':
			{
				
				newDataArr1=newDataArr[1].split('|~%|~');
				
				
				//document.getElementById("delt_hid").value="";
				
				var len=newDataArr1.length;
				document.getElementById("txt_bill_no").value =newDataArr1[1];
				document.getElementById("txt_bill_date").value =newDataArr1[2];
				document.getElementById("txt_patient").value =newDataArr1[3];
				document.getElementById("txt_doctor").value =newDataArr1[4];
				document.getElementById("txt_net_amt_gst").value =newDataArr1[5];
				document.getElementById("txt_department").value =newDataArr1[8];
				document.getElementById("txt_net_amt").value =newDataArr1[9];
				document.getElementById("txt_cess_tot").value =newDataArr1[10];
				if(newDataArr1[6]==1)
				document.getElementById("bill_index").value =newDataArr1[0];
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
						
						if(k==1)
						{
							
							
							document.getElementById('txt_product1').value=product_ds[0];
							document.getElementById('txt_product_code1').value=product_ds[1];
							document.getElementById('txt_type1').value=product_ds[2];
							document.getElementById('txt_mfg1').value=product_ds[3];
							document.getElementById('txt_batch1').value=product_ds[4];
							document.getElementById('txt_rack1').value=product_ds[5];
							document.getElementById('txt_expiry1').value=product_ds[6];
							document.getElementById('txt_mrp1').value=product_ds[7];
							document.getElementById('txt_rate1').value=product_ds[8];
							document.getElementById('txt_qty1').value=product_ds[10];
							document.getElementById('txt_amount1').value=product_ds[11];
							document.getElementById('txt_avail1').value=product_ds[9];
							document.getElementById('txt_index1').value=product_ds[12];
							document.getElementById('txt_gst1').value=product_ds[13];
							
							document.getElementById('txt_cgst1').value=product_ds[14];
							document.getElementById('txt_sgst1').value=product_ds[15];
							document.getElementById('txt_igst1').value=product_ds[16];
							document.getElementById('txt_ugst1').value=product_ds[17];
							document.getElementById('txt_cess1').value=product_ds[18];
							
							if(newDataArr1[6]==1)//bill hold
							{
							document.getElementById("txt_bill_date").value=newDataArr1[7];
							document.getElementById('btn_save').disabled=false;
							document.getElementById('btn_hold').disabled=true;
							}
							else
							{
							document.getElementById('btn_save').disabled=true;
							document.getElementById('btn_hold').disabled=true;
							}
							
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
							document.getElementById('txt_amount'+k).value=product_ds[11];
							document.getElementById('txt_avail'+k).value=product_ds[9];
							document.getElementById('txt_index'+k).value=product_ds[12];
							document.getElementById('txt_gst'+k).value=product_ds[13];
							
							document.getElementById('txt_cgst'+k).value=product_ds[14];
							document.getElementById('txt_sgst'+k).value=product_ds[15];
							document.getElementById('txt_igst'+k).value=product_ds[16];
							document.getElementById('txt_ugst'+k).value=product_ds[17];
							document.getElementById('txt_cess'+k).value=product_ds[18];
							
							//document.getElementById('btn_save').disabled=true;
							if(newDataArr1[6]==1)//bill hold
							{
							document.getElementById("txt_bill_date").value=newDataArr1[7];
							document.getElementById('btn_save').disabled=false;
							document.getElementById('btn_hold').disabled=true;
							}
							else
							{
							document.getElementById('btn_save').disabled=true;
							document.getElementById('btn_hold').disabled=true;
							}
							vlaid=vlaid+'~'+k;
							document.getElementById("product_num").value=vlaid;
						}
						k++;
						
						
					}
					
					
				}
				break;
			}
			
			default : break ;
		}
		
	}
}

</script>
