<script type="text/javascript">
function monthcheck(val)
{
	if(val<1 || val>12)	
	{
	alert('Please enter valid two digit month , 01 to 12 ');
	document.getElementById('inst_date').value='';
	return false;
	}
	
}
function monthcheck2(val)
{
	
	if(val>12 || val<1)	
	{
		alert('Please enter valid two digit month , 01 to 12 ');
		document.getElementById('plant_m').value='';
		return false;
	}
}
function yearcheck(val)
{
	var today = new Date();
	var year = today.getFullYear();
	var ret;
	var year2=year+2;
	var Selmon=document.getElementById('inst_date').value;
	var curmonth=today.getMonth()+1;
	if(curmonth<10) curmonth='0'+curmonth;
	
	var Date1=Selmon+"/"+val;//Selected month and Year
	var Date2=curmonth+"/"+year;//Current Month and Year
	
	Newmonth1=Date1.substring(0,Date1.indexOf("/"));//,Date1.lastIndexOf("/")
    Newyear1=Date1.substring(Date1.lastIndexOf("/")+1, Date1.length);
	
	Newmonth2=Date2.substring(0,Date2.indexOf("/"));
    Newyear2=Date2.substring(Date2.lastIndexOf("/")+1,Date2.length);
	
	Newmonth1=parseFloat(Newmonth1);
	Newyear1=parseFloat(Newyear1);
	
	Newmonth2=parseFloat(Newmonth2);
	Newyear2=parseFloat(Newyear2);
	//alert(Newmonth1+"        "+Newmonth2)
	var c=(val.length);
	if(c!=4)
	{
		alert('Please enter valid four digit year ');
		document.getElementById('inst_date2').value='';
	}
	else if(val<1900 || val>2100)
	{
		alert('Please enter valid four digit year ');
		document.getElementById('inst_date2').value='';
	}
	else if(Newyear1<Newyear2)//val<year || year2<val
	{
		alert('Please enter year greater than current year');
		document.getElementById('inst_date2').value='';
		return false;
	}
	else
	{
		if(Newyear1==Newyear2)
		{
			if(Newmonth1<Newmonth2) 
		    {
				//ret = 0 ;
			    alert("Enter Date Greater Than Current Date ");
				document.getElementById('inst_date').value='';
				return false;
			}
			else if(Newmonth1==Newmonth2)
			{
				if(Date1<Date2)
				{
					//ret = 0 ;
					alert("Enter valid date ");
					document.getElementById('inst_date2').value='';
					return false;
				}
				else ret = 1 ;
			}
			else ret = 1 ;
		}
		else ret = 1 ;
	}
	return (ret);
}
function yearcheck2(val)
{
	var today = new Date();
	var year = today.getFullYear();
	var year2=year+2;
	
	/*****************************/
	var Selmon=document.getElementById('plant_m').value;
	var curmonth=today.getMonth()+1;
	if(curmonth<10) curmonth='0'+curmonth;
	
	var Date1=Selmon+"/"+val;//Selected month and Year
	var Date2=curmonth+"/"+year;//Current Month and Year
	
	Newmonth1=Date1.substring(0,Date1.indexOf("/"));//,Date1.lastIndexOf("/")
    Newyear1=Date1.substring(Date1.lastIndexOf("/")+1, Date1.length);
	
	Newmonth2=Date2.substring(0,Date2.indexOf("/"));
    Newyear2=Date2.substring(Date2.lastIndexOf("/")+1,Date2.length);
	
	Newmonth1=parseFloat(Newmonth1);
	Newyear1=parseFloat(Newyear1);
	
	Newmonth2=parseFloat(Newmonth2);
	Newyear2=parseFloat(Newyear2);
	
	
	
	/*****************************/
	var c=(val.length);
	if(c!=4)
	{
		alert('Please enter valid four digit year ');
		document.getElementById('plant_y').value='';
	}
	else if(val<1900 || val>2100)
	{
		alert('Please enter valid four digit year ');
		document.getElementById('plant_y').value='';
	}
	else if(Newyear1<Newyear2)//val<year || year2<val
	{
		alert('Please enter year greater than current year');
		document.getElementById('plant_y').value='';
		return false;
	}
	else
	{
		if(Newyear1==Newyear2)
		{
			//alert(Newyear1+"   "+Newyear2)
			if(Newmonth1<Newmonth2) 
		    {
				//ret = 0 ;
			    alert("Enter Date Greater Than Current Date ");
				document.getElementById('plant_m').value='';
				return false;
			}
			else if(Newmonth1==Newmonth2)
			{
				if(Date1<Date2)
				{
					//ret = 0 ;
					alert("Enter valid date ");
					document.getElementById('plant_y').value='';
					return false;
				}
				else return true ;
			}
			else return true ;
		}
		else return true;
	}
	//return (ret);
}
function numeric(e)
{
	var keynum;
	var keychar;
	var numcheck;
	if(window.event)//for IE
	{
		keynum=e.keyCode;
	}
	else if(e.which)
	{
		keynum=e.which;
	}
	keychar=String.fromCharCode(keynum);
	numcheck=/\d/;
	
	if((keynum>=33 && keynum<=47) || (keynum>=58 && keynum<=126)) 
		return false;
	else
		return true;

//	return numcheck.test(keychar);	
}
	
//Fn for return only numbers and dots
//--------------------------------------------		
function floattype(e)
{
	var keynum;
	var keychar;
	var numcheck;
	var dotcheck;
	if(window.event)//for IE
	{
		keynum=e.keyCode;
	}
	else if(e.which)
	{
		keynum=e.which;
	}
	keychar=String.fromCharCode(keynum);
	numcheck=/\d/;
	dotcheck=/./;
	if(numcheck.test(keychar))
		return true;
	else if(keychar==".")
		return true;
	else
		return false;	
	//return (numcheck.test(keychar) || dotcheck.test(keychar));	
	//return numcheck.test(keychar);
}	
	

			
//Function for return only alphabets and space
//----------------------------------------------------------
function charandnum(e)
{
	
	var keynum;
	var keychar;
	var numcheck;
	if(window.event)
	{
		keynum=e.keyCode;
	}	
	else if(e.which)
	{
		keynum=e.which;
	}	
	keychar=String.fromCharCode(keynum);
	numcheck=/\d/;
	if(keychar>='A' && keychar<='Z')
			{
				return true;
			}
		else if(keychar>='a' && keychar<='z')
			{
				return true;
			}
		else if(keychar==' ')
			{
				return true;
			}			
		else if(numcheck.test(keychar))
			{
				return true;
			}
		return false;
	}
	
//function for return only letters,space and dots			
			
function onlyletters(e)
{
	
	var keynum;
	var keychar;
	if(window.event)
	{
		keynum=e.keyCode;
	}	
	else if(e.which)
	{
		keynum=e.which;
	}	
	//alert(keynum)
	keychar=String.fromCharCode(keynum);
	//alert(keychar);
		if(keychar>='A' && keychar<='Z')
			{
				return true;
			}
		else if(keychar>='a' && keychar<='z')
			{
				return true;
			}
		else if(keychar==' ')
			{
				return true;
			}			
		else if(keychar==".")
			{
				return true;
			}	
			
				return false;
	}
						
//Function for return only alphabets & dots
//----------------------------------------------------		
function alphabets(e)
{
	var keynum;
	var keychar;
	var numcheck;
	if(window.event)	//IE
	{
		keynum=e.keyCode;
	}
	else if(e.which)	// Netscape/Firefox/Opera
	{
		keynum=e.which;
	}
	//alert(keynum);
	keychar=String.fromCharCode(keynum);
	if(keynum==8 || keynum==undefined || keynum==32)
	{
	return true;
	}
		if(keychar>='A' && keychar<='Z')
			{
				return true;
			}
		
		else if(keychar>='a' && keychar<='z')
			{
				return true;
			}	
		else if(keychar=='.')
			{
				 return true;
			}	
		else return false;
		
}
	
//for checking the Date
var dtCh= "/";
var minYear=1900;
var maxYear=2100;

function isInteger(s){
	var i;
    for (i = 0; i < s.length; i++){   
        // Check that current character is number.
        var c = s.charAt(i);
        if (((c < "0") || (c > "9"))) return false;
    }
    // All characters are numbers.
    return true;
}

function stripCharsInBag(s, bag)
{
	var i;
    var returnString = "";
    // Search through string's characters one by one.
    // If character is not in bag, append to returnString.
    for (i = 0; i < s.length; i++)
    {   
        var c = s.charAt(i);
        if (bag.indexOf(c) == -1) returnString += c;
    }
    return returnString;
}

function daysInFebruary (year)
{
	// February has 29 days in any year evenly divisible by four,
    // EXCEPT for centurial years which are not also divisible by 400.
    return (((year % 4 == 0) && ( (!(year % 100 == 0)) || (year % 400 == 0))) ? 29 : 28 );
}

function DaysArray(n)
{
	for (var i = 1; i <= n; i++)
	 {
		this[i] = 31
		if (i==4 || i==6 || i==9 || i==11) {this[i] = 30}
		if (i==2) {this[i] = 29}
    } 
   return this
}
//For checking the entered date
function isDate(dtStr)
{
	var daysInMonth = DaysArray(12)
	var pos1=dtStr.indexOf(dtCh)
	var pos2=dtStr.indexOf(dtCh,pos1+1)
	var strDay=dtStr.substring(0,pos1)
	var strMonth=dtStr.substring(pos1+1,pos2)
	var strYear=dtStr.substring(pos2+1)
	strYr=strYear
	if (strDay.charAt(0)=="0" && strDay.length>1) strDay=strDay.substring(1)
	if (strMonth.charAt(0)=="0" && strMonth.length>1) strMonth=strMonth.substring(1)
	for (var i = 1; i <= 3; i++) 
	{
		if (strYr.charAt(0)=="0" && strYr.length>1) strYr=strYr.substring(1)
	}
	month=parseInt(strMonth)
	day=parseInt(strDay)
	year=parseInt(strYr)
	if (pos1==-1 || pos2==-1)
	{
		alert("The date format should be : dd/mm/yyyy")
		return false
	}
	if (strMonth.length<1 || month<1 || month>12)
	{
		alert("Please enter a valid month")
		return false
	}
	if (strDay.length<1 || day<1 || day>31 || (month==2 && day>daysInFebruary(year)) || day > daysInMonth[month]){
		alert("Please enter a valid day")
		return false
	}
	if (strYear.length != 4 || year==0 || year<minYear || year>maxYear)
	{
		alert("Please enter a valid 4 digit year between "+minYear+" and "+maxYear)
		return false
	}
	if (dtStr.indexOf(dtCh,pos2+1)!=-1 || isInteger(stripCharsInBag(dtStr, dtCh))==false)
	{
		alert("Please enter a valid date")
		return false
	}
	return true
}

function checkDate(mytxtDate) 
{
	var myDate=mytxtDate.value
    var tmpDate="";
    var yR ="";
    var dateLen =0;
	
    if(myDate=="") return false;//return false;
	
    tmpDate = removeSC(myDate, ".");
    tmpDate = removeSC(tmpDate, "-");
    tmpDate = removeSC(tmpDate, "/");

	dateLen =tmpDate.length;
	if (dateLen == 3 )
	{
		yR = "/200"+tmpDate.substr(2, 1);
	}
	else if (dateLen == 8 )
	{
		yR = "/" +tmpDate.substr(4, 4);
	}
	else if (dateLen == 7 )
	{
		yR = "/"+tmpDate.substr(3, 4);
	}
	else
	{
		if (tmpDate.substr(tmpDate.length-2, 2) > 50)
			yR = "/19"+tmpDate.substr(tmpDate.length-2 ,2);
		else
			yR = "/20"+tmpDate.substr(tmpDate.length-2 ,2);
	}   

	switch (dateLen)
	{
		case 3:
			tmpDate = "0"+tmpDate.substr(0,1)+"/0"+tmpDate.substr(1, 1)+yR;
			break;
		case 4:
			tmpDate = "0"+tmpDate.substr(0, 1)+"/0"+tmpDate.substr(1, 1)+yR;
			break;
		case 5:
		case 7:
			if (tmpDate.substr(2, 1) > 12 )
				tmpDate = 
				tmpDate.substr(0, 2)+"/0"+tmpDate.substr(2, 1)+yR;
			else
				tmpDate ="0"+tmpDate.substr(0, 1)+"/"+tmpDate.substr(1, 2)+yR;
			break;	
		case 6:
			tmpDate =tmpDate.substr(0, 2)+"/"+tmpDate.substr(2, 2)+yR;
			break;
		case 8:
			tmpDate = tmpDate.substr(0, 2)+"/"+tmpDate.substr( 2, 2)+yR;
			break;
	}
	if (isDate(tmpDate))
	{
		mytxtDate.value=tmpDate;
		return true;
	}
	else
	{
		//mytxtDate.focus();
		mytxtDate.select();
		return false;
	} 			
}

function removeSC(myDate , SC)
{
   	var myArr="";
    var i=0;
	var myTmp ="";
    myArr = myDate.split(SC);
    if (myArr.length > 1 )
	{
        for (i = 0; i <= myArr.length-1; i++ )
		{
			if ((myArr[i].length) == 1 )
			{
                myTmp = myTmp.concat("0",myArr[i]);
			}
            else if (myArr[i].length == 3 || myArr[i].length == 5 || myArr[i].length == 6) 
			{
                myTmp = myTmp.concat("0",myArr[i]);
			}
            else
			{
                myTmp = myTmp.concat(myArr[i]);
			}
		}
		return myTmp;
	}
    else
	{
		return myDate;
	}
}

function numvalidation(txtvalue)
{
	var checkOK = "0123456789/-";
	var checkStr = txtvalue.value;
	var allValid = true;
	for (i = 0;  i < checkStr.length;  i++)
	{
		ch = checkStr.charAt(i);
		for (j = 0;  j < checkOK.length;  j++)
		if (ch == checkOK.charAt(j))
		break;
		if (j == checkOK.length)
		{
			allValid = false;
			break;
		}
	}
	if (!allValid)
	{
		alert("Please enter a date.");
		//txtvalue.focus();
		txtvalue.select();
		return (false);
	}
	else
	{
		return checkDate(txtvalue);
		//txtvalue.focus();
		txtvalue.select();
		return (false);
	}
}



function FloatCheck(e,v)
{
var keynum
var keychar
var x
var i=0
var lastchar
var flag=false

if(window.event) // IE
		{
		keynum = e.keyCode
		x=v
		}
else if(e.which) // Netscape/Firefox/Opera
		{
		keynum = e.which
		x=v
		}
		
keychar = String.fromCharCode(keynum)
numcheck = /\d/
if(x=="" && keychar==".")
	return !numcheck.test(0)
else
{
		if(x=="")
		{	
			if (keynum>=48 && keynum<=57)
				return numcheck.test(keychar)
			else if(keynum==46 )
				return !numcheck.test(keychar)
			else 
				return !numcheck.test(0)
		}
		else
		{   
			for(i=0;i<x.length;i++)
			{
				if(x.substr(i,1)==".")
				{
					flag=true
					{break}
				}
			}
			if(flag==true && keychar==".")
			{
				return !numcheck.test(0)
			}
			else
			{
				if (keynum>=48 && keynum<=57)
					return numcheck.test(keychar)
				else if(keynum==46 )
					return !numcheck.test(keychar)
				else 
					return !numcheck.test(0)
			}
		}
	 }
}

//=======================================================================================================
//function for comparison of Dates (used in DIC SSI)
//=======================================================================================================
function DateConversionForComparison(DateTyped)//Fn splits the current date and entered date, then convert to mm/dd/yy format 
{	
	var Today;
	var value1;
	var value2;
	var Today= new Date();
	var CmpDt= new Date();
	
	var enteredDate=DateTyped.value;//for getting the value of entered date	//alert(enteredDate);
	var date1=enteredDate.substring(0,enteredDate.indexOf("/"));
	var month1=enteredDate.substring(enteredDate.indexOf("/")+1,enteredDate.lastIndexOf("/"));
	var year1=enteredDate.substring(enteredDate.lastIndexOf("/")+1,enteredDate.length);
	
	var IntDay=parseFloat(date1)
	var IntMonth=parseFloat(month1)
	IntMonth-=1;
	var IntYear=parseFloat(year1)
	
	CmpDt.setDate(IntDay);
	CmpDt.setMonth(IntMonth); // January = 0
	CmpDt.setFullYear(IntYear); 
	
	if(CmpDt > Today)
	{
		alert("Date You are Entered is not accepted")
		DateTyped.focus();
		return false
	}
	else return false
}

function compareTwoDates(value1,value2,DateTyped)
{
	var date1,date2;
	var month1,month2;
	var year1,year2;
	var ret;
	
   month1=value1.substring(0,value1.indexOf("/"));
   date1=value1.substring(value1.indexOf("/")+1,value1.lastIndexOf("/"));
   year1=value1.substring(value1.lastIndexOf("/")+1, value1.length);
   
   month2=value2.substring(0,value2.indexOf("/"));
   date2=value2.substring(value2.indexOf("/")+1,value2.lastIndexOf("/"));
   year2=value2.substring(value2.lastIndexOf("/")+1,value2.length);
   
     
   if(year1<=year2) var retYear=1;
   else if(year1>year2) var retYear=-1;
   
   if(retYear==1)
   {
     if(year1==year2)
	 {	
		if(month1<=month2) var retMonth=1;
   		else if(month1>month2) var retMonth=-1;
	 }	
	 else //if(year1<year2) 
	 {	alert("In Month");
	 	var retMonth=1;
	 }	
   }
  
   if(retMonth==1)
   {
     if(month1==month2)
	    if(date1<=date2) var retDate=1;
   	 	else if(date1>date2) var retDate=-1;
	 else 
	   if(year1<year2) var retDate=1;		
   } 
     
   if(retYear==1)
   {	//alert("Year Valid");
   		if(retMonth==1)
		{ //alert("Month Valid");
			if(retDate==1)
			{	//alert("Date Valid");
				return true;
			}	
			else
			{
				alert("Date You are Entered is not accepted");
				DateTyped.focus();
				return false;
			}
			return true;
		}
		else 
		{
			alert("Date You are Entered is not accepted");
			DateTyped.focus();
			return false;
	   	}
	}
	else 
	{
		alert("Date You are Entered is not accepted");
		DateTyped.focus();
		return false;
	}
}

function emailvalidation(name)
{
	val=name.value
	if(val)
	{
		var l=val.length
		if(l<5)
		{
			alert("Please Enter a Valid Email")
			name.focus()
			return false
		}
		else
		{
			var FC=val.substring(0,1)
			var posiAt=val.indexOf('@');
			var posiDot=val.indexOf('.');
			if(posiAt && posiDot && posiDot!=posiAt+1 && posiAt!=posiDot+1 && posiDot!=posiAt-1 && posiAt!=posiDot-1 && posiDot!=1 && posiAt!=1 && posiDot!=l-1 && posiAt!=l-1 && posiAt<posiDot)
			{
				return true
			}
			else
			{
				alert("Please Enter a Valid Email")
				name.focus()
				return false
			}
			return true
		}
	}
	else return true
}
function FloatCheck(e,v)
{
var keynum
var keychar
var x
var i=0
var lastchar
var flag=false

if(window.event) // IE
		{
		keynum = e.keyCode
		x=v
		}
else if(e.which) // Netscape/Firefox/Opera
		{
		keynum = e.which
		x=v
		}
		
keychar = String.fromCharCode(keynum)
numcheck = /\d/

if(x=="" && keychar==".")
	return !numcheck.test(0)
else
{
		if(x=="")
		{	
			if (keynum>=48 && keynum<=57)
				return numcheck.test(keychar)
			else if(keynum==46 )
				return !numcheck.test(keychar)
			else 
				return !numcheck.test(0)
		}
		else
		{   
			for(i=0;i<x.length;i++)
			{
				if(x.substr(i,1)==".")
				{
					flag=true
					{break}
				}
			}
			if(flag==true && keychar==".")
			{
				return !numcheck.test(0)
			}
			else
			{
				if (keynum>=48 && keynum<=57)
					return numcheck.test(keychar)
				else if(keynum==46 )
					return !numcheck.test(keychar)
				else if(keynum==8 )
					return !numcheck.test(keychar)
				else 
					return !numcheck.test(0)
			}
		}
	}
}
</script>					
	
