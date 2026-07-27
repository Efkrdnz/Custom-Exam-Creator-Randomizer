<?php


//if ((intval(explode('-',session('lastGET'))[1])) > (intval(explode('-',get('get'))[1]))){
//header("Location: ".site_url('exam?get='.explode('-',$_GET['get'])[0].'-'.(intval(explode('-',session('lastGET'))[1]))));
//}
if (isset($_POST['option'])){
    if ($_POST['option'] == $_SESSION['correct']){
        $result = [1,$_SESSION['description']];
        $_SESSION['point'] = session('point') + 5;
    }else{
        $result = [0,$_SESSION['description'],Exam::get_correct($_SESSION['correct'])['optionContent']];
    }
    damp(json_encode($result,false));
}

if (post('finish')){
    $message['icon'] = "success";
    $message['title'] = "Successful";
    $message['text'] = "Your total score: ".session('point');
    $message['location'] = "login";
    damp(json_encode($message, false));
}

$codes = Exam::get_codes();
$question = Exam::get_random_options(isset($_GET['get']) ? $_GET['get'] : 'A1-1');

require view('exam');

$_SESSION['lastGET'] = $_GET['get'];