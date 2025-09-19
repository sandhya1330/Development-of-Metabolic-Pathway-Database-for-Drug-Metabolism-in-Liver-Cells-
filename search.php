<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "drug_metabolism";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = null;
$searchTerm = "";
$field = "Drug_Name";
$articles = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchTerm = trim($_POST["search"]);
    $field = $_POST["field"];

    $searchTermClean = strtolower(trim($conn->real_escape_string($searchTerm)));

    if (!empty($searchTerm) && in_array($field, ['Drug_Name', 'UniProt_ID'])) {
        $sql = "SELECT * FROM `drug_data_2500_modified__final_data_` 
                WHERE LOWER(TRIM(`$field`)) = '$searchTermClean'";
        $result = $conn->query($sql);
    }

    // 🔎 Fetch articles from EuropePMC API
    $query = urlencode($searchTerm);
    $url = "https://www.ebi.ac.uk/europepmc/webservices/rest/search?query=$query&format=json&pageSize=5";
    $response = @file_get_contents($url);
    if ($response !== FALSE) {
        $json = json_decode($response, true);
        if (isset($json['resultList']['result'])) {
            $articles = $json['resultList']['result'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search - LiverMetDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #ffffff; margin: 0; padding: 0; }

        /* ✅ Curved Header */
        .header {
            position: relative; 
            background: linear-gradient(to right, #37474f, #6a1b9a);
            color: white; 
            text-align: center; 
            padding: 40px 20px;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }
        .header h1 { font-size: 2em; margin: 0; }
        .header p { font-size: 1em; margin-top: 6px; }
        .back-button { position: absolute; top: 15px; right: 20px; }
        .back-button a {
            background: white; padding: 6px 12px; border-radius: 6px;
            text-decoration: none; font-weight: 500; color: #37474f; border: 2px solid white;
        }

        .container { max-width: 1100px; margin: 30px auto; padding: 20px; }

        /* ✅ Description styling */
        .page-description {
            text-align: center;
            margin: 20px auto 30px auto;
            max-width: 800px;
            font-size: 1.05rem;
            color: #444;
            line-height: 1.6;
        }

        select, input[type="text"] {
            padding: 10px; width: 60%; max-width: 400px; margin: 8px 0;
            border: 2px solid #87d0e3; border-radius: 8px; font-size: 15px;
        }
        button {
            padding: 10px 24px; font-size: 16px; border-radius: 8px;
            background: linear-gradient(to right, #5fcba1, #2a4d99); color: white; border: none;
        }
        button:hover { background: linear-gradient(to right, #2a4d99, #5fcba1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #4db6ac; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .no-records { text-align: center; margin-top: 20px; color: red; font-weight: bold; }
        .article-card {
            background: #fff; border-radius: 10px; padding: 16px; margin: 16px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .article-title { font-size: 1.1rem; font-weight: bold; color: #2a4d99; }
        .article-meta { font-size: 0.9rem; color: #555; margin-top: 6px; }
        .abstract { display: none; margin-top: 10px; }
        .toggle-abs {
            background-color: #3367d6 !important; 
            color: white !important;
            border: none !important;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }
        .toggle-abs:hover { background-color: #254a9e !important; }
    </style>
</head>
<body>

<div class="header">
    <div class="back-button"><a href="index.php">⬅ Back</a></div>
    <h1>🔎 LiverMetDB Search</h1>
    <p>Explore drugs, pathways, and related scientific literature</p>
</div>

<div class="container">
    <!-- ✅ Page description -->
    <div class="page-description">
        Use this search tool to explore curated information on drug metabolism in liver cells.  
        Enter a <b>Drug Name</b> or <b>UniProt ID</b> to retrieve detailed drug properties, pathways,  
        and related scientific publications from trusted sources.
    </div>

    <!-- Search Form -->
    <form method="POST" class="text-center mb-4">
        <select name="field" required>
            <option value="Drug_Name" <?php if($field == 'Drug_Name') echo 'selected'; ?>>Drug Name</option>
            <option value="UniProt_ID" <?php if($field == 'UniProt_ID') echo 'selected'; ?>>UniProt ID</option>
        </select><br>
        <input type="text" name="search" placeholder="Enter exact Drug Name or UniProt ID..." required
               value="<?php echo htmlspecialchars($searchTerm); ?>"><br>
        <button type="submit">Search</button>
    </form>

    <!-- Database Results -->
    <?php
    if ($result !== null) {
        if ($result->num_rows > 0) {
            echo "<h3>📊 Drug Information</h3>";
            echo "<div class='table-responsive'><table>
                    <tr>
                        <th>Drug Name</th><th>Molecular Formula</th><th>DrugBank ID</th>
                        <th>UniProt ID</th><th>Pathway</th><th>Organism</th>
                        <th>Expression</th><th>SMILES + Structure</th>
                        <th>KEGG Compound ID</th><th>ChEBI ID</th><th>Pathway ID</th>
                    </tr>";
            while ($row = $result->fetch_assoc()) {
                $smiles   = trim($row['SMILES'] ?? '');
                $drugName = trim($row['Drug_Name'] ?? '');
                $imgUrl = '';
                if ($smiles !== '') {
                    $imgUrl = 'https://pubchem.ncbi.nlm.nih.gov/rest/pug/compound/smiles/' . rawurlencode($smiles) . '/PNG';
                } elseif ($drugName !== '') {
                    $imgUrl = 'https://pubchem.ncbi.nlm.nih.gov/rest/pug/compound/name/' . rawurlencode($drugName) . '/PNG';
                }
                $smilesText = $smiles !== '' ? htmlspecialchars($smiles) : '—';
                $imgHtml = $imgUrl !== '' ? '<br><img src="' . $imgUrl . '" width="120" height="120">' : '';
                echo "<tr>
                        <td>{$row['Drug_Name']}</td>
                        <td>{$row['Molecular_Formula']}</td>
                        <td>{$row['DrugBank_ID']}</td>
                        <td>{$row['UniProt_ID']}</td>
                        <td>{$row['Pathway']}</td>
                        <td>{$row['Organism']}</td>
                        <td>{$row['Expression']}</td>
                        <td>{$smilesText}{$imgHtml}</td>
                        <td>{$row['KEGG_Compound_ID']}</td>
                        <td>{$row['ChEBI_ID']}</td>
                        <td>{$row['Pathway_id']}</td>
                    </tr>";
            }
            echo "</table></div>";
        } else {
            echo "<div class='no-records'>No matching records found.</div>";
        }
    }
    ?>

    <!-- Literature Results -->
    <?php if (!empty($articles)): ?>
        <h3 class="mt-5">📚 Related Research Articles</h3>
        <?php foreach ($articles as $article): ?>
            <div class="article-card">
                <div class="article-title"><?php echo htmlspecialchars($article['title']); ?></div>
                <div class="article-meta">
                    <b>Journal:</b> <?php echo htmlspecialchars($article['journalTitle'] ?? ''); ?>,
                    <b>Year:</b> <?php echo htmlspecialchars($article['pubYear'] ?? ''); ?>
                </div>
                <button class="toggle-abs mt-2">Show Details</button>
                <div class="abstract">
                    <p><?php echo htmlspecialchars($article['abstractText'] ?? ''); ?></p>
                    <a href="https://europepmc.org/article/MED/<?php echo $article['id']; ?>" 
                       target="_blank" class="btn btn-primary btn-sm">Read Full Paper</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll(".toggle-abs").forEach(btn => {
  btn.addEventListener("click", () => {
    let abs = btn.nextElementSibling;
    abs.style.display = abs.style.display === "block" ? "none" : "block";
    btn.textContent = btn.textContent === "Show Details" ? "Hide Details" : "Show Details";
  });
});
</script>

</body>
</html>
