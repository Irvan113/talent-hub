<?php
$file = 'resources/views/livewire/dashboard-manager.blade.php';
$content = file_get_contents($file);

// 1. Replace the progress bars in Skill Distribution with a canvas
$searchSkill = '<div class="space-y-5">
                            @foreach($skillDistribution as $sd)
                                @php
                                    $percent = round(($sd[\'count\'] / $maxSkillCount) * 100);
                                @endphp
                                <div class="space-y-1.5">
                                    <div class="flex justify-between items-center text-xs">
                                        <span class="font-bold text-[#1e255e] dark:text-white">{{ $sd[\'name\'] }}</span>
                                        <span class="text-slate-400 dark:text-slate-400 font-semibold">{{ $sd[\'count\'] }} Mhs</span>
                                    </div>
                                    <div class="w-full bg-slate-100 dark:bg-[#232428] rounded-full h-2">
                                        <div class="bg-[#5e66e6] h-2 rounded-full transition-all duration-700 shadow-sm" style="width: {{ $percent }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>';

$replaceSkill = '<div class="relative h-64 mt-4">
                            <canvas id="skillDonutChart"></canvas>
                        </div>';

$content = str_replace($searchSkill, $replaceSkill, $content);

// 2. Insert the Bar Chart Banner and the Initialization Script right before the "Admin Controls" section.
$searchAdminControls = '<!-- --------------------------------------------------------------------------------------------------- -->
    <!-- STUDENTS LIST (Admin) -->';

$chartsHtml = '<!-- TREND PORTOFOLIO CHART BANNER -->
            <div class="mb-8 p-7 bg-white dark:bg-[#2b2d31] rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/10">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-[#1e255e] dark:text-white">Tren Portofolio & Keaktifan</h3>
                        <p class="text-xs text-slate-400 dark:text-slate-400">Statistik portofolio mahasiswa yang disetujui (Approved) selama 6 bulan terakhir.</p>
                    </div>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="portfolioBarChart"></canvas>
                </div>
            </div>

            <script>
                document.addEventListener("livewire:init", () => {
                    Livewire.hook("morph.updated", ({ component }) => {
                        initAdminCharts();
                    });
                });
                
                document.addEventListener("DOMContentLoaded", () => {
                    initAdminCharts();
                });

                let donutChartInstance = null;
                let barChartInstance = null;

                function initAdminCharts() {
                    const skillCanvas = document.getElementById("skillDonutChart");
                    const barCanvas = document.getElementById("portfolioBarChart");
                    
                    if(!skillCanvas || !barCanvas) return;

                    const skillDataRaw = @json($skillDistribution);
                    const labels = skillDataRaw.map(item => item.name);
                    const data = skillDataRaw.map(item => item.count);

                    if(donutChartInstance) donutChartInstance.destroy();
                    donutChartInstance = new Chart(skillCanvas, {
                        type: "doughnut",
                        data: {
                            labels: labels,
                            datasets: [{
                                data: data,
                                backgroundColor: [
                                    "#5e66e6", "#8b5cf6", "#ec4899", "#f43f5e", "#f59e0b", "#10b981", "#0ea5e9"
                                ],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: "right", labels: { color: "#94a3b8", font: { size: 10 } } }
                            },
                            cutout: "75%"
                        }
                    });

                    const trendDataRaw = @json($monthlySubmissions);
                    const trendLabels = trendDataRaw.map(item => item.month_name);
                    const trendData = trendDataRaw.map(item => item.total);

                    if(barChartInstance) barChartInstance.destroy();
                    barChartInstance = new Chart(barCanvas, {
                        type: "bar",
                        data: {
                            labels: trendLabels,
                            datasets: [{
                                label: "Portofolio Disetujui",
                                data: trendData,
                                backgroundColor: "#5e66e6",
                                borderRadius: 6,
                                barThickness: 30
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true, grid: { color: "rgba(148, 163, 184, 0.1)" }, ticks: { stepSize: 1, color: "#94a3b8" } },
                                x: { grid: { display: false }, ticks: { color: "#94a3b8" } }
                            }
                        }
                    });
                }
            </script>

    ';

$content = str_replace($searchAdminControls, $chartsHtml . $searchAdminControls, $content);

file_put_contents($file, $content);
echo "Charts added successfully.\n";
