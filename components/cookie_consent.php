


<!-- Modern Cookie Consent Banner using Bootstrap classes -->
<div id="cookieConsentBar" class="position-fixed bottom-0 start-50 translate-middle-x bg-dark text-white rounded-4 shadow-lg p-4 p-md-4 p-sm-3 w-100 w-md-75 w-lg-50" style="display:none; z-index:99999; max-width:700px; min-width:320px; font-size:1rem; text-align:left;">
  <div class="cookie-title fw-bold mb-2" style="font-size:1.2rem; letter-spacing:0.01em;">🍪 We Value Your Privacy</div>
  <div class="cookie-desc mb-3" style="font-size:1rem; color:#e0e0e0;">
    We use cookies to personalize your experience, deliver relevant content, and analyze our traffic. By clicking <b>Accept</b>, you agree to our use of cookies for analytics and marketing. You can always review our <a href="./privacy-policy" class="cookie-link text-warning fw-semibold text-decoration-underline" target="_blank" rel="noopener">Privacy Policy</a> for more details.
  </div>
  <div class="cookie-actions d-flex gap-2 flex-wrap">
  <button id="cookieAccept" class="btn fw-bold px-4 py-2 rounded-3" type="button" style="background:linear-gradient(90deg,#e31414,#a21caf);color:#fff;border:none;">Accept</button>
  <button id="cookieReject" class="btn fw-bold px-4 py-2 rounded-3" type="button" style="background:#fff;color:#a21caf;border:2px solid #a21caf;">Reject</button>
  </div>
</div>
<script>
function setCookieConsent(val) {
  localStorage.setItem('cookieConsentSimple', val);
}
function getCookieConsent() {
  return localStorage.getItem('cookieConsentSimple');
}
window.addEventListener('DOMContentLoaded', function() {
  if (!getCookieConsent()) {
    document.getElementById('cookieConsentBar').style.display = 'block';
  }
  document.getElementById('cookieAccept').onclick = function() {
    setCookieConsent('accepted');
    document.getElementById('cookieConsentBar').style.display = 'none';
  };
  document.getElementById('cookieReject').onclick = function() {
    setCookieConsent('rejected');
    document.getElementById('cookieConsentBar').style.display = 'none';
  };
});
</script>
