<?php
/*
|--------------------------------------------------------------------------
| NEXBYTE PERSONAL PORTFOLIO
| Save this file as index.php.
| Update the contact details and project links in the PHP arrays below.
|--------------------------------------------------------------------------
*/

$profile = [
    'name'       => 'Cicily Wanjiru Wambui',
    'short_name' => 'Cicily W.',
    'brand'      => 'Nexbyte Tech',
    'email'      => 'wanjirucicily3@gmail.com',
    'whatsapp'   => '254716705864',
    'linkedin'   => 'https://www.linkedin.com/in/cicily-wanjiru-b862383a5',
    'github'     => 'https://github.com/wanjirucicily3-droid/portfolio.git', 
];

$services = [
    [
        'number' => '01',
        'title' => 'Web Development',
        'description' => 'Responsive business websites and web-based systems built around real business needs.',
        'tags' => 'PHP · MySQL · HTML · CSS · JavaScript',
    ],
    [
        'number' => '02',
        'title' => 'Graphic Design & Branding',
        'description' => 'Visual identities and marketing materials that help businesses present themselves professionally.',
        'tags' => 'Logos · Flyers · Posters · Social graphics',
    ],
    [
        'number' => '03',
        'title' => 'Website & System Support',
        'description' => 'Website updates, troubleshooting, database setup and practical software support.',
        'tags' => 'Maintenance · Debugging · Databases',
    ],
    [
        'number' => '04',
        'title' => 'Digital Business Support',
        'description' => 'Useful digital materials and creative support that help businesses work and communicate better.',
        'tags' => 'Digital documents · Content · Business materials',
    ],
];

$projects = [
    [
        'name' => 'Artout Brands',
        'type' => 'Printing & Branding Website',
        'description' => 'A website concept for a printing and branding business, bringing services, product categories and customer enquiries into one online experience.',
        'stack' => 'PHP · MySQL · HTML · CSS · JavaScript',
        'status' => 'Website project',
        'url' => 'https://artout.co.ke',
        'visual' => 'project-artout',
        'initials' => 'AB',
    ],
    [
        'name' => 'Bite Spot',
        'type' => 'Restaurant Website',
        'description' => 'A restaurant website project focused on presenting menu items clearly and giving customers a simple way to explore the food offering.',
        'stack' => 'PHP · MySQL · HTML · CSS · JavaScript',
        'status' => 'Development project',
        'url' => '',
        'visual' => 'project-bitespot',
        'initials' => 'BS',
    ],
    [
        'name' => 'Maasai Mechanical Expert',
        'type' => 'Automotive Website & Management System',
        'description' => 'A digital project for an automotive business, planned around service information, vehicle-related offerings and workshop management features.',
        'stack' => 'PHP · MySQL · HTML · CSS · JavaScript',
        'status' => 'Development project',
        'url' => '',
        'visual' => 'project-mechanical',
        'initials' => 'MM',
    ],
];

$skills = [
    'PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript',
    'Python', 'Java', 'C++', 'Git & GitHub',
    'VS Code', 'XAMPP', 'phpMyAdmin', 'Adobe Photoshop',
];
$whatsappUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $profile['whatsapp'])
    . '?text=' . rawurlencode('Hello Cicily, I found your portfolio and would like to discuss a project.');

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080b12">
    <meta name="description" content="Portfolio of <?= e($profile['name']) ?> — developer, designer and founder of <?= e($profile['brand']) ?>. Web development, graphic design and digital solutions.">
    <title><?= e($profile['name']) ?> | <?= e($profile['brand']) ?> — Developer & Creative</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #080b12;
            --surface: #101622;
            --surface-2: #151e2d;
            --text: #f4f6fb;
            --muted: #a0aabd;
            --line: rgba(255,255,255,.10);
            --accent: #ff754a;
            --violet: #8c73ff;
            --green: #5ce0a1;
            --gradient: linear-gradient(115deg, var(--violet), var(--accent));
            --heading: "Space Grotesk", sans-serif;
            --body: "DM Sans", sans-serif;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 90px; }
        body {
            margin: 0;
            background:
                radial-gradient(circle at 85% 8%, rgba(140,115,255,.10), transparent 26rem),
                var(--bg);
            color: var(--text);
            font: 400 16px/1.7 var(--body);
        }
        body.menu-open { overflow: hidden; }
        a { color: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }
        a:focus-visible, button:focus-visible {
            outline: 3px solid var(--accent);
            outline-offset: 4px;
        }
        img { max-width: 100%; display: block; }
        .container { width: min(1120px, calc(100% - 44px)); margin-inline: auto; }
        .section { padding: 104px 0; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 10px;
            color: var(--accent); font-size: .78rem; font-weight: 700;
            letter-spacing: .16em; text-transform: uppercase;
        }
        .eyebrow::before { content: ""; width: 24px; height: 1px; background: currentColor; }
        h1, h2, h3, p { margin-top: 0; }
        h1, h2, h3 { font-family: var(--heading); line-height: 1.12; letter-spacing: -.045em; }
        h2 { font-size: clamp(2rem, 4.5vw, 3.35rem); margin: 14px 0 16px; }
        .section-intro { max-width: 620px; color: var(--muted); margin-bottom: 44px; }
        .gradient-text {
            color: transparent; background: var(--gradient);
            -webkit-background-clip: text; background-clip: text;
        }
        .btn {
            display: inline-flex; justify-content: center; align-items: center; gap: 10px;
            min-height: 50px; padding: 0 23px; border-radius: 999px;
            border: 1px solid var(--line); text-decoration: none;
            font-weight: 700; transition: transform .2s, border-color .2s, background .2s;
        }
        .btn:hover { transform: translateY(-3px); }
        .btn-primary { color: #fff; border-color: transparent; background: var(--gradient); }
        .btn-secondary { color: var(--text); background: rgba(255,255,255,.03); }
        .btn-secondary:hover { border-color: rgba(255,255,255,.35); }
        .site-header {
            position: sticky; top: 0; z-index: 100;
            background: rgba(8,11,18,.82); backdrop-filter: blur(18px);
            border-bottom: 1px solid transparent; transition: border-color .2s;
        }
        .site-header.scrolled { border-color: var(--line); }
        .nav {
            min-height: 78px; display: flex; align-items: center; justify-content: space-between; gap: 24px;
        }
        .brand { display: inline-flex; align-items: center; gap: 11px; text-decoration: none; }
        .brand-mark {
            display: grid; place-items: center; width: 39px; height: 39px;
            border-radius: 12px; color: white; font: 700 1rem var(--heading);
            background: var(--gradient); box-shadow: 0 8px 30px rgba(140,115,255,.2);
        }
        .brand-name { font: 700 1.08rem var(--heading); letter-spacing: -.04em; }
        .brand-name span { color: var(--accent); }
        .nav-links { display: flex; align-items: center; gap: 30px; }
        .nav-links a { color: var(--muted); text-decoration: none; font-size: .92rem; font-weight: 600; transition: color .2s; }
        .nav-links a:hover, .nav-links a.active { color: var(--text); }
        .nav-links .nav-cta { color: white; padding: 10px 18px; border-radius: 999px; background: rgba(255,117,74,.13); border: 1px solid rgba(255,117,74,.28); }
        .menu-toggle {
            display: none; width: 44px; height: 44px; border: 1px solid var(--line);
            border-radius: 12px; color: white; background: var(--surface); font-size: 1.25rem;
        }

        .hero { min-height: 650px; display: grid; align-items: center; position: relative; overflow: hidden; }
        .hero::before {
            content: ""; position: absolute; width: 570px; height: 570px; right: -160px; top: 8%;
            background: radial-gradient(circle, rgba(140,115,255,.20), rgba(255,117,74,.08) 42%, transparent 70%);
            filter: blur(18px); pointer-events: none;
        }
        .hero-grid { display: grid; grid-template-columns: 1.25fr .75fr; gap: 60px; align-items: center; padding-block: 92px; position: relative; }
        .availability { display: inline-flex; align-items: center; gap: 9px; color: var(--muted); font-size: .9rem; margin-bottom: 24px; }
        .availability i { width: 8px; height: 8px; border-radius: 50%; background: var(--green); box-shadow: 0 0 14px var(--green); }
        .hero h1 { max-width: 760px; font-size: clamp(3.2rem, 7.4vw, 6.3rem); margin: 0 0 24px; }
        .hero-copy { max-width: 600px; color: var(--muted); font-size: 1.12rem; margin-bottom: 30px; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 13px; }
        .hero-note { margin-top: 28px; color: #778398; font-size: .88rem; }
        .hero-note strong { color: #dce2ed; font-weight: 600; }
        .hero-visual { min-height: 390px; position: relative; display: grid; place-items: center; }
        .orbit {
            position: absolute; width: min(340px, 90%); aspect-ratio: 1; border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%; transform: rotate(-22deg);
        }
        .orbit::before, .orbit::after { content: ""; position: absolute; border: 1px solid rgba(255,255,255,.08); border-radius: 50%; inset: 28px; }
        .orbit::after { inset: 58px; }
        .profile-card {
            width: min(290px, 82%); aspect-ratio: 4/5; position: relative; z-index: 1;
            border-radius: 28px; overflow: hidden; border: 1px solid rgba(255,255,255,.17);
            background: linear-gradient(145deg, #25223f, #111827 60%, #3a201e);
            box-shadow: 0 25px 80px rgba(0,0,0,.38);
        }
      .profile-card img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: relative;
    z-index: 2;
}
        .profile-placeholder {
            position: absolute; inset: 0; display: grid; place-items: center;
            font: 700 5rem var(--heading); color: rgba(255,255,255,.9);
            background: radial-gradient(circle at 30% 25%, rgba(140,115,255,.7), transparent 40%), linear-gradient(145deg,#1d2437,#17121f 65%,#48261e);
        }
        .profile-caption {
            position: absolute; z-index: 2; bottom: 22px; left: 22px; right: 22px;
            padding: 14px 16px; border-radius: 16px; background: rgba(8,11,18,.72);
            border: 1px solid rgba(255,255,255,.13); backdrop-filter: blur(12px);
        }
        .profile-caption strong { display: block; font: 600 1rem var(--heading); }
        .profile-caption span { color: var(--muted); font-size: .82rem; }
        .float-chip {
            position: absolute; z-index: 3; padding: 10px 14px; border: 1px solid var(--line);
            border-radius: 13px; background: rgba(16,22,34,.92); color: #e9edf5; font-size: .8rem; font-weight: 700;
            box-shadow: 0 12px 35px rgba(0,0,0,.22);
        }
        .chip-one { top: 13%; left: -2%; }
        .chip-two { right: -3%; bottom: 18%; }

        .trust-strip { border-block: 1px solid var(--line); background: rgba(255,255,255,.018); }
        .trust-inner { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 18px; padding-block: 21px; }
        .trust-inner span { color: #9aa5b8; font-size: .86rem; font-weight: 600; }
        .trust-inner strong { color: var(--text); }

        .services-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .service-card {
            padding: 28px; border: 1px solid var(--line); border-radius: 20px;
            background: linear-gradient(145deg, rgba(255,255,255,.045), rgba(255,255,255,.015));
            transition: transform .25s, border-color .25s;
        }
        .service-card:hover { transform: translateY(-5px); border-color: rgba(140,115,255,.5); }
        .service-top { display: flex; justify-content: space-between; color: var(--accent); font: 700 .85rem var(--heading); }
        .service-card h3 { font-size: 1.45rem; margin: 24px 0 10px; }
        .service-card p { color: var(--muted); margin-bottom: 17px; }
        .service-tags { color: #d3caff; font-size: .82rem; font-weight: 600; }

        .work-section { background: linear-gradient(180deg, transparent, rgba(255,255,255,.018), transparent); }
        .projects-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .project-card { min-width: 0; }
        .project-art {
            min-height: 225px; border: 1px solid var(--line); border-radius: 20px; overflow: hidden;
            display: flex; align-items: flex-end; padding: 20px; position: relative;
            background-color: var(--surface-2);
        }
        .project-art::before {
            content: ""; position: absolute; inset: 0; opacity: .9;
            background: radial-gradient(circle at 80% 20%, rgba(255,255,255,.16), transparent 30%),
                        linear-gradient(135deg, rgba(140,115,255,.42), transparent 55%);
        }
        .project-bitespot::before { background: radial-gradient(circle at 75% 20%, rgba(255,173,89,.3), transparent 32%), linear-gradient(135deg, rgba(55,133,91,.55), transparent 65%); }
        .project-mechanical::before { background: radial-gradient(circle at 75% 20%, rgba(255,117,74,.28), transparent 32%), linear-gradient(135deg, rgba(74,91,119,.65), transparent 65%); }
        .project-monogram { position: relative; z-index: 1; font: 700 clamp(3rem,7vw,5rem) var(--heading); color: rgba(255,255,255,.88); letter-spacing: -.08em; }
        .project-label { position: absolute; z-index: 1; top: 17px; right: 17px; padding: 7px 11px; border-radius: 99px; background: rgba(8,11,18,.6); color: #fff; font-size: .72rem; }
        .project-info { padding: 20px 4px 4px; }
        .project-info h3 { font-size: 1.3rem; margin-bottom: 6px; }
        .project-type { color: var(--accent); font-size: .8rem; font-weight: 700; }
        .project-info p { color: var(--muted); font-size: .92rem; margin: 10px 0 13px; }
        .project-stack { color: #c3b9ff; font-size: .78rem; font-weight: 600; }
        .project-link { display: inline-block; margin-top: 13px; color: var(--text); text-decoration: none; font-size: .88rem; font-weight: 700; }
        .project-link:hover { color: var(--accent); }

        .about-grid { display: grid; grid-template-columns: .8fr 1.2fr; gap: 70px; align-items: start; }
        .about-panel {
            min-height: 330px; padding: 30px; border-radius: 22px; border: 1px solid var(--line);
            background: radial-gradient(circle at 15% 10%, rgba(140,115,255,.18), transparent 42%), var(--surface);
        }
        .about-monogram { font: 700 5.5rem/.95 var(--heading); letter-spacing: -.09em; color: transparent; background: var(--gradient); -webkit-background-clip: text; background-clip: text; }
        .about-panel p { color: var(--muted); margin: 22px 0 0; }
        .about-copy p { color: var(--muted); }
        .about-copy p strong { color: var(--text); }
        .skills { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 24px; }
        .skill {
            padding: 8px 13px; border: 1px solid var(--line); border-radius: 999px;
            background: rgba(255,255,255,.035); color: #dce2ed; font-size: .82rem; font-weight: 600;
        }
        .about-footnote { margin-top: 20px; font-size: .85rem; color: #7f8ba0; }

        .contact-wrap {
            padding: clamp(34px, 7vw, 70px); border: 1px solid var(--line); border-radius: 28px;
            text-align: center; overflow: hidden; position: relative;
            background: radial-gradient(ellipse at 50% -20%, rgba(140,115,255,.25), transparent 55%), var(--surface);
        }
        .contact-wrap h2 { max-width: 700px; margin-inline: auto; }
        .contact-wrap p { color: var(--muted); max-width: 550px; margin: 0 auto 28px; }
        .contact-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
        .social-links { display: flex; flex-wrap: wrap; justify-content: center; gap: 22px; margin-top: 28px; }
        .social-links a { color: var(--muted); text-decoration: none; font-size: .9rem; font-weight: 600; }
        .social-links a:hover { color: var(--text); }
        .site-footer { padding: 26px 0; border-top: 1px solid var(--line); color: #7f8ba0; font-size: .84rem; }
        .footer-inner { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
        .footer-inner strong { color: #dce2ed; }

        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .65s ease, transform .65s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        @media (max-width: 900px) {
            .hero-grid { grid-template-columns: 1fr .75fr; gap: 25px; }
            .projects-grid { grid-template-columns: repeat(2, 1fr); }
            .about-grid { gap: 35px; }
            .nav-links { gap: 18px; }
        }
        @media (max-width: 700px) {
            .container { width: min(100% - 34px, 560px); }
            .section { padding: 78px 0; }
            .menu-toggle { display: inline-grid; place-items: center; position: relative; z-index: 102; }
            .nav-links {
                display: none; position: fixed; inset: 0; z-index: 101;
                background: rgba(8,11,18,.98); flex-direction: column; justify-content: center; gap: 28px;
            }
            .nav-links.open { display: flex; }
            .nav-links a { font-size: 1.2rem; }
            .hero-grid { grid-template-columns: 1fr; padding-block: 76px 60px; }
            .hero h1 { font-size: clamp(3rem, 14vw, 5rem); }
            .hero-visual { min-height: 360px; margin-top: 10px; }
            .chip-one { left: 0; }
            .chip-two { right: 0; }
            .trust-inner { justify-content: flex-start; gap: 12px 24px; }
            .services-grid, .projects-grid, .about-grid { grid-template-columns: 1fr; }
            .about-grid { gap: 28px; }
            .about-panel { min-height: 250px; }
            .project-art { min-height: 205px; }
            .footer-inner { flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>
<header class="site-header" id="siteHeader">
    <div class="container nav">
        <a class="brand" href="#home" aria-label="<?= e($profile['brand']) ?> home">
            <span class="brand-mark">N</span>
            <span class="brand-name">NEXBYTE TECH<span>.</span></span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Open navigation" aria-expanded="false" aria-controls="navLinks">☰</button>

        <nav class="nav-links" id="navLinks" aria-label="Main navigation">
            <a href="#home">Home</a>
            <a href="#services">Services</a>
            <a href="#work">Projects</a>
            <a href="#about">About</a>
            <a class="nav-cta" href="#contact">Let's talk <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>

<main>
    <section class="hero" id="home">
        <div class="container hero-grid">
            <div class="hero-content">
                <div class="availability"><i></i> Open to selected projects and collaborations</div>
                <span class="eyebrow">Developer · Designer · Digital creative</span>
                <h1>Ideas into <span class="gradient-text">digital experiences.</span></h1>
                <p class="hero-copy">
                    Hi, I'm <?= e($profile['name']) ?>. I build websites, create visual designs
                    and develop practical digital solutions that help businesses move forward.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#work">Explore my work <span aria-hidden="true">↗</span></a>
                    <a class="btn btn-secondary" href="#contact">Work with me</a>
                </div>
                <p class="hero-note">Independent creative professional <strong>— building with Nexbyte.</strong></p>
            </div>

            <div class="hero-visual" aria-label="Personal profile visual">
                <div class="orbit"></div>
                <div class="float-chip chip-one">✦ Creative thinking</div>
                <div class="float-chip chip-two">⌘ Development</div>
                <div class="profile-card">
                 
                   <img src="profile.png"
     alt="Portrait of <?= e($profile['name']) ?>"
     onerror="this.style.display='none'">
                    <div class="profile-caption">
                        <strong><?= e($profile['name']) ?></strong>
                        <span>Founder · <?= e($profile['brand']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="trust-strip">
        <div class="container trust-inner">
            <span><strong>Web</strong> development</span>
            <span><strong>Graphic</strong> design</span>
            <span><strong>Digital</strong> solutions</span>
            <span><strong>Business</strong> support</span>
        </div>
    </div>

    <section class="section" id="services">
        <div class="container">
            <span class="eyebrow">What I do</span>
            <h2>Creative thinking.<br><span class="gradient-text">Practical solutions.</span></h2>
            <p class="section-intro">I bring creative and technical skills together to help individuals and businesses build a stronger digital presence.</p>

            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <article class="service-card reveal">
                        <div class="service-top"><span><?= e($service['number']) ?></span><span>↗</span></div>
                        <h3><?= e($service['title']) ?></h3>
                        <p><?= e($service['description']) ?></p>
                        <div class="service-tags"><?= e($service['tags']) ?></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section work-section" id="work">
        <div class="container">
            <span class="eyebrow">Selected work</span>
            <h2>Projects I've been <span class="gradient-text">working on.</span></h2>
            <p class="section-intro">A selection of web and digital projects. Some are ongoing, so project status and live links are shown honestly.</p>

            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                    <article class="project-card reveal">
                        <div class="project-art <?= e($project['visual']) ?>">
                            <span class="project-label"><?= e($project['status']) ?></span>
                            <span class="project-monogram"><?= e($project['initials']) ?></span>
                        </div>
                        <div class="project-info">
                            <span class="project-type"><?= e($project['type']) ?></span>
                            <h3><?= e($project['name']) ?></h3>
                            <p><?= e($project['description']) ?></p>
                            <div class="project-stack"><?= e($project['stack']) ?></div>
                            <?php if (!empty($project['url'])): ?>
                                <a class="project-link" href="<?= e($project['url']) ?>" target="_blank" rel="noopener noreferrer">Visit website ↗</a>
                            <?php else: ?>
                                <span class="project-link">Project details available on request</span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" id="about">
        <div class="container about-grid">
            <div class="about-panel reveal">
                <span class="eyebrow">A little about me</span>
                <div class="about-monogram">CW.</div>
                <p>One person bringing design, development and technology together.</p>
            </div>
            <div class="about-copy reveal">
                <span class="eyebrow">The person behind Nexbyte</span>
                <h2>I'm <?= e($profile['name']) ?>.</h2>
                <p>
                    I'm an ICT professional with an interest in <strong>web development, graphic design
                    and practical technology solutions</strong>. I enjoy turning ideas into useful digital
                    experiences, learning new tools and solving problems through technology.
                </p>
                <p>
                    Through <strong><?= e($profile['brand']) ?></strong>, I'm building a creative technology
                    brand that brings development and design services together for businesses and individuals.
                </p>
                <h3 style="font-size:1.05rem; margin:28px 0 0;">Tools & technologies</h3>
                <div class="skills">
                    <?php foreach ($skills as $skill): ?>
                        <span class="skill"><?= e($skill) ?></span>
                    <?php endforeach; ?>
                </div>
                <p class="about-footnote">My portfolio will grow as I complete more projects and expand my skills.</p>
            </div>
        </div>
    </section>

    <section class="section" id="contact">
        <div class="container">
            <div class="contact-wrap reveal">
                <span class="eyebrow">Have a project in mind?</span>
                <h2>Let's make something <span class="gradient-text">meaningful.</span></h2>
                <p>Tell me what you're planning, what challenge you're facing or what you'd like to build. Let's talk about the next step.</p>
                <div class="contact-actions">
                    <a class="btn btn-primary" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Message me on WhatsApp ↗</a>
                    <a class="btn btn-secondary" href="mailto:<?= e($profile['email']) ?>">Send me an email</a>
                </div>
                <div class="social-links">
                    <?php if (!empty($profile['linkedin'])): ?>
                        <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
                    <?php endif; ?>
                    <?php if (!empty($profile['github'])): ?>
                        <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
                    <?php endif; ?>
                    <a href="mailto:<?= e($profile['email']) ?>">Email</a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <span>© <?= date('Y') ?> <strong><?= e($profile['name']) ?></strong>. All rights reserved.</span>
        <span>Personal portfolio · Powered by <strong><?= e($profile['brand']) ?></strong></span>
    </div>
</footer>

<script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    const siteHeader = document.getElementById('siteHeader');

    menuToggle.addEventListener('click', () => {
        const isOpen = navLinks.classList.toggle('open');
        document.body.classList.toggle('menu-open', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
        menuToggle.textContent = isOpen ? '×' : '☰';
    });

    navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('open');
            document.body.classList.remove('menu-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Open navigation');
            menuToggle.textContent = '☰';
        });
    });

    window.addEventListener('scroll', () => {
        siteHeader.classList.toggle('scrolled', window.scrollY > 12);
    }, { passive: true });

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal').forEach(element => revealObserver.observe(element));
</script>
</body>
</html>
