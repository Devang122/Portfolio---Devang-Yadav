<?php
$name = "Devang Yadav";
$title = "Video Editor";
$tagline = "Crafting Stories Through the Lens of Motion";
$bio = "BCA Final Year Graduate & passionate Video Editor with hands-on experience in Post-Event coverage, High-Energy edits, Storytelling narratives, and Educational Testimonials. I transform raw footage into compelling visual experiences that leave a lasting impact.";
$email = "devang@email.com";
$linkedin = "linkedin.com/in/devangyadav";
$tools = ["Adobe Premiere Pro", "After Effects", "DaVinci Resolve", "CapCut", "Photoshop"];
$services = [
    ["icon" => "🎬", "title" => "Post-Event Videos", "desc" => "Capturing the energy and emotion of events into cinematic highlight reels."],
    ["icon" => "⚡", "title" => "High Energy Edits", "desc" => "Fast-paced, dynamic cuts synced to music that keep viewers hooked."],
    ["icon" => "📖", "title" => "Storytelling", "desc" => "Narrative-driven edits that connect audiences emotionally to the content."],
    ["icon" => "🎓", "title" => "Educational & Testimonials", "desc" => "Clean, professional edits for educational content and client testimonials."],
];
$videos = [
    ["src" => "https://drive.google.com/file/d/1O-iZLPMSUHPoyG7SgrT8SALSNV_Nkkp2/preview", "title" => "Post Event Highlight", "tag" => "Event"],
    ["src" => "https://drive.google.com/file/d/1S-cGmxMfy53GD0ayjkQHnYBad1AcUaTs/preview", "title" => "High Energy Edit", "tag" => "Energy"],
    ["src" => "https://drive.google.com/file/d/15cEheUvoznPaj9MayOHvxsUgu6DGT__l/preview", "title" => "Storytelling Reel", "tag" => "Story"],
    ["src" => "https://drive.google.com/file/d/15gd4jAJ054Itbb-5DMP9wxsz2mO7YOGg/preview", "title" => "Educational Content", "tag" => "Educational"],
    ["src" => "https://drive.google.com/file/d/1gzfkMgldZTUZr59UV6gQxSWQ3PL0oVSP/preview", "title" => "Testimonial Edit", "tag" => "Testimonial"],
    ["src" => "https://drive.google.com/file/d/1hEvYAAC1yazeM4ExOeezmWAQXTxGkE7s/preview", "title" => "Cinematic Edit", "tag" => "Cinematic"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $name ?> — Video Editor Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --black: #050507;
            --dark: #0d0d12;
            --card: #111118;
            --border: #1e1e2a;
            --accent: #e8c46a;
            --accent2: #c9a84c;
            --text: #e8e8f0;
            --muted: #7a7a8c;
            --white: #ffffff;
        }

        html { scroll-behavior: smooth; }

        body {
            background: var(--black);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
            cursor: none;
        }

        /* Custom Cursor */
        .cursor {
            width: 12px; height: 12px;
            background: var(--accent);
            border-radius: 50%;
            position: fixed; top: 0; left: 0;
            pointer-events: none; z-index: 9999;
            transition: transform 0.15s ease;
        }
        .cursor-ring {
            width: 36px; height: 36px;
            border: 1.5px solid rgba(232,196,106,0.4);
            border-radius: 50%;
            position: fixed; top: 0; left: 0;
            pointer-events: none; z-index: 9998;
            transition: all 0.08s ease;
        }

        /* Noise overlay */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0;
            opacity: 0.35;
        }

        /* NAV */
        nav {
            position: fixed; top: 0; width: 100%; z-index: 100;
            padding: 1.2rem 5%;
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid transparent;
            transition: all 0.4s ease;
            backdrop-filter: blur(0px);
        }
        nav.scrolled {
            background: rgba(5,5,7,0.9);
            border-bottom-color: var(--border);
            backdrop-filter: blur(16px);
        }
        .nav-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.5rem;
            letter-spacing: 3px;
            color: var(--accent);
        }
        .nav-links { display: flex; gap: 2.5rem; list-style: none; }
        .nav-links a {
            color: var(--muted); text-decoration: none;
            font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase;
            font-family: 'Space Mono', monospace;
            transition: color 0.3s;
        }
        .nav-links a:hover { color: var(--accent); }

        /* HERO */
        .hero {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
            padding: 0 5%;
        }
        .hero-bg {
            position: absolute; inset: 0;
            background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(232,196,106,0.06) 0%, transparent 70%),
                        radial-gradient(ellipse 40% 40% at 80% 80%, rgba(100,50,200,0.04) 0%, transparent 60%);
        }
        .hero-lines {
            position: absolute; inset: 0;
            background-image: 
                linear-gradient(rgba(232,196,106,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(232,196,106,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .hero-content {
            position: relative; z-index: 1;
            max-width: 900px;
            animation: heroReveal 1.2s cubic-bezier(0.16,1,0.3,1) both;
        }
        @keyframes heroReveal {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hero-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.72rem; letter-spacing: 4px;
            color: var(--accent); text-transform: uppercase;
            margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: 1rem;
        }
        .hero-label::before {
            content: ''; display: block;
            width: 40px; height: 1px; background: var(--accent);
        }
        .hero-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(4rem, 12vw, 10rem);
            line-height: 0.9;
            letter-spacing: 2px;
            color: var(--white);
            margin-bottom: 0.5rem;
        }
        .hero-name span { color: var(--accent); }
        .hero-role {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(1.5rem, 4vw, 3rem);
            color: var(--muted);
            letter-spacing: 6px;
            margin-bottom: 2rem;
        }
        .hero-bio {
            max-width: 560px;
            font-size: 1rem; line-height: 1.8;
            color: var(--muted);
            margin-bottom: 3rem;
        }
        .hero-cta {
            display: flex; gap: 1.2rem; flex-wrap: wrap;
        }
        .btn-primary {
            padding: 0.9rem 2.2rem;
            background: var(--accent);
            color: var(--black);
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase;
            text-decoration: none; border: none;
            cursor: none;
            transition: all 0.3s ease;
            clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
        }
        .btn-primary:hover { background: var(--white); transform: translateY(-2px); }
        .btn-outline {
            padding: 0.9rem 2.2rem;
            background: transparent;
            color: var(--accent);
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase;
            text-decoration: none;
            border: 1px solid rgba(232,196,106,0.4);
            transition: all 0.3s ease;
            clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
        }
        .btn-outline:hover { border-color: var(--accent); background: rgba(232,196,106,0.07); }

        .hero-scroll {
            position: absolute; bottom: 2.5rem; left: 50%;
            transform: translateX(-50%);
            display: flex; flex-direction: column; align-items: center; gap: 0.6rem;
        }
        .scroll-text {
            font-family: 'Space Mono', monospace;
            font-size: 0.6rem; letter-spacing: 3px; color: var(--muted);
            text-transform: uppercase;
        }
        .scroll-line {
            width: 1px; height: 50px;
            background: linear-gradient(var(--accent), transparent);
            animation: scrollPulse 2s ease-in-out infinite;
        }
        @keyframes scrollPulse {
            0%, 100% { opacity: 0.3; transform: scaleY(0.8); }
            50% { opacity: 1; transform: scaleY(1); }
        }

        /* SECTION COMMON */
        section { padding: 7rem 5%; position: relative; }
        .section-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem; letter-spacing: 4px;
            color: var(--accent); text-transform: uppercase;
            margin-bottom: 1rem;
            display: flex; align-items: center; gap: 1rem;
        }
        .section-label::before {
            content: ''; display: block;
            width: 30px; height: 1px; background: var(--accent);
        }
        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(2.5rem, 6vw, 5rem);
            letter-spacing: 2px; line-height: 1;
            margin-bottom: 1rem;
        }

        /* SERVICES */
        #services { background: var(--dark); }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5px;
            margin-top: 4rem;
            border: 1.5px solid var(--border);
        }
        .service-card {
            background: var(--card);
            padding: 2.5rem 2rem;
            border: 1px solid var(--border);
            transition: all 0.4s ease;
            position: relative; overflow: hidden;
        }
        .service-card::after {
            content: '';
            position: absolute; bottom: 0; left: 0;
            width: 0; height: 2px;
            background: var(--accent);
            transition: width 0.4s ease;
        }
        .service-card:hover::after { width: 100%; }
        .service-card:hover { background: #14141e; transform: translateY(-4px); }
        .service-icon { font-size: 2rem; margin-bottom: 1.2rem; }
        .service-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.4rem; letter-spacing: 2px;
            color: var(--white); margin-bottom: 0.8rem;
        }
        .service-desc { font-size: 0.88rem; line-height: 1.7; color: var(--muted); }

        /* PORTFOLIO */
        #portfolio { background: var(--black); }
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 1.5rem;
            margin-top: 4rem;
        }
        .video-card {
            background: var(--card);
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.4s ease;
            position: relative;
        }
        .video-card:hover { border-color: rgba(232,196,106,0.3); transform: translateY(-6px); box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
        .video-wrapper {
            position: relative; width: 100%;
            padding-bottom: 56.25%; background: #08080f;
        }
        .video-wrapper iframe {
            position: absolute; inset: 0;
            width: 100%; height: 100%;
            border: none;
        }
        .video-info {
            padding: 1.2rem 1.5rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .video-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem; letter-spacing: 2px; color: var(--white);
        }
        .video-tag {
            font-family: 'Space Mono', monospace;
            font-size: 0.62rem; letter-spacing: 2px;
            color: var(--accent);
            border: 1px solid rgba(232,196,106,0.3);
            padding: 0.25rem 0.7rem;
            text-transform: uppercase;
        }

        /* SKILLS */
        #skills { background: var(--dark); }
        .skills-layout {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 5rem; margin-top: 4rem;
            align-items: start;
        }
        .skills-text p {
            font-size: 1rem; line-height: 1.9; color: var(--muted);
            margin-bottom: 1.5rem;
        }
        .tools-list {
            display: flex; flex-wrap: wrap; gap: 0.8rem;
            margin-top: 2.5rem;
        }
        .tool-tag {
            font-family: 'Space Mono', monospace;
            font-size: 0.7rem; letter-spacing: 2px; text-transform: uppercase;
            color: var(--text);
            border: 1px solid var(--border);
            padding: 0.5rem 1.1rem;
            transition: all 0.3s ease;
            position: relative; overflow: hidden;
        }
        .tool-tag:hover { border-color: var(--accent); color: var(--accent); }
        .stats-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;
        }
        .stat-box {
            background: var(--card);
            border: 1px solid var(--border);
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        .stat-box:hover { border-color: rgba(232,196,106,0.3); }
        .stat-number {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem; color: var(--accent);
            line-height: 1;
        }
        .stat-label {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem; letter-spacing: 2px;
            color: var(--muted); text-transform: uppercase;
            margin-top: 0.5rem;
        }

        /* CONTACT */
        #contact { background: var(--black); }
        .contact-inner {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 5rem; margin-top: 4rem;
        }
        .contact-info p {
            font-size: 1rem; line-height: 1.9; color: var(--muted); margin-bottom: 2rem;
        }
        .contact-links { display: flex; flex-direction: column; gap: 1rem; }
        .contact-link {
            display: flex; align-items: center; gap: 1rem;
            font-family: 'Space Mono', monospace;
            font-size: 0.78rem; color: var(--text);
            text-decoration: none;
            padding: 1rem 1.2rem;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }
        .contact-link:hover { border-color: var(--accent); color: var(--accent); }
        .contact-link .icon { font-size: 1.1rem; }
        .contact-form { display: flex; flex-direction: column; gap: 1rem; }
        .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .form-group label {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem; letter-spacing: 2px;
            color: var(--muted); text-transform: uppercase;
        }
        .form-group input, .form-group textarea {
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.9rem 1.2rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.3s;
            resize: none;
        }
        .form-group input:focus, .form-group textarea:focus { border-color: var(--accent); }
        .form-group textarea { height: 120px; }
        .btn-submit {
            padding: 1rem 2rem;
            background: var(--accent);
            color: var(--black);
            font-family: 'Space Mono', monospace;
            font-size: 0.75rem; letter-spacing: 2px;
            text-transform: uppercase; border: none;
            cursor: none; transition: all 0.3s;
            clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
        }
        .btn-submit:hover { background: var(--white); transform: translateY(-2px); }

        /* FOOTER */
        footer {
            background: var(--dark);
            border-top: 1px solid var(--border);
            padding: 2rem 5%;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem; letter-spacing: 3px; color: var(--accent);
        }
        .footer-copy {
            font-family: 'Space Mono', monospace;
            font-size: 0.65rem; letter-spacing: 1px; color: var(--muted);
        }

        /* Reveal animations */
        .reveal {
            opacity: 0; transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .portfolio-grid { grid-template-columns: 1fr; }
            .skills-layout, .contact-inner { grid-template-columns: 1fr; gap: 3rem; }
            .hero-name { font-size: 4.5rem; }
        }
    </style>
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAV -->
<nav id="navbar">
    <div class="nav-logo"><?= strtoupper(explode(' ', $name)[0]) ?></div>
    <ul class="nav-links">
        <li><a href="#services">Services</a></li>
        <li><a href="#portfolio">Work</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="hero-lines"></div>
    <div class="hero-content">
        <div class="hero-label">Video Editor & BCA Graduate</div>
        <h1 class="hero-name">
            <?= strtoupper(explode(' ', $name)[0]) ?><br>
            <span><?= strtoupper(explode(' ', $name)[1]) ?></span>
        </h1>
        <div class="hero-role"><?= strtoupper($title) ?></div>
        <p class="hero-bio"><?= $bio ?></p>
        <div class="hero-cta">
            <a href="#portfolio" class="btn-primary">View My Work</a>
            <a href="#contact" class="btn-outline">Hire Me</a>
        </div>
    </div>
    <div class="hero-scroll">
        <span class="scroll-text">Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- SERVICES -->
<section id="services">
    <div class="reveal">
        <div class="section-label">What I Do</div>
        <h2 class="section-title">Services</h2>
    </div>
    <div class="services-grid reveal">
        <?php foreach ($services as $s): ?>
        <div class="service-card">
            <div class="service-icon"><?= $s['icon'] ?></div>
            <div class="service-title"><?= $s['title'] ?></div>
            <p class="service-desc"><?= $s['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio">
    <div class="reveal">
        <div class="section-label">Selected Works</div>
        <h2 class="section-title">Portfolio</h2>
    </div>
    <div class="portfolio-grid">
        <?php foreach ($videos as $i => $v): ?>
        <div class="video-card reveal" style="transition-delay: <?= $i * 0.1 ?>s">
            <div class="video-wrapper">
                <iframe src="<?= htmlspecialchars($v['src']) ?>" allowfullscreen allow="autoplay"></iframe>
            </div>
            <div class="video-info">
                <div class="video-title"><?= $v['title'] ?></div>
                <div class="video-tag"><?= $v['tag'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- SKILLS -->
<section id="skills">
    <div class="skills-layout">
        <div class="skills-text reveal">
            <div class="section-label">About Me</div>
            <h2 class="section-title">The Editor<br><span style="color:var(--accent)">Behind It</span></h2>
            <p>I'm a BCA Final Year graduate with a deep passion for visual storytelling. Every frame I cut is intentional — building rhythm, emotion, and narrative that resonates with the audience.</p>
            <p>From capturing the raw energy of live events to crafting educational content that teaches and inspires, I bring technical precision and creative vision to every project.</p>
            <div class="tools-list">
                <?php foreach ($tools as $t): ?>
                <span class="tool-tag"><?= $t ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="stats-grid reveal">
            <div class="stat-box">
                <div class="stat-number">6+</div>
                <div class="stat-label">Projects Completed</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">4</div>
                <div class="stat-label">Edit Styles</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">2+</div>
                <div class="stat-label">Years Experience</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">100%</div>
                <div class="stat-label">Passion Driven</div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact">
    <div class="reveal">
        <div class="section-label">Get In Touch</div>
        <h2 class="section-title">Let's Work<br><span style="color:var(--accent)">Together</span></h2>
    </div>
    <div class="contact-inner">
        <div class="contact-info reveal">
            <p>Have a project in mind? Let's bring your vision to life through powerful video editing. I'm open to freelance projects, internships, and full-time opportunities.</p>
            <div class="contact-links">
                <a href="mailto:<?= $email ?>" class="contact-link">
                    <span class="icon">✉</span>
                    <?= $email ?>
                </a>
                <a href="https://<?= $linkedin ?>" target="_blank" class="contact-link">
                    <span class="icon">in</span>
                    <?= $linkedin ?>
                </a>
            </div>
        </div>
        <form class="contact-form reveal" onsubmit="handleSubmit(event)">
            <div class="form-group">
                <label>Your Name</label>
                <input type="text" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" placeholder="john@company.com" required>
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea placeholder="Tell me about your project..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Send Message →</button>
        </form>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-name"><?= strtoupper($name) ?></div>
    <div class="footer-copy">© <?= date('Y') ?> — All rights reserved</div>
</footer>

<script>
    // Cursor
    const cursor = document.getElementById('cursor');
    const ring = document.getElementById('cursorRing');
    let mx = 0, my = 0, rx = 0, ry = 0;
    document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
    function animCursor() {
        cursor.style.transform = `translate(${mx - 6}px, ${my - 6}px)`;
        rx += (mx - rx) * 0.12; ry += (my - ry) * 0.12;
        ring.style.transform = `translate(${rx - 18}px, ${ry - 18}px)`;
        requestAnimationFrame(animCursor);
    }
    animCursor();
    document.querySelectorAll('a, button, .service-card, .video-card').forEach(el => {
        el.addEventListener('mouseenter', () => cursor.style.transform += ' scale(2)');
        el.addEventListener('mouseleave', () => {});
    });

    // Navbar scroll
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
    });

    // Reveal on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Form submit
    function handleSubmit(e) {
        e.preventDefault();
        const btn = e.target.querySelector('.btn-submit');
        btn.textContent = 'Message Sent ✓';
        btn.style.background = '#4ade80';
        setTimeout(() => { btn.textContent = 'Send Message →'; btn.style.background = ''; }, 3000);
    }
</script>
</body>
</html>
