<?php
/**
 * Created by PhpStorm.
 * User: Denis
 * Date: 06.07.2016
 * Time: 15:10
 */

include_once($_SERVER['DOCUMENT_ROOT']."/engine/App.php");
$app = new App();
?>
<!DOCTYPE html>
<html lang="ru-RU">
<head>

    <!-- Basic -->
    <meta charset="utf-8">
    <meta name="google-site-verification" content="roI4WhDGEBeE6qTZ8QqUF1LCAb2Ck_xvxCopHxZjl3c" />
    <meta name="keywords" content="стоимость контекстной рекламы, контекстная реклама цена, контекстная реклама яндекс цена, контекстная реклама цены услуги, калькулятор контекстной рекламы, калькулятор, цена, стоимость, рассчитать, прайс, подсчет, стоимости, контекстная реклама, реклама, контекстная, реклама в интернете, маркетинг, маркетинг в интернете, интернет маркетинг"/>
    <meta name="description" content="калькулятор контекстной рекламы, рассчитать стоимость контекстной рекламы, контекстная реклама цена" />

    <?php include_once($_SERVER['DOCUMENT_ROOT']."/mtags.php"); ?>

    <title>Cтоимость контекстной рекламы</title>


    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="76x76" href="/img/apple-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/img/favicon-16x16.png">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <!-- Web Fonts  -->
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800%7CShadows+Into+Light" rel="stylesheet" type="text/css">

    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/css.php"); ?>
    <!-- Head Libs -->
    <script src="vendor/modernizr/modernizr.min.js"></script>

    <script src="http://code.jquery.com/jquery-1.10.2.js"></script>
    <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
    <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
    <style>
        html #header.header-semi-transparent, html #header.header-semi-transparent-light {
            min-height: 85px !important;
            width: 100%;
            background: rgba(0, 0, 0, 0.89);
            position: absolute;

            top: 0;
        }
        body{
            font-family: "Open Sans";
        }
        #slider .slider-selection, #slider .slider-handle{
            background: #f45c57;
        }
        div.main { margin-top: 85px}
        .inputdiv{
            margin: 2em 0;
            color: #222222;
        }
        html .btn-secondary{
            color: #ffffff;
            text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25);
            background-color: #e36159;
            border-color: #e36159 #e36159 #dc372d;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<link rel="stylesheet" href="https://cdn.callbackkiller.com/widget/cbk.css">
<script type="text/javascript" src="https://cdn.callbackkiller.com/widget/cbk.js?wcb_code=fc70afff955b43b13d5ae1622fd5e25c" charset="UTF-8" async></script>


<div class="body">
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . '/engine/parts/header.php'); ?>
    <div role="main" class="main">

        <section class="page-header">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            <li><a href="#">Главная</a></li>
                            <li class="active">Калькулятор контекста</li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h1>Калькулятор контекста</h1>
                    </div>
                </div>
            </div>
        </section>

        <div class="container">
            <div class="col-md-12">
                <div class="featured-box featured-box-primary featured-box-text-left">
                    <div class="box-content">
                        <div class="row">
                            <div class="col-md-4">
                                <h3>Введите значения</h3>

                                <div class="inputdiv">Сколько вы хотите в месяц продаж от рекламы?
                                <input  id="ex123" type="number" min="1" max="1000" data-slider-min="1" data-slider-max="1000" data-slider-step="1" data-slider-value="1" data-slider-id="slider"/>
                                <span id="ex1CurrentSliderValLabel"> <span id="ex1SliderVal"></span></div>

                                 <div class="inputdiv">Какую прибыль вы получаете от одной продажи?<br>
                                <input  id="ex223" min="100" max="1000000" type="number" data-slider-min="100" data-slider-max="1000000" data-slider-step="100" data-slider-value="1000" data-slider-id="slider"/>
                                <span id="ex2CurrentSliderValLabel"> <span id="ex2SliderVal"></span></span><br></div>
                            </div>
                            <div class="col-md-4">
                                <h3>Доп. значения</h3>

                                <div class="inputdiv">Конверсия сайта: <span id="ex3CurrentSliderValLabel"> <span id="ex3SliderVal">1</span></span>%<br>
                                    <input  id="ex3" type="text" data-slider-min="1" data-slider-max="100" data-slider-step="1" data-slider-value="1" data-slider-id="slider"/>
                                    </div>
                                <div class="inputdiv">Средняя цена за клик: <span id="ex4CurrentSliderValLabel"> <span id="ex4SliderVal">3</span></span> руб.<br>
                                    <input  id="ex4" type="text" data-slider-min="3" data-slider-max="2000" data-slider-step="1" data-slider-value="3" data-slider-id="slider"/>
                                </div>
                                <div class="inputdiv">Конверсия оператора: <span id="ex5CurrentSliderValLabel"> <span id="ex5SliderVal">1</span></span>%<br>
                                    <input  id="ex5" type="text" data-slider-min="1" data-slider-max="100" data-slider-step="1" data-slider-value="1" data-slider-id="slider"/>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <h3>Расходы и доходы</h3>
                                <p><strong><span id="pribil">0</span> руб.</strong> - общая прибыль от продаж в месяц</p>
                                <p><strong><span id="vloj">0</span> руб.</strong> - объем вложений в рекламу в месяц</p>
                                <p><strong><span id="pribil_chist">0</span> руб.</strong> - чистая прибыль от рекламы в месяц</p>
                                <h3>ROI</h3>
                                <p><strong><span id="days">0</span> дней</strong> - время, за которое вы вернете средства вложенные в рекламу</p>
                                <p><strong><span id="prozent">0</span> %</strong> - процент возвратности вложений в рекламу</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <button id="calc" class="btn btn-lg btn-secondary mr-xs mb-lg" type="button">Расcчитать</button>
                            </div>
                            <div class="col-md-4">
                                <div class="btn-secondary btn-lg mr-xs mb-lg">
                                    <span>Целевые заявки в месяц: <span id="cz"></span></span><br>
                                    <span>Посетителей сайта в целом: <span id="ps"></span></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            </div>
        </div>
    </div>
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/footer.php"); ?>
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/scripts.php"); ?>
    <script src="/js/bootstrap-slider.min.js" type="text/javascript"></script>
    <link rel="stylesheet" href="/css/bootstrap-slider.min.css">
    <script type="text/javascript">
        $(document).ready(function(){

            //IX = $("#ex1").slider();
            //IY = $("#ex2").slider();
            IZ = $("#ex3").slider();
            IA = $("#ex4").slider();
            IB = $("#ex5").slider();

            $("#ex1").on("slide", function(slideEvt) {
                $("#ex1SliderVal").text(slideEvt.value);
            });
            $("#ex2").on("slide", function(slideEvt) {
                $("#ex2SliderVal").text(slideEvt.value);
            });
            $("#ex3").on("slide", function(slideEvt) {
                $("#ex3SliderVal").text(slideEvt.value);
            });
            $("#ex4").on("slide", function(slideEvt) {
                $("#ex4SliderVal").text(slideEvt.value);
            });
            $("#ex5").on("slide", function(slideEvt) {
                $("#ex5SliderVal").text(slideEvt.value);
            });
        });

        $(document).on('click','#calc',function(){
            calculate();
        });

        function calculate(){
            //var x=$(IX).slider('getValue');
            //var y=$(IY).slider('getValue');
            var x = $('#ex123').val();
            var y = $('#ex223').val();
            var z=$(IZ).slider('getValue');
            var a=$(IA).slider('getValue');
            var b=$(IB).slider('getValue');

            console.log(x);
            console.log(y);
            console.log(z);
            console.log(a);
            console.log(b);


            var c = 100/b;//конв.оператора в соотношении
            var d = 100/z;//конв.сайта в соотношении
            var h = c * x;//формула целевых заявок
            var r = parseInt(h, 10);
            var i = r * d;//формула посетителей
            var q = parseInt(i, 10);
            var o = x * y;//формула общая маржа
            var w = a * q;//формула расходов на рекламу
            var n = o - w;//формула чистой прибыли от рекламы
            var t = o - w;//формула ROI коэффициент окупаемости
            var s = t / w;
            var g = s * 100;
            var m = parseInt(g, 10);
            var e = 30 * w;//формула ROI срок окупаемости
            var f = e / o;
            var p = parseInt(f, 10);
            $('#cz').html(r);//итог целевых заявок
            $('#ps').html(q);//итог посетителей
            $('#pribil').html(o);//итог общая маржа
            $('#vloj').html(w);//итог расходы на рекламу
            $('#pribil_chist').html(n);//итог чистой прибыли от рекламы
            $('#days').html(m);//ROI коэффициент окупаемости
            $('#prozent').html(p);//ROI срок окупаемости
        }

    </script>
</body>
</html>
