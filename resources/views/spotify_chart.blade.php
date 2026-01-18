<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spotify Most Streamed 2024</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="container mx-auto py-10 px-4">
        <div class="bg-white shadow-lg rounded-lg p-6 max-w-6xl mx-auto">
            <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">
                10 อันดับเพลงยอดนิยมบน Spotify (2024)
            </h1>

            @if(empty($labels))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-center">
                    <strong class="font-bold">ไม่พบข้อมูล!</strong>
                    <span class="block sm:inline">กรุณาตรวจสอบว่า Import ไฟล์ SQL ลงฐานข้อมูลเรียบร้อยแล้วหรือไม่</span>
                </div>
            @else
                <div class="relative h-[600px] w-full">
                    <canvas id="myChart"></canvas>
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // รับค่าจาก PHP
        // ใช้ json_encode เพื่อความชัวร์ที่สุดในทุกเวอร์ชัน
        const labels = {!! json_encode($labels) !!};
        const datas = {!! json_encode($data) !!};

        if (labels.length > 0) {
            const ctx = document.getElementById('myChart');
            
            new Chart(ctx, {
                type: 'bar', 
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'ยอดสตรีม (พันล้านครั้ง)',
                        data: datas,
                        backgroundColor: [
                            'rgba(29, 185, 84, 0.8)', // สีเขียวเข้ม
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 206, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(153, 102, 255, 0.8)',
                            'rgba(255, 159, 64, 0.8)',
                            'rgba(201, 203, 207, 0.8)',
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 206, 86, 0.8)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                // แปลงตัวเลขเป็นหน่วยพันล้าน (B)
                                callback: function(value) {
                                    return (value / 1000000000).toFixed(2) + ' B';
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>