
<?php
/** @var \App\Models\User[] $users */
/** @var bool $isAdmin */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $user */
?>

<section class="information">

    <h1>Správa používateľov</h1>

    <?php if ($isAdmin): ?>
        <a class="participant-btn"
           href="<?= $link->url('user.add') ?>">
            Pridať používateľa
        </a>
    <?php endif; ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Prihlasovacie meno</th>
            <th>Rola</th>
            <th>Akcie</th>
        </tr>

        <?php foreach ($users as $account): ?>
            <tr>
                <td><?= e($account->getId()) ?></td>

                <td>
                    <?= e($account->getUsername()) ?>
                </td>

                <td>
                    <?= $account->getRole() === 'admin'
                        ? 'Administrátor'
                        : 'Organizátor' ?>
                </td>

                <td>
                    <a class="participant-btn"
                       href="<?= $link->url(
                           'user.edit',
                           ['id' => $account->getId()]
                       ) ?>">
                        Upraviť
                    </a>

                    <?php if ($isAdmin && $account->getId() !== $user->getIdentity()->getId()): ?>

                        <form method="post"
                              action="<?= $link->url('user.delete') ?>"
                              style="display: inline;"
                              onsubmit="return confirm('Naozaj chceš vymazať tohto používateľa?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= e($account->getId()) ?>">

                            <button type="submit" class="participant-btn">
                                Vymazať
                            </button>
                        </form>

                    <?php endif; ?>
                </td>

            </tr>
        <?php endforeach; ?>
    </table>

    <?php if (empty($users)): ?>
        <p>Zatiaľ nie sú vytvorení žiadni používatelia.</p>
    <?php endif; ?>

</section>
