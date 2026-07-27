<?php

class Exam
{
    public static function get_random_question($get){
        global $db;
        $query = $db->prepare("SELECT * FROM question WHERE code LIKE 'A1%' ORDER BY RAND () LIMIT 1 ");
        $query->execute();
        return $query->fetch(PDO::FETCH_ASSOC);
    }
    public static function get_random_options($get){
        global $db;
        $question = self::get_random_question($get);
        $query = $db->prepare("SELECT * FROM options WHERE questionsId=:id");
        $query->execute([
            'id' => $question['id']
        ]);
        $options = $query->fetchAll(PDO::FETCH_ASSOC);
        foreach ($options as $option){
            if ($option['correctOption'] == 1){
                $_SESSION['correct'] = $option['id'];
            }
        }
        $_SESSION['description'] = $question['description'];
        shuffle($options);
        $random_question =[
            'question' => $question['question'],
            'code' => $question['code'],
            'options' => $options
        ];
        return $random_question;
    }
    public static function get_codes(){
        global $db;
        $query = $db->prepare("SELECT DISTINCT code FROM question ORDER BY code");
        $query->execute();
        $codes = $query->fetchAll(PDO::FETCH_ASSOC);
        $codes = array_map(function ($code) { return explode('-',$code['code'])[0]; }, $codes);
        return array_values(array_unique($codes));
    }
    public static function read_excel($file){
        if ( $xlsx = SimpleXLSX::parse($file) ) {
            $cols = $xlsx->rows();
            array_shift($cols);
            global $db;
            foreach ($cols as $col){
                $createQuestions = [
                    'question' => $col[1],
                    'description' => $col[7],
                    'code' => $col[0],
                ];
                $query = $db->prepare("INSERT INTO question SET question=:question,description=:description,code=:code");
                $query->execute($createQuestions);
                $lastId = $db->lastInsertId();
                for($i=2;$i<6;$i++){
                    $correct = 0;
                    if (strtolower($col[6]) == 'a' && $i==2){
                        $correct = 1;
                    }else if(strtolower($col[6]) == 'b' && $i==3){
                        $correct = 1;
                    }else if(strtolower($col[6]) == 'c' && $i==4){
                        $correct = 1;
                    }else if(strtolower($col[6]) == 'd' && $i==5){
                        $correct = 1;
                    }
                    $createOptions = [
                        'questionsId' => $lastId,
                        'optionContent' => $col[$i],
                        'correctOption' => $correct
                    ];
                    print_r($createOptions);
                    $query = $db->prepare("INSERT INTO options SET questionsId=:questionsId,optionContent=:optionContent,correctOption=:correctOption");
                    $query->execute($createOptions);
                }
            }
        } else {
            echo SimpleXLSX::parseError();
        }
    }
    public static function get_correct($id){
        global $db;
        $query = $db->prepare("SELECT * FROM options WHERE id=:id");
        $query->execute([
            'id' => $id
        ]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

}