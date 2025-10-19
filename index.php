<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ZeroDay Charity</title>
  <link href="https://fonts.googleapis.com/css?family=Montserrat:700,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --bg-color: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      --text-color: #2c3e50;
      --header-bg: linear-gradient(45deg, #ff6a00, #ee0979);
      --card-bg: rgba(255, 255, 255, 0.95);
      --accent-color: #667eea;
      --secondary-accent: #764ba2;
      --highlight: #f093fb;
      --shadow: rgba(0,0,0,0.1);
      --card-shadow: rgba(102, 126, 234, 0.15);
      --modal-bg: rgba(44, 62, 80, 0.9);
      --footer-bg: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
      --footer-text: #ecf0f1;
      --footer-link: #bdc3c7;
      --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --gradient-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    body.dark-theme {
      --bg-color: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
      --text-color: #ecf0f1;
      --header-bg: linear-gradient(45deg, #00d4ff, #11998e);
      --card-bg: rgba(44, 62, 80, 0.95);
      --accent-color: #00d4ff;
      --secondary-accent: #11998e;
      --highlight: #e91e63;
      --shadow: rgba(0,0,0,0.4);
      --card-shadow: rgba(0, 212, 255, 0.2);
      --modal-bg: rgba(0,0,0,0.95);
      --footer-bg: linear-gradient(135deg, #1a1a1a 0%, #2c3e50 100%);
      --footer-text: #bdc3c7;
      --footer-link: #95a5a6;
      --gradient-primary: linear-gradient(135deg, #2d1b69 0%, #11998e 100%);
      --gradient-secondary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --gradient-accent: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    body {
      margin: 0;
      font-family: 'Montserrat', Arial, sans-serif;
      background: var(--bg-color);
      color: var(--text-color);
      transition: background 0.3s ease, color 0.3s ease;
      line-height: 1.6;
      font-weight: 400;
    }
    header {
      background: var(--header-bg);
      color: #fff;
      padding: 0;
      box-shadow: 0 2px 8px var(--shadow);
      transition: background 0.3s ease;
    }
    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.2rem 5vw;
      max-width: 1200px;
      margin: 0 auto;
    }
    .navbar .logo {
      font-size: 2rem;
      font-weight: 700;
      letter-spacing: 2px;
      display: flex;
      align-items: center;
    }
    .navbar .logo i {
      margin-right: 10px;
      color: #fff;
    }
    .navbar nav a {
      color: #fff;
      text-decoration: none;
      margin: 0 1.2rem;
      font-weight: 500;
      transition: color 0.2s;
    }
    .navbar nav a:hover {
      color: #ffe082;
    }
    .navbar .donate-btn {
      background: #fff;
      color: #ee0979;
      border: none;
      padding: 0.7em 1.7em;
      border-radius: 30px;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
      margin-left: 1.5rem;
    }
    .navbar .donate-btn:hover {
      background: #ffe082;
      color: #ff6a00;
    }
    .theme-switcher {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: linear-gradient(45deg, #ff6a00, #ee0979);
      border: none;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(255,106,0,0.3);
      color: #fff;
      font-size: 1.3rem;
      z-index: 1000;
    }
    .theme-switcher:hover {
      transform: scale(1.1) rotate(10deg);
      box-shadow: 0 6px 25px rgba(255,106,0,0.5);
      background: linear-gradient(45deg, #ee0979, #ff6a00);
    }
    body.dark-theme .theme-switcher {
      background: linear-gradient(45deg, #00d4ff, #11998e);
      box-shadow: 0 4px 15px rgba(0,212,255,0.3);
    }
    body.dark-theme .theme-switcher:hover {
      box-shadow: 0 6px 25px rgba(0,212,255,0.5);
      background: linear-gradient(45deg, #11998e, #00d4ff);
    }
    .theme-switcher i {
      transition: transform 0.3s ease;
    }
    .theme-switcher:hover i {
      transform: scale(1.2);
    }
    .hero {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      padding: 4vw 5vw 2vw 5vw;
      background: url('https://www.lifeberrys.com/img/article/helping-needy1-1604576564-lb.jpg') center/cover no-repeat;
      min-height: 60vh;
      color: #fff;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(149, 131, 140, 0.276);
      z-index: 1;
    }
    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 600px;
    }
    .hero h1 {
      font-size: 2.8rem;
      margin-bottom: 1rem;
      font-weight: 700;
      line-height: 1.1;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    .hero p {
      font-size: 1.2rem;
      margin-bottom: 2rem;
      color: #000000;
    }
    .hero .cta-btn {
      background: #ffe082;
      color: #ee0979;
      border: none;
      padding: 1em 2.5em;
      border-radius: 30px;
      font-weight: 700;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
      box-shadow: 0 2px 8px rgba(0,0,0,0.09);
    }
    .hero .cta-btn:hover {
      background: #fff;
      color: #ff6a00;
    }
    .stats {
      display: flex;
      justify-content: center;
      gap: 3vw;
      margin-top: 3vw;
      z-index: 2;
      position: relative;
    }
    .stat {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 2px 12px rgba(238,9,121,0.08);
      padding: 2rem 2.5rem;
      text-align: center;
      min-width: 150px;
    }
    .stat .number {
      font-size: 2.2rem;
      font-weight: 700;
      color: #ee0979;
      margin-bottom: 0.3rem;
    }
    .stat .label {
      font-size: 1.1rem;
      color: #222;
    }
    section {
      max-width: 1200px;
      margin: 4vw auto;
      padding: 0 5vw;
    }
    .section-title {
      font-size: 2rem;
      font-weight: 700;
      color: #ee0979;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    .causes {
      display: flex;
      flex-wrap: wrap;
      gap: 2vw;
      justify-content: center;
    }
    .cause-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 2px 12px rgba(255,106,0,0.08);
      width: 320px;
      margin-bottom: 2vw;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s;
    }
    .cause-card:hover {
      transform: translateY(-8px) scale(1.03);
    }
    .cause-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .cause-card .cause-content {
      padding: 1.2rem 1.5rem 1.5rem 1.5rem;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .cause-card h3 {
      font-size: 1.2rem;
      color: #ff6a00;
      margin-bottom: 0.7rem;
      font-weight: 700;
    }
    .cause-card p {
      font-size: 1rem;
      color: #444;
      margin-bottom: 1.2rem;
    }
    .progress-bar-bg {
      background: #f7f8fa;
      border-radius: 10px;
      height: 12px;
      margin-bottom: 0.7rem;
      overflow: hidden;
    }
    .progress-bar {
      background: linear-gradient(90deg, #ff6a00 0%, #ee0979 100%);
      height: 100%;
      width: 0;
      border-radius: 10px;
      transition: width 1s;
    }
    .cause-meta {
      display: flex;
      justify-content: space-between;
      font-size: 0.95rem;
      color: #888;
      margin-bottom: 1rem;
    }
    .about {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 3vw;
      margin-top: 3vw;
      margin-bottom: 3vw;
    }
    .about-img {
      flex: 1 1 300px;
      min-width: 250px;
      max-width: 400px;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 2px 12px rgba(255,106,0,0.08);
    }
    .about-img img {
      width: 100%;
      display: block;
    }
    .about-content {
      flex: 2 1 350px;
      min-width: 250px;
    }
    .about-content h2 {
      color: #ff6a00;
      font-size: 1.6rem;
      margin-bottom: 1rem;
      font-weight: 700;
    }
    .about-content p {
      font-size: 1.1rem;
      color: #444;
      margin-bottom: 1.2rem;
    }
    .about-content .about-btn {
      background: #ee0979;
      color: #fff;
      border: none;
      padding: 0.7em 1.5em;
      border-radius: 30px;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.2s;
    }
    .about-content .about-btn:hover {
      background: #ff6a00;
    }
    .newsletter {
      background: linear-gradient(90deg, #ff6a00 0%, #ee0979 100%);
      color: #fff;
      border-radius: 18px;
      padding: 2.5rem 2rem;
      text-align: center;
      margin: 4vw 0;
      box-shadow: 0 2px 12px rgba(238,9,121,0.08);
    }
    .newsletter h2 {
      font-size: 1.5rem;
      margin-bottom: 1rem;
      font-weight: 700;
    }
    .newsletter form {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 1rem;
      margin-top: 1rem;
      flex-wrap: wrap;
    }
    .newsletter input[type="email"] {
      padding: 0.7em 1.2em;
      border-radius: 30px;
      border: none;
      font-size: 1rem;
      outline: none;
      min-width: 220px;
    }
    .newsletter button {
      background: #fff;
      color: #ee0979;
      border: none;
      padding: 0.7em 1.5em;
      border-radius: 30px;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }
    .newsletter button:hover {
      background: #ffe082;
      color: #ff6a00;
    }
    footer {
      background: #222;
      color: #fff;
      padding: 4rem 0 2rem 0;
      text-align: center;
      font-size: 1.2rem;
    }
    .footer-social {
      margin-bottom: 1.2rem;
    }
    .footer-social a {
      color: #fff;
      margin: 0 0.7rem;
      font-size: 1.3rem;
      transition: color 0.2s;
    }
    .footer-social a:hover {
      color: #ffe082;
    }
    .footer-links {
      margin-bottom: 1.2rem;
    }
    .footer-links a {
      color: #fff;
      margin: 0 1rem;
      text-decoration: none;
      font-size: 1rem;
      transition: color 0.2s;
    }
    .footer-links a:hover {
      color: #ff6a00;
    }
    .copyright {
      color: #aaa;
      font-size: 0.95rem;
    }
    @media (max-width: 900px) {
      .hero {
        flex-direction: column;
        text-align: center;
        padding: 7vw 5vw 3vw 5vw;
      }
      .stats {
        flex-direction: column;
        gap: 1.5vw;
      }
      .about {
        flex-direction: column;
        gap: 2vw;
      }
      .causes {
        flex-direction: column;
        align-items: center;
      }
    }
    .sentence-bg-wrapper {
      position: relative;
      display: inline-block;
      margin-bottom: 2rem;
      min-width: 350px;
      min-height: 60px;
    }
    .shape {
      position: absolute;
      opacity: 0.15;
    }
    .shape-circle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: #ff6a00;
      top: -10%;
      left: -10%;
    }
    .shape-square {
      width: 40px;
      height: 40px;
      background: #ee0979;
      top: 10%;
      right: -10%;
    }
    .shape-triangle {
      width: 0;
      height: 0;
      border-left: 20px solid transparent;
      border-right: 20px solid transparent;
      border-bottom: 30px solid #ff6a00;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(45deg);
    }
    .shape-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #ee0979;
    }
    .shape-dot:nth-child(5) {
      left: 80%;
      top: 70%;
    }
    .shape-dot:nth-child(6) {
      left: 10%;
      top: 80%;
    }
    .sentence-overlay {
      position: relative;
      z-index: 2;
      font-size: 1rem;
      line-height: 1.4;
    }
    .sentence-bg-wrapper .shape {
      position: absolute;
      opacity: 0.18;
      z-index: 1;
      pointer-events: none;
    }
    .sentence-bg-wrapper .shape-circle {
      width: 60px;
      height: 60px;
      background: #ffe082;
      border-radius: 50%;
      left: -30px;
      top: -18px;
    }
    .sentence-bg-wrapper .shape-square {
      width: 40px;
      height: 40px;
      background: #ee0979;
      border-radius: 12px;
      left: 60%;
      top: -20px;
    }
    .sentence-bg-wrapper .shape-triangle {
      width: 0;
      height: 0;
      border-left: 28px solid transparent;
      border-right: 28px solid transparent;
      border-bottom: 48px solid #ff6a00;
      left: 80%;
      top: 30px;
    }
    .sentence-bg-wrapper .shape-dot {
      width: 16px;
      height: 16px;
      background: #ff6a00;
      border-radius: 50%;
      left: 20%;
      top: 80%;
    }
    .sentence-overlay {
      position: relative;
      z-index: 2;
      background: #fffbe9;
      color: #ee0979;
      font-weight: 600;
      border-radius: 18px;
      padding: 0.7em 1.2em;
      font-size: 1.15rem;
      box-shadow: 0 2px 8px rgba(255,106,0,0.08);
      margin: 0;
      display: inline-block;
    }
    /* Pulse animation for modern effect */
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }

    /* Add to your <style> section in index.html */
    .attract-text {
      background: linear-gradient(45deg, #ffe082, #ff6a00, #ee0979);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      font-weight: 700;
      font-size: 1.25rem;
      border-radius: 22px;
      padding: 1em 1.7em;
      box-shadow: 0 4px 18px rgba(255,106,0,0.13), 0 0 20px rgba(255,106,0,0.2);
      letter-spacing: 0.02em;
      text-align: center;
      margin: 0;
      display: inline-block;
      border: 2px solid #ee0979;
      position: relative;
      transition: all 0.3s ease;
      animation: pulse 2s infinite;
    }
    .attract-text:hover {
      box-shadow: 0 8px 32px rgba(255,106,0,0.18), 0 0 30px rgba(238,9,121,0.3);
      background: linear-gradient(45deg, #ee0979, #ff6a00, #ffe082);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      transform: scale(1.02);
    }
  </style>
</head>
<body>
  <header>
    <div class="navbar">
      <div class="logo"><i class="fa-solid fa-hand-holding-heart"></i>ZeroDay</div>
      <nav>
        <a href="#">Home</a>
        <a href="#causes">Causes</a>
        <a href="about.html">About</a>
        <a href="#newsletter">Newsletter</a>
        <a href="#contact">Contact</a>
      </nav>
      <div>
        <button class="theme-switcher" id="themeSwitcher" title="Toggle Theme">
          <i class="fa fa-moon"></i>
        </button>
        <button class="donate-btn" onclick="document.getElementById('donateModal').style.display='block'">Donate</button>
        <button class="donate-btn" style="background:#222;color:#ffe082;margin-left:10px;" onclick="window.location.href='login.php'">
          <i class="fa fa-user-shield"></i> Admin
        </button>
      </div>
    </div>
  </header>

  <section class="hero">
    <div class="hero-content">
      <h1>Together We Can Make a Difference</h1>
      <p class="attract-text" style="margin-left:8px;">
        <i class="fa-solid fa-sparkles" style="color:#ff6a00;margin-right:8px;"></i>
        Join ZeroDay in supporting children, families, and communities in need. Your donation brings hope, education, and a brighter future.
        <i class="fa-solid fa-heart" style="color:#ee0979;margin-left:8px;"></i>
      </p>
      <a href="donation.html" class="cta-btn" style="text-decoration:none;display:inline-block;">Donate Now</a>
    </div>
    <div class="stats">
      <div class="stat">
        <div class="number" id="stat1">0</div>
        <div class="label">Children Helped</div>
      </div>
      <div class="stat">
        <div class="number" id="stat2">0</div>
        <div class="label">Meals Served</div>
      </div>
      <div class="stat">
        <div class="number" id="stat3">0</div>
        <div class="label">Volunteers</div>
      </div>
    </div>
  </section>

  <section id="causes">
    <div class="section-title">Our Causes</div>
    <div class="causes">
      <div class="cause-card">
        <img src="https://th.bing.com/th/id/OIP.XSghK5XB6ZceQ1MYpptzSAHaE8?rs=1&pid=ImgDetMain" alt="Education for All">
        <div class="cause-content">
          <h3>Education for All</h3>
          <div class="cause-meta">
            <span>Raised: $12,500</span>
            <span>Goal: $20,000</span>
          </div>
          <div class="progress-bar-bg">
            <div class="progress-bar" style="width: 62.5%"></div>
          </div>
          <p>Help us provide books, uniforms, and scholarships to underprivileged children so they can build a better future.</p>
          <a href="donation.html" class="donate-btn" style="text-decoration:none;display:inline-block;">Donate</a>
        </div>
      </div>
      <div class="cause-card">
        <img src="https://www.wvi.org/sites/default/files/2022-03/D200-0913-105.jpg" alt="Clean Water Initiative">
        <div class="cause-content">
          <h3>Clean Water Initiative</h3>
          <div class="cause-meta">
            <span>Raised: $8,200</span>
            <span>Goal: $15,000</span>
          </div>
          <div class="progress-bar-bg">
            <div class="progress-bar" style="width: 54.7%"></div>
          </div>
          <p>Support our mission to build wells and provide clean, safe drinking water to remote villages.</p>
          <a href="donation.html" class="donate-btn" style="text-decoration:none;display:inline-block;">Donate</a>
        </div>
      </div>
      <div class="cause-card">
        <img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d?auto=format&fit=crop&w=600&q=80" alt="Feeding the Hungry">
        <div class="cause-content">
          <h3>Feeding the Hungry</h3>
          <div class="cause-meta">
            <span>Raised: $5,600</span>
            <span>Goal: $10,000</span>
          </div>
          <div class="progress-bar-bg">
            <div class="progress-bar" style="width: 56%"></div>
          </div>
          <p>Every $1 provides 3 meals. Join us in our fight against hunger and malnutrition in vulnerable communities.</p>
          <a href="donation.html" class="donate-btn" style="text-decoration:none;display:inline-block;">Donate</a>
        </div>
      </div>
    </div>
  </section>

  <section id="about" class="about">
    <div class="about-img">
      <img src="https://images.unsplash.com/photo-1468421870903-4df1664ac249?auto=format&fit=crop&w=600&q=80" alt="About ZeroDay">
    </div>
    <div class="about-content">
      <h2>About ZeroDay</h2>
      <p>ZeroDay is a non-profit organization dedicated to empowering communities through education, nutrition, and clean water. Since 2015, we've impacted thousands of lives with the help of generous donors and passionate volunteers.</p>
      <p>We believe every child deserves a chance to thrive. Join us in bridging hope and opportunity for those who need it most.</p>
      <button class="about-btn" onclick="window.location='#causes'">See Our Work</button>
    </div>
  </section>

  <section id="newsletter" class="newsletter">
    <h2>Subscribe to Our Newsletter</h2>
    <p>Get inspiring stories and updates delivered to your inbox.</p>
    <form id="newsletterForm" method="POST" action="subscribe.php" novalidate>
      <a href="subrekform.html" class="newsletter-btn" style="text-decoration:none;display:inline-block;">
        <button type="button" style="margin-left:8px;background:#fff;color:#ee0979;border:none;padding:0.4em 1em;border-radius:20px;font-weight:600;cursor:pointer;">SUBSCRIBE</button>
      </a>

    </form>
  </section>

  <footer>
    <div class="footer-social">
      <a href="#"><i class="fab fa-facebook-f" aria-label="Facebook"></i></a>
      <a href="#"><i class="fab fa-twitter" aria-label="Twitter"></i></a>
      <a href="#"><i class="fab fa-instagram" aria-label="Instagram"></i></a>
      <a href="#"><i class="fab fa-youtube" aria-label="YouTube"></i></a>
    </div>
    <div class="footer-links">
      <a href="#">Home</a>
      <a href="#causes">Causes</a>
      <a href="#about">About</a>
      <a href="#newsletter">Newsletter</a>
      <a href="#contact">Contact</a>
    </div>
    <div class="copyright">
      &copy; 2025 ZeroDay Charity. All rights reserved.
    </div>
  </footer>

  <!-- Donate Modal -->
  <div id="donateModal" style="display:none;position:fixed;z-index:9999;left:0;top:0;width:100vw;height:100vh;background:rgba(34,34,34,0.85);">
    <div style="background:#fff;max-width:400px;margin:7vh auto 0 auto;padding:2rem 2rem 1.5rem 2rem;border-radius:18px;position:relative;box-shadow:0 2px 16px rgba(238,9,121,0.15);">
      <button onclick="document.getElementById('donateModal').style.display='none'" style="position:absolute;top:1rem;right:1rem;background:none;border:none;font-size:1.3rem;color:#ee0979;cursor:pointer;"><i class="fa fa-times"></i></button>
      <h2 style="color:#ee0979;margin-bottom:1rem;">Donate Now</h2>
      <form id="donateForm">
        <label for="donateName" style="display:block;margin-bottom:0.3rem;font-weight:600;">Name</label>
        <input type="text" id="donateName" name="fname" placeholder="Your Name" required style="width:100%;padding:0.7em 1em;margin-bottom:1rem;border-radius:30px;border:1px solid #eee;font-size:1rem;">
        <label for="donateEmail" style="display:block;margin-bottom:0.3rem;font-weight:600;">Email</label>
        <input type="email" id="donateEmail" name="email" placeholder="Your Email" required style="width:100%;padding:0.7em 1em;margin-bottom:1rem;border-radius:30px;border:1px solid #eee;font-size:1rem;">
        <label for="donateGender" style="display:block;margin-bottom:0.3rem;font-weight:600;">Gender</label>
        <select id="donateGender" name="gender" required style="width:100%;padding:0.7em 1em;margin-bottom:1rem;border-radius:30px;border:1px solid #eee;font-size:1rem;">
          <option value="" disabled selected>Select Gender</option>
          <option value="female">Female</option>
          <option value="male">Male</option>
          <option value="other">Other</option>
          <option value="prefer_not_say">Prefer not to say</option>
        </select>
        <label for="donateAmount" style="display:block;margin-bottom:0.3rem;font-weight:600;">Amount (USD)</label>
        <input type="number" id="donateAmount" name="amount" placeholder="Amount (USD)" min="1" required style="width:100%;padding:0.7em 1em;margin-bottom:1rem;border-radius:30px;border:1px solid #eee;font-size:1rem;">
        <button type="submit" style="width:100%;background:#ee0979;color:#fff;border:none;padding:0.8em 0;border-radius:30px;font-weight:700;font-size:1.1rem;cursor:pointer;">Donate</button>
      </form>
    </div>
  </div>

  <div class="sentence-bg-wrapper">
    <!-- Overlay shapes for visual effect -->
    <span class="shape shape-circle"></span>
    <span class="shape shape-square"></span>
    <span class="shape shape-triangle"></span>
    <span class="shape shape-dot"></span>
    <span class="shape shape-dot" style="left: 80%; top: 70%;"></span>
    <span class="shape shape-dot" style="left: 10%; top: 80%;"></span>
    <!-- Attractively styled sentence -->
    <p class="sentence-overlay attract-text">
      <i class="fa-solid fa-sparkles" style="color:#ff6a00;margin-right:8px;"></i>
      <span>Join ZeroDay in supporting children, families, and communities in need.<br>
      <span style="color:#ee0979;">Your donation brings hope, education, and a brighter future.</span>
      </span>
      <i class="fa-solid fa-heart" style="color:#ee0979;margin-left:8px;"></i>
    </p>
  </div>

  <script>
    // Animated stats
    function animateValue(id, start, end, duration) {
      let obj = document.getElementById(id);
      let range = end - start;
      let minTimer = 30;
      let stepTime = Math.abs(Math.floor(duration / range));
      stepTime = Math.max(stepTime, minTimer);
      let startTime = new Date().getTime();
      let endTime = startTime + duration;
      function run() {
        let now = new Date().getTime();
        let remaining = Math.max((endTime - now) / duration, 0);
        let value = Math.round(end - (remaining * range));
        obj.textContent = value.toLocaleString();
        if (value == end) return;
        requestAnimationFrame(run);
      }
      run();
    }
    window.addEventListener('DOMContentLoaded', function() {
      animateValue("stat1", 0, 3200, 1200);
      animateValue("stat2", 0, 15000, 1200);
      animateValue("stat3", 0, 480, 1200);

      // Animate progress bars
      document.querySelectorAll('.progress-bar').forEach(function(bar) {
        let width = bar.style.width;
        bar.style.width = '0';
        setTimeout(function() {
          bar.style.width = width;
        }, 300);
      });

      // Newsletter form
      document.getElementById('newsletterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let email = document.getElementById('newsletterEmail').value.trim();
        if(email) {
          alert('Thank you for subscribing, ' + email + "!");
          this.reset();
        }
      });

      // Donate form
      document.getElementById('donateForm').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Thank you for your generous donation!');
        document.getElementById('donateModal').style.display = 'none';
        this.reset();
      });

      // Close modal on outside click
      window.onclick = function(event) {
        let modal = document.getElementById('donateModal');
        if(event.target == modal) {
          modal.style.display = "none";
        }
      }

      // Theme toggle functionality
      const themeSwitcher = document.getElementById('themeSwitcher');
      const body = document.body;
      const themeIcon = themeSwitcher.querySelector('i');

      // Check for saved theme preference or default to light mode
      const currentTheme = localStorage.getItem('theme') || 'light';
      if (currentTheme === 'dark') {
        body.classList.add('dark-theme');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
      }

      themeSwitcher.addEventListener('click', function() {
        body.classList.toggle('dark-theme');
        const isDark = body.classList.contains('dark-theme');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');

        // Toggle icon
        if (isDark) {
          themeIcon.classList.remove('fa-moon');
          themeIcon.classList.add('fa-sun');
        } else {
          themeIcon.classList.remove('fa-sun');
          themeIcon.classList.add('fa-moon');
        }
      });
    });
  </script>
</body>
</html>

