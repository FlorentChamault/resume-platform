<div class="col-xl-12">
<div class="card shadow p-5 mb-4">
    <h4 style="text-align: center;">Add Educations</h4>
    <div>
        <?php
        ?>
        <form class="container col s12" method="post" enctype="multipart/form-data">
        <div class="justify-content-center">
          <div class="row">
            <div class="input-field col mb-3">
              <label class="form-label" for="class_title">Classe</label>
              <input class="form-control" id="class_title" name="class_title" type="text" class="validate">  
            </div>
            <div class="input-field col mb-3">
              <label class="form-label" for="school_name">School</label> 
              <input class="form-control" name="school_name" id="school_name" type="text" class="validate">
            </div>
          </div>
          <div class="row">
            <div class="input-field col mb-3">
              <label class="form-label" for="start_date_class">Start Date</label>
              <input class="form-control" id="start_date_class" name="start_date_class" type="DATE" class="datepicker">
            </div>
            <div class="input-field col mb-3">
                <label class="form-label" for="end_date_class">End Date</label>
                <input class="form-control" id="end_date_class" name="end_date_class" type="DATE" class="datepicker">
            </div>
          </div>
          <div style="text-align:center">
            <button class="btn btn-success btn-lg btn-block mt-5" type="submit" name="post_education">Add</button>
          </div>
</div>
        </form>
      </div>
    </div>
  </div>
</div>

