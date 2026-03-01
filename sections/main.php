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
        <p class="hero-question">Cuando se estrena la proxima pelicula de Marvel?</p>
        <p class="hero-release">
            La proxima pelicula de Marvel, <?= htmlspecialchars($data['title']) ?>, <?= get_until_day((int) $data['days_until']) ?>
        </p>
    </section>
</main>
