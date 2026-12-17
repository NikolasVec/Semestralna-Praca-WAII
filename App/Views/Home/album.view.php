<?php
/** @var \App\Models\EventYear $eventYear */
/** @var \App\Models\GalleryPhoto[] $photos */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $user */
?>

<section class="gallery-page">

    <?php
    $isAdmin = $user->isLoggedIn()
        && $user->getIdentity() instanceof \App\Models\User
        && $user->getIdentity()->getRole() === 'admin';
    ?>

    <h1>
        GALÉRIA – <?= (int)$eventYear->getYear() ?>
    </h1>

    <a
        href="<?= $link->url('home.gallery') ?>"
        class="gallery-back"
    >
        ← Späť na albumy
    </a>

    <?php if (empty($photos)): ?>

        <p class="gallery-empty">
            V tomto albume zatiaľ nie sú žiadne fotografie.
        </p>

    <?php else: ?>

        <div class="gallery-photos">

            <?php foreach ($photos as $photo): ?>

                <div class="gallery-photo-item">

                    <!-- Fotografia -->
                    <a
                            href="<?= htmlspecialchars(
                                $link->asset($photo->getFilePath()),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            class="gallery-photo"
                            target="_blank"
                            rel="noopener noreferrer"
                    >
                        <img
                                src="<?= htmlspecialchars(
                                    $link->asset($photo->getFilePath()),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                alt="Fotografia z ročníka <?= (int)$eventYear->getYear() ?>"
                                loading="lazy"
                        >
                    </a>

                    <!-- Mazanie iba pre administratora -->
                    <?php if ($isAdmin): ?>

                        <form
                                action="<?= $link->url('gallery.delete') ?>"
                                method="post"
                                class="gallery-delete-form"
                                onsubmit="return confirm('Naozaj chceš vymazať túto fotografiu?');"
                        >

                            <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$photo->getId() ?>"
                            >

                            <button
                                    type="submit"
                                    class="gallery-delete-button"
                            >
                                Vymazať fotografiu
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

