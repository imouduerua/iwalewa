<!-- Affiliate Tracking Script -->
<script>
(function() {
    // Check for affiliate code in URL
    const urlParams = new URLSearchParams(window.location.search);
    const affiliateCode = urlParams.get('ref');
    
    if (affiliateCode) {
        // Send to server to store in session
        fetch('/trans/track_affiliate.php?ref=' + encodeURIComponent(affiliateCode), {
            method: 'GET',
            credentials: 'same-origin'
        }).then(r => r.json()).catch(err => console.log('Affiliate tracking initialized'));
        
        // Also store in localStorage for client-side reference
        localStorage.setItem('affiliate_code', affiliateCode);
        
        // Update all product links to include affiliate code
        document.querySelectorAll('a[href*="checkout"], a[href*="cart"], button[data-product-id]').forEach(function(el) {
            const href = el.getAttribute('href');
            if (href && !href.includes('ref=')) {
                const separator = href.includes('?') ? '&' : '?';
                el.setAttribute('href', href + separator + 'ref=' + encodeURIComponent(affiliateCode));
            }
        });
    }
})();
</script>
