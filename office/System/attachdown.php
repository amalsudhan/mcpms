<?php
if(!isset($_SESSION)) session_start();
//include("../dbconnect.php");
$filename=$_REQUEST['attnam'];
$actual=$_REQUEST['actual'];
if(!$actual) $actual=$filename;
$actual= str_replace(" ", "", $actual);
if($filename)
{
	$filepath=$filename;
	$fp= fopen($filepath, 'r');
	$filesize=filesize($filepath);
	$i=(int)$filesize/4096;
	$j=$filesize%4096;
	$filetype=filetype($filepath);
	//echo $filetype;
	header("Content-Disposition: attachment; filename=$actual");
	header("Content-length: $filesize");
	header("Content-type: $filetype");
	for($count=0;$count<$i;$count++)
	{
		$content= fread($fp, 4096);
		echo $content;
	}
	if($j!=0)
	{
		$content= fread($fp, $j);
		echo $content;
	}
	fclose($fp);
}
?>