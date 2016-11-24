/**
 * Created by Alex on 06.10.2016.
 */
$(function () {
    $("#serviceCaret").click(function(){
        var that=this;
        if($(that).attr('act')=="show"){
            $("#serviceSlide").show('slow');
            $(that).attr('act','hide').html("скрыть список");
        }
        else{
            $("#serviceSlide").hide('slow');
            $(that).attr('act','show')
        }
    });
});