<div class="container py-5">

    <!-- =======================
        STAT CARDS
    ======================== -->
    <div class="row row-cols-1 row-cols-md-5 g-4 mb-5">

        <?php
        $stats = [
            ['Users', $totalUsers, 'fa-users', 'primary'],
            ['Courses', $totalCourses ?? 0, 'fa-book', 'info'],
            ['Quizzes', $totalQuizzes, 'fa-clipboard-list', 'success'],
            ['Attempts', $totalAttempts, 'fa-user-graduate', 'warning'],
            ['Revenue', $totalRevenue ?? 0, 'fa-indian-rupee-sign', 'danger']
        ];
        ?>

        <?php foreach($stats as $stat): ?>
        <div class="col">
            <div class="glass-stat text-center p-4 h-100">
                <div class="icon-circle bg-<?= $stat[3] ?>">
                    <i class="fas <?= $stat[2] ?>"></i>
                </div>
                <p class="stat-label"><?= $stat[0] ?></p>
                <h3 class="stat-value counter"
                    data-value="<?= is_numeric($stat[1]) ? $stat[1] : 0 ?>">
                    <?= $stat[0] === 'Revenue' ? '₹'.number_format($stat[1]) : number_format($stat[1]) ?>
                </h3>
            </div>
        </div>
        <?php endforeach; ?>

    </div>


    <!-- =======================
        ANALYTICS SECTION
    ======================== -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-4">Monthly Users</h5>
                <canvas id="usersChart"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-4">Monthly Revenue</h5>
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-4">Monthly Attempts</h5>
                <canvas id="attemptsChart"></canvas>
            </div>
        </div>

    </div>


    <!-- =======================
        MANAGEMENT + STATUS
    ======================== -->
    <div class="row g-4">

        <div class="col-md-8">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold mb-4">Quick Management</h5>

                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="index.php?page=admin_add_quiz" class="admin-btn">
                            <i class="fas fa-plus-circle"></i> Create Quiz
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?page=admin_courses" class="admin-btn">
                            <i class="fas fa-book"></i> Manage Courses
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?page=admin_certificates" class="admin-btn">
                            <i class="fas fa-certificate"></i> Certificates
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?page=admin_users" class="admin-btn">
                            <i class="fas fa-user-edit"></i> Users
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php?page=logout" class="admin-btn logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold mb-4">System Status</h5>

                <div class="notification success">
                    <i class="fas fa-check-circle"></i>
                    All systems operational
                </div>

                <div class="notification info mt-3">
                    <i class="fas fa-user-plus"></i>
                    5 new users today
                </div>
            </div>
        </div>

    </div>

</div>


<!-- =======================
    CHART.JS CDN
======================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const monthLabels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

const usersData = <?= json_encode($usersData ?? array_fill(0,12,0)) ?>;
const revenueData = <?= json_encode($revenueData ?? array_fill(0,12,0)) ?>;
const attemptsData = <?= json_encode($attemptsData ?? array_fill(0,12,0)) ?>;


// USERS CHART
new Chart(document.getElementById('usersChart'), {
    type: 'line',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Users',
            data: usersData,
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78,115,223,0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});


// REVENUE CHART
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Revenue',
            data: revenueData,
            backgroundColor: '#1cc88a'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});


// ATTEMPTS CHART
new Chart(document.getElementById('attemptsChart'), {
    type: 'line',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Attempts',
            data: attemptsData,
            borderColor: '#f6c23e',
            backgroundColor: 'rgba(246,194,62,0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});


// =======================
// ANIMATED COUNTERS
// =======================
document.querySelectorAll('.counter').forEach(counter => {
    const updateCount = () => {
        const target = +counter.getAttribute('data-value');
        const count = +counter.innerText.replace(/[^0-9]/g,'');
        const increment = target / 50;

        if(count < target) {
            counter.innerText = Math.ceil(count + increment);
            setTimeout(updateCount, 20);
        } else {
            counter.innerText = target.toLocaleString();
        }
    };
    updateCount();
});
</script>
