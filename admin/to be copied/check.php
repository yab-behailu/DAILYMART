<?php


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .chat_box,
        .msg_box {
            position: fixed;
            bottom: 0px;
            right: 20px;
            background: white;
            width: 250px;
            border-radius: 5px 5px 0px 0px;
        }

        .chat_box {
            z-index: 2;
        }

        .msg_box {

            width: 250px;
            /*height:200px;*/


            /*right:290px;*/
            bottom: -5px;
            z-index: 3;
        }

        .chat_head,
        .msg_head {
            background: #393e46;
            padding: 15px;
            color: white;
            border-radius: 5px 5px 0px 0px;
            cursor: pointer;
        }

        .chat_body,
        .msg_body {
            height: 400px;

        }

        .msg_body {
            height: 300px;
            overflow: auto;
            overflow-x: hidden;
        }

        .msg_head {
            background: #393e46;
        }

        .close {
            float: right;
            color: white;
        }

        .txt_msg {

            width: 100%;
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
            border: transparent;
            border-top: 1px solid #bdc3c7;
            padding: 5px;
        }

        .user {
            padding: 20px 25px;
            /*background:pink;*/
            position: relative;
            cursor: pointer;
        }

        .user:hover {
            background: #f8f8f8;
        }

        .user:before {
            content: "";
            position: absolute;
            background: #2ecc71;
            width: 10px;
            height: 10px;
            left: 8px;
            top: 25px;
            border-radius: 5px;

        }

        .msg_a {
            margin-top: 7px;
            margin-right: 20px;

            border-radius: 5px;
            padding: 15px;
            background: #99ffcc;
            margin-left: 20px;
            position: relative;
            min-height: 50px;
        }

        .msg_a:before {
            content: "";
            width: 0px;
            height: 0px;
            left: -30px;
            top: 10px;
            border: 15px solid;
            border-color: transparent #99ffcc transparent transparent;
            position: absolute;


        }

        .msg_b {
            margin-top: 7px;
            margin-right: 20px;

            border-radius: 5px;
            padding: 15px;
            background: green;
            margin-left: 20px;
            position: relative;
            min-height: 50px;
        }

        .msg_b:before {
            content: "";
            width: 0px;
            height: 0px;
            right: -30px;
            top: 10px;
            border: 15px solid;
            border-color: transparent transparent transparent #ffff99;
            position: absolute;

        }

        .elevate {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 1.5px 5px 0 rgba(0, 0, 0, 0.19);
        }
    </style>
</head>

<body>
    <!-- NOTIFICATION WINDOW-->
    <audio id="audio" src="../sound/sounds4email.mp3"></audio>
    <audio id="audio2" src="../sound/beep.mp3"></audio>
    <div class="msg_box elevate">
        <div class="msg_head">
            <i class="fa fa-bell" aria-hidden="true"></i>
            <span class="spn_notif">Notification</span>

        </div>
        <div class="msg_main_body">
            <div class="msg_body">

            </div>

            <footer class="row" id="footer">


            </footer>
        </div>


    </div>
    <script src="../js/jquery.js"></script>
    <script>
    // JS

        $(document).ready(function() {

            var pop_up = 0;
            var pop_stay = 0;
            var max_id = 0;
            url4 = "get_max_id.php";


            max_id = 0;
            $.post(url4, {}, function(data) {
                data = JSON.parse(data);
                max_id = data.id;
                console.log("max id:" + max_id);
            
            });



            my_interval2 = setInterval(function() {
                for_the_beep();
            }, 8000);

            function for_the_beep() {

                pop_up = 0;
                $.post(url4, {}, function(data) {
                    data = JSON.parse(data);
                    if (data.id !== max_id) {
                        console.log("recieved:" + data.id);
                        if(data.show){
                            console.log("caught data:" + data.id + data.show);
                            max_id = data.id;
                            pop_up = 1;
                            fetch_order();
                        }
                    }
                    if (pop_up === 1) {

                        if ($('.msg_main_body').is(':hidden')) {
                            $('.msg_main_body').slideToggle('slow');
                            $('.msg_box').css("width", "250px");
                            $('.spn_notif').show();
                        } else {

                        }
                    } else {
                        if ($('.msg_main_body').is(':hidden')) {

                        } else if (pop_stay === 0) {
                            $('.msg_main_body').slideToggle('slow');

                            $(this).delay(600).queue(function() {
                                width_50(); //calling function
                                $(this).dequeue();
                            });
                            $('.spn_notif').hide();
                        }
                    }
                });

            }

            function fetch_order() {
                url3 = "get_last_order.php";
                $.post(url3, { id: max_id }, function(data) {
                    if(data.length > 0){
                        document.getElementById('audio').play();
                        document.getElementById('audio2').play();
                        $('<div class="msg_a">' + data + '</div>').appendTo('.msg_body');
                    }

                });
            }

            function width_50() {
                $('.msg_box').css("width", "50px");
            }

            function is_mouse_in() {
                $('.msg_box').mouseenter(function() {
                    pop_stay = 1;


                }).mouseleave(function() {
                    pop_stay = 0;


                });

            }
            is_mouse_in();

            $('.msg_head').click(function() {

                if ($('.msg_main_body').is(':hidden')) {
                    $('.msg_main_body').slideToggle('slow');
                    $('.msg_box').css("width", "250px");
                    $('.spn_notif').show();
                } else {
                    $('.msg_main_body').slideToggle('slow');
                    //$(this).text('loading...').delay(600).queue(function() {
                    $(this).delay(600).queue(function() {

                        width_50(); //calling showimage() function
                        $(this).dequeue();
                    });
                    $('.spn_notif').hide();
                }

            });

            $('.user').click(function() {
                $('.msg_box').show();
            });
        });
    </script>
</body>

</html>