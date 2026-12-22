<?php
/** @var \App\Models\EventYear[] $years */
/** @var \Framework\Support\LinkGenerator $link */
?>

<section class="gallery-page">

    <h1>PRIDAŤ FOTOGRAFIE</h1>

    <p class="gallery-intro">
        Vyber ročník podujatia a fotografie,
        ktoré chceš pridať do galérie.
    </p>

    <form
            id="gallery-upload-form"
        action="<?= $link->url('gallery.upload') ?>"
        method="post"
        enctype="multipart/form-data"
        class="gallery-upload-form"
    >

        <label for="event_year_id">
            Ročník podujatia
        </label>

        <select
            name="event_year_id"
            id="event_year_id"
            required
        >

            <option value="">
                Vyber ročník
            </option>

            <?php foreach ($years as $year): ?>

                <option value="<?= (int)$year->getId() ?>">
                    <?= (int)$year->getYear() ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label for="photos">
            Fotografie
        </label>

        <input
            type="file"
            name="photos[]"
            id="photos"
            accept="image/jpeg,image/png,image/webp"
            multiple
            required
        >

        <p class="gallery-upload-help">
            Môžeš vybrať viacero fotografií naraz.
            Povolené formáty: JPG, PNG a WebP.
        </p>

        <button type="submit" class="map-admin-button">
            Nahrať fotografie
        </button>

        <p id="gallery-upload-status" role="status" aria-live="polite"></p>

        <a href="<?= $link->url('home.gallery') ?>">
            Späť na galériu
        </a>

    </form>

</section>

<script
        src="<?= $link->asset('js/gallery-upload.js') ?>"
        defer
></script>

