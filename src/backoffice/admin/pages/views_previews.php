<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Preview — <?= htmlspecialchars(CV_BASE_URL) ?></h6>
            <a href="<?= CV_BASE_URL ?>/" target="_blank" class="btn btn-outline-primary btn-sm">Ouvrir dans un nouvel onglet</a>
        </div>
        <div class="card-body p-0">
            <iframe src="<?= CV_BASE_URL ?>/" width="100%" height="700" style="border: 0;"></iframe>
        </div>
    </div>
</div>
