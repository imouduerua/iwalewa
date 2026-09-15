<?php
// This component displays a scrolling ticker warning about fraudulent sites.
?>
<style>
  .scam-ticker {
    background: #ffc107;
    color: #000;
    overflow: hidden;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1051; /* above navbar */
    white-space: nowrap;
    font-size: 0.9rem;
    padding: 8px 0;
  }
  .scam-ticker span {
    display: inline-block;
    padding-left: 100%;
    animation: scroll-left 90s linear infinite;
  }
  @keyframes scroll-left {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
  }
</style>
<div class="scam-ticker">
  <span><strong>FRAUD ALERT – IDENTITY THEFT & IMPERSONATION.</strong> We have been alerted that individuals are fraudulently using the name “Iwalewa” / “IWALEWA artgallery” and falsely claiming affiliation with Caterpillar Inc. under a so-called “Art Acquisition & Exhibition Programme (2024–2029).” Please be advised: We are NOT affiliated with any Caterpillar acquisition program. We do NOT conduct business through unsolicited WhatsApp or informal messages promising instant payments. The following numbers have been reported for fraudulent activity: +2347064150843, +2348165541569. Any request for banking details, payments, or sensitive information under these claims is a scam. This is a case of identity theft, impersonation, and attempted financial fraud. We hereby urge all artists, collectors, and partners to: *Verify identities through official channels *Be cautious of unsolicited corporate acquisition offers *Report suspicious messages immediately. We have reported this matter to the appropriate authorities and will pursue further action as necessary. Please share to protect others in the creative community.— Iwalewa Gallery of Arts</span>
</div>
<script>
  // adjust body padding so content does not sit under fixed ticker
  document.addEventListener('DOMContentLoaded', function(){
    var ticker = document.querySelector('.scam-ticker');
    if(ticker){
      var height = ticker.offsetHeight;
      document.body.style.paddingTop = height + 'px';
      // shift fixed header down by same amount
      var header = document.querySelector('nav.navbar.fixed-top');
      if(header){
        header.style.top = height + 'px';
      }
    }
  });
</script>
