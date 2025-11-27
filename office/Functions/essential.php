<?php
if(!$_SESSION)
session_start();
else session_regenerate_id();
set_time_limit(0);

function filter_pval($str)
{
	return($str);
}
?>