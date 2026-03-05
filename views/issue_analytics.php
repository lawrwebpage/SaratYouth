<?php
$page_title = 'Issue Analytics - SABAY Organization';
require_once __DIR__ . '/layouts/header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="content">
    <h4 class="mb-4"><i class="bi bi-graph-up-arrow me-2 text-warning"></i>Issue Analytics Dashboard</h4>

    <!-- Filter Section -->
    <div class="card bg-dark border-warning mb-4">
        <div class="card-body">
            <h5 class="text-warning mb-3"><i class="bi bi-funnel"></i> Filter Analytics</h5>
            <form action="<?php echo BASE_URL; ?>index.php" method="GET">
                <input type="hidden" name="controller" value="issue">
                <input type="hidden" name="action" value="analytics">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white">From Date</label>
                        <input type="date" name="start_date" class="form-control bg-dark text-white border-warning" 
                               value="<?php echo $filters['start_date'] ?? ''; ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white">To Date</label>
                        <input type="date" name="end_date" class="form-control bg-dark text-white border-warning" 
                               value="<?php echo $filters['end_date'] ?? ''; ?>">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label text-white">Month</label>
                        <select name="month" class="form-control bg-dark text-white border-warning">
                            <option value="">All</option>
                            <?php for ($m = 1; $m <= 12; $m++): 
                                $monthName = date('F', mktime(0, 0, 0, $m, 1));
                                $selected = ($filters['month'] ?? '') == $m ? 'selected' : '';
                            ?>
                                <option value="<?php echo $m; ?>" <?php echo $selected; ?>><?php echo $monthName; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label text-white">Year</label>
                        <select name="year" class="form-control bg-dark text-white border-warning">
                            <option value="">All</option>
                            <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): 
                                $selected = ($filters['year'] ?? '') == $y ? 'selected' : '';
                            ?>
                                <option value="<?php echo $y; ?>" <?php echo $selected; ?>><?php echo $y; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label text-white">Status</label>
                        <select name="status" class="form-control bg-dark text-white border-warning">
                            <option value="">All</option>
                            <option value="pending" <?php echo ($filters['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="in_progress" <?php echo ($filters['status'] ?? '') == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="resolved" <?php echo ($filters['status'] ?? '') == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                        </select>
                    </div>
                </div>
                
                <div class="text-center">
                    <button type="submit" class="btn btn-warning me-2">Apply Filters</button>
                    <a href="<?php echo BASE_URL; ?>index.php?controller=issue&action=analytics" class="btn btn-outline-warning">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3><?php echo $total_issues; ?></h3>
                    <p class="mb-0">Total Issues</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3><?php echo $pending_count; ?></h3>
                    <p class="mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h3><?php echo $in_progress_count; ?></h3>
                    <p class="mb-0">In Progress</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3><?php echo $resolved_count; ?></h3>
                    <p class="mb-0">Resolved</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Charts -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Weekly Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="weeklyChart" style="height: 250px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Monthly Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" style="height: 250px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Yearly Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="yearlyChart" style="height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Frequent Issues Charts -->
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Weekly Top Concerns</h5>
                </div>
                <div class="card-body">
                    <canvas id="frequentWeeklyChart" style="height: 250px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Monthly Top Concerns</h5>
                </div>
                <div class="card-body">
                    <canvas id="frequentMonthlyChart" style="height: 250px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Yearly Top Concerns</h5>
                </div>
                <div class="card-body">
                    <canvas id="frequentYearlyChart" style="height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Button -->
    <div class="text-center mt-4">
        <a href="<?php echo BASE_URL; ?>index.php?controller=issue&action=export<?php 
            if (!empty($filters)) {
                echo '&' . http_build_query(array_filter($filters));
            }
        ?>" class="btn btn-success">
            <i class="bi bi-download"></i> Export Report
        </a>
    </div>
</div>

<script>
$(document).ready(function() {
    // Create charts
    function createDoughnutChart(ctx, data, label) {
        return new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'In Progress', 'Resolved'],
                datasets: [{
                    data: [
                        data.pending || 0,
                        data.in_progress || 0,
                        data.resolved || 0
                    ],
                    backgroundColor: ['#dc3545', '#ffc107', '#28a745'],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: { color: '#fff' }
                    }
                }
            }
        });
    }

    function createBarChart(ctx, labels, data, label) {
        return new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Reports',
                    data: data,
                    backgroundColor: '#ffc107',
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#fff' },
                        grid: { color: 'rgba(255,255,255,0.1)' }
                    },
                    x: {
                        ticks: { 
                            color: '#fff',
                            maxRotation: 45
                        },
                        grid: { color: 'rgba(255,255,255,0.1)' }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // Initialize charts with PHP data
    const weeklyData = <?php echo json_encode($weekly ?? ['pending' => 0, 'in_progress' => 0, 'resolved' => 0]); ?>;
    const monthlyData = <?php echo json_encode($monthly ?? ['pending' => 0, 'in_progress' => 0, 'resolved' => 0]); ?>;
    const yearlyData = <?php echo json_encode($yearly ?? ['pending' => 0, 'in_progress' => 0, 'resolved' => 0]); ?>;
    
    createDoughnutChart(document.getElementById('weeklyChart'), weeklyData, 'Weekly');
    createDoughnutChart(document.getElementById('monthlyChart'), monthlyData, 'Monthly');
    createDoughnutChart(document.getElementById('yearlyChart'), yearlyData, 'Yearly');
    
    // Frequent issues charts
    const weeklyIssues = <?php 
        $weekly_labels = [];
        $weekly_counts = [];
        foreach ($weekly_issues as $issue) {
            $weekly_labels[] = $issue['tag'] ?? 'Uncategorized';
            $weekly_counts[] = $issue['count'];
        }
        echo json_encode(['labels' => $weekly_labels, 'counts' => $weekly_counts]);
    ?>;
    
    const monthlyIssues = <?php 
        $monthly_labels = [];
        $monthly_counts = [];
        foreach ($monthly_issues as $issue) {
            $monthly_labels[] = $issue['tag'] ?? 'Uncategorized';
            $monthly_counts[] = $issue['count'];
        }
        echo json_encode(['labels' => $monthly_labels, 'counts' => $monthly_counts]);
    ?>;
    
    const yearlyIssues = <?php 
        $yearly_labels = [];
        $yearly_counts = [];
        foreach ($yearly_issues as $issue) {
            $yearly_labels[] = $issue['tag'] ?? 'Uncategorized';
            $yearly_counts[] = $issue['count'];
        }
        echo json_encode(['labels' => $yearly_labels, 'counts' => $yearly_counts]);
    ?>;
    
    createBarChart(document.getElementById('frequentWeeklyChart'), weeklyIssues.labels, weeklyIssues.counts, 'Weekly');
    createBarChart(document.getElementById('frequentMonthlyChart'), monthlyIssues.labels, monthlyIssues.counts, 'Monthly');
    createBarChart(document.getElementById('frequentYearlyChart'), yearlyIssues.labels, yearlyIssues.counts, 'Yearly');
});
</script>

<?php
require_once __DIR__ . '/layouts/footer.php';
?>