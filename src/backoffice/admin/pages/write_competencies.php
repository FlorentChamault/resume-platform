<div class="col-xl-12">
<div class="card shadow p-5 mb-4">
    <h4 class="mb-4" style="text-align: center;">Add Competency / Passion</h4>
    <form method="post">
        <div class="row justify-content-center mb-3">
            <div class="col-4">
                <label class="form-label" for="icon">Icon (FontAwesome class)</label>
                <input class="form-control" id="icon" name="icon" type="text" placeholder="fa-server" required>
            </div>
            <div class="col-4">
                <label class="form-label" for="title">Title</label>
                <input class="form-control" id="title" name="title" type="text" placeholder="DevOps" required>
            </div>
            <div class="col-4">
                <label class="form-label" for="sort_order">Sort order</label>
                <input class="form-control" id="sort_order" name="sort_order" type="number" value="0">
            </div>
        </div>
        <div class="row justify-content-center mb-3">
            <div class="col-12">
                <label class="form-label" for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
        </div>
        <div style="text-align:center">
            <button class="btn btn-success btn-lg mt-3" type="submit" name="post_competency">Add</button>
        </div>
    </form>
</div>
</div>
