<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'entrepreneur') {
    header('Location: ../login_er.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT name FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$userName = $stmt->fetchColumn();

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
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Founders Hub</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-color: #09121b;
      --text-color: #fff;
      --accent-gold: #9f865f;
      --accent-gold-dark: #7a6b4a;
      --accent-hover: #b19a7a;
      --gray-light: #9f865f;
      --gray-dark: #09121b;
    }
    html { scroll-behavior: smooth; }
    body { 
      font-family: 'Poppins', Arial, sans-serif; 
      margin: 0; 
      background-color: var(--bg-color); 
      color: var(--text-color); 
      overflow-x: hidden; 
    }
    /* Header Styles */
    header {
      position: sticky;
      top: 0;
      z-index: 1000;
      background-color: var(--bg-color);
      padding: 1.5rem;
      border-bottom: 1px solid var(--accent-gold);
    }
    header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(to right, var(--accent-gold), var(--accent-hover), transparent);
    }
    .container {
      max-width: 1200px;
      margin: auto;
      padding: 0 1rem;
    }
    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      color: var(--accent-gold);
    }
    nav ul {
      list-style: none;
      display: flex;
      gap: 2rem;
    }
    nav ul li a {
      color: var(--gray-light);
      text-decoration: none;
      transition: color 0.3s ease;
    }
    nav ul li a:hover {
      color: var(--accent-gold);
    }
    /* Mobile Menu Styles */
    .menu-toggle {
      display: none;
      flex-direction: column;
      justify-content: space-around;
      width: 30px;
      height: 30px;
      background: transparent;
      border: none;
      cursor: pointer;
      padding: 0;
      z-index: 1001;
    }
    .menu-toggle span {
      width: 100%;
      height: 3px;
      background: var(--accent-gold);
      border-radius: 10px;
      transition: all 0.3s linear;
      position: relative;
      transform-origin: center;
    }
    .sidebar {
      position: fixed;
      top: 0;
      right: -300px;
      width: 280px;
      height: 100vh;
      background-color: var(--bg-color);
      border-left: 1px solid var(--accent-gold);
      z-index: 1000;
      transition: right 0.3s ease;
      padding: 2rem 1rem;
      display: flex;
      flex-direction: column;
    }
    .sidebar.active {
      right: 0;
    }
    .sidebar-nav {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
      margin-top: 2rem;
    }
    .sidebar-nav a {
      color: var(--gray-light);
      text-decoration: none;
      font-size: 1.2rem;
      padding: 0.5rem 0;
      transition: color 0.3s ease;
    }
    .sidebar-nav a:hover {
      color: var(--accent-gold);
    }
    .sidebar-user {
      margin-top: auto;
      padding: 1rem 0;
      border-top: 1px solid rgba(191, 164, 111, 0.3);
    }
    .sidebar-user span {
      color: var(--accent-gold);
      font-weight: 600;
      display: block;
      margin-bottom: 0.5rem;
    }
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.7);
      z-index: 999;
      display: none;
    }
    .overlay.active {
      display: block;
    }
    /* Main Content Styles */
    section.hero { 
      padding: 6rem 1rem; 
      text-align: center; 
      background: radial-gradient(circle at center, rgba(159,134,95,0.05), var(--bg-color)); 
      position: relative; 
    }
    .hero h2 { 
      font-size: 3rem; 
      font-weight: bold; 
      margin-bottom: 1rem; 
      color: var(--accent-gold); 
    }
    .hero p { 
      font-size: 1.2rem; 
      color: var(--gray-light); 
      margin-bottom: 2rem; 
    }
    .hero-buttons { 
      display: flex; 
      justify-content: center; 
      gap: 1rem; 
      flex-wrap: wrap;
    }
    .btn-primary, .btn-secondary { 
      padding: 0.8rem 2rem; 
      font-size: 1rem; 
      font-weight: bold; 
      border-radius: 0.5rem; 
      cursor: pointer; 
      transition: all 0.3s ease; 
      box-shadow: 0 4px 10px rgba(191,164,111,0.2); 
    }
    .btn-primary { 
      background-color: var(--accent-gold); 
      color: #09121b; 
      border: none; 
    }
    .btn-primary:hover { 
      background-color: var(--accent-hover); 
      transform: translateY(-3px); 
    }
    .btn-secondary { 
      background-color: transparent; 
      color: var(--accent-gold); 
      border: 2px solid var(--accent-gold); 
    }
    .btn-secondary:hover { 
      background-color: var(--accent-gold); 
      color: #09121b; 
      transform: translateY(-3px); 
    }
    .features { 
      padding: 4rem 1rem; 
      background: var(--bg-color); 
    }
    .features h2 { 
      text-align: center; 
      font-size: 2.5rem; 
      margin-bottom: 2rem; 
      color: var(--accent-gold); 
    }
    .feature-grid { 
      display: grid; 
      grid-template-columns: 1fr; 
      gap: 2rem; 
    }
    .feature-card { 
      background-color: var(--bg-color); 
      padding: 2rem; 
      border-radius: 1rem; 
      border: 1.5px solid var(--accent-gold); 
      transition: transform 0.3s ease, border-color 0.3s ease, background 0.3s; 
    }
    .feature-card:hover { 
      transform: scale(1.05); 
      border-color: var(--accent-hover); 
      background: var(--accent-gold-dark); 
      color: #fff; 
    }
    .feature-icon { 
      margin-bottom: 1rem; 
    }
    .feature-icon svg { 
      fill: var(--accent-gold); 
      width: 40px; 
      height: 40px; 
    }
    .feature-title { 
      font-size: 1.5rem; 
      margin-bottom: 0.5rem; 
      color: var(--accent-gold); 
    }
    .feature-desc { 
      color: var(--gray-light); 
    }
    .about { 
      padding: 4rem 1rem; 
      background: var(--bg-color); 
    }
    .about-grid { 
      display: flex; 
      flex-direction: column; 
      gap: 2rem; 
    }
    .about-left, .about-right { 
      flex: 1; 
    }
    .footer { 
      position: relative; 
      padding: 2rem 1rem; 
      background: var(--bg-color); 
      border-top: 1px solid var(--gray-dark); 
    }
    .footer::before { 
      content: ''; 
      position: absolute; 
      top: 0; 
      left: 0; 
      width: 100%; 
      height: 4px; 
      background: linear-gradient(to right, var(--accent-gold), var(--accent-hover), transparent); 
    }
    .footer-content { 
      display: flex; 
      flex-direction: column; 
      gap: 2rem; 
    }
    .footer-logo { 
      font-size: 1.5rem; 
      font-weight: bold; 
      color: var(--accent-gold); 
    }
    .footer-nav { 
      display: flex; 
      flex-wrap: wrap; 
      gap: 1rem; 
    }
    .footer-nav a { 
      color: var(--gray-light); 
      text-decoration: none; 
      transition: color 0.3s ease, text-decoration 0.3s; 
    }
    .footer-nav a:hover { 
      color: var(--accent-gold); 
      text-decoration: underline; 
    }
    .social-link { 
      display: inline-block; 
      margin-top: 1rem; 
    }
    .social-link svg { 
      width: 24px; 
      height: 24px; 
      fill: var(--accent-gold); 
      transition: fill 0.3s ease; 
    }
    .social-link:hover svg { 
      fill: var(--accent-hover); 
    }
    .copyright { 
      margin-top: 1rem; 
      text-align: center; 
      color: #fff; 
    }
    .partners-logos { 
      display: flex; 
      justify-content: center; 
      gap: 2rem; 
      font-size: 2.5rem; 
      margin: 2rem 0; 
    }
    .fade-in { 
      opacity: 0; 
      transform: translateY(40px); 
      transition: opacity 0.8s, transform 0.8s; 
    }
    .fade-in.visible { 
      opacity: 1; 
      transform: none; 
    }
    .btn-primary, .btn-secondary { 
      transition: box-shadow 0.3s, transform 0.2s; 
    }
    .btn-primary:active, .btn-secondary:active { 
      transform: scale(0.97); 
      box-shadow: 0 2px 8px rgba(159,134,95,0.15); 
    }
    /* Feedback Form Styles */
    .feedback-section { 
      background: var(--bg-color); 
      padding: 3rem 1rem 2rem 1rem; 
      display: flex; 
      flex-direction: column; 
      align-items: center; 
    }
    .feedback-section h2 { 
      color: var(--accent-gold); 
      margin-bottom: 1.5rem; 
      font-size: 2rem; 
      text-align: center; 
    }
    .feedback-form { 
      background: var(--gray-dark); 
      border-radius: 1rem; 
      padding: 2rem; 
      max-width: 500px; 
      width: 100%; 
      box-shadow: 0 2px 16px rgba(0,0,0,0.07); 
      display: flex; 
      flex-direction: column; 
      gap: 1.2rem; 
    }
    .feedback-form label { 
      color: var(--accent-gold); 
      font-weight: 600; 
      margin-bottom: 0.3rem; 
    }
    .feedback-form input, .feedback-form select, .feedback-form textarea { 
      padding: 0.7rem 1rem; 
      border-radius: 0.5rem; 
      border: 1px solid var(--accent-gold); 
      background: var(--bg-color); 
      color: var(--text-color); 
      font-size: 1rem; 
      resize: vertical; 
      transition: border 0.2s; 
    }
    .feedback-form input:focus, .feedback-form select:focus, .feedback-form textarea:focus { 
      border: 1.5px solid var(--accent-gold); 
      outline: none; 
    }
    .feedback-form button { 
      background: var(--accent-gold); 
      color: #09121b; 
      border: none; 
      border-radius: 0.5rem; 
      padding: 0.8rem 1.5rem; 
      font-size: 1.1rem; 
      font-weight: 700; 
      cursor: pointer; 
      transition: background 0.2s; 
      margin-top: 0.5rem; 
    }
    .feedback-form button:hover { 
      background: var(--accent-hover); 
    }
    /* Responsive Styles */
    @media (min-width: 769px) {
      .about-grid { 
        flex-direction: row; 
      }
      .feature-grid { 
        grid-template-columns: repeat(2, 1fr); 
      }
      .footer-content { 
        flex-direction: row; 
        justify-content: space-between; 
        align-items: flex-start; 
      }
    }
    @media (min-width: 1024px) { 
      .feature-grid { 
        grid-template-columns: repeat(3, 1fr); 
      }
    }
    @media (max-width: 768px) {
      .menu-toggle {
        display: flex;
      }
      nav {
        display: none;
      }
      .mobile-user-row {
        display: none;
      }
      .container { 
        padding: 0 0.5rem; 
      }
      .header-content { 
        flex-direction: row; 
        align-items: center; 
        justify-content: space-between;
      }
      .logo { 
        margin-bottom: 0; 
      }
    }
    @media (max-width: 700px) {
      .container { 
        padding: 0 0.5rem; 
      }
      .header-content { 
        flex-direction: row; 
        align-items: center; 
        gap: 0.5rem; 
        justify-content: space-between; 
      }
      .logo { 
        margin-bottom: 0; 
      }
      .mobile-header-divider { 
        display: none; 
      }
      .hero h2 { 
        font-size: 2rem; 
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
        grid-template-columns: 1fr !important; 
        gap: 1.2rem; 
      }
      .about-grid { 
        flex-direction: column !important; 
        gap: 1.2rem; 
      }
      .footer-content { 
        flex-direction: column; 
        gap: 1.2rem; 
      }
      .copyright { 
        font-size: 0.95rem; 
      }
      .feedback-form { 
        padding: 1rem; 
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="container header-content">
      <div class="logo">Founders Hub</div>
      <nav>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#features">Features</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
      <div class="mobile-user-row">
        
        <a href="entrepreneur.php" class="btn-primary" style="margin-left:0.5rem;">Profile</a>
      </div>
      <button class="menu-toggle" id="menuToggle">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </header>


  <!-- Sidebar Menu -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-nav">
      <a href="#home">Home</a>
      <a href="#features">Features</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
      <a href="entrepreneur.php">Profile</a>
    </div>
    <div class="sidebar-user">
      <span>Welcome, <?= htmlspecialchars($userName) ?></span>
    </div>
  </div>
  <div class="overlay" id="overlay"></div>

  <!-- Hero Section -->
  <section id="home" class="hero">
    <div class="container">
      <h2>Pitch. Connect. Grow.</h2>
      <p>The premier platform linking visionary entrepreneurs with strategic investors</p>
      <div class="hero-buttons">
        <a href="../events.php" class="btn-primary">Events</a>
        <a href="pitch_er.php" class="btn-secondary">Pitch Deck</a>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="features">
    <div class="container">
      <div class="feature-grid">
        <div class="feature-card" style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;">
          <div style="font-size:2rem;">🚀</div>
          <h3 class="feature-title" style="color:#9f865f;">Launch Your Vision</h3>
          <p class="feature-desc">Transform your innovative ideas into thriving businesses with our comprehensive support system and expert guidance.</p>
        </div>
        <div class="feature-card" style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;">
          <div style="font-size:2rem;">💰</div>
          <h3 class="feature-title" style="color:#9f865f;">Smart Investments</h3>
          <p class="feature-desc">Connect with pre-vetted startups and make informed investment decisions with our advanced analytics and due diligence tools.</p>
        </div>
        <div class="feature-card" style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;">
          <div style="font-size:2rem;">🤝</div>
          <h3 class="feature-title" style="color:#9f865f;">Perfect Matches</h3>
          <p class="feature-desc">Our system connects entrepreneurs with investors based on industry, stage, and strategic alignment.</p>
        </div>
        <div class="feature-card" style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;">
          <div style="font-size:2rem;">📈</div>
          <h3 class="feature-title" style="color:#9f865f;">Growth Acceleration</h3>
          <p class="feature-desc">Access mentorship, resources, and networks that accelerate your startup's growth and maximize investor returns.</p>
        </div>
        <div class="feature-card" style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;">
          <div style="font-size:2rem;">🔒</div>
          <h3 class="feature-title" style="color:#9f865f;">Secure Platform</h3>
          <p class="feature-desc">Enterprise-grade security ensures your sensitive business information and investment data remain protected.</p>
        </div>
        <div class="feature-card" style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;">
          <div style="font-size:2rem;">🌍</div>
          <h3 class="feature-title" style="color:#9f865f;">Global Network</h3>
          <p class="feature-desc">Join a worldwide community of entrepreneurs and investors spanning across industries and continents.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="about container">
    <div class="about-grid">
      <div class="about-left">
        <h1 style="color:#9f865f; font-size:3rem; font-weight:700; margin-bottom:1rem;">About Founders Hub</h1>
        <p style="color:#9f865f; font-size:1.2rem; font-weight:500; margin-bottom:2rem;">We're revolutionizing how entrepreneurs and investors connect, creating a ecosystem where innovation meets opportunity.</p>
        <h2 style="font-size:1.5rem; font-weight:700; margin-bottom:0.5rem;">Our Mission</h2>
        <p>To democratize access to funding and mentorship by creating intelligent connections between visionary entrepreneurs and strategic investors, fostering innovation that shapes the future.</p>
        <h2 style="font-size:1.5rem; font-weight:700; margin-bottom:0.5rem; margin-top:1.5rem;">Our Vision</h2>
        <p>A world where every groundbreaking idea has the opportunity to flourish, supported by the right investors and resources at the right time.</p>
      </div>
      <div class="about-right">
        <div style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;border-radius:1rem;padding:1.5rem;margin-bottom:1.5rem;">
          <span style="font-size:2rem;vertical-align:middle;">🎯</span>
          <span style="font-weight:700;color:#9f865f;font-size:1.2rem;"> Precision Matching</span>
          <div style="margin-top:0.5rem;">Ensures perfect entrepreneur-investor alignment</div>
        </div>
        <div style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;border-radius:1rem;padding:1.5rem;margin-bottom:1.5rem;">
          <span style="font-size:2rem;vertical-align:middle;">🧩</span>
          <span style="font-weight:700;color:#9f865f;font-size:1.2rem;"> Quality First</span>
          <div style="margin-top:0.5rem;">Rigorous vetting process maintains high standards for all participants</div>
        </div>
        <div style="background:rgba(159,134,95,0.07);border:1.5px solid #9f865f;border-radius:1rem;padding:1.5rem;">
          <span style="font-size:2rem;vertical-align:middle;">⚡</span>
          <span style="font-weight:700;color:#9f865f;font-size:1.2rem;"> Speed to Market</span>
          <div style="margin-top:0.5rem;">Streamlined processes accelerate funding timelines by 60%</div>
        </div>
      </div>
    </div>
  </section>

  <section id="contact" class="feedback-section">
    <h2>Feedback & Contact</h2>
    <?php if ($feedbackSuccess): ?><div class="alert alert-success" style="text-align:center;"> <?= htmlspecialchars($feedbackSuccess) ?> </div><?php endif; ?>
    <?php if ($feedbackError): ?><div class="alert alert-danger" style="text-align:center;"> <?= htmlspecialchars($feedbackError) ?> </div><?php endif; ?>
    <form class="feedback-form" action="#" method="post">
      <label for="full-name">Full Name</label>
      <input type="text" id="full-name" name="full-name" required>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
      <label for="role">As</label>
      <select id="role" name="role" required>
        <option value="">Select...</option>
        <option value="entrepreneur">Member</option>
        <option value="investor">Investor</option>
        <option value="other">Other</option>
      </select>
      <label for="topic">Topic</label>
      <input type="text" id="topic" name="topic" required>
      <label for="message">Message</label>
      <textarea id="message" name="message" rows="4" required></textarea>
      <button type="submit">Send Feedback</button>
    </form>
  </section>

  <footer class="footer">
    <div class="container footer-content">
      <div>
        <div class="footer-logo">Founders Hub</div>
        <p style="color:#fff;">Connecting visionaries with capital to build the future of innovation.</p>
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
    <div class="copyright">© 2025 Founders Hub. All rights reserved.<br>
      <a href="https://webifysd.com" target="_blank" rel="noopener noreferrer" style="color:#9f865f; text-decoration:none; font-weight:600; transition:color 0.2s;">Created by WebifySD.</a>
    </div>
  </footer>

  <script>
    // Mobile menu toggle
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    
    menuToggle.addEventListener('click', () => {
      sidebar.classList.toggle('active');
      overlay.classList.toggle('active');
      // Animate hamburger to X
      const spans = menuToggle.querySelectorAll('span');
      if (sidebar.classList.contains('active')) {
        spans[0].style.transform = 'rotate(45deg) translate(6px, 6px)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(6px, -6px)';
      } else {
        spans[0].style.transform = 'none';
        spans[1].style.opacity = '1';
        spans[2].style.transform = 'none';
      }
    });
    
    overlay.addEventListener('click', () => {
      sidebar.classList.remove('active');
      overlay.classList.remove('active');
      // Reset hamburger icon
      const spans = menuToggle.querySelectorAll('span');
      spans[0].style.transform = 'none';
      spans[1].style.opacity = '1';
      spans[2].style.transform = 'none';
    });
    
    // Close menu when clicking on a link
    document.querySelectorAll('.sidebar-nav a').forEach(link => {
      link.addEventListener('click', () => {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        // Reset hamburger icon
        const spans = menuToggle.querySelectorAll('span');
        spans[0].style.transform = 'none';
        spans[1].style.opacity = '1';
        spans[2].style.transform = 'none';
      });
    });
    
    // Fade-in on scroll
    function onScrollFadeIn() {
      document.querySelectorAll('.fade-in').forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 60) {
          el.classList.add('visible');
        }
      });
    }
    window.addEventListener('scroll', onScrollFadeIn);
    window.addEventListener('DOMContentLoaded', onScrollFadeIn);
    
    // Smooth scroll for nav links
    document.querySelectorAll('nav a[href^="#"], .sidebar-nav a[href^="#"]').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });
    
    // Button hover animation
    document.querySelectorAll('.btn-primary, .btn-secondary').forEach(btn => {
      btn.addEventListener('mouseenter', () => {
        btn.style.boxShadow = '0 6px 24px rgba(159,134,95,0.25)';
      });
      btn.addEventListener('mouseleave', () => {
        btn.style.boxShadow = '';
      });
    });
    
    function logoutAndRedirect() {
      fetch('../logout.php')
        .then(() => { window.location.href = '../login_er.php'; });
    }
  </script>
</body>
</html>
