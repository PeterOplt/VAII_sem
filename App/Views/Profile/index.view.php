<?php

    /** @var \App\Models\User $profileUser */
/** @var \Framework\Support\LinkGenerator $link */


?>
<div class="f1-karta p-4 position-relative">
    <div class="position-relative z-1">
        <img src="<?= e($profileUser->getAvatarUrl()) ?>" alt="Avatar" class="img-profile-avatar">

        <h1>Profil používateľa: <?= e($profileUser->getName()) ?></h1>

        <form method="post" enctype="multipart/form-data" action="<?= e($link->url('profile.uploadAvatar')) ?>">
            <div class="mb-3">
                <label for="name">Meno</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= e($profileUser->getName()) ?>">
            </div>

            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($profileUser->getEmail()) ?>">
            </div>

            <div class="mb-3">
                <input class="form-contol" type="file" name="avatar" accept="image/png, image/jpeg" >
                <button type="submit" class="btn btn-primary">Nahrať nový avatar</button>
            </div>
        </form>
    </div>

</div>