<?php

// Get local system (server) IP address
$local_ip = $_SERVER['SERVER_ADDR']; // or gethostname() to get the hostname

// If you want the client's IP address (from the request), use:
$client_ip = $_SERVER['REMOTE_ADDR'];

// If running locally or in development environment, you can print it
echo "Local System IP: " . $local_ip;
echo "Client IP: " . $client_ip;
?>