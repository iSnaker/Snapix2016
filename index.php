<?php
/**
 * Created by PhpStorm.
 * User: Denis
 * Date: 04.07.2016
 * Time: 15:09
 */


include_once($_SERVER['DOCUMENT_ROOT']."/engine/classes/App.php");

$app = new App();

if (isset($_GET['path'])){
    switch ($_GET['path']){
        case "seo":
            $title = "Продвижение сайтов в топ 10. Заказать продвижение сайта. Вебстудия Snapix.";
            $keywords = "Продвижение сайтов в топ 10 вебстудия создать сайт цена продвижение топ бизнеса комплексное seo реклама маркетинг яндекс";
            $description = "Продвижение сайтов в топ 10. Заказать продвижение сайта. Продвижение сайтов - привлечение потенциальных клиентов из интернета при помощи поисковых систем.";
            $includable = array("/engine/pages/seo.php");
            $add_css = array("/css/fixed_header.css","/css/page-seo.css", "https://cdn.callbackkiller.com/widget/cbk.css");
            $add_js = array("/js/page-seo.js");
            break;
        case "shop":
            $keywords = "вебстудия, создать, создание, разработка, интернет магазина, интернет-магазина, интернет продаж, оптовый интернет магазин, большого интернет магазина, стоимость, цены, цену, цена, создание для бизнеса интернет магазина, маленького интернет магазина, улучшить интернет магазин, продающий интернет магазин, продающий одностраничник интернет магазин, создать одностраничный интернет магазин, мини интернет магазин, сайт для продажи товара, интернет shop, интернет магазинчек, интернет магазин создание цены, интернет магазин создание стоимость, интернет магазин создание и раскрутка сайта, интернет магазин создание дешево, дешего, со скидкой, акция, продвижение интернет магазина, продвижение, поднять, топ, в поисковой системе, в поисковике";
            $description = "Создание сайтов для бизнеса. Создание продающего интернет магазина и готовых решений для бизнеса по всей России.";
            $title = "Создание интернет-маназинов. Вебстудия Snapix.";
            $includable = array("/engine/pages/shop.php");
            $add_css = array("/css/fixed_header.css","/css/page-shop.css");
            break;
        case "404":
            $title = "404";
            $includable = array("/engine/pages/404.php");
            $add_css = array("/css/fixed_header.css");
            break;
        case "works":
            $title = "Наши работы. Агентство Snapix.";
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";
            $categories = $app->db->get("*","projects_categories","WHERE `hidden` = '0'");
            $projects = $app->db->get("*",'projects',"ORDER BY `deployed` DESC");
            $add_css = array("/css/fixed_header.css","/css/page-works.css");
            $includable = array("/engine/pages/portfolio.php");
            break;
        case "project":
            $project = $app->db->get("*, DATE_FORMAT(`deployed`, '%m.%Y') as `deployed`", "projects", " WHERE `id`='".$_GET['id']."' LIMIT 1");
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";

            $title = "Проект ".$project->name;
            $add_css = array("/css/fixed_header.css");
              $includable = array("/engine/pages/project.php");
            break;
        case "landing":
            $title = "Заказать лендинг. Landing Page по лучшим ценам с конверсией.";
            $add_css = array("/css/fixed_header.css");
            $includable = array("/engine/pages/landing.php");
            break;
        case "support":
            $title = "Заказать поддержку сайтов.";
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";

            $add_css = array("/css/fixed_header.css","/css/page-support.css");
            $includable = array("/engine/pages/support.php");
            break;
        case "context":
            $title = "Заказать контекстную рекламу. Агентство Snapix.";
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";

            $add_css = array("/css/fixed_header.css","/css/gocontext.css","/css/slick.css","/css/slick-theme.css");
            $add_js = array('/vendor/fancybox/jquery.fancybox-1.2.1.pack.js','/js/slick.min.js','/js/context.js');
            $includable = array("/engine/pages/context.php");
            break;
        case "kalkulyator-konteksta":
            $title = "Snapix - Калькулятор контекста";
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";

            $add_css = array("/css/fixed_header.css","/css/bootstrap-slider.min.css","/css/calc.css");
            $add_js = array('/js/bootstrap-slider.min.js','/js/context-calc.js');
            $includable = array("/engine/pages/kalkulyator-konteksta.php");
            break;
        case "remont":
            $title = "Ремонт компьютеров с выездом на дом в Коломне";
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";

            $add_css = array("/css/fixed_header.css");
            //$add_js = array('/js/bootstrap-slider.min.js','/js/context-calc.js');
            $includable = array("/engine/pages/remont.php");
            break;
        case "videonablyudenie-v-kolomne":
            $title = "Заказать видеонаблюдение в Коломне";
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";

            $add_css = array("/css/fixed_header.css","/css/video_security.css");
            //$add_js = array('/js/bootstrap-slider.min.js','/js/context-calc.js');
            $includable = array("/engine/pages/video.php");
            break;
        case "contacts":
            $title = "Snapix - Контакты";
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";

            $includable = array("/engine/pages/contacts.php");
            $add_css = array("/css/fixed_header.css");
            $add_js = array("http://maps.google.com/maps/api/js?sensor=false","/js/contacts_map.js");
            break;
        case "store":
            $keywords = "вебстудия создать сайт цена создание для бизнеса лендинг визитка продающий одностраничник интернет магазин";
            $description = "Создание сайтов для бизнеса. Создание продающих сайтов и готовых решений для бизнеса в Коломне и Москве.";

            $add_css = array("/css/fixed_header.css","/css/page-store.css");
            if (isset($_GET['product'])){
                $product = $app->db->get('*','shop_products',"WHERE `id`='".$_GET['product']."'");
                $images = array();
                $imgs = $app->db->get('*','shop_products_images',"WHERE `product_id` = '".$product->id."'");

                if (is_array($imgs)){ $images = $imgs; } else {array_push($images, $imgs); }
                $product->images = $images;

                $title = "Купить готовый проект '".$product->name."'";
                $includable = array("/engine/pages/shop.project.php");
            } else {
                $title = "Купить готовый сайт";
                $description = "";
                $keywords = "";
                $categories = $app->db->get('*','shop_categories');
                $products = $app->db->get('*','shop_products');
                $includable = array("/engine/pages/store.php");
            }
            break;
        default:
            header('Location: /404');
            break;
    }
    include_once($_SERVER["DOCUMENT_ROOT"] . $app->default_template);
} else {
    // main page
    $page_class = 'mainpage';
    $title = "Создание сайтов и интернет магазинов. Реклама и продвижение сайта";
    $description = "Создание сайтов для бизнеса. Создание продающих сайтов. Разработка сайтов и интернет магазинов / SEO / Контекстная реклама / увеличение продаж / поиск клиентов..";
    $keywords = "создание сайтов, продвижение сайтов, разработка сайтов, реклама сайта, создание интернет магазина, seo сайта, интернет маркетинг, маркетинговое агенство, продающий сайт, продающий контент для сайта, контент для сайта, продающие текста, копирайтинг, текста на сайт, сайт, сайтов, сайта, сайты, интернет магазин, интернет-магазин, создание, разработка, сделать, разработать, спроектировать, дизайн, продвижение, топ, в топ, яндекс, yandex, google, mail, rambler, yahoo, гугл, гоогле, рамблер, маил, SEO, сео, продвижение в поисковике, поисковик, поисковике, поисковика, реклама, рекламировать, контекстная, рся, roi, cpa, баннерная, баннерная реклама, поиск клиентов, увеличение клиентов, посещаемость, увеличить посещаемость, увеличить продажи, повысить прибыль, найти клиентов, лиды, лидов, лид, анализ, отчет, директ, adwords, адвордс, web";
    $includable = array(
        "/engine/pages/home.php");

    # $add_css = array('/css/works.css');
    # $add_js = array('/js/jquery.filterizr.min.js', '/js/works.js');

    include_once($_SERVER["DOCUMENT_ROOT"]  . $app->default_template);
}






?>