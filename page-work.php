<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Selected brand design, motion graphics, video editing, and AI design case studies by Sajjad Ur Rehman."
    />
    <meta name="theme-color" content="#ebe9e4" />
    <script>
      if (sessionStorage.getItem("pageTransition") === "active") {
        document.documentElement.classList.add("is-page-entering");
      }
    </script>
      <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header class="site-header">
      <a class="brand page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( '', 'home' ) ); ?>" aria-label="Sajjad home">sajjad</a>
      <nav class="nav" aria-label="Main navigation">
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url() ); ?>">HOME</a>
        <a class="page-link is-active" href="<?php echo esc_url( sajjad_portfolio_page_url( 'work' ) ); ?>">WORK</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'services' ) ); ?>">SERVICES</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'process' ) ); ?>">PROCESS</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'about' ) ); ?>">ABOUT</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">CONTACT</a>
      </nav>
      <a class="pill dark-pill page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">let's create <span>&rarr;</span></a>
    </header>

    <main>
      <section class="work-page section reveal">
        <div class="section-meta">
          <span>ALL WORK &mdash; CREATIVE CASE STUDIES</span>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( '', 'studies' ) ); ?>">back to selected &rarr;</a>
        </div>
        <div class="work-page-title">
          <h1>selected visual systems.</h1>
          <p>
            Brand identity, graphic design, motion graphics, video editing, and AI-driven campaign visuals built for modern digital platforms.
          </p>
        </div>
      </section>

      <section class="case-collage section reveal" aria-label="All case studies">
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'visionforge', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-orbit" aria-hidden="true">
            <i></i><i></i><i></i>
          </span>
          <span class="case-meta">01 / 2026 / AI brand campaign</span>
          <strong>VisionForge</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'framelab', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-kelp" aria-hidden="true">
            <i></i><i></i>
          </span>
          <span class="case-meta">02 / 2026 / video editing system</span>
          <strong>FrameLab</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'orbit-studio', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-type" aria-hidden="true">
            <i>aa</i><i>os</i><i>12</i>
          </span>
          <span class="case-meta">03 / 2025 / visual identity</span>
          <strong>Orbit Studio</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'pixelhaus', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-forma" aria-hidden="true">
            <i></i><i></i><i></i>
          </span>
          <span class="case-meta">04 / 2025 / launch graphics</span>
          <strong>PixelHaus</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'motionmint', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-arable" aria-hidden="true">
            <i></i><i></i>
          </span>
          <span class="case-meta">05 / 2025 / motion package</span>
          <strong>MotionMint</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'novagrid', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-night" aria-hidden="true">
            <i></i><i></i><i></i>
          </span>
          <span class="case-meta">06 / 2024 / AI ad visuals</span>
          <strong>NovaGrid</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'mediacraft', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-parc" aria-hidden="true">
            <i></i><i></i><i></i>
          </span>
          <span class="case-meta">07 / 2024 / social media design</span>
          <strong>MediaCraft</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'brandnest', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-mira" aria-hidden="true">
            <i></i><i></i>
          </span>
          <span class="case-meta">08 / 2024 / brand refresh</span>
          <strong>BrandNest</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'creativebay', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-haven" aria-hidden="true">
            <i></i><i></i><i></i>
          </span>
          <span class="case-meta">09 / 2023 / content direction</span>
          <strong>CreativeBay</strong>
          <small>view case study &rarr;</small>
        </a>
        <a class="case-tile page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'designroom', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
          <span class="case-thumb thumb-sable" aria-hidden="true">
            <i></i><i></i>
          </span>
          <span class="case-meta">10 / 2023 / design system</span>
          <strong>DesignRoom</strong>
          <small>view case study &rarr;</small>
        </a>
      </section>

      <section class="work-testimonial reveal" aria-label="Client testimonials">
        <div class="section section-meta">
          <span>TESTIMONIALS &mdash; CLIENT WORDS</span>
        </div>
        <div class="testimonial-row">
          <article class="testimonial-card">
            <h2>Amir Khan</h2>
            <div class="testimonial-copy">
              <span>Nova Studio</span>
              <p>
                Sajjad turned our scattered ideas into a clean visual system. The designs, motion, and final edits felt premium from the first preview.
              </p>
            </div>
            <small>client testimonial</small>
          </article>
          <article class="testimonial-card">
            <h2>Sarah Malik</h2>
            <div class="testimonial-copy">
              <span>Urban Edge</span>
              <p>
                The motion graphics and reel edits were sharp, clean, and easy to use across every platform. The whole process felt smooth.
              </p>
            </div>
            <small>client testimonial</small>
          </article>
          <article class="testimonial-card">
            <h2>Ali Raza</h2>
            <div class="testimonial-copy">
              <span>PixelCraft</span>
              <p>
                He gave our launch visuals a stronger direction and delivered assets that looked consistent, polished, and ready to publish.
              </p>
            </div>
            <small>client testimonial</small>
          </article>
        </div>
      </section>
    </main>

    <footer class="footer" id="contact">
      <div class="section footer-top">
        <span>HAVE A BRAND, VIDEO, OR CAMPAIGN IDEA?</span>
        <span>LET'S MAKE IT LOOK PREMIUM.</span>
      </div>
      <div class="section footer-email">
        <a href="mailto:Sajjadulrehman987@gmail.com">Sajjad<br />ulrehman987<br />@gmail.com</a>
      </div>
      <div class="section footer-links">
        <div>
          <h3>NAVIGATE</h3>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'work' ) ); ?>">work</a>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'services' ) ); ?>">services</a>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'process' ) ); ?>">process</a>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">email</a>
        </div>
        <div id="studio">
          <h3>STUDIO</h3>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'about' ) ); ?>">about</a>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( '', 'clients' ) ); ?>">clients</a>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">contact</a>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'work' ) ); ?>">portfolio</a>
        </div>
        <div>
          <h3>FOLLOW</h3>
          <a href="#">instagram &nearr;</a>
          <a href="#">behance &nearr;</a>
          <a href="#">linkedin &nearr;</a>
          <a href="mailto:Sajjadulrehman987@gmail.com">email &nearr;</a>
        </div>
        <div>
          <h3>NOW</h3>
          <p>Creative Designer & Video Editor for brand design, graphics, motion, and AI-powered visuals.</p>
        </div>
      </div>
      <div class="section footer-bottom">
        <span>SAJJAD UR REHMAN &mdash; CREATIVE DESIGNER & VIDEO EDITOR</span>
        <span>BRAND DESIGN &middot; GRAPHICS &middot; MOTION &middot; AI DESIGN</span>
      </div>
    </footer>

    <div class="page-transition" aria-hidden="true">
      <span class="transition-logo" aria-label="sajjad">
        <i>s</i><i>a</i><i>j</i><i>j</i><i>a</i><i>d</i>
      </span>
    </div>
    <div class="cursor-ring" aria-hidden="true"><span></span></div>
      <?php wp_footer(); ?>
  </body>
</html>


