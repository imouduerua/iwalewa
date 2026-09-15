<?php
// components/dashboard.php - User dashboard (moved into components)
require_once __DIR__ . '/login-user/session.php';
require_once __DIR__ . '/db/connection.php';

// Get logged-in user info
$user_id = $_SESSION['user_id'] ?? null;
$user_email = $_SESSION['username'] ?? null; // login.php sets username to email

// Fetch user profile if we have an id
$user = null;
if ($user_id) {
    $stmt = $connect->prepare("SELECT id, name, email, phoneno, created_at, last_active FROM users WHERE id = ?");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res) $user = $res->fetch_assoc();
    $stmt->close();
}

// Filters & pagination (from GET)
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = isset($_GET['per_page']) ? max(5, min(100, (int)$_GET['per_page'])) : 10;
$statusFilter = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : null;
$q = isset($_GET['q']) && $_GET['q'] !== '' ? trim($_GET['q']) : null;

// Build base WHERE clause and params depending on available identifier
$orders = [];
$params = [];
$types = '';
// (will detect below) prepare params

// Detect if orders.user_id column exists to avoid SQL errors on systems without the migration applied
$hasUserIdCol = false;
try {
    $colRes = $connect->query("SHOW COLUMNS FROM `orders` LIKE 'user_id'");
    if ($colRes && $colRes->num_rows > 0) $hasUserIdCol = true;
} catch (Exception $e) {
    // ignore and fallback to email
}

// Build WHERE conditions based on the identifier available
if ($hasUserIdCol && $user_id) {
    $where = "user_id = ?";
    $params[] = $user_id;
    $types .= 'i';
} elseif ($user_email) {
    $where = "email = ?";
    $params[] = $user_email;
    $types .= 's';
} else {
    $where = '1=0'; // no identifier, no rows
}

// Add status filter
if ($statusFilter) {
    $where .= " AND status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

// Add search filter (search in product_title and payment_id)
if ($q) {
    $where .= " AND (product_title LIKE ? OR payment_id LIKE ?)
";
    $like = "%" . $q . "%";
    $params[] = $like;
    $params[] = $like;
    $types .= 'ss';
}

// Count total matching rows for pagination
$countSql = "SELECT COUNT(*) FROM orders WHERE " . $where;
$countStmt = $connect->prepare($countSql);
if ($countStmt) {
    if (!empty($params)) {
        $countStmt->bind_param($types, ...$params);
    }
    $countStmt->execute();
    $countStmt->bind_result($totalRows);
    $countStmt->fetch();
    $countStmt->close();
} else {
    $totalRows = 0;
}

$totalPages = max(1, (int)ceil($totalRows / $perPage));
$offset = ($page - 1) * $perPage;

// Fetch paginated rows
$sql = "SELECT id, product_title, price, status, payment_method, payment_id, created_at FROM orders WHERE " . $where . " ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $connect->prepare($sql);
if ($stmt) {
    // bind params + limit/offset
    $bindTypes = $types . 'ii';
    $bindParams = $params;
    $bindParams[] = $perPage;
    $bindParams[] = $offset;
    $stmt->bind_param($bindTypes, ...$bindParams);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $orders[] = $row;
    }
    $stmt->close();
}

// Get cart count
$cart_count = 0;
if ($user_id) {
    $stmt = $connect->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->bind_result($cart_count);
    $stmt->fetch();
    $stmt->close();
}

function format_price($price) {
    if (!$price) return '$0.00';
    $clean = preg_replace('/[^\d.\-]/', '', $price);
    $num = is_numeric($clean) ? (float)$clean : 0;
    return '$' . number_format($num, 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="components/mystyles.css">
        <style>
        /* Page-local button color overrides to match footer gradient (only this file) */
        .page-local-btn-gradient .btn,
        .page-local-btn-gradient .btn-primary,
        .page-local-btn-gradient .btn-outline-primary,
        .page-local-btn-gradient .btn-primary:focus,
        .page-local-btn-gradient .btn-outline-primary:focus {
            background: linear-gradient(90deg,#e31414,#89374a,#4f1322) !important;
            border: none !important;
            color: #fff !important;
        }
        /* ensure small outline buttons look good */
        .page-local-btn-gradient .btn-outline-primary {
            background: linear-gradient(90deg,#e31414,#89374a,#4f1322) !important;
            color: #fff !important;
            border: none !important;
        }
        /* hover/active states */
        .page-local-btn-gradient .btn:hover,
        .page-local-btn-gradient .btn:active {
            filter: brightness(0.95) !important;
        }
            /* Pagination controls - make page links follow the same brand gradient */
            .page-local-btn-gradient .pagination .page-link {
                background: linear-gradient(90deg,#e31414,#89374a,#4f1322) !important;
                color: #fff !important;
                border: none !important;
                margin: 0 2px;
            }
            .page-local-btn-gradient .pagination .page-link:hover {
                filter: brightness(0.95) !important;
            }
            .page-local-btn-gradient .pagination .page-item.active .page-link {
                background: linear-gradient(90deg,#4f1322,#89374a,#e31414) !important;
                color: #fff !important;
                border: none !important;
            }
            </style>
    
</head>
<body class="page-local-btn-gradient">
       <header>
        <?php include './components/header.php'; ?>
    </header>

    <?php include 'components/offcanvas_sm.php'; ?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card profile-card p-3">
                <h5 class="mb-3">Profile</h5>
                <?php if ($user): ?>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name'] ?? ''); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phoneno'] ?? '—'); ?></p>
                    <p><strong>Member since:</strong> <?php echo htmlspecialchars($user['created_at'] ?? '—'); ?></p>
                    <p><strong>Last active:</strong> <?php echo htmlspecialchars($user['last_active'] ?? '—'); ?></p>
                <?php else: ?>
                    <div class="alert alert-warning">No profile found. <a href="../login-user/login">Login</a></div>
                <?php endif; ?>

                <hr>
                <h6>Quick actions</h6>
                <div class="d-grid gap-2">
                    <a href="cart" class="btn btn-outline-dark">View Cart (<?php echo intval($cart_count); ?>)</a>
                    <a href="wishlist_view" class="btn btn-outline-secondary">Wishlist</a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card p-3 page-local-btn-gradient">
                <h5 class="mb-3">Recent Orders</h5>
                <?php if (empty($orders)): ?>
                    <div class="alert alert-info">You have no recent orders.</div>
                <?php else: ?>
                    <!-- Filters -->
                    <form class="row g-2 mb-3" method="get" action="">
                        <div class="col-md-6">
                            <input type="text" name="q" class="form-control" placeholder="Search orders, product or payment id" value="<?php echo htmlspecialchars($q ?? ''); ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All status</option>
                                <option value="pending" <?php echo (isset($statusFilter) && $statusFilter === 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="paid" <?php echo (isset($statusFilter) && $statusFilter === 'paid') ? 'selected' : ''; ?>>Paid</option>
                                <option value="cancelled" <?php echo (isset($statusFilter) && $statusFilter === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="itemsPerPage" name="per_page" class="form-select" onchange="this.form.submit()">
                                <option value="5" <?php echo ($perPage == 5) ? 'selected' : ''; ?>>5</option>
                                <option value="10" <?php echo ($perPage == 10) ? 'selected' : ''; ?>>10</option>
                                <option value="20" <?php echo ($perPage == 20) ? 'selected' : ''; ?>>20</option>
                                <option value="50" <?php echo ($perPage == 50) ? 'selected' : ''; ?>>50</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-grid">
                            <button class="btn btn-primary" type="submit">Apply</button>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover orders-table align-middle">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Placed</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $o): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($o['id']); ?></td>
                                        <td><?php echo htmlspecialchars($o['product_title']); ?></td>
                                        <td><?php echo format_price($o['price']); ?></td>
                                        <td><?php echo htmlspecialchars($o['payment_method'] ?? '—'); ?> <small class="text-muted"><?php echo htmlspecialchars($o['payment_id'] ?? ''); ?></small></td>
                                        <td><?php echo htmlspecialchars($o['status']); ?></td>
                                        <td><?php echo htmlspecialchars($o['created_at']); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary view-order-btn" data-order-id="<?php echo htmlspecialchars($o['id']); ?>" aria-label="View order <?php echo htmlspecialchars($o['id']); ?>">View</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>Showing <?php echo count($orders); ?> of <?php echo $totalRows; ?> orders</div>
                        <nav aria-label="Orders pagination">
                            <ul class="pagination mb-0">
                                <?php
                                function page_link($p) {
                                    $params = $_GET;
                                    $params['page'] = $p;
                                    return '?' . http_build_query($params);
                                }

                                $start = max(1, $page - 2);
                                $end = min($totalPages, $page + 2);

                                // Previous
                                if ($page > 1) {
                                    echo '<li class="page-item"><a class="page-link" href="' . page_link($page - 1) . '">Previous</a></li>';
                                } else {
                                    echo '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
                                }

                                for ($p = $start; $p <= $end; $p++) {
                                    if ($p == $page) {
                                        echo '<li class="page-item active" aria-current="page"><span class="page-link">' . $p . '</span></li>';
                                    } else {
                                        echo '<li class="page-item"><a class="page-link" href="' . page_link($p) . '">' . $p . '</a></li>';
                                    }
                                }

                                if ($page < $totalPages) {
                                    echo '<li class="page-item"><a class="page-link" href="' . page_link($page + 1) . '">Next</a></li>';
                                } else {
                                    echo '<li class="page-item disabled"><span class="page-link">Next</span></li>';
                                }
                                ?>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<footer>
        <?php include 'components/footer.php'; ?>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Enable mobile click toggle for dropdowns
        document.addEventListener("DOMContentLoaded", function () {
            const dropdowns = document.querySelectorAll(".nav-item.dropdown");  
            
            dropdowns.forEach((dropdown) => {
                const toggleLink = dropdown.querySelector(".dropdown-toggle");
                
                toggleLink.addEventListener("click", function (e) {
                    const isMobile = window.innerWidth < 992;
                    if (isMobile) {
                        e.preventDefault();
                        const dropdownMenu = dropdown.querySelector(".dropdown-menu");
                        dropdownMenu.classList.toggle("show");
                    }
                });
                
                // Close the dropdown if clicked outside
                document.addEventListener("click", function (e) {
                    if (!dropdown.contains(e.target)) {
                        const menu = dropdown.querySelector(".dropdown-menu");
                        menu.classList.remove("show");
                    }
                });
            });
        });
        
        // Update copyright year (guarded)
        (function(){
            const demo = document.getElementById("demo");
            if (demo) {
                const D = new Date();
                demo.innerHTML = D.getFullYear();
            }
        })();
    </script>
        <style>
        /* Darker modal for receipts (page-local) */
        #orderModal .modal-content {
            background: linear-gradient(180deg, #222428, #121316) !important;
            color: #f3f4f6 !important;
            border: 1px solid rgba(255,255,255,0.04) !important;
        }
        #orderModal .modal-header,
        #orderModal .modal-footer {
            border-color: rgba(255,255,255,0.04) !important;
        }
        #orderModal .modal-title {
            color: #fff !important;
        }
        #orderModalBody {
            color: #e6e7e8 !important;
            background: transparent !important;
        }
        #orderModalBody pre {
            background: rgba(0,0,0,0.15) !important;
            color: #f0f0f0 !important;
            padding: .75rem !important;
            border-radius: 6px !important;
            border: 1px solid rgba(255,255,255,0.03) !important;
        }
        /* Make modal buttons contrast on dark background */
        #orderModal .btn-secondary {
            background: rgba(255,255,255,0.06) !important;
            color: #fff !important;
            border: 1px solid rgba(255,255,255,0.04) !important;
        }
        #orderModal .btn-primary {
            background: linear-gradient(90deg,#e31414,#89374a,#4f1322) !important;
            color: #fff !important;
            border: none !important;
        }
        </style>
        <!-- Order modal -->
        <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="orderModalLabel">Order Receipt</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="orderModalBody">Loading...</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <a id="orderPrintBtn" href="#" class="btn btn-primary" target="_blank" rel="noopener">Print / Open</a>
                    </div>
                </div>
            </div>
        </div>

        <script>
                (function(){
                        const orderModal = new bootstrap.Modal(document.getElementById('orderModal'));
                        const orderModalBody = document.getElementById('orderModalBody');
                        const orderPrintBtn = document.getElementById('orderPrintBtn');

                        document.querySelectorAll('.view-order-btn').forEach(btn => {
                                btn.addEventListener('click', function(){
                                        const id = this.getAttribute('data-order-id');
                                        orderModalBody.innerHTML = 'Loading...';
                                        orderPrintBtn.setAttribute('href', '#');
                                        orderModal.show();

                                        fetch('/iwalewa/trans/get_order.php?id=' + encodeURIComponent(id), { credentials: 'same-origin' })
                                            .then(r => {
                                                // If response is not OK, try to parse JSON error, otherwise get text
                                                if (!r.ok) {
                                                    return r.text().then(txt => {
                                                        try {
                                                            const json = JSON.parse(txt);
                                                            throw new Error(json.error || JSON.stringify(json));
                                                        } catch (e) {
                                                            throw new Error(txt || r.statusText || 'Server error');
                                                        }
                                                    });
                                                }
                                                return r.json();
                                            })
                                            .then(data => {
                                                if (!data || data.error) {
                                                    const errMsg = (data && data.error) ? data.error : 'Could not load order';
                                                    orderModalBody.innerHTML = '<div class="alert alert-danger">' + escapeHtml(errMsg) + '</div>';
                                                    return;
                                                }
                                                const o = data.order;
                                                        // Render a simple receipt
                                                        const html = [];
                                                        html.push('<h6>Order #' + escapeHtml(o.id) + ' &nbsp; <small class="text-muted">' + escapeHtml(o.created_at) + '</small></h6>');
                                                        html.push('<p><strong>Product:</strong> ' + escapeHtml(o.product_title) + '</p>');
                                                        html.push('<p><strong>Price:</strong> ' + escapeHtml(o.price) + '</p>');
                                                        html.push('<p><strong>Payment:</strong> ' + escapeHtml(o.payment_method) + ' <small class="text-muted">' + escapeHtml(o.payment_id || '') + '</small></p>');
                                                        html.push('<p><strong>Status:</strong> ' + escapeHtml(o.status) + '</p>');
                                                        if (o.details) {
                                                                html.push('<hr><h6>Details</h6>');
                                                                html.push('<pre style="white-space:pre-wrap;">' + escapeHtml(o.details) + '</pre>');
                                                        }
                                                        // Insert a tracking container and then fetch tracking events
                                                        html.push('<hr><h6>Tracking</h6>');
                                                        html.push('<div id="orderTracking_' + escapeHtml(o.id) + '">Loading tracking...</div>');
                                                        orderModalBody.innerHTML = html.join('');
                                                        orderPrintBtn.setAttribute('href', '/iwalewa/trans/order_view.php?id=' + encodeURIComponent(o.id));

                                                        // Fetch tracking timeline
                                                        fetch('/iwalewa/trans/get_order_tracking.php?order_id=' + encodeURIComponent(o.id), { credentials: 'same-origin' })
                                                            .then(r => r.json())
                                                            .then(tdata => {
                                                                const container = document.getElementById('orderTracking_' + o.id);
                                                                if (!container) return;
                                                                if (!tdata || !Array.isArray(tdata.tracking) || tdata.tracking.length === 0) {
                                                                    container.innerHTML = '<div class="alert alert-info">No tracking updates yet.</div>';
                                                                    return;
                                                                }
                                                                // Build timeline
                                                                const items = [];
                                                                items.push('<ul class="list-unstyled">');
                                                                tdata.tracking.forEach(function(t) {
                                                                    const when = t.created_at ? escapeHtml(t.created_at) : '';
                                                                    const status = t.status ? escapeHtml(t.status) : '';
                                                                    const note = t.note ? escapeHtml(t.note) : '';
                                                                    const tn = t.tracking_number ? ('<div><strong>Tracking:</strong> ' + escapeHtml(t.tracking_number) + (t.carrier ? (' — ' + escapeHtml(t.carrier)) : '') + '</div>') : '';
                                                                    items.push('<li class="mb-2 p-2" style="border-left:3px solid #e31414;background:rgba(0,0,0,0.04);">');
                                                                    items.push('<div><small class="text-muted">' + when + '</small></div>');
                                                                    items.push('<div><strong>' + status + '</strong></div>');
                                                                    if (note) items.push('<div>' + note + '</div>');
                                                                    if (tn) items.push(tn);
                                                                    items.push('</li>');
                                                                });
                                                                items.push('</ul>');
                                                                container.innerHTML = items.join('');
                                                            })
                                                            .catch(err => {
                                                                const container = document.getElementById('orderTracking_' + o.id);
                                                                if (container) container.innerHTML = '<div class="alert alert-warning">Could not load tracking.</div>';
                                                            });
                                                })
                                                .catch(err => {
                                                    console.error(err);
                                                    const msg = err && err.message ? err.message : 'Failed to load order.';
                                                    orderModalBody.innerHTML = '<div class="alert alert-danger">' + escapeHtml(msg) + '</div>';
                                                });
                                });
                        });

                        function escapeHtml(s) {
                                if (s === null || s === undefined) return '';
                                return String(s)
                                        .replace(/&/g, '&amp;')
                                        .replace(/</g, '&lt;')
                                        .replace(/>/g, '&gt;')
                                        .replace(/"/g, '&quot;')
                                        .replace(/'/g, '&#039;');
                        }
                })();
        </script>
</body>
</html>
