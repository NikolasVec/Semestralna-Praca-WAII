<?php
/** @var \App\Models\Checkpoint $checkpoint */
/** @var \Framework\Support\LinkGenerator $link */

// Bezpecny vypis udajov z databazy
$escape = static function ($value): string {
    return htmlspecialchars(
            (string)($value ?? ''),
            ENT_QUOTES,
            'UTF-8'
    );
};
?>

<section class="map-page">

    <h1>Upraviť stanovište</h1>

    <p>
        Uprav údaje stanovišťa alebo klikni na iné miesto
        na mape, ak chceš zmeniť jeho polohu.
    </p>

    <!-- Mapa na upravu polohy -->
    <div
            class="map-container map-editor"
            id="checkpoint-map"
    >

        <img
                src="<?= $link->asset('images/Mapa_Martin.png') ?>"
                alt="Mapa Martina"
                class="race-map-image"
                draggable="false"
        >

        <!-- Aktualna poloha stanovista -->
        <div
                class="checkpoint-preview"
                id="checkpoint-preview"
                style="
                        left: <?= (float)$checkpoint->getPositionX() ?>%;
                        top: <?= (float)$checkpoint->getPositionY() ?>%;
                        "
        >
            +
        </div>

    </div>

    <!-- Formular na upravu stanovista -->
    <form
            action="<?= $link->url('checkpoint.save') ?>"
            method="post"
            class="checkpoint-form"
            id="checkpoint-form"
    >

        <!-- ID upravovaneho stanovista -->
        <input
                type="hidden"
                name="id"
                value="<?= (int)$checkpoint->getId() ?>"
        >

        <!-- Nazov stanovista -->
        <label for="name">Názov stanovišťa</label>

        <input
                type="text"
                id="name"
                name="name"
                minlength="2"
                maxlength="100"
                value="<?= $escape($checkpoint->getName()) ?>"
                required
        >

        <!-- Popis stanovista -->
        <label for="description">Popis stanovišťa</label>

        <textarea
                id="description"
                name="description"
                rows="4"
                maxlength="1000"
        ><?= $escape($checkpoint->getDescription()) ?></textarea>

        <!-- URL obrazka stanovista -->
        <label for="image_url">URL obrázka stanovišťa</label>

        <input
                type="url"
                id="image_url"
                name="image_url"
                maxlength="2048"
                value="<?= $escape($checkpoint->getImageUrl()) ?>"
                placeholder="https://example.com/obrazok.jpg"
        >

        <!-- Google Maps odkaz -->
        <label for="google_maps_url">Odkaz na Google Maps</label>

        <input
                type="url"
                id="google_maps_url"
                name="google_maps_url"
                maxlength="2048"
                value="<?= $escape($checkpoint->getGoogleMapsUrl()) ?>"
                placeholder="https://maps.app.goo.gl/..."
        >

        <!-- Poradie stanovista -->
        <label for="sort_order">Poradie stanovišťa</label>

        <input
                type="number"
                id="sort_order"
                name="sort_order"
                min="0"
                max="999"
                step="1"
                value="<?= (int)$checkpoint->getSortOrder() ?>"
                required
        >

        <!-- Typ stanovista -->
        <label for="type">Typ stanovišťa</label>

        <select
                id="type"
                name="type"
                required
        >

            <option
                    value="stanoviste"
                    <?= $checkpoint->getType() === 'stanoviste'
                            ? 'selected' : '' ?>
            >
                Stanovište
            </option>

            <option
                    value="start"
                    <?= $checkpoint->getType() === 'start'
                            ? 'selected' : '' ?>
            >
                Štart
            </option>

            <option
                    value="ciel"
                    <?= $checkpoint->getType() === 'ciel'
                            ? 'selected' : '' ?>
            >
                Cieľ
            </option>

        </select>

        <!-- Existujuce suradnice -->
        <input
                type="hidden"
                name="position_x"
                id="position_x"
                value="<?= (float)$checkpoint->getPositionX() ?>"
        >

        <input
                type="hidden"
                name="position_y"
                id="position_y"
                value="<?= (float)$checkpoint->getPositionY() ?>"
        >

        <!-- Informacia o polohe -->
        <p id="selected-position">
            Aktuálna poloha:
            X = <?= (float)$checkpoint->getPositionX() ?> %,
            Y = <?= (float)$checkpoint->getPositionY() ?> %
        </p>

        <!-- Ulozenie zmien -->
        <button
                type="submit"
                class="map-admin-button"
                id="save-checkpoint"
        >
            Uložiť zmeny
        </button>

        <!-- Navrat na mapu -->
        <a href="<?= $link->url('home.map') ?>">
            Späť na mapu
        </a>

    </form>

</section>

<script
        src="<?= $link->asset('js/map-add.js') ?>"
        defer
></script>
