<?php
require_once 'config/database.php';
$pageTitle = 'Dashboard - Nutrition Office';
include 'includes/header.php';

$conn = getDBConnection();

// Get statistics
$stats = [];

// Total households
$result = $conn->query("SELECT COUNT(*) as total FROM household_profiles");
$stats['households'] = $result->fetch_assoc()['total'];

// Total population
$result = $conn->query("SELECT SUM(number_of_members) as total FROM household_profiles");
$stats['population'] = $result->fetch_assoc()['total'] ?? 0;

// Total summaries
$result = $conn->query("SELECT COUNT(*) as total FROM survey_summaries");
$stats['summaries'] = $result->fetch_assoc()['total'];

// Recent households
$result = $conn->query("SELECT * FROM household_profiles ORDER BY created_at DESC LIMIT 5");
$recent_households = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <h3>Total Households</h3>
        <div class="number"><?php echo number_format($stats['households']); ?></div>
        <a href="view_households.php">View All →</a>
    </div>
    
    <div class="dashboard-card">
        <h3>Total Population</h3>
        <div class="number"><?php echo number_format($stats['population']); ?></div>
        <a href="view_households.php">View Details →</a>
    </div>
    
    <div class="dashboard-card">
        <h3>Survey Summaries</h3>
        <div class="number"><?php echo number_format($stats['summaries']); ?></div>
        <a href="summary_form.php">View/Add →</a>
    </div>
</div>

<div class="form-container">
    <h2>Quick Actions</h2>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1.5rem;">
        <a href="household_form.php" class="btn btn-primary">Add New Household Profile</a>
        <a href="summary_form.php" class="btn btn-success">Create Survey Summary</a>
        <a href="view_households.php" class="btn btn-secondary">View All Households</a>
    </div>
</div>

<?php if (!empty($recent_households)): ?>
<div class="table-container">
    <h2>Recent Household Profiles</h2>
    <table>
        <thead>
            <tr>
                <th>HH Number</th>
                <th>Barangay</th>
                <th>Purok/Sito</th>
                <th>Members</th>
                <th>Date Created</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent_households as $household): ?>
            <tr>
                <td><?php echo htmlspecialchars($household['household_number']); ?></td>
                <td><?php echo htmlspecialchars($household['barangay']); ?></td>
                <td><?php echo htmlspecialchars($household['purok_sito'] ?? 'N/A'); ?></td>
                <td><?php echo $household['number_of_members']; ?></td>
                <td><?php echo date('M d, Y', strtotime($household['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
