document.addEventListener("DOMContentLoaded", function(){

    const chartCanvas = document.getElementById("adminChart");

    if(chartCanvas){
        new Chart(chartCanvas, {
            type: 'bar',
            data: {
                labels: ['Users', 'Quizzes', 'Certificates', 'Revenue'],
                datasets: [{
                    label: 'Platform Stats',
                    data: [120, 35, 78, 54000],
                    backgroundColor: '#1e1b4b'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

});
