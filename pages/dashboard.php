<?php
include "../config/db.php";
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

$data = $conn->query("SELECT * FROM matches ORDER BY match_date DESC");
$totalMatches = $data->num_rows;
$data->data_seek(0); // Reset pointer

// Calculate stats
$statsQuery = $conn->query("SELECT 
    COUNT(*) as total_matches,
    COALESCE(SUM(total_six), 0) as total_sixes,
    COALESCE(SUM(total_four), 0) as total_fours,
    COALESCE(SUM(total_runs), 0) as total_runs
    FROM matches");
$stats = $statsQuery->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cricket ODI Manager - Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="header">
            <div class="logo">
                <h1>Cricket ODI Manager</h1>
                <span>Welcome, <?php echo $_SESSION['user']; ?></span>
            </div>
            <a href="../auth/logout.php" class="logout-btn">Logout</a>
        </div>
        
        <div class="stats-cards">
            <div class="stat-card">
                <h3>Total Matches</h3>
                <div class="value"><?php echo $stats['total_matches']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Sixes</h3>
                <div class="value"><?php echo $stats['total_sixes']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Fours</h3>
                <div class="value"><?php echo $stats['total_fours']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Runs</h3>
                <div class="value"><?php echo number_format($stats['total_runs']); ?></div>
            </div>
        </div>
        
        <div class="actions">
            <a href="add_match.php" class="add-match-btn">+ Add New Match</a>
        </div>
        
        <div class="matches-table">
            <div class="table-header">
                <h2>Match Records (<?php echo $totalMatches; ?>)</h2>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Match ID</th>
                            <th>Date</th>
                            <th>Teams</th>
                            <th>Venue</th>
                            <th>Score</th>
                            <th>Result</th>
                            <th>Man of Match</th>
                            <th>Sixes/Fours</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($m = $data->fetch_assoc()) { ?>
                        <tr>
                            <td><span class="badge badge-green"><?= $m['match_id'] ?></span></td>
                            <td><?= date('d M Y', strtotime($m['match_date'])) ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="badge badge-blue"><?= $m['team1_short'] ?></span>
                                    vs
                                    <span class="badge badge-red"><?= $m['team2_short'] ?></span>
                                </div>
                                <small><?= $m['series_name'] ?> - Match <?= $m['match_number'] ?></small>
                            </td>
                            <td><?= $m['venue'] ?>, <?= $m['city'] ?></td>
                            <td>
                                <div><strong><?= $m['team1_short'] ?>:</strong> <?= $m['team1_score'] ?>/<?= $m['team1_wickets'] ?> (<?= $m['team1_overs'] ?>)</div>
                                <div><strong><?= $m['team2_short'] ?>:</strong> <?= $m['team2_score'] ?>/<?= $m['team2_wickets'] ?> (<?= $m['team2_overs'] ?>)</div>
                            </td>
                            <td>
                                <span class="badge <?= strpos($m['result'], 'won') !== false ? 'badge-green' : 'badge-orange' ?>">
                                    <?= $m['result'] ?>
                                </span>
                                <div style="font-size: 12px; color: #ccc;"><?= $m['win_margin'] ?></div>
                                <div style="font-size: 11px; color: #aaa;">Toss: <?= $m['toss_winner'] ?> chose to <?= $m['toss_decision'] ?></div>
                            </td>
                            <td><?= $m['man_of_the_match'] ?></td>
                            <td>
                                <div><strong>6s:</strong> <?= $m['total_six'] ?></div>
                                <div><strong>4s:</strong> <?= $m['total_four'] ?></div>
                                <div><strong>Extras:</strong> <?= $m['extras'] ?></div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>