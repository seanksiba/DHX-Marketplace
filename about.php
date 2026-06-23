<?php
$body_class = 'page-about';
$page_title = 'Our Story — About DHX | Diski Heritage Exchange';

include 'includes/header.php';

// Dynamically compute the local XAMPP subfolder host structure to prevent broken asset paths
$local_protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$local_root_url = $local_protocol . $_SERVER['HTTP_HOST'] . '/dhx-marketplace/';
?>

<main class="about-master-canvas">
    
    <!-- 🟩 FIXED: Title container configured for perfect center alignment -->
    <header class="about-hero-header" style="text-align: center !important;">
        <h1 class="page-title" style="text-align: center !important; width: 100%;">ABOUT DHX</h1>
    </header>

    <div class="about-story-timeline">

        <!-- 👕 Section 1: Our Story (bafana_fire.png) -->
        <section class="story-section section-our-story">
            <div class="story-text-column">
                <h2>Our Story: Born from the Pitch</h2>
                <div class="story-body-content">
                    <p class="section-intro-text">Every jersey tells a story. It’s the late-minute winner, the classic derby, the generational talent, and the absolute roar of the stadium. For us, football, cricket and rugby aren't just games—they are a heritage.</p>
                    <p><strong>But for too long, finding authentic, vintage sports apparel online has felt like a gamble.</strong> Fans have had to navigate shady forums, risk counterfeit gear, and deal with complicated tech platforms just to find that one classic piece of history.</p>
                    <p>Diski Heritage Exchange (DHX) was born to change that. We are a dedicated Peer-to-Peer (C2C) marketplace built by fans, for fans. We bridge the gap between the golden eras of sport and the modern community, creating a dedicated home where vintage sportswear can be safely traded, celebrated, and preserved.</p>
                </div>
            </div>
            <div class="story-image-frame">
                <img src="assets/images/bafana_fire.png" alt="South African stadium stands with fire and flags">
            </div>
        </section>

        <!-- 👕 Section 2: Why We Exist (sa_flag.png) -->
        <section class="story-section section-why-exist">
            <div class="story-image-frame">
                <img src="assets/images/sa_flag.png" alt="Johannesburg inner-city architecture with South African flag mural">
            </div>
            <div class="story-text-column">
                <h2>Why We Exist</h2>
                <h3 class="section-sub-banner">We believe that owning a piece of sports history shouldn't be a luxury, nor should it be a risk.</h3>
                <div class="story-body-content">
                    <p class="logic-header"><strong>DHX exists to:</strong></p>
                    <ul class="design-list">
                        <li>Preserve the Culture: Keeping the legacy of iconic sports apparel alive and passing it on to the next generation of fans.</li>
                        <li>Empower the Community: Giving everyday collectors, casual fans, and local sellers a direct, fair space to connect and trade.</li>
                        <li>Simplify the Hustle: Taking the confusion out of online buying and selling so you can focus entirely on the love of the game.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 👕 Section 3: Our Core Promise (stress_shop.png) -->
        <section class="story-section section-core-promise">
            <div class="story-text-column">
                <h2>Our Core Promise: Trust &amp; Safety First</h2>
                <div class="story-body-content">
                    <p class="section-intro-text">We know that trading online requires a leap of faith. That is why empathy, safety, and transparency are at the very heart of everything we do. We don't just host a platform; we look out for our community.</p>
                    <div class="promise-badge-container">
                        <span class="promise-badge">⭐ The DHX Trust Guarantee</span>
                    </div>
                    <ul class="design-list">
                        <li><strong>Zero-Tolerance for Scams:</strong> We are continuously building and refining secure verification and payment processes to ensure you get exactly what you paid for.</li>
                        <li><strong>Human-Centric Guardrails:</strong> If something doesn't feel right, we step in. You aren't just dealing with an automated system; you have a team that cares about your peace of mind.</li>
                    </ul>
                </div>
            </div>
            <div class="story-image-frame">
                <img src="assets/images/stress_shop.png" alt="Stress off, shopping on graphic toggle layout">
            </div>
        </section>

        <!-- 👕 Section 4: Tech for Everyone (grootman.png) -->
        <section class="story-section section-tech">
            <div class="story-image-frame">
                <img src="assets/images/grootman.png" alt="Elderly man smiling while interacting with a smartphone device">
            </div>
            <div class="story-text-column">
                <h2>Tech for Everyone<br>(No Experience Required)</h2>
                <div class="story-body-content">
                    <p class="section-intro-text">The digital world moves fast, but we refuse to leave anyone behind. Whether you are a tech-savvy collector or someone who just wants to sell an old jersey sitting in the back of your closet, DHX is built for you.</p>
                    <ul class="design-list">
                        <li><strong>Simple by Design:</strong> We intentionally design our platform to be clean, straightforward, and free of confusing jargon. If you can send a text message, you can use DHX.</li>
                        <li><strong>Accessible to All Walks of Life:</strong> We believe everyone deserves a seat at the table. Our user interface is crafted to guide you step-by-step, ensuring a stress-free experience from listing to payout.</li>
                    </ul>
                </div>
            </div>
        </section>

    </div>

    <section class="join-cta-section">
        <div class="join-cta-content">
            <h2>Join the Exchange</h2>
            <p>Whether you’re hunting for a rare 90s classic, clearing out your archive, or just passing through to appreciate the history—welcome to the family. DHX is more than a marketplace. It’s where the South African culture lives.</p>
            
            <!-- Redirects users cleanly straight back to the homepage -->
            <a href="index.php" class="cta-button">
                <span>EXPLORE THE MARKETPLACE</span>
            </a>
            
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>