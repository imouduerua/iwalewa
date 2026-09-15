// Minimal site script placeholder
// Prevents 404s and exposes a few small helpers used across templates.
(function () {
  // Safe console helpers
  if (typeof window.console === "undefined") {
    window.console = {
      log: function () {},
      warn: function () {},
      error: function () {},
    };
  }

  // DOM ready helper
  function onReady(fn) {
    if (document.readyState === "loading")
      document.addEventListener("DOMContentLoaded", fn);
    else fn();
  }

  // Simple toggle helper: elements with [data-toggle-target] will toggle class 'show' on the target selector
  function initToggles() {
    document.querySelectorAll("[data-toggle-target]").forEach(function (btn) {
      btn.addEventListener("click", function (e) {
        var sel = btn.getAttribute("data-toggle-target");
        if (!sel) return;
        var el = document.querySelector(sel);
        if (!el) return;
        el.classList.toggle("show");
      });
    });
  }

  // Expose small API
  onReady(function () {
    try {
      initToggles();
    } catch (e) {
      console.warn("initToggles failed", e);
    }
  });

  window.iwalewa = window.iwalewa || {};
  window.iwalewa.onReady = onReady;

  function createAffiliatePopupStyle() {
    if (document.getElementById("iwalewa-affiliate-popup-style")) return;
    var style = document.createElement("style");
    style.id = "iwalewa-affiliate-popup-style";
    style.textContent =
      "\n" +
      ".iwalewa-popup-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.55); backdrop-filter: blur(2px); z-index: 9998; opacity: 0; transition: opacity .25s ease; }\n" +
      ".iwalewa-popup-backdrop.show { opacity: 1; }\n" +
      ".iwalewa-popup-card { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0.95); width: min(520px, calc(100% - 32px)); max-width: 520px; background: #ffffff; border-radius: 22px; padding: 28px 26px; box-shadow: 0 26px 80px rgba(0,0,0,0.18); z-index: 9999; opacity: 0; transition: opacity .25s ease, transform .25s ease; }\n" +
      ".iwalewa-popup-card.show { opacity: 1; transform: translate(-50%, -50%) scale(1); }\n" +
      ".iwalewa-popup-card h2 { margin: 0 0 0.65rem; font-size: 1.55rem; line-height: 1.2; }\n" +
      ".iwalewa-popup-card p { margin: 0 0 1rem; color: #4b4b4b; font-size: 0.98rem; line-height: 1.6; }\n" +
      ".iwalewa-popup-card .iwalewa-popup-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: flex-end; margin-top: 1rem; }\n" +
      ".iwalewa-popup-card .iwalewa-popup-actions a, .iwalewa-popup-card .iwalewa-popup-actions button { border-radius: 999px; padding: 0.8rem 1.3rem; font-weight: 600; border: none; cursor: pointer; }\n" +
      ".iwalewa-popup-card .iwalewa-popup-actions a { background: #292929; color: #fff; text-decoration: none; }\n" +
      ".iwalewa-popup-card .iwalewa-popup-actions button { background: transparent; color: #292929; }\n" +
      ".iwalewa-popup-close { position: absolute; top: 16px; right: 16px; width: 38px; height: 38px; border-radius: 50%; border: 1px solid rgba(0,0,0,0.08); background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 1.1rem; line-height: 1; }\n" +
      "@media (max-width: 576px) { .iwalewa-popup-card { padding: 20px 18px; } .iwalewa-popup-card h2 { font-size: 1.35rem; } }\n";
    document.head.appendChild(style);
  }

  function shouldShowAffiliatePopup() {
    try {
      // During testing, always show; comment this out once working
      return true;
      // Production code (uncomment when stable):
      // var stored = localStorage.getItem("iwalewaAffiliatePopupLastShown");
      // if (!stored) return true;
      // var last = parseInt(stored, 10);
      // if (isNaN(last)) return true;
      // var age = Date.now() - last;
      // return age >= 24 * 60 * 60 * 1000; // show again after 24 hours
    } catch (e) {
      return true;
    }
  }

  function closeAffiliatePopup(popupEl) {
    if (!popupEl) return;
    var overlay = popupEl.querySelector(".iwalewa-popup-backdrop");
    var card = popupEl.querySelector(".iwalewa-popup-card");
    if (overlay) overlay.classList.remove("show");
    if (card) card.classList.remove("show");
    setTimeout(function () {
      if (popupEl.parentNode) popupEl.parentNode.removeChild(popupEl);
    }, 250);
    try {
      localStorage.setItem(
        "iwalewaAffiliatePopupLastShown",
        Date.now().toString(),
      );
    } catch (e) {
      // ignore localStorage failures
    }
  }

  function showAffiliatePopup() {
    if (document.getElementById("iwalewa-affiliate-popup")) return;
    createAffiliatePopupStyle();

    var wrapper = document.createElement("div");
    wrapper.id = "iwalewa-affiliate-popup";
    wrapper.innerHTML =
      '\n      <div class="iwalewa-popup-backdrop"></div>\n      <div class="iwalewa-popup-card">\n        <button class="iwalewa-popup-close" aria-label="Close popup">&times;</button>\n        <h2>New affiliate programme</h2>\n        <p>Earn commission on referred sales today. Share your unique Iwalewa referral link across WhatsApp, social media, or email and get rewarded when customers buy.</p>\n        <div class="iwalewa-popup-actions">\n          <a href="/affiliate">Join the affiliate programme</a>\n          <button type="button" class="iwalewa-popup-close">Not now</button>\n        </div>\n      </div>\n    ';

    document.body.appendChild(wrapper);
    var overlay = wrapper.querySelector(".iwalewa-popup-backdrop");
    var closeButtons = wrapper.querySelectorAll(".iwalewa-popup-close");
    overlay.addEventListener("click", function () {
      closeAffiliatePopup(wrapper);
    });
    closeButtons.forEach(function (button) {
      button.addEventListener("click", function () {
        closeAffiliatePopup(wrapper);
      });
    });
    setTimeout(function () {
      overlay.classList.add("show");
      wrapper.querySelector(".iwalewa-popup-card").classList.add("show");
    }, 50);
  }

  onReady(function () {
    try {
      initToggles();
    } catch (e) {
      console.warn("initToggles failed", e);
    }
    try {
      if (shouldShowAffiliatePopup()) {
        setTimeout(showAffiliatePopup, 1000);
      }
    } catch (e) {
      console.warn("Affiliate popup failed", e);
    }
  });
})();
