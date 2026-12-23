<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\EventYear|null $eventYear */

$eventYear = $eventYear ?? null;
$isEdit = $eventYear !== null;
?>

<section class="information">

    <h1>
        <?= $isEdit ? 'Upraviť ročník' : 'Pridať ročník' ?>
    </h1>

    <form method="post"
          action="<?= $link->url('eventYear.save') ?>">

        <?php if ($isEdit): ?>
            <input type="hidden"
                   name="id"
                   value="<?= e($eventYear->getId()) ?>">
        <?php endif; ?>

        <label for="year">Rok konania:</label>

        <input type="number"
               id="year"
               name="year"
               min="2000"
               max="2100"
               step="1"
               value="<?= e($eventYear?->getYear() ?? '') ?>"
               required>


        <label for="is_closed">Stav ročníka:</label>

        <select id="is_closed" name="is_closed">
            <option value="0"
                    <?= ($eventYear?->getIsClosed() ?? 0) == 0
                            ? 'selected' : '' ?>>
                Otvorený
            </option>

            <option value="1"
                    <?= ($eventYear?->getIsClosed() ?? 0) == 1
                            ? 'selected' : '' ?>>
                Uzatvorený
            </option>
        </select>


        <button type="submit">
            <?= $isEdit ? 'Uložiť zmeny' : 'Pridať ročník' ?>
        </button>

    </form>

</section>


