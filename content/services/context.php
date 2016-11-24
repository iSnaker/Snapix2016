<?php
/**
 * Created by PhpStorm.
 * User: Alex
 * Date: 09.01.2016
 * Time: 15:25
 */
include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/App.php"); ?>
<!DOCTYPE html>
<html lang="ru-RU">
<head>
    <!-- Basic -->
    <meta charset="utf-8">
    <meta name="google-site-verification" content="roI4WhDGEBeE6qTZ8QqUF1LCAb2Ck_xvxCopHxZjl3c"/>
    <meta name="keywords"
          content="реклама, яндекс, директ, контекстный, google, такой, настройка, гугл adwords, объявление, адвордс, интернет, настроить, стоимость, цена, рекламу в интернете, контекстная реклама, контекстная, контекстная реклама, google adwords, стоимость яндекса, яндекс объявления, РСЯ, семантическое ядро, семантика, отбор слов, грамотная настройка рекламы, правильная настройка рекламы, директ реклама, реклама в я директе, настройка директа, google реклама, директ реклама яндекс, настройка яндекс директ, рекама на сайте, реклама на сайтах, увеличение клиентов, увеличить продажи, эфективная реклама, прибыльная реклама, банерная реклама, купить рекламу, настроить, яндекса, yandex, yandex direct, увеличение продаж, купить настройку рекламы, привильная настройка"/>
    <meta name="description"
          content="Настройка контекстной рекламы в интернете от Yandex и Google. Увеличение продаж через рекламу в интернете."/>
    <meta http-equiv="imagetoolbar" content="no"/>
    <title>Контекстная реклама в интернете для увеличения продаж</title>
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="76x76" href="/img/apple-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/img/favicon-16x16.png">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- Web Fonts  -->
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800%7CShadows+Into+Light"
          rel="stylesheet" type="text/css">
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/css.php"); ?>
    <!-- Current Page CSS -->
    <link rel="stylesheet" href="http://www.snapix.ru/vendor/rs-plugin/css/settings.css" media="screen">
    <link rel="stylesheet" href="http://www.snapix.ru/vendor/rs-plugin/css/layers.css" media="screen">
    <link rel="stylesheet" href="http://www.snapix.ru/vendor/rs-plugin/css/navigation.css" media="screen">
    <link rel="stylesheet" href="http://www.snapix.ru/vendor/circle-flip-slideshow/css/component.css" media="screen">
    <link rel="stylesheet" href="../../vendor/fancybox/jquery.fancybox.css " media="screen">
    <link href="/css/slick.css" rel="stylesheet">
    <link href="/css/slick-theme.css" rel="stylesheet">
    <!-- Head Libs -->
    <script src="http://www.snapix.ru/vendor/modernizr/modernizr.min.js"></script>
    <link rel="stylesheet" href="/css/gocontext.css">
</head>
<body>
<script>
    (function (i, s, o, g, r, a, m) {
        i['GoogleAnalyticsObject'] = r;
        i[r] = i[r] || function () {
                (i[r].q = i[r].q || []).push(arguments)
            }, i[r].l = 1 * new Date();
        a = s.createElement(o),
            m = s.getElementsByTagName(o)[0];
        a.async = 1;
        a.src = g;
        m.parentNode.insertBefore(a, m)
    })(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');

    ga('create', 'UA-78682752-1', {'userId': 'USER_ID'});
    ga('require', 'displayfeatures');
    ga('require', 'linkid');
    ga('send', 'pageview');

    /* Accurate bounce rate by time */
    if (!document.referrer ||
        document.referrer.split('/')[2].indexOf(location.hostname) != 0)
        setTimeout(function () {
            ga('send', 'event', 'Новый посетитель', location.pathname);
        }, 15000);

</script>
<!-- Yandex.Metrika counter -->
<script src="https://mc.yandex.ru/metrika/watch.js" type="text/javascript"></script>
<script type="text/javascript">
    try {
        var yaCounter22886983 = new Ya.Metrika({
            id: 22886983,
            clickmap: true,
            trackLinks: true,
            accurateTrackBounce: true,
            webvisor: true,
            trackHash: true
        });
    } catch (e) {
    }
</script>
<noscript>
    <div><img src="https://mc.yandex.ru/watch/22886983" style="position:absolute; left:-9999px;" alt=""/></div>
</noscript>
<!-- /Yandex.Metrika counter -->


<!-- Rating@Mail.ru counter -->
<script type="text/javascript">
    var _tmr = window._tmr || (window._tmr = []);
    _tmr.push({id: "2693142", type: "pageView", start: (new Date()).getTime()});
    (function (d, w, id) {
        if (d.getElementById(id)) return;
        var ts = d.createElement("script");
        ts.type = "text/javascript";
        ts.async = true;
        ts.id = id;
        ts.src = (d.location.protocol == "https:" ? "https:" : "http:") + "//top-fwz1.mail.ru/js/code.js";
        var f = function () {
            var s = d.getElementsByTagName("script")[0];
            s.parentNode.insertBefore(ts, s);
        };
        if (w.opera == "[object Opera]") {
            d.addEventListener("DOMContentLoaded", f, false);
        } else {
            f();
        }
    })(document, window, "topmailru-code");
</script>
<noscript>
    <div style="position:absolute;left:-10000px;">
        <img src="//top-fwz1.mail.ru/counter?id=2693142;js=na" style="border:0;" height="1" width="1"
             alt="Рейтинг@Mail.ru"/>
    </div>
</noscript>
<!-- //Rating@Mail.ru counter -->
<div class="body">
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . '/engine/parts/header.php'); ?>
    <div id="cotexter" role="main" class="main">
        <div id="contexter" class="main">
            <section id="head-block">
                <div class="setka"></div>
                <div class="container">
                    <div class="row">
                        <h1 class="heading h1 text-center appear-animation fadeInUp appear-animation-visible text-white strong"
                            data-appear-animation="fadeInUp">
                            <span>НАСТРОЙКА КОНТЕКСТНОЙ РЕКЛАМЫ</span>
                        </h1>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-3">
                                    <img src="/img/context/ya.png" class="img-responsive imgcenter">
                                </div>
                                <div class="col-md-6">
                                    <p class="h1 text-center appear-animation text-white text-uppercase fadeInDown appear-animation-visible"
                                       data-appear-animation="fadeInDown">
                                        Настройка под ключ с гарантией результата!
                                    </p>
                                </div>
                                <div class="col-md-3">
                                    <img src="/img/context/goo.png" class="img-responsive imgcenter">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="str1">
                                <div class="circle circle1 bg-orange text-white">Средний CTR на Поиске 15%</div>
                            </div>
                            <div class="str2">
                                <div class="circle circle2 bg-orange text-white">До 150 обращений в день</div>
                                <div class="circle circle3 bg-orange text-white">Цена клика от 3 руб.</div>
                            </div>
                            <div class="str3">
                                <div class="circle circle4 bg-orange text-white">Конверсия до 10%</div>
                                <div class="circle circle5 bg-orange text-white">Цена лида от 80 руб.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="headercallback">

                                <div id="headercallback" class="panel-body text-center lens">
                                    <div class="form-group">
                                        <img src="/content/services/img/lupa.png"
                                             style="position: absolute; top:-1em;left: 4em;">
                                        Закажите <span class="text-orange">БЕСПЛАТНЫЙ</span> аудит Вашей рекламной
                                        кампании,
                                        и в течение 2 часов мы направим Вам список недочётов Вашей рекламной кампании и
                                        рекомендаций по её улучшению.<br>
                                        Ваш номер телефона:<br>
                                        <input class="orangeinput btn-lg w80" type="tel" placeholder="+7(___)___-__-__">
                                        <button type="button" class="btn btn-lg btn-danger sender1 text-uppercase w80">
                                            <i class="fa fa-paper-plane" aria-hidden="true"></i> заказать бесплатный
                                            аудит
                                        </button>
                                        <div class="alert hidden"></div>
                                        <p class="zayav">Заполнение заявки Вас ни к чему не обязывает!<br>
                                            Вы сможете отказаться в любой момент!</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

            <section id="context">
                <div class="container">

                    <div class="row">
                        <div class="col-md-12">
                            <div
                                class="h1-margin heading heading-border heading-middle-border heading-middle-border-center">
                                <p class="h1 text-uppercase strong"><span>О</span> <strong
                                        class="text-orange">нас</strong></p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="counters mb-xlg">
                            <div class="col-md-3 col-sm-6">
                                <div class="counter counter-primary">
                                    <img src="/content/services/img/about1.png" class="img-responsive pull-left" alt="">
                                    <span data-to="160" data-append="+" class=" h1 strong text-orange">160+</span>
                                    <label>Клиентов</label>
                                </div>
                            </div><!-- 160 15 4 68 -->
                            <div class="col-md-3 col-sm-6">
                                <div class="counter counter-primary">
                                    <img src="/content/services/img/about2.png" class="img-responsive pull-left" alt="">
                                    <span data-to="15" class="h1 strong text-orange">15</span>
                                    <label>Городов</label>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="counter counter-primary">
                                    <img src="/content/services/img/about3.png" class="img-responsive pull-left" alt="">
                                    <span data-to="4" class="h1 strong text-orange">4</span>
                                    <label>Страны</label>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="counter counter-primary">
                                    <img src="/content/services/img/about4.png" class="img-responsive pull-left" alt="">
                                    <span data-to="68" class="h1 strong text-orange">68</span>
                                    <label>% Клиентов
                                        <span class="h6">обращаются по рекомендации</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="context-advantages">
                <div class="container">
                    <div class="row">
                        <div
                            class="mt-xlg mb-xlg heading heading-border heading-middle-border heading-middle-border-center">
                            <p class="h1 text-uppercase strong"><span>Наши</span> <span
                                    class="text-orange">преимущества</span></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-xs-2">
                            <img src="/content/services/img/1.png" alt="">
                            <p class="zag">ПОЛНАЯ АНАЛИТИКА</p>
                            <p class="text">Мы подключаем системы аналитики, настраиваем Цели, устанавливаем
                                отслеживание звонков для полного контроля и анализа результатов кампании</p>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-2">
                            <img src="/content/services/img/2.png" alt="">
                            <p class="zag">ЛЮБОЙ БЮДЖЕТ</p>
                            <p class="text">У нас большой опыт работы как с небольшими, так и с крупными бюджетами. От
                                10 000 до 2 000 000 рублей в месяц.</p>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-2">
                            <img src="/content/services/img/3.png" alt="">
                            <p class="zag">100% РУЧНАЯ РАБОТА</p>
                            <p class="text">Поиск и отбор запросов, создание объявлений – всё мы делаем вручную. Никаких
                                автоматических сервисов, создающий «Г…но Объявления» за 1 минуту</p>
                        </div>
                    </div>

                    <div class="row block">
                        <div class="col-md-4 col-sm-4 col-xs-2">
                            <img src="/content/services/img/4.png" alt="">
                            <p class="zag">КОНТРОЛЬ СТАВОК</p>
                            <p class="text">Мы подключаем ПО для непрерывного отслеживания и корректировки ставок. Ваши
                                объявления в нужном блоке за допустимые деньги.</p>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-2">
                            <img src="/content/services/img/5.png" alt="">
                            <p class="zag">СВОЯ СИСТЕМА ОПТИМИЗАЦИИ</p>
                            <p class="text">Мы разработали свою систему аналитики и оптимизации кампаний, которая
                                показывает свою результативность на 100%.</p>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-2">
                            <img src="/content/services/img/6.png" alt="">
                            <p class="zag">ЕЖЕДНЕВНАЯ ОТЧЁТНОСТЬ</p>
                            <p class="text">Мы предоставляем клиентам доступ к общей папке, в которой ведём ежедневную
                                отчётность по самым важным параметрам кампании (бюджет, клики, лиды, конверсии и
                                т.д)</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="context-our-principles">
                <div class="container">
                    <div class="row">
                        <div
                            class="h1-margin heading heading-border heading-middle-border heading-middle-border-center">
                            <p class="h1 text-uppercase strong"><span>Наши</span> <span class="text-orange">принципы работы</span>
                            </p>
                        </div>
                    </div>
                    <div class="row" style="position: relative">
                        <div class="col-md-6">
                            <span class="path path1">1 ЗАПРОС – 1 ОБЪЯВЛЕНИЕ</span>
                            <span class="path path2">РАЗДЕЛЕНИЕ НА ПОИСК И РСЯ</span>
                            <span class="path path3">ГЛУБОКАЯ ПРОРАБОТКА МИНУС-СЛОВ</span>
                            <span class="path path4">UTM-МЕТКИ</span>
                            <span class="path path5">СОГЛАСОВАНИЕ ЗАПРОСОВ И МИНУС-СЛОВ С КЛИЕНТОМ</span>
                            <span class="path path6">РАЗДЕЛЕНИЕ ТРАФИКА НА ГОРЯЧИЙ/ТЕПЛЫЙ/ХОЛОДНЫЙ</span>
                        </div>

                        <div class="row" style="position: absolute; width: 100%; top: 0">
                            <div class="col-md-12"><img src="/content/services/img/prin.png" alt=""
                                                        class="img-responsive img-center"></div>
                        </div>

                        <div class="col-md-6">
                            <span class="path path7">ПОДКЛЮЧЕНИЕ ПОЛНОЙ АНАЛИТИКИ: МЕТРИКА, ЦЕЛИ, ЗВОНКИ</span>
                            <span class="path path8">ПОЛНЫЙ ДОСТУП К АККАУНТУ</span>
                            <span class="path path9">ОТ 90% УНИКАЛЬНЫХ ОБЪЯВЛЕНИЙ</span>
                            <span class="path path10">НЕПРЕРЫВНЫЙ КОНТРОЛЬ СТАВОК</span>
                            <span class="path path11">НИКАКИХ "ЖМИ, КЛИКАЙ, ЗВОНИ"</span>
                            <span class="path path12">РЕКОМЕНДАЦИИ ПО УВЕЛИЧЕНИЮ КОНВЕРСИИ</span>
                        </div>
                    </div>
                </div>
            </section>
            <section id="context-audit" class="text-center">
                <div class="rabica">
                    <div class="container">
                        <div class="row">
                            <p class="h2 text-uppercase text-white strong">ЗАКАЖИТЕ <span
                                    class="text-orange">БЕСПЛАТНЫЙ</span> АУДИТ ВАШЕЙ РЕКЛАМНОЙ КАМПАНИИ</p>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="h4 text text-white">и в течение 2 часов мы направим Вам список недочётов Вашей
                                    рекламной кампании и рекомендаций по её улучшению.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-md-offset-3">
                                <button class="btn btn-block btn-danger h3 btn-callback" data-toggle="modal"
                                        data-target="#callbackModalContext">Заказать бесплатный аудит
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="caseqweqwe">
                <div class="container">
                    <div class="row">
                        <div
                            class="h1-margin heading heading-border heading-middle-border heading-middle-border-center">
                            <p class="h1 text-uppercase strong"><span>Наши</span> <span class="text-orange">кейсы</span>
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="h4" align="justufy">Бывает такое, что не понимаешь, хорошие это результаты или
                                плохие. Чтобы было с чем сравнивать, мы привели для Вас показатели в интернет
                                рекламе.</p>
                        </div>
                        <div class="col-md-6">
                            <div class="row gray-color">
                                <div class="col-md-1">
                                    <i class="fa fa-exclamation-triangle fa-2x" aria-hidden="true"></i>
                                </div>
                                <div class="col-md-11">
                                    <p>
                                        <span class="h3">СРЕДИ ПРОФЕССИОНАЛОВ СЧИТАЕТСЯ:</span><br>
                                        <span class="h4">Хорошая конверсия с сайта 1-2%<br>
                                        Хороший показатель CTR 3-5%<br></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div id="slider">
                        <?php
                        $cases = array(
                            "case1" => array(
                                "img" => "/img/context/osago.png",
                                "name" => "Осаго",
                                "site" => "osago52.ru",
                                "about" => "Центр страхования",

                                "users" => "5616",
                                "new_clients" => "550",
                                "konversia" => "9.79",
                                "str" => "24.6"
                            ),
                            "case2" => array(
                                "img" => "/img/context/palla.png",
                                "name" => "Palla",
                                "site" => "palla.su",
                                "about" => "Женская одежда от производителя",

                                "users" => "3539",
                                "new_clients" => "273",
                                "konversia" => "7.71",
                                "str" => "16.84"
                            ),
                            "case3" => array(
                                "img" => "/img/context/7g.png",
                                "name" => "Seven-Glass",
                                "site" => "7-glass.ru",
                                "about" => "Продажа и замена автостекол",

                                "users" => "961",
                                "new_clients" => "38",
                                "konversia" => "3,95",
                                "str" => "12,45"
                            )
                        );

                        foreach ($cases as $case) {
                            ?>
                            <div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <a href="<?php echo $case['img'] ?>"><img src="<?php echo $case['img'] ?>"
                                                                                  alt="" class="img-responsive"></a>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="case-table">
                                            <tr>
                                                <td class="title text-uppercase strong h3">КОМПАНИЯ:</td>
                                                <td class="value"><?php echo $case['name']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="title text-uppercase strong h3">САЙТ:</td>
                                                <td class="value"><a href="http://<?php echo $case['site']; ?>"
                                                                     target="_blank" class="bluea"
                                                                     rel="nofollow"><?php echo $case['site']; ?></a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="title text-uppercase strong h3">НИША:</td>
                                                <td class="value"><?php echo $case['about']; ?></td>
                                            </tr>
                                        </table>

                                        <table class="result case-table">
                                            <tr>
                                                <td class="h3 text-uppercase strong text-orange">НАШ РЕЗУЛЬТАТ:</td>
                                            </tr>
                                            <tr>
                                                <td class="title h3 text-uppercase strong">ПОСЕТИТЕЛЕЙ САЙТА:</td>
                                                <td class="value"><?php echo $case['users']; ?> в месяц</td>
                                            </tr>
                                            <tr>
                                                <td class="title h3 text-uppercase strong">НОВЫХ КЛИЕНТОВ:</td>
                                                <td class="value"><?php echo $case['new_clients']; ?> в месяц</td>
                                            </tr>
                                            <tr>
                                                <td class="title h3 text-uppercase strong">КОНВЕРСИЯ САЙТА:</td>
                                                <td class="value"><?php echo $case['konversia']; ?>%</td>
                                            </tr>
                                            <tr>
                                                <td class="title h3 text-uppercase strong">CTR КОНТЕКСТНОЙ РЕКЛАМЫ:</td>
                                                <td class="value"><?php echo $case['str']; ?>%</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <hr>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </section>

            <section id="partners">
                <div class="container">
                    <div class="row">
                        <div
                            class="h1-margin heading heading-border heading-middle-border heading-middle-border-center">
                            <p class="h1 text-uppercase strong"><span>Среди</span> <span class="text-orange">наших клиентов</span>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="block">
                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                            <span class="thumb-info">
                                <span class="thumb-info-wrapper partners-img">
                                    <!-- ../../img/context/logo/cbi3.png --><img src="/content/services/img/cbi3.png"
                                                                                 class="img-responsive"
                                                                                 alt="заказать контекстную рекламу">
                                    <span class="thumb-info-title">
                                        <span class="thumb-info-type">Цементно-бетонные изделия</span>
                                    </span>
                                    <span class="thumb-info-action">
                                        <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                    </span>
                                </span>
                            </span>
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                                <span class="thumb-info">
                                    <span class="thumb-info-wrapper partners-img">
                                        <img src="/content/services/img/chisto.png" class="img-responsive"
                                             alt="заказать контекстную рекламу">
                                        <span class="thumb-info-title">
                                            <span class="thumb-info-type">Чисто Мытов</span>
                                        </span>
                                        <span class="thumb-info-action">
                                            <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                        </span>
                                    </span>
                                </span>
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                                <span class="thumb-info">
                                    <span class="thumb-info-wrapper partners-img">
                                        <img src="/content/services/img/eko-tech-resurs.png" class="img-responsive"
                                             alt="заказать контекстную рекламу">
                                        <span class="thumb-info-title">
                                            <span class="thumb-info-type">Экотехресурс</span>
                                        </span>
                                        <span class="thumb-info-action">
                                            <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                        </span>
                                    </span>
                                </span>
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                                <span class="thumb-info">
                                    <span class="thumb-info-wrapper partners-img">
                                        <img src="/content/services/img/elegant.png" class="img-responsive"
                                             alt="заказать контекстную рекламу">
                                        <span class="thumb-info-title">
                                            <span class="thumb-info-type">Элегант</span>
                                        </span>
                                        <span class="thumb-info-action">
                                            <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                        </span>
                                    </span>
                                </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="block">
                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                        <span class="thumb-info">
                            <span class="thumb-info-wrapper partners-img">
                                <img src="/content/services/img/elfa.png" class="img-responsive"
                                     alt="заказать контекстную рекламу">
                                <span class="thumb-info-title">
                                    <span class="thumb-info-type">Elfa</span>
                                </span>
                                <span class="thumb-info-action">
                                    <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                </span>
                            </span>
                        </span>
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                                <span class="thumb-info">
                                    <span class="thumb-info-wrapper partners-img">
                                        <img src="/content/services/img/lengy.png" class="img-responsive"
                                             alt="заказать контекстную рекламу">
                                        <span class="thumb-info-title">
                                            <span class="thumb-info-type">Lengy</span>
                                        </span>
                                        <span class="thumb-info-action">
                                            <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                        </span>
                                    </span>
                                </span>
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                                <span class="thumb-info">
                                    <span class="thumb-info-wrapper partners-img">
                                        <img src="/content/services/img/osago52.png" class="img-responsive"
                                             alt="заказать контекстную рекламу">
                                        <span class="thumb-info-title">
                                            <span class="thumb-info-type">Осаго</span>
                                        </span>
                                        <span class="thumb-info-action">
                                            <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                        </span>
                                    </span>
                                </span>
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                                <span class="thumb-info">
                                    <span class="thumb-info-wrapper partners-img">
                                        <img src="/content/services/img/palla.png" class="img-responsive"
                                             alt="заказать контекстную рекламу">
                                        <span class="thumb-info-title">
                                            <span class="thumb-info-type">Palla</span>
                                        </span>
                                        <span class="thumb-info-action">
                                            <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                        </span>
                                    </span>
                                </span>
                                    </a>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="row">
                        <div class="block">
                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                                <span class="thumb-info">
                                    <span class="thumb-info-wrapper partners-img">
                                        <img src="/content/services/img/srubservise.png" class="img-responsive"
                                             alt="заказать контекстную рекламу">
                                        <span class="thumb-info-title">
                                            <span class="thumb-info-type">СрубСервис</span>
                                        </span>
                                        <span class="thumb-info-action">
                                            <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                        </span>
                                    </span>
                                </span>
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-6 col-xs-6">
                                <div class="portfolio-item partners-block">
                                    <a href="#" rel="nofollow">
                                <span class="thumb-info">
                                    <span class="thumb-info-wrapper partners-img">
                                        <img src="/content/services/img/vinparts.jpg" class="img-responsive"
                                             alt="заказать контекстную рекламу">
                                        <span class="thumb-info-title">
                                            <span class="thumb-info-type">Автозпчасти</span>
                                        </span>
                                        <span class="thumb-info-action">
                                            <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                        </span>
                                    </span>
                                </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <section id="tarif">
                <div class="container">
                    <div class="row">
                        <div
                            class="h1-margin heading heading-border heading-middle-border heading-middle-border-center">
                            <p class="h1 text-uppercase strong"><span>Наши</span> <span
                                    class="text-orange">тарифы</span></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <?php
                            $false = "<span class='glyphicon glyphicon-remove false'></span>";
                            $true = "<span class='glyphicon glyphicon-ok true'></span>";
                            $strong = "";
                            $text_default = "";
                            $text_white = "text-white";
                            $text_orange = "";
                            $h5 = "";

                            $tarifs = array(
                                array("name" => "Количество запросов", "test" => "до 300", "start" => "до 2500", "standart" => "до 5000", "premium" => "до 10000"),
                                array("name" => "Настройка РК на поиске", "test" => $true, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Настройка тематической РСЯ", "test" => $true, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Ретаргетинг", "test" => $true, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Установка Яндекс.Метрики, Настройка Целей", "test" => $true, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Разделение кампаний на Горячий/Теплый/Холодный трафик Яндекс.Визитка", "test" => $true, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Быстрые ссылки", "test" => $true, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "UTM-метки", "test" => $true, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Разделение по регионам", "test" => $false, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Аудит сайта/рекомендации к сайту", "test" => $false, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Аудит рынка", "test" => $false, "start" => $true, "standart" => $true, "premium" => $true),
                                array("name" => "Подключение отслеживания звонков", "test" => $false, "start" => $false, "standart" => $true, "premium" => $true),
                                array("name" => "Разработка УТП", "test" => $false, "start" => $false, "standart" => $true, "premium" => $true),
                                array("name" => "Срок ведения", "test" => $false, "start" => $false, "standart" => $false, "premium" => $false),
                                array("name" => "Срок создания", "test" => "5 - 7 дней", "start" => "8 - 10 дней", "standart" => "14 - 21 дней", "premium" => "30 - 45 дней"),
                                array("name" => "Стоимость", "test" => "от 4990 руб", "start" => "от 24990 руб", "standart" => "от 34990 руб", "premium" => "от 79990 руб"),
                            );
                            ?>

                            <table>
                                <tr>
                                    <td class="title_first h4 text-uppercase text-white  text-center strong">
                                        ЯНДЕКС.ДИРЕКТ / GOOGLE ADWORDS
                                    </td>
                                    <td class="title text-uppercase text-white text-center strong">ТЕСТ</td>
                                    <td class="title text-uppercase text-white text-center strong">СТАРТ</td>
                                    <td class="title text-uppercase text-white text-center strong">СТАНДАРТ</td>
                                    <td class="title text-uppercase text-white text-center strong">ПРЕМИУМ</td>
                                </tr>
                                <?php
                                $n = 1;
                                $strong = "";
                                $text_white = "";

                                foreach ($tarifs as $tarif) {
                                    $count = $n % 2;
                                    if ($count == 0) {
                                        $line = "line";
                                    } else {
                                        $line = "";
                                    } ?>
                                    <tr class="<?php echo $line; ?>">
                                        <td class="<?php echo $text_default . " " . $strong . " " . $text_orange . " " . $h5; ?>"><?php echo $tarif['name']; ?></td>
                                        <td class="text-center strong <?php echo $text_default . " " . $text_white . " " . $text_orange . " " . $h5; ?>"><?php echo $tarif['test']; ?></td>
                                        <td class="text-center strong <?php echo $text_default . " " . $text_white . " " . $text_orange . " " . $h5; ?>"><?php echo $tarif['start']; ?></td>
                                        <td class="text-center strong <?php echo $text_default . " " . $text_white . " " . $text_orange . " " . $h5; ?>"><?php echo $tarif['standart']; ?></td>
                                        <td class="text-center strong <?php echo $text_default . " " . $text_white . " " . $text_orange . " " . $h5; ?>"><?php echo $tarif['premium']; ?></td>
                                    </tr>

                                    <?php if ($n >= 13) {
                                        $text_white = "";
                                        $text_default = "text-default";
                                    }
                                    if ($n >= 1) {
                                        $text_default = "";
                                        $text_white = "text-white";
                                    }
                                    if ($n >= 14) {
                                        $strong = "strong";
                                        $h5 = "h5";
                                        $text_white = "";
                                    }
                                    if ($n >= 15) {
                                        $text_default = "";
                                        $text_orange = "text-orange";
                                        $h5 = "h5";
                                    }
                                    $n++;
                                } ?>
                                <tr>
                                    <td></td>
                                    <td class="text-center">
                                        <button class="btn btn-danger text-uppercase" data-toggle="modal"
                                                data-label="Тест от 4990" data-target="#callbackModalTable">Заказать
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-danger text-uppercase" data-toggle="modal"
                                                data-label="Старт от 24990" data-target="#callbackModalTable">Заказать
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-danger text-uppercase" data-toggle="modal"
                                                data-label="Стандарт от 34990" data-target="#callbackModalTable">Заказать
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-danger text-uppercase" data-toggle="modal"
                                                data-label="Премиум от 79990"  data-target="#callbackModalTable">Заказать
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <section id="campany">
                <div class="container">
                    <div class="row">
                        <div
                            class="mt-xlg mb-xlg heading heading-border heading-middle-border heading-middle-border-center">
                            <p class="h1 text-uppercase strong"><span>Ведение</span> <span class="text-orange">рекламных компаний</span>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4"><p class="strong text-uppercase h4">СТОИМОСТЬ ВЕДЕНИЯ КАМПАНИЙ:</p></div>
                        <div class="col-md-2"><p class="text-orange strong h5 count">от 5 000 руб/мес</p></div>
                        <div class="col-md-2"><p class="text-orange strong h5 count">от 7 500 руб/мес</p></div>
                        <div class="col-md-2"><p class="text-orange strong h5 count">от 12 500 руб/мес</p></div>
                        <div class="col-md-2"><p class="text-orange strong h5 count">от 25 000 руб/мес</p></div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="block targets">
                                <p class="h3 text-orange strong">ГЛАВНЫЕ ЦЕЛИ ВЕДЕНИЯ:</p>
                                <p>1. Уменьшения стоимости привлечения одного потенциального клиента в Ваш бизнес.</p>
                                <p>2. Полная прозрачность нашей работы для клиента.</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="block targets">
                                <p class="text-uppercase strong text-orange h3">В ПРОЦЕСС ВЕДЕНИЯ ВХОДИТ:</p>
                                <ol type="1">
                                    <li><span class="strong">Подключение клиента к общей папке для отслеживание параметров, наблюдения и контроля нашей работы</span>
                                    </li>
                                    <li><span class="strong">Ежедневная отчётность по параметрам кампаний (бюджет, количество кликов, стоимость клика, лиды (звонки/заявки/обратный звонок/ловец звонков), конверсия в лида, стоимость лида и т.д.)</span>
                                    </li>
                                    <li>Непрерывное отслеживание и контроль ставок для показа объявлений в нужном блоке
                                        по минимальной цене с помощью автоматизированного программного обеспечения.
                                    </li>
                                    <li>Отслеживание эффективности и корректировка объявлений для улучшения
                                        кликабельности.
                                    </li>
                                    <li>Отслеживание эффективности, корректировка и/или остановка неэффективных
                                        запросов.
                                    </li>
                                    <li>Добавление в кампанию новых минус-слов.</li>
                                    <li>Фиксирование и привязка достигнутых целей и Звонков к запросам</li>
                                    <li>Перераспределение бюджета в зависимости от достижения целей запросами.</li>
                                    <li>Актуализация информации в объявлениях в соответствии с сайтом</li>
                                    <li>Промежуточная отчётность 1 раз в неделю</li>
                                    <li>Полноценная отчётность 1 раз в месяц</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="what-tarif" class="text-center">
                <div class="rabica">
                    <div class="container">
                        <div class="row">
                            <p class="strong text-uppercase h1 text-white">НЕ ЗНАЕТЕ, КАКОЙ ТАРИФ ВЫБРАТЬ?</p>
                            <p class="h4 text-white">Отправьте заявку на консультацию, и мы поможем Вам подобрать тариф
                                и ответим на все вопросы</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3">
                                <button data-toggle="modal" data-target="#callbackModalContext"
                                        class="btn-what-tarif btn btn-danger text-uppercase strong  ">Заказать
                                    консультацию
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="sales-explosion" class="text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-uppercase"><span
                                    class="text-orange strong h1">МЫ НЕ ОБЕЩАЕМ ВАМ "ВАЛ ЗАЯВОК"</span> ИЛИ (НАШЕ
                                ЛЮБИМОЕ) <span class="text-orange strong h1">"ВЗРЫВ ПРОДАЖ",</span></p>
                            <p class="text">мы заявляем, что сделаем работу ответственно, качественно и своевременно,
                                и создадим для Вас стабильный работающий источник новых клиентов.</p>
                            <hr>
                            <p class="text">И чтобы этот источник работал эффективно, необходимо, чтобы эффективно
                                работала
                                вся цепочка привлечения клиента:</p>
                            <p class="text"><img src="/content/services/img/text-img.png" alt=""></p>
                            <p class="text">Отсюда <span class="strong text-orange">ВАЖНЫЙ НЮАНС:</span></p>
                            <p class="text">Мы <span class="strong text-orange">НЕ ДАЕМ</span> гарантию на конверсию или
                                гарантию на заявки.</p>
                            <p class="text">Такую гарантию могут дать либо некомпетентные люди, либо те, кто заведомо
                                вводит в заблуждение для того,
                                чтобы продать свои услуги.</p>
                            <hr>
                            <p class="text strong text-orange">ПОЧЕМУ ТАКУЮ ГАРАНТИЮ НЕЛЬЗЯ ДАВАТЬ:</p>
                            <p class="text">Реклама приводит целевого (заинтересованного) посетителя, НО…</p>
                            <p class="text">Побудить посетителя сделать звонок или оставить заявку может только сайт и
                                Ваше предложение
                                (привлекательное и конкурентоспособное).</p>
                            <hr>
                            <p class="text">Если продавать бетон по 1 миллиону рублей за тонну, то какой бы качественный
                                трафик ни приходил на сайт,
                                звонков/заявок не будет.</p>
                            <hr>
                            <p class="text">За свою работу по привлечению целевых посетителей мы отвечаем, и также
                                сделаем всё, чтобы Ваш сайт и
                                предложение были привлекательны для посетителей. Мы работаем над одной целью: больше
                                клиентов по меньшей
                                цене - больше прибыли.</p>

                        </div>


                    </div>
                </div>
            </section>

            <section id="service-count">
                <div class="container">
                    <div class="row">
                        <div
                            class="h1-margin heading heading-border heading-middle-border heading-middle-border-center">
                            <p class="h1 text-uppercase strong"><span>Что входит</span> <span class="text-orange">В УСЛУГИ НАСТРОЙКИ</span>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <ul>
                                <li>Определение Целевой аудитории</li>
                                <li>Анализ предложений конкурентов</li>
                                <li>Выявление преимуществ и</li>
                                <li>формулировка УТП</li>
                                <li>Написание рекомендаций к сайту</li>
                            </ul>
                            <p class="line"></p>
                            <ul>
                                <li>Составление масок запросов</li>
                                <li>Парсинг запросов</li>
                                <li>Сортировка запросов</li>
                                <li>Разделение запросов на
                                    Горячие/Теплые/Холодные
                                </li>
                                <li>Проработка минус-слов на кампанию</li>
                            </ul>
                            <p class="line"></p>
                            <ul>
                                <li>Согласование запросов и минус-слов с Заказчиком</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <ul>
                                <li>Написание объявлений (от 90% уникальных объявлений)</li>
                                <li>Простановка операторов</li>
                                <li>Создание быстрых ссылок</li>
                                <li>Простановка UTM-меток</li>
                                <li>Проверка работоспособности ссылок сайта</li>
                                <li>Простановка меток</li>
                            </ul>
                            <p class="line"></p>
                            <ul>
                                <li>Создание аккаунта (опционально)</li>
                                <li>Загрузка кампаний на аккаунт</li>
                                <li>Выставление стратегии и первоначальных настроек</li>
                                <li>Загрузка минус-слов в кампании (Поиск)</li>
                                <li>Индивидуальная отминусовка запросов (Поиск)</li>
                                <li>Перекрестная отминусовка (Поиск)</li>
                                <li>Подбор и загрузка изображений (РСЯ)</li>
                                <li>Создание Яндекс.Визитки</li>
                                <li>Прохождение модерации</li>
                                <li>Выставление ставок</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <ul>
                                <!--<li>Активизация Сертификата (опционально)</li>-->
                                <li>Запуск кампаний</li>
                                <li>
                                    Ведение кампаний (в стоимости Тарифа):
                                    <ul class="words">
                                        <li><span>а) </span>Корректировка ставок</li>
                                        <li><span>б) </span>Добавление новых минус-слов</li>
                                        <li><span>в) </span>Определение эффективных запросов</li>
                                        <li><span>г) </span>Перераспределение бюджета</li>
                                        <li><span>д) </span>Корректировка запросов</li>
                                        <li><span>е) </span>Повышение показателей CTR</li>
                                        <li><span>ж) </span>Остановка неэффективных запросов</li>
                                        <li><span>з) </span>Добавление новых запросов</li>
                                        <li><span>и) </span>Отчётность</li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <section id="context-audit" class="text-center">
                <div class="rabica">
                    <div class="container">
                        <div class="row">
                            <p class="h2 text-uppercase text-white strong">ЗАКАЖИТЕ <span
                                    class="text-orange">БЕСПЛАТНЫЙ</span> АУДИТ ВАШЕЙ РЕКЛАМНОЙ КАМПАНИИ</p>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="h4 text text-white">и в течение 2 часов мы направим Вам список недочётов Вашей
                                    рекламной кампании и рекомендаций по её улучшению.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-md-offset-3">
                                <button data-toggle="modal" data-target="#callbackModalContext"
                                        class="btn btn-block btn-danger h3 btn-callback" data-toggle="modal"
                                        data-target="#callbackModal">Заказать бесплатный аудит
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="routine">
                <div class="container">
                    <div class="row">
                        <div
                            class="mt-xlg mb-xlg heading heading-border heading-middle-border heading-middle-border-center">
                            <p class="h1 text-uppercase strong"><span>Порядок</span> <span
                                    class="text-orange">работы</span></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-sm-6 text-center">
                            <div class="day day1">
                                <p>до 1 недели</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="about-day">
                                <p><span class="num num1 text-white strong">1</span>Знакомство, ответы на вопросы,
                                    консультация, сайт и пожелания</p>
                                <p><span class="num num1 text-white strong">2</span>Выбор тарифа, заключение договора,
                                    50% предоплата</p>
                                <p><span class="num num1 text-white strong">3</span>Подбор ключевых запросов и
                                    минус-слов</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="about-day">
                                <p><span class="num num2 text-white strong">4</span>Согласование ключевых запросов и
                                    минус-слов</p>
                                <p><span class="num num2 text-white strong">5</span>Создание объявлений, настройка
                                    кампаний, прохождение модерации</p>
                                <p><span class="num num2 text-white strong">6</span>Согласование и корректировка
                                    объявлений</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 text-center">
                            <div class="day day2">
                                <p>до 2-ух недель</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-sm-6 text-center">
                            <div class="day day3">
                                <p>до 3-ех недель</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="about-day">
                                <p><span class="num num3 text-white strong">7</span>Оплата и запуск кампании</p>
                                <p><span class="num num3 text-white strong">8</span>Оплата оставшихся 50%</p>
                                <p><span class="num num3 text-white strong">9</span>Ведение кампании</p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <section id="partners-prorgamm">
                <div class="container">
                    <div class="row">
                        <div class="col-md-offset-1 col-md-10">
                            <div
                                class="h1-margin heading heading-border heading-middle-border heading-middle-border-center">
                                <p class="h1 text-uppercase strong"><span>ПАРТНЕРСКАЯ </span> <span class="text-orange">ПРОГРАММА</span>
                                </p>
                            </div>

                            <div class="row">
                                <p class="text strong text-uppercase h3">МЫ ВЫПЛАЧИВАЕМ 10% ОТ СУММЫ ЗАКАЗА КЛИЕНТА,
                                    КОТОРОМУ ВЫ ПОРЕКОМЕНДОВАЛИ НАШИ УСЛУГИ</p>
                                <p class="text h4">Например, если Ваш знакомый заказал настройку рекламной кампании в
                                    Яндекс.Директ по тарифу "Старт" за 25000 руб., то Вы получаете 2500 руб. (10% от
                                    заказа)</p>
                                <p class="text strong text-uppercase h3">КАК ВЫ МОЖЕТЕ РАСПОРЯДИТЬСЯ ПАРТНЕРСКИМИ
                                    СРЕДСТВАМИ:</p>

                                <ul class="h4">
                                    <li>получить наличными или переводом на карту;</li>
                                    <li>передать скидку для Вашего знакомого;</li>
                                    <li>получить скидку при Ваших дальнейших заказах;</li>
                                    <li>оплатить текущую рекламную кампанию.</li>
                                </ul>

                                <p class="text h3 strong text-uppercase">КАК СТАТЬ НАШИМ ПАРТНЕРОМ:</p>

                                <p class="text h4">Каждый наш клиент автоматически становится нашим партнером. Если Вы
                                    не являетесь нашим клиентом, но в Вашем окружении есть люди, которым Вы можете
                                    порекомендовать наши услуги - заполните форму, и мы свяжемся с Вами, ответим на
                                    вопросы и расскажем о порядке сотрудничества. Также у нас есть <span class="strong">СПЕЦПРЕДЛОЖЕНИЕ</span>
                                    для веб-студий, сайтостроителей и рекламных агентств.</p>
                                <p class="text h4 text-center red">ЗАПОЛНИТЕ ФОРМУ И НАЧНИТЕ ЗАРАБАТЫВАТЬ НА ПАРТНЕРСКОЙ
                                    ПРОГРАММЕ</p>
                            </div>

                            <div id="partnerform" class="form">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <input data-label="Имя" type="text" class="input" placeholder="Ваше имя">
                                    </div>
                                    <div class="col-md-4">
                                        <input data-label="Телефон" type="tel" class="input" placeholder="Ваш телефон">
                                    </div>
                                    <div class="col-md-4">
                                        <input data-label="Комментарий" type="text" class="input"
                                               placeholder="Комментарий">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-offset-4 col-md-4">
                                        <button data-parent="#partnerform" class="btn-form btn sender">СТАТЬ ПАРТНЕРОМ
                                        </button>
                                        <div class="responder hidden"></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

            <section id="map">
                <div class="map">
                    <!--<iframe src="https://www.google.com/maps/embed?pb=!1m16!1m10!1m3!1d1590.6893547911338!2d38.80124301743025!3d55.0709929640447!2m1!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x414a7117db2ef4b1%3A0x1504126c3cd05a82!2z0J7QutGB0LrQuNC5INC_0YAuLCA3NCwg0JrQvtC70L7QvNC90LAsINCc0L7RgdC60L7QstGB0LrQsNGPINC-0LHQuy4sIDE0MDQwMg!5e1!3m2!1sru!2sru!4v1469198367305" width="1400" height="600" frameborder="0" style="border:0" allowfullscreen=""></iframe>-->
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d18267.414524474807!2d38.75975105507817!3d55.08829003607712!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sru!2sru!4v1464674935882"
                        width="2000" height="400" frameborder="0" style="border:0" allowfullscreen=""></iframe>
                </div>

                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-md-offset-3">
                            <div class="block text-center">
                                <p class="strong text-uppercase h1">Наши <span class="text-orange">контакты</span></p>
                                <hr>
                                <p>г. Коломна, Окский проспект д. 74</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="form" class="container">
                <div class="row">
                    <div class="col-md-7">
                        <p class="h1 text-uppercase strong">Если <span class="text-orange">Вы хотите</span></p>
                        <ul class="h4">
                            <li>Получить ответы на Ваши вопросы</li>
                            <li>Заказать консультацию</li>
                            <li>Заказать бесплатный аудит Вашей рекламной кампании</li>
                            <li>Выбрать тариф или дополнительную услугу</li>
                            <li>Стать нашим партнером</li>
                            <li>Задать вопросы по сотрудничеству</li>
                        </ul>

                        <p style="margin-bottom: 0; margin-top: 2em;" class="text-uppercase strong h3">ТО заполните
                            форму <span id="formDirection" class="text-orange">СПРАВА,</span></p>
                        <p class="h4">и мы Вам перезвоним в ближайшие 10-15 минут</p>
                        <img src="/img/arr.jpg" style="position: absolute; right: 0; top: 40%;">
                    </div>
                    <div class="col-md-5">
                        <div class="block text-center">
                            <div id="footerform" class="form">
                                <input data-label="Имя" type="text" class="input" placeholder="Ваше имя">
                                <input data-label="Телефон" type="tel" class="input" placeholder="Ваш телефон">
                                <select data-label="Услуга" class="input">
                                    <option value="Получить ответы на Ваши вопросы">Получить ответы на Ваши вопросы
                                    </option>
                                    <option value="Заказать консультацию">Заказать консультацию</option>
                                    <option value="Получить прогноз бюджета для Вашей кампании">Получить прогноз бюджета
                                        для Вашей кампании
                                    </option>
                                    <option value="Заказать консультацию по оптимизации Вашей кампании">Заказать
                                        консультацию по оптимизации Вашей кампании
                                    </option>
                                    <option value="Выбрать тариф или дополнительную услугу">Выбрать тариф или
                                        дополнительную услугу
                                    </option>
                                </select>
                                <textarea data-label="Коммент" rows="3" class="input"
                                          placeholder="Комментарий"></textarea>
                                <button data-parent="#footerform" class="btn-form btn sender">ОСТАВИТЬ ЗАЯВКУ</button>
                                <div class="responder hidden"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


        </div>
        <div class="modal fade" id="callbackModalContext" tabindex="-1" role="dialog"
             aria-labelledby="defaultModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title text-center" id="defaultModalLabel">ЗАПОЛНИТЕ ФОРМУ</h4>
                    </div>
                    <div class="modal-body">
                        <p class="text-center strong">И получите подробную
                            консультацию нашего специалиста</p>
                        <div id="contextform" class="form-group form">
                            <input data-label="Имя" type="text" class="input" placeholder="Ваше имя">
                            <input data-label="Телефон" type="tel" class="input" placeholder="Ваш телефон">
                            <p class="text-center">Мы гарантируем конфиденциальность
                                Ваши данные защищены</p>
                            <button data-parent="#contextform" class="btn-form btn sender">ОСТАВИТЬ ЗАЯВКУ</button>
                            <div class="responder hidden"></div>
                        </div>

                        <div class="alert text-center hidden mt-md"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="callbackModalTable" tabindex="-1" role="dialog"
             aria-labelledby="defaultModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title text-center" id="defaultModalLabel">ЗАПОЛНИТЕ ФОРМУ</h4>
                    </div>
                    <div class="modal-body">
                        <p class="text-center strong">И получите подробную
                            консультацию нашего специалиста</p>
                        <div id="contextform" class="form-group form">
                            <input id="uslugaform" data-label="Услуга" type="hidden" class="input">
                            <input data-label="Имя" type="text" class="input" placeholder="Ваше имя">
                            <input data-label="Телефон" type="tel" class="input" placeholder="Ваш телефон">
                            <p class="text-center">Мы гарантируем конфиденциальность
                                Ваши данные защищены</p>
                            <button data-parent="#callbackModalTable" class="btn-form btn sender">ОСТАВИТЬ ЗАЯВКУ</button>
                            <div class="responder hidden"></div>
                        </div>

                        <div class="alert text-center hidden mt-md"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/footer.php"); ?>
        <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/scripts.php"); ?>
        <script src="../../vendor/fancybox/jquery.fancybox-1.2.1.pack.js"></script>
        <script src="/js/slick.min.js"></script>
        <script>

            $('.why-count').popover();
            $('.why-time').popover();

            $(".grafic").fancybox();

            $('#slider').slick({
                arrows: true,
                dots: true,
                autoplay: true,
                prevArrow: "<img style='height:110px;width: 50px; left: -34px;' class='a-left control-c next slick-prev img-responsive hidden-xs' src='/img/left.png'>",
                nextArrow: "<img style='height:110px;width: 50px; right: -35px;' class='a-right control-c next slick-next img-responsive hidden-xs' src='/img/right.png'>"

            });


            $(document).ready(function () {

                $('[data-target="#callbackModalTable"]').click(function(){
                    var that = this;
                    $('#uslugaform').val($(that).attr('data-label'));
                });

                $('.sender').click(function () {
                    var that = this;
                    var form = $($(that).attr('data-parent'));
                    var inputs = $(form).find('.input');
                    var message = "";
                    var responder = $(form).find('.responder');
                    var validated = true;


                    for (var i = 0; i < inputs.length; i++) {
                        if ($(inputs[i]).val() == "") {
                            validated = false;
                        }
                    }

                    if (validated) {
                        for (i = 0; i < inputs.length; i++) {
                            message += "<strong>" + $(inputs[i]).attr('data-label') + "</strong>: " + $(inputs[i]).val() + "<br>";
                        }
                        $.ajax({
                            type: 'post',
                            url: '/engine/Ajax.php',
                            data: {
                                action: "callback",
                                data: message
                            },
                            success: function (response) {
                                yaCounter22886983.reachGoal('context');
                                var res = JSON.parse(response);
                                if (res.result == "ok") {
                                    $(that).addClass('hidden');
                                    $(responder).addClass("alert-success").removeClass("hidden").html("Ваша заявка принята!");
                                } else {
                                    $(responder).addClass("alert-danger").removeClass("hidden").html("Произошла ошибка!");
                                }
                            },
                            error: function (response) {
                            }
                        });
                    }
                });

                $('#headercallback .sender1').click(function () {
                    var sender = $(this);
                    var form = "#headercallback";
                    var message = "Телефон: ";
                    var validated = true;
                    var phone = $(form).find('input[type="tel"]').val();
                    var alert = $(form).find('.alert');
                    if (phone == "") {
                        validated = false;
                        $(form).find('input[type="tel"]').parent().addClass('has-error');
                    }
                    if (validated) {
                        $.ajax({
                            type: 'post',
                            url: '/engine/Ajax.php',
                            data: {
                                action: "callback",
                                data: message + phone
                            },
                            success: function (response) {
                                yaCounter22886983.reachGoal('context');
                                var res = JSON.parse(response);
                                if (res.result == "ok") {
                                    $(alert).addClass("alert-success").removeClass("hidden").html("Ваша заявка принята!");
                                } else {
                                    $(alert).addClass("alert-danger").removeClass("hidden").html("Произошла ошибка!");
                                }
                            },
                            error: function (response) {
                            }
                        });
                    }
                });


                $("#owl-context").owlCarousel({

                    navigation: true, // Show next and prev buttons
                    slideSpeed: 300,
                    paginationSpeed: 400,
                    singleItem: true
                    // "singleItem:true" is a shortcut for:
                    // items : 1,
                    // itemsDesktop : false,
                    // itemsDesktopSmall : false,
                    // itemsTablet: false,
                    // itemsMobile : false

                });

            });

        </script>
        <link rel="stylesheet" href="https://cdn.callbackkiller.com/widget/cbk.css">
        <script type="text/javascript"
                src="https://cdn.callbackkiller.com/widget/cbk.js?wcb_code=fc70afff955b43b13d5ae1622fd5e25c"
                charset="UTF-8" async></script>
    </div>
</div>
</body>
</html>