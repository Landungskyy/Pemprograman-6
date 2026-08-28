const ctx = document.getElementById("skillChart");

window.skillChart = new Chart(ctx, {
    type: "bar",

    data: {
        labels: skillLabels,
        datasets: [{
            label: "Skill Level",
            data: skillValues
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

window.updateSkillChart = function () {
    fetch("get_skills.php?time=" + Date.now(), {
        cache: "no-store"
    })
    .then(response => response.json())
    .then(data => {

        window.skillChart.data.labels =
            data.map(skill => skill.name);

        window.skillChart.data.datasets[0].data =
            data.map(skill => skill.value);

        window.skillChart.update();
    })
    .catch(error => {
        console.log("Error:", error);
    });
};