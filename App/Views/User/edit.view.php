
<?php
/** @var \App\Models\User $account */
/** @var bool $isAdmin */
/** @var \Framework\Support\LinkGenerator $link */
?>

<section class="registration">

    <h1>Upraviť používateľa</h1>

    <form class="registration-form"
          method="post"
          action="<?= $link->url('user.save') ?>">

        <input type="hidden"
               name="id"
               value="<?= e($account->getId()) ?>">

        <label for="username">Prihlasovacie meno</label>
        <input type="text"
               id="username"
               name="username"
               maxlength="50"
               value="<?= e($account->getUsername() ?? '') ?>"
               required>

        <label for="password">Nové heslo</label>
        <input type="password"
               id="password"
               name="password"
               minlength="12"
               autocomplete="new-password"
               placeholder="Nechajte prázdne pre zachovanie hesla">

        <label for="password_confirm">
            Potvrdenie nového hesla
        </label>
        <input type="password"
               id="password_confirm"
               name="password_confirm"
               minlength="12"
               autocomplete="new-password"
               placeholder="Zopakujte nové heslo">

        <?php if ($isAdmin): ?>

            <label for="role">Používateľská rola</label>
            <select id="role" name="role" required>

                <option value="admin"
                    <?= $account->getRole() === 'admin'
                        ? 'selected' : '' ?>>
                    Administrátor
                </option>

                <option value="organizer"
                    <?= $account->getRole() === 'organizer'
                        ? 'selected' : '' ?>>
                    Organizátor
                </option>

            </select>

        <?php endif; ?>

        <button type="submit">
            Uložiť zmeny
        </button>

    </form>

</section>
