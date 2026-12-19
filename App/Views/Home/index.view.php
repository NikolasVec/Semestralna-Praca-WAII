<?php
/** @var \Framework\Support\LinkGenerator $link */
?>

<!-- Uvodny banner -->
<header class="hero">
    <h1>BEH PO PIVO</h1>

    <a href="?c=Home&a=registration" class="register-btn">
        REGISTRUJ SA
    </a>
</header>

<!-- Informacie a pravidla -->
<section class="information">
    <h2>Informácie a pravidlá</h2>

    <div class="information-content">
        <h3>O podujatí</h3>
        <p>
            Vitaj na podujatí Beh po pivo!
            Čaká ťa netradičný beh, počas ktorého
            navštíviš jednotlivé stanovištia
            a zažiješ množstvo zábavy.
        </p>

        <h3>Pravidlá podujatia</h3>
        <p>
            Účastníci musia dodržiavať pravidlá
            podujatia, rešpektovať organizátorov
            a absolvovať určenú trasu.
        </p>
    </div>
</section>

<!-- Propagacne sekcie -->
<section class="promotion">

    <div class="promotion-box">
        <h2>Naše tričká</h2>

        <article class="home-feature-card">

            <div class="home-feature-image">
                <img
                        src="<?= $link->asset('images/tricka.jpg') ?>"
                        alt="Tričká Beh po pivo"
                        loading="lazy"
                >
            </div>
            <div class="home-feature-content">

                <p>
                    Na podujatí Beh po pivo si môžeš zakúpiť
                    naše originálne tričká s logom podujatia.
                </p>

        </article>

    </div>


    <div class="promotion-box">

        <h2>Reklamné videá a posty</h2>

        <article class="home-feature-card">

            <div class="home-feature-image home-feature-video">

                <!-- Facebook logo -->
                <img
                        src="<?= $link->asset('images/facebook_logo.webp') ?>"
                        alt="Facebook"
                        loading="lazy"
                >

            </div>

            <div class="home-feature-content">

                <p>
                    Pozrite si naše reklamné videá,
                    príspevky a atmosféru podujatia
                    na Facebooku.
                </p>

                <a
                        href="https://www.facebook.com/reel/5286148551611309?locale=sk_SK"
                        target="_blank"
                        rel="noopener noreferrer"
                >
                    Pozrieť na Facebooku
                </a>

            </div>

        </article>

    </div>


    <div class="promotion-box">
        <h2>Naši partneri</h2>

        <article class="home-feature-card">

            <div class="home-feature-image home-feature-partners">

                <img
                        src="<?= $link->asset('images/donut_logo.png') ?>"
                        alt="Partner 1"
                        loading="lazy"
                >

                <img
                        src="<?= $link->asset('images/fuski_logo.png') ?>"
                        alt="Partner 2"
                        loading="lazy"
                >

                <img
                        src="<?= $link->asset('images/zrnko_logo.png') ?>"
                        alt="Partner 3"
                        loading="lazy"
                >

            </div>

            <div class="home-feature-content">

                <p>
                    Na podujatí Beh po pivo spolupracujeme
                    s našimi partnermi, ktorí nám pomáhajú
                    zabezpečiť skvelé ceny, ktoré možete
                    ziskať v tombole.
                </p>

        </article>

    </div>

</section>
