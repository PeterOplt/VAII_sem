<?php

/** @var \App\Models\User $user */
/** @var \Framework\Support\LinkGenerator $link */
/** @var  */

?>
<div>
    <h1>Profil používateľa: <?= e($user->getName()) ?></h1>

    <form>
        <div class="form-group">
            <label for="name">Meno</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= e($user->getName()) ?>" readonly>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e($user->getEmail()) ?>" readonly>
        </div>
    </form>

</div>