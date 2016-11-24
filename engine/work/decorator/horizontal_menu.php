       <?php 
       $link = $_SERVER['SCRIPT_NAME'];
       $link = substr($link,1, -4);
       $link = explode('/', $link);
       $link = $link[count($link)-1];
       
       
       function addcurrent()
       { print (' class="current"'); }
       
       
       ?>    
       <div class="right-side">
        <div class="top-menu">
          <a <?php if ($link == "index") addcurrent(); ?> href="index">Главная</a> 
          <a <?php if ($link == "services") addcurrent(); ?> href="services">услуги и цены</a> 
          <a <?php if ($link == "gallery") addcurrent(); ?> href="gallery">портфолио</a> 
          <a <?php if ($link == "materials") addcurrent(); ?> href="materials">Отделочные материалы</a> 
          <a <?php if ($link == "about") addcurrent(); ?> href="about">О студии</a> 
          <a <?php if ($link == "contacts") addcurrent(); ?> href="contacts">Контакты</a> 

        </div>
    </div>