<?php

/** @var \App\Models\User $profileUser */
/** @var \Framework\Support\LinkGenerator $link */
/** @var string|null $error */


?>
<div class="f1-karta p-4 position-relative my-5 container">
    <div class="position-relative z-1">
        <img src="<?= e($profileUser->getAvatarUrl()) ?>" alt="Avatar" class="img-profile-avatar">

        <h1>Profil používateľa: <?= e($profileUser->getName()) ?></h1>

        <form method="post" action="<?= e($link->url('profile.update')) ?>">
            <div class="mb-3">
                <label for="name">Meno</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= e($profileUser->getName()) ?>" readonly>
            </div>

            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($profileUser->getEmail()) ?>" readonly>
            </div>

            <button type="submit" class="btn btn-primary mb-3">Uložiť zmeny</button>

        </form>


        <form class="mb-3" method="post" enctype="multipart/form-data" action="<?= e($link->url('profile.uploadAvatar')) ?>">
            <?php if ($error !== null): ?>
                <div class="alert alert-danger mb-3" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>
            <div class="mb-3">
                <label for="avatar">Zmena avataru</label>
                <input class="form-control mb-3" type="file" name="avatar" accept="image/png, image/jpeg" id="avatar" required>
                <button type="submit" class="btn btn-primary mb-3">Nahrať nový avatar</button>
            </div>
        </form>
    </div>

</div>