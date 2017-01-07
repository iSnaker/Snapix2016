/*
Navicat MySQL Data Transfer

Source Server         : localhost
Source Server Version : 50709
Source Host           : localhost:3306
Source Database       : snapixru

Target Server Type    : MYSQL
Target Server Version : 50709
File Encoding         : 65001

Date: 2017-01-08 00:11:47
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `news`
-- ----------------------------
DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `heading` varchar(255) DEFAULT NULL,
  `content` text,
  `date_created` datetime DEFAULT NULL,
  `date_updated` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `date_published` datetime DEFAULT NULL,
  `hidden` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of news
-- ----------------------------

-- ----------------------------
-- Table structure for `projects`
-- ----------------------------
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` int(4) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT '0',
  `name` varchar(80) DEFAULT NULL,
  `content` text,
  `url` varchar(80) DEFAULT NULL,
  `budget` varchar(80) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `deployed` date DEFAULT NULL,
  `likes` smallint(6) DEFAULT NULL,
  `client` varchar(255) DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `projects_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of projects
-- ----------------------------
INSERT INTO `projects` VALUES ('1', '1', 'Сайт Е. Лобышевой', '<b>Задача:</b> Разработать сайт известной спортсменки Екатерины Лобышевой. <b>Решение:</bПо желанию заказчика использован макет сайта в темных тонах, ставка на эстетическую составляющую и фото.\r\n                Уникальный дизайн сайта, блоговая составляющая и галерея фото и видеоматериалов.', 'lobysheva.ru', '14000', 'lobysheva.jpg', '2012-05-01', '0', 'Е. Лобышева', null);
INSERT INTO `projects` VALUES ('2', '1', '\"Центргирозем+\"', '<b>Задача:</b> Разработать сайт-визитку фирмы услуг топографических работ и геодезии &laquo;Центргипрозем +&raquo;.<b>Решение:</b>Для сайта выбраны светлые цвета, ассоциирующие у посетителя с профессионализмом и простотой сотрудничества. Использованы типичные приемы для сайта-визитки.', 'CgzKolomna.ru', '8000', 'cgz.jpg', '2010-08-17', '0', 'ООО \"Центргипрозем+\"', null);
INSERT INTO `projects` VALUES ('3', '1', 'ТК &laquo;ГИГАНТ&raquo;\"', '<b>Задача:</b> Создание корпоративного сайта крупного предприятия &laquo;Транспортная компания Гигант&raquo;<b>Решение:</b> Ориентированный на западные течения, сайт вобрал все самые современные черты и качества - как в дизайне,так и в огранизации навигации и управления.', 'tkgigant.com', '34000', 'gigant.jpg', '2013-08-12', '0', 'ООО \"Гигант\"', null);
INSERT INTO `projects` VALUES ('4', '1', 'Студия &laquo;Декоратор&raquo;', '<b>Задача:</b> Разработать сайт-визитку студии интерьерного дизайна &laquo;Декоратор&raquo;.<b>Решение:</b>По желанию заказчика реализован современный смелый дизайн, позволяющий выделить сайт яркими и необычными приемами.', 'decorator-kolomna.ru', '25000', 'zolotieruki.jpg', '2013-10-03', '0', 'Анастасия', null);
INSERT INTO `projects` VALUES ('5', '1', '&laquo;Золотые Руки &raquo;', '<b>Задача:</b> Промо (Landing) сайт фирмы <br>&laquo;Скорая бытовая помощь <br>Золотые руки&raquo;.', 'zolotieruki.com', '8000', 'goldhands.jpg', '2013-08-24', '0', 'Анастасия', null);
INSERT INTO `projects` VALUES ('6', '1', '&laquo;Кит-Авто&raquo;', '<b>Задача:</b> Разработать сайт-визитку магазина автозапчастей &laquo;Кит-Авто&raquo;.Активно использованы яркие цвета (оранжевый, красный), разработана система добавления отзывов о фирме, внедрены возможности просмотра прайс-листов компании. Идентичный дизайн для визитки, наружной рекламы и сайта.', 'autoprofi878.ru', '10000', 'kit.jpg', '2011-06-14', '0', 'Олег', null);
INSERT INTO `projects` VALUES ('7', '1', '&laquo;Корея-Авто&raquo;', '<b>Задача:</b> Разработать презентационный сайт фирмы &laquo;Корея-Авто&raquo; - Запчасти для корейских автомобилей.<b>Решение:</b>При создании сайта были сделаны ставки на солидный внешний вид и максимально удобную навигацию по сайту. В дальнейшем сайт развит и дополнен, добавлены элементы интернет-магазина, витрина товаров и информационные страницы.', 'korea-avto.org', '19000', 'koreaauto.jpg', '2012-12-08', '0', 'Алексей', null);
INSERT INTO `projects` VALUES ('8', '1', '&laquo;Дом Озерова&raquo;', '<b>Задача:</b> Разработать официальный сайт культурного центра &laquo;Дом Озерова&raquo;.  <b>Решение:</b>Реализована система управления содержимым сайта, простой и качественный процесс администрирования позволяет творчески подходить к наполнению сайта информацией. <b>Сроки разработки и сдачи:</b>', 'domozerova.ru', '16000', 'domoz.jpg', '2012-09-11', '0', 'МУ \"Дом Озерова\"', null);
INSERT INTO `projects` VALUES ('9', '1', '&laquo;Коломенский Кремль&raquo;', 'Сайт центра &laquo;Коломенский Кремль&raquo;. На данный момент находится в стадии разработки', 'kolomna-kremlin.org', '45000', 'kremlin.jpg', '2014-07-02', '0', 'МУ \"Коломенский Кремль\"', null);
INSERT INTO `projects` VALUES ('10', '1', '&laquo;Видеолюкс&raquo;', '<b>Задача:</b> Переработать внешний вид готового сайта видеостудии &laquo;Videolux-vp&raquo; под управлением системы WordPress.', 'videolux-vp.ru', '6000', 'videolux.jpg', '2012-08-07', '0', 'Владимир', null);
INSERT INTO `projects` VALUES ('11', '1', '&laquo;Первая Творческая Контора&raquo;', '<b>Задача:</b> Разработать сайт-визитку видеостудии &laquo;Первая Творческая Контора&raquo;. <b>Решение:</b>Реализация готового макета сайта. Минималистичный двухцветный дизайн разработан Дмитрием Мироновым.', null, '6000', 'tvorch.jpg', '2011-08-05', '0', 'Дмитрий', null);
INSERT INTO `projects` VALUES ('12', '1', '&laquo;Трезвый водитель&raquo;', '<b>О проекте:</b> Сайт службы трезвых водителей в г.Москва. Сайт позволяет пользователю вызвать такси он-лайн и отслеживать при помощи он-лайн карты количество и передвижения водителей такси около него.', 'sdriver.ru', '40000', 'sdriver.jpg', '2013-10-26', '0', 'ООО \"ТК Такси\"', null);
INSERT INTO `projects` VALUES ('13', '1', '&laquo;Уют-Стиль&raquo;', '<b>Задача:</b> Разработать презентационный сайт компании &laquo;Уют-Стиль&raquo;, предоставляющей услуги установки натяжных потолков. <b>Решение:</b> Сайт содержит удобный калькулятор расчета стоимости работ, современный дизайн, возможность оставить заявку на услуги и обратный звонок, галерея работ. ', 'comfort-style.org', '39000', 'comfortstyle.jpg', '2014-03-13', '0', 'ИП Иванов Андрей', null);
INSERT INTO `projects` VALUES ('14', '2', '&laquo;Эльфарум&raquo;', 'Elfa International AB (Швеция) основана в 1947 году и является мировым лидером по производству продукции для создания красивой и функциональной системы хранения одежды (гардеробных комнат), предметов домашнего обихода, гаражного хранения, офисных принадлежностей, спорт инвентаря и т.д.<p>Компания Элфарум является официальным представителем Elfa на территории России.</p>', 'elfa-room.ru', '53000', 'elfa.jpg', '2014-02-17', '0', 'ООО \"ЭльфаРум\"', null);
INSERT INTO `projects` VALUES ('15', '1', '&laquo;Ракета&raquo;', '&laquo;Ракета&raquo; - юридическая компания, расположенная в Москве, специализирующаяся на предоставлении широкого спектра юридических услуг. Для сайта выбран яркий и запоминающийся дизайн,использующий в качестве основных элементов изображения советских плакатов и знакомые всем цитаты из советских фильмов. На сайте реализован механизм удобной подачи заявок на различные виды документов, использованы различные наработки в программировании и дизайне.', '12041961.ru', '24000', 'raketa.jpg', '2014-01-17', '0', 'Василий Трошин', null);
INSERT INTO `projects` VALUES ('16', '1', '&laquo;Строймастерс&raquo;', 'Компания основана в 1991 году и с тех пор оказывает профессиональные услуги в сфере строительства, отделки, коммуникаций, интерьерного и промышленного дизайна Следуя традициям качества, мы постоянно расширяем сферы наших услуг и область их оказания, никогда не забываем про постоянных клиентов, которые часто становятся для нас надежными партнерами и товарищами.', 'buildmasterz.ru', '31000', 'buildmasterz.jpg', '2014-07-09', '0', 'ООО \"СтройМастерс\"', null);
INSERT INTO `projects` VALUES ('17', '1', '&laquo;Такси Независимость&raquo;', 'Такси Независимость - компания, специализирующаяся на внедрении ПО и автоматизации сферы такси в г. Москва и регионах.', 'indep-taxi.ru', '23000', 'indeptaxi.jpg', '2014-05-01', '0', 'ООО \"ТК Такси\"', null);
INSERT INTO `projects` VALUES ('18', '3', 'Laitovo', 'Landing Page магазина каркасных автошторок.', 'avtoshtorki-kolomna.ru', '28000', 'laitovo.jpg', '2014-10-17', '0', 'Владимир', null);
INSERT INTO `projects` VALUES ('19', '2', 'Центр Суши', '<strong>Центр Суши</strong>- первый проект, созданный на базе <strong><a href=\"http://www.snapix.ru/business.php\">MasterFood</a></strong> - системы ведение бизнеса в сфере доставки пищи. С момента запуска в мае 2014 года проект получил массу положительных отзывов и продолжает свое развитие до сих пор. Сайт имеет онлайн-заказы, мобильную версию, удобную административную панель и отлично оптимизирован для продвижения в поисковых системах.', 'center-sushi.ru', '10000 / месяц', 'centersushi.jpg', '2014-05-02', '491', 'ООО \"Центр Суши\"', null);
INSERT INTO `projects` VALUES ('20', '1', 'Хорошие Люди', 'Агентство недвижимости \"Хорошие Люди\" - молодая и динамичная компания, ведет свою деятельность с 2012 года в Москве и Подмосковье.\r\nСоздан корпоративный сайт для представления компании в интернете, следуя всем современным тенденциям в дизайне и разработке.', 'gpeople.pro', '45000', 'gpeople.jpg', '2014-12-30', '26', 'ООО \"Хорошие Люди\"', null);
INSERT INTO `projects` VALUES ('21', '2', 'Palla.su', 'Интернет-магазин производителя женской одежды Palla. Были проведены различные маркетинговые исследования и анализ целевой аудитории фирмы, построен дизайн и проработана механика взаимодействия с посетителем и клиентом. ', 'palla.su', '90000', 'palla.jpg', '2014-12-05', '163', 'ООО \"Палла\"', null);
INSERT INTO `projects` VALUES ('22', '3', 'Sound Bros', 'Sound Bros это коллектив саунд продюсеров создающих EDM музыку в стилях Big Room и Electro House.\r\nОбразовался в начале 2015 года из опытных музыкантов. Мы создаём музыку для людей, и нам важно что бы нашу музыку слушали и наслаждались ей.', 'soundbros.ru', '25000', 'soundbros.jpg', '2015-05-11', '0', '', null);
INSERT INTO `projects` VALUES ('24', '2', 'Lengy', 'Российская производственная компания «LENGY», запустила одноименный зонтичный бренд в 2010 году, который за короткое время приобрёл свою популярность среди покупателей.\r\nКоманда «LENGY», создавая интимный гардероб женщины, следует модным тенденциям и трендам, делая упор на создание коллекций небольшими сериями в режиме «fast collection».', 'lengy.ru', '18000', 'lengy.jpg', '2015-03-14', '31', 'ООО \"ЛЭНЖИ\"', null);
INSERT INTO `projects` VALUES ('25', '1', 'Технокомплекс', 'Научно-производственная фирма «Технокомплекс» основана в 1997 году, первоначально для ремонта и восстановления деталей дизельных двигателей: вкладышей подшипников скольжения, шатунов, поршней, крышек цилиндров и т.д. В процессе развития производства и приобретения необходимого оборудования фирма перешла к специализированному производству вкладышей подшипников скольжения, в основном для дизельных двигателей.', 'technocompleks.ru', '30000', 'tchnokompleks.jpg', '2015-02-16', '0', 'ООО НПФ \"Технокомплекс\"', null);
INSERT INTO `projects` VALUES ('26', '3', 'Pneumoshop', '<p><strong>Задача:</strong> Разаработать акционный сайт одностраничник для продажи пневматического оружия Пистолета Макарова МР-654К.</p>\r\n<p><strong>Решение:</strong> Сайт содержит удобную продающую структуру, современный дизайн, возможность оставить заявку на услуги и обратный звонок.</p>', 'pneumoshop.ru', '28000', 'pneumoshop.jpg', '2015-01-24', '43', 'ИП Гуськов О. В.', null);
INSERT INTO `projects` VALUES ('27', '3', 'Palla.su', null, 'palla.su/promo1', '45000', 'pallaPromt1.jpg', '2015-05-25', '0', 'ООО \"Палла\"', null);
INSERT INTO `projects` VALUES ('28', '3', 'Nadosayt', '<p><strong>Задача:</strong> Разаработать акционный сайт одностраничник для продажи сайтов Лендинг Пейдж(сайтов-одностраничников).</p>\r\n<p><strong>Решение:</strong> Сайт содержит удобную продающую структуру, современный дизайн, возможность оставить заявку на услуги и обратный звонок.</p>', 'nadosayt.ru', '35000', 'nadosayt.jpg', '2015-06-01', '0', '', null);
INSERT INTO `projects` VALUES ('29', '3', 'НеРудСтрой', '<p><strong>Задача:</strong> Разаработать сайт одностраничник для продажи щебня и песка оптом с доставкой по Московской области.</p>\r\n<p><strong>Решение:</strong> Сайт содержит удобную продающую структуру, современный дизайн, возможность оставить заявку на услуги и обратный звонок.</p>', 'nrdstroy.ru', '25000', 'nerudstroy.jpg', '2015-06-11', '0', 'ООО \"НеРудСтрой\"', null);
INSERT INTO `projects` VALUES ('30', '3', 'Корпорация бетона', '<p><strong>Задача:</strong> Разаработать сайт одностраничник для продажи товарного бетона от завода производителя с доставкой по Московской области.</p>\r\n<p><strong>Решение:</strong> Сайт содержит удобную продающую структуру, современный дизайн, возможность оставить заявку на услуги и обратный звонок.</p>', 'beton-corp.ru', '40000', 'korpbeton.jpg', '2015-07-02', '0', 'ООО \"КОРПОРАЦИЯ БЕТОНА\"', null);
INSERT INTO `projects` VALUES ('31', '6', 'Luminus', null, 'light-led.ru', null, 'luminus.jpg', null, '5', null, null);
INSERT INTO `projects` VALUES ('32', '6', 'Каркасные дома', null, 'karkasny-doma.ru', null, 'karkas.jpg', null, '3', null, null);
INSERT INTO `projects` VALUES ('33', '6', '\"Творец\"', null, 'aerography.org', null, 'creator.jpg', null, '3', null, null);
INSERT INTO `projects` VALUES ('34', '2', 'Elfaonline.ru', null, 'elfaonline.ru', null, 'elfaonline.jpg', null, '122', null, null);
INSERT INTO `projects` VALUES ('35', '1', 'СваиТехн', null, 'svaitehn.ru', null, 'svaitehn.jpg', null, '5', null, null);
INSERT INTO `projects` VALUES ('36', '2', 'Сппром', null, 'spprom.ru', null, 'spprom.jpg', null, null, null, null);
INSERT INTO `projects` VALUES ('37', '3', 'ОзонПромТех', null, 'ozonpromtech.ru', null, 'ozonpromtech.jpg', null, null, null, null);
INSERT INTO `projects` VALUES ('38', '6', 'Империя Доставки', null, 'delivery-empire.com', null, 'delivery.jpg', null, null, null, null);
INSERT INTO `projects` VALUES ('39', '2', '8BURGERS', null, '8burgers.ru', null, '8burgers.jpg', null, null, null, null);
INSERT INTO `projects` VALUES ('41', '3', 'Грузоперевозки24', null, 'logistic-24.ru', null, 'logistic24.jpg', null, null, null, null);
INSERT INTO `projects` VALUES ('42', '3', 'Солидный Возраст', null, 'older-people.ru', null, 'olderpeople.ru', null, null, null, null);
INSERT INTO `projects` VALUES ('43', '2', 'Maza-Shop.ru', null, 'mazal-shop.ru', null, 'mazal.jpg', null, null, null, null);
INSERT INTO `projects` VALUES ('44', '3', 'a-osago.ru', null, 'a-osago.ru', null, 'aosago.jpg', null, null, null, null);

-- ----------------------------
-- Table structure for `projects_categories`
-- ----------------------------
DROP TABLE IF EXISTS `projects_categories`;
CREATE TABLE `projects_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT '',
  `hidden` bit(1) NOT NULL DEFAULT b'0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of projects_categories
-- ----------------------------
INSERT INTO `projects_categories` VALUES ('1', 'Веб-сайты', '');
INSERT INTO `projects_categories` VALUES ('2', 'Интернет-магазины', '');
INSERT INTO `projects_categories` VALUES ('3', 'Одностраничные', '');
INSERT INTO `projects_categories` VALUES ('4', 'SEO', '');
INSERT INTO `projects_categories` VALUES ('5', 'Контекстная реклама', '');
INSERT INTO `projects_categories` VALUES ('6', 'Развитие бизнеса', '');

-- ----------------------------
-- Table structure for `projects_images`
-- ----------------------------
DROP TABLE IF EXISTS `projects_images`;
CREATE TABLE `projects_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `url` varchar(255) DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`) USING BTREE,
  KEY `project_id` (`project_id`),
  CONSTRAINT `projects_images_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of projects_images
-- ----------------------------

-- ----------------------------
-- Table structure for `shop_categories`
-- ----------------------------
DROP TABLE IF EXISTS `shop_categories`;
CREATE TABLE `shop_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(80) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of shop_categories
-- ----------------------------
INSERT INTO `shop_categories` VALUES ('1', 'Корпоративные сайты');
INSERT INTO `shop_categories` VALUES ('2', 'Интернет-магазины');
INSERT INTO `shop_categories` VALUES ('3', 'Одностраничные (Лендинги)');
INSERT INTO `shop_categories` VALUES ('4', 'Дизайн');
INSERT INTO `shop_categories` VALUES ('5', 'Готовая контекстная реклама');

-- ----------------------------
-- Table structure for `shop_products`
-- ----------------------------
DROP TABLE IF EXISTS `shop_products`;
CREATE TABLE `shop_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL DEFAULT '',
  `description` text,
  `category_id` int(11) NOT NULL DEFAULT '0',
  `price` int(11) NOT NULL DEFAULT '0',
  `disabled` bit(1) NOT NULL DEFAULT b'0',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `shop_products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `shop_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of shop_products
-- ----------------------------
INSERT INTO `shop_products` VALUES ('1', 'Интернет-магазин нижнего белья', null, '2', '3000', '');
INSERT INTO `shop_products` VALUES ('2', 'Интернет-магазин женской одежды', 'Для OpenCart 2+', '2', '2500', '');
INSERT INTO `shop_products` VALUES ('3', 'Технологические системы', 'Подойдет для компаний, занимающихся поставками оборудования, видеонаблюдения и прочего', '3', '2000', '');
INSERT INTO `shop_products` VALUES ('5', 'Окна Плюс', 'готовый лендинг для компании, оказывающей услуги по продаже и установке пластиковых окон. Дизайн сайта в формате .PSD в подарок!', '3', '1500', '');
INSERT INTO `shop_products` VALUES ('6', 'Каркасные дома', 'Подойдет компании, занимающейся строительством и продажей любых видов домов под ключ. Имеет административную часть и базу данных проектов.', '1', '3000', '');

-- ----------------------------
-- Table structure for `shop_products_images`
-- ----------------------------
DROP TABLE IF EXISTS `shop_products_images`;
CREATE TABLE `shop_products_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` varchar(255) DEFAULT '',
  `product_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `shop_products_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `shop_products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of shop_products_images
-- ----------------------------
