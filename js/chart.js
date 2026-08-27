const ctx = document.getElementById("skillChart");

new Chart(ctx, {
    type: "bar",
    data: {
        labels: [
            "CNC Automation",
            "Electrical Engineering",
            "Instrumentation",
            "Mechanical engineering"
        ],
        datasets: [{
            label: "Skill Level",
            data: [80, 65, 70, 50]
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