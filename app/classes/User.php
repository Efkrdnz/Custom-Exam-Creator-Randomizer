<?php

class User
{
    public static function user_exits($email){
        global $db;
        $query = $db->prepare("SELECT * FROM users WHERE email=:email");
        $query ->execute([
            'email' => $email
        ]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public static function login($email,$password){

        $response = self::user_exits($email);

        if (@$response['password'] === md5($password)){
            $_SESSION['user_id'] = $response['id'];
            $_SESSION['user_email'] = $response['email'];
            $_SESSION['username'] = $response['username'];
            $message['icon'] = "success";
            $message['title'] = "Successful";
            $message['text'] = "You have successfully logged in.";
            $message['location'] = "exam?get=A1-1";
        }else{
            $message['icon'] = "eror";
            $message['title'] = "Error";
            $message['text'] = "Incorrect username or password";
            $message['location'] = "login";
        }
        return json_encode($message);
    }

}