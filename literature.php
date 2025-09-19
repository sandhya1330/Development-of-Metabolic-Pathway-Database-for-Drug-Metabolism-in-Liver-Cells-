<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Literature Finder – LiverMetDB</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f4f9; }
    .card { border-radius: 10px; }
    .card-title { font-weight: 600; font-size: 16px; }
    .btn-outline-primary { border-radius: 20px; }
  </style>
</head>
<body>
<div class="container py-4">
  <h2 class="mb-4">Search Liver Metabolism Literature for a Specific Drug</h2>
  <form method="get" class="mb-4 d-flex">
    <input type="text" name="drug" class="form-control me-2" placeholder="Enter drug name" value="<?php echo isset($_GET['drug']) ? htmlspecialchars($_GET['drug']) : ''; ?>">
    <button type="submit" class="btn btn-primary">Search</button>
  </form>

<?php
if (isset($_GET['drug'])) {
    $drug = trim($_GET['drug']);

    echo "<div class='alert alert-success'>✅ Searching papers related to <strong>" . htmlspecialchars($drug) . "</strong>...</div>";

    // 🔎 EuropePMC API call
    $url = "https://www.ebi.ac.uk/europepmc/webservices/rest/search?query=" . urlencode($drug) . "+liver+metabolism&format=json&pageSize=10";
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (!empty($data['resultList']['result'])) {
        $papers = $data['resultList']['result'];

        echo "<h5 class='mb-3'>📑 Found " . count($papers) . " related papers:</h5>";

        foreach ($papers as $paper) {
            $pmid = $paper['id'] ?? uniqid();
            $title = $paper['title'] ?? "Untitled";
            $authors = $paper['authorString'] ?? "Unknown";
            $journal = $paper['journalTitle'] ?? "Unknown";
            $year = $paper['pubYear'] ?? "N/A";
            $doi = $paper['doi'] ?? "";
            $source = $paper['source'] ?? "";
            $pmcid = $paper['pmcid'] ?? "";

            // ✅ Prefer EuropePMC article page
            $articleUrl = "";
            if (!empty($pmcid)) {
                $articleUrl = "https://europepmc.org/article/PMC/" . $pmcid;
            } elseif (!empty($source) && !empty($pmid)) {
                $articleUrl = "https://europepmc.org/article/" . $source . "/" . $pmid;
            } elseif (!empty($doi)) {
                $articleUrl = "https://doi.org/" . $doi;
            }
            ?>
            
            <div class="card mb-3 shadow-sm">
              <div class="card-body">
                <!-- ✅ Title as plain text -->
                <h6 class="card-title">📄 <?php echo htmlspecialchars($title); ?></h6>

                <!-- ✅ Dropdown for details -->
                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#details-<?php echo $pmid; ?>">
                  Show Details
                </button>

                <div class="collapse mt-2" id="details-<?php echo $pmid; ?>">
                  <p><strong>Authors:</strong> <?php echo htmlspecialchars($authors); ?></p>
                  <p><strong>Journal:</strong> <?php echo htmlspecialchars($journal); ?> (<?php echo htmlspecialchars($year); ?>)</p>
                  <?php if (!empty($doi)): ?>
                    <p><strong>DOI:</strong> <?php echo htmlspecialchars($doi); ?></p>
                  <?php endif; ?>
                  <?php if (!empty($articleUrl)): ?>
                    <a href="<?php echo htmlspecialchars($articleUrl); ?>" target="_blank" class="btn btn-sm btn-primary">
                      🔗 View Full Article
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
        <?php
        }
    } else {
        echo "<div class='alert alert-warning'>⚠️ No papers found for this query.</div>";
    }
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
