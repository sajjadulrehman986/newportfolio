<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="About Sajjad Ur Rehman, creative designer, video editor, motion artist, and AI design creator." />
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
      <a class="brand page-link" href="<?php echo esc_url( sajjad_portfolio_page_url() ); ?>" aria-label="Sajjad home">sajjad</a>
      <nav class="nav" aria-label="Main navigation">
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url() ); ?>">HOME</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'work' ) ); ?>">WORK</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'services' ) ); ?>">SERVICES</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'process' ) ); ?>">PROCESS</a>
        <a class="page-link is-active" href="<?php echo esc_url( sajjad_portfolio_page_url( 'about' ) ); ?>">ABOUT</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">CONTACT</a>
      </nav>
      <a class="pill dark-pill page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">let's create <span>&rarr;</span></a>
    </header>

    <main>
      <section class="info-page section reveal">
        <p class="kicker">ABOUT &mdash; SAJJAD UR REHMAN</p>
        <h1>creative direction for brands, visuals, motion, and digital content.</h1>
        <div class="info-copy">
          <p>I am a multidisciplinary creative with 7+ years of experience across brand design, graphic design, motion graphics, video editing, and AI-powered visual creation.</p>
          <p>My work combines design sense, storytelling, editing rhythm, and new AI tools to create content that looks premium and performs well across digital platforms.</p>
          <a class="pill dark-pill page-link info-action" href="<?php echo esc_url( sajjad_portfolio_page_url( 'cv' ) ); ?>">AI CV <span>&rarr;</span></a>
        </div>
      </section>
    </main>

    <footer class="footer" id="contact">
      <div class="section footer-top"><span>HAVE A BRAND, VIDEO, OR CAMPAIGN IDEA?</span><span>LET'S MAKE IT LOOK PREMIUM.</span></div>
      <div class="section footer-email"><a href="mailto:Sajjadulrehman987@gmail.com">Sajjad<br />ulrehman987<br />@gmail.com</a></div>
    </footer>
    <div class="page-transition" aria-hidden="true"><span class="transition-logo" aria-label="sajjad"><i>s</i><i>a</i><i>j</i><i>j</i><i>a</i><i>d</i></span></div>
    <div class="cursor-ring" aria-hidden="true"><span></span></div>
      <?php wp_footer(); ?>
  </body>
</html>


