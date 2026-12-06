<?php
/** @var \App\Models\User[] $topUsers */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="card f1-karta my-5 uvodna-karta">
    <div class="card-body position-relative z-1 p-4 p-md-5">
        <div class="row">
            <div class="col-lg-7">
                <h1 class="display-3 fw-bold text-uppercase f1-font f1-tienenie">F1 Hub &amp; Fantasy League</h1>
                <p class="lead">Vitajte na stránke pre fanúšikov Formuly 1.</p>
                <p class="text-body-secondary"> Sledujte najbližšie preteky, kalendár sezóny, jazdcov a zapojte sa do Fantasy ligy.</p>
                <div class="podciarknutie"></div>

                <div>
                    <p class="text-body-secondary">Top používatelia:</p>
                    <?php if (empty($topUsers)): ?>
                        <p class="text-body-secondary">Ešte nie sú žiadne body.</p>
                    <?php else: ?>
                        <table class="table table-hover mb-0 priehladne">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Hráč</th>
                                <th class="text-end">Body</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($topUsers as $i => $player): ?>
                                <tr>
                                    <td><?= $i + 1 ?>.</td>
                                    <td><?= e($player->getName()) ?></td>
                                    <td class="text-end"><?= $player->getTotalPoints() ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

