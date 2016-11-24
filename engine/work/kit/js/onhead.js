    $(document).ready(function(){
        $('#onhead').animate({'opacity':'1'}, 2000);     
        
        $('.item').mouseover(function(){
            $(this).stop().animate({'height':'26','paddingTop':'15'},500);
        }).mouseout(function(){
            $(this).stop().animate({'height':'19','paddingTop':'9'},500);
        });
        
           
    });