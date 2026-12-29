document.addEventListener("DOMContentLoaded", () => {
  initDashboardPage();
});

function initDashboardPage() {
  const canvas = document.getElementById("stockActivityChart");
  if (!canvas) return;

  if (typeof Chart === "undefined") {
    setTimeout(initDashboardPage, 100);
    return;
  }

  const existingChart = Chart.getChart(canvas);
  if (existingChart) {
    existingChart.destroy();
  }

  let labels = [];
  try {
    labels = JSON.parse(canvas.dataset.days || "[]");
  } catch {
    labels = ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"];
  }
  if (!Array.isArray(labels) || labels.length === 0) {
    labels = ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"];
  }

  let productsData = {};
  try {
    productsData = JSON.parse(canvas.dataset.chart || "{}");
  } catch (e) {
    console.error("Failed to parse chart data:", e);
  }

  if (!productsData || typeof productsData !== "object") {
    productsData = {};
  }

  const selectEl = document.getElementById("productActivitySelect");
  let currentCode = selectEl ? selectEl.value : "";
  if (!currentCode || !productsData[currentCode]) {
    currentCode = Object.keys(productsData)[0] || "";
  }

  function getDatasetsForProduct(code) {
    const p = productsData[code] || {
      name: "",
      unit: "unit",
      masuk: [0, 0, 0, 0, 0, 0, 0],
      terjual: [0, 0, 0, 0, 0, 0, 0],
      kadaluarsa: [0, 0, 0, 0, 0, 0, 0],
      rusak: [0, 0, 0, 0, 0, 0, 0],
    };

    const baseStyle = {
      pointBackgroundColor: "#ffffff",
      pointRadius: 4,
      pointHoverRadius: 6,
      borderWidth: 2.5,
      tension: 0.35,
      fill: true,
    };

    return [
      {
        label: "Produk Masuk",
        data: p.masuk || [],
        borderColor: "#176b3a",
        backgroundColor: "rgba(23, 107, 58, 0.08)",
        pointBorderColor: "#176b3a",
        pointHoverBackgroundColor: "#176b3a",
        pointHoverBorderColor: "#ffffff",
        ...baseStyle,
      },
      {
        label: "Terjual",
        data: p.terjual || [],
        borderColor: "#2563eb",
        backgroundColor: "rgba(37, 99, 235, 0.06)",
        pointBorderColor: "#2563eb",
        pointHoverBackgroundColor: "#2563eb",
        pointHoverBorderColor: "#ffffff",
        ...baseStyle,
      },
      {
        label: "Kadaluarsa",
        data: p.kadaluarsa || [],
        borderColor: "#d97706",
        backgroundColor: "rgba(217, 119, 6, 0.06)",
        pointBorderColor: "#d97706",
        pointHoverBackgroundColor: "#d97706",
        pointHoverBorderColor: "#ffffff",
        ...baseStyle,
      },
      {
        label: "Rusak",
        data: p.rusak || [],
        borderColor: "#dc2626",
        backgroundColor: "rgba(220, 38, 38, 0.06)",
        pointBorderColor: "#dc2626",
        pointHoverBackgroundColor: "#dc2626",
        pointHoverBorderColor: "#ffffff",
        ...baseStyle,
      },
    ];
  }

  const ctx = canvas.getContext("2d");
  const chart = new Chart(ctx, {
    type: "line",
    data: {
      labels: labels,
      datasets: getDatasetsForProduct(currentCode),
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 650, easing: "easeOutQuart" },
      interaction: { mode: "index", intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: "#163e29",
          titleColor: "#ffffff",
          titleFont: { size: 12, weight: "600" },
          bodyColor: "#e0ece4",
          bodyFont: { size: 11 },
          padding: { top: 10, bottom: 10, left: 12, right: 12 },
          cornerRadius: 8,
          usePointStyle: true,
          boxWidth: 8,
          boxHeight: 8,
          callbacks: {
            label: function (context) {
              const p = productsData[currentCode];
              const unit = p ? p.unit : "unit";
              return ` ${context.dataset.label}: ${context.parsed.y} ${unit}`;
            },
          },
        },
      },
      scales: {
        x: {
          grid: { display: false, drawBorder: false },
          ticks: { color: "#7a827d", font: { size: 11, weight: "500" } },
        },
        y: {
          beginAtZero: true,
          border: { display: false, dash: [4, 4] },
          grid: { color: "#edf0ee", drawTicks: false },
          ticks: {
            color: "#9aa09c",
            font: { size: 10 },
            padding: 8,
            precision: 0,
          },
        },
      },
    },
  });

  if (selectEl) {
    selectEl.addEventListener("change", () => {
      const code = selectEl.value;
      if (!code) return;
      currentCode = code;

      const newDatasets = getDatasetsForProduct(currentCode);
      newDatasets.forEach((ds, idx) => {
        if (chart.data.datasets[idx]) {
          chart.data.datasets[idx].data = ds.data;
        }
      });
      chart.update();
    });
  }

  const legendButtons = [
    { btn: document.getElementById("toggle-masuk"), index: 0 },
    { btn: document.getElementById("toggle-terjual"), index: 1 },
    { btn: document.getElementById("toggle-kadaluarsa"), index: 2 },
    { btn: document.getElementById("toggle-rusak"), index: 3 },
  ];

  legendButtons.forEach(({ btn, index }) => {
    if (!btn) return;
    btn.addEventListener("click", () => {
      const isVisible = chart.isDatasetVisible(index);
      chart.setDatasetVisibility(index, !isVisible);
      chart.update();
      btn.classList.toggle("is-hidden", isVisible);
    });
  });
}
