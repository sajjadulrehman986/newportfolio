<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Creative portfolio of Sajjad Ur Rehman, offering brand design, graphic design, motion graphics, video editing, and AI-powered visual design with 7+ years of experience."
    />
    <meta name="theme-color" content="#ebe9e4" />
    <meta property="og:title" content="Sajjad Ur Rehman - Brand Designer, Video Editor & AI Design Creator" />
    <meta
      property="og:description"
      content="Brand design, graphic design, motion graphics, video editing, and AI-powered visual direction for modern digital brands."
    />
    <meta property="og:type" content="website" />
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
      <a class="brand" href="<?php echo esc_url( sajjad_portfolio_page_url() ); ?>" aria-label="Sajjad home">sajjad</a>
      <nav class="nav" aria-label="Main navigation">
        <a class="is-active" href="<?php echo esc_url( sajjad_portfolio_page_url() ); ?>">HOME</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'work' ) ); ?>">WORK</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'services' ) ); ?>">SERVICES</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'process' ) ); ?>">PROCESS</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'about' ) ); ?>">ABOUT</a>
        <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">CONTACT</a>
      </nav>
      <a class="pill dark-pill page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">let's create <span>&rarr;</span></a>
    </header>

    <main id="home">
      <section class="intro-photo" aria-label="Portrait of Sajjad">
        <img src="<?php echo esc_url( sajjad_portfolio_image_url( 'hero-portrait.jpg' ) ); ?>" alt="Sajjad wearing headphones at a desk" width="1920" height="1072" fetchpriority="high" decoding="async" />
      </section>

      <section class="hero section reveal">
        <p class="kicker">SAJJAD UR REHMAN &mdash; CREATIVE DESIGNER & VIDEO EDITOR</p>
        <div class="hero-title">
          <h1>
            I craft <em>brands</em>, motion, and visuals that tell better <span>stories.</span>
          </h1>
        </div>
        <div class="hero-bottom">
          <p>
            Brand designer, graphic designer, motion artist, video editor, and AI design creator with 7+ years of experience building clean, memorable, and high-impact digital visuals.
          </p>
          <div class="hero-actions">
            <a class="pill dark-pill page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'work' ) ); ?>">view work <span>&rarr;</span></a>
            <a class="pill outline-pill page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'contact' ) ); ?>">let's create</a>
          </div>
        </div>
      </section>

      <section class="ticker" id="services" aria-label="Services">
        <div class="ticker-track">
          <span>BRAND DESIGN</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
          <span>GRAPHIC DESIGN</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
          <span>MOTION GRAPHICS</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
          <span>VIDEO EDITING</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
          <span>AI DESIGN</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
        </div>
      </section>

      <section class="featured section reveal" id="work">
        <div class="section-meta">
          <span>01 &mdash; FEATURED</span>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'visionforge', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">read the case study &rarr;</a>
        </div>
        <article class="feature-card">
          <canvas class="feature-motion" aria-hidden="true"></canvas>
          <div class="feature-orbit" aria-hidden="true">
            <span class="orbit-ring orbit-ring-one"></span>
            <span class="orbit-ring orbit-ring-two"></span>
            <span class="orbit-ring orbit-ring-three"></span>
            <span class="orbit-core"></span>
            <span class="orbit-node orbit-node-one"></span>
            <span class="orbit-node orbit-node-two"></span>
            <span class="orbit-node orbit-node-three"></span>
            <span class="orbit-scan"></span>
            <span class="orbit-panel orbit-panel-one"></span>
            <span class="orbit-panel orbit-panel-two"></span>
          </div>
          <div class="feature-copy">
            <span>CASE STUDY &#8470; 01 &middot; 2026</span>
            <h2>VisionForge &mdash; AI-powered visual campaign for a modern creator brand.</h2>
            <p>A complete visual direction including brand identity, social media graphics, motion assets, edited reels, and AI-generated campaign visuals.</p>
          </div>
        </article>
      </section>

      <section class="selected section reveal" id="studies">
        <div class="section-meta">
          <span>02 &mdash; SELECTED WORK</span>
          <a class="page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'work' ) ); ?>">see everything &rarr;</a>
        </div>
        <div class="work-list">
          <a class="work-row page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'visionforge', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
            <span>01</span>
            <h3>VisionForge &mdash; AI brand campaign and visual identity.</h3>
            <small>AI DESIGN &nearr;</small>
          </a>
          <a class="work-row page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'framelab', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
            <span>02</span>
            <h3>FrameLab &mdash; reels editing and motion graphics package.</h3>
            <small>VIDEO EDITING &nearr;</small>
          </a>
          <a class="work-row page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'pixelhaus', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
            <span>03</span>
            <h3>PixelHaus &mdash; social media graphics and launch creatives.</h3>
            <small>GRAPHIC DESIGN &nearr;</small>
          </a>
          <a class="work-row page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'motionmint', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
            <span>04</span>
            <h3>MotionMint &mdash; animated promo videos and brand motion system.</h3>
            <small>MOTION GRAPHICS &nearr;</small>
          </a>
          <a class="work-row page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'novagrid', 'from' => 'studies' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">
            <span>05</span>
            <h3>NovaGrid &mdash; AI-generated design direction for digital ads.</h3>
            <small>AI DESIGN &nearr;</small>
          </a>
        </div>
      </section>

      <section class="method reveal" id="method">
        <div class="section method-grid">
          <div class="section-meta method-meta">
            <span>03 &mdash; METHOD</span>
          </div>
          <div class="method-copy">
            <h2 class="method-heading">
              <span>Every project starts with <em>clarity.</em></span>
              <span>then design, motion,editing, and polish.</span>
            </h2>
            <div class="method-steps" aria-label="Creative process">
              <span>01. Discover &mdash; understanding the brand, audience, and goal</span>
              <span>02. Direction &mdash; defining the visual style and creative mood</span>
              <span>03. Design &mdash; creating clean, strong, and memorable visuals</span>
              <span>04. Motion &mdash; adding movement, rhythm, and storytelling</span>
              <span>05. Polish &mdash; final edits, exports, and delivery-ready assets</span>
            </div>
            <a class="pill outline-pill page-link" href="<?php echo esc_url( sajjad_portfolio_page_url( 'process' ) ); ?>">start the process</a>
          </div>
        </div>
      </section>

      <section class="portrait section reveal" id="about">
        <div class="portrait-copy">
          <p class="kicker">ABOUT &mdash; SAJJAD</p>
          <h2>creative direction for brands, visuals, motion, and digital content.</h2>
        </div>
        <div class="portrait-text">
          <p>
            I am a multidisciplinary creative with 7+ years of experience across brand design, graphic design, motion graphics, video editing, and AI-powered visual creation.
          </p>
          <p>
            My work combines design sense, storytelling, editing rhythm, and new AI tools to create content that looks premium and performs well across digital platforms.
          </p>
          <a class="pill dark-pill page-link portrait-action" href="<?php echo esc_url( sajjad_portfolio_page_url( 'cv' ) ); ?>">AI CV <span>&rarr;</span></a>
        </div>
      </section>

      <section class="quote section reveal" id="journal">
        <blockquote>
          "he didn't just design visuals &mdash; he gave our brand a complete creative direction."
        </blockquote>
        <cite>AMIR K. &middot; FOUNDER, NOVA STUDIO</cite>
      </section>

      <section class="ticker ticker-small" aria-label="Capabilities">
        <div class="ticker-track reverse">
          <span>VISUAL IDENTITY</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
          <span>SOCIAL CONTENT</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
          <span>LAUNCH CAMPAIGNS</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
          <span>CONTENT CREATION</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
          <span>AI VISUALS</span><svg class="marquee-star" viewBox="0 0 112 112" aria-hidden="true"><path d="m111.547 59.968-50.391-1.406 36.64 34.531-5.155 5.157L58.11 61.61 59.516 112h-7.188l1.407-50.39-34.532 36.64-5.156-5.157 36.64-34.53-50.39 1.405v-7.187l50.39 1.641-36.64-34.61 5.156-5.078 34.532 36.641L52.328.985h7.188l-1.406 50.39 34.53-36.64 5.157 5.077-36.641 34.61 50.39-1.407z"></path></svg>
        </div>
      </section>

      <section class="clients section reveal" id="clients">
        <p class="kicker">04 &mdash; CLIENTS</p>
        <h2>brands and teams I've created for.</h2>
        <div class="client-grid">
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'visionforge', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">Nova Studio</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'framelab', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">Urban Edge</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'pixelhaus', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">PixelCraft</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'motionmint', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">BrandNest</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'novagrid', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">MotionLab</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'orbit-studio', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">FrameWorks</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'visionforge', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">CreativeBay</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'framelab', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">Visionary Co.</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'pixelhaus', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">MediaMint</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'motionmint', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">DesignRoom</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'novagrid', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">Studio Eleven</a>
          <a class="page-link" href="<?php echo esc_url( add_query_arg( array( 'name' => 'orbit-studio', 'from' => 'clients' ), sajjad_portfolio_page_url( 'client' ) ) ); ?>">Orbit Creative</a>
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
          <a href="#clients">clients</a>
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


