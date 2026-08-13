<?php
// 1. Connect to the database
include('connect.php');

// 2. Handle Workout Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_workout'])) {
    $exercise_name  = mysqli_real_escape_string($conn, $_POST['exercise_name']);
    $workout_type   = mysqli_real_escape_string($conn, $_POST['workout_type']);
    $duration_min   = intval($_POST['duration_min']);
    $calories_burned = intval($_POST['calories_burned']);
    $difficulty     = mysqli_real_escape_string($conn, $_POST['difficulty']);

    if (!empty($exercise_name) && !empty($workout_type) && $duration_min > 0) {
        $sql = "INSERT INTO workouts (exercise_name, workout_type, duration_min, calories_burned, difficulty) 
                VALUES ('$exercise_name', '$workout_type', '$duration_min', '$calories_burned', '$difficulty')";
        
        if (mysqli_query($conn, $sql)) {
            // Success - Redirect back to avoid duplicate form submission on page refresh
            header("Location: dashboard.php?status=success");
            exit();
        } else {
            $error_msg = "Error adding workout: " . mysqli_error($conn);
        }
    } else {
        $error_msg = "Please fill in all required fields correctly.";
    }
}

// 3. Fetch all recorded workouts from MySQL
$fetch_sql = "SELECT * FROM workouts ORDER BY created_at DESC";
$workouts_result = mysqli_query($conn, $fetch_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">🏋️‍♀️ FitTrack</div>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact Us</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Personal Fitness Dashboard</h2>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                ✅ Workout logged successfully!
            </div>
        <?php endif; ?>

        <?php if (isset($error_msg)): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                ❌ <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <!-- Stat Cards Section -->
        <section class="stats-grid">
            <div class="card stat-card">
                <h3>👟 Daily Steps</h3>
                <p class="stat-number">8,450 / 10,000</p>
            </div>
            <div class="card stat-card">
                <h3>🔥 Calories Burned</h3>
                <p class="stat-number">420 kcal</p>
            </div>
            <div class="card stat-card">
                <h3>💧 Water Intake</h3>
                <p class="stat-number"><span id="water-intake">1250</span> / 2500 ml</p>
                <button type="button" id="add-water-btn" class="btn btn-sm">+ Add 250 ml</button>
            </div>
            <div class="card stat-card">
                <h3>🔥 Current Streak</h3>
                <p class="stat-number">5 Days</p>
            </div>
        </section>

        <!-- Form and History Grid -->
        <section class="dashboard-content">
            <!-- Add Workout Form -->
            <div class="card form-card">
                <h3>Log New Workout</h3>
                <form action="dashboard.php" method="POST" id="workout-form">
                    <div class="form-group">
                        <label for="exercise_name">Exercise Name:</label>
                        <input type="text" id="exercise_name" name="exercise_name" placeholder="e.g., Running, Pushups" required>
                    </div>

                    <div class="form-group">
                        <label for="workout_type">Workout Type:</label>
                        <select id="workout_type" name="workout_type" required>
                            <option value="Cardio">Cardio</option>
                            <option value="Strength">Strength Training</option>
                            <option value="Flexibility">Flexibility / Yoga</option>
                            <option value="HIIT">HIIT</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="duration_min">Duration (minutes):</label>
                        <input type="number" id="duration_min" name="duration_min" min="1" placeholder="30" required>
                    </div>

                    <div class="form-group">
                        <label for="calories_burned">Estimated Calories Burned:</label>
                        <input type="number" id="calories_burned" name="calories_burned" min="0" placeholder="200" required>
                    </div>

                    <div class="form-group">
                        <label for="difficulty">Difficulty Level:</label>
                        <select id="difficulty" name="difficulty" required>
                            <option value="Easy">Easy</option>
                            <option value="Medium">Medium</option>
                            <option value="Hard">Hard</option>
                        </select>
                    </div>

                    <button type="submit" name="submit_workout" class="btn">Record Workout</button>
                </form>
            </div>

            <!-- Workout History Table -->
            <div class="card table-card">
                <h3>Recent Workout History</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Exercise</th>
                            <th>Type</th>
                            <th>Duration</th>
                            <th>Calories</th>
                            <th>Difficulty</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($workouts_result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($workouts_result)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['exercise_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['workout_type']); ?></td>
                                    <td><?php echo htmlspecialchars($row['duration_min']); ?> mins</td>
                                    <td><?php echo htmlspecialchars($row['calories_burned']); ?> kcal</td>
                                    <td><?php echo htmlspecialchars($row['difficulty']); ?></td>
                                    <td><?php echo date('M d, H:i', strtotime($row['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #888;">No workouts recorded yet. Use the form to add one!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="script.js"></script>
</body>
</html>