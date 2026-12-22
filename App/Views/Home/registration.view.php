<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string|null $errorMessage */
/** @var array $old */

// Pociatocne hodnoty formulara
$old = $old ?? [];
$errorMessage = $errorMessage ?? null;

// Bezpecne vypisovanie vstupov
$escape = static function ($value): string {
    return htmlspecialchars(
            (string)($value ?? ''),
            ENT_QUOTES,
            'UTF-8'
    );
};
?>

<section class="registration">

    <h1>Registrácia</h1>

    <!-- Chybove hlasenie -->
    <?php if (!empty($errorMessage)): ?>

        <div class="registration-error" role="alert">
            <?= $escape($errorMessage) ?>
        </div>

    <?php endif; ?>

    <form
            class="registration-form"
            method="post"
            action="<?= $link->url('home.register') ?>"
    >

        <label for="first-name">Meno</label>
        <input
                type="text"
                id="first-name"
                name="first_name"
                minlength="2"
                maxlength="100"
                autocomplete="given-name"
                value="<?= $escape($old['first_name'] ?? '') ?>"
                required
        >

        <label for="last-name">Priezvisko</label>
        <input
                type="text"
                id="last-name"
                name="last_name"
                minlength="2"
                maxlength="100"
                autocomplete="family-name"
                value="<?= $escape($old['last_name'] ?? '') ?>"
                required
        >

        <label for="email">E-mail</label>
        <input
                type="email"
                id="email"
                name="email"
                maxlength="150"
                autocomplete="email"
                pattern="[^@\s]+@[^@\s]+\.[^@\s]+"
                title="Zadaj platný e-mail, napríklad meno@gmail.com"
                value="<?= $escape($old['email'] ?? '') ?>"
                required
        >

        <label for="birth-date">Dátum narodenia</label>
        <input
                type="date"
                id="birth-date"
                name="birth_date"
                max="<?= date('Y-m-d') ?>"
                value="<?= $escape($old['birth_date'] ?? '') ?>"
                required
        >

        <label for="category">Kategória</label>
        <select
                id="category"
                name="category"
                required
        >
            <option value="">Vyber kategóriu</option>

            <option
                    value="muž"
                    <?= ($old['category'] ?? '') === 'muž'
                            ? 'selected' : '' ?>
            >
                Muž
            </option>

            <option
                    value="žena"
                    <?= ($old['category'] ?? '') === 'žena'
                            ? 'selected' : '' ?>
            >
                Žena
            </option>

        </select>

        <button type="submit">
            REGISTROVAŤ SA
        </button>

    </form>

</section>
