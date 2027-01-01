<?php
/**
 * @var \App\Models\Race[] $races
 */
?>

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

<?php if (empty($races)): ?>
    <tr>
        <td colspan="6" class="text-center">Žiadne závody</td>
    </tr>
<?php endif; ?>
