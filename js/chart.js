const ctx = document.getElementById("skillChart");

new Chart(ctx, {
    type: "bar",
    data: {
        labels: [
            "CNC Automation",
            "Electrical Engineering",
            "Instrumentation",
            "JavaScript"
        ],
        datasets: [{
            label: "Skill Level",
            data: [85, 80, 75, 70]
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});