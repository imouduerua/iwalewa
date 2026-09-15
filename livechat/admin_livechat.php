<?php
// session_start();
// require_once(__DIR__ . '/../db/connection.php');

// Security checks
// if (!isset($_SESSION['admin_logged_in'])) {
//     die('Access denied');
// }

// Generate CSRF token if not exists
// if (empty($_SESSION['csrf_token'])) {
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// }
?>
<!-- Viewer.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/viewerjs@1.11.6/dist/viewer.min.css">
<style>
#admin-chat-messages {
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

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Live Chat Management</h5>
        <div class="spinner-border spinner-border-sm text-primary d-none" id="chat-loading-spinner"></div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="25%">Product</th>
                        <th width="15%">User</th>
                        <th width="35%">Last Message</th>
                        <th width="10%">Time</th>
                        <th width="15%">Actions</th>
                    </tr>
                </thead>
                <tbody id="chat-conversations">
                    <!-- Will be populated by JavaScript -->
                    <tr class="loading-row">
                        <td colspan="5" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Admin Chat Modal -->
<div class="modal fade" id="adminChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Admin Chat - Inquiry Response</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 d-flex flex-column" style="height: 70vh;">
                <!-- Product Info Header -->
                <div class="card border-0 rounded-0">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <?php
                            // PHP fallback for product image in case of direct page load (JS will update on modal open)
                            $imgPath = '../uploads/placeholder.jpg';
                            ?>
                            <img id="admin-chat-product-image" src="<?php echo $imgPath; ?>" 
                                 class="img-fluid rounded" 
                                 style="width:60px;height:60px;object-fit:cover;">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1" id="admin-chat-product-title">Product Title</h6>
                            <p class="small text-muted mb-0" id="admin-chat-product-artist">Artist Name</p>
                        </div>
                        <div class="badge bg-info text-dark" id="chat-status-badge">Active</div>
                    </div>
                </div>
                
                <!-- Chat Messages Container -->
                <div id="admin-chat-messages" class="flex-grow-1 overflow-auto p-3 bg-light" style="min-height: 300px; max-height: 50vh;">
                    <!-- Messages will be loaded here -->
                </div>
                
                <!-- Chat Input Area -->
                <div class="border-top p-3 bg-white">
                    <div class="input-group">
                        <button class="btn btn-outline-secondary" type="button" id="admin-attach-btn" title="Attach File">
                            <i class="fas fa-paperclip"></i>
                        </button>
                        <input type="file" id="admin-chat-file-input" class="d-none" 
                               accept="image/*,.pdf,.doc,.docx,.txt">
                        <input type="text" id="admin-chat-input" class="form-control" 
                               placeholder="Type your response..." autocomplete="off">
                        <button class="btn btn-dark" type="button" id="admin-send-btn">
                            <i class="fas fa-paper-plane"></i> Send
                        </button>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-muted">Max file size: 5MB</small>
                        <small class="text-muted">Allowed: images, PDF, Word</small>
                    </div>
                    <!-- Payment Action Buttons -->
                    <div class="mt-4 d-flex flex-wrap gap-2 justify-content-end chat-action-buttons">
                        <button class="btn btn-dark" id="create-invoice-btn"><i class="fas fa-file-invoice"></i> Create Invoice</button>
                        <button class="btn btn-outline-danger" id="cancel-negotiation-btn"><i class="fas fa-times"></i> Cancel Negotiations</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Invoice Modal -->
<div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Create Invoice</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="create-invoice-form" autocomplete="off">
        <div class="modal-body">
          <div class="mb-3 text-center">
            <img id="invoice-product-image" src="../uploads/placeholder.jpg" class="img-fluid rounded mb-2" style="width:80px;height:80px;object-fit:cover;">
          </div>
          <div class="mb-2">
            <strong>Product:</strong> <span id="invoice-product-title"></span>
          </div>
          <div class="mb-2">
            <strong>Artist:</strong> <span id="invoice-product-artist"></span>
          </div>
          <div class="mb-2">
            <strong>User ID:</strong> <span id="invoice-user-id"></span>
          </div>
          <div class="mb-3">
            <label for="invoice-price" class="form-label">Price ($)</label>
            <input type="number" min="0" step="0.01" class="form-control" id="invoice-price" name="price" required>
          </div>
          <input type="hidden" id="invoice-product-id" name="product_id">
          <input type="hidden" id="invoice-user-id-input" name="user_id">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Send Invoice</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Image Preview Container for Viewer.js (hidden) -->
<div id="admin-chat-image-viewer" style="display:none;">
  <ul></ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/viewerjs@1.11.6/dist/viewer.min.js"></script>
<script>
$(document).ready(function() {
    const adminChatModal = new bootstrap.Modal('#adminChatModal');
    let currentChat = null;
    let chatPollInterval = null;
    let lastMessageId = 0;
    let renderedMessageIds = new Set();
    let adminChatImageViewer = null;
    let createInvoiceModal = new bootstrap.Modal('#createInvoiceModal');

    // Initialize the chat system
    function initChatSystem() {
        loadChatConversations();
        setupEventListeners();
    }

    // Load chat conversations
    function loadChatConversations() {
        $('#chat-loading-spinner').removeClass('d-none');
        
        $.ajax({
            url: '/iwalewa/livechat/get_chat_conversations.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success && data.conversations.length > 0) {
                    renderConversations(data.conversations);
                } else {
                    renderEmptyState();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading conversations:', error);
                renderErrorState(error);
            },
            complete: function() {
                $('#chat-loading-spinner').addClass('d-none');
            }
        });
    }

    // Render conversations table
    function renderConversations(conversations) {
        const tbody = $('#chat-conversations');
        tbody.empty();
        
        conversations.forEach(convo => {
            const time = formatTime(convo.last_message_time);
            const badgeClass = convo.sender === 'agent' ? 'bg-secondary' : 'bg-dark';
            
            const row = `
                <tr data-conversation-id="${convo.product_id}-${convo.user_id || 'guest'}">
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="${getUploadPath(convo.product_image)}" 
                                 class="rounded me-2" 
                                 style="width:40px;height:40px;object-fit:cover;">
                            <span>${escapeHtml(convo.product_title)}</span>
                        </div>
                    </td>
                    <td>${escapeHtml(convo.username)}</td>
                    <td>
                        <span class="badge ${badgeClass}">
                            ${escapeHtml(convo.message_preview)}
                        </span>
                    </td>
                    <td><small class="text-muted">${time}</small></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary open-chat-btn"
                            data-product="${convo.product_id}"
                            data-user="${convo.user_id || 'null'}"
                            data-title="${escapeHtml(convo.product_title)}"
                            data-image="${escapeHtml(convo.product_image)}"
                            data-artist="${escapeHtml(convo.product_artist)}">
                            <i class="fas fa-comments"></i> View
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    // Open chat modal
    $(document).on('click', '.open-chat-btn', function() {
        currentChat = {
            productId: $(this).data('product'),
            userId: $(this).data('user') === 'null' ? null : $(this).data('user'),
            productData: {
                title: $(this).data('title'),
                image: $(this).data('image'),
                artist: $(this).data('artist')
            }
        };

        // Update modal header
        $('#admin-chat-product-title').text(currentChat.productData.title);
        $('#admin-chat-product-artist').text(currentChat.productData.artist);
        // Check for missing/empty image and use placeholder
        let imgFile = currentChat.productData.image ? currentChat.productData.image : 'placeholder.jpg';
        $('#admin-chat-product-image').attr('src', '../uploads/' + imgFile);

        loadChatHistory();
        adminChatModal.show();
    });

    // Load chat history
    function loadChatHistory() {
        if (!currentChat) return;

        $('#admin-chat-messages').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin"></i> Loading messages...</div>');
        
        $.ajax({
            url: '/iwalewa/livechat/get_chat_messages.php',
            type: 'GET',
            data: {
                product_id: currentChat.productId,
                user_id: currentChat.userId,
                admin: 'true'
            },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    if (data.messages.length > 0) {
                        renderMessages(data.messages);
                        lastMessageId = data.messages[data.messages.length - 1].id;
                    } else {
                        renderWelcomeMessage();
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading chat:', error);
                $('#admin-chat-messages').html('<div class="alert alert-danger">Error loading messages</div>');
            }
        });
    }

    // Render welcome message for new conversations
    function renderWelcomeMessage() {
        const welcomeMsg = {
            id: 0,
            sender: 'agent',
            message: `Hello! How can I help you with "${currentChat.productData.title}"?`,
            created_at: new Date().toISOString()
        };
        renderMessages([welcomeMsg]);
    }

    // Render messages
    function renderMessages(messages, append = false) {
        const container = $('#admin-chat-messages');
        if (!append) {
            container.empty();
            renderedMessageIds.clear();
        }
        let imageListHtml = '';
        messages.forEach(msg => {
            if (renderedMessageIds.has(msg.id)) return; // Prevent duplicate
            renderedMessageIds.add(msg.id);
            const messageClass = msg.sender === 'user' ? 'user-message' : 'agent-message';
            const time = formatTime(msg.created_at);
            
            let content = msg.file_path 
                ? renderFileMessage(msg) 
                : escapeHtml(msg.message);
            
            // For image gallery
            if (msg.file_path) {
                const imgPath = getUploadPath(msg.file_path);
                const ext = msg.file_path.split('.').pop().toLowerCase();
                if (["jpg","jpeg","png","gif","webp"].includes(ext)) {
                    imageListHtml += `<li><img src="${imgPath}" alt="Chat Image"></li>`;
                }
            }
            const messageDiv = $(`
                <div class="chat-message ${messageClass}" data-message-id="${msg.id}">
                    <div class="message-content">
                        ${content}
                        <div class="message-time small">${time}</div>
                    </div>
                </div>
            `);
            
            container.append(messageDiv);
        });
        
        container.scrollTop(container[0].scrollHeight);

        // Setup Viewer.js for all chat images
        const viewerContainer = document.getElementById('admin-chat-image-viewer');
        viewerContainer.querySelector('ul').innerHTML = imageListHtml;
        if (adminChatImageViewer) adminChatImageViewer.destroy();
        adminChatImageViewer = new Viewer(viewerContainer, {
            navbar: false,
            toolbar: true,
            title: false,
            hidden() { viewerContainer.style.display = 'none'; },
        });
        // Attach click event to open viewer at the correct image
        $('#admin-chat-messages .chat-img-clickable').each(function(idx) {
            $(this).off('click').on('click', function() {
                viewerContainer.style.display = 'block';
                adminChatImageViewer.view(idx);
            });
        });
    }

    // Render file messages
    function renderFileMessage(msg) {
        const ext = msg.file_path.split('.').pop().toLowerCase();
        const isImage = ['jpg','jpeg','png','gif','webp'].includes(ext);
        const imgPath = getUploadPath(msg.file_path);
        if (isImage) {
            return `
                <div class="chat-image mb-2">
                    <img src="${imgPath}"
                         class="img-thumbnail chat-img-clickable"
                         style="max-width:200px;cursor:pointer;"
                         data-img="${imgPath}">
                </div>
            `;
        } else {
            return `
                <div class="chat-file">
                    <a href="${imgPath}"
                       target="_blank"
                       class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-file-download"></i>
                        ${escapeHtml(msg.original_filename || 'Download File')}
                    </a>
                </div>
            `;
        }
    }

    // Setup event listeners
    function setupEventListeners() {
        // Send message
        $('#admin-send-btn').click(sendMessage);
        $('#admin-chat-input').keypress(function(e) {
            if (e.which === 13) sendMessage();
        });

        // File attachment
        $('#admin-attach-btn').click(() => $('#admin-chat-file-input').click());
        $('#admin-chat-file-input').change(handleFileUpload);

        // Modal events
        $('#adminChatModal').on('shown.bs.modal', startPolling);
        $('#adminChatModal').on('hidden.bs.modal', stopPolling);

        // Payment Action Buttons handlers
        $('#create-invoice-btn').on('click', function() {
            // Defensive: ensure window.currentChat is globally accessible
            window.currentChat = currentChat;
            let pd = currentChat && currentChat.productData ? currentChat.productData : {};
            let productTitle = pd.title || 'N/A';
            let productArtist = pd.artist || 'N/A';
            let userId = currentChat && currentChat.userId ? currentChat.userId : 'N/A';
            let productId = currentChat && currentChat.productId ? currentChat.productId : '';
            let invoiceImgFile = (pd.image && pd.image !== 'null' && pd.image !== '') ? pd.image : 'placeholder.jpg';
            // Debug: log values to verify
            console.log('Invoice Modal Data:', {productTitle, productArtist, userId, productId, invoiceImgFile, pd, currentChat});
            // Set all fields
            $('#invoice-product-title').text(productTitle);
            $('#invoice-product-artist').text(productArtist);
            $('#invoice-user-id').text(userId);
            // Set image with fallback to remote placeholder if local fails
            const $img = $('#invoice-product-image');
            $img.off('error').on('error', function() {
                $(this).attr('src', 'https://via.placeholder.com/80?text=No+Image');
            });
            $img.attr('src', '../uploads/' + invoiceImgFile);
            $('#invoice-product-id').val(productId);
            $('#invoice-user-id-input').val(userId);
            $('#invoice-price').val('');
            // Show the modal
            const invoiceModal = new bootstrap.Modal('#createInvoiceModal');
            invoiceModal.show();
        });
        $('#cancel-negotiation-btn').on('click', function() {
            if(confirm('Are you sure you want to cancel this negotiation?')) {
                alert('Negotiation cancelled! (Implement cancel logic here)');
            }
        });
        // Handle invoice form submit (add to cart and redirect)
        $('#create-invoice-form').on('submit', function(e) {
            e.preventDefault();
            // Gather product info
            let pd = window.currentChat && window.currentChat.productData ? window.currentChat.productData : {};
            let productId = window.currentChat && window.currentChat.productId ? window.currentChat.productId : '';
            let userId = window.currentChat && window.currentChat.userId ? window.currentChat.userId : '';
            let title = pd.title || '';
            let artist = pd.artist || '';
            let image = (pd.image && pd.image !== 'null' && pd.image !== '') ? pd.image : 'placeholder.jpg';
            let price = $('#invoice-price').val();
            if (!price || isNaN(price) || price <= 0) {
                alert('Please enter a valid price.');
                return;
            }
            // Post to add_to_cart.php
            let form = $('<form>', {
                method: 'POST',
                action: '/iwalewa/components/add_to_cart.php'
            });
            form.append($('<input>', {type: 'hidden', name: 'product_id', value: productId}));
            form.append($('<input>', {type: 'hidden', name: 'title', value: title}));
            form.append($('<input>', {type: 'hidden', name: 'artist', value: artist}));
            form.append($('<input>', {type: 'hidden', name: 'image', value: image}));
            form.append($('<input>', {type: 'hidden', name: 'price', value: price}));
            $('body').append(form);
            form.submit();
        });
    }

    // Send message
    function sendMessage() {
        const input = $('#admin-chat-input');
        const message = input.val().trim();
        
        if (!message || !currentChat) return;

        $.ajax({
            url: '/iwalewa/livechat/save_chat_message.php',
            type: 'POST',
            data: {
                product_id: currentChat.productId,
                user_id: currentChat.userId,
                message: message,
                sender: 'agent',
                csrf_token: '<?php echo $_SESSION['csrf_token']; ?>'
            },
            dataType: 'json',
            success: function(data) {
                if (data.success && data.message) {
                    input.val('');
                    renderMessages([data.message], true);
                    lastMessageId = data.message.id;
                }
            },
            error: function(xhr, status, error) {
                console.error('Error sending message:', error);
                alert('Failed to send message. Please try again.');
            }
        });
    }

    // Handle file upload
    function handleFileUpload(e) {
        const file = e.target.files[0];
        if (!file || !currentChat) return;

        // Validate file
        const validTypes = ['image/jpeg', 'image/png', 'application/pdf', 
                           'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        const maxSize = 5 * 1024 * 1024; // 5MB

        if (!validTypes.includes(file.type)) {
            alert('Only images, PDF and Word documents are allowed');
            return;
        }

        if (file.size > maxSize) {
            alert('File size must be less than 5MB');
            return;
        }

        const formData = new FormData();
        formData.append('file', file);
        formData.append('product_id', currentChat.productId);
        formData.append('user_id', currentChat.userId || '');
        formData.append('sender', 'agent');
        formData.append('csrf_token', '<?php echo $_SESSION['csrf_token']; ?>');

        const btn = $('#admin-attach-btn');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.ajax({
            url: '/iwalewa/livechat/upload_chat_file.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    // Instead of renderMessages, just reload chat history to avoid duplicates
                    loadChatHistory();
                } else {
                    alert(data.error || 'File upload failed');
                }
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="fas fa-paperclip"></i>');
                e.target.value = '';
            }
        });
    }

    // Start polling for new messages
    function startPolling() {
        if (chatPollInterval) clearInterval(chatPollInterval);
        chatPollInterval = setInterval(pollMessages, 3000);
    }

    // Poll for new messages
    function pollMessages() {
        if (!currentChat) return;

        $.ajax({
            url: '/iwalewa/livechat/get_chat_messages.php',
            type: 'GET',
            data: {
                product_id: currentChat.productId,
                user_id: currentChat.userId,
                last_id: lastMessageId,
                admin: 'true'
            },
            dataType: 'json',
            success: function(data) {
                if (data.success && data.messages.length > 0) {
                    renderMessages(data.messages, true);
                    lastMessageId = data.messages[data.messages.length - 1].id;
                }
            }
        });
    }

    // Stop polling
    function stopPolling() {
        if (chatPollInterval) clearInterval(chatPollInterval);
        chatPollInterval = null;
    }

    // Helper functions
    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function formatTime(timestamp) {
        const date = new Date(timestamp);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function renderEmptyState() {
        $('#chat-conversations').html(`
            <tr>
                <td colspan="5" class="text-center py-4 text-muted">
                    <i class="fas fa-comment-slash fa-2x mb-2"></i>
                    <p>No active conversations</p>
                </td>
            </tr>
        `);
    }

    function renderErrorState(error) {
        $('#chat-conversations').html(`
            <tr>
                <td colspan="5" class="text-center py-4 text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                    <p>Error loading conversations</p>
                    <button class="btn btn-sm btn-outline-danger mt-2" onclick="location.reload()">
                        <i class="fas fa-sync-alt"></i> Retry
                    </button>
                </td>
            </tr>
        `);
    }

    // Helper to fix file paths
    function getUploadPath(filePath) {
        if (!filePath) return '/iwalewa/uploads/placeholder.jpg';
        // If already starts with uploads/ or pics/, just prepend /iwalewa/
        if (filePath.startsWith('uploads/') || filePath.startsWith('pics/')) {
            return '/iwalewa/' + filePath.replace(/^\/*/, '');
        }
        // Otherwise, default to uploads/
        return '/iwalewa/uploads/' + filePath.replace(/^\/*/, '');
    }

    // Initialize the chat system
    initChatSystem();
});
</script>