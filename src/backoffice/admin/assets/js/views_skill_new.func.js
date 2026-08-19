$(document).ready(function(){

    $(".update_skill").click(function(){
        var id = $(this).attr("id");
        $.post('ajax/update_skill.php',{id:id},function(){
                $("#skill_"+id).hide();
        });
    });
});


$(document).ready(function(){
    $('.delete_skill').on('click', function(){
            var id = $(this).attr('id');
            $.ajax({
                    type: "POST",
                    url: "ajax/delete_skill_new.php",
                    data:{
                            id:id
                    },
                    success: function(){
                        window.location.reload();
                            
                    }
            });
    });
});