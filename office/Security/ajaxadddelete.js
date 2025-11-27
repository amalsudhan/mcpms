<script type="text/javascript">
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

function addnewdiv(idad)
{
	
	if(document.getElementById('txtmed').value==0)
	{
		alert("Please Select Medicine");
		document.frm.txtmed.focus();
		return false;
		
	}
	else
	if(document.getElementById('dos').value=="")
	{
		alert("Please Input Dosage");
  		document.getElementById('dos').focus();
		return false;
	}
	var times=document.getElementById('hidnum').value;
	
	if(times=="")
	{
		times=1;
		
	}
	else
	{
		times=parseInt(times)
		times=times+1;
		
	}
	
	document.getElementById('hidnum').value=times;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	var regedit="registrationedit";
	url=url+"?data="+times;
	
	xmlHttp.onreadystatechange=addnewport;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);

}

function addnewport()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			//newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var timesp=document.getElementById('hidnum').value;
			for(var di=1;di<=25;di++)
			{
				if(di==timesp)
				{
					document.getElementById('right_div'+di).innerHTML=xmlHttp.responseText;
				}
			}
		}
	}
}
function decCount(iddel)
{
	
	//alert(iddel);
	document.getElementById('hidnumdelet').value=iddel;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	var regedit="registrationedit";
	url=url+"?datadelet="+iddel;
	
	xmlHttp.onreadystatechange=deportdel;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);

}

function deportdel()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			//newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var timesp=document.getElementById('hidnumdelet').value;
			for(var di=1;di<=25;di++)
			{
				if(di==timesp)
				{
					document.getElementById('right_div'+di).innerHTML=xmlHttp.responseText;
				}
			}
		}
	}
}
/////////////////////////////////////////////medicine//////////////////////////
function Callmedicine(medid)
{
	var tot=document.getElementById('hidnum').value;
	
	for(var di=1;di<=tot;di++)
	{
		
		document.getElementById('right_div'+di).innerHTML="";
		
	}
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?medicid="+medid;
	xmlHttp.onreadystatechange=medicinedit;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function medicinedit()
{
	
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText;
			newDataArr1=newDataArr.split('|#%|#');
			//alert(newDataArr1[2]);
			
			document.getElementById('medidup').value=newDataArr1[2];
			dataarr=newDataArr1[1].split('|*%|*');
			dataarr1=dataarr[0].split('|~%|~');
			var len=dataarr.length;
			document.getElementById('txtmed').value=dataarr1[0];
			document.getElementById('dos').value=dataarr1[1];
			newDataArr11=newDataArr1[0].split('|*%|*');
			document.getElementById('txtdatemed').value=newDataArr11[0];
			newDataArr12=newDataArr11[1].split('|~%|~');
			
			
			for(var i=1;i<newDataArr11[2]-1;i++)
			{
				
				document.getElementById('right_div'+i).innerHTML=newDataArr12[i];
				dataarr1=dataarr[i].split('|~%|~');
				document.getElementById('txtmed'+i).value=dataarr1[0];
				document.getElementById('dos'+i).value=dataarr1[1];
				
			}
			
			document.getElementById('hidnum').value=i-1;
			document.getElementById("btnSavemed").value='Update';
			
		}
	}
}

//////////////////////////////////////////////////////Add attachement////////////////////////////////////////////////////
function addnewattach(idads)
{
	
	
	var times=document.getElementById('hidnum').value;
	
	if(times=="")
	{
		times=2;
		
	}
	else
	{
		times=parseInt(times)
		times=times+1;
		
	}
	
	document.getElementById('hidnum').value=times;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	var regedit="registrationedit";
	url=url+"?atchdata="+times;
	
	xmlHttp.onreadystatechange=addnewattachdis;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);

}

function addnewattachdis()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			//newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var timesp=document.getElementById('hidnum').value;
			for(var di=1;di<=25;di++)
			{
				if(di==timesp)
				{
					document.getElementById('right_div'+di).innerHTML=xmlHttp.responseText;
				}
			}
		}
	}
}


//////////////delet///////////////
function deleteattach(iddel)
{
	
	//alert(iddel);
	document.getElementById('hidnumdelet').value=iddel;
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	var regedit="registrationedit";
	url=url+"?attchdelet="+iddel;
	
	xmlHttp.onreadystatechange=attchdlt;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);

}

function attchdlt()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			//newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var timesp=document.getElementById('hidnumdelet').value;
			
			for(var di=1;di<=25;di++)
			{
				if(di==timesp)
				{
					document.getElementById('right_div'+di).innerHTML=xmlHttp.responseText;
				}
			}
		}
	}
}
/////////////////////////////////attachment update////////////////////////////////////
function Callallattach(opipnum)
{
	var tot=document.getElementById('hidnum').value;
	
	for(var di=1;di<=tot;di++)
	{
		
		document.getElementById('right_div'+di).innerHTML="";
		
	}
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?opipnum="+opipnum;
	xmlHttp.onreadystatechange=attacheditfrm;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function attacheditfrm()
{
	
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText;
			newDataArr1=newDataArr.split('|#%|#');
			
			newDataArr11=newDataArr1[0].split('|*%|*');
			
			document.getElementById('txtname').value=newDataArr11[0];
			
			dataarr1=newDataArr11[1].split('|~%|~');
			
			dataarr=newDataArr1[1].split('|*%|*');
			document.getElementById('hidfile').value=dataarr;
			newDataArr12=dataarr[0].split('|~%|~');
			//alert(dataarr);
			
			document.getElementById('txtuploadfile1').file=newDataArr12[0];
			
			document.getElementById('txtflname1').value=newDataArr12[1];
			
			var j=1;
			for(var i=2;i<newDataArr11[2];i++)
			{
				
				document.getElementById('right_div'+i).innerHTML=dataarr1[i];
				newDataArr12=dataarr[j].split('|~%|~');
				document.getElementById('txtuploadfile'+i).file=newDataArr12[0];
				document.getElementById('txtflname'+i).value=newDataArr12[1];
				j++;
			}
			
			document.getElementById('hidnum').value=i-1;
			document.getElementById("btnsave").value='Update';
			
		}
	}
}
///////////////////////feedbackupdate/////////////////////////////////////
function callfeedback(fdid)
{
	
	//alert(fdid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	var regedit="registrationedit";
	url=url+"?feedbckid="+fdid;
	
	xmlHttp.onreadystatechange=updatefdbck;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);

}

function updatefdbck()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			
			document.getElementById('txtdate').value=newDataArr[0];
			document.getElementById('feedbackdes').value=newDataArr[1];
			document.getElementById('txtuplodhid').value=newDataArr[2];
			document.getElementById('feedbkid').value=newDataArr[3];
			document.getElementById('btsave').value="Update";
				
		}
	}
}
////////////////////////////////parameter medicine edit/////////////
function medicineupdt(medid)
{
		//alert(medid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?medupid="+medid;
	xmlHttp.onreadystatechange=medupload;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function medupload()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				document.getElementById("txttrt").value=newDataArr[1];
				
				if(newDataArr[2]==1)
				document.getElementById('chkactive').checked=true;
				else
				document.getElementById('chkactive').checked=false;
				document.getElementById("btnEdit").style.display='';
				document.getElementById("btnSave").style.display='none';
				
			}
		}
	}
}
/////////////////////////////////////dietcntupdate////////////////////////////////
function dietcntupdt(dietid)
{
		//alert(dietid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?dietupid="+dietid;
	xmlHttp.onreadystatechange=dietupdload;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function dietupdload()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				document.getElementById("txtdietcnt").value=newDataArr[1];
				document.getElementById("txtdate").value=newDataArr[2];
				if(newDataArr[3]==1)
				document.getElementById('chkactive').checked=true;
				else
				document.getElementById('chkactive').checked=false;
				document.getElementById("btnEdit").style.display='';
				document.getElementById("btnSave").style.display='none';
				
			}
		}
	}
}
//////////////////////yoga fee update///////////////////////
function yogachrgupdt(ygid)
{
		//alert(ygid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?yogachrupid="+ygid;
	xmlHttp.onreadystatechange=yogafeupdload;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function yogafeupdload()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				document.getElementById("txtdietcnt").value=newDataArr[1];
				document.getElementById("txtdate").value=newDataArr[2];
				if(newDataArr[3]==1)
				document.getElementById('chkactive').checked=true;
				else
				document.getElementById('chkactive').checked=false;
				document.getElementById("btnEdit").style.display='';
				document.getElementById("btnSave").style.display='none';
				
			}
		}
	}
}
////////////////////////////machine status update///////////////////////////////////
function Callmachinestat(statid)
{
	
	//alert(statid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	var regedit="registrationedit";
	url=url+"?machstat="+statid;
	
	xmlHttp.onreadystatechange=updatemcnstat;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);

}

function updatemcnstat()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			
			document.getElementById('txtdate').value=newDataArr[0];
			document.getElementById('machine').value=newDataArr[1];
			if(newDataArr[2]==1)
			document.getElementById('txtmacy').checked=true;
			else
			if(newDataArr[2]==2)
			document.getElementById('txtmacn').checked=true;
			document.getElementById('txtremrk').value=newDataArr[3];
			document.getElementById('ststid').value=newDataArr[4];
			document.getElementById('saverslt').value="Update";
				
		}
	}
}
//////////////////////expected discharge/////////////////////////
function Callexpected(expid)
{
	
	//alert(statid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	var regedit="registrationedit";
	url=url+"?expecid="+expid;
	
	xmlHttp.onreadystatechange=updateexpect;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);

}

function updateexpect()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			
			document.getElementById('txtdateexp').value=newDataArr[0];
			document.getElementById('exphid').value=newDataArr[1];
			
			document.getElementById('btnSaveexpe').value="Update";
				
		}
	}
}
////////////////////machine update///////////////////////////////
function mecineupdtim(mecid)
{
		//alert(medid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?setmacid="+mecid;
	xmlHttp.onreadystatechange=mechineset;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function mechineset()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				document.getElementById("txttrt").value=newDataArr[1];
				
				
				document.getElementById("btnEdit").style.display='';
				document.getElementById("btnSave").style.display='none';
				
			}
		}
	}
}
/////////////////food ingredient edit//////////////
function fudingredie(ingid)
{
		//alert(medid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?upingid="+ingid;
	xmlHttp.onreadystatechange=ingerdset;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function ingerdset()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				document.getElementById("txtsel").value=newDataArr[1];
				document.getElementById("txtingr").value=newDataArr[2];
				document.getElementById("txtqunt").value=newDataArr[3];
				document.getElementById("txtunt").value=newDataArr[4];
				
				
				document.getElementById("btnEdit").style.display='';
				document.getElementById("btnSave").style.display='none';
				
			}
		}
	}
}
/////////food ingredient unit///////////////////
function loadingunit(uniid)
{
		//alert(medid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?setuniid="+uniid;
	xmlHttp.onreadystatechange=ingrunitset;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function ingrunitset()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				document.getElementById("txtname").value=newDataArr[1];
				
				
				document.getElementById("btnEdit").style.display='';
				document.getElementById("btnSave").style.display='none';
				
			}
		}
	}
}
////////////////food ingredient name////
function fudingrediename(ingnmid)
{
		//alert(medid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?upingnmid="+ingnmid;
	xmlHttp.onreadystatechange=ingerdsetname;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function ingerdsetname()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById('hidUId').value=newDataArr[0];
				
				document.getElementById("txtingr").value=newDataArr[1];
				
				document.getElementById("txtunt").value=newDataArr[2];
				
				
				document.getElementById("btnEdit").style.display='';
				document.getElementById("btnSave").style.display='none';
				
			}
		}
	}
}
//////////////////////////chang unit/////////////////////////////////////
function changeunit(ingre)
{
		//alert(medid);
	xmlHttp=GetXmlHttpObject();
	if (xmlHttp==null)
	{
		alert ("Your browser does not support AJAX!");
		return;
	} 
	var url="../Security/adddelete.php";
	url=url+"?chngun="+ingre;
	xmlHttp.onreadystatechange=unitchng;
	xmlHttp.open("GET",url,true);
	xmlHttp.send(null);
}
function unitchng()
{
	if (xmlHttp.readyState==4)
	{ 	
		if(xmlHttp.responseText)
		{
			//alert(xmlHttp.responseText);
			newDataArr=xmlHttp.responseText.split('|~%|~');
			//alert(newDataArr);
			var len=newDataArr.length;
			if(len)
			{
				document.getElementById("txtunt").options.length=0
				
				document.getElementById("txtunt").options[1]=new Option(newDataArr[1], newDataArr[0], true, false)
				//document.getElementById("txtunt").value=newDataArr;
				document.getElementById("txtunt").options[0]=new Option("--Unit--", "0", true, false)
			}
				
			
		}
	}
}
</script>