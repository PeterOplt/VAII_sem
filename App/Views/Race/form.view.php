<?php

/** @var string[] $errors */
/** @var array<string, mixed> $values */
/** @var \Framework\Support\LinkGenerator $link */

$isEdit = !empty($values['id']);
?>

<div class="py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card f1-karta">
                <div class="card-body position-relative z-1">
                    <?php if ($isEdit) { ?>
                        <h1 class="f1-font text-uppercase">Upraviť pretek</h1>
                    <?php } else { ?>
                        <h1 class="f1-font text-uppercase">Pridať pretek</h1>
                    <?php } ?>


                    <?php if (!empty($errors)) : ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error) : ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= e($link->url('race.save')) ?>">
                        <?php if ($isEdit) :?>
                            <input type="hidden" name="id" value="<?= e($values['id']) ?>">
                        <?php endif;?>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="name" class="form-label">Názov pretekov</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    value="<?= e($values['name'] ?? '') ?>"
                                    maxlength="255"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="country" class="form-label">Krajina</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="country"
                                    name="country"
                                    value="<?= e($values['country'] ?? '') ?>"
                                    maxlength="100"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="location" class="form-label">Lokalita</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="location"
                                    name="location"
                                    value="<?= e($values['location'] ?? '') ?>"
                                    maxlength="255"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="circuitName" class="form-label">Názov okruhu</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="circuitName"
                                    name="circuitName"
                                    value="<?= e($values['circuitName'] ?? '') ?>"
                                    maxlength="255"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="raceDate" class="form-label">Dátum a čas pretekov</label>
                                <input
                                    type="datetime-local"
                                    class="form-control"
                                    id="raceDate"
                                    name="raceDate"
                                    value="<?= e($values['raceDate'] ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-4">
                                <label for="laps" class="form-label">Počet kôl</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    id="laps"
                                    name="laps"
                                    value="<?= e($values['laps'] ?? '') ?>"
                                    min="1"
                                    max="100"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label">Popis</label>
                                <textarea
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="5"
                                    maxlength="5000"
                                ><?= e($values['description'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <?php if ($isEdit) { ?>
                                <button type="submit" class="btn btn-primary">Uložiť zmeny</button>
                            <?php } else { ?>
                                <button type="submit" class="btn btn-primary">Uložiť pretek</button>
                            <?php } ?>
                            <a href="<?= e($link->url('race.index')) ?>" class="btn btn-secondary">Zrušiť</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
