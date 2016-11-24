
       <?php 
       $link = $_SERVER['SCRIPT_NAME'];
       $link = substr($link,10, -4);
	//echo $link;
       ?>
       
       <div id="menu">
                <a <?php if ($link == "index") {print ('class="current"');} ?> href="index">Главная </a>
                <a <?php if ($link == "katalog") {print ('class="current"');} ?> href="katalog">Каталог </a>
                <a <?php if ($link == "contacts") {print ('class="current"');} ?> href="contacts">отзывы </a>
                <a <?php if ($link == "contacts") {print ('class="current"');} ?> href="contacts">Контакты </a>       
        </div>