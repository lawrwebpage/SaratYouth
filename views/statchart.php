<?php
$page_title = 'Statistics - SABAY Organization';
require_once __DIR__ . '/layouts/header.php';
?>

<!-- Add Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="content">
    <h4 class="mb-4 text-center"><i class="bi bi-bar-chart-line me-2 text-warning"></i>Community Statistics</h4>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-gender-ambiguous me-2"></i>Gender Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="genderChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-calendar3 me-2"></i>Age Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="ageChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4 mx-auto">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Role Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="roleChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Get data from PHP
    const genderData = <?php echo json_encode($gender_counts ?? []); ?>;
    const ageData = <?php echo json_encode($age_counts ?? []); ?>;
    
    // Process gender data
    const genderLabels = genderData.map(item => item.gender);
    const genderCounts = genderData.map(item => parseInt(item.count));
    
    // Process age data
    const ageLabels = ageData.map(item => item.age);
    const ageCounts = ageData.map(item => parseInt(item.count));
    
    // Role data (you might need to pass this from controller)
    const roleData = <?php 
        $role_stats = [];
        if (isset($role_counts)) {
            $role_stats = $role_counts;
        }
        echo json_encode($role_stats); 
    ?>;
    
    // Gender Chart
    new Chart(document.getElementById('genderChart'), {
        type: 'pie',
        data: {
            labels: genderLabels,
            datasets: [{
                data: genderCounts,
                backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#fff'
                    }
                }
            }
        }
    });
    
    // Age Chart
    new Chart(document.getElementById('ageChart'), {
        type: 'bar',
        data: {
            labels: ageLabels,
            datasets: [{
                label: 'Number of People',
                data: ageCounts,
                backgroundColor: '#36A2EB',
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
                    ticks: {
                        color: '#fff'
                    },
                    grid: {
                        color: 'rgba(255,255,255,0.1)'
                    }
                },
                x: {
                    ticks: {
                        color: '#fff'
                    },
                    grid: {
                        color: 'rgba(255,255,255,0.1)'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#fff'
                    }
                }
            }
        }
    });
    
    // Role Chart
    new Chart(document.getElementById('roleChart'), {
        type: 'doughnut',
        data: {
            labels: ['Users', 'Officers', 'Admins'],
            datasets: [{
                data: [
                    roleData.user || 0,
                    roleData.officer || 0,
                    roleData.admin || 1
                ],
                backgroundColor: ['#6c757d', '#fd7e14', '#dc3545'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#fff'
                    }
                }
            }
        }
    });
});
</script>

<?php
require_once __DIR__ . '/layouts/footer.php';
?>