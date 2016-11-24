<?php
/**
 * Created by PhpStorm.
 * User: Alex
 * Date: 09.01.2016
 * Time: 15:24
 */
include_once($_SERVER['DOCUMENT_ROOT']."/engine/App.php"); ?>
<!DOCTYPE html>
<html lang="ru-RU">
<head>
    <!-- Basic -->
    <meta charset="utf-8">
    <meta name="google-site-verification" content="roI4WhDGEBeE6qTZ8QqUF1LCAb2Ck_xvxCopHxZjl3c" />
    <meta name="keywords" content="одностраничный, лендинг, landing page, лендинг пейдж, лендингпейдж, одностроничник, сайт в одну страницу, одностраничный сайт, создать одностраничный сайт, создать лендингпейдж, сделать сайт, создать сайт, разработать одностраничник, создать одностраничник, сайт, сайтов, сайты, сайта, интернет магазин, интернетмагазин, интернет-магазин, создать, сделать, разработать, спроектировать, прототип, купить, цена, стоимость, продающий сайт, продающего сайта"/>
    <meta name="description" content="Создание одностраничного сайта. Создание продающего сайта для контекстной рекламы." />
    <?php include_once($_SERVER['DOCUMENT_ROOT']."/mtags.php"); ?>
    <title>Создание лендинг пейдж. Одностраничник. Продающий сайт.</title>
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="../../img/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="../../img/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="../../img/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="../../img/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="../../img/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="../../img/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="../../img/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="../../img/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../../img/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="../../img/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../../img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="../../img/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../../img/favicon/favicon-16x16.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="../../img/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- Web Fonts  -->
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800%7CShadows+Into+Light" rel="stylesheet" type="text/css">
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/css.php"); ?>
    <!-- Current Page CSS -->
    <link rel="stylesheet" href="/vendor/rs-plugin/css/settings.css" media="screen">
    <link rel="stylesheet" href="/vendor/rs-plugin/css/layers.css" media="screen">
    <link rel="stylesheet" href="/vendor/rs-plugin/css/navigation.css" media="screen">
    <link rel="stylesheet" href="/vendor/circle-flip-slideshow/css/component.css" media="screen">
    <script src="/vendor/modernizr/modernizr.min.js"></script>
    <!-- Head Libs -->
    <style>
        html #header.header-semi-transparent, html #header.header-semi-transparent-light {
            min-height: 85px !important;
            width: 100%;
            background: rgba(0, 0, 0, 0.89);
            position: absolute;
            top: 0;
        }
        .page-header {margin-bottom: 0;     border-bottom: 5px solid #333333;}
        div.main { margin-top: 85px}
        #head-block {
            padding: 4em 0;
        }
        #head-block p {
            color: #ffffff;
        }
        #head-block .form {
            background: rgba(0,0,0,0.66);
            padding: 1.5em 3em;
        }
        #head-block .list li {padding-left: 3em}
        .disp_inline{display: inline;}

    </style>
</head>
<body>
<script>
    (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
            (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
        m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
    })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

    ga('create', 'UA-78682752-1', { 'userId': 'USER_ID' });
    ga('require', 'displayfeatures');
    ga('require', 'linkid');
    ga('send', 'pageview');

    /* Accurate bounce rate by time */if (!document.referrer ||
        document.referrer.split('/')[2].indexOf(location.hostname) != 0)
        setTimeout(function(){
            ga('send', 'event', 'Новый посетитель', location.pathname);
        }, 15000);

</script>


<!-- Yandex.Metrika counter -->
<script src="https://mc.yandex.ru/metrika/watch.js" type="text/javascript"></script>
<script type="text/javascript">
    try {
        var yaCounter22886983 = new Ya.Metrika({
            id:22886983,
            clickmap:true,
            trackLinks:true,
            accurateTrackBounce:true,
            webvisor:true,
            trackHash:true
        });
    } catch(e) { }
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/22886983" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->


<!-- Rating@Mail.ru counter -->
<script type="text/javascript">
    var _tmr = window._tmr || (window._tmr = []);
    _tmr.push({id: "2693142", type: "pageView", start: (new Date()).getTime()});
    (function (d, w, id) {
        if (d.getElementById(id)) return;
        var ts = d.createElement("script"); ts.type = "text/javascript"; ts.async = true; ts.id = id;
        ts.src = (d.location.protocol == "https:" ? "https:" : "http:") + "//top-fwz1.mail.ru/js/code.js";
        var f = function () {var s = d.getElementsByTagName("script")[0]; s.parentNode.insertBefore(ts, s);};
        if (w.opera == "[object Opera]") { d.addEventListener("DOMContentLoaded", f, false); } else { f(); }
    })(document, window, "topmailru-code");
</script><noscript><div style="position:absolute;left:-10000px;">
        <img src="//top-fwz1.mail.ru/counter?id=2693142;js=na" style="border:0;" height="1" width="1" alt="Рейтинг@Mail.ru" />
    </div></noscript>
<!-- //Rating@Mail.ru counter -->
<div class="body">
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . '/engine/parts/header.php'); ?>
    <div role="main" class="main">
        <section class="page-header">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            <li><a href="/">Главная</a></li>
                            <li><a href="/services.php"> Наши услуги</a></li>
                            <li class="active">Создание лендингов</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <section id="head-block" class="parallax mt-none mb-none section section-text-light section-parallax section-center"
                 data-stellar-background-ratio="0"
                 style="background-image: url('/img/backgrounds/rocket.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading text-center">
                            <h1 class="h1 mb-xl disp_inline">Создание лендингов</h1>  <h2 class="h1 disp_inline"><strong>от профессионалов</strong></h2>
                        </div>
                    </div>
                </div>
                <div class="row mt-xl">
                    <div class="col-md-6 col-md-offset-1">
                        <p class="h2">Наши ключевые преимущества:</p>

                        <ul class="list text-left list-icons list-icons-lg list-primary list-borders">
                            <li><p class="h4"> <i class="fa fa-check"></i>10 лет на рынке разработки сайтов</p></li>
                            <li><p class="h4"><i class="fa fa-check"></i> Более 800 клиентов</p></li>
                            <li><p class="h4"><i class="fa fa-check"></i> Конверсия из посетителей в заказы 5-20%</p></li>
                            <li><p class="h4"><i class="fa fa-check"></i> Домен, хостинг и настройка Метрики в подарок!</p></li>
                            <li><p class="h4"><i class="fa fa-check"></i> Срок разработки: от 3 дней</p></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <div class="form">
                            <div class="heading heading-border heading-bottom-border">
                                <p class="h5 heading">ПОЛУЧИТЕ <strong>БЕСПЛАТНУЮ КОНСУЛЬТАЦИЮ</strong> ПО УВЕЛИЧЕНИЮ ВАШИХ ПРОДАЖ</p>
                            </div>
                            <div class="form-group">
                                <input type="tel" class="form-control" placeholder="Введите Ваш телефон">
                            </div>
                              <button class="btn btn-3d btn-secondary mr-xs mb-sm btn-lg btn-block sender">Получить консультацию</button>
                            <div class="text-center">
                                <small><i class="fa fa-shield"></i> Ваши данные защищены</small>
                            </div>
                            <div class="alert text-center mt-md hidden"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="howwecanhelp" class="mt-none section-default-scale-1">
             <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading text-center">
                            <p class="h1 mt-xl">Как мы можем <strong>увеличить Вашу прибыль?</strong></p>
                        </div>
                    </div>
                </div>
                 <div class="row mt-xl">
                     <div class="col-md-4">
                         <div class="feature-box feature-box-tertiary feature-box-style-5">
                             <div class="feature-box-icon">
                                 <i class="icon-trophy icons"></i>
                             </div>
                             <div class="feature-box-info">
                                 <h4 class="mb-sm">Создание Лендингов</h4>
                                 <p class="mb-lg">Разработка продающих посадочных страниц (лендингов) под ключ: от
                                     написания ТЗ и эксклюзивного дизайна до подключения скриптов и Яндекс.Метрики с целями</p>
                             </div>
                         </div>
                     </div>
                     <div class="col-md-4">
                         <div class="feature-box feature-box-tertiary feature-box-style-5">
                             <div class="feature-box-icon">
                                 <i class="icon-speedometer icons"></i>
                             </div>
                             <div class="feature-box-info">
                                 <h4 class="mb-sm">Контекстная реклама</h4>
                                 <p class="mb-lg">Очень качественная настройка Яндекс.Директа и Google Adwords.
                                     Мы гарантируем вам CTR от 5%.</p>
                             </div>
                         </div>
                     </div>
                     <div class="col-md-4">
                         <div class="feature-box feature-box-tertiary feature-box-style-5">
                             <div class="feature-box-icon">
                                 <i class="icon-cloud-upload icons"></i>
                             </div>
                             <div class="feature-box-info">
                                 <h4 class="mb-sm">Маркетинг-киты</h4>
                                 <p class="mb-lg">Создание эффектных, стильных маркетинг-китов: презентаций продукции и ваших услуг.</p>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="row mt-xl">
                     <div class="col-md-4">
                         <div class="feature-box feature-box-tertiary feature-box-style-5 appear-animation fadeInUp appear-animation-visible" data-appear-animation="fadeInUp" data-appear-animation-delay="0">
                             <div class="feature-box-icon">
                                 <i class="icon-envelope icons"></i>
                             </div>
                             <div class="feature-box-info">
                                 <h4 class="mb-sm">A/B тестирование</h4>
                                 <p class="mb-lg">Сплит тестирование любых элементов лендинга в профессиональных тест-системах</p>
                             </div>
                         </div>
                     </div>
                     <div class="col-md-4">
                         <div class="feature-box feature-box-tertiary feature-box-style-5 appear-animation fadeInUp appear-animation-visible" data-appear-animation="fadeInUp" data-appear-animation-delay="300" style="animation-delay: 300ms;">
                             <div class="feature-box-icon">
                                 <i class="icon-lock icons"></i>
                             </div>
                             <div class="feature-box-info">
                                 <h4 class="mb-sm">SMM-реклама</h4>
                                 <p class="mb-lg">Продвижение в социальных сетях: вКонтакте и других. Настройка таргетированной рекламы</p>
                             </div>
                         </div>
                     </div>
                     <div class="col-md-4">
                         <div class="feature-box feature-box-tertiary feature-box-style-5 appear-animation fadeInUp appear-animation-visible" data-appear-animation="fadeInUp" data-appear-animation-delay="600" style="animation-delay: 600ms;">
                             <div class="feature-box-icon">
                                 <i class="icon-layers icons"></i>
                             </div>
                             <div class="feature-box-info">
                                 <h4 class="mb-sm">Маркетинговый аудит</h4>
                                 <p class="mb-lg">Проведение анализа конкурентов, выявление
                                     преимуществ, составление оптимальной структуры</p>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
        </section>
        <section id="landingprice" class="section section-text-light mt-none mb-none"
                 style="background-image: url('/img/slides/slide-bg-full-compressed.jpg');background-repeat: no-repeat; background-position: bottom center; background-color: black">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading text-center">
                            <p class="h1 mb-xl">Цена на разработку лендингов</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="pricing-table princig-table-flat spaced no-borders">
                        <div class="col-md-3 col-sm-6">
                            <div class="plan">
                                <h3 data-value="econom">Эконом<span> 24 999 руб.</span></h3>
                                <ul>
                                    <li>Разработка прототипа (ТЗ)</li>
                                    <li>Эксклюзивный дизайн</li>
                                    <li>Верстка дизайна и<br> наполнение лендинга</li>
                                    <li>Подключение скриптов</li>
                                    <li>Подключение Яндекс.Метрики и настройка 1 цели</li>
                                    <li><button data-value="econom" data-toggle="modal" data-target="#orderLandingModal" class="btn btn-default">Заказать</button></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="plan">
                                <h3 data-value="standard">Стандарт<span>32 999 руб.</span></h3>
                                <ul>
                                    <li><strong>Все опции эконом-пакета <i class="fa fa-plus"></i> </strong></li>
                                    <li>ПРЕМИУМ дизайн</li>
                                    <li>Мобильная версия</li>
                                    <li>Анимация (по желанию)</li>
                                    <li>Меню для лендинга</li>
                                    <li>Настройка 3 целей в Метрике</li>
                                    <li><button data-value="standard" data-toggle="modal" data-target="#orderLandingModal" class="btn btn-default">Заказать</button></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 center">
                            <div class="plan most-popular">
                                <h3 data-value="business">Бизнес<em class="desc">популярный пакет</em><span> 44 999 руб.</span></h3>
                                <ul>
                                    <li><strong>Все опции базового пакета <i class="fa fa-plus"></i> </strong></li>
                                    <li>Email-уведомления о заказах</li>
                                    <li>Онлайн-консультант (по выбору)</li>
                                    <li>Базовая настройка Яндекс.Директ</li>
                                    <li>Рекомендации маркетолога</li>

                                    <li><button data-value="business" data-toggle="modal" data-target="#orderLandingModal" class="btn btn-primary">заказать!</button></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="plan">
                                <h3 data-value="vip"><strong><i class="fa fa-star"></i> VIP <i class="fa fa-star"></i></strong><span> от 55 000 руб.</span></h3>
                                <ul>
                                    <li><strong>Все опции бизнес-пакета <i class="fa fa-plus"></i> </strong></li>
                                    <li>Подключение CRM-системы</li>
                                    <li>Подключение виртуального номера</li>
                                    <li>Полная аналитика входящих заявок</li>
                                    <li>Советы по повышению конверсий и продаж</li>
                                    <li><button data-value="vip" data-toggle="modal" data-target="#orderLandingModal" class="btn btn-primary">заказать!</button></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="ourclients">
            <div class="container">
                <div class="row">
                    <div class="heading heading-border heading-middle-border heading-middle-border-center mt-xl">
                        <p class="h1">Наши <strong>Клиенты</strong></p>
                    </div>
                    <div class="content-grid mt-lg mb-lg">
                        <div class="row content-grid-row">
                            <div class="content-grid-item col-md-3 center">
                                <img class="img-responsive" src="/img/logos/logo-1.png" alt="Создание одностраничного сайта">
                            </div>
                            <div class="content-grid-item col-md-3 center">
                                <img class="img-responsive" src="/img/logos/cbi.png" alt="landing page">
                            </div>
                            <div class="content-grid-item col-md-3 center">
                                <img class="img-responsive" src="/img/logos/logo-3.png" alt="лендингпейдж">
                            </div>
                            <div class="content-grid-item col-md-3 center">
                                <img class="img-responsive" src="/img/logos/logo-10.png" alt="сайт в одну страницу">
                            </div>
                        </div>
                        <div class="row content-grid-row">
                            <div class="content-grid-item col-md-3 center">
                                <img class="img-responsive" src="/img/logos/palla.png" alt="одностраничный сайт">
                            </div>
                            <div class="content-grid-item col-md-3 center">
                                <img class="img-responsive" src="/img/logos/logo-6.png" alt="создать одностраничный сайт">
                            </div>
                            <div class="content-grid-item col-md-3 center">
                                <img class="img-responsive" src="/img/logos/logo-7.png" alt="сделать сайт">
                            </div>
                            <div class="content-grid-item col-md-3 center">
                                <img class="img-responsive" src="/img/logos/logo-8.png" alt="создать сайт">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="testimonial testimonial-style-4">
                                <blockquote>
                                    <p>Лендинг разрабатывали дополнительно к основному интернет-магазину, для увеличения продаж
                                    в сезон. Заявок было много - больше 20 штук каждый день, не успевали обрабатывать, даже иногда
                                    приходилось отключать, чтобы не терять клиентов. Отдельное спасибо за хорошую и экономную
                                        рекламу в директе.</p>
                                </blockquote>
                                <div class="testimonial-arrow-down"></div>
                                <div class="testimonial-author">
                                    <div class="testimonial-author-thumbnail">
                                        <img src="/img/clients/1-55x55.jpg" class="img-responsive img-circle" alt="заказать лендинг">
                                    </div>
                                    <p><strong>Мария Викторовна</strong><span>Palla - оптовое производство одежды по России</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="testimonial testimonial-style-4">
                                <blockquote>
                                    <p>До этого обращался в другую студию - там зарядили баснословную цену, а в итоге так ничего и не вышло.
                                        Потом знакомый посоветовал обратиться к вам.
                                        Всего за неделю получил свой лендинг, с первого дня
                                        пошли заявки! Спасибо за качество и оперативность!</p>
                                </blockquote>
                                <div class="testimonial-arrow-down"></div>
                                <div class="testimonial-author">
                                    <div class="testimonial-author-thumbnail">
                                        <img src="/img/clients/2-55x55.jpg" class="img-responsive img-circle" alt="сайт купить">
                                    </div>
                                    <p><strong>Сергей Жеремесов</strong><span>Лайтово - картасные автошторки</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="testimonial testimonial-style-4">
                                <blockquote>
                                    <p>Заказывал лендинг <a target="_blank" href="http://www.beton-corp.ru">beton-corp.ru</a>, через 10 дней
                                    запустили. Были потом правки и исправления, но в сроки уложились, спасибо. </p>
                                </blockquote>
                                <div class="testimonial-arrow-down"></div>
                                <div class="testimonial-author">
                                    <div class="testimonial-author-thumbnail">
                                        <img src="/img/clients/3-55x55.jpg" class="img-responsive img-circle" alt="купить сайт">
                                    </div>
                                    <p><strong>Михаил Шулаков</strong><span>ООО "Корпорация Бетона"</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="testimonial testimonial-style-4">
                                <blockquote>
                                    <p>Наш "лендосайт" по строительству, отделке и ремонту даже без рекламы
                                        продвинулся и дает заказы. Спасибо за работу. Будем сотрудничать дальше.</p>
                                </blockquote>
                                <div class="testimonial-arrow-down"></div>
                                <div class="testimonial-author">
                                    <div class="testimonial-author-thumbnail">
                                        <img src="/img/clients/4-55x55.jpg" class="img-responsive img-circle" alt="заказать страницу приземления">
                                    </div>
                                    <p><strong>Андрей Сергеевич</strong><span>ООО "Строймастерс"</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="garanty">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <p class="h1 text-center heading heading-border">С нами <strong>надежно.</strong></p>
                    </div>
                </div>
                <div class="row mt-xl">
                    <div class="col-md-4">
                        <div class="feature-box feature-box-tertiary feature-box-style-5">
                            <div class="feature-box-icon">
                                <i class="icon-trophy icons"></i>
                            </div>
                            <div class="feature-box-info">
                                <h4 class="mb-sm">Работа по договору</h4>
                                <p class="mb-lg">Предоставляем все документы на работы и четко следим на исполнением
                                обязательст. Мы ценим своих клиентов и всегда находимся на связи.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box feature-box-tertiary feature-box-style-5">
                            <div class="feature-box-icon">
                                <i class="icon-speedometer icons"></i>
                            </div>
                            <div class="feature-box-info">
                                <h4 class="mb-sm">Соблюдение сроков</h4>
                                <p class="mb-lg">Мы всегда исполняем свои обещания и делаем работу в срок.
                                За срыв сроков и качество работы несем полную ответственность.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box feature-box-tertiary feature-box-style-5">
                            <div class="feature-box-icon">
                                <i class="icon-cloud-upload icons"></i>
                            </div>
                            <div class="feature-box-info">
                                <h4 class="mb-sm">Гибкая оплата</h4>
                                <p class="mb-lg">Начинаем работу над Вашим проектом по предоплате. Предоставляем возможности
                                рассрочки и оплаты только за результат.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading heading-border heading-middle-border heading-middle-border-center mt-xl">
                            <p class="h1 mb-none">ЗАКАЖИТЕ <strong class="text-color-primary">БЕСПЛАТНУЮ</strong> КОНСУЛЬТАЦИЮ</p>
                            <p class="">по увеличению продаж вашего лендинга</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 col-md-offset-4">
                        <div id="landing_consult_form">
                            <div class="form-group mt-xl">
                                <input type="text" class="form-control" placeholder="Введите Ваше имя">
                            </div>
                            <div class="form-group">
                                <input type="tel" class="form-control" placeholder="Введите Ваш телефон">
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" placeholder="Введите Ваш e-mail">
                            </div>
                            <button class="btn btn-3d btn-secondary mr-xs mb-sm btn-lg btn-block sender">Получить консультацию</button>
                            <div class="text-center">
                                <small><i class="fa fa-shield"></i> Ваши данные защищены</small>
                            </div>
                            <div class="alert alert-danger text-center hidden"></div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <section id="examles">
            <div class="container">
                <div class="row">
                    <div class="heading heading-border heading-middle-border heading-middle-border-center mt-xl">
                        <p class="h1">Примеры <strong>Работ</strong></p>
                    </div>
                </div>
                <div class="row lightbox"  data-plugin-options='{"delegate": "a", "type": "image", "gallery": {"enabled": true}}'>
                    <ul class="portfolio-list sort-destination" data-sort-id="portfolio">
                        <li class="col-md-6 col-sm-6 col-xs-12 isotope-item websites">
                            <div class="portfolio-item"  >
                                <a href="/img/projects/korpbeton.jpg">
                                    <span class="thumb-info">
                                        <span class="thumb-info-wrapper">
                                            <img src="/img/projects/korpbeton545x341.jpg" class="img-responsive" alt="купить сайт">
                                            <span class="thumb-info-title">
                                                <span class="thumb-info-inner">Корпорация Бетона</span>
                                                <span class="thumb-info-type">Лендинг</span>
                                            </span>
                                            <span class="thumb-info-action">
                                                <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                            </span>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </li>
                        <li class="col-md-6 col-sm-6 col-xs-12 isotope-item logos">
                            <div class="portfolio-item">
                                <a href="/img/projects/laitovo.jpg">
                                    <span class="thumb-info">
                                        <span class="thumb-info-wrapper">
                                            <img src="/img/projects/laitovo545x341.jpg" class="img-responsive" alt="лендинг цена">
                                            <span class="thumb-info-title">
                                                <span class="thumb-info-inner">Лайтово</span>
                                                <span class="thumb-info-type">Лендинг</span>
                                            </span>
                                            <span class="thumb-info-action">
                                                <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                            </span>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </li>
                         <li class="col-md-6 col-sm-6 col-xs-12 isotope-item logos">
                            <div class="portfolio-item">
                                <a href="/img/projects/nerudstroy.jpg">
                                    <span class="thumb-info">
                                        <span class="thumb-info-wrapper">
                                            <img src="/img/projects/nerudstroy545x341.jpg" class="img-responsive" alt="страница приземления">
                                            <span class="thumb-info-title">
                                                <span class="thumb-info-inner">НерудСтрой</span>
                                                <span class="thumb-info-type">Лендинг</span>
                                            </span>
                                            <span class="thumb-info-action">
                                                <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                            </span>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </li>
                        <li class="col-md-6 col-sm-6 col-xs-12 isotope-item brands">
                            <div class="portfolio-item">
                                <a href="/img/projects/pallaPromt1.jpg">
                                    <span class="thumb-info">
                                        <span class="thumb-info-wrapper">
                                            <img src="/img/projects/pallaPromt1545x341.jpg" class="img-responsive" alt="страница приземления купить">
                                            <span class="thumb-info-title">
                                                <span class="thumb-info-inner">Palla</span>
                                                <span class="thumb-info-type">Лендинг</span>
                                            </span>
                                            <span class="thumb-info-action">
                                                <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                            </span>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </li>
                        <li class="col-md-6 col-sm-6 col-xs-12 isotope-item brands">
                            <div class="portfolio-item">
                                <a href="/img/projects/buildmasterz.jpg">
                                    <span class="thumb-info">
                                        <span class="thumb-info-wrapper">
                                            <img src="/img/projects/buildmasterz545x341.jpg" class="img-responsive" alt="купить сайт лендинг">
                                            <span class="thumb-info-title">
                                                <span class="thumb-info-inner">Строймастерс</span>
                                                <span class="thumb-info-type">Лендинг</span>
                                            </span>
                                            <span class="thumb-info-action">
                                                <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                            </span>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </li>
                        <li class="col-md-6 col-sm-6 col-xs-12 isotope-item brands">
                            <div class="portfolio-item">
                                <a href="/img/projects/comfortstyle.jpg">
                                    <span class="thumb-info">
                                        <span class="thumb-info-wrapper">
                                            <img src="/img/projects/comfortstyle545x341.jpg" class="img-responsive" alt="купить одностраничник">
                                            <span class="thumb-info-title">
                                                <span class="thumb-info-inner">Уют-Стиль</span>
                                                <span class="thumb-info-type">Лендинг</span>
                                            </span>
                                            <span class="thumb-info-action">
                                                <span class="thumb-info-action-icon"><i class="fa fa-link"></i></span>
                                            </span>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <section class="call-to-action mb-xl">
            <div class="call-to-action-content">
                <h3 class="h3">ЗАСТАВЬ СВОЙ <strong>БИЗНЕС РАБОТАТЬ НА 200%</strong></h3>
                <p>Получите <strong>бесплатную консультацию</strong> по увеличению ваших продаж</p>
            </div>
            <div class="call-to-action-btn">
                <button data-toggle="modal" data-target="#callbackModal" class="btn btn-lg btn-primary">Получить консультацию</button>
            </div>
        </section>
    </div>
    <?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/footer.php"); ?>
</div>
<?php include_once($_SERVER['DOCUMENT_ROOT'] . "/engine/parts/scripts.php"); ?>
<link rel="stylesheet" href="https://cdn.callbackkiller.com/widget/cbk.css">
<script type="text/javascript" src="https://cdn.callbackkiller.com/widget/cbk.js?wcb_code=fc70afff955b43b13d5ae1622fd5e25c" charset="UTF-8" async></script>
</body>
</html>