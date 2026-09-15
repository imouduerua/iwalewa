<?php
require_once 'db/connection.php';
?>

<!-- Offcanvas Menu -->
<button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasFilters" aria-controls="offcanvasFilters">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filter" viewBox="0 0 16 16">
        <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5m-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
    </svg> All filters
</button>

<div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasFilters" aria-labelledby="offcanvasFiltersLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasFiltersLabel">All Filters</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="accordion" id="filterAccordion">
            <!-- Keyword Search -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseKeyword" aria-expanded="false" aria-controls="collapseKeyword">
                        Keyword search
                    </button>
                </h2>
                <div id="collapseKeyword" class="accordion-collapse collapse" data-bs-parent="#filterAccordion">
                    <div class="accordion-body">
                        <form class="mb-2">
                            <div class="input-group shadow-sm rounded">
                                <input type="search" class="form-control form-control-lg border-0" placeholder="Search artworks, artists..." aria-label="Keyword search">
                                <button class="btn btn-dark px-4" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Artist Filter -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseArtist" aria-expanded="false" aria-controls="collapseArtist">
                        Artist
                    </button>
                </h2>
                <div id="collapseArtist" class="accordion-collapse collapse" data-bs-parent="#filterAccordion">
                    <div class="accordion-body">
                        <?php
                        $artistResult = $connect->query("SELECT DISTINCT a.name FROM artists a JOIN artworks aw ON a.id = aw.artist_id WHERE a.name IS NOT NULL AND a.name != '' ORDER BY a.name ASC");
                        if ($artistResult && $artistResult->num_rows > 0):
                            while ($row = $artistResult->fetch_assoc()):
                                $artistName = htmlspecialchars($row['name']);
                        ?>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="<?= $artistName ?>" id="artist-<?= md5($artistName) ?>">
                            <label class="form-check-label" for="artist-<?= md5($artistName) ?>">
                                <?= $artistName ?>
                            </label>
                        </div>
                        <?php endwhile; else: ?>
                            <div class="text-muted">No artists found.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Time Filter -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTime" aria-expanded="false" aria-controls="collapseSize">
                        Time Period
                    </button>
                </h2>
                <div id="collapseTime" class="accordion-collapse collapse" data-bs-parent="#filterAccordion">
                    <div class="accordion-body">
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="2020's" id="">
                            <label class="form-check-label" for=" ">2020's</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="2010's" id="">
                            <label class="form-check-label" for=" ">2010's</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="2000's" id="">
                            <label class="form-check-label" for=" ">2000's</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="1990's" id="">
                            <label class="form-check-label" for=" ">1990's</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" value="1980's" id="">
                            <label class="form-check-label" for=" ">1980's</label>
                        </div>
                     </div>
                </div>
            </div>             
 
            <!-- Size Filter -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSize" aria-expanded="false" aria-controls="collapseSize">
                        Size
                    </button>
                </h2>
                <div id="collapseSize" class="accordion-collapse collapse" data-bs-parent="#filterAccordion">
                    <div class="accordion-body">
                        <div class="btn-group-vertical w-100" role="group">
                            <input type="radio" class="btn-check" name="size" id="sizeSmall" value="small" autocomplete="off">
                            <label class="btn btn-outline-dark mb-2 text-start" for="sizeSmall">Small (under 16" inch)</label> 

                            <input type="radio" class="btn-check" name="size" id="sizeMedium" value="medium" autocomplete="off">
                            <label class="btn btn-outline-dark mb-2 text-start" for="sizeMedium">Medium (16"-40" inch)</label>

                            <input type="radio" class="btn-check" name="size" id="sizeLarge" value="large" autocomplete="off">
                            <label class="btn btn-outline-dark text-start" for="sizeLarge">Large (over 40" inch)</label>
                        </div>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Bootstrap handles accordion toggling natively; no custom JS needed ---

    // AJAX search for artworks or artists
    const searchForm = document.querySelector('form.mb-2');
    const searchInput = searchForm.querySelector('input[type="search"]');
    const resultsContainer = document.getElementById('artworks-list');
    const paginationContainer = document.getElementById('search-pagination');
    let loadingIndicator;
    let lastQuery = '';
    let lastArtists = [];
    let lastTimePeriods = [];
    // Store original HTML to restore when search is cleared
    const originalGrid = resultsContainer ? resultsContainer.innerHTML : '';
    const originalPagination = paginationContainer ? paginationContainer.innerHTML : '';
    let lastSize = '';

    function fetchResults({query = '', artists = [], timePeriods = [], size = '', page = 1}) {
        // Build params
        const params = new URLSearchParams();
        if (query) params.append('q', query);
        if (artists.length) artists.forEach(a => params.append('artists[]', a));
        if (timePeriods.length) timePeriods.forEach(tp => params.append('timePeriods[]', tp));
        if (size) params.append('size', size);
        params.append('page', page);
        // Show loading indicator
        if (resultsContainer) {
            loadingIndicator = document.createElement('div');
            loadingIndicator.className = 'text-center my-4';
            loadingIndicator.innerHTML = '<div class="spinner-border text-dark" role="status"><span class="visually-hidden">Loading...</span></div>';
            resultsContainer.innerHTML = '';
            resultsContainer.appendChild(loadingIndicator);
        }
        fetch('components/search_artworks_artists?' + params.toString())
            .then(res => res.json())
            .then(data => {
                if (resultsContainer) {
                    resultsContainer.innerHTML = data.html || '<div class="text-center text-muted my-4">No results found.</div>';
                    resultsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                if (paginationContainer) {
                    paginationContainer.innerHTML = data.pagination || '';
                }
                if ((query || artists.length || timePeriods.length) && paginationContainer) {
                    paginationContainer.style.display = '';
                }
            })
            .catch(() => {
                if (resultsContainer) {
                    resultsContainer.innerHTML = '<div class="text-center text-danger my-4">An error occurred. Please try again.</div>';
                }
                if (paginationContainer) {
                    paginationContainer.innerHTML = '';
                }
            });
    }

    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const query = searchInput.value.trim();
        lastQuery = query;
        if (query || lastArtists.length || lastTimePeriods.length || lastSize) {
            fetchResults({query, artists: lastArtists, timePeriods: lastTimePeriods, size: lastSize, page: 1});
        } else {
            if (resultsContainer) resultsContainer.innerHTML = originalGrid;
            if (paginationContainer) paginationContainer.innerHTML = originalPagination;
        }
    });

    // Artist filter checkboxes
    document.querySelectorAll('#collapseArtist .form-check-input').forEach(cb => {
        cb.addEventListener('change', function() {
            lastArtists = Array.from(document.querySelectorAll('#collapseArtist .form-check-input:checked')).map(cb => cb.value);
            if (lastArtists.length || lastQuery || lastSize) {
                fetchResults({query: lastQuery, artists: lastArtists, timePeriods: lastTimePeriods, size: lastSize, page: 1});
            } else {
                if (resultsContainer) resultsContainer.innerHTML = originalGrid;
                if (paginationContainer) paginationContainer.innerHTML = originalPagination;
            }
        });
    });

    // Size filter radios
    document.querySelectorAll('#collapseSize .btn-check').forEach(rb => {
        rb.addEventListener('change', function() {
            lastSize = document.querySelector('#collapseSize .btn-check:checked')?.value || '';
            if (lastSize || lastArtists.length || lastQuery || lastTimePeriods.length) {
                fetchResults({query: lastQuery, artists: lastArtists, timePeriods: lastTimePeriods, size: lastSize, page: 1});
            } else {
                if (resultsContainer) resultsContainer.innerHTML = originalGrid;
                if (paginationContainer) paginationContainer.innerHTML = originalPagination;
            }
        });
    });

    // Time Period filter checkboxes
    document.querySelectorAll('#collapseTime .form-check-input').forEach(cb => {
        cb.addEventListener('change', function() {
            lastTimePeriods = Array.from(document.querySelectorAll('#collapseTime .form-check-input:checked')).map(cb => cb.value);
            if (lastTimePeriods.length || lastArtists.length || lastQuery) {
                fetchResults({query: lastQuery, artists: lastArtists, timePeriods: lastTimePeriods, page: 1});
            } else {
                if (resultsContainer) resultsContainer.innerHTML = originalGrid;
                if (paginationContainer) paginationContainer.innerHTML = originalPagination;
            }
        });
    });

    // AJAX pagination for search/filter
    if (paginationContainer) {
        paginationContainer.addEventListener('click', function(e) {
            const target = e.target.closest('a.search-page-link');
            if (target && (lastQuery || lastArtists.length || lastTimePeriods.length)) {
                e.preventDefault();
                const page = parseInt(target.getAttribute('data-page'));
                if (!isNaN(page)) {
                    fetchResults({query: lastQuery, artists: lastArtists, timePeriods: lastTimePeriods, page});
                }
            }
        });
    }

    // --- For future: Add event listeners for other filters to trigger AJAX filtering ---
});
</script>