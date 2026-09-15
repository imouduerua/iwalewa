        <!-- Admin Live Chat Section -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Live Chat Inquiries</h5>
                        <div class="spinner-border spinner-border-sm text-primary d-none" id="chat-loading-spinner"></div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="chat-inquiries-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>User</th>
                                        <th>Last Message</th>
                                        <th>Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $stmt = $connect->prepare("SELECT m.product_id, m.user_id, MAX(m.created_at) as last_time, MAX(m.id) as last_msg_id
                                        FROM chat_messages m
                                        GROUP BY m.product_id, m.user_id
                                        ORDER BY last_time DESC LIMIT 20");
                                    if ($stmt->execute()) {
                                        $q = $stmt->get_result();
                                        
                                        while ($row = $q->fetch_assoc()) {
                                            // Get product title
                                            $pstmt = $connect->prepare("SELECT title FROM artworks WHERE id=?");
                                            $pstmt->bind_param("i", $row['product_id']);
                                            $pstmt->execute();
                                            $pstmt->bind_result($product_title);
                                            $pstmt->fetch();
                                            $pstmt->close();
                                            
                                            // Get user info if available
                                            $user_info = 'Guest';
                                            if ($row['user_id']) {
                                                $ustmt = $connect->prepare("SELECT username FROM users WHERE id=?");
                                                $ustmt->bind_param("i", $row['user_id']);
                                                $ustmt->execute();
                                                $ustmt->bind_result($username);
                                                if ($ustmt->fetch()) {
                                                    $user_info = htmlspecialchars($username);
                                                }
                                                $ustmt->close();
                                            }
                                            
                                            // Get last message
                                            $msgq = $connect->prepare("SELECT sender, message, created_at FROM chat_messages WHERE id=?");
                                            $msgq->bind_param("i", $row['last_msg_id']);
                                            $msgq->execute();
                                            $msgq->bind_result($sender, $message, $created_at);
                                            $msgq->fetch();
                                            $msgq->close();
                                            
                                            echo '<tr>';
                                            echo '<td>' . htmlspecialchars($product_title ?? 'Unknown Product') . '</td>';
                                            echo '<td>' . $user_info . '</td>';
                                            echo '<td><span class="badge bg-'.($sender==='agent'?'secondary':'dark').'">' . htmlspecialchars(substr($message, 0, 50)) . '</span></td>';
                                            echo '<td>' . date('M j, H:i', strtotime($created_at)) . '</td>';
                                            echo '<td><button class="btn btn-sm btn-outline-primary open-chat-btn" data-product="' . $row['product_id'] . '" data-user="' . ($row['user_id'] ?? 'null') . '">View Chat</button></td>';
                                            echo '</tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="text-center text-danger">Error loading chat messages</td></tr>';
                                    }
                                    $stmt->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Chat Modal -->
        <div class="modal fade" id="adminChatModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title" id="adminChatModalLabel">Live Chat</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0" style="height: 500px;">
                        <div id="admin-chat-messages" style="height: 100%; overflow-y: auto; padding: 15px;"></div>
                        <div class="input-group p-3 border-top">
                            <input type="text" id="admin-chat-input" class="form-control" placeholder="Type your message...">
                            <button class="btn btn-dark" id="admin-send-chat">Send</button>
                            <input type="file" id="admin-chat-file-input" class="d-none" accept="image/*,.pdf,.doc,.docx">
                            <button class="btn btn-outline-secondary" id="admin-attach-file-btn" title="Attach File">
                                <i class="fas fa-paperclip"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>

// Add these at the top of your script section
let trafficChart = null;
let trafficSourcesChart = null;

// Initialize traffic chart
function initTrafficChart() {
    const ctx = document.getElementById('trafficChart');
    
    // Destroy existing chart if it exists
    if (trafficChart) {
        trafficChart.destroy();
    }
    
    trafficChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Unique Visitors',
                data: [12000, 19000, 15000, 18000, 22000, 25000],
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.3,
                fill: true
            }, {
                label: 'Page Views',
                data: [25000, 32000, 28000, 35000, 40000, 45000],
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Initialize traffic sources chart
function initTrafficSourcesChart() {
    const ctx = document.getElementById('trafficSourcesChart');
    
    // Destroy existing chart if it exists
    if (trafficSourcesChart) {
        trafficSourcesChart.destroy();
    }
    
    trafficSourcesChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Direct', 'Social', 'Referral', 'Organic'],
            datasets: [{
                data: [35, 25, 20, 20],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                }
            }
        }
    });
}

// Initialize charts when document is ready
$(document).ready(function() {
    initTrafficChart();
    initTrafficSourcesChart();
    
    // Rest of your existing code...
});














        $(document).ready(function() {
            // Initialize charts
            initTrafficChart();
            initTrafficSourcesChart();
            
            // Initialize modal
            const adminChatModal = new bootstrap.Modal('#adminChatModal');
            let currentChat = null;
            let chatPollInterval = null;
            
            // Handle view chat buttons
            $(document).on('click', '.open-chat-btn', function() {
                $('#chat-loading-spinner').removeClass('d-none');
                
                currentChat = {
                    productId: $(this).data('product'),
                    userId: $(this).data('user') === 'null' ? null : $(this).data('user')
                };
                
                loadChatHistory();
                adminChatModal.show();
                
                setTimeout(() => {
                    $('#chat-loading-spinner').addClass('d-none');
                }, 500);
            });
            
            // Load chat history with AJAX
            function loadChatHistory() {
                if (!currentChat) return;
                
                $.ajax({
                    url: 'get_chat_messages.php',
                    type: 'GET',
                    data: {
                        product_id: currentChat.productId,
                        user_id: currentChat.userId || '',
                        admin: true
                    },
                    dataType: 'json',
                    success: function(data) {
                        const chatContainer = $('#admin-chat-messages');
                        chatContainer.empty();
                        
                        if (data.success && data.messages.length > 0) {
                            $.each(data.messages, function(index, msg) {
                                const msgDiv = $('<div>').addClass(`chat-message ${msg.sender === 'user' ? 'user-message' : 'agent-message'}`);
                                const content = msg.file_path ? 
                                    renderFileMessage(msg) : 
                                    $('<div>').addClass('message-content').html(`
                                        ${escapeHtml(msg.message)}
                                        <div class="message-time small">
                                            ${formatTime(msg.created_at)}
                                        </div>
                                    `);
                                
                                msgDiv.append(content);
                                chatContainer.append(msgDiv);
                            });
                            chatContainer.scrollTop(chatContainer[0].scrollHeight);
                        } else {
                            chatContainer.html('<div class="text-center text-muted py-4">No messages yet</div>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading chat:', error);
                        $('#admin-chat-messages').html('<div class="text-center text-danger py-4">Error loading messages</div>');
                    }
                });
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
            
            function renderFileMessage(msg) {
                const fileType = msg.file_path.split('.').pop().toLowerCase();
                const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(fileType);
                
                if (isImage) {
                    return $(`
                        <div class="chat-image">
                            <img src="../${escapeHtml(msg.file_path)}" 
                                 alt="Attached image" 
                                 class="img-fluid rounded"
                                 style="max-width: 200px; cursor: pointer;"
                                 onclick="window.open('../${escapeHtml(msg.file_path)}', '_blank')">
                            <div class="message-time small">
                                ${formatTime(msg.created_at)}
                            </div>
                        </div>
                    `);
                } else {
                    return $(`
                        <div class="chat-file">
                            <a href="../${escapeHtml(msg.file_path)}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-file-download"></i> ${escapeHtml(msg.original_filename || 'Download File')}
                            </a>
                            <div class="message-time small">
                                ${formatTime(msg.created_at)}
                            </div>
                        </div>
                    `);
                }
            }
            
            // Send message with AJAX
            $('#admin-send-chat').click(sendMessage);
            $('#admin-chat-input').keypress(function(e) {
                if (e.which === 13) sendMessage();
            });
            
            function sendMessage() {
                if (!currentChat) return;
                
                const input = $('#admin-chat-input');
                const message = input.val().trim();
                
                if (message) {
                    $.ajax({
                        url: 'save_chat_message.php',
                        type: 'POST',
                        data: {
                            product_id: currentChat.productId,
                            user_id: currentChat.userId || '',
                            message: message,
                            sender: 'agent',
                            csrf_token: '<?php echo $_SESSION['csrf_token']; ?>'
                        },
                        success: function() {
                            input.val('');
                            loadChatHistory();
                        },
                        error: function(xhr, status, error) {
                            console.error('Error sending message:', error);
                            alert('Failed to send message. Please try again.');
                        }
                    });
                }
            }
            
            // File attachment handling
            $('#admin-attach-file-btn').click(function() {
                $('#admin-chat-file-input').click();
            });
            
            $('#admin-chat-file-input').change(function(e) {
                const file = e.target.files[0];
                if (!file || !currentChat) return;
                
                const formData = new FormData();
                formData.append('file', file);
                formData.append('product_id', currentChat.productId);
                formData.append('user_id', currentChat.userId || '');
                formData.append('sender', 'agent');
                formData.append('csrf_token', '<?php echo $_SESSION['csrf_token']; ?>');
                
                const attachBtn = $('#admin-attach-file-btn');
                attachBtn.prop('disabled', true);
                attachBtn.html('<i class="fas fa-spinner fa-spin"></i>');
                
                $.ajax({
                    url: '../upload_chat_file.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function() {
                        loadChatHistory();
                    },
                    error: function(xhr, status, error) {
                        console.error('Upload error:', error);
                        alert('Failed to upload file. Please try again.');
                    },
                    complete: function() {
                        attachBtn.prop('disabled', false);
                        attachBtn.html('<i class="fas fa-paperclip"></i>');
                        e.target.value = '';
                    }
                });
            });
            
            // Poll for new messages when modal is open
            $('#adminChatModal').on('shown.bs.modal', function() {
                chatPollInterval = setInterval(loadChatHistory, 3000);
            });
            
            $('#adminChatModal').on('hidden.bs.modal', function() {
                clearInterval(chatPollInterval);
            });
            
            // Initialize traffic chart
            function initTrafficChart() {
                const ctx = document.getElementById('trafficChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Unique Visitors',
                            data: [12000, 19000, 15000, 18000, 22000, 25000],
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            tension: 0.3,
                            fill: true
                        }, {
                            label: 'Page Views',
                            data: [25000, 32000, 28000, 35000, 40000, 45000],
                            borderColor: 'rgba(54, 162, 235, 1)',
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            
            // Initialize traffic sources chart
            function initTrafficSourcesChart() {
                const ctx = document.getElementById('trafficSourcesChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Direct', 'Social', 'Referral', 'Organic'],
                        datasets: [{
                            data: [35, 25, 20, 20],
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                                'rgba(75, 192, 192, 0.7)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'right',
                            }
                        }
                    }
                });
            }
        });
        </script>