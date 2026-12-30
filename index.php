<?php
require __DIR__ . '/includes/bootstrap.php';
$config = app_config();
$email = $config['contact_email'] ?? 'hello@ritzers.example';
$whatsapp = preg_replace('/\D+/', '', $config['whatsapp'] ?? '');
$siteUrl = rtrim((string) ($config['site_url'] ?? ''), '/');
$canonicalUrl = filter_var($siteUrl, FILTER_VALIDATE_URL) && in_array(parse_url($siteUrl, PHP_URL_SCHEME), ['http', 'https'], true) ? $siteUrl . '/' : '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#17151f">
  <meta name="description" content="Ritzers creates websites, logos, social media and content for growing businesses.">
  <meta name="robots" content="index,follow">
  <meta property="og:title" content="Ritzers — Your vision, our creation">
  <meta property="og:description" content="Websites, logos, social media and content for growing businesses.">
  <meta property="og:type" content="website">
  <?php if ($canonicalUrl !== ''): ?><link rel="canonical" href="<?= h($canonicalUrl) ?>"><meta property="og:url" content="<?= h($canonicalUrl) ?>"><?php endif; ?>
  <title>Ritzers — Your vision, our creation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/brand-film.css">
</head>
<body>
<header class="site-header">
  <nav class="nav shell" aria-label="Main navigation">
    <a class="brand" href="#top" aria-label="Ritzers home"><img src="assets/images/ritzers-logo.png" alt="Ritzers — Your vision, our creation"></a>
    <div class="nav-links"><a href="#services">Services</a><a href="#process">How it works</a><a href="#contact">Contact</a></div>
    <a class="button button-small" href="#contact">Start a project <span aria-hidden="true">↗</span></a>
  </nav>
</header>
<main>
  <section class="hero shell" id="top">
    <div class="hero-copy">
      <p class="eyebrow"><span class="dot"></span> A creative studio for growing brands</p>
      <h1>Your vision.<br><span>Our creation.</span></h1>
      <p class="hero-intro">Websites, logos, social media and content—thoughtfully made to help your business show up with confidence.</p>
      <div class="hero-actions"><a class="button" href="#contact">Let’s make it happen <span aria-hidden="true">↗</span></a><a class="text-link" href="#services">Explore what we do <span aria-hidden="true">↓</span></a></div>
      <div class="hero-note"><span class="note-mark">R</span><span>Small details. Big-picture thinking.<br><strong>Made around your business.</strong></span></div>
    </div>
    <div class="hero-art" aria-label="Creative services at a glance">
      <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
      <div class="art-card art-card-main"><span class="art-label">YOUR NEXT BIG IDEA</span><div class="art-symbol">R<span>.</span></div><div class="art-card-footer"><span>Made to feel<br>like you.</span><span class="arrow-circle">↗</span></div></div>
      <div class="floating-tag tag-web"><span class="tag-icon">⌘</span> Websites</div><div class="floating-tag tag-brand"><span class="tag-icon">✳</span> Branding</div><div class="floating-tag tag-social"><span class="tag-icon">◉</span> Social + content</div>
      <span class="spark spark-one">✳</span><span class="spark spark-two">✦</span>
    </div>
  </section>

  <section class="film-section shell" aria-labelledby="film-title">
    <div class="film-heading">
      <div><p class="eyebrow">A little introduction</p><h2 id="film-title">A closer look at<br><span>what we create.</span></h2></div>
      <p>From a fresh brand identity to a polished online home, we make the details work together.</p>
    </div>
    <figure class="film-frame">
      <video controls autoplay muted loop playsinline preload="metadata" poster="assets/images/ritzers-film-poster.jpg" aria-label="A short introduction to Ritzers creative services">
        <source src="assets/video/ritzers-brand-film.mp4" type="video/mp4">
        Your browser does not support embedded video. <a href="assets/video/ritzers-brand-film.mp4">Download the Ritzers introduction video</a>.
      </video>
      <figcaption><span>Ritzers</span><span>Websites · Branding · Social + content</span></figcaption>
    </figure>
  </section>

  <section class="trust-strip"><div class="shell trust-inner"><span>One creative partner</span><i></i><span>From first idea to final detail</span><i></i><span>Built for your next chapter</span></div></section>

  <section class="section shell" id="services">
    <div class="section-heading"><div><p class="eyebrow">What we make</p><h2>Good ideas deserve<br><span>great design.</span></h2></div><p class="section-intro">Choose one service or bring everything together. We’ll shape a clear, considered look across every place your customers find you.</p></div>
    <div class="service-grid">
      <article class="service-card service-web"><div class="service-top"><span class="service-number">01</span><span class="service-icon">↗</span></div><h3>Websites</h3><p>Clear, polished websites that work beautifully on every screen and make it easy for people to choose you.</p><div class="chips"><span>Business sites</span><span>Online stores</span><span>Redesigns</span></div></article>
      <article class="service-card service-brand"><div class="service-top"><span class="service-number">02</span><span class="service-icon">✳</span></div><h3>Logo &amp; identity</h3><p>A distinctive visual identity that feels like your business and stays memorable wherever it appears.</p><div class="chips"><span>Logo concepts</span><span>Colour systems</span><span>Brand assets</span></div></article>
      <article class="service-card service-social"><div class="service-top"><span class="service-number">03</span><span class="service-icon">◉</span></div><h3>Social media</h3><p>Consistent, thoughtful social content that keeps your brand active while you focus on your business.</p><div class="chips"><span>Content calendars</span><span>Post design</span><span>Publishing</span></div></article>
      <article class="service-card service-content"><div class="service-top"><span class="service-number">04</span><span class="service-icon">✎</span></div><h3>Content creation</h3><p>Words and visuals with a clear point of view—ready for your website, campaign or next post.</p><div class="chips"><span>Captions</span><span>Short-form video</span><span>Web copy</span></div></article>
    </div>
  </section>

  <section class="process-section" id="process"><div class="shell section process-content"><div class="section-heading"><div><p class="eyebrow eyebrow-light">Simple from the start</p><h2>A good process.<br><span>A great result.</span></h2></div><p class="section-intro">No guesswork. You’ll know what happens next, what it costs and when it will be ready.</p></div><ol class="steps"><li><span>01</span><h3>Tell us</h3><p>Share your goals, ideas and what you need help with.</p></li><li><span>02</span><h3>Get a plan</h3><p>We agree on the scope, timeline and price before starting.</p></li><li><span>03</span><h3>Make it</h3><p>Review the work as it comes together and share your feedback.</p></li><li><span>04</span><h3>Take it live</h3><p>Get your finished work and support for the next step.</p></li></ol></div></section>

  <section class="contact-section" id="contact"><div class="shell contact-panel"><div class="contact-copy"><p class="eyebrow">Have something in mind?</p><h2>Let’s make<br><span>it real.</span></h2><p>Tell us a little about your business and what you’d like to create. We’ll take it from there.</p><div class="contact-details"><a href="mailto:<?= h($email) ?>"><?= h($email) ?></a><?php if ($whatsapp !== ''): ?><a href="https://wa.me/<?= h($whatsapp) ?>" target="_blank" rel="noopener">Chat on WhatsApp ↗</a><?php endif; ?></div></div>
    <form class="enquiry-form" action="contact-submit.php" method="post">
      <?php if (($_GET['sent'] ?? '') === '1'): ?><p class="form-note form-status" role="status">Thanks for getting in touch. Your message has been sent to our private inbox.</p><?php elseif (($_GET['error'] ?? '') === '1'): ?><p class="form-note form-status form-status-error" role="alert">We couldn’t save your message. Please email us directly instead.</p><?php endif; ?>
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <div class="contact-honeypot" aria-hidden="true"><label for="company_website">Leave this field empty</label><input id="company_website" name="company_website" tabindex="-1" autocomplete="off"></div>
      <label for="name">Your name</label><input id="name" name="name" autocomplete="name" maxlength="120" required>
      <label for="email">Your email</label><input id="email" name="email" type="email" autocomplete="email" maxlength="254" required>
      <label for="service">What can we help with?</label><select id="service" name="service"><option>Website creation</option><option>Logo and brand identity</option><option>Social media</option><option>Content creation</option><option>A bit of everything</option></select>
      <label for="message">Tell us about your idea</label><textarea id="message" name="message" rows="4" maxlength="8000" required></textarea>
      <button class="button" type="submit">Send your enquiry <span aria-hidden="true">↗</span></button><p class="form-note">Your details are saved to our private inbox and used only to respond to your enquiry.</p>
    </form>
  </div></section>
</main>
<footer class="site-footer"><div class="shell footer-inner"><a class="footer-brand" href="#top"><img src="assets/images/ritzers-logo.png" alt="Ritzers"></a><p>Your vision, our creation.</p><div class="footer-right"><a href="mailto:<?= h($email) ?>">Get in touch</a><a href="owner/login.php">Owner sign in</a><span>© <?= date('Y') ?> Ritzers</span></div></div></footer>
</body>
</html>
