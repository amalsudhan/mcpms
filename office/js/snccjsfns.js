<script>
function  dateDifference(date1,date2)
{
			date1 = new Date(getJsDate(date1));
			date2 = new Date(getJsDate(date2));
			var timeDiff = Math.abs(date1.getTime() - date2.getTime());
			var diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24)); 
			return(diffDays);
}
function getJsDate(date_string)
{
		year = date_string.substr(6,4);
		mnth = date_string.substr(3,2);
		day = date_string.substr(0,2);
		dt = year+'/'+mnth+'/'+day;
		return (dt);
}


function pad (str, max) {
  return str.length < max ? pad("0" + str, max) : str;
}
function normalizeYear(year){
    // Century fix
    var YEARS_AHEAD = 20;
    if (year<100){
        var nowYear = new Date().getFullYear();
        year += Math.floor(nowYear/100)*100;
        if (year > nowYear + YEARS_AHEAD){
            year -= 100;
        } else if (year <= nowYear - 100 + YEARS_AHEAD) {
            year += 100;
        }
    }
    return year;
}

function checkExp(element,date){
    var match=date.match(/^\s*(0?[1-9]|1[0-2])\-(\d\d|\d{4})\s*$/); 
    if (!match){
        alert('Expiration date format is invalid!!\n          Expiration date format :- MM-YYYY ')
        return;
    }
    var exp = new Date(normalizeYear(1*match[2]),1*match[1]-1,1).valueOf();
    var now=new Date();
    var currMonth = new Date(now.getFullYear(),now.getMonth(),1).valueOf();
    if (exp<=currMonth){
        alert('Expired');
		element.value = "";
		element.focus();
		return;
    } else {
		var mnth =  match[1];
		mnth = pad(mnth,2);
		yr = normalizeYear(1*match[2]);
		expiry = mnth+'-'+yr;
		element.value = expiry;
		return;
    };
}


function delCnfm()
{
	var cfn=confirm("Do you want to Delete?");
	if(cfn==true) return true;
	else return false;
}
function stringchknum(element)
{
	//alert('hai');
	value=element.value.trim();
	if (isNaN(value))
	{
		element.value="";
		alert("Only Numbers are Possible");
		element.focus();
		return false;
	}
	else
	{
		return true;
	}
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
	else if(e.which) // Netscape/Firefox/Opera
	{
		keynum=e.which;
	}
	keychar=String.fromCharCode(keynum);
	numcheck=/\d/;
	if((keynum>=32 && keynum<=47) || (keynum>=58 && keynum<=126)) 
		return false;
	else
		return true;
}

function BlockGo()
{
	alert("Select Office Category, District and Office Name");
	return false;
}

function checkchar(e)
{
	var keynum,keychar,regexp,regexpsla,r1,r2,r3,r4,r5,r6,r7
	
	if(window.event) // IE
	{
	keynum = e.keyCode
	}
	else if(e.which) // Netscape/Firefox/Opera
	{
	keynum = e.which
	}

	keychar=String.fromCharCode(keynum)
	regexp=/'/
	regexpsla=/\\/
	r1=/>/
	r2=/\//
	r3=/\|/
	r4=/\~/
	r5=/\"/;
	r6=/\(/;
	r7=/\)/;
	
	return !regexp.test(keychar) && !regexpsla.test(keychar) && !r1.test(keychar) && !r2.test(keychar) && !r3.test(keychar) && !r4.test(keychar) && !r5.test(keychar) && !r6.test(keychar) && !r7.test(keychar)
}

function splchar_validation(txtvalue) //for accounting
{
		///alert(txtvalue
	var checkOK = " 1234567890./";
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
		alert("Please enter only Valid characters.");
		txtvalue.select();
		txtvalue.value="";
		txtvalue.focus();
		txtvalue.select();
		return false;
	}
	else
	return true;
}

function noSingleQuotes(e)
{
	var keynum
	var keychar
	var regexp
	var ex
	
	if(window.event) // IE
	{
	keynum = e.keyCode
	}
	else if(e.which) // Netscape/Firefox/Opera
	{
	keynum = e.which
	}
	keychar=String.fromCharCode(keynum)
	regexp=/'/
//	regexpsla=/\\/  && !regexpsla.test(keychar)
	return !regexp.test(keychar) 
}
 
function onlydate(e)
{    
    //alert(e);
	var keynum
	var keychar
	var numcheck
	
	if(window.event) // IE
	{
	keynum = e.keyCode
	}
	else if(e.which) // Netscape/Firefox/Opera
	{
	keynum = e.which
	}
	//alert(keynum)
	keychar = String.fromCharCode(keynum)
	numcheck = /\d/
	if(keynum==47 || keynum==45 || keynum==8 || keynum==undefined)
		return !numcheck.test(keychar)
	else
		return numcheck.test(keychar)
}

function textRareavalidation(element, maxvalue)
{
	var q = eval("document.frm."+element+".value.length");
	var r = q - maxvalue;
	var msg = "Please Enter only "+ maxvalue+" characters";
	if (q > maxvalue) 
	{
		//alert(msg);
		"document.frm."+element+".focus()";
		return false;
	}
}
//function to avoid single quotes and space 
//=======================================================================================================
function noSingleQuotesSpace(e)
{
	var keynum
	var keychar
	var regexp
	var spexp
	
	if(window.event) // IE
	{
	keynum = e.keyCode
	}
	else if(e.which) // Netscape/Firefox/Opera
	{
	keynum = e.which
	}
	keychar=String.fromCharCode(keynum)
	regexp=/'/
	spexp=/ /
	return !(regexp.test(keychar) || spexp.test(keychar))
}	

function FloatCheck(e,v) //onKeyPress="return FloatCheck(event,this.value)"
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
				else if(keynum==46  )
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
				if(flag==true && keychar=="." )
				{
					return !numcheck.test(0)
				}
				else
				{
					if (keynum>=48 && keynum<=57 )
						return numcheck.test(keychar)
					else if(keynum==46 || keynum==8 )
						return !numcheck.test(keychar)
					else 
						return !numcheck.test(0)
				}
			}
		}
}


//=======================================================================================================
function FloatChecknew(e,v)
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
				else if(keynum==46 || keynum==8)
					return !numcheck.test(keychar)
				else 
					return !numcheck.test(0)
			}
		}
	}
}

var dtCh="/";
var minYear=1500;
var maxYear=2550;

function isInteger(s)
{
	var i;
    for (i = 0; i < s.length; i++){   
        // Check that current character is number.
        var c = s.charAt(i);
        if (((c < "0") || (c > "9"))) return false;
    }
    // All characters are numbers.
    return true;
}

function stripCharsInBag(s,bag)
{

	var i;
    var returnString ="";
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

function isDate(dtStr,mytxtDate)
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
	if (dtStr.indexOf(dtCh,pos2+1)!=-1 || isInteger(stripCharsInBag(dtStr,dtCh))==false)
	{
		var textcle=mytxtDate.id;
		alert("Please enter a valid date ");
		//alert(textcle);
		document.getElementById(textcle).value='';
		document.getElementById(textcle).focus();
		//mytxtDate.textcle.focus();
		//mytxtDate.value="";
		//mytxtDate.focus();
		return false
	}

	if (pos1==-1 || pos2==-1)
	{
		alert("The date format should be : dd/mm/yyyy")
		mytxtDate.value="";
		mytxtDate.focus();
		return false
	}
	if (strMonth.length<1 || month<1 || month>12)
	{
		alert("Please enter a valid month")
		mytxtDate.value="";
		mytxtDate.focus();
		return false
	}
	if (strDay.length<1 || day<1 || day>31 || (month==2 && day>daysInFebruary(year)) || day > daysInMonth[month]){
		alert("Please enter a valid day")
		mytxtDate.value="";
		mytxtDate.focus();
		return false
	}
	if (strYear.length != 4 || year==0 || year<minYear || year>maxYear)
	{
		alert("Please enter a valid year")
		mytxtDate.value="";
		mytxtDate.focus();
		return false
	}
	return true
}



function checkDate(mytxtDate) 
{
		//alert("hi");
	//var mytxtDate=document.getElementById(valuss);
	//alert(mytxtDate);
		var myDate=mytxtDate.value;
		var tmpDate="";
		var yR ="";
		var dateLen =0;
		
	/*if(myDate=="") 
	   {
		  // alert("Please enter a date")
		   //mytxtDate.focus();
		  // return false;
	   }
	   else*/
	   //
	   if(myDate!="") 
	   {	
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
						tmpDate = tmpDate.substr(0, 2)+"/0"+tmpDate.substr(2, 1)+yR;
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
			if (isDate(tmpDate,mytxtDate))
			{
				mytxtDate.value=tmpDate;
				//var age=DateDiff("yyyy",#2/28/03#,#2/28/06#)
				return true;
			}
			else
			{
				mytxtDate.focus();
					//alert ("yy");
				return false;
			} 
		}
}

function ValidateForm1(frm,txtDate1)
{

	var dt=eval("frm."+txtDate1.name);
	if (isDate(dt.value)==false)
	{
		dt.focus()
		return false
	}
    return true
 }
 
 function ValidateForm2(frm,txtDate2)
{
	var dt1=eval("frm."+txtDate2.name);
	if (isDate(dt1.value)==false)
	{
		dt1.focus()
		return false
	}
    return true
 }
 
function removeSC(myDate , SC)
{
   	var myArr="";
    var i=0;
	var myTmp ="";
    myTmp = "";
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

function OnlyMaxChars(e,maxchr,str)
{
	var keynum
	var keychar
	var numcheck
	var len=0;

	if(window.event) // IE
	{
		keynum = e.keyCode
	}
	else if(e.which) // Netscape/Firefox/Opera
	{
		keynum = e.which
	}
	keychar = String.fromCharCode(keynum)
	//var str=name.value
	if(str) var len=parseInt(str.length)
	if(maxchr<=len) return false
	else
	{
		regexp=/'/
		return !regexp.test(keychar)
	}
}

function cmpdates(D1,D2,val)
{
	Date1=D1.value;
    Date2=D2;
  //  var date1,date2;
	var month1,month2;
	//alert(Date1);
	//alert(Date2);

	var year1,year2;
	var ret;
    //alert("date1 is "+Date1);
   date1=Date1.substring(0,Date1.indexOf("/"));

    month1=Date1.substring(Date1.indexOf("/")+1,Date1.lastIndexOf("/"));
    year1=Date1.substring(Date1.lastIndexOf("/")+1, Date1.length);
   
    date2=Date2.substring(0,Date2.indexOf("/"));
    month2=Date2.substring(Date2.indexOf("/")+1,Date2.lastIndexOf("/"));
    year2=Date2.substring(Date2.lastIndexOf("/")+1,Date2.length);
	
	date1=parseFloat(date1);
	month1=parseFloat(month1);
	year1=parseFloat(year1);
	
	date2=parseFloat(date2);
	month2=parseFloat(month2);
	year2=parseFloat(year2);
	var curdate =getcurrentdate();
	//alert("curdate........"+curdate);
	
	if(year1>year2)
	{
	// if(val==1)  alert("Date of Birth ");
	// else
	 alert("Enter valid date");
		ret = 0 ;
		D1.value=curdate;
		D1.focus();

	}
	else
	{
		if(year1==year2)
		{
			if(month1>month2) 
		    {
				ret = 0 ;
			    alert("Enter valid date");
		D1.value=curdate;
		D1.focus();
			}

			else if(month1==month2)
			{
				if(date1>date2)
				{
					ret = 0 ;
					alert("Enter valid date");
							D1.value=curdate;
		                 D1.focus();

				}
				else ret = 1 ;
			}
			else ret = 1 ;
		}
		else ret = 1 ;
	}
	return (ret);
}
///Email Validation
function echeck(str,idemail) {

		var at="@"
		var dot="."
		var lat=str.indexOf(at)
		var lstr=str.length
		var ldot=str.indexOf(dot)
		if (str.indexOf(at)==-1){
			document.getElementById(idemail).value="";
		   	alert("Invalid E-mail ID")
		    return false
		}

		if (str.indexOf(at)==-1 || str.indexOf(at)==0 || str.indexOf(at)==lstr){
			document.getElementById(idemail).value="";
		  	alert("Invalid E-mail ID")
		  	return false
		}

		if (str.indexOf(dot)==-1 || str.indexOf(dot)==0 || str.indexOf(dot)==lstr){
			document.getElementById(idemail).value="";
		    alert("Invalid E-mail ID")
		    return false
		}

		 if (str.indexOf(at,(lat+1))!=-1){
			document.getElementById(idemail).value="";
		    alert("Invalid E-mail ID")
		    return false
		 }

		 if (str.substring(lat-1,lat)==dot || str.substring(lat+1,lat+2)==dot){
			document.getElementById(idemail).value="";
		    alert("Invalid E-mail ID")
		    return false
		 }

		 if (str.indexOf(dot,(lat+2))==-1){
			document.getElementById(idemail).value="";
		    alert("Invalid E-mail ID")
		    return false
		 }
		
		 if (str.indexOf(" ")!=-1){
			document.getElementById(idemail).value="";
		    alert("Invalid E-mail ID")
		    return false
		 }

 		 return true					
	}

function EmailValidation(mailvalu){
	
	mailval=document.getElementById(mailvalu);
	var emailID=mailval.value;
	if ((emailID==null)||(emailID=="")){
		alert("Please Enter your Email ID")
		mailval.focus()
		return false
	}
	else
	if (echeck(emailID,mailvalu)==false){
		mailval.value=""
		mailval.focus()
		return false
	}
	else
	return true
 }

function floattype(e)
{
	//alert(e);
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
	else if(keynum==8)
		return true;
	else
		return false;
	//return (numcheck.test(keychar) || dotcheck.test(keychar));	
	//return numcheck.test(keychar);
}
////////////////////////////////
/////

/**
 * DHTML phone number validation script. Courtesy of SmartWebby.com (http://www.smartwebby.com/dhtml/)
 */

// Declaring required variables
var digits = "0123456789";
// non-digit characters which are allowed in phone numbers
var phoneNumberDelimiters = "()- ";
// characters which are allowed in international phone numbers
// (a leading + is OK)
var validWorldPhoneChars = phoneNumberDelimiters + "+";
// Minimum no of digits in an international phone no.
var minDigitsInIPhoneNumber = 7;

function isPhoneInteger(s)
{   var i;
    for (i = 0; i < s.length; i++)
    {   
        // Check that current character is number.
        var c = s.charAt(i);
        if (((c < "0") || (c > "9"))) return false;
    }
    // All characters are numbers.
    return true;
}
function trim(s)
{   var i;
    var returnString = "";
    // Search through string's characters one by one.
    // If character is not a whitespace, append to returnString.
    for (i = 0; i < s.length; i++)
    {   
        // Check that current character isn't whitespace.
        var c = s.charAt(i);
        if (c != " ") returnString += c;
    }
    return returnString;
}
function stripCharsInBag(s, bag)
{   var i;
    var returnString = "";
    // Search through string's characters one by one.
    // If character is not in bag, append to returnString.
    for (i = 0; i < s.length; i++)
    {   
        // Check that current character isn't whitespace.
        var c = s.charAt(i);
        if (bag.indexOf(c) == -1) returnString += c;
    }
    return returnString;
}

function checkInternationalPhone(strPhone){
var bracket=3
strPhone=trim(strPhone)
if(strPhone.indexOf("+")>1) return false
if(strPhone.indexOf("-")!=-1)bracket=bracket+1
if(strPhone.indexOf("(")!=-1 && strPhone.indexOf("(")>bracket)return false
var brchr=strPhone.indexOf("(")
if(strPhone.indexOf("(")!=-1 && strPhone.charAt(brchr+2)!=")")return false
if(strPhone.indexOf("(")==-1 && strPhone.indexOf(")")!=-1)return false
s=stripCharsInBag(strPhone,validWorldPhoneChars);
return (isPhoneInteger(s) && s.length >= minDigitsInIPhoneNumber);
}

function ValidatePhone(s){
	var Phone=document.getElementById(s);
	
	if ((Phone.value==null)||(Phone.value=="")){
		alert("Please Enter your Phone Number")
		Phone.focus()
		return false
	}
	if (checkInternationalPhone(Phone.value)==false){
		alert("Please Enter a Valid Phone Number")
		Phone.value=""
		Phone.focus()
		return false
	}
	return true
 }
 function sbtForm(page,val,totalrec)
{
	
	var recno=parseInt(document.frm.txtEntVal.value)
	//alert (totalrec);
	if(!recno) return false
	else if(!totalrec) return false
	else if(val=="next" || val=="last")
	{
		if(recno>totalrec)
		{
			alert("There are only "+totalrec+" Records")
			return false
		}
		else
		{
			document.frm.action=page+"?gloSel="+val
			document.frm.submit()
		}
	}
	else
	{
		document.frm.action=page+"?gloSel="+val
		document.frm.submit()
		//alert ("hai");
	}
}

// Current date  in javascript
function getcurrentdate()
{
	var today = new Date();
	var dd = today.getDate();
	var mm = today.getMonth()+1; //January is 0!
	var yyyy = today.getFullYear();
	if(dd<10){
		dd='0'+dd
	} 
	if(mm<10){
		mm='0'+mm
	} 
	var today = dd+'/'+mm+'/'+yyyy;
	return(today);
	//alert("today...."+today);
}
</script>