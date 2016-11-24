$(document).ready(function() {

$('#doc a').click(function() {
    
   var itm = $(this);
   var link = $(this).attr("href");
   var str = link.substr(15, link.length);

   $.ajax({
                type:"get",
                url : "katalog_items/" + str + ".php",
                data:{/*'title':title*/},
                success: function(html)
                     { 

                        $('.output').html(html); 
                        $('#doc .current').removeClass('current');
                        itm.addClass('current');
                     }
        });
   return false;

});
});
</script>  