$(document).ready(function(){

    $(".update_education").click(function(){
        var id = $(this).attr("id");
        $.post('ajax/update_education.php',{id:id},function(){
                $("#education_"+id).hide();
        });
    });
});


$(document).ready(function(){
    $('.delete_education').on('click', function(){
            var id = $(this).attr('id');
            $.ajax({
                    type: "POST",
                    url: "ajax/delete_education.php",
                    data:{
                            id:id
                    },
                    success: function(){
                        window.location.reload();
                            
                    }
            });
    });
});

function disableName() {
    document.getElementById("end_date").disabled = True;
  }

        