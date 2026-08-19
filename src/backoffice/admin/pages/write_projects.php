<div class="col-xl-12">
<div class="card shadow p-5 mb-4">
    <h4 class="mb-4" style="text-align: center;">Add Project</h4>
    <form method="post" enctype="multipart/form-data">
        <div class="row justify-content-center mb-3">
            <div class="col-6">
                <label class="form-label" for="title">Title</label>
                <input class="form-control" id="title" name="title" type="text" required>
            </div>
            <div class="col-3">
                <label class="form-label" for="category">Category</label>
                <select class="form-control" id="category" name="category">
                    <option value="Lab">Lab</option>
                    <option value="Article">Article</option>
                    <option value="Project">Project</option>
                </select>
            </div>
            <div class="col-3">
                <label class="form-label" for="sort_order">Sort order</label>
                <input class="form-control" id="sort_order" name="sort_order" type="number" value="0">
            </div>
        </div>
        <div class="row justify-content-center mb-3">
            <div class="col-12">
                <label class="form-label" for="excerpt">Excerpt (short teaser)</label>
                <input class="form-control" id="excerpt" name="excerpt" type="text" maxlength="512">
            </div>
        </div>
        <div class="row justify-content-center mb-3">
            <div class="col-12">
                <label class="form-label" for="content">Content (full article)</label>
                <textarea class="form-control" id="content" name="content" rows="8"></textarea>
            </div>
        </div>
        <div class="row justify-content-center mb-3">
            <div class="col-6">
                <label class="form-label" for="image">Image</label>
                <input class="form-control" id="image" name="image" type="file" accept="image/*">
            </div>
            <div class="col-6">
                <label class="form-label" for="external_url">External URL (repo, article...)</label>
                <input class="form-control" id="external_url" name="external_url" type="url">
            </div>
        </div>
        <div class="row justify-content-center mb-3">
            <div class="col-6">
                <label class="form-label" for="published_at">Published date</label>
                <input class="form-control" id="published_at" name="published_at" type="date">
            </div>
            <div class="col-6 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" id="featured" name="featured" type="checkbox">
                    <label class="form-check-label" for="featured">Featured</label>
                </div>
            </div>
        </div>
        <div style="text-align:center">
            <button class="btn btn-success btn-lg mt-3" type="submit" name="post_project">Add</button>
        </div>
    </form>
</div>
</div>
