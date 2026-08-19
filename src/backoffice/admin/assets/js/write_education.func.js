$(document).ready(function(){
    
    $('.modal').modal();

    $(".delete_education").click(function(){
        var id = $(this).attr("id");
        $.post('ajax/delete_education.php',{id:id},function(){
                $("#education_"+id).hide();
        });
    });
});


function toggle(checkboxID, toggleID) {
     var checkbox = document.getElementsById(checkboxID);
     var toggle = document.getElementsByClassName(toggleID);
     updateToggle = checkbox.checked ? toggle.disabled=true : toggle.disabled=false;
}

$(document).ready(function(){
    $('.datepicker').datepicker({
        format: 'yyyy'
    });
});

$(document).ready(function(){
    $('.collapsible').collapsible();
});
        