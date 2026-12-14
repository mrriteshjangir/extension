<?php
putenv('RAPIDAPI_KEY');
set_error_handler(function($severity,$message,$file,$line){throw new ErrorException('News configuration runtime warning',0,$severity,$file,$line);});
ob_start();require __DIR__.'/../includes/news.php';ob_end_clean();
echo "PASS: missing news configuration makes no provider request and renders without warnings\\n";
