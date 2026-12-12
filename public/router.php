<?php
// Router hanya untuk server pengembangan PHP CLI. Hosting Apache/Nginx tidak memakainya.
if(PHP_SAPI!=='cli-server'){http_response_code(404);exit;}
$path=rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)??'/');
if(str_contains($path,"\0") || preg_match('~(^|/)\.~',$path)){http_response_code(404);exit('Tidak ditemukan.');}
$root=realpath(__DIR__);
$file=realpath(__DIR__.$path);
if($file===false || ($file!==$root && !str_starts_with($file,$root.DIRECTORY_SEPARATOR))){http_response_code(404);exit('Tidak ditemukan.');}
if(is_dir($file)&&!is_file($file.'/index.php')&&!is_file($file.'/index.html')){http_response_code(404);exit('Tidak ditemukan.');}
return false;
