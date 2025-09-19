<?php
session_start();

// ✅ Restrict access to logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'includes/header.php';
?>

<!-- Font Awesome & AOS CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="d-flex flex-column min-vh-100">

    <!-- Main content -->
    <main class="flex-fill">

        <!-- ✅ Curved Gradient Header with Back Button -->
        <div class="header">
            <a href="index.php" class="btn btn-light position-absolute top-0 end-0 m-3">
                ⬅ Back
            </a>
            <h1 class="fw-bold">Interactive Tools</h1>
            <p>Explore liver drug metabolism using interactive and insightful tools.</p>
        </div>

        <!-- Tools Section -->
        <div class="container my-5">
            <div class="row g-4 justify-content-center">

                <!-- KEGG Pathway Viewer -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="fas fa-project-diagram"></i> KEGG Pathway Viewer</h5>
                            <p class="card-text">Visualize liver-specific metabolic pathways and understand drug interactions.</p>
                            <a href="tools/pathway.php" class="btn btn-outline-dark">Open</a>
                        </div>
                    </div>
                </div>

                <!-- ADMET Predictor -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="fas fa-flask"></i> ADMET Predictor</h5>
                            <p class="card-text">Predict absorption, distribution, metabolism, excretion, and toxicity properties.</p>
                            <a href="tools/admet.php" class="btn btn-outline-dark">Open</a>
                        </div>
                    </div>
                </div>

                <!-- Gene Browser -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="fas fa-dna"></i> Liver-Specific Gene Browser</h5>
                            <p class="card-text">Explore expression levels of key genes involved in liver drug metabolism.</p>
                            <a href="tools/gene_browser.php" class="btn btn-outline-dark">Open</a>
                        </div>
                    </div>
                </div>

                <!-- CYP Substrate Checker -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="fas fa-vial"></i> CYP Substrate Checker</h5>
                            <p class="card-text">Check whether a drug is a substrate of major CYP enzymes in the liver.</p>
                            <a href="tools/cyp_checker.php" class="btn btn-outline-dark">Open</a>
                        </div>
                    </div>
                </div>

                <!-- 3D Drug Structure Viewer -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title"><i class="fas fa-cube"></i> 3D Drug Structure Viewer</h5>
                            <p class="card-text">Visualize the 3D conformation of drug molecules for structural insight.</p>
                            <a href="tools/3d_structure_viewer.php" class="btn btn-outline-dark">Open</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php require_once 'includes/footer.php'; ?>
</div>

<!-- AOS Animation Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>

<!-- Custom Style -->
<style>
    body {
        background-image: url('https://images.unsplash.com/photo-1609582927150-46af04e1b35d?auto=format&fit=crop&w=1470&q=80');
        background-size: cover;
        background-attachment: fixed;
        background-position: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* ✅ Curved Header Styling */
    .header {
        position: relative;
        background: linear-gradient(to right, #37474f, #6a1b9a);
        color: white;
        text-align: center;
        padding: 40px 20px; /* reduced height */
        border-bottom-left-radius: 50px;
        border-bottom-right-radius: 50px;
    }
    .header h1 {
        font-size: 2em;
        margin: 0;
    }
    .header p {
        font-size: 1em;
        margin-top: 6px;
    }

    .card {
        border-radius: 1rem;
        background-color: rgba(255, 255, 255, 0.95);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .card-title i {
        color: #007bff;
        margin-right: 8px;
    }

    .btn-outline-dark {
        border-radius: 20px;
        padding-left: 20px;
        padding-right: 20px;
    }

    .btn-outline-dark:hover {
        background-color: #343a40;
        color: #fff;
    }
</style>
