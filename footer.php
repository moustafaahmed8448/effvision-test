<footer class="main-footer reveal">
    <div class="footer-container">
        
<div class="footer-references"> 
<p class="footer-p"> <strong>REFERENCES: 1.</strong> Key statistics for prostate cancer. American Cancer Society. Updated April 14, 2025.
     <span><a href="https://www.cancer.org/cancer/prostate-cancer/about/key-statistics.html" target="_blank">https://www.cancer.org/cancer/prostate-cancer/about/key-statistics.html</a></span>
     <strong>2.</strong> Clarke H. Rising cases of advanced prostate cancer call for renewed screening focus. Urology Times. 2023;51(3):18. 
     <strong>3.</strong> Cancer stat facts: prostate cancer. National Cancer Institute Surveillance, Epidemiology, and End Results Program. <span><a href="https://seer.cancer.gov/statfacts/html/prost.html" target="_blank">https://seer.cancer.gov/statfacts/html/prost.html</a> </span>
     <strong>4.</strong> Johns Hopkins Medicine. Prostate Cancer Prognosis. Accessed April 14, 2025. <span><a href="https://www.hopkinsmedicine.org/health/conditions-and-diseases/prostate-cancer/prostate-cancer-prognosis" target="_blank">https://www.hopkinsmedicine.org/health/conditions-and-diseases/prostate-cancer/prostate-cancer-prognosis</a></span>
     <strong>5.</strong>Pound CR, Partin AW, Eisenberger MA, Chan DW, Pearson JD, Walsh PC. Natural history 
    of progression after PSA elevation following radical prostatectomy. JAMA. 1999;281(17):1591-1597. </p>
</div>
        <div class="footer-grid">
            
           
            <div class="footer-col footer-branding">
                <div class="footer-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/tolmar.png" alt="Tolmar">
                </div>
                <p class="copyright-year">©2025 Tolmar, Inc. All rights reserved.</p>
                <p class="legal-text">
                Tolmar, ELIGARD, IncreMENtal, and their associated logos are trademarks of the Tolmar group. Third-party  trademarks, product names, and copyrights belong to their respective owners. RUBRACA® is a registered  trademark of pharma& Schweiz GmBH, used under license by Tolmar. This site is intended for use by U.S.  residents only. TPI.2025.eng.4629.v1 06/25
                </p>
            </div>
<div class="footer-grid2"> 
           
            <div class="footer-col footer-offices">
                <h4 class="footer-heading">Corporate Offices</h4>
                <address class="footer-address">
                    <p>485 Half Day Road, Suite 400</p>
                    <p>Buffalo Grove, IL 60089</p>
                 <br>   <p class="phone">1-224-880-5770</p><br> 
                    <p><a href="mailto:info@tolmar.com">info@tolmar.com</a></p>
                </address>
            </div>

          
            <div class="footer-col footer-nav">
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container' => false,
                    'menu_class' => 'footer-menu-list',
                    'fallback_cb' => false,
                ]);
                ?>
            </div>
</div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

<script>
const toggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.main-navigation');

toggle.addEventListener('click', function () {
    toggle.classList.toggle('active');
    nav.classList.toggle('active');
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const reveals = document.querySelectorAll('.reveal');

    const observer = new IntersectionObserver(
        entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target); 
                }
            });
        },
        {
            threshold: 0.15
        }
    );

    reveals.forEach(reveal => observer.observe(reveal));
});
</script>
<script>
document.querySelectorAll('.menu-item-has-children > a').forEach(item => {
    item.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            e.preventDefault();
            this.parentElement.classList.toggle('open');
        }
    });
});
</script>

</body>
</html>
