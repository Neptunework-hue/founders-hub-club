<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Founders Hub</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --bg-color: #09121b;
      --text-color: #fff;
      --accent-gold: #9f865f;
      --accent-hover: #b39a6f;
      --gray-light: #c5b79c;
      --border-gold: rgba(159, 134, 95, 0.3);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-color);
      color: var(--text-color);
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* --- Header & Navigation --- */
    header {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: rgba(9, 18, 27, 0.95);
      backdrop-filter: blur(10px);
      padding: 1.2rem 1.5rem;
      border-bottom: 1px solid var(--border-gold);
      display: flex;
      justify-content: center;
    }

    .header-container {
      max-width: 1200px;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 1.7rem;
      font-weight: 700;
      color: var(--accent-gold);
      letter-spacing: 0.5px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 2.5rem;
    }

    nav ul li a {
      color: var(--gray-light);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease, transform 0.2s;
      position: relative;
    }

    nav ul li a:hover {
      color: var(--accent-gold);
      transform: translateY(-1px);
    }

    nav ul li a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 1.5px;
      background: var(--accent-gold);
      transition: width 0.3s ease;
    }

    nav ul li a:hover::after {
      width: 100%;
    }

    .btn-login {
      background: transparent;
      color: var(--accent-gold);
      border: 1px solid var(--accent-gold);
      padding: 0.6rem 1.2rem;
      border-radius: 30px;
      font-weight: 600;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .btn-login:hover {
      background: var(--accent-gold);
      color: #232324;
      transform: scale(1.05);
    }

    /* --- Hero Section --- */
    .hero {
      position: relative;
      min-height: 100vh;
      width: 100%;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem 0;
    }

    .hero-video {
      position: relative;
      width: 100%;
      max-width: 800px;
      height: auto;
      border-radius: 1rem;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      margin-bottom: 2rem;
      z-index: 2;
    }

    .hero-video-error {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #09121b 0%, #1a2a3a 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent-gold);
      font-size: 1.2rem;
      text-align: center;
      padding: 2rem;
    }

    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(9, 18, 27, 0.9), rgba(15, 30, 45, 0.8));
      z-index: 1;
    }

    .hero-content {
      max-width: 800px;
      padding: 2rem;
      z-index: 3;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .hero h1 {
      font-size: 3.8rem;
      font-weight: 700;
      color: var(--accent-gold);
      margin-bottom: 1rem;
      letter-spacing: 1px;
    }

    .hero p {
      font-size: 1.4rem;
      color: var(--gray-light);
      margin-bottom: 2.5rem;
      line-height: 1.6;
    }

    .hero-buttons {
      display: flex;
      justify-content: center;
      gap: 1.5rem;
      flex-wrap: wrap;
    }

    .btn-primary, .btn-secondary {
      padding: 0.9rem 2.2rem;
      font-size: 1.1rem;
      font-weight: 600;
      border-radius: 30px;
      cursor: pointer;
      transition: all 0.3s ease;
      border: none;
      text-decoration: none;
      box-shadow: 0 6px 20px rgba(159, 134, 95, 0.2);
    }

    .btn-primary {
      background-color: var(--accent-gold);
      color: #232324;
    }

    .btn-primary:hover {
      background-color: var(--accent-hover);
      transform: translateY(-4px);
      box-shadow: 0 10px 28px rgba(159, 134, 95, 0.35);
    }

    .btn-secondary {
      background-color: transparent;
      color: var(--accent-gold);
      border: 2px solid var(--accent-gold);
    }

    .btn-secondary:hover {
      background-color: var(--accent-gold);
      color: #232324;
      transform: translateY(-4px);
    }

    /* --- Fade-In Animation --- */
    .fade-in {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 1s ease, transform 1s ease;
    }

    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* --- Features Section --- */
    .features {
      padding: 6rem 1.5rem;
      background: var(--bg-color);
    }

    .section-title {
      text-align: center;
      font-size: 2.6rem;
      font-weight: 700;
      color: var(--accent-gold);
      margin-bottom: 3rem;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(1, 1fr);
      gap: 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }

    .feature-card {
      background: rgba(159, 134, 95, 0.05);
      border: 1px solid var(--border-gold);
      border-radius: 1rem;
      padding: 2rem;
      text-align: center;
      transition: all 0.4s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .feature-card:hover {
      transform: translateY(-10px);
      background: rgba(159, 134, 95, 0.12);
      border-color: var(--accent-gold);
      box-shadow: 0 12px 30px rgba(159, 134, 95, 0.18);
    }

    .feature-icon {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }

    .feature-title {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--accent-gold);
      margin-bottom: 0.8rem;
    }

    .feature-desc {
      color: var(--gray-light);
      line-height: 1.6;
    }

    /* --- About Section --- */
    .about {
      padding: 6rem 1.5rem;
      background: var(--bg-color);
    }

    .about-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      gap: 3rem;
    }

    @media (min-width: 768px) {
      .about-container {
        flex-direction: row;
      }
    }

    .about-left h1 {
      font-size: 2.8rem;
      color: var(--accent-gold);
      margin-bottom: 1rem;
    }

    .about-left p {
      color: var(--gray-light);
      line-height: 1.7;
      margin-bottom: 1.5rem;
    }

    .value-prop {
      background: rgba(159, 134, 95, 0.07);
      border: 1px solid var(--border-gold);
      border-radius: 12px;
      padding: 1.3rem;
      margin-bottom: 1.2rem;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .value-icon {
      font-size: 1.8rem;
    }

    .value-title {
      font-weight: 600;
      color: var(--accent-gold);
      font-size: 1.1rem;
    }

    /* --- Contact Section --- */
    .feedback-section {
      padding: 5rem 1.5rem;
      background: var(--bg-color);
      text-align: center;
    }

    .feedback-form {
      max-width: 520px;
      margin: 0 auto;
      background: rgba(159, 134, 95, 0.05);
      border: 1px solid var(--border-gold);
      border-radius: 1rem;
      padding: 2.5rem;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .feedback-form label {
      display: block;
      text-align: left;
      margin-bottom: 0.5rem;
      color: var(--accent-gold);
      font-weight: 600;
    }

    .feedback-form input,
    .feedback-form select,
    .feedback-form textarea {
      width: 100%;
      padding: 0.8rem 1rem;
      border-radius: 8px;
      border: 1px solid var(--accent-gold);
      background: transparent;
      color: var(--text-color);
      font-family: 'Poppins', sans-serif;
      margin-bottom: 1.2rem;
    }

    .feedback-form input:focus,
    .feedback-form select:focus,
    .feedback-form textarea:focus {
      outline: none;
      border-color: var(--accent-gold);
      box-shadow: 0 0 0 2px rgba(159, 134, 95, 0.2);
    }

    .feedback-form button {
      background: var(--accent-gold);
      color: #232324;
      border: none;
      padding: 0.9rem 2rem;
      border-radius: 30px;
      font-weight: 600;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
      width: 100%;
    }

    .feedback-form button:hover {
      background: var(--accent-hover);
      transform: translateY(-2px);
    }

    .alert-success, .alert-danger {
      padding: 1rem;
      margin-bottom: 1.5rem;
      border-radius: 8px;
      font-weight: 500;
    }

    .alert-success {
      background: rgba(76, 175, 80, 0.2);
      color: #c8e6c9;
      border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .alert-danger {
      background: rgba(244, 67, 54, 0.2);
      color: #ffcdd2;
      border: 1px solid rgba(244, 67, 54, 0.3);
    }

    /* --- Footer --- */
    footer {
      padding: 3rem 1.5rem 2rem;
      background: var(--bg-color);
      border-top: 1px solid var(--border-gold);
      text-align: center;
    }

    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      gap: 2rem;
    }

    @media (min-width: 768px) {
      .footer-container {
        flex-direction: row;
        justify-content: space-between;
        align-items: flex-start;
        text-align: left;
      }
    }

    .footer-logo {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--accent-gold);
    }

    .footer-nav {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
      justify-content: center;
    }

    .footer-nav a {
      color: var(--gray-light);
      text-decoration: none;
      transition: color 0.3s;
    }

    .footer-nav a:hover {
      color: var(--accent-gold);
    }

    .social-link svg {
      width: 28px;
      height: 28px;
      fill: var(--accent-gold);
      transition: fill 0.3s, transform 0.3s;
    }

    .social-link:hover svg {
      fill: var(--accent-hover);
      transform: scale(1.1);
    }

    .copyright {
      margin-top: 2rem;
      color: var(--gray-light);
      font-size: 0.95rem;
    }

    .copyright a {
      color: var(--accent-gold);
      text-decoration: none;
      font-weight: 600;
    }

    .copyright a:hover {
      text-decoration: underline;
    }

    /* --- Mobile Menu --- */
    .menu-toggle {
      display: none;
      flex-direction: column;
      justify-content: space-between;
      width: 30px;
      height: 21px;
      cursor: pointer;
    }

    .menu-toggle span {
      width: 100%;
      height: 3px;
      background: var(--accent-gold);
      border-radius: 3px;
      transition: all 0.3s ease;
    }

    .menu-toggle.active span:nth-child(1) {
      transform: rotate(45deg) translate(6px, 6px);
    }

    .menu-toggle.active span:nth-child(2) {
      opacity: 0;
    }

    .menu-toggle.active span:nth-child(3) {
      transform: rotate(-45deg) translate(6px, -6px);
    }

    /* --- Responsive --- */
    @media (max-width: 768px) {
      .menu-toggle {
        display: flex;
      }

      nav {
        display: none;
      }

      .header-container {
        justify-content: space-between;
      }

      .hero h1 {
        font-size: 2.8rem;
      }

      .hero p {
        font-size: 1.2rem;
      }

      .hero-buttons {
        flex-direction: column;
        align-items: center;
      }

      .btn-primary, .btn-secondary {
        width: 100%;
        max-width: 300px;
      }

      .feature-grid {
        grid-template-columns: repeat(1, 1fr);
      }
    }

    @media (min-width: 768px) and (max-width: 1024px) {
      .feature-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (min-width: 1024px) {
      .feature-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="header-container">
      <div class="logo">Founders Hub</div>
      <nav>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#features">Features</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
      <a href="https://foundershub.us/founders-hub-club/login_er.php" class="btn-login">Login</a>
      <div class="menu-toggle" id="menuToggle">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="home" class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content fade-in">
      <h1>Connect. Invest. Grow.</h1>
      <p>Founders Hub connects visionary entrepreneurs with strategic investors.</p>
      <video class="hero-video" id="heroVideo" autoplay muted loop playsinline>
        <source src="landing_pagevideop.mp4" type="video/mp4">
      </video>
      <div class="hero-buttons">
        <a href="https://foundershub.us/founders-hub-club/signup_step1er.php" class="btn-primary">Join as a Member</a>
        <a href="https://foundershub.us/founders-hub-club/signup_step1in.php" class="btn-secondary">Become an Investor</a>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="features">
    <h2 class="section-title fade-in">Why Founders Hub?</h2>
    <div class="feature-grid">
      <div class="feature-card fade-in">
        <div class="feature-icon">🚀</div>
        <h3 class="feature-title">Launch Your Vision</h3>
        <p class="feature-desc">Transform ideas into thriving businesses with expert guidance and full support.</p>
      </div>
      <div class="feature-card fade-in">
        <div class="feature-icon">💰</div>
        <h3 class="feature-title">Smart Investments</h3>
        <p class="feature-desc">Access pre-vetted startups and make data-driven investment decisions.</p>
      </div>
      <div class="feature-card fade-in">
        <div class="feature-icon">🤝</div>
        <h3 class="feature-title">Perfect Matches</h3>
        <p class="feature-desc">AI-powered matching connects founders and investors based on alignment.</p>
      </div>
      <div class="feature-card fade-in">
        <div class="feature-icon">📈</div>
        <h3 class="feature-title">Growth Acceleration</h3>
        <p class="feature-desc">Mentorship, resources, and networks to scale faster and smarter.</p>
      </div>
      <div class="feature-card fade-in">
        <div class="feature-icon">🔒</div>
        <h3 class="feature-title">Secure Platform</h3>
        <p class="feature-desc">Enterprise-grade security keeps your data and deals safe.</p>
      </div>
      <div class="feature-card fade-in">
        <div class="feature-icon">🌍</div>
        <h3 class="feature-title">Global Network</h3>
        <p class="feature-desc">Join a worldwide community of innovators and investors.</p>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="about">
    <div class="about-container fade-in">
      <div class="about-left">
        <h1>About Founders Hub</h1>
        <p>We're revolutionizing how entrepreneurs and investors connect, creating an ecosystem where innovation meets opportunity.</p>
        <h2>Our Mission</h2>
        <p>To democratize access to funding and mentorship by intelligently connecting visionary entrepreneurs with strategic investors, fostering innovation that shapes the future.</p>
        <h2 style="margin-top:1.5rem;">Our Vision</h2>
        <p>A world where every groundbreaking idea has the chance to flourish with the right support at the right time.</p>
      </div>
      <div class="about-right">
        <div class="value-prop">
          <div class="value-icon">🎯</div>
          <div>
            <div class="value-title">Precision Matching</div>
            <div>Ensures perfect entrepreneur-investor alignment</div>
          </div>
        </div>
        <div class="value-prop">
          <div class="value-icon">🧩</div>
          <div>
            <div class="value-title">Quality First</div>
            <div>Rigorous vetting maintains high standards for all participants</div>
          </div>
        </div>
        <div class="value-prop">
          <div class="value-icon">⚡</div>
          <div>
            <div class="value-title">Speed to Market</div>
            <div>Streamlined processes accelerate funding timelines by 60%</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="feedback-section">
    <h2 class="section-title fade-in">Get in Touch</h2>
    <?php
    $feedbackSuccess = $feedbackError = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['full-name'], $_POST['email'], $_POST['role'], $_POST['topic'], $_POST['message'])) {
        $to = 'usersupport@foundershub.us';
        $subject = 'Feedback from ' . trim($_POST['full-name']) . ' (' . trim($_POST['role']) . ')';
        $body = "Name: " . trim($_POST['full-name']) . "\n" .
                "Email: " . trim($_POST['email']) . "\n" .
                "Role: " . trim($_POST['role']) . "\n" .
                "Topic: " . trim($_POST['topic']) . "\n" .
                "Message:\n" . trim($_POST['message']);
        $headers = 'From: usersupport@foundershub.us' . "\r\n" .
                   'Reply-To: ' . trim($_POST['email']) . "\r\n" .
                   'X-Mailer: PHP/' . phpversion();
        if (mail($to, $subject, $body, $headers)) {
            $feedbackSuccess = 'Your message has been sent! Thank you for your feedback.';
        } else {
            $feedbackError = 'There was an error sending your message. Please try again later.';
        }
    }
    ?>
    <?php if ($feedbackSuccess): ?>
      <div class="alert-success fade-in"><?= htmlspecialchars($feedbackSuccess) ?></div>
    <?php endif; ?>
    <?php if ($feedbackError): ?>
      <div class="alert-danger fade-in"><?= htmlspecialchars($feedbackError) ?></div>
    <?php endif; ?>

    <form class="feedback-form fade-in" action="" method="post">
      <label for="full-name">Full Name</label>
      <input type="text" id="full-name" name="full-name" required>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
      <label for="role">As</label>
      <select id="role" name="role" required>
        <option value="">Select...</option>
        <option value="entrepreneur">Entrepreneur</option>
        <option value="investor">Investor</option>
        <option value="other">Other</option>
      </select>
      <label for="topic">Topic</label>
      <input type="text" id="topic" name="topic" required>
      <label for="message">Message</label>
      <textarea id="message" name="message" rows="5" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <div>
        <div class="footer-logo">Founders Hub</div>
        <p>Connecting visionaries with capital to build the future of innovation.</p>
      </div>
      <div>
        <div class="footer-nav">
          <a href="#home">Home</a>
          <a href="#features">Features</a>
          <a href="#about">About</a>
          <a href="#contact">Contact</a>
        </div>
        <div class="social-link">
          <a href="https://www.instagram.com/foundershub.vip/" target="_blank" rel="noopener noreferrer">
            <svg viewBox="0 0 24 24">
              <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
    <div class="copyright">
      © 2025 Founders Hub. All rights reserved.<br>
      <a href="https://webifysd.com" target="_blank">Created by WebifySD</a>
    </div>
  </footer>

  <script>
    // Mobile Menu Toggle
    const menuToggle = document.getElementById('menuToggle');
    const nav = document.querySelector('nav ul');
    menuToggle.addEventListener('click', () => {
      menuToggle.classList.toggle('active');
    });

    // Video Error Handling
    const heroVideo = document.getElementById('heroVideo');
    heroVideo.addEventListener('error', function() {
      const heroSection = document.querySelector('.hero');
      heroSection.innerHTML = `
        <div class="hero-video-error">
          Video could not be loaded. Please check that "landing_pagevideop.mp4" is in the correct folder and properly named.
          <br><br>
          In the meantime, enjoy our premium platform connecting entrepreneurs with investors.
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content fade-in">
          <h1>Connect. Invest. Grow.</h1>
          <p>Founders Hub connects visionary entrepreneurs with strategic investors.</p>
          <div class="hero-buttons">
            <a href="https://foundershub.us/founders-hub-club/signup_step1er.php" class="btn-primary">Join as a Member</a>
            <a href="https://foundershub.us/founders-hub-club/signup_step1in.php" class="btn-secondary">Become an Investor</a>
          </div>
        </div>
      `;
    });

    // Scroll Animation (Intersection Observer)
    const fadeElements = document.querySelectorAll('.fade-in');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.1 });

    fadeElements.forEach(el => observer.observe(el));

    // Smooth Scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });
  </script>
</body>
</html>
