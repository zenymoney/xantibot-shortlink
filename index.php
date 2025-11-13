<?php
require_once('xantibot.pw.php');
$template = file_get_contents("template.html");

if(!isset($_GET['keyname']) || $_GET['keyname'] == ''){
    $template = str_replace('{title}' , 'Link expired' , $template);
    $template = str_replace('{title_x}' , 'Link expired' , $template);
    echo $template;
    die();
}

if($_GET['keyname'] == 'index.php'){
    die("it's works");
}


$XAntibot   = new XAntibot($apiKey , $_GET['keyname']);
$respons    = $XAntibot->check();

if($respons['status'] == 'error'){
    $template = str_replace('{title}' , $respons['status'] , $template);
    $template = str_replace('{title_x}' , $respons['message'] , $template);
    echo $template;
    die();
}
if($respons['status'] == 'expired'){
    $template = str_replace('{title}' , $respons['status'] , $template);
    $template = str_replace('{title_x}' , $respons['message'] , $template);
    echo $template;
    die();
}
if($respons['status'] == 'limit_reached'){
    $template = str_replace('{title}' , $respons['status'] , $template);
    $template = str_replace('{title_x}' , $respons['message'] , $template);
    echo $template;
    die();
}
if($respons['status'] == 'link_expired'){
    $template = str_replace('{title}' , $respons['status'] , $template);
    $template = str_replace('{title_x}' , $respons['message'] , $template);
    echo $template;
    die();
}
if($respons['status'] == 'success'){
    if( $respons['data']['is_blocked'] == 1){
        $template = str_replace('{title}' , 'Bot Detection - '.$respons['data']['reason'] , $template);
        $template = str_replace('{title_x}' , $respons['data']['reason'] , $template);
        echo $template;
        die();
    }
    if( $respons['data']['is_blocked'] == 0){
        $XAntibot->redirect($respons['data']['url_landing']);
    }
}























