<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LiverMetDB – Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4faff;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Header */
        .homepage-header {
            background: linear-gradient(to right, #37474f, #6a1b9a);
            color: white;
            padding: 70px 20px;
            text-align: center;
            border-radius: 0 0 25px 25px;
            position: relative;
        }
        .homepage-header h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .homepage-header p {
            font-size: 1.15rem;
            margin: 0 auto;
            max-width: 800px;
        }

        /* Welcome message */
        .welcome-message {
            margin-top: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #ffeb3b; /* yellow highlight for visibility */
        }

        /* Login/Signup buttons */
        .login-buttons {
            position: absolute;
            top: 20px;
            right: 25px;
        }
        .login-buttons a {
            margin-left: 8px;
        }

        /* Section Intro */
        .section-intro {
            max-width: 850px;
            margin: 50px auto 30px;
            text-align: center;
            font-size: 1.05rem;
            color: #333;
        }

        /* Cards */
        .card-box {
            padding: 25px;
            margin: 20px auto;
            text-align: center;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            background-color: white;
            transition: transform 0.3s ease;
        }
        .card-box:hover {
            transform: translateY(-6px);
        }
        .card-box h5 {
            font-size: 1.15rem;
            margin-top: 12px;
            font-weight: 600;
        }
        .card-box p {
            font-size: 0.95rem;
            color: #555;
        }
        .btn-custom {
            border-radius: 25px;
            font-size: 0.9rem;
            padding: 6px 18px;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="homepage-header">
    <!-- Login / Logout Buttons -->
    <div class="login-buttons">
        <?php if ($isLoggedIn): ?>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-light btn-sm">Login</a>
            <a href="signup.php" class="btn btn-outline-light btn-sm">Sign Up</a>
        <?php endif; ?>
    </div>

    <h1>🧬 LiverMetDB</h1>
    <p>
        An integrative liver metabolism database combining data from KEGG, UniProt, DrugBank, and more.
    </p>

    <!-- Welcome message if logged in -->
    <?php if ($isLoggedIn): ?>
        <div class="welcome-message">
            👋 Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!
        </div>
    <?php endif; ?>
</div>

<!-- Intro Section -->
<div class="section-intro">
    <p>
        <strong>LiverMetDB</strong> is a specialized resource to explore liver-specific drug metabolism pathways, gene expression, and drug properties.
        It provides interactive tools to visualize metabolic reactions, check ADMET properties, identify CYP substrates, browse liver-relevant genes,
        and view drug structures in 3D.
        <br><br>
        Whether you're a pharmacologist, bioinformatician, or student, this platform helps in analyzing and understanding hepatic drug processing at multiple levels.
    </p>
</div>

<!-- Features -->
<div class="container text-center mt-4">
    <div class="row justify-content-center">

        <!-- Search -->
        <div class="col-md-4 mb-4">
            <div class="card-box">
                <i class="fas fa-search fa-2x text-primary"></i>
                <h5>Search Drugs</h5>
                <p>Find drug-related metabolic information from liver-specific datasets.</p>
                <a href="search.php" class="btn btn-primary btn-custom">Search</a>
            </div>
        </div>

        <!-- Tools -->
        <div class="col-md-4 mb-4">
            <div class="card-box">
                <i class="fas fa-tools fa-2x text-success"></i>
                <h5>Tools</h5>
                <p>Access ADMET predictors, CYP checkers, pathway viewers, and more.</p>
                <a href="tools.php" class="btn btn-success btn-custom">Explore Tools</a>
            </div>
        </div>

        <!-- About -->
        <div class="col-md-4 mb-4">
            <div class="card-box">
                <i class="fas fa-info-circle fa-2x text-warning"></i>
                <h5>About</h5>
                <p>Learn more about the project, datasets used, and intended usage.</p>
                <a href="about.php" class="btn btn-warning btn-custom text-white">About</a>
            </div>
        </div>

    </div>
</div>

<!-- Footer -->
<?php require_once 'includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
