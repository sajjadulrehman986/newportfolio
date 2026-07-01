<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Creative case study by Sajjad Ur Rehman covering brand design, graphic design, motion graphics, video editing, and AI-powered visual direction."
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
      <section class="client-page section reveal">
        <p class="kicker">CREATIVE WORK &mdash; SELECTED CASE STUDY</p>
        <h1 id="client-title">VisionForge</h1>
        <div class="client-hero">
          <div>
            <span id="client-year">2026</span>
            <p id="client-summary">
              AI-powered visual direction, brand identity, social graphics, motion assets, and edited campaign content for a modern creator brand.
            </p>
          </div>
        </div>
      </section>

      <section class="ticker client-ticker" aria-label="Client highlights">
        <div class="ticker-track" id="client-ticker-track">
          <span>strategy</span><b>&middot;</b>
          <span>brand identity</span><b>&middot;</b>
          <span>motion graphics</span><b>&middot;</b>
          <span>video editing</span><b>&middot;</b>
          <span>AI design</span><b>&middot;</b>
          <span>social media design</span><b>&middot;</b>
        </div>
      </section>

      <section class="client-details section reveal">
        <div>
          <p class="kicker">SCOPE</p>
          <h2 id="client-scope">brand identity, graphics, motion, video editing, AI design</h2>
        </div>
        <div>
          <p>
            Each case study is built around a clear creative direction, strong visual system, platform-ready assets, and final delivery files prepared for digital campaigns.
          </p>
          <a class="pill outline-pill page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'work' ) ); ?>">back to work</a>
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


