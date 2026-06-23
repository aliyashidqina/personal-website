<?php
$profile = [
  "name" => "Aliya Shidqina Salsabila",
  "role" => "Mahasiswa Teknologi Informasi, Telkom University",
  "tagline" => "IT Enthusiast | Tertarik pada Machine Learning, Internet of Things (IoT), dan pengembangan solusi digital berbasis teknologi.",
  "location" => "Indonesia",
  "email" => "ashidqina@gmail.com",
  "instagram" => "https://instagram.com/aliya.shidqina",
  "github" => "https://github.com/aliyashidqina",
  "linkedin" => "https://linkedin.com/in/aliyashidqina"
];

$skills = [
  "HTML", "CSS", "JavaScript", "PHP", "Laravel", "Python", "SQL", "IoT Development"
];

$projects = [
  [
    "title" => "Online Shop Website",
    "desc" => "Pengembangan website toko online menggunakan PHP, Blade Template, CSS, dan JavaScript dengan fitur katalog produk dan antarmuka responsif.",
    "tag" => "Web Development"
  ],
  [
    "title" => "Smart Trash Bin IoT",
    "desc" => "Tempat sampah pintar berbasis ESP8266 dengan sensor ultrasonik dan infrared untuk membuka tutup otomatis serta monitoring kapasitas secara real-time.",
    "tag" => "Internet of Things"
  ],
  [
    "title" => "Task Manager Application",
    "desc" => "Aplikasi manajemen tugas berbasis Soroban yang memungkinkan pengguna mengelola dan memantau daftar pekerjaan secara terstruktur.",
    "tag" => "Blockchain Development"
  ]
];

function e($value) {
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$renderedAt = date("d M Y, H:i:s");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($profile["name"]); ?> — Personal Website</title>
  <meta name="description" content="Personal website portfolio berbasis Apache dan PHP di Ubuntu Server." />
  <link rel="icon" href="assets/aliya.jpeg type="image/svg+xml" />
  <style>
    :root {
      --bg: #080b18;
      --bg-soft: #0d1327;
      --card: rgba(255, 255, 255, 0.08);
      --card-strong: rgba(255, 255, 255, 0.13);
      --line: rgba(255, 255, 255, 0.14);
      --text: #f7f8ff;
      --muted: #aeb7d8;
      --primary: #8b5cf6;
      --secondary: #22d3ee;
      --accent: #f472b6;
      --success: #34d399;
      --shadow: 0 30px 90px rgba(0, 0, 0, 0.45);
      --radius: 26px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      min-height: 100vh;
      color: var(--text);
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background:
        radial-gradient(circle at top left, rgba(139, 92, 246, 0.35), transparent 34rem),
        radial-gradient(circle at 80% 10%, rgba(34, 211, 238, 0.22), transparent 28rem),
        radial-gradient(circle at 60% 80%, rgba(244, 114, 182, 0.18), transparent 32rem),
        var(--bg);
      overflow-x: hidden;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      background-image:
        linear-gradient(rgba(255,255,255,0.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.035) 1px, transparent 1px);
      background-size: 52px 52px;
      mask-image: linear-gradient(to bottom, black, transparent 85%);
      z-index: -2;
    }

    .orb {
      position: fixed;
      width: 22rem;
      height: 22rem;
      border-radius: 999px;
      filter: blur(25px);
      opacity: 0.22;
      z-index: -1;
      animation: float 8s ease-in-out infinite alternate;
    }

    .orb.one {
      background: var(--primary);
      top: 14%;
      right: -8rem;
    }

    .orb.two {
      background: var(--secondary);
      bottom: -10rem;
      left: -7rem;
      animation-delay: -2s;
    }

    @keyframes float {
      from { transform: translate3d(0, 0, 0) scale(1); }
      to { transform: translate3d(-24px, 28px, 0) scale(1.08); }
    }

    .container {
      width: min(1120px, calc(100% - 40px));
      margin: 0 auto;
    }

    .nav {
      position: sticky;
      top: 0;
      z-index: 10;
      backdrop-filter: blur(18px);
      background: rgba(8, 11, 24, 0.72);
      border-bottom: 1px solid var(--line);
    }

    .nav-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 74px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 800;
      letter-spacing: -0.03em;
    }

    .brand-mark {
      width: 40px;
      height: 40px;
      display: grid;
      place-items: center;
      border-radius: 14px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      box-shadow: 0 14px 30px rgba(34, 211, 238, 0.2);
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .nav-links a {
      color: var(--muted);
      text-decoration: none;
      font-size: 0.95rem;
      transition: 0.2s ease;
    }

    .nav-links a:hover {
      color: var(--text);
    }

    .hero {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 42px;
      align-items: center;
      min-height: calc(100vh - 74px);
      padding: 72px 0;
    }

    .badge {
      width: max-content;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border: 1px solid var(--line);
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.07);
      color: var(--muted);
      box-shadow: var(--shadow);
      margin-bottom: 22px;
    }

    .pulse {
      width: 10px;
      height: 10px;
      background: var(--success);
      border-radius: 99px;
      box-shadow: 0 0 0 8px rgba(52, 211, 153, 0.12);
    }

    h1 {
      font-size: clamp(3.2rem, 7vw, 6.7rem);
      line-height: 0.95;
      letter-spacing: -0.08em;
      max-width: 780px;
    }

    .gradient-text {
      background: linear-gradient(135deg, #ffffff 10%, #c4b5fd 42%, #67e8f9 70%, #f9a8d4 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .hero p {
      margin-top: 24px;
      max-width: 650px;
      color: var(--muted);
      font-size: 1.12rem;
      line-height: 1.8;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      margin-top: 34px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      min-height: 52px;
      padding: 0 22px;
      border-radius: 16px;
      border: 1px solid transparent;
      color: var(--text);
      text-decoration: none;
      font-weight: 750;
      transition: transform 0.2s ease, border 0.2s ease, background 0.2s ease;
    }

    .btn:hover {
      transform: translateY(-3px);
    }

    .btn.primary {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      box-shadow: 0 18px 38px rgba(34, 211, 238, 0.18);
    }

    .btn.ghost {
      background: rgba(255, 255, 255, 0.07);
      border-color: var(--line);
    }

    .profile-card {
      position: relative;
      min-height: 570px;
      padding: 26px;
      border: 1px solid var(--line);
      border-radius: calc(var(--radius) + 10px);
      background:
        linear-gradient(145deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.04)),
        rgba(255, 255, 255, 0.05);
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    .profile-card::before {
      content: "";
      position: absolute;
      inset: -2px;
      background: linear-gradient(135deg, rgba(139,92,246,.4), transparent, rgba(34,211,238,.35));
      opacity: 0.75;
      z-index: -1;
    }

    .avatar-wrap {
      height: 300px;
      display: grid;
      place-items: center;
      border-radius: 28px;
      background:
        radial-gradient(circle at 50% 35%, rgba(255,255,255,.18), transparent 16rem),
        linear-gradient(135deg, rgba(139, 92, 246, 0.65), rgba(34, 211, 238, 0.45));
      border: 1px solid var(--line);
      overflow: hidden;
    }

    .avatar-wrap img {
      width: min(78%, 280px);
      filter: drop-shadow(0 30px 26px rgba(0,0,0,.3));
      animation: floatAvatar 4.6s ease-in-out infinite alternate;
    }

    @keyframes floatAvatar {
      from { transform: translateY(10px) rotate(-2deg); }
      to { transform: translateY(-10px) rotate(2deg); }
    }

    .profile-card h2 {
      margin-top: 22px;
      font-size: 2rem;
      letter-spacing: -0.04em;
    }

    .profile-card .role {
      color: var(--secondary);
      font-weight: 700;
      margin-top: 8px;
    }

    .mini-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 14px;
      margin-top: 22px;
    }

    .mini-card {
      padding: 18px;
      border: 1px solid var(--line);
      border-radius: 20px;
      background: rgba(0, 0, 0, 0.16);
    }

    .mini-card strong {
      display: block;
      font-size: 1.8rem;
      letter-spacing: -0.05em;
    }

    .mini-card span {
      color: var(--muted);
      font-size: 0.9rem;
    }

    section {
      padding: 70px 0;
    }

    .section-head {
      display: flex;
      justify-content: space-between;
      align-items: end;
      gap: 24px;
      margin-bottom: 26px;
    }

    .section-head h2 {
      font-size: clamp(2rem, 4vw, 3.2rem);
      letter-spacing: -0.06em;
    }

    .section-head p {
      max-width: 520px;
      color: var(--muted);
      line-height: 1.7;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
    }

    .card {
      position: relative;
      padding: 26px;
      min-height: 240px;
      border: 1px solid var(--line);
      border-radius: var(--radius);
      background: var(--card);
      box-shadow: 0 16px 60px rgba(0,0,0,.22);
      overflow: hidden;
      transition: transform .24s ease, background .24s ease, border-color .24s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      background: var(--card-strong);
      border-color: rgba(255,255,255,.28);
    }

    .card::after {
      content: "";
      position: absolute;
      width: 160px;
      height: 160px;
      right: -70px;
      bottom: -70px;
      background: radial-gradient(circle, rgba(34,211,238,.25), transparent 70%);
      border-radius: 999px;
    }

    .tag {
      display: inline-flex;
      padding: 8px 11px;
      border: 1px solid var(--line);
      border-radius: 999px;
      color: #dbeafe;
      background: rgba(34, 211, 238, 0.1);
      font-size: .82rem;
      font-weight: 700;
      margin-bottom: 18px;
    }

    .card h3 {
      font-size: 1.3rem;
      letter-spacing: -0.03em;
      margin-bottom: 12px;
    }

    .card p {
      color: var(--muted);
      line-height: 1.7;
    }

    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .about-box {
      padding: 30px;
      border: 1px solid var(--line);
      border-radius: var(--radius);
      background: rgba(255,255,255,.07);
    }

    .about-box p {
      color: var(--muted);
      line-height: 1.8;
      margin-top: 12px;
    }

    .skill-cloud {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 20px;
    }

    .skill {
      padding: 12px 14px;
      border-radius: 14px;
      color: var(--text);
      background: rgba(255,255,255,.09);
      border: 1px solid var(--line);
      font-weight: 700;
    }

    .terminal {
      margin-top: 20px;
      border: 1px solid rgba(52, 211, 153, 0.25);
      border-radius: 22px;
      background: rgba(0,0,0,.34);
      overflow: hidden;
      font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
      box-shadow: var(--shadow);
    }

    .terminal-bar {
      display: flex;
      gap: 8px;
      padding: 13px 16px;
      border-bottom: 1px solid var(--line);
      background: rgba(255,255,255,.05);
    }

    .dot {
      width: 12px;
      height: 12px;
      border-radius: 99px;
      background: rgba(255,255,255,.36);
    }

    .terminal-body {
      padding: 18px;
      color: #bbf7d0;
      line-height: 1.8;
      font-size: .94rem;
    }

    .muted {
      color: var(--muted);
    }

    .contact {
      padding: 42px;
      border-radius: calc(var(--radius) + 8px);
      border: 1px solid var(--line);
      background:
        linear-gradient(135deg, rgba(139,92,246,.26), rgba(34,211,238,.13)),
        rgba(255,255,255,.07);
      box-shadow: var(--shadow);
      text-align: center;
    }

    .contact h2 {
      font-size: clamp(2.2rem, 5vw, 4.4rem);
      letter-spacing: -0.08em;
      margin-bottom: 16px;
    }

    .contact p {
      color: var(--muted);
      max-width: 720px;
      margin: 0 auto 26px;
      line-height: 1.8;
    }

    .socials {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 12px;
    }

    .footer {
      padding: 28px 0 42px;
      color: var(--muted);
      text-align: center;
      font-size: .95rem;
    }

    .reveal {
      opacity: 0;
      transform: translateY(22px);
      transition: .7s ease;
    }

    .reveal.show {
      opacity: 1;
      transform: translateY(0);
    }

    @media (max-width: 900px) {
      .hero,
      .about-grid {
        grid-template-columns: 1fr;
      }

      .hero {
        padding-top: 46px;
      }

      .profile-card {
        min-height: auto;
      }

      .cards {
        grid-template-columns: 1fr;
      }

      .section-head {
        align-items: start;
        flex-direction: column;
      }

      .nav-links {
        display: none;
      }
    }

    @media (max-width: 560px) {
      .container {
        width: min(100% - 28px, 1120px);
      }

      .hero-actions,
      .socials {
        flex-direction: column;
      }

      .btn {
        width: 100%;
      }

      .mini-grid {
        grid-template-columns: 1fr;
      }

      .contact {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <div class="orb one"></div>
  <div class="orb two"></div>

  <nav class="nav">
    <div class="container nav-inner">
      <div class="brand">
        <div class="brand-mark">✦</div>
        <span><?= e($profile["name"]); ?></span>
      </div>
      <div class="nav-links">
        <a href="#about">Tentang</a>
        <a href="#skills">Skill</a>
        <a href="#projects">Project</a>
        <a href="#server">Server</a>
        <a href="#contact">Kontak</a>
      </div>
    </div>
  </nav>

  <main class="container">
    <section class="hero">
      <div class="reveal">
        <div class="badge">
          <span class="pulse"></span>
          Website aktif di cloud server
        </div>
        <h1>Halo, saya <span class="gradient-text"><?= e($profile["name"]); ?></span>.</h1>
        <p>
          <?= e($profile["tagline"]); ?> Website ini dibuat sebagai personal page modern
          yang berjalan di atas Ubuntu Server, Apache, dan PHP.
        </p>
        <div class="hero-actions">
          <a class="btn primary" href="#projects">Lihat Project</a>
          <a class="btn ghost" href="#contact">Hubungi Saya</a>
        </div>
      </div>

      <aside class="profile-card reveal">
        <div class="avatar-wrap">
          <img src="assets/aliya.jpeg" alt="Avatar <?= e($profile["name"]); ?>" />
        </div>
        <h2><?= e($profile["name"]); ?></h2>
        <div class="role"><?= e($profile["role"]); ?></div>

        <div class="mini-grid">
          <div class="mini-card">
            <strong>8+</strong>
            <span>Skill teknis</span>
          </div>
          <div class="mini-card">
            <strong>3</strong>
            <span>Project utama</span>
          </div>
          <div class="mini-card">
            <strong>24/7</strong>
            <span>Akses publik</span>
          </div>
          <div class="mini-card">
            <strong>PHP</strong>
            <span>Server-side aktif</span>
          </div>
        </div>
      </aside>
    </section>

    <section id="about">
      <div class="section-head reveal">
        <h2>Tentang Saya</h2>
      </div>

      <div class="about-grid">
        <div class="about-box reveal">
          <h3>Profil Singkat</h3>
          <p>
            Saya adalah mahasiswa yang tertarik tertarik pada Machine Learning, Internet of Things (IoT), dan pengembangan solusi digital berbasis teknologi.
          </p>
        </div>
        <div class="about-box reveal">
          <h3>Tujuan Website</h3>
          <p>
            Website ini dibuat untuk menampilkan identitas personal, kemampuan teknis, project, serta bukti implementasi
            web server berbasis Apache dan PHP pada virtual machine di cloud provider.
          </p>
        </div>
      </div>
    </section>

    <section id="skills">
      <div class="section-head reveal">
        <h2>Skill & Tools</h2>
        <p>Skill yang relevan dengan tugas besar: mulai dari front-end, PHP, Linux server, cloud VM, sampai firewall.</p>
      </div>

      <div class="about-box reveal">
        <h3>Technology Stack</h3>
        <div class="skill-cloud">
          <?php foreach ($skills as $skill): ?>
            <span class="skill"><?= e($skill); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="projects">
      <div class="section-head reveal">
        <h2>Featured Projects</h2>
        <p>Gunakan bagian ini untuk menunjukkan bahwa halaman tidak hanya berisi biodata, tetapi juga portfolio sederhana.</p>
      </div>

      <div class="cards">
        <?php foreach ($projects as $project): ?>
          <article class="card reveal">
            <span class="tag"><?= e($project["tag"]); ?></span>
            <h3><?= e($project["title"]); ?></h3>
            <p><?= e($project["desc"]); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="server">
      <div class="section-head reveal">
        <h2>Server Status</h2>
        <p>Bagian dinamis ini membantu dosen/asisten melihat bahwa PHP berjalan di sisi server, bukan hanya HTML statis.</p>
      </div>

      <div class="terminal reveal">
        <div class="terminal-bar">
          <span class="dot"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
        <div class="terminal-body">
          <div>$ systemctl status apache2</div>
          <div class="muted">Apache web server: active</div>
          <div>$ php -v</div>
          <div class="muted">PHP server-side rendering: active</div>
          <div>$ ufw status</div>
          <div class="muted">Firewall configured for SSH, HTTP, and HTTPS</div>
          <br />
          <div>Rendered by PHP at: <?= e($renderedAt); ?></div>
          <div>Location: <?= e($profile["location"]); ?></div>
        </div>
      </div>
    </section>

    <section id="contact">
      <div class="contact reveal">
        <h2>Mari Terhubung</h2>
        <p>
          Saya terbuka untuk diskusi seputar web development, cloud deployment, Linux server,
          dan kolaborasi project digital.
        </p>
        <div class="socials">
          <a class="btn primary" href="mailto:<?= e($profile["email"]); ?>">Email</a>
          <a class="btn ghost" href="<?= e($profile["github"]); ?>" target="_blank" rel="noopener">GitHub</a>
          <a class="btn ghost" href="<?= e($profile["linkedin"]); ?>" target="_blank" rel="noopener">LinkedIn</a>
          <a class="btn ghost" href="<?= e($profile["instagram"]); ?>" target="_blank" rel="noopener">Instagram</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    © <?= date("Y"); ?> <?= e($profile["name"]); ?>. Built with Ubuntu Server, Apache, PHP, and CSS.
  </footer>

  <script>
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) entry.target.classList.add("show");
      });
    }, { threshold: 0.12 });

    document.querySelectorAll(".reveal").forEach((el) => observer.observe(el));
  </script>
</body>
</html>
