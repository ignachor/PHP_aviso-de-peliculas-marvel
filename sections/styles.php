<style>
@import url("https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;600;700&display=swap");

:root {
  --hero-bg-1: #090f1f;
  --hero-bg-2: #151e3f;
  --hero-red: #e62429;
  --hero-blue: #1f6feb;
  --hero-gold: #ffca28;
  --text-main: #f5f8ff;
  --text-soft: #c6cee4;
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  min-height: 100vh;
  font-family: "Inter", "Segoe UI", sans-serif;
  color: var(--text-main);
  background:
    radial-gradient(circle at 18% 12%, rgba(31, 111, 235, 0.24), transparent 45%),
    radial-gradient(circle at 84% 16%, rgba(230, 36, 41, 0.30), transparent 40%),
    linear-gradient(160deg, var(--hero-bg-1), var(--hero-bg-2));
  display: grid;
  place-items: center;
  padding: clamp(1rem, 4vw, 3rem);
}

body::before {
  content: "";
  position: fixed;
  inset: 0;
  pointer-events: none;
  background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
  background-size: 3px 3px;
  mask-image: linear-gradient(to bottom, transparent, black 20%, black 80%, transparent);
}

.hero-layout {
  width: min(980px, 100%);
  display: grid;
  grid-template-columns: minmax(220px, 280px) minmax(0, 1fr);
  align-items: start;
  gap: clamp(1.25rem, 3vw, 2.5rem);
  row-gap: clamp(1.75rem, 4vw, 2.75rem);
  padding: clamp(1rem, 3vw, 2rem);
  border-radius: 24px;
  background: linear-gradient(145deg, rgba(9, 14, 34, 0.84), rgba(17, 24, 52, 0.74));
  border: 1px solid rgba(255, 255, 255, 0.12);
  box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);
  position: relative;
  overflow: hidden;
  isolation: isolate;
}

.hero-layout::after {
  content: "";
  position: absolute;
  inset: -35% auto auto -20%;
  width: 300px;
  height: 300px;
  background: conic-gradient(
    from 120deg,
    var(--hero-red),
    var(--hero-blue),
    var(--hero-gold),
    var(--hero-red)
  );
  filter: blur(42px);
  opacity: 0.35;
  z-index: -1;
}

.hero-poster {
  margin: 0;
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

.hero-poster img {
  display: block;
  width: min(100%, 280px);
  aspect-ratio: 2 / 3;
  object-fit: cover;
  object-position: center;
  border-radius: 18px;
  border: 2px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.45), 0 0 0 5px rgba(255, 202, 40, 0.12);
  transform: translateY(0);
  transition: transform 0.35s ease, box-shadow 0.35s ease;
}

.hero-poster img:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 32px rgba(0, 0, 0, 0.50), 0 0 0 8px rgba(31, 111, 235, 0.2);
}

.hero-content {
  width: min(620px, 100%);
  display: grid;
  gap: 0.9rem;
}

.hero-kicker {
  margin: 0;
  display: inline-block;
  width: fit-content;
  padding: 0.35rem 0.7rem;
  border-radius: 999px;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #ffe082;
  background: rgba(255, 202, 40, 0.14);
  border: 1px solid rgba(255, 202, 40, 0.25);
}

.hero-content h1 {
  margin: 0;
  font-family: "Bangers", "Impact", sans-serif;
  letter-spacing: 1.2px;
  font-size: clamp(2rem, 4.6vw, 3.8rem);
  line-height: 0.95;
  text-wrap: balance;
  color: var(--text-main);
  text-shadow: 0 2px 0 rgba(0, 0, 0, 0.4), 0 8px 18px rgba(230, 36, 41, 0.35);
}

.hero-question,
.hero-release {
  margin: 0;
  font-size: clamp(1rem, 1.6vw, 1.1rem);
  line-height: 1.55;
  color: var(--text-soft);
}

.hero-release {
  margin-top: 0.2rem;
  padding: 0.9rem 1rem;
  border-left: 4px solid var(--hero-gold);
  border-radius: 10px;
  background: linear-gradient(120deg, rgba(255, 202, 40, 0.09), rgba(230, 36, 41, 0.08));
  color: #f8fbff;
  font-weight: 600;
}

@media (max-width: 860px) {
  .hero-layout {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .hero-content {
    width: 100%;
    justify-items: center;
  }

  .hero-release {
    text-align: left;
  }
}
</style>
