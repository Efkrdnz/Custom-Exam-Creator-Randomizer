<?php
session_destroy();
if (isset($_POST['login'])) {
    $response = User::login($_POST['email'],$_POST['password']);
    damp($response);
}

require view('login');