<?php 
require 'db.php';
include 'header.php'; 

$product_data = $pdo->query("SELECT product_name, quantity FROM products ORDER BY quantity DESC LIMIT 6")->fetchAll();
$prod_names = array_column($product_data, 'product_name');
$prod_qtys = array_column($product_data, 'quantity');

$order_stats = $pdo->query("SELECT 
    SUM(CASE WHEN status = 'Paid' THEN 1 ELSE 0 END) as paid_count,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_count
    FROM orders")->fetch();

$total_orders_count = ($order_stats['paid_count'] + $order_stats['pending_count']) ?: 1;
$paid_ratio = round(($order_stats['paid_count'] / $total_orders_count) * 100);

$revenue_data = $pdo->query("SELECT product_name, SUM(subtotal) as total_rev 
    FROM orders WHERE status = 'Paid' 
    GROUP BY product_name ORDER BY total_rev DESC LIMIT 5")->fetchAll();
$rev_names = array_column($revenue_data, 'product_name');
$rev_totals = array_column($revenue_data, 'total_rev');

$location_data = $pdo->query("SELECT address, COUNT(*) as count FROM customers 
                             WHERE address IS NOT NULL AND address != '' 
                             GROUP BY address ORDER BY count DESC LIMIT 5")->fetchAll();
$loc_labels = array_column($location_data, 'address');
$loc_counts = array_column($location_data, 'count');
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/chart.js"></script>

<style>
    .results-container { max-width: 1200px; margin: 2rem auto; padding: 0 15px; }
    .stat-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #f0f0f0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        padding: 20px;
        height: 100%;
        transition: transform 0.3s ease;
    }
    .stat-card:hover { transform: translateY(-5px); }
    .card-title { font-weight: 700; color: #2d3436; font-size: 1rem; margin-bottom: 1.5rem; }
    .chart-container { position: relative; height: 250px; width: 100%; }
</style>

<div class="results-container">
    <div class="mb-4">
        <h2 class="fw-bold">Business Intelligence</h2>
        
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Inventory Levels (Top Products)</h5>
                    <a href="view_product.php" class="btn btn-sm btn-light border text-primary" style="font-size: 0.7rem;">View Details</a>
                </div>
                <div class="chart-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="stat-card text-center">
                <h5 class="card-title text-start">Order Fulfillment Status</h5>
                <div class="chart-container" style="height: 220px;">
                    <canvas id="pieChart"></canvas>
                </div>
                <div class="mt-3 small text-muted">
                    Total tracked orders: <?= $total_orders_count ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <h5 class="card-title">Revenue by Product (PHP)</h5>
                <div class="chart-container">
                    <canvas id="revChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Customer Distribution by Location</h5>
                    <a href="view_customers.php" class="btn btn-sm btn-light border text-primary" style="font-size: 0.7rem;">Manage Clients</a>
                </div>
                <div class="chart-container">
                    <canvas id="locationChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const centerTextPlugin = {
        id: 'centerText',
        afterDraw(chart) {
            if (chart.config.type !== 'doughnut') return;
            const { ctx, chartArea: { top, width, height } } = chart;
            ctx.save();
            const text = chart.config.options.elements.center.text;
            const subtext = chart.config.options.elements.center.subtext;
            ctx.font = 'bold 24px Inter, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = '#0f172a';
            ctx.fillText(text, width / 2, height / 2 + top - 5);
            ctx.font = '600 12px Inter, sans-serif';
            ctx.fillStyle = '#64748b';
            ctx.fillText(subtext, width / 2, height / 2 + top + 15);
            ctx.restore();
        }
    };

    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($prod_names) ?>,
            datasets: [{
                label: 'Stock Quantity',
                data: <?= json_encode($prod_qtys) ?>,
                backgroundColor: 'rgba(37, 99, 235, 0.7)',
                borderRadius: 8
            }]
        },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('pieChart'), {
        type: 'doughnut',
        data: {
            labels: ['Paid', 'Pending'],
            datasets: [{
                data: [<?= $order_stats['paid_count'] ?>, <?= $order_stats['pending_count'] ?>],
                backgroundColor: ['#10b981', '#f59e0b'],
                borderWidth: 0,
                cutout: '75%'
            }]
        },
        options: { 
            maintainAspectRatio: false,
            elements: { center: { text: '<?= $paid_ratio ?>%', subtext: 'PAID' } },
            plugins: { legend: { position: 'bottom' } }
        },
        plugins: [centerTextPlugin]
    });

    new Chart(document.getElementById('revChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($rev_names) ?>,
            datasets: [{
                label: 'Revenue (₱)',
                data: <?= json_encode($rev_totals) ?>,
                backgroundColor: '#10b981',
                borderRadius: 5
            }]
        },
        options: { indexAxis: 'y', maintainAspectRatio: false }
    });

    new Chart(document.getElementById('locationChart'), {
        type: 'polarArea',
        data: {
            labels: <?= json_encode($loc_labels) ?>,
            datasets: [{
                label: 'Customers',
                data: <?= json_encode($loc_counts) ?>,
                backgroundColor: [
                    'rgba(37, 99, 235, 0.7)',
                    'rgba(16, 185, 129, 0.7)',
                    'rgba(245, 158, 11, 0.7)',
                    'rgba(239, 68, 68, 0.7)',
                    'rgba(139, 92, 246, 0.7)'
                ]
            }]
        },
        options: { 
            maintainAspectRatio: false,
            scales: { r: { ticks: { display: false } } },
            plugins: { legend: { position: 'right' } }
        }
    });
</script>

<?php include 'footer.php'; ?>