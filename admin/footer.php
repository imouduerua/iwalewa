<?php // No leading blank lines or spaces allowed in this file ?>
 <!-- In your footer.php -->
<script src="../admin/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Only try to render the chart if the element exists
    const chartElem = document.getElementById('myChart');
    if (chartElem) {
        const ctx = chartElem.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Monthly Users',
                    data: [100, 200, 300, 400, 500, 600],
                    borderColor: '#0d6efd',
                    tension: 0.1
                }]
            }
        });
    }
</script>