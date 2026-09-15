<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Css files -->
 <link rel="stylesheet" href="components/mystyles.css">
</head>
<body>

 
<!-- Newsletter Subscription Section -->
<div class="container-fluid px-0" style="background: #f8f9fa;">
  <div class="row justify-content-center align-items-center py-2 mx-0">
    <div class="col-lg-7 col-md-10 col-12 text-center">
      <h2 id="newsletter" class="h6 mb-1 text-dark" style="color:#4f1322!important; font-weight:600; font-size:0.95rem; scroll-margin-top:160px;">Always Stay Updated</h2>
      <p class="mb-2 small" style="font-size:0.85rem;">Subscribe to our newsletter to receive the latest articles, exhibition updates, and exclusive content.</p>
      <form id="newsletter-form" class="row g-1 justify-content-center flex-wrap" method="post" action="components/newsletter.php" autocomplete="off">
        <div class="col-12 col-md-7 mb-1 mb-md-0">
          <input type="email" name="email" class="form-control" style="font-size:0.9rem; padding:.4rem .6rem;" placeholder="Your email address" aria-label="Email address" required>
        </div>
        <div class="col-12 col-md-3">
          <button type="submit" class="btn btn-warning w-100" style="background:linear-gradient(90deg,#e31414,#89374a,#4f1322);border:none; font-size:0.9rem; padding:.4rem 0;">Subscribe</button>
        </div>
        <div class="col-12 mt-2">
          <div id="newsletter-message" class="small"></div>
        </div>
      </form>
      <script>
      document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('newsletter-form');
        var msg = document.getElementById('newsletter-message');
        if (form) {
          form.addEventListener('submit', function(e) {
            e.preventDefault();
            msg.textContent = '';
            msg.className = 'small';
            var formData = new FormData(form);
            // Show loading state
            var btn = form.querySelector('button[type="submit"]');
            var btnText = btn ? btn.textContent : '';
            if (btn) {
              btn.disabled = true;
              btn.textContent = 'Subscribing...';
            }
            fetch('components/newsletter.php', {
              method: 'POST',
              body: formData,
              headers: {
                'X-Requested-With': 'XMLHttpRequest'
              }
            })
            .then(async res => {
              let data;
              let contentType = res.headers.get('content-type') || '';
              if (contentType.includes('application/json')) {
                try {
                  data = await res.json();
                } catch (e) {
                  console.error('JSON parse error:', e);
                  throw new Error('Invalid server response');
                }
              } else {
                let text = await res.text();
                console.warn('Non-JSON response:', text);
                throw new Error('Server did not return JSON.');
              }
              return data;
            })
            .then(data => {
              if (data && data.success) {
                msg.textContent = 'Thank you for subscribing!';
                msg.className = 'small text-success';
                form.reset();
              } else {
                msg.textContent = (data && data.error) ? data.error : 'Subscription failed.';
                msg.className = 'small text-danger';
              }
            })
            .catch((err) => {
              msg.textContent = (err && err.message === 'Server did not return JSON.') ? 'Server error: not returning JSON.' : (err && err.message === 'Invalid server response') ? 'Unexpected server response. Please try again.' : 'Network error. Please try again.';
              msg.className = 'small text-danger';
            })
            .finally(() => {
              if (btn) {
                btn.disabled = false;
                btn.textContent = btnText;
              }
            });
          });
        }
      });
      </script>
    </div>
  </div>
</div>

<!-- Remove the container if you want to extend the Footer to full width. -->
<div class="container-fluid my-5 d-flex align-items-center justify-content-center mb-4 mx-auto">

  <footer class="text-center text-lg-start">
    <!-- Grid container -->
    <div class="container p-2" style="margin-bottom:-10px;">
      <!--Grid row-->
      <div class="row my-1">
        <!--Grid column-->
        <div class="col-lg-4 col-md-6 mb-3 mb-md-0 bg-white">

          <div class="shadow-1-strong d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px; margin-top: -12px;">
            <img src="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" height="100" width="100" alt="" loading="lazy" />
          </div>

          <p class="text-center" style="padding-left: 18px; font-size:0.88rem; margin-top:0.15rem;">Art, Space, statement. <span><a href="admin/dashboarda" class="text-white" style="text-decoration: none;">etc.</a></span></p>

        </div>

        <!--Grid column: Products -->
        <div class="col-lg-4 col-md-6 mb-3 mb-md-0 bg-white">
          <p class="text-uppercase mb-2" style="font-size:0.85rem;"><b>Products</b></p>

          <ul class="list-unstyled">
            <li class="mb-1">
              <a href="gadgets" style="text-decoration: none;" class="text-dark">Custodian picks</a>
            </li>
            <li class="mb-1">
              <a href="agric" style="text-decoration: none;" class="text-dark">Original Paintings</a>
            </li>
          </ul>
        </div>
        <!--Grid column-->
        <div class="col-lg-4 col-md-6 mb-3 mb-md-0 bg-white">
          <p class="text-uppercase mb-2" style="font-size:0.85rem;"><b>Quick Links</b></p>

          <ul class="list-unstyled">
            <li class="mb-1">
              <a href="https://iwalewagallery.com/blog" style="text-decoration: none;" class="text-dark">Blog</a>
            </li>
            <li class="mb-1">
              <a href="https://iwalewagallery.com/artists" style="text-decoration: none;" class="text-dark">Artist</a>
            </li>
            <li class="mb-1">
              <a href="https://iwalewagallery.com/about" style="text-decoration: none;" class="text-dark">About us</a>
            </li>
            <li class="mb-1">
              <a href="https://iwalewagallery.com/art-fairs" style="text-decoration: none;" class="text-dark">Fairs & Events</a>
            </li>
            <li class="mb-1">
              <a href="https://iwalewagallery.com/affiliate" style="text-decoration: none;" class="text-dark">Affiliate Programme</a>
            </li>
          </ul>
        </div>
      </div>
      <!-- Addresses row: appear inline on md+ screens -->
      <div class="row mt-2" style="font-size:0.85rem;">
        <div class="col-12 col-md-3 text-center text-md-start mb-2 mb-md-0">
          <p class="mb-1 text-uppercase" style="font-size:0.85rem;"><b>Head Office</b></p>
          <p class="mb-0"><i class="bi bi-house-door-fill"></i> 29A Chris Madueke Street, Lekki Phase 1, Lekki, Lagos, Nigeria.</p>
        </div>
        <div class="col-12 col-md-3 text-center mb-2 mb-md-0">
          <p class="mb-1 text-uppercase" style="font-size:0.85rem;"><b>London Office</b></p>
          <p class="mb-0"><i class="bi bi-geo-alt-fill"></i> Yard A Charfleet Close, Charfleet Industrial Estate, Canvey Island, SS80PW, United Kingdom</p>
        </div>
        <div class="col-12 col-md-3 text-center mb-2 mb-md-0">
          <p class="mb-1 text-uppercase" style="font-size:0.85rem;"><b>Texas Office</b></p>
          <p class="mb-0"><i class="bi bi-geo-alt-fill"></i> 325 N Saint Paul St, Suite 3100 Dallas, TX. 75201</p>
        </div>
        <div class="col-12 col-md-3 text-center text-md-end">
          <p class="mb-1 text-uppercase" style="font-size:0.85rem;"><b>New York Office</b></p>
          <p class="mb-0"><i class="bi bi-geo-alt-fill"></i> 136 Madison Avenue, 6th Floor New York, New York 10016</p>
        </div>
      </div>
    </div><hr>

     <!-- <div class="d-flex justify-content-center align-items-center mb-4" style="font-size: 25px;">
      <label class="me-2 mb-0">Subscribe to Newsletters, lastest Products, Fairs and Events.</label>
      <input type="email" class="form-control w-auto" placeholder="Email Address" style="min-width:200px;">
      </div> -->
    <!-- Copyright -->
    <div class="p-2 row text-white align-items-center text-center" style="background-image: linear-gradient(to right, #e31414, #89374a, #4f1322);">
      <div class="w-100">
      <b>
        <p class="mb-0" style="font-size:0.92rem;">
          Copyright &copy;<span id="demo"><?php echo date('Y'); ?></span> Iwalewa Gallery of Arts. All Rights Reserved
        </p>
      </b>
      <div class="mt-1">
        <small class="text-white" style="font-size:0.68rem;">
          <a href="/privacy-policy" class="text-white" style="text-decoration: none; opacity:0.95;">Privacy Policy</a>
          &nbsp;|&nbsp;
          <a href="/terms-of-use" class="text-white" style="text-decoration: none; opacity:0.95;">Terms of Use</a>
          &nbsp;|&nbsp;
          <a href="/disclaimer" class="text-white" style="text-decoration: none; opacity:0.95;">Disclaimer</a>
          &nbsp;|&nbsp;
          <a href="/returns-policy" class="text-white" style="text-decoration: none; opacity:0.95;">Returns &amp; Refunds</a>
        </small>
      </div>
      </div>
    </div>
    <!-- <div>
      <p class="text-center text-dark mb-0">...designed With <i class="bi bi-heart-fill text-danger"></i> by <a href="https://www.linkedin.com/in/emma-imoudu-b2053b203/" class="text-danger">Erua Imoudu Emma</a> for <a>Iwalewa Gallery of Arts</a>.</p>
    </div> -->
    <!-- Copyright -->
  </footer>








  
 <script src="components/myScript.js"></script>
 <script>
   function scrollNewsletterHash() {
     if (!location.hash) return;
     var id = location.hash.replace('#', '');
     if (!id) return;
     var el = document.getElementById(id);
     if (!el) return;
     var header = document.querySelector('.navbar, .fixed-top, header');
     var headerHeight = header ? header.getBoundingClientRect().height : 0;
     var offset = Math.max(headerHeight, 100) + 20;
     var top = window.pageYOffset + el.getBoundingClientRect().top - offset;
     window.scrollTo({ top: top, behavior: 'smooth' });
   }
   window.addEventListener('load', function() {
     setTimeout(scrollNewsletterHash, 100);
   });
   window.addEventListener('hashchange', function() {
     setTimeout(scrollNewsletterHash, 50);
   });
 </script>

</body>
</html>
<!-- 22230180510 -->