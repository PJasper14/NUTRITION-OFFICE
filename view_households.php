<?php
require_once 'config/database.php';
$pageTitle = 'View Households';
include 'includes/header.php';

$conn = getDBConnection();

// Get filter parameters
$barangay_filter = $_GET['barangay'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where = [];
$params = [];
$types = '';

if (!empty($barangay_filter)) {
    $where[] = "barangay = ?";
    $params[] = $barangay_filter;
    $types .= 's';
}

if (!empty($search)) {
    $where[] = "(household_number LIKE ? OR father_name LIKE ? OR mother_name LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'sss';
}

$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM household_profiles $where_clause";
$count_stmt = $conn->prepare($count_sql);
if (!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['total'];

// Pagination
$page = intval($_GET['page'] ?? 1);
$per_page = 20;
$offset = ($page - 1) * $per_page;
$total_pages = ceil($total / $per_page);

// Get households
$sql = "SELECT * FROM household_profiles $where_clause ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$types .= 'ii';
$params[] = $per_page;
$params[] = $offset;
$stmt->bind_param($types, ...$params);
$stmt->execute();
$households = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get unique barangays for filter
$barangay_result = $conn->query("SELECT DISTINCT barangay FROM household_profiles ORDER BY barangay");
$barangays = [];
while ($row = $barangay_result->fetch_assoc()) {
    $barangays[] = $row['barangay'];
}
?>

<div class="form-container">
    <h1>Household Profiles</h1>
    
    <!-- Filters -->
    <form method="GET" style="margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap; align-items: end;">
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label for="barangay_filter">Filter by Barangay:</label>
            <select id="barangay_filter" name="barangay">
                <option value="">All Barangays</option>
                <?php foreach ($barangays as $bg): ?>
                <option value="<?php echo htmlspecialchars($bg); ?>" <?php echo $barangay_filter == $bg ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($bg); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label for="search">Search (HH Number/Name):</label>
            <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search...">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="view_households.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>
    
    <p style="margin-bottom: 1rem;">Total: <strong><?php echo number_format($total); ?></strong> household(s)</p>
    
    <?php if (empty($households)): ?>
    <div class="alert alert-info">No households found.</div>
    <?php else: ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>HH Number</th>
                    <th>Barangay</th>
                    <th>Purok/Sito</th>
                    <th>Members</th>
                    <th>Father</th>
                    <th>Mother</th>
                    <th>Family Planning</th>
                    <th>Date Created</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($households as $hh): ?>
                <tr>
                    <td><?php echo htmlspecialchars($hh['household_number']); ?></td>
                    <td><?php echo htmlspecialchars($hh['barangay']); ?></td>
                    <td><?php echo htmlspecialchars($hh['purok_sito'] ?? 'N/A'); ?></td>
                    <td><?php echo $hh['number_of_members']; ?></td>
                    <td><?php echo htmlspecialchars($hh['father_name'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($hh['mother_name'] ?? 'N/A'); ?></td>
                    <td><?php echo $hh['family_planning']; ?></td>
                    <td><?php echo date('M d, Y', strtotime($hh['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div style="margin-top: 2rem; text-align: center;">
        <?php if ($page > 1): ?>
        <a href="?page=<?php echo $page-1; ?>&barangay=<?php echo urlencode($barangay_filter); ?>&search=<?php echo urlencode($search); ?>" class="btn btn-secondary">Previous</a>
        <?php endif; ?>
        
        <span style="margin: 0 1rem;">Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>
        
        <?php if ($page < $total_pages): ?>
        <a href="?page=<?php echo $page+1; ?>&barangay=<?php echo urlencode($barangay_filter); ?>&search=<?php echo urlencode($search); ?>" class="btn btn-secondary">Next</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php
$conn->close();
include 'includes/footer.php';
?>
