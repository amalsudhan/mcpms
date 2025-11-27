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
	
	var url="mis_accounts_ajaxphp.php";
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
		//alert(newDataArr);
		switch(FnHere)
		{
			
			
				
			case 'Edit_mis':
			{
				newDataArr1=newDataArr[1].split('|~%|~');

                                  
				var len=newDataArr1.length;
				
				if(len)
				{
					
					document.getElementById("ref_no").value=newDataArr1[0];
					document.getElementById("idate").value=newDataArr1[5];
					document.getElementById("name").value=newDataArr1[2];
					document.getElementById("amo").value=newDataArr1[3];
					document.getElementById("rems").value=newDataArr1[4];
                    document.getElementById("refno_indx").value=newDataArr1[1];
					//document.getElementById("invoiceno").value=newDataArr1[7];
                   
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
						
					}
				}
				break;
			
			}
			
			
			
		
			//////////////////////////////////////////EDIT CHEQUE TESTING/////////////////////////////////
			
	   default : break ;
		}
		
	}
}
</script>
