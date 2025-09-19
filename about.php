<?php require_once 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About – LiverMetDB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4faff;
            font-family: 'Segoe UI', sans-serif;
        }

        .about-header {
            background: linear-gradient(to right, #37474f, #6a1b9a);
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 0 0 20px 20px;
            position: relative;
        }

        .about-header .back-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 8px 20px;
            border-radius: 30px;
            background-color: white;
            color: #6c757d;
            font-weight: 500;
            text-decoration: none;
            border: 2px solid #6c757d;
        }

        .about-header .back-btn:hover {
            background-color: #6c757d;
            color: white;
        }

        .content-section {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- Header with Back Button -->
<div class="about-header">
    <a href="index.php" class="back-btn">&larr; Back</a>
    <h1>ℹ️ About LiverMetDB</h1>
    <p class="lead">Learn more about the purpose and features of our drug metabolism database</p>
</div>

<!-- Main Content -->
<div class="content-section">
    <h3>What is LiverMetDB?</h3>
    <p>
        LiverMetDB is a specialized web platform that focuses on liver-specific drug metabolism. It integrates data from multiple sources such as KEGG, DrugBank, and UniProt to provide insights into metabolic pathways, gene expression, and compound interactions relevant to hepatic function.
    </p>

    <h4>Key Features:</h4>
    <ul>
        <li>🔬 Searchable database of liver-metabolized drugs</li>
        <li>🧬 Gene expression browser for liver-relevant genes</li>
        <li>🧪 ADMET predictor with SMILES input support</li>
        <li>📊 CYP substrate checker and pathway viewer</li>
        <li>🧱 3D drug structure visualization with PDB support</li>
    </ul>

    <h4>Our Mission</h4>
    <p>
        Our goal is to assist researchers and pharmacologists in understanding how drugs interact within the liver environment, enabling safer and more effective drug development.
    </p>
</div>

<?php require_once 'includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
