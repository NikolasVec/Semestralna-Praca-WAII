<?php
/** @var \App\Models\EventYear[] $years */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $user */
?>

<section class="gallery-page">

    <h1>GALÉRIA – BEH PO PIVO</h1>

    <p class="gallery-intro">
        Pozrite si fotografie z jednotlivých
        ročníkov podujatia Beh po pivo.
    </p>

    <?php
    $isAdmin = $user->isLoggedIn()
        && $user->getIdentity() instanceof \App\Models\User
        && $user->getIdentity()->getRole() === 'admin';
    ?>

    <?php if ($isAdmin): ?>

        <div class="gallery-admin-actions">

            <a
                href="<?= $link->url('gallery.add') ?>"
                class="map-admin-button"
            >
                + Pridať fotografie
            </a>

        </div>

    <?php endif; ?>

    <?php if (empty($years)): ?>

        <p>Zatiaľ nie sú dostupné žiadne albumy.</p>

    <?php else: ?>

        <div class="gallery-albums">

            <?php foreach ($years as $year): ?>

                <!-- Klikatelny album daneho rocnika -->
                <a
                    href="<?= $link->url('home.album', [
                        'year' => $year->getYear()
                    ]) ?>"
                    class="gallery-album"
                >

                    <div class="gallery-album-cover">

                        <span class="gallery-album-year">
                            <?= (int)$year->getYear() ?>
                        </span>

                    </div>

                    <div class="gallery-album-info">

                        <h2>
                            Ročník <?= (int)$year->getYear() ?>
                        </h2>

                        <p>Fotografie z podujatia</p>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>
