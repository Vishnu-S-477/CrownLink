<?php

session_start();

$temp = file_get_contents('php://input');
$data = json_decode($temp,true);

$_SESSION['firstPassword'] = (!empty($data['firstPassword'])) ? $data['firstPassword'] : "";

$_SESSION['lastPassword'] = (!empty($data['lastPassword'])) ? $data['lastPassword'] : "";

if($_SESSION['firstPassword'] && $_SESSION['lastPassword']){
    if($_SESSION['firstPassword'] == $_SESSION['lastPassword']){
        $result = json_encode([
            'status' => '200'
        ]);
        echo($result);
    }
    else{
        $result = json_encode([
            'status' => '400'
        ]);
        echo($result);
    }
}
else{
    $result = json_encode([
        'status' => '400'
    ]);
    echo($result);
}