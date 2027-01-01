<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Race[] $races */
/** @var string|null $text */
/** @var string|null $status */

?>
<div class="my-5 f1-karta container card">
    <div class="card-body p-4 position-relative z-1">
        <form method="get" class="row g-3 mb-4">
            <input type="hidden" name="c" value="calendar">
            <div>
                <label for="text" class="form-label">Hľadať</label>
                <input type="text" name="text" id="text" class="form-control mb-3" placeholder="Hľadať" value="<?= e($text) ?>">
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Filtrovať podľa stavu</label>
                <select class="form-select mb-3" id="status" name="status">
                    <option value="all">Všetky</option>
                    <option value="upcoming" <?= $status === 'upcoming' ? 'selected' : '' ?>>Nadchádzajúce</option>
                    <option value="past" <?= $status === 'past' ? 'selected' : '' ?>>Odjazdené</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end mb-3">
                <button type="submit" class="btn btn-primary w-100">Filtrovať</button>
            </div>
        </form>
    </div>
    <div class="table-responsive card-body p-4 position-relative z-1">
        <table class="table table-hover align-middle priehladne">
            <thead>
            <tr>
                <th>Závod</th>
                <th>Dátum</th>
                <th>Krajina</th>
                <th>Okruh</th>
                <th>Kolá</th>
                <th>Výsledky</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($races as $race): ?>
                <tr>
                    <td><?= e($race->getName()) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($race->getRaceDate())) ?></td>
                    <td><?= e($race->getCountry()) ?></td>
                    <td><?= e($race->getCircuitName()) ?></td>
                    <td><?= e($race->getLaps()) ?></td>
                    <td>
                        <?php if ($race->hasResult()) { ?>
                            <?= e($race->getResultDriverP1()->getFullName()) ?>, <?= e($race->getResultDriverP2()->getFullName()) ?>, <?= e($race->getResultDriverP3()->getFullName()) ?>
                        <?php } elseif ($race->raceEnded()) { ?>
                            <?= 'Výsledky nie sú k dispozícii' ?>
                        <?php } else { ?>
                            <?= 'Nadchádzajúce' ?>
                        <?php } ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
