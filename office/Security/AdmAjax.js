// JavaScript Document
var xmlHttp;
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

function DisplayDet(pStr)
{
//alert(pStr);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="AdmAjax.php";
	url=url+"?data="+pStr;
	//alert(url);
	xmlHttp.onreadystatechange=Displayval;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);	

}

function Displayval()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
		//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('~');
			var len=newDataArr.length;
			if(len)
			{
			 var myOption=newDataArr[0];
				switch(myOption)
				{
					case "moduleassign":
			//	alert(newDataArr[2]);
						document.getElementById('cbooffcat').value=0;
						document.getElementById('cbomodule').value=0;
						document.getElementById('hidPrmId').value="";
						document.getElementById('cbooffcat').value=newDataArr[2];						
						document.getElementById('cbomodule').value=newDataArr[3];
						document.getElementById('hidPrmId').value=newDataArr[1];
						
						var editval=document.getElementById('edithidden').value;
						//alert("hai"+editval);
						var deleteval=document.getElementById('deletehidden').value;
						//alert("hai"+deleteval);
						
						if(editval==0 && deleteval==0)
						{
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" > <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
                         document.getElementById("btnedit").disabled=true;
						 document.getElementById("btndelete").disabled=true;
						}
						if(editval==1 && deleteval==0)
						{
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\" > <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
                         document.getElementById("btnedit").disabled=false;
						 document.getElementById("btndelete").disabled=true;
						}
						if(editval==0 && deleteval==1)
						{
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" > <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
                         document.getElementById("btnedit").disabled=true;
						 document.getElementById("btndelete").disabled=false;
						}
						if(editval==1 && deleteval==1)
						{
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\" > <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
                         document.getElementById("btnedit").disabled=false;
						 document.getElementById("btndelete").disabled=false;
						}
						
						
						
//document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"update\" class=\"btnstyle\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\"/> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;
				case "office":
			//	alert(newDataArr[2]);
						document.getElementById('cbooffcat').value=0;
						document.getElementById('txtoffname').value=0;
						document.getElementById('txtip').value="";
						document.getElementById('hidPrmId').value="";
						document.getElementById('cbooffcat').value=newDataArr[2];
						
						document.getElementById('txtip').value=newDataArr[3];
						if(newDataArr[2]==3)
						document.getElementById('txtoffname').value=newDataArr[4];
						document.getElementById('hidPrmId').value=newDataArr[1];
						
						var editval=document.getElementById('edithidden').value;
						//alert("hai"+editval);
						var deleteval=document.getElementById('deletehidden').value;
						//alert("hai"+deleteval);
						
						if(editval==0 && deleteval==0)
						{
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" > <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
                         document.getElementById("btnedit").disabled=true;
						 document.getElementById("btndelete").disabled=true;
						}
						if(editval==1 && deleteval==0)
						{
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\" > <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
                         document.getElementById("btnedit").disabled=false;
						 document.getElementById("btndelete").disabled=true;
						}
						if(editval==0 && deleteval==1)
						{
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" > <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
                         document.getElementById("btnedit").disabled=true;
						 document.getElementById("btndelete").disabled=false;
						}
						if(editval==1 && deleteval==1)
						{
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\" > <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\" /> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
                         document.getElementById("btnedit").disabled=false;
						 document.getElementById("btndelete").disabled=false;
						}
						
//document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Update\" class=\"btnstyle\"> <input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\"/> <input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;
				 case "user":
				
				    //alert(newDataArr[2]);
						document.getElementById('txtempname').value="";
						
						document.getElementById('lblhidepasswrd').style.display='none';
						document.getElementById('lblhiderepasswrd').style.display='none';
						document.getElementById('txtpasshide').style.display='none';
						document.getElementById('txtrepasshide').style.display='none';
						//document.getElementById('txtempcode').value=0;
						//document.getElementById('txtempaddress').value="";
						document.getElementById('cborole').value=0;
						document.getElementById('cbooffice').value=0;
						document.getElementById('txtloginname').value="";
						document.getElementById('cbodesignation').value=0;
						document.getElementById('ShowChangePwdCtrls').style.display='none';
						//document.getElementById('txtphone').value='';
						//document.getElementById('txtmail').value='';
						document.getElementById('hidUId').value="";

						document.getElementById('txtempname').value=newDataArr[2];
						//document.getElementById('txtempcode').value=newDataArr[3];
						//document.getElementById('txtempaddress').value=newDataArr[4];
						document.getElementById('cborole').value=newDataArr[5];
						document.getElementById('cbooffice').value=newDataArr[7];
						document.getElementById('txtloginname').value=newDataArr[6];
						document.getElementById('cbodesignation').value=newDataArr[8];
						//document.getElementById('txtdate').value=newDataArr[9];
						document.getElementById('hidUId').value=newDataArr[1];
						if(newDataArr[10]==1)
						document.getElementById('chkactive').checked=true;
						else
						document.getElementById('chkactive').checked=false;
						//document.getElementById('txtphone').value=newDataArr[11];
						//document.getElementById('txtmail').value=newDataArr[12];
						
						var editval=document.getElementById("edithidden").value;
						//alert("hai"+editval);
						
						if(editval==1)
						{
						//var eg=document.getElementById("btnedit").value;
						 //alert(eg);
						 document.getElementById("editdel").innerHTML="<input name=\"btnedit1\" type=\"submit\" id=\"btnedit1\" value=\"Update\"  class=\"btnstyle\" onclick=\"return checkvalidation1();\" ><input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						 document.getElementById("btnedit").disabled=true;
						 //var eg1=document.getElementById("editdel").value;
						// alert(eg1);
						 //var eg2=document.getElementById("btnedit").name;
						 //alert(eg2);
						}
						else
						{
						  alert(editval);
					      
                          document.getElementById("editdel").innerHTML="<input name=\"btnedit1\" type=\"submit\" id=\"btnedit1\" value=\"Update\"  /><input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\" />";	
						  //alert(document.getElementById("btnedit1").value);
						  document.getElementById("btnedit1").disabled==true;
						}
						break;	

						
			        case "prvassign":
				//alert(newDataArr[2]);
						document.getElementById('cbooffice').value=0;
						document.getElementById('cboSeat').value=0;
						document.getElementById('cboPriv').value=0;
						document.getElementById('txtAssignDt').value="";
						
						
						document.getElementById('hidAsgnId').value="";
						document.getElementById('hidAsgnId').value=newDataArr[1];
						document.getElementById('cbooffice').value=newDataArr[2];
						document.getElementById('cboSeat').value=newDataArr[3];
						document.getElementById('cboPriv').value=newDataArr[4];
						document.getElementById('txtAssignDt').value=newDataArr[5];
				        if(newDataArr[6]==1)
						document.getElementById('chkactive').checked=true;
						else
						document.getElementById('chkactive').checked=false; 
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\"><input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;
					case "seatassign":
							//alert(newDataArr[2]);
						document.getElementById('cbooffice').value=0;
						document.getElementById('cboSeat').value=0;
						document.getElementById('CboUser').value=0;
						document.getElementById('txtAssignDt').value="";
						
						
						document.getElementById('hidAsgnId').value="";
						document.getElementById('hidAsgnId').value=newDataArr[1];
						document.getElementById('cbooffice').value=newDataArr[2];
						document.getElementById('cboSeat').value=newDataArr[3];
						document.getElementById('CboUser').value=newDataArr[4];
						document.getElementById('txtAssignDt').value=newDataArr[5];
				         if(newDataArr[6]==1)
						document.getElementById('chkactive').checked=true;
						else
						document.getElementById('chkactive').checked=false;
						document.getElementById("editdel").innerHTML="<input name=\"btnedit\" type=\"submit\" id=\"btnedit\" value=\"Edit\" class=\"btnstyle\"><input name=\"btndelete\" type=\"submit\" id=\"btndelete\" value=\"Delete\" class=\"btnstyle\"/><input name=\"btncancel\" type=\"submit\" id=\"btncancel\" value=\"Clear\" class=\"btnstyle\" onclick=\"return btnclear();\"/>";	
						break;	
						
				}
			}
		}
	}

}
