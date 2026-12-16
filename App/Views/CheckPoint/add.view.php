<?php
/** @var \Framework\Support\LinkGenerator $link */
?>

<section class="map-page">

    <h1>Pridať nové stanovište</h1>

    <p>
        Klikni na požadované miesto na mape.
        Následne vyplň údaje o stanovišti.
    </p>

    <!-- Mapa na vyber polohy -->
    <div class="map-container map-editor" id="checkpoint-map">

        <img
            src="<?= $link->asset('images/Mapa_Martin.png') ?>"
            alt="Mapa Martina"
            class="race-map-image"
            draggable="false"
        >

        <!-- Znacka vybrateho miesta -->
        <div class="checkpoint-preview"
             id="checkpoint-preview"
             hidden>
            +
        </div>

    </div>

    <!-- Formular -->
    <form
        action="<?= $link->url('checkpoint.save') ?>"
        method="post"
        class="checkpoint-form"
        id="checkpoint-form"
    >

        <label for="name">Názov stanovišťa</label>
        <input
            type="text"
            id="name"
            name="name"
            maxlength="100"
            required
        >

        <label for="description">Popis stanovišťa</label>
        <textarea
            id="description"
            name="description"
            rows="4"
        ></textarea>

        <label for="image_url">URL obrázka stanovišťa</label>
        <input
            type="url"
            id="image_url"
            name="image_url"
            placeholder="https://example.com/obrazok.jpg"
            maxlength="2048"
        >

        <label for="google_maps_url">Odkaz na Google Maps</label>
        <input
            type="url"
            id="google_maps_url"
            name="google_maps_url"
            placeholder="https://maps.app.goo.gl/..."
            maxlength="2048"
        >

        <label for="sort_order">Poradie stanovišťa</label>
        <input
            type="number"
            id="sort_order"
            name="sort_order"
            min="0"
            value="1"
            required
        >

        <label for="type">Typ stanovišťa</label>
        <select id="type" name="type" required>
            <option value="stanoviste">Stanovište</option>
            <option value="start">Štart</option>
            <option value="ciel">Cieľ</option>
        </select>

        <!-- Suradnice ziskane kliknutim na mapu -->
        <input type="hidden" name="position_x" id="position_x">
        <input type="hidden" name="position_y" id="position_y">

        <p id="selected-position">
            Zatiaľ nebola vybraná poloha.
        </p>

        <button type="submit"
                class="map-admin-button"
                id="save-checkpoint"
                disabled>
            Uložiť stanovište
        </button>

        <a href="<?= $link->url('home.map') ?>">
            Späť na mapu
        </a>

    </form>

</section>

<script src="<?= $link->asset('js/map-add.js') ?>" defer></script>

