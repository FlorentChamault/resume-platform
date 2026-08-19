$(document).ready(function(){

    $(".update_profile").click(function(){
        var id = $(this).attr("id");
        $.ajax({
                type: "POST",
                url: "ajax/update_profile.php",
                data:{
                        id:id
                },
                success: function(){
                    window.location.reload();
                        
                }
        });
    });
});


// $(document).ready(function(){
//     $('.delete_skill').on('click', function(){
//             var id = $(this).attr('id');
//             $.ajax({
//                     type: "POST",
//                     url: "ajax/delete_skill_new.php",
//                     data:{
//                             id:id
//                     },
//                     success: function(){
//                         window.location.reload();
                            
//                     }
//             });
//     });
// });