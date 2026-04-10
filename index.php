<?php 
require 'db.php';
include 'header.php'; 

$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$low_stock = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity <= 5")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(subtotal) FROM orders WHERE status = 'Paid'")->fetchColumn() ?: 0;

$paid_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Paid'")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$total_for_chart = ($paid_orders + $pending_orders) ?: 1;
$paid_percentage = ($paid_orders / $total_for_chart) * 100;

$analytics_products = $pdo->query("SELECT product_name, quantity FROM products ORDER BY quantity DESC LIMIT 5")->fetchAll();

$order_progress = min(($total_orders / 100) * 100, 100); 
?>

<script src="js/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --body-bg: #f1f5f9;
        --card-bg: #ffffff;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --accent-blue: #2563eb;
        --accent-success: #10b981;
        --accent-warning: #f59e0b;
        --accent-danger: #ef4444;
        --border-dashed: #cbd5e1;
    }

    body { background-color: var(--body-bg); color: var(--text-main); font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
    .dashboard-container { max-width: 1140px; margin: 2.5rem auto; padding: 0 20px; }

    .bento-card {
        background: var(--card-bg);
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        height: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .bento-card:hover { 
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .stat-label { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted); }
    .stat-value { font-size: 1.8rem; font-weight: 800; line-height: 1; margin: 8px 0; }
    .progress-track { background: #f1f5f9; height: 8px; border-radius: 10px; overflow: hidden; }
    .progress-fill { height: 100%; border-radius: 10px; transition: width 1.2s ease; }

    .action-item {
        transition: all 0.2s ease;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .action-item:hover {
        background: #fff !important;
        border-color: var(--accent-blue) !important;
        transform: translateX(5px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .icon-box {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        font-size: 1.2rem;
    }

    @keyframes pulse-red {
        0% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(0.95); }
        100% { opacity: 1; transform: scale(1); }
    }
    .animate-pulse {
        animation: pulse-red 2s infinite ease-in-out;
    }

    .fs-6 { font-size: 1rem !important; }
</style>

<div class="dashboard-container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold h3 mb-1">Operational Command</h1>
            <p class="text-muted mb-0">System status and logistics overview.</p>
        </div>
        <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm small">
            <span class="text-success">●</span> Local Sync
        </span>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="bento-card">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <span class="stat-label">Total Paid Revenue</span>
                        <div class="stat-value text-primary">₱<?= number_format($total_revenue, 2) ?></div>
                        <p class="small text-muted mt-2">Value from all <span class="badge bg-success-subtle text-success">Paid</span> orders.</p>
                    </div>
                    <div style="font-size: 2rem; opacity: 0.2;">🏦</div>
                </div>
                <div class="progress-track">
                    <div class="progress-fill bg-primary" style="width: 75%;"></div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <a href="results.php" class="bento-card text-decoration-none">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="stat-label">System Analytics</span>
                    <span id="connectionStatus" class="badge rounded-pill" style="font-size: 0.6rem;">Checking...</span>
                </div>
                
                <div class="row align-items-center g-0">
                    <div class="col-5 text-center">
                        <div style="height: 110px; width: 100%;">
                            <canvas id="miniPieChart"></canvas>
                        </div>
                    </div>
                    <div class="col-7 ps-3">
                        <div class="small mb-1 d-flex justify-content-between">
                            <span class="text-muted small">Paid</span> 
                            <span class="fw-bold text-success"><?= $paid_orders ?></span>
                        </div>
                        <div class="small d-flex justify-content-between">
                            <span class="text-muted small">Pending</span> 
                            <span class="fw-bold text-warning"><?= $pending_orders ?></span>
                        </div>
                        <hr class="my-2 opacity-25">
                        <div class="text-center">
                            <div class="small text-muted" style="font-size: 0.65rem; font-weight: 600;">Success Rate</div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4" style="height: 90px; width: 100%;">
                    <canvas id="miniBarChart"></canvas>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="view_product.php" class="bento-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="stat-label">Inventory Logistics</span>
                    <?php if($low_stock > 0): ?>
                        <span class="badge bg-danger animate-pulse" style="font-size: 0.6rem;">Action Required</span>
                    <?php else: ?>
                        <span class="badge bg-success" style="font-size: 0.6rem;">Stable</span>
                    <?php endif; ?>
                </div>
                
                <div class="stat-value d-flex align-items-baseline">
                    <?= $low_stock ?>
                    <span class="text-muted ms-2 fs-6 fw-normal">Critical Items</span>
                </div>

                <div class="progress-track mt-3" style="height: 10px;">
                    <div class="progress-fill <?= ($low_stock > 0) ? 'bg-danger' : 'bg-success' ?>" 
                         style="width: <?= ($low_stock > 0) ? '100' : '0' ?>%;"></div>
                </div>
                
                <div class="mt-3">
                    <p class="small text-muted mb-0" style="line-height: 1.4;">
                        <?= ($low_stock > 0) 
                            ? "There are <strong>$low_stock</strong> items with 5 units or less. Immediate restock recommended." 
                            : "All product levels are currently above the safety threshold." ?>
                    </p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="view_orders.php" class="bento-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="stat-label">Order Velocity</span>
                    <span class="text-muted small" style="font-size: 0.7rem;">Target: 100</span>
                </div>

                <div class="stat-value">
                    <?= $total_orders ?>
                    <span class="fs-6 fw-normal text-muted">/ 100</span>
                </div>

                <?php 
                    $velocity_color = 'bg-primary';
                    if ($order_progress > 80) $velocity_color = 'bg-success';
                    elseif ($order_progress > 40) $velocity_color = 'bg-warning';
                ?>
                <div class="progress-track mt-3">
                    <div class="progress-fill <?= $velocity_color ?>" style="width: <?= $order_progress ?>%;"></div>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <div class="small">
                        <span class="fw-bold"><?= round($order_progress) ?>%</span> 
                        <span class="text-muted">of daily goal</span>
                    </div>
                    <div class="icon-box" style="width:25px; height:25px; font-size: 0.8rem;">🚀</div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <div class="bento-card">
                <span class="stat-label d-block mb-3">System Construction</span>
                
                <div class="d-flex flex-column gap-2">
                    <a href="create_order.php" class="action-item d-flex align-items-center p-3 rounded-4 text-decoration-none text-dark">
                        <div class="icon-box me-3">📝</div>
                        <div>
                            <div class="fw-bold small">New Order</div>
                            <div class="text-muted" style="font-size: 0.7rem;">Process a transaction</div>
                        </div>
                    </a>

                    <a href="add_product.php" class="action-item d-flex align-items-center p-3 rounded-4 text-decoration-none text-dark">
                        <div class="icon-box me-3">📦</div>
                        <div>
                            <div class="fw-bold small">New Product</div>
                            <div class="text-muted" style="font-size: 0.7rem;">Expand your menu</div>
                        </div>
                    </a>

                    <a href="add_customer.php" class="action-item d-flex align-items-center p-3 rounded-4 text-decoration-none text-dark">
                        <div class="icon-box me-3">👤</div>
                        <div>
                            <div class="fw-bold small">New Client</div>
                            <div class="text-muted" style="font-size: 0.7rem;">Register a customer profile</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    /** * AUTOMATIC ONLINE/OFFLINE DETECTION
     */
    function updateOnlineStatus() {
        const statusBadge = document.getElementById('connectionStatus');
        if (navigator.onLine) {
            statusBadge.textContent = 'Online Mode';
            statusBadge.className = 'badge bg-success-subtle text-success rounded-pill';
        } else {
            statusBadge.textContent = 'Offline Mode';
            statusBadge.className = 'badge bg-primary-subtle text-primary rounded-pill';
        }
    }

    // Initialize on load
    window.addEventListener('load', updateOnlineStatus);
    // Listen for changes
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);

    /** * CHART LOGIC
     */
    const centerPercentPlugin = {
        id: 'centerPercent',
        beforeDraw(chart) {
            const { ctx, chartArea: { width, height } } = chart;
            ctx.save();
            const x = width / 2;
            const y = height / 2;
            ctx.font = 'bold 16px sans-serif';
            ctx.fillStyle = '#0f172a';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('<?= round($paid_percentage) ?>%', x, y);
            ctx.restore();
        }
    };

    const ctxPie = document.getElementById('miniPieChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: ['Paid', 'Pending'],
            datasets: [{
                data: [<?= $paid_orders ?>, <?= $pending_orders ?>],
                backgroundColor: ['#10b981', '#f59e0b'],
                borderWidth: 0,
                cutout: '78%' 
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        },
        plugins: [centerPercentPlugin]
    });

    const ctxBar = document.getElementById('miniBarChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($analytics_products, 'product_name')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($analytics_products, 'quantity')) ?>,
                backgroundColor: '#2563eb',
                borderRadius: 4,
                barThickness: 10
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { display: false },
                x: { 
                    grid: { display: false },
                    ticks: { font: { size: 7, weight: 'bold' } }
                }
            }
        }
    });
</script>

<?php include 'footer.php'; ?>