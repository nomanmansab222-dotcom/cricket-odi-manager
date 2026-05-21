<?php
include "../config/db.php";
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Match - Cricket ODI Manager</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="match-form-page">
        <div class="form-header">
            <h1 style="color: #11f72fff;">Add New ODI Match</h1>
            <a href="dashboard.php" class="back-btn">← Back</a>
        </div>
        
        <form method="POST" action="../actions/save_match.php" class="match-form">
            
            <!-- Section 1: Match Information -->
            <div class="form-section">
                <h3>Match Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Match ID *</label>
                        <input type="text" name="match_id" placeholder="ODI-2026-001" required>
                    </div>
                    <div class="form-group">
                        <label>Match Date *</label>
                        <input type="date" name="match_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Series Name *</label>
                        <input type="text" name="series_name" placeholder="ICC World Cup 2023" required>
                    </div>
                    <div class="form-group">
                        <label>Match Number *</label>
                        <input type="text" name="match_number" placeholder="1, 2, 3..." required>
                    </div>
                </div>
            </div>
            
            <!-- Section 2: Teams -->
            <div class="form-section">
                <h3>Teams Information</h3>
                <div class="form-row">
                    <div class="team-box" style="flex: 1;">
                        <h4>Team 1</h4>
                        <div class="form-group">
                            <label>Team Name *</label>
                            <input type="text" name="team1" placeholder="e.g., India" required>
                        </div>
                        <div class="form-group">
                            <label>Short Code *</label>
                            <input type="text" name="team1_short" placeholder="IND" maxlength="3" required>
                        </div>
                    </div>
                    <div class="team-box" style="flex: 1;">
                        <h4>Team 2</h4>
                        <div class="form-group">
                            <label>Team Name *</label>
                            <input type="text" name="team2" placeholder="e.g., Australia" required>
                        </div>
                        <div class="form-group">
                            <label>Short Code *</label>
                            <input type="text" name="team2_short" placeholder="AUS" maxlength="3" required>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section 3: Venue -->
            <div class="form-section">
                <h3>Venue Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Venue *</label>
                        <input type="text" name="venue" placeholder="e.g., Wankhede Stadium" required>
                    </div>
                    <div class="form-group">
                        <label>City *</label>
                        <input type="text" name="city" placeholder="e.g., Mumbai" required>
                    </div>
                    <div class="form-group">
                        <label>Country *</label>
                        <input type="text" name="country" placeholder="e.g., India" required>
                    </div>
                </div>
            </div>
            
            <!-- Section 4: Toss -->
            <div class="form-section">
                <h3>Toss Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Toss Winner *</label>
                        <input type="text" name="toss_winner" placeholder="Team name" required>
                    </div>
                    <div class="form-group">
                        <label>Toss Decision *</label>
                        <select name="toss_decision" required>
                            <option value="">Select</option>
                            <option value="bat">Bat</option>
                            <option value="field">Field</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Section 5: Officials -->
            <div class="form-section">
                <h3>Match Officials</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Umpire 1 *</label>
                        <input type="text" name="umpire1" required>
                    </div>
                    <div class="form-group">
                        <label>Umpire 2 *</label>
                        <input type="text" name="umpire2" required>
                    </div>
                    <div class="form-group">
                        <label>TV Umpire *</label>
                        <input type="text" name="tv_umpire" required>
                    </div>
                    <div class="form-group">
                        <label>Referee *</label>
                        <input type="text" name="referee" required>
                    </div>
                </div>
            </div>
            
            <!-- Section 6: Scores -->
            <div class="form-section">
                <h3>Match Scores</h3>
                <div class="form-row">
                    <div class="team-box" style="flex: 1;">
                        <h4>Team 1 Score</h4>
                        <div class="score-box">
                            <div class="score-input">
                                <label>Runs *</label>
                                <input type="number" name="team1_score" min="0" max="500" required>
                            </div>
                            <div class="score-input">
                                <label>Wickets *</label>
                                <input type="number" name="team1_wickets" min="0" max="10" required>
                            </div>
                            <div class="score-input">
                                <label>Overs *</label>
                                <input type="text" name="team1_overs" placeholder="50.0" required>
                            </div>
                        </div>
                    </div>
                    <div class="team-box" style="flex: 1;">
                        <h4>Team 2 Score</h4>
                        <div class="score-box">
                            <div class="score-input">
                                <label>Runs *</label>
                                <input type="number" name="team2_score" min="0" max="500" required>
                            </div>
                            <div class="score-input">
                                <label>Wickets *</label>
                                <input type="number" name="team2_wickets" min="0" max="10" required>
                            </div>
                            <div class="score-input">
                                <label>Overs *</label>
                                <input type="text" name="team2_overs" placeholder="48.3" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section 7: Result -->
            <div class="form-section">
                <h3>Match Result</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Target *</label>
                        <input type="number" name="target" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Result *</label>
                        <input type="text" name="result" placeholder="e.g., India won" required>
                    </div>
                    <div class="form-group">
                        <label>Win Margin *</label>
                        <input type="text" name="win_margin" placeholder="e.g., 6 wickets" required>
                    </div>
                </div>
            </div>
            
            <!-- Section 8: Awards & Stats -->
            <div class="form-section">
                <h3>Awards & Statistics</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Man of the Match *</label>
                        <input type="text" name="man_of_the_match" required>
                    </div>
                    <div class="form-group">
                        <label>Man of the Series</label>
                        <input type="text" name="man_of_the_series">
                    </div>
                    <div class="form-group">
                        <label>Total Sixes *</label>
                        <input type="number" name="total_six" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Total Fours *</label>
                        <input type="number" name="total_four" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Total Runs *</label>
                        <input type="number" name="total_runs" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Extras *</label>
                        <input type="number" name="extras" min="0" required>
                    </div>
                </div>
            </div>
            
            <!-- Section 9: Notes -->
            <div class="form-section">
                <h3>Additional Notes</h3>
                <div class="form-group">
                    <textarea name="match_notes" placeholder="Enter match notes..." rows="4"></textarea>
                </div>
            </div>
            
            <button type="submit" class="submit-btn">Save Match Record</button>
        </form>
    </div>
</body>
</html>