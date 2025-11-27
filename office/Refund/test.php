<?php
// outputs the username that owns the running php/httpd process
// (on a system with the "whoami" executable in the path)
//echo exec('lp -o media=Custom.210x101mm billrpt.pdf');
echo exec('date');
echo exec('time');
echo exec('free');
echo exec('lpstat -p -d');
?>