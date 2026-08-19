$(document).ready(function(){
    $('.modal').modal();

    $(".delete_skill").click(function(){
        var id = $(this).attr("id");
        $.post('ajax/delete_skill.php',{id:id},function(){
                $("#skill_"+id).hide();
        });
    });
    $(".update_skill").click(function(){
        var id = $(this).attr("id");
        $.post('ajax/update_skills.php',{id:id},function(){
                $("#skills_"+id).hide();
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
        format: 'yyyy-mm-dd'
    });
});

$(document).ready(function(){
    $('.collapsible').collapsible();
});
        