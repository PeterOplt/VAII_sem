<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Driver[] $drivers */
/** @var \Framework\Auth\AppUser $user */
/** @var array $favoriteDriversIds */
?>

<div class="m-3 p-5 my-5 f1-karta">
    <h1>Zoznam jazdcov</h1>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <?php foreach ($drivers as $driver) : ?>
            <div class="col">
                <article class="card h-100 f1-card">
                    <div class="card-body d-flex align-items-center justify-content-between gap-2 position-relative z-1">
                        <div>
                            <div class="driver-number"><?= $driver->getNumber() ?></div>
                            <h2 class="h5"><?= e($driver->getFullName()) ?></h2>
                            <p><?= e($driver->getTeam()?->getName()) ?></p>
                        </div>
                        <?php if($user->isLoggedIn()) { ?>
                        <div>
                            <?php $isFavorite = in_array($driver->getId(),$favoriteDriversIds,true); ?>
                            <button class="star-btn <?= $isFavorite ? 'favorite' : '' ?>" type="button" data-driver-id="<?= $driver->getId() ?>" aria-label="<?= $isFavorite ? 'Odstraniť z obľúbených' : 'Pridať k obľúbeným' ?> " >
                                ★
                            </button>
                        </div>
                        <?php } ?>
                    </div>
                </article>
            </div>


        <?php endforeach; ?>

    </div>
</div>
