<?php
// livechat_modal.php
require_once(__DIR__ . '/../db/connection.php');

// Get product details if not already available
if (!isset($title) || !isset($image) || !isset($artist)) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $connect->prepare("SELECT title, image, artist FROM artworks WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        if ($product) {
            $title = htmlspecialchars($product['title']);
            $image = htmlspecialchars($product['image']);
            $artist = htmlspecialchars($product['artist']);
        }
    }
}
?>
<style>
/* Chat message alignment styles */
#chat-messages {
    display: flex;
    flex-direction: column;
}
.chat-message {
    max-width: 70%;
    margin-bottom: 10px;
    padding: 8px 14px;
    border-radius: 18px;
    word-break: break-word;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    position: relative;
    clear: both;
}
.user-message {
    align-self: flex-end;
    background: #343a40;
    color: #fff;
    border-bottom-right-radius: 4px;
    border-bottom-left-radius: 18px;
    border-top-left-radius: 18px;
    border-top-right-radius: 18px;
}
.agent-message {
    align-self: flex-start;
    background: #e9ecef;
    color: #212529;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 18px;
    border-top-left-radius: 18px;
    border-top-right-radius: 18px;
}
.message-content {
    display: flex;
    flex-direction: column;
}
.message-time {
    font-size: 0.75rem;
    margin-top: 4px;
    text-align: right;
    opacity: 0.7;
}
</style>

<div class="modal fade" id="liveChatModal" tabindex="-1" aria-labelledby="liveChatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="liveChatModalLabel">Live Chat - Purchase Inquiry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="height: 500px; display: flex; flex-direction: column;">
                <!-- Product Info Card (only one instance) -->
                <div class="card border-0 rounded-0" id="product-info-card">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <?php
                            $imgPath = (!empty($image) && file_exists(__DIR__ . '/../uploads/' . $image))
                                ? 'uploads/' . $image
                                : 'uploads/placeholder.jpg';
                            ?>
                            <img src="<?php echo $imgPath; ?>" alt="<?php echo $title ?? 'Product'; ?>" class="img-fluid rounded" style="width: 60px; height: 60px; object-fit: cover;">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="card-title mb-1"><?php echo $title ?? 'Product'; ?></h6>
                            <p class="card-text small text-muted mb-0"><?php echo $artist ?? 'Artist'; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Chat Messages Container -->
                <div id="chat-messages" style="flex: 1; overflow-y: auto; padding: 15px; background: #f8f9fa; min-height: 300px; max-height: 50vh;"></div>
                
                <!-- Chat Input Area -->
                <div class="border-top p-3 bg-white">
                    <div class="input-group mb-2">
                        <input type="file" id="chat-file-input" accept="image/*,.pdf,.doc,.docx" style="display: none;">
                        <button class="btn btn-outline-secondary" type="button" id="attach-file-btn">
                            <i class="fas fa-paperclip"></i>
                        </button>
                        <input type="text" id="chat-input" class="form-control" placeholder="Type your message...">
                        <button class="btn btn-dark" type="button" id="send-chat-btn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                    <small class="text-muted">You can attach images or documents to your inquiry</small>
                    <!-- Payment Action Buttons -->
                    <div class="mt-4 gap-2 justify-content-end chat-action-buttons" id="chat-action-buttons" style="display:none;">
                        <button class="btn btn-success" id="pay-now-btn"><i class="fas fa-credit-card"></i> Pay Now</button>
                        <button class="btn btn-primary" id="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                        <button class="btn btn-outline-danger" id="cancel-negotiation-btn" disabled><i class="fas fa-times"></i> Cancel Negotiations</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark">
      <div class="modal-header border-0">
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body d-flex justify-content-center align-items-center" style="min-height:60vh;">
        <img id="previewedImage" src="" alt="Preview" class="img-fluid rounded shadow" style="max-height:70vh; max-width:100%; object-fit:contain;">
      </div>
    </div>
  </div>
</div>

<!-- Viewer.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/viewerjs@1.11.6/dist/viewer.min.css">

<!-- Image Preview Container for Viewer.js (hidden) -->
<div id="chat-image-viewer" style="display:none;">
  <ul>
    <!-- Images will be injected here -->
  </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/viewerjs@1.11.6/dist/viewer.min.js"></script>
<script>
// Helper to fix file paths
function getUploadPath(filePath) {
    return '/iwalewa/' + filePath.replace(/^\/*/, '');
}

// Chat functionality remains the same as before
document.addEventListener('DOMContentLoaded', function() {
    const chatModal = new bootstrap.Modal(document.getElementById('liveChatModal'));
    const chatMessages = document.getElementById('chat-messages');
    const chatInput = document.getElementById('chat-input');
    const sendBtn = document.getElementById('send-chat-btn');
    const attachBtn = document.getElementById('attach-file-btn');
    const fileInput = document.getElementById('chat-file-input');
    
    let chatPollInterval = null;
    let lastMessageId = 0;
    let renderedMessageIds = new Set();
    let renderedImagePaths = new Set();
    let chatImageViewer = null;
    
    // Always hide action buttons on DOMContentLoaded (in case modal is open by default)
    document.getElementById('chat-action-buttons').style.display = 'none';
    
    // Show modal when purchase button is clicked
    document.getElementById('purchaseButton')?.addEventListener('click', function() {
        chatModal.show();
        document.getElementById('chat-action-buttons').style.display = 'none';
        loadChatHistory();
        startChatPolling();
    });
    
    // When modal is hidden, stop polling
    document.getElementById('liveChatModal')?.addEventListener('hidden.bs.modal', function() {
        if (chatPollInterval) clearInterval(chatPollInterval);
        chatPollInterval = null;
    });
    
    // Load initial chat history
    function loadChatHistory() {
        fetch(`livechat/get_chat_messages.php?product_id=${window.productId}&user_id=${window.userId || ''}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.messages.length > 0) {
                        renderMessages(data.messages);
                        lastMessageId = data.messages[data.messages.length - 1].id;
                    } else {
                        // Show welcome message if no chat history exists
                        const welcomeMessage = {
                            id: 0,
                            sender: 'agent',
                            message: `Hello! How can I help you with your purchase inquiry about "${window.productData.title}"?`,
                            created_at: new Date().toISOString()
                        };
                        renderMessages([welcomeMessage]);
                    }
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }
            });
}
    
    // Poll for new messages
    function startChatPolling() {
        if (chatPollInterval) clearInterval(chatPollInterval);
        chatPollInterval = setInterval(() => {
            fetch(`livechat/get_chat_messages.php?product_id=${window.productId}&user_id=${window.userId || ''}&last_id=${lastMessageId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.messages.length > 0) {
                        renderMessages(data.messages, true);
                        lastMessageId = data.messages[data.messages.length - 1].id;
                    }
                });
    }, 3000);
}
    
    // Render messages to the chat
    function renderMessages(messages, append = false) {
        if (!append) {
            chatMessages.innerHTML = '';
            renderedMessageIds.clear();
            renderedImagePaths.clear();
            document.getElementById('chat-action-buttons').style.display = 'none';
        }
        let imageListHtml = '';
        let priceDetected = false;
        let detectedPrice = null;
        let detectedPriceValue = null;
        let detectedPriceCurrency = null;
        // Improved price detection: match $4000, $4,000, $4000.00, $4,000.00, $4k, ₦5000, 5000 naira, 4k dollars, $4k usd, etc.
        // Supports k/K for thousands, commas, decimals, and currency symbols/words
        const priceRegex = /(?:(\$|₦|ngn|usd|dollar|naira|pay|price|cost|amount|total|payment)?\s*)(\d{1,3}(?:,\d{3})+|\d+[kK]|\d+(?:\.\d{1,2})?)\s*(usd|dollar|dollars|dol|₦|naira|ngn|k)?/i;
        messages.forEach(message => {
            if (renderedMessageIds.has(message.id)) return; // Prevent duplicate
            renderedMessageIds.add(message.id);
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${message.sender === 'user' ? 'user-message' : 'agent-message'}`;
            let content = '';
            if (message.file_path) {
                const imgPath = getUploadPath(message.file_path);
                const fileType = message.file_path.split('.').pop().toLowerCase();
                if (["jpg", "jpeg", "png", "gif", "webp"].includes(fileType)) {
                    if (renderedImagePaths.has(imgPath)) return; // Prevent duplicate images
                    renderedImagePaths.add(imgPath);
                    content = `
                        <div class="chat-image">
                            <img src="${imgPath}" 
                                 alt="Attached image" 
                                 class="img-fluid rounded chat-img-clickable"
                                 style="max-width: 200px; cursor: pointer;"
                                 data-img="${imgPath}">
                        </div>
                    `;
                    imageListHtml += `<li><img src="${imgPath}" alt="Chat Image"></li>`;
                } else {
                    content = `
                        <div class="chat-file">
                            <a href="${imgPath}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-file-download"></i> ${message.original_filename || 'Download File'}
                            </a>
                        </div>
                    `;
                }
            } else {
                content = message.message;
            }
            // Detect price in admin/agent message (not welcome message)
            if (message.sender === 'agent' && message.id !== 0) {
                const match = message.message.match(priceRegex);
                if (match && match[2]) {
                    priceDetected = true;
                    let raw = match[2].replace(/,/g, '').toLowerCase();
                    let value = 0;
                    if (raw.endsWith('k')) {
                        value = parseFloat(raw.replace('k','')) * 1000;
                    } else {
                        value = parseFloat(raw);
                    }
                    let currency = '$';
                    if ((match[1] && /₦|naira|ngn/i.test(match[1])) || (match[3] && /₦|naira|ngn/i.test(match[3]))) {
                        currency = '₦';
                    }
                    detectedPriceValue = value;
                    detectedPriceCurrency = currency;
                    detectedPrice = currency + value.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
            }
            messageDiv.innerHTML = `
                <div class="message-content">
                    ${content}
                    <div class="message-time small text-muted">
                        ${new Date(message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                    </div>
                </div>
            `;
            chatMessages.appendChild(messageDiv);
        });
        chatMessages.scrollTop = chatMessages.scrollHeight;
        // Setup Viewer.js for all chat images
        const viewerContainer = document.getElementById('chat-image-viewer');
        viewerContainer.querySelector('ul').innerHTML = imageListHtml;
        if (chatImageViewer) chatImageViewer.destroy();
        chatImageViewer = new Viewer(viewerContainer, {
            navbar: false,
            toolbar: true,
            title: false,
            hidden() { viewerContainer.style.display = 'none'; },
        });
        // Attach click event to open viewer at the correct image
        document.querySelectorAll('.chat-img-clickable').forEach((img, idx) => {
            img.onclick = function() {
                viewerContainer.style.display = 'block';
                chatImageViewer.view(idx);
            };
        });
        // Show/hide action buttons based on price detection
        document.getElementById('chat-action-buttons').style.display = priceDetected ? 'flex' : 'none';
        window.detectedPrice = detectedPrice; // Store globally for Pay Now
    }
    
    // Handle file attachment
    attachBtn?.addEventListener('click', () => fileInput.click());
    
    fileInput?.addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        
        const formData = new FormData();
        formData.append('file', file);
        formData.append('product_id', window.productId);
        formData.append('user_id', window.userId || '');
        formData.append('csrf_token', '<?php echo $_SESSION['csrf_token']; ?>');
        
        try {
            attachBtn.disabled = true;
            attachBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            const response = await fetch('livechat/upload_chat_file.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            if (data.success) {
                // Refresh messages after successful upload
                loadChatHistory();
            } else {
                alert('Failed to upload file: ' + (data.error || 'Unknown error'));
            }
        } catch (error) {
            console.error('Upload error:', error);
            alert('Failed to upload file. Please try again.');
        } finally {
            attachBtn.disabled = false;
            attachBtn.innerHTML = '<i class="fas fa-paperclip"></i>';
            fileInput.value = '';
        }
    });
    
    // Handle sending messages
   function sendMessage() {
    const message = chatInput.value.trim();
    if (!message) return;
    
    fetch('livechat/save_chat_message.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${window.productId}&user_id=${window.userId || ''}&message=${encodeURIComponent(message)}&csrf_token=<?php echo $_SESSION['csrf_token']; ?>`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.message) {
            chatInput.value = '';
            // Add the new message immediately instead of reloading
            renderMessages([data.message], true);
        }
    });
}
    
    sendBtn?.addEventListener('click', sendMessage);
    chatInput?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });
    
    // Payment Action Buttons handlers
    document.getElementById('pay-now-btn').onclick = function() {
        // Redirect to payment page with product details as query params
        const pd = window.productData || {};
        const params = new URLSearchParams({
            id: window.productId || '',
            title: pd.title || '',
            price: window.detectedPrice || pd.price || '',
            image: pd.image || '',
            artist: pd.artist || ''
        });
        window.location.href = `/iwalewa/trans/payment?${params.toString()}`;
    };
    document.getElementById('add-to-cart-btn').onclick = function() {
        alert('Add to Cart clicked! (Implement add to cart logic here)');
    };
    document.getElementById('cancel-negotiation-btn').onclick = function() {
        if(confirm('Are you sure you want to cancel this negotiation?')) {
            alert('Negotiation cancelled! (Implement cancel logic here)');
        }
    };
});
</script>