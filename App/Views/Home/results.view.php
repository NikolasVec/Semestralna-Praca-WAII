<?php
/** @var array $resultsByYear */
/** @var \Framework\Support\LinkGenerator $link */
?>

<section class="information">

    <h1>Výsledky BEH PO PIVO</h1>

    <?php if (empty($resultsByYear)): ?>

        <p>Zatiaľ nie sú dostupné žiadne výsledky.</p>

    <?php else: ?>

        <div class="results-tabs" id="results-tabs">

            <?php foreach ($resultsByYear as $result): ?>
                <button type="button"
                        class="results-tab"
                        data-year="<?= e($result['year']->getYear()) ?>">
                    <?= e($result['year']->getYear()) ?>
                </button>
            <?php endforeach; ?>

        </div>

        <div class="results-search">
            <label for="runner-search">Vyhľadať bežca:</label>

            <input
                    type="search"
                    id="runner-search"
                    placeholder="Zadaj meno alebo priezvisko..."
                    autocomplete="off"
                    maxlength="100"
                    data-endpoint="<?= htmlspecialchars(
                            $link->url('home.searchResults'),
                            ENT_QUOTES,
                            'UTF-8'
                    ) ?>"
            >

        </div>

        <div class="results-filters">
            <button type="button"
                    class="results-filter active"
                    data-category="all">
                Všetci
            </button>

            <button type="button"
                    class="results-filter"
                    data-category="muž">
                Muži
            </button>

            <button type="button"
                    class="results-filter"
                    data-category="žena">
                Ženy
            </button>
        </div>

        <p id="results-no-match" hidden>
            Nenašli sa žiadni bežci.
        </p>


        <?php foreach ($resultsByYear as $result): ?>

            <?php
            $year = $result['year'];
            $participants = $result['participants'];
            ?>

            <div class="results-year"
                 data-year="<?= e($year->getYear()) ?>">

            <h2>Ročník <?= e($year->getYear()) ?></h2>


                <table class="results-table" border="1" cellpadding="10">
                    <thead>
                    <tr>
                        <th>Poradie</th>
                        <th>Meno a priezvisko</th>
                        <th>Čas</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($participants as $participant): ?>
                        <tr
                            data-time="<?= e($participant->getTime() ?? '') ?>"
                            data-category="<?= e($participant->getCategory() ?? '') ?>">

                            <td class="runner-position">—</td>

                            <td>
                                <?= e($participant->getFirstName()) ?>
                                <?= e($participant->getLastName()) ?>
                            </td>

                            <td>
                                <?= e($participant->getTime() ?? 'Bez času') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>


            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</section>

<script src="<?= $link->asset('js/results.js') ?>" defer></script>

