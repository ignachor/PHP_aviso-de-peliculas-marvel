<main class="hero-layout">
    <figure class="hero-poster">
        <img
            src="<?= htmlspecialchars($data['poster_url']) ?>"
            alt="Poster de <?= htmlspecialchars($data['title']) ?>"
            loading="lazy"
        >
    </figure>

    <section class="hero-content">
        <p class="hero-kicker">Universo Marvel</p>
        <h1>Proxima pelicula de Marvel: <?= htmlspecialchars($data['title']) ?></h1>
        <p class = "hero-release"> 
            Descripcion: <?= htmlspecialchars($data['overview']) ?>
        </p>
        <p class="hero-release">
            La proxima pelicula de Marvel, <?= htmlspecialchars($data['title']) ?>, <?= get_until_day((int) $data['days_until']) ?>
        </p>
    </section>

        <figure class="hero-poster">
        <img
            src="<?= htmlspecialchars($data['following_production']['poster_url']) ?>"
            alt="Poster de <?= htmlspecialchars($data['following_production']['title']) ?>"
            loading="lazy"
        >
    </figure>

    <section class="hero-content">
        <p class="hero-kicker">Universo Marvel</p>
        <h1>Proxima pelicula de Marvel: <?= htmlspecialchars($data['following_production']['title']) ?></h1>
        <p class = "hero-release"> 
            Descripcion: <?= htmlspecialchars($data['following_production']['overview']) ?>
        </p>
        <p class="hero-release">
            La proxima pelicula de Marvel, <?= htmlspecialchars($data['following_production']['title']) ?>, <?= get_until_day_following_production($data['following_production']) ?>
        </p>
    </section>
</main>
