<footer id="footer">
    <div class="container">
        <div class="row">
            <div class="footer-ribbon">
                <span>Мы на связи</span>
            </div>

            <div id="footerForm">
            <div class="col-md-10 col-md-offset-2">
                <h1 class="strong mb-none">Быстрая заявка на услуги</h1>
                <h4 class="h1 strong mt-none">Вы хотите заказать...</h4>
            </div>
            <div class="col-md-4 col-md-offset-2">

                <div class="rounded_checkbox">
                    <div class="roundedTwo icon">
                        <input type="checkbox" value="Продвижение сайта" id="roundedTwo1" name="check" />
                        <label for="roundedTwo1"></label>
                    </div>
                    <p class="heading">Продвижение сайта</p>
                </div>
                <div class="rounded_checkbox">
                    <div class="roundedTwo icon">
                        <input type="checkbox" value="Создание сайта" id="roundedTwo2" name="check" />
                        <label for="roundedTwo2"></label>
                    </div>

                    <p class="heading">Создание сайта</p>
                </div>
                <div class="rounded_checkbox">
                    <div class="roundedTwo icon">
                        <input type="checkbox" value="Аудит сайта" id="roundedTwo3" name="check" />
                        <label for="roundedTwo3"></label>
                    </div>
                    <p class="heading">Аудит сайта</p>
                </div>
                <div class="rounded_checkbox">
                    <div class="roundedTwo icon">
                        <input type="checkbox" value="Контекстная реклама" id="roundedTwo4" name="check" />
                        <label for="roundedTwo4"></label>
                    </div>
                    <p class="heading">Контекстная реклама</p>
                </div>
            </div>
            <div class="col-md-5">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon" id="basic-addon1"><i class="fa fa-laptop" aria-hidden="true"></i></span>
                                <input
                                    data-label="Сайт"
                                    type="text"
                                    class="form-control input"
                                    placeholder="Ваш сайт" aria-describedby="basic-addon1">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon" id="basic-addon1"><i class="fa fa-user" aria-hidden="true"></i></span>
                                <input
                                    data-label="Имя клиента"
                                    type="text"
                                    class="form-control input"
                                    placeholder="Ваше имя" aria-describedby="basic-addon1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-addon" id="basic-addon1"><i class="fa fa-phone" aria-hidden="true"></i></span>
                            <input
                                data-label="Телефон"
                                type="tel"
                                class="form-control input required"
                                placeholder="Ваш телефон" aria-describedby="basic-addon1">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-addon" id="basic-addon1"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                            <input
                                data-value="E-mail"
                                type="text"
                                class="form-control input"
                                placeholder="Ваш e-mail" aria-describedby="basic-addon1">
                        </div>
                    </div>
                </div>

                    <div class="form-group mt-md">
                        <textarea
                            data-label="Сообщение"
                            class="form-control input"
                            rows="" placeholder="Ваше сообщение"></textarea>
                    </div>
                <button type="button" class="btn btn-block btn-lg btn-3d btn-secondary mr-xs mb-sm sender">Отправить</button>
                <div class="alert hidden"></div>
            </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-3">
                <h4>Последний проект</h4>
                <?php

             /*   try {
                    $project = new stdClass();
                    $project->name = "";
                    $project->image = "";
                    $project->id = 0;

                    include_once($_SERVER['DOCUMENT_ROOT'] . '/engine/App.php');
                    $app = new App();

                    $project = $app->db->get("*, DATE_FORMAT(`deployed`, '%m.%Y') as `deployed`", "projects", " ORDER BY `id` DESC LIMIT 1");
                    if (isset($project)){
                        print ("
                                                <img class='img-responsive img-thumbnail' src='/img/projects/$project->image' alt='Snapix'>
                                                <p style='color: white' class='h3 mt-md mb-md'>$project->name</p>
                                                <a rel='nofollow' class='btn btn-primary' href='/project.php?id=$project->id'>Открыть в портфолио</a>
                                            ");
                    }
                }catch (Exception $e){}
*/
                ?>
            </div>
            <div class="col-md-4 col-md-offset-1">
                <div class="contact-details" itemscope itemtype="http://schema.org/Organization">
                    <span itemprop="name" style="display: none;">Snapix</span>
                    <h4>Контакты</h4>
                    <ul class="contact">
                        <li><p><i class="fa fa-map-marker"></i> <strong>Адрес:</strong><span class="adr" itemprop="address"><?php App::address(); ?></span></p></li>
                        <li><p><i class="fa fa-phone"></i> <strong>Телефон:</strong><span class="tel" itemprop="tel"> <?php App::phone(); ?></span></p></li>
                        <li><p><i class="fa fa-envelope"></i> <strong>Email:</strong> <a rel="nofollow" href="mailto:mail@snapix.ru" class="email" itemprop="email">mail@snapix.ru</a></p></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <h4>Мы в соцсетях</h4>
                <script type="text/javascript" src="//vk.com/js/api/openapi.js?117"></script>
                <!-- VK Widget -->
                <div id="vk_groups"></div>
                <script type="text/javascript">
                    VK.Widgets.Group("vk_groups", {mode: 0, width: "280", height: "120", color1: 'FFFFFF', color2: '2B587A', color3: '5B7FA6'}, 46612705);
                </script>
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-1">
                    <a href="/" class="logo">
                        <img alt="Snapix" class="img-responsive" src="/img/logo-dark.png">
                    </a>
                </div>
                <div class="col-md-7">
                    <p>© Маркетинговое агентство Snapix, 2009 - <?php echo date("Y"); ?>. Все права защищены.</p>
                </div>
                <div class="col-md-4">
                    <nav id="sub-menu">
                        <ul>
                            <li><a href="/sitemap.html">Карта сайта</a></li>
                            <li><a href="/contacts">Контакты</a></li>
                        </ul>
                    </nav>
                </div>
                <!--LiveInternet counter--><script type="text/javascript">document.write("<a href='//www.liveinternet.ru/click' target=_blank><img src='//counter.yadro.ru/hit?t22.6;r" + escape(document.referrer) + ((typeof(screen)=="undefined")?"":";s"+screen.width+"*"+screen.height+"*"+(screen.colorDepth?screen.colorDepth:screen.pixelDepth)) + ";u" + escape(document.URL) +";h"+escape(document.title.substring(0,80)) +  ";" + Math.random() + "' border=0 width=88 height=31 alt='' title='LiveInternet: показано число просмотров за 24 часа, посетителей за 24 часа и за сегодня'><\/a>")</script><!--/LiveInternet-->
            </div>
        </div>
    </div>
</footer>
<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/engine/parts/modals.php'); ?>