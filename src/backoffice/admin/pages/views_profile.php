<?php $profile = get_profile()[0] ?? null; ?>
<div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Profile</h6>
        </div>
        <div class="card-body">
            <?php if ($profile): ?>
            <form method="post">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="full_name">Nom &amp; Prénom</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->full_name ?? '') ?>" id="full_name" name="full_name" type="text">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="born_date">Date de naissance</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->born_date ?? '') ?>" id="born_date" name="born_date" type="date">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label" for="title">Job title 1</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->title ?? '') ?>" id="title" name="title" type="text">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="title2">Job title 2</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->title2 ?? '') ?>" id="title2" name="title2" type="text">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="title3">Job title 3</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->title3 ?? '') ?>" id="title3" name="title3" type="text">
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label" for="introduction">Introduction</label>
                        <textarea class="form-control" rows="6" id="introduction" name="introduction"><?= htmlspecialchars(trim($profile->introduction ?? '')) ?></textarea>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label" for="p_description">Profile description</label>
                        <textarea class="form-control" rows="4" id="p_description" name="p_description"><?= htmlspecialchars(trim($profile->p_description ?? '')) ?></textarea>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label" for="news">News</label>
                        <textarea class="form-control" rows="2" id="news" name="news"><?= htmlspecialchars(trim($profile->news ?? '')) ?></textarea>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->email ?? '') ?>" id="email" name="email" type="email">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Téléphone</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->phone ?? '') ?>" id="phone" name="phone" type="text">
                    </div>
                </div>

                <hr class="my-4">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label" for="social_network1">LinkedIn</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->social_network1 ?? '') ?>" id="social_network1" name="social_network1" type="text">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="social_network2">Instagram</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->social_network2 ?? '') ?>" id="social_network2" name="social_network2" type="text">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="social_network3">Autre</label>
                        <input class="form-control" value="<?= htmlspecialchars($profile->social_network3 ?? '') ?>" id="social_network3" name="social_network3" type="text">
                    </div>
                </div>

                <button class="btn btn-primary btn-lg" name="update_profile" type="submit">Update</button>
            </form>
            <?php else: ?>
            <p class="text-muted">Aucun profil en base.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
