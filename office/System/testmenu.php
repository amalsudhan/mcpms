<?
//CREATE THE MAIN MENU
include("commonfns.php");
function mainmenu($moduleid)
{
    $connection=dbconnect();
	$sql="select * from archives.mainmenu where moduleid=$moduleid and activeflag=1 order by mainmenuid";  
	$sql1=pg_query($connection,$sql);
	while($row=pg_fetch_array($sql1))
		{
			print("<li>");
			print("<a  title=\"".$row["mainmenuname"]."\">");
			print($row["mainmenuname"]);
			print("</a>");
			submenu($row["mainmenuid"],$moduleid);
			print("</li>");
	    }	
		return;
}
//CREATE THE SUB MENU
function submenu($menuid ,$moduleid)
{
   $connection=dbconnect();
	global $giveall;
	
	$sql="select * from archives.submenu where mainmenuid=$menuid and moduleid=$moduleid order by submenuid";
	$sql1=pg_query($connection,$sql);
	$num=pg_num_rows($sql1);
	if($num>0)
	{
		print("<ul>");
		while($row=pg_fetch_array($sql1))
		{
			print("<li>");
			if ($row["submenuid"]=="")
				print("<a title=\"".$row["submenuid"]."\">");
			else
			{
			    print("<a href=\"".$row["submenuname"]."\" title=\"".$row["submenuname"]."\" target=\"index\">");
			}
			print($row["submenuname"]);
			print("</a>");
			submenu($row["submenuid"],$moduleid);
			print("</li>");
	}
	print("</ul>");
	}
	return;
}
?>
<script src="Menu/utils/utils.js" type="text/javascript"></script>
<script src="Menu/src/menu.js" type="text/javascript"></script>
<link href="Menu/themes/zapatec_theme.css" rel="stylesheet" />
<?php
$mymoduleid=4;
			//CREATE THE MENUS
			print("<ul id=\"designMenu\" >");
			mainmenu($mymoduleid);
			print("<div >");
			print("</ul>");

		?>
	          <!-- The Javascript code to initiate the menu -->
        <script type="text/javascript">
            var myMenu = new Zapatec.Menu("designMenu", {
               /*onClick: true,
               drag: false,
                scrollWithWindow: true,
                dropShadow: 0,
                glide: false,
                fade: true,
                slide: true,
                wipe: true,
                unfurl: true,
				vertical: false */
            });
        </script>


