<?php $admin = get_current_admin(); ?>
<div class="col-xl-8 col-lg-10">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informations du compte</h6>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="name">Nom</label>
                        <input class="form-control" value="<?= htmlspecialchars($admin->name ?? '') ?>" id="name" name="name" type="text" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" value="<?= htmlspecialchars($admin->email ?? '') ?>" id="email" name="email" type="email" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="current_password_account">Mot de passe actuel</label>
                        <input class="form-control" id="current_password_account" name="current_password_account" type="password" autocomplete="current-password" required>
                        <div class="form-text">Requis pour confirmer la modification.</div>
                    </div>
                </div>
                <button class="btn btn-primary" name="update_account" type="submit">Enregistrer</button>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Changer le mot de passe</h6>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label" for="current_password">Mot de passe actuel</label>
                        <input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="new_password">Nouveau mot de passe</label>
                        <input class="form-control" id="new_password" name="new_password" type="password" autocomplete="new-password" minlength="8" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="confirm_password">Confirmer</label>
                        <input class="form-control" id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" required>
                    </div>
                </div>
                <div class="form-text mb-3">8 caractères minimum.</div>
                <button class="btn btn-primary" name="update_password" type="submit">Changer le mot de passe</button>
            </form>
        </div>
    </div>
</div>
