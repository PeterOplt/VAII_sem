<?php

    /** @var \App\Models\User $profileUser */
/** @var \Framework\Support\LinkGenerator $link */


?>
<div>
    <img src="<?= e($profileUser->getAvatarUrl()) ?>" alt="Avatar" class="img-profile-avatar">

    <h1>Profil používateľa: <?= e($profileUser->getName()) ?></h1>

    <form>
        <div class="form-group">
            <label for="name">Meno</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= e($profileUser->getName()) ?>" readonly>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e($profileUser->getEmail()) ?>" readonly>
        </div>
    </form>

</div>