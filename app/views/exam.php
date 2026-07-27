<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Exam System</title>
    <link rel="shortcut icon" href="public/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="<?= public_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('css/buttons.dataTables.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('css/fontawesome6/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= public_url('css/main.css') ?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- (Optional) Latest compiled and minified JavaScript translation files -->
    <link href="//fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <style>
        .regular {
            font-size: 18px;
            font-family: "Open Sans", sans-serif;
            font-family-monospace: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }

        .small {
            font-size: 15px;
            font-family: "Open Sans", sans-serif;
            font-family-monospace: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }
    </style>
</head>
<body style="background-color:#f7f7f7;">

<div class="container-fluid bg-light pt-5 p-3 small animate__animated animate__fadeIn mx-auto">
    <div class="row">
    </div>
    <form action="" method="dialog">
        <div class="row">
            <div class="col-md-12">
                <div class="card mt-4">

                    <header class="card-body align-items-center ">
                        <h6 class="card-header-title text-custom mt-1 mb-3"><?= $question['code'].") ".$question['question'] ?></h6>
                        <div class="row mt-1">
                            <?php foreach ($question['options'] as $option): ?>
                                <div class="col-lg-12">
                                    <input type="radio" id="option<?= $option['id'] ?>" name="option" value="<?= $option['id'] ?>">
                                    <label for="option<?= $option['id'] ?>"><?= $option['optionContent'] ?><br></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="row mt-1 text-center">
                            <div class="col-md-12 mb-3 mt-3 "><span style="font-weight: bold" id="description"></span></div>
                        </div>
                    </header>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-sm btn-custom mt-1" id="reply" name="save" value="1">Approve</button>
        <a href="<?= site_url('exam') ?>?get=<?= isset($_GET['get']) ? $_GET['get'] : "A1" ?>" style="color:white;" type="submit" class="btn btn-sm btn-custom mt-1" name="save">Next</a>
   </form>
    <button type="submit" class="btn btn-sm btn-custom mt-1" id="finish" name="finish" value="1">Finish The Exam</button>
    <div class="row mt-1">
        <div class="col-md-6 mb-3 mt-3 "><span id="result"></span></div>
    </div>
</div>


<script src="<?= public_url('js/bootstrap.bundle.min.js') ?>"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="<?= public_url('js/md5.js') ?>"></script>
<script src="
https://cdn.jsdelivr.net/npm/sweetalert2@11.10.2/dist/sweetalert2.all.min.js
"></script>
<link href="
https://cdn.jsdelivr.net/npm/sweetalert2@11.10.2/dist/sweetalert2.min.css
" rel="stylesheet">
<script>
    document.getElementById("finish").onclick = function () {
        $.post("exam",{
            finish: 1
        }, function (result) {
            message = JSON.parse(result,false);
            Swal.fire(message['title'],message['text'],message['icon']).then(function () {
                window.location.href = message['location'];
            });
        })
    }

    document.getElementById("reply").onclick = function () {
        var option = document.forms[0];
        console.log(option);
        var txt = "";
        var i;
        for (i = 0; i < option.length; i++) {
            if (option[i].checked) {
                txt = txt + option[i].value;
            }
        }
        $.post("exam", {
            option: txt
        }, function (result) {
        })
    }



</script>
