<style>
@import url("https://fonts.googleapis.com/css2?family=Bangers&family=Inter:wght@400;600;700&display=swap");

:root {
  --ui-scale: 0.75;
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
  padding: calc(clamp(1rem, 4vw, 3rem) * var(--ui-scale));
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
  width: min(calc(980px * var(--ui-scale)), 100%);
  display: grid;
  grid-template-columns:
    minmax(calc(220px * var(--ui-scale)), calc(280px * var(--ui-scale)))
    minmax(0, 1fr);
  align-items: start;
  gap: calc(clamp(1.25rem, 3vw, 2.5rem) * var(--ui-scale));
  row-gap: calc(clamp(1.75rem, 4vw, 2.75rem) * var(--ui-scale));
  padding: calc(clamp(1rem, 3vw, 2rem) * var(--ui-scale));
  border-radius: calc(24px * var(--ui-scale));
  background: linear-gradient(145deg, rgba(9, 14, 34, 0.84), rgba(17, 24, 52, 0.74));
  border: 1px solid rgba(255, 255, 255, 0.12);
  box-shadow: 0 calc(18px * var(--ui-scale)) calc(45px * var(--ui-scale)) rgba(0, 0, 0, 0.35);
  position: relative;
  overflow: hidden;
  isolation: isolate;
}

.hero-layout::after {
  content: "";
  position: absolute;
  inset: -35% auto auto -20%;
  width: calc(300px * var(--ui-scale));
  height: calc(300px * var(--ui-scale));
  background: conic-gradient(
    from 120deg,
    var(--hero-red),
    var(--hero-blue),
    var(--hero-gold),
    var(--hero-red)
  );
  filter: blur(calc(42px * var(--ui-scale)));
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
  width: min(100%, calc(280px * var(--ui-scale)));
  aspect-ratio: 2 / 3;
  object-fit: cover;
  object-position: center;
  border-radius: calc(18px * var(--ui-scale));
  border: 2px solid rgba(255, 255, 255, 0.2);
  box-shadow:
    0 calc(12px * var(--ui-scale)) calc(24px * var(--ui-scale)) rgba(0, 0, 0, 0.45),
    0 0 0 calc(5px * var(--ui-scale)) rgba(255, 202, 40, 0.12);
  transform: translateY(0);
  transition: transform 0.35s ease, box-shadow 0.35s ease;
}

.hero-poster img:hover {
  transform: translateY(calc(-6px * var(--ui-scale)));
  box-shadow:
    0 calc(16px * var(--ui-scale)) calc(32px * var(--ui-scale)) rgba(0, 0, 0, 0.50),
    0 0 0 calc(8px * var(--ui-scale)) rgba(31, 111, 235, 0.2);
}

.hero-content {
  width: min(calc(620px * var(--ui-scale)), 100%);
  display: grid;
  gap: calc(0.9rem * var(--ui-scale));
}

.hero-kicker {
  margin: 0;
  display: inline-block;
  width: fit-content;
  padding: calc(0.35rem * var(--ui-scale)) calc(0.7rem * var(--ui-scale));
  border-radius: 999px;
  font-size: calc(0.8rem * var(--ui-scale));
  font-weight: 700;
  letter-spacing: calc(0.08em * var(--ui-scale));
  text-transform: uppercase;
  color: #ffe082;
  background: rgba(255, 202, 40, 0.14);
  border: 1px solid rgba(255, 202, 40, 0.25);
}

.hero-content h1 {
  margin: 0;
  font-family: "Bangers", "Impact", sans-serif;
  letter-spacing: calc(1.2px * var(--ui-scale));
  font-size: calc(clamp(2rem, 4.6vw, 3.8rem) * var(--ui-scale));
  line-height: 0.95;
  text-wrap: balance;
  color: var(--text-main);
  text-shadow:
    0 calc(2px * var(--ui-scale)) 0 rgba(0, 0, 0, 0.4),
    0 calc(8px * var(--ui-scale)) calc(18px * var(--ui-scale)) rgba(230, 36, 41, 0.35);
}

.hero-question,
.hero-release {
  margin: 0;
  font-size: calc(clamp(1rem, 1.6vw, 1.1rem) * var(--ui-scale));
  line-height: 1.55;
  color: var(--text-soft);
}

.hero-release {
  margin-top: calc(0.2rem * var(--ui-scale));
  padding: calc(0.9rem * var(--ui-scale)) calc(1rem * var(--ui-scale));
  border-left: calc(4px * var(--ui-scale)) solid var(--hero-gold);
  border-radius: calc(10px * var(--ui-scale));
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
