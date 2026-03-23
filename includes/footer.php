<script>
Chart.defaults.font.family = 'Inter, sans-serif';
Chart.defaults.color = '#94a3b8';

if (document.getElementById('patientChart')) {
    new Chart(document.getElementById('patientChart'), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Patients',
                data: [85, 102, 98, 115, 110, 130, 120],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#3b82f6',
                pointRadius: 4,
                tension: 0.4,
                fill: true
            }]
        },
        options: { plugins:{ legend:{ display:false } }, scales:{ x:{ grid:{ display:false } }, y:{ grid:{ color:'#f1f5f9' }, beginAtZero:false } } }
    });
}

if (document.getElementById('revenueChart')) {
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
            datasets: [{
                label: 'Revenue (KSh)',
                data: [18000, 24000, 19500, 31000, 27500, 45000],
                backgroundColor: ['#818cf8','#6366f1','#4f46e5','#4338ca','#3730a3','#312e81'],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: { plugins:{ legend:{ display:false } }, scales:{ x:{ grid:{ display:false } }, y:{ grid:{ color:'#f1f5f9' } } } }
    });
}

if (document.getElementById('deptChart')) {
    new Chart(document.getElementById('deptChart'), {
        type: 'doughnut',
        data: {
            labels: ['Cardiology', 'Surgery', 'Pediatrics', 'General', 'ICU'],
            datasets: [{
                data: [22, 18, 15, 30, 10],
                backgroundColor: ['#3b82f6','#10b981','#f59e0b','#6366f1','#ef4444'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: { plugins:{ legend:{ position:'bottom', labels:{ boxWidth:10, padding:12, font:{ size:11 } } } }, cutout:'65%' }
    });
}
</script>
</body>
</html>
