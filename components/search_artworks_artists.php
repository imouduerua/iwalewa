<?php
require_once '../db/connection.php';
require_once 'responsive_images.php';

// Prevent any output before JSON
ob_clean();

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 25;
$offset = max(0, ($page - 1) * $itemsPerPage);
$html = '';
$pagination = '';
$totalItems = 0;

if ($q !== '' || (isset($_GET['artists']) && is_array($_GET['artists']) && count($_GET['artists']) > 0) || (isset($_GET['timePeriods']) && is_array($_GET['timePeriods']) && count($_GET['timePeriods']) > 0) || (isset($_GET['size']) && $_GET['size'] != '')) {
    $q_escaped = $connect->real_escape_string($q);
    $artistFilters = [];
    if (isset($_GET['artists']) && is_array($_GET['artists']) && count($_GET['artists']) > 0) {
        // Map artist names to IDs for robust filtering
        $artistNamesEscaped = array_map(function($n) use ($connect) {
            return "'" . $connect->real_escape_string($n) . "'";
        }, $_GET['artists']);
        $artistIds = [];
        if (count($artistNamesEscaped) > 0) {
            $artistNameList = implode(",", $artistNamesEscaped);
            $idResult = $connect->query("SELECT id FROM artists WHERE name IN ($artistNameList)");
            while ($idRow = $idResult->fetch_assoc()) {
                $artistIds[] = (int)$idRow['id'];
            }
        }
        if (count($artistIds) > 0) {
            $artistFilters[] = "artist_id IN (" . implode(",", $artistIds) . ")";
        } else {
            // fallback to impossible filter if no match
            $artistFilters[] = "0=1";
        }
    }
    $timeFilters = [];
    if (isset($_GET['timePeriods']) && is_array($_GET['timePeriods']) && count($_GET['timePeriods']) > 0) {
        foreach ($_GET['timePeriods'] as $period) {
            // Assume artworks table has a 'year' or 'time_period' column. Adjust as needed.
            // We'll match e.g. 2020's as year LIKE '202%'
            $decade = substr($period, 0, 4); // e.g. "2020"
            $timeFilters[] = "year LIKE '" . $connect->real_escape_string(substr($decade, 0, 3)) . "%'";
        }
    }
    $whereParts = [];
    // Size filter using 'dimension' column (e.g., '48 x 54 Inches')
    if (isset($_GET['size']) && $_GET['size'] != '') {
        $size = $_GET['size'];
        // Extract width and height as numbers from the dimension string
        // MySQL: SUBSTRING_INDEX and CAST to get width and height
        if ($size === 'small') {
            $whereParts[] = '(
                (CAST(TRIM(SUBSTRING_INDEX(dimension, "x", 1)) AS UNSIGNED) < 16
                AND CAST(TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(dimension, "x", -1), " ", 1)) AS UNSIGNED) < 16)
            )';
        } elseif ($size === 'medium') {
            $whereParts[] = '(
                ((CAST(TRIM(SUBSTRING_INDEX(dimension, "x", 1)) AS UNSIGNED) BETWEEN 16 AND 40)
                OR (CAST(TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(dimension, "x", -1), " ", 1)) AS UNSIGNED) BETWEEN 16 AND 40))
            )';
        } elseif ($size === 'large') {
            $whereParts[] = '(
                (CAST(TRIM(SUBSTRING_INDEX(dimension, "x", 1)) AS UNSIGNED) > 40
                OR CAST(TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(dimension, "x", -1), " ", 1)) AS UNSIGNED) > 40)
            )';
        }
    }
    if ($q !== '') {
        $whereParts[] = "(title LIKE '%$q_escaped%' OR description LIKE '%$q_escaped%' OR artist LIKE '%$q_escaped%')";
    }
    if (count($artistFilters) > 0) {
        $whereParts[] = '(' . implode(' OR ', $artistFilters) . ')';
    }
    if (count($timeFilters) > 0) {
        $whereParts[] = '(' . implode(' OR ', $timeFilters) . ')';
    }
    $whereSql = count($whereParts) > 0 ? 'WHERE ' . implode(' AND ', $whereParts) : '';
    // Count total results
    $countSql = "SELECT COUNT(*) as total FROM artworks $whereSql";
    $countResult = $connect->query($countSql);
    if ($countResult) {
        $totalItems = (int)($countResult->fetch_assoc()['total'] ?? 0);
    }
    $totalPages = max(1, ceil($totalItems / $itemsPerPage));
    // Search artworks with filters and pagination
    $sql = "SELECT * FROM artworks $whereSql ORDER BY id DESC LIMIT $itemsPerPage OFFSET $offset";
    $result = $connect->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $id = $row['id'];
            $title = htmlspecialchars($row['title']);
            $description = htmlspecialchars($row['description']);
            $artist = htmlspecialchars($row['artist']);
            $image = $row['image'];
            $year = $row['year'];
            // Use image URL from DB if it starts with http/https, else fallback to uploads or placeholder
            if (!empty($image)) {
              if (preg_match('/^https?:\/\//i', $image)) {
                $imagePath = getOptimizedImageUrl($image, 400);
              } else {
                $imagePath = "uploads/$image";
              }
            } else {
              $imagePath = "pics/placeholder.jpg";
            }
            $price = number_format($row['price'], 2);
            $html .= "<div class='col-sm-6 col-md-4 col-lg-3 mt-4 mb-4'>
                <div class='card product-card h-100 border-0'>
                    <div class='product-image-container'>
                        <a href='product_descriptions?id=$id'>
                            <img src='$imagePath' alt='$title' class='product-image'>
                        </a>
                    </div>
                    <div class='card-body'>
                        <h5 class='card-title'>$title, <span class='h6'>$year</span></h5>
                        <p class='text-muted'>$artist</p>
                        <p class='card-text'>$description</p>
                    </div>
                </div>
            </div>";
        }
    } else {
        $html = "<div class='col-12 text-center py-5'><h4>No results found for '<span class='text-danger'>" . htmlspecialchars($q) . "</span>'</h4></div>";
    }
    // Pagination HTML
    if ($totalPages > 1) {
        $pagination .= '<ul class="pagination justify-content-center">';
        // First page
        if ($page > 1) {
            $pagination .= '<li class="page-item"><a class="page-link search-page-link" href="#" data-page="1">&laquo;&laquo;</a></li>';
        }
        // Previous page
        $prevDisabled = $page <= 1 ? 'disabled' : '';
        $pagination .= '<li class="page-item ' . $prevDisabled . '"><a class="page-link search-page-link" href="#" data-page="' . ($page - 1) . '">&laquo;</a></li>';
        // Page numbers
        $startPage = max(1, $page - 2);
        $endPage = min($totalPages, $page + 2);
        if ($startPage > 1) {
            $pagination .= '<li class="page-item"><a class="page-link search-page-link" href="#" data-page="1">1</a></li>';
            if ($startPage > 2) {
                $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
        }
        for ($i = $startPage; $i <= $endPage; $i++) {
            $active = $i == $page ? 'active' : '';
            $pagination .= "<li class='page-item $active'><a class='page-link search-page-link' href='#' data-page='$i'>$i</a></li>";
        }
        if ($endPage < $totalPages) {
            if ($endPage < $totalPages - 1) {
                $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
            $pagination .= '<li class="page-item"><a class="page-link search-page-link" href="#" data-page="' . $totalPages . '">' . $totalPages . '</a></li>';
        }
        // Next page
        $nextDisabled = $page >= $totalPages ? 'disabled' : '';
        $pagination .= '<li class="page-item ' . $nextDisabled . '"><a class="page-link search-page-link" href="#" data-page="' . ($page + 1) . '">&raquo;</a></li>';
        // Last page
        if ($page < $totalPages) {
            $pagination .= '<li class="page-item"><a class="page-link search-page-link" href="#" data-page="' . $totalPages . '">&raquo;&raquo;</a></li>';
        }
        $pagination .= '</ul>';
    }
} else {
    $html = "<div class='col-12 text-center py-5'><h4>Please enter a search term.</h4></div>";
}

header('Content-Type: application/json');
echo json_encode([
    'html' => $html,
    'pagination' => $pagination
]);
