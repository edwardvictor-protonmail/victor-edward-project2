<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Victor Edward - Laravel developer and digital product designer.">
    <title>Victor Edward | Developer &amp; Designer</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|space-grotesk:500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <nav class="nav shell" aria-label="Main navigation">
            <a class="brand" href="{{ route('welcome') }}" aria-label="Victor Edward home">
                <span>VE</span>
                <strong>Victor Edward</strong>
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="nav-links">
                <span></span><span></span>
                <span class="sr-only">Toggle menu</span>
            </button>

            <div class="nav-links" id="nav-links">
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('projects') }}">Projects</a>
                <a href="{{ route('skills') }}">Skills</a>
                <a class="nav-contact" href="{{ route('contact') }}">Let&rsquo;s talk <span>&nearr;</span></a>
            </div>
        </nav>
    </header>

    <main id="top">
        <section class="hero shell">
            <div class="hero-copy reveal">
                <p class="eyebrow"><span></span> Available for new projects</p>
                <h1>Building digital products with <em>purpose.</em></h1>
                <p class="hero-lede">I’m Victor — a Laravel developer and designer turning complex ideas into thoughtful, fast, and human-centered experiences.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="{{ route('projects') }}">Explore my work <span>&darr;</span></a>
                    <a class="text-link" href="{{ route('contact') }}">Start a conversation <span>&nearr;</span></a>
                </div>
            </div>

            <div class="hero-art reveal" aria-label="Abstract portrait artwork">
                <div class="portrait-frame">
                    <div class="portrait-glow"></div>
                    <div class="portrait-orbit orbit-one"></div>
                    <div class="portrait-orbit orbit-two"></div>
                    <div class="monogram">VE</div>
                    <div class="art-note note-one">Product</div>
                    <div class="art-note note-two">Code</div>
                    <div class="art-note note-three">Design</div>
                </div>
            </div>

            <div class="hero-index" aria-hidden="true">01 / 04</div>
        </section>

        <section class="metrics" aria-label="Career highlights">
            <div class="shell metrics-grid">
                <div><strong>5+</strong><span>Years building</span></div>
                <div><strong>30+</strong><span>Projects shipped</span></div>
                <div><strong>12</strong><span>Happy partners</span></div>
                <div><strong>100%</strong><span>Commitment</span></div>
            </div>
        </section>

        <section class="about section shell" id="about">
            <div class="section-label reveal"><span>01</span> About</div>
            <div class="about-grid">
                <h2 class="reveal">I make the complicated feel <em>simple.</em></h2>
                <div class="about-copy reveal">
                    <p>I blend strategy, interface design, and robust engineering to create products that people enjoy using.</p>
                    <p>My approach is collaborative and detail-led: understand the real problem, prototype the direction, then build it with care.</p>
                    <a class="text-link" href="{{ route('about') }}">More about my approach <span>&nearr;</span></a>
                </div>
            </div>
        </section>

        <section class="work section" id="work">
            <div class="shell">
                <div class="section-heading reveal">
                    <div class="section-label"><span>02</span> Selected work</div>
                    <h2>Recent projects</h2>
                </div>

                <div class="project-list">
                    <article class="project-card project-orange reveal">
                        <div class="project-preview">
                            <div class="browser-window">
                                <div class="browser-bar"><i></i><i></i><i></i></div>
                                <div class="dashboard">
                                    <aside><b></b><i></i><i></i><i></i><i></i></aside>
                                    <div class="dashboard-main">
                                        <div class="dash-top"><span></span><b></b></div>
                                        <div class="chart-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="project-info">
                            <p>01 / Web application</p>
                            <h3>Pulse Analytics</h3>
                            <span>Laravel &bull; Vue &bull; Data visualization</span>
                            <a href="{{ route('projects') }}" aria-label="View Pulse Analytics project">&nearr;</a>
                        </div>
                    </article>

                    <article class="project-card project-ink reveal">
                        <div class="project-preview">
                            <div class="phone phone-left">
                                <div class="phone-notch"></div>
                                <div class="phone-screen"><span>Good morning</span><b>$12,480</b><i></i><i></i><i></i></div>
                            </div>
                            <div class="phone phone-right">
                                <div class="phone-notch"></div>
                                <div class="phone-screen"><span>Balance</span><b>$8,240</b><i></i><i></i><i></i></div>
                            </div>
                        </div>
                        <div class="project-info">
                            <p>02 / Mobile product</p>
                            <h3>North Finance</h3>
                            <span>UX strategy &bull; Prototyping &bull; Laravel</span>
                            <a href="{{ route('projects') }}" aria-label="View North Finance project">&nearr;</a>
                        </div>
                    </article>

                    <article class="project-card project-cobalt reveal">
                        <div class="project-preview">
                            <div class="editor-card">
                                <div class="editor-sidebar"><i></i><i></i><i></i></div>
                                <div class="editor-main">
                                    <span></span><span></span><span></span><span></span>
                                    <b></b>
                                </div>
                            </div>
                        </div>
                        <div class="project-info">
                            <p>03 / SaaS platform</p>
                            <h3>Studio Workflow</h3>
                            <span>Livewire &bull; Alpine.js &bull; Product design</span>
                            <a href="{{ route('projects') }}" aria-label="View Studio Workflow project">&nearr;</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="experience section shell" id="experience">
            <div class="section-label reveal"><span>03</span> Capabilities</div>
            <div class="experience-grid">
                <h2 class="reveal">Skills shaped by <em>experience.</em></h2>
                <div class="skill-list reveal">
                    <div><span>01</span><strong>Product design</strong><p>Research, UX/UI, design systems</p></div>
                    <div><span>02</span><strong>Full-stack development</strong><p>Laravel, PHP, JavaScript, APIs</p></div>
                    <div><span>03</span><strong>Creative direction</strong><p>Brand strategy, visual identity, content</p></div>
                </div>
            </div>
        </section>

        <section class="contact section" id="contact">
            <div class="shell contact-inner reveal">
                <p class="eyebrow"><span></span> Have a project in mind?</p>
                <h2>Let&rsquo;s make something <em>great.</em></h2>
                <a class="button button-light" href="mailto:hello@victoredward.dev">hello@victoredward.dev <span>&nearr;</span></a>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="shell footer-inner">
            <a class="brand footer-brand" href="#top"><span>VE</span><strong>Victor Edward</strong></a>
            <p>&copy; <span id="year"></span> Victor Edward</p>
            <div class="socials">
                <a href="#">LinkedIn</a>
                <a href="#">GitHub</a>
                <a href="#">Instagram</a>
            </div>
        </div>
    </footer>
</body>
</html>
