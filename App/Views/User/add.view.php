<?php
/** @var \Framework\Support\LinkGenerator $link */
?>

<section class="registration">

    <h1>Pridať používateľa</h1>

    <form class="registration-form"
          method="post"
          action="<?= $link->url('user.create') ?>">

        <label for="username">Prihlasovacie meno</label>
        <input type="text"
               id="username"
               name="username"
               maxlength="50"
               autocomplete="off"
               required>

        <label for="password">Heslo</label>
        <input type="password"
               id="password"
               name="password"
               minlength="12"
               autocomplete="new-password"
               required>

        <label for="password_confirm">Potvrdenie hesla</label>
        <input type="password"
               id="password_confirm"
               name="password_confirm"
               minlength="12"
               autocomplete="new-password"
               required>

        <label for="role">Používateľská rola</label>
        <select id="role"
                name="role"
                required>

            <option value="organizer">Organizátor</option>
            <option value="admin">Administrátor</option>

        </select>

        <button type="submit">
            Pridať používateľa
        </button>

    </form>

</section>
