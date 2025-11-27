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
		var url="adjust_edit_ajax.php";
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
									//alert("invoice====="+id);
											
								}
								else
								{
											//alert("Please Enter a Invoice No");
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
				//alert("haiiii"+newDataArr);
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
												document.getElementById('adj_amount').value="";
												document.getElementById('invoice_index').value="";
												document.getElementById('invoice_amount').value="";
												document.getElementById('Payable_amount').value="";
												document.getElementById('txt_billno').focus();
										}
										else
										{
											//alert(newDataArr[1][0]);
										 // alert(newDataArr[1][1]);
										   // alert(newDataArr[1][2]);
												document.getElementById('txt_billno').value =  newDataArr[1][0];
												document.getElementById('adj_amount').value =  newDataArr[1][1];
												document.getElementById('invoice_index').value =  newDataArr[1][2];
												document.getElementById('invoice_amount').value =  newDataArr[1][3];
												document.getElementById('Payable_amount').value =  newDataArr[1][4];
										}
										}
								default : break ;
								return;
						}
				}
		}
}

</script>
