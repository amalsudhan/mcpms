<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style25 {color: #000000}
-->
</style>
</head>

<body>
<table width="828" border="1">
  <tr>
    <td width="51"><span class="style25">Ref No:</span></td>
    <td width="168"><input type="text" name="ref_num" id="ref_num" value="<?php print($nextid); ?>" class="txtboxreadonly" maxlength="20" /></td>
    <td width="96"><span class="style25">Type:</span></td>
    <td width="168"><select name="sel_type" id="sel_type" onchange="cheque(sel_type)">
      <!--  <option value="0">select</option>
                     -->
      <option value="1" <?php if($type==1) print("selected"); ?>>Cheque</option>
      <option value="2" <?php if($type==2) print("selected"); ?>>DD</option>
    </select></td>
    <td width="108"></td>
    <td width="197"></td>
  </tr>
  <tr>
    <td><label id="id3" align="left">
                      <div align="left"><span class="style25">Type: </span></div>
                    </label></td>
    <td></td>
    <td><label id="cheqnumid" style="color: black"align="left"><div align="left">Cheque No:<span class="style26">*</span></div>
				    </label></td>
    <td><div id="text_cheq"><input type="text" name="chq_nmbr" id="chq_nmbr" class="txtbox"  maxlength="20"/></div>
					<div id="ddnoid" style="display:none"><input type="text" name="ddno" id="ddno" class="txtbox"  maxlength="20"/></div></td>
    <td><label id="cheqdtid" style="color: black" align="left">
                    <div align="left">Cheque date<span class="style26">*</span></div>
                    </label></td>
    <td><div id="cheqdt_textid">
                      <input type="text" name="cheque_date" id="cheque_date" value="" onKeyPress="return false" onChange="checkDate(this),cmpdates(this,document.frm.txtcurdate.value);" class="txtbox"  maxlength="10"><img src="../images/cal.gif" width="20" height="18" border="0" align="absmiddle" id="cal2"/>
                      <script type="text/javascript">
				Calendar.setup({
				inputField : "cheque_date",
				ifFormat : "%d/%m/%Y",
				button : "cal2"
				}); 
			</script></div></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>

</body>
</html>
