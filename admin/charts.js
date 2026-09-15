// Initialize all charts
document.addEventListener("DOMContentLoaded", function () {
  // Line Chart (Traffic)
  new Chart(document.getElementById("trafficChart"), {
    type: "line",
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
      datasets: [
        {
          label: "Visitors",
          data: [4500, 5200, 4800, 6100, 7300, 8900],
          borderColor: "#6366f1",
          tension: 0.3,
          fill: true,
          backgroundColor: "rgba(99, 102, 241, 0.1)",
        },
      ],
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
      },
    },
  });

  // Pie Chart (Traffic Sources)
  new Chart(document.getElementById("trafficSourcesChart"), {
    type: "doughnut",
    data: {
      labels: ["Direct", "Social", "Referral", "Organic"],
      datasets: [
        {
          data: [35, 25, 20, 20],
          backgroundColor: ["#6366f1", "#10b981", "#f59e0b", "#3b82f6"],
        },
      ],
    },
    options: {
      cutout: "70%",
      plugins: {
        legend: { position: "bottom" },
      },
    },
  });

  // Sparkline (jQuery not required!)
  const revenueSparkline = document.getElementById("revenue-sparkline");
  if (revenueSparkline) {
    new Chart(revenueSparkline, {
      type: "line",
      data: {
        labels: Array(12).fill(""),
        datasets: [
          {
            data: [5, 10, 5, 8, 12, 15, 12, 18, 15, 20, 18, 22],
            borderColor: "#10b981",
            borderWidth: 2,
            tension: 0.4,
            pointRadius: 0,
          },
        ],
      },
      options: {
        scales: { display: false },
        plugins: { legend: { display: false } },
        maintainAspectRatio: false,
      },
    });
  }
});
