<?php
// No authentication required for disclaimer page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disclaimer - Iwalewa Gallery</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Commissioner', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .disclaimer-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
            padding: 50px;
        }
        
        .disclaimer-header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 30px;
        }
        
        .disclaimer-header h1 {
            background: linear-gradient(to right, red, purple);
            -webkit-text-fill-color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .disclaimer-header p {
            color: #666;
            font-size: 15px;
        }
        
        .disclaimer-section {
            margin-bottom: 35px;
        }
        
        .disclaimer-section h2 {
            color: #333;
            font-weight: bold;
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #dc3545;
        }
        
        .disclaimer-section p {
            color: #666;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 12px;
        }
        
        .disclaimer-section ul {
            color: #666;
            font-size: 14px;
            line-height: 1.8;
            margin-left: 20px;
        }
        
        .disclaimer-section li {
            margin-bottom: 10px;
        }
        
        .last-updated {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
        }
        
        .back-button {
            text-align: center;
            margin-top: 40px;
        }
        
        .back-button a {
            background: linear-gradient(to right, red, purple);
            color: white;
            padding: 12px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: opacity 0.2s;
        }
        
        .back-button a:hover {
            opacity: 0.9;
            color: white;
        }
        
        @media (max-width: 768px) {
            .disclaimer-container {
                padding: 30px 20px;
            }
            
            .disclaimer-header {
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="disclaimer-container">
        <div class="disclaimer-header">
            <h1>Disclaimer</h1>
            <p>Iwalewa Gallery - Website & Services</p>
        </div>
        
        <!-- Section 1 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-exclamation-triangle me-2"></i>1. General Disclaimer</h2>
            <p>This website and all content provided by Iwalewa Gallery (hereinafter "Gallery") is provided on an "as is" and "as available" basis without any warranties or representations, express or implied. The Gallery makes no representations or warranties of any kind, whether express or implied, as to the operation of this website or the information, content, or materials contained herein.</p>
            <p>While we strive to maintain accurate and up-to-date information, the Gallery does not warrant the accuracy, completeness, or timeliness of any content on this website.</p>
        </div>
        
        <!-- Section 2 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-image me-2"></i>2. Artwork Information & Descriptions</h2>
            <p>All artwork descriptions, specifications, pricing, and related information are provided for informational purposes only. We:</p>
            <ul>
                <li>Do not guarantee the accuracy or completeness of artwork information</li>
                <li>Do not warrant that descriptions, images, or specifications match actual pieces</li>
                <li>Reserve the right to update, modify, or remove artwork details without notice</li>
                <li>Are not liable for errors, omissions, or inaccuracies in artwork information</li>
                <li>Do not guarantee artwork availability or pricing</li>
            </ul>
            <p style="margin-top: 15px;">For official artwork authentication, condition assessment, or detailed specifications, please contact the Gallery directly.</p>
        </div>
        
        <!-- Section 3 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-lock me-2"></i>3. Intellectual Property Rights</h2>
            <p>All content on this website, including artwork images, descriptions, text, graphics, logos, and design elements are the intellectual property of Iwalewa Gallery or the respective artists. You agree to:</p>
            <ul>
                <li>Not reproduce, distribute, publish, or display any content without explicit written permission</li>
                <li>Not use artwork images or descriptions for commercial purposes</li>
                <li>Not claim ownership or authorship of any artwork or content displayed</li>
                <li>Not create derivative works or modifications of any content</li>
                <li>Not remove or alter any copyright notices or proprietary marks</li>
            </ul>
            <p style="margin-top: 15px;"><strong>Unauthorized use of intellectual property may result in legal action.</strong></p>
        </div>
        
        <!-- Section 4 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-link me-2"></i>4. External Links & Third-Party Content</h2>
            <p>This website may contain links to external websites and third-party content that we do not control or manage. The Gallery:</p>
            <ul>
                <li>Does not endorse, approve, or accept responsibility for external websites or their content</li>
                <li>Is not responsible for the accuracy, legality, or appropriateness of external content</li>
                <li>Does not monitor or evaluate linked websites for security, viruses, or other harmful content</li>
                <li>Is not liable for any damage or loss resulting from your use of external websites</li>
            </ul>
            <p style="margin-top: 15px;">Use external links at your own risk and review their terms of service.</p>
        </div>
        
        <!-- Section 5 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-ban me-2"></i>5. Limitation of Liability</h2>
            <p>To the fullest extent permitted by law, Iwalewa Gallery shall not be liable for:</p>
            <ul>
                <li>Any direct, indirect, incidental, consequential, or punitive damages</li>
                <li>Loss of profit, revenue, data, business opportunity, or good will</li>
                <li>Website unavailability, interruption, or technical issues</li>
                <li>Inaccuracy or incompleteness of website content or artwork information</li>
                <li>Unauthorized access to or alteration of your data</li>
                <li>Third-party claims or disputes regarding artwork authenticity or provenance</li>
                <li>Payment processing errors or transaction issues</li>
            </ul>
            <p style="margin-top: 15px;">This limitation applies even if the Gallery has been advised of the possibility of such damages.</p>
        </div>
        
        <!-- Section 6 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-credit-card me-2"></i>6. Payment & Transactions</h2>
            <p>When making purchases or transactions through this website:</p>
            <ul>
                <li>You assume all risk associated with the transaction</li>
                <li>Payment information is processed through secure third-party processors</li>
                <li>The Gallery is not responsible for payment processor failures or errors</li>
                <li>Refunds and returns are subject to the Gallery's return policy</li>
                <li>Pricing is subject to change without notice</li>
                <li>The Gallery reserves the right to cancel or refuse any order</li>
            </ul>
        </div>
        
        <!-- Section 7 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-user-secret me-2"></i>7. User Conduct & Responsibilities</h2>
            <p>By using this website, you agree that you will:</p>
            <ul>
                <li>Comply with all applicable laws, regulations, and this disclaimer</li>
                <li>Not engage in any unlawful, harmful, or disruptive activities</li>
                <li>Not attempt to breach, hack, or disable website security measures</li>
                <li>Not upload malicious software, viruses, or harmful content</li>
                <li>Not harass, threaten, defame, or abuse other users or the Gallery</li>
                <li>Assume full responsibility for your use of the website</li>
                <li>Indemnify and hold the Gallery harmless from any claims resulting from your conduct</li>
            </ul>
        </div>
        
        <!-- Section 8 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-clock me-2"></i>8. Website Availability & Modifications</h2>
            <p>The Gallery reserves the right to:</p>
            <ul>
                <li>Modify, update, or discontinue any portion of the website without notice</li>
                <li>Limit or deny access to the website at any time</li>
                <li>Remove content, pages, or features at any time</li>
                <li>Change website functionality, design, or structure</li>
                <li>Perform maintenance that may temporarily disable the website</li>
            </ul>
        </div>
        
        <!-- Section 9 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-handshake me-2"></i>9. Medical, Legal & Financial Disclaimer</h2>
            <p>Any information, content, or recommendations on this website regarding art investment, valuation, or collecting are not professional financial, legal, or investment advice. The Gallery:</p>
            <ul>
                <li>Does not provide financial, legal, medical, or professional advice</li>
                <li>Does not guarantee artwork value appreciation or investment returns</li>
                <li>Recommends consulting with qualified professionals for investment decisions</li>
                <li>Is not liable for financial decisions made based on website content</li>
            </ul>
        </div>
        
        <!-- Section 10 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-lock me-2"></i>10. Privacy & Data Protection</h2>
            <p>Please refer to our <a href="privacy-policy" style="color: #dc3545; text-decoration: none; font-weight: bold;">Privacy Policy</a> for information regarding how we collect, use, and protect your personal data. By using this website, you consent to our privacy practices as outlined in the Privacy Policy.</p>
        </div>
        
        <!-- Section 11 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-file-contract me-2"></i>11. Terms of Use</h2>
            <p>Please refer to our <a href="terms-of-use" style="color: #dc3545; text-decoration: none; font-weight: bold;">Terms of Use</a> for the complete terms and conditions governing your use of this website. This disclaimer works in conjunction with the Terms of Use.</p>
        </div>
        
        <!-- Section 12 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-balance-scale me-2"></i>12. Jurisdiction & Governing Law</h2>
            <p>This disclaimer shall be governed by and construed in accordance with applicable local laws. Any dispute arising from this disclaimer shall be resolved in the appropriate jurisdiction. If any provision of this disclaimer is found to be invalid or unenforceable, the remaining provisions shall remain in full force and effect.</p>
        </div>
        
        <!-- Section 13 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-envelope me-2"></i>13. Contact Information</h2>
            <p>If you have questions, concerns, or wish to report any issues, please contact:</p>
            <p style="margin-top: 15px;">
                <strong>Iwalewa Gallery</strong><br>
                General Inquiries: <a href="mailto:info@iwalewagallery.com">info@iwalewagallery.com</a><br>
                Legal Inquiries: <a href="mailto:legal@iwalewagallery.com">legal@iwalewagallery.com</a><br>
                Security Concerns: <a href="mailto:security@iwalewagallery.com">security@iwalewagallery.com</a>
            </p>
        </div>
        
        <!-- Section 14 -->
        <div class="disclaimer-section">
            <h2><i class="fas fa-edit me-2"></i>14. Modifications to Disclaimer</h2>
            <p>The Gallery reserves the right to modify this disclaimer at any time without prior notice. Your continued use of the website following any modifications constitutes your acceptance of the updated disclaimer. It is your responsibility to review this disclaimer periodically for changes.</p>
        </div>
        
        <div class="last-updated">
            <p><strong>Last Updated: February 12, 2026</strong></p>
            <p>This disclaimer is subject to change at any time without notice.</p>
        </div>
        
        <div class="back-button">
            <a href="index.php">
                <i class="fas fa-arrow-left me-2"></i>Back to Home
            </a>
        </div>
    </div>
</body>
</html>
