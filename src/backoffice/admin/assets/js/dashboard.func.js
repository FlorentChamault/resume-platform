$(document).ready(function(){
    
    $('.modal').modal();

    $(".delete_experience").click(function(){
        var id = $(this).attr("id");
        $.post('ajax/delete_experience.php',{id:id},function(){
                $("#experience_"+id).hide();
        });
        window.location.href="/admin/";
    });
    $(".delete_education").click(function(){
        var id = $(this).attr("id");
        $.post('ajax/delete_education.php',{id:id},function(){
                $("#education_"+id).hide();
        });
    });
    $(".delete_skill").click(function(){
        var id = $(this).attr("id");
        $.post('ajax/delete_skill.php',{id:id},function(){
                $("#skill_"+id).hide();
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

// $(document).ready(function(){
//     $(".update_experience").click(function(){
//          var id_job = $('#id_job').val();
//          var company_name = $('#company_name').val(company_name);
//          var job_title = $('#job_title').val(job_title);
//          var start_date = $('#start_date').val(start_date);
//          var end_date = $('#end_date').val(end_date);
//          var description = $('#description').val(description);
//          var history = $('#history').val(history);
//          $.ajax({
//              url     : '../ajax/update_experience.php',
//              method  : 'post',
//              data    : {id_job : id_job , company_name : company_name , job_title : job_title , start_date : start_date , end_date : end_date , description : description , history : history},
//              success : function(response){
//                          console.log(response);
//                      } 
//          });
//     });
// });
