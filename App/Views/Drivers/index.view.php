<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Driver[] $drivers */
?>

<div class="m-3 p-5 f1-karta">
    <h1>Zoznam jazdcov</h1>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <?php foreach ($drivers as $driver) : ?>
            <div class="col">
                <article class="card h-100 f1-card">
                    <div class="card-body d-flex align-items-center justify-content-center gap-3 position-relative z-1">
                        <div>
                            <div class="driver-number"><?= $driver->getNumber() ?></div>
                            <h2 class="h5"><?= e($driver->getFullName()) ?></h2>
                            <h2 class="h5"><?= e($driver->getTeam()->getName()) ?></h2>
                        </div>
                        <div>
                            <button class="star-btn" aria-label="Pridať k obľúbeným"></button>
                        </div>
                    </div>
                </article>
            </div>


        <?php endforeach; ?>

    </div>
</div>
