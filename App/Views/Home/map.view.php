
<?php
/** @var \App\Models\Checkpoint[] $checkpoints */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $user */
?>

<?php
$identity = $user->getIdentity();

$isAdmin = $identity instanceof \App\Models\User
    && $identity->getRole() === 'admin';
?>

<section class="map-page">

    <h1>Mapa trate BEH PO PIVO</h1>

    <?php if ($isAdmin): ?>
        <div class="map-admin-actions">
            <a href="<?= $link->url('checkpoint.add') ?>"
               class="map-admin-button">
                + Pridať stanovište
            </a>
        </div>
    <?php endif; ?>

    <div class="map-layout">

    <div class="map-container" id="race-map">

        <!-- Podklad mapy -->
        <img
            src="<?= $link->asset('images/Mapa_Martin.png') ?>"
            alt="Mapa trate Beh po pivo v Martine"
            class="race-map-image"
        >

        <!-- Stanovistia z databazy -->
        <?php foreach ($checkpoints as $checkpoint): ?>

            <button
                type="button"
                class="map-checkpoint"

                data-id="<?= (int)$checkpoint->getId() ?>"
                data-image-url="<?= htmlspecialchars($checkpoint->getImageUrl() ?? '', ENT_QUOTES, 'UTF-8') ?>"
                data-google-maps-url="<?= htmlspecialchars($checkpoint->getGoogleMapsUrl() ?? '', ENT_QUOTES, 'UTF-8') ?>"

                style="
                    left: <?= (float)$checkpoint->getPositionX() ?>%;
                    top: <?= (float)$checkpoint->getPositionY() ?>%;
                    "
                data-name="<?= htmlspecialchars($checkpoint->getName() ?? '', ENT_QUOTES, 'UTF-8') ?>"
                data-description="<?= htmlspecialchars($checkpoint->getDescription() ?? '', ENT_QUOTES, 'UTF-8') ?>"
                aria-label="<?= htmlspecialchars($checkpoint->getName() ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >
                <?= (int)$checkpoint->getSortOrder() ?>
            </button>

        <?php endforeach; ?>

    </div>

        <div class="map-details">

            <div class="map-placeholder" id="map-placeholder">
                <h2>Informácie o stanovišti</h2>
                <p>
                    Klikni na niektoré stanovište na mape
                    a zobrazia sa tu jeho podrobnosti.
                </p>
            </div>

            <!-- Informacie o vybranom stanovisti -->
    <div class="checkpoint-info" id="checkpoint-info" hidden>

        <h2 id="checkpoint-name"></h2>

        <p id="checkpoint-description"></p>

        <!-- Fotografia stanovista -->
        <img
            id="checkpoint-image"
            class="checkpoint-image"
            alt="Fotografia stanovišťa"
            loading="lazy"
            hidden
        >

        <!-- Odkaz na Google Maps -->
        <a
            id="checkpoint-google-maps"
            class="checkpoint-maps-link"
            href="#"
            target="_blank"
            rel="noopener noreferrer"
            hidden
        >
            Zobraziť polohu v Google Maps
        </a>

        <?php if ($isAdmin): ?>

            <div class="checkpoint-admin-controls">

                <!-- Uprava stanovista -->
                <a
                        id="checkpoint-edit"
                        class="map-admin-button"
                        href="#"
                        data-url="<?= htmlspecialchars(
                                $link->url('checkpoint.edit'),
                                ENT_QUOTES,
                                'UTF-8'
                        ) ?>"
                        hidden
                >
                    Upraviť stanovište
                </a>

                <!-- Vymazanie stanovista -->
                <form
                        action="<?= $link->url('checkpoint.delete') ?>"
                        method="post"
                        id="checkpoint-delete-form"
                        onsubmit="return confirm('Naozaj chcete vymazať toto stanovište?');"
                >
                    <input
                            type="hidden"
                            name="id"
                            id="checkpoint-delete-id"
                    >

                    <button type="submit" class="checkpoint-delete-button">
                        Vymazať stanovište
                    </button>
                </form>

            </div>

        <?php endif; ?>


    </div>


</section>

<script src="<?= $link->asset('js/map.js') ?>" defer></script>

