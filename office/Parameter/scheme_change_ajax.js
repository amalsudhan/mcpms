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
function load_scheme(condition,index)
{
			
		var url="scheme_change_ajax.php";
		switch(condition)
		{
				
				case "LoadScheme" :
				{
								//alert(condition);
						if(document.getElementById('cmb_counter').value !=0 )
						{
								if(document.getElementById('txt_billno').value.trim() )
								{
											id=document.getElementById('cmb_counter').options[document.getElementById('cmb_counter').selectedIndex].text;
											id +='/'+ document.getElementById('txt_billno').value.trim();
											extra = document.getElementById('cmb_counter').value;
								}
								else
								{
											alert("Please Enter a Bill No");
											document.getElementById('txt_billno').focus();
											return false;
								}
								
						}
						break;
				}
				default : break;
				
		}
		
		url=url+"?id="+id+"&condition="+condition+"&extra="+extra;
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
				if(newDataArr)
				{
						chk_case=newDataArr[0];
						array_len=newDataArr.length;
						switch(chk_case)
						{
								
								case "LoadScheme" :
								{
										if(newDataArr[1][0].trim() == "EMPTY")
										{
												alert('Please Enter a Valid Bill No.');
												document.getElementById('txt_billno').value = "";
												document.getElementById('txt_billno').focus();
												break;
										}
										else
										{
										document.getElementById('txt_scheme').value = newDataArr[1][1];
										document.getElementById('txt_scheme_num').value = newDataArr[1][0];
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
