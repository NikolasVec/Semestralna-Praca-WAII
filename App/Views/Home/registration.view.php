<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\EventYear[] $years */
?>

<!-- Registracna sekcia -->
<section class="registration">

    <h1>Registrácia</h1>

    <form class="registration-form"
          method="post"
          action="<?= $link->url('home.register') ?>">

        <label for="first-name">Meno</label>
        <input type="text" id="first-name" name="first_name" required>

        <label for="last-name">Priezvisko</label>
        <input type="text" id="last-name" name="last_name" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required>

        <label for="birth-date">Dátum narodenia</label>
        <input type="date" id="birth-date" name="birth_date" required>


        <label for="category">Kategória</label>

        <select id="category" name="category" required>
            <option value="">Vyber kategóriu</option>
            <option value="muž">Muž</option>
            <option value="žena">Žena</option>
        </select>


        <button type="submit">REGISTROVAŤ SA</button>

    </form>

</section>
