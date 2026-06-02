<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Analisa Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Filter Tanggal -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="font-bold mb-3">Filter Periode</h3>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-sm text-gray-600">Dari Tanggal</label>
                                <input type="date" id="start_date" class="w-full border rounded px-2 py-1">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Sampai Tanggal</label>
                                <input type="date" id="end_date" class="w-full border rounded px-2 py-1">
                            </div>
                            <div class="flex items-end">
                                <button id="filter_btn" class="bg-indigo-600 text-white px-4 py-1 rounded hover:bg-indigo-700">
                                    Tampilkan
                                </button>
                            </div>
                            <div class="flex items-end justify-end">
                                <div class="text-right">
                                    <span class="text-sm text-gray-600">Periode Cepat: </span>
                                    <button type="button" onclick="setPeriod('this_month')" class="text-blue-600 text-sm hover:underline">Bulan Ini</button> |
                                    <button type="button" onclick="setPeriod('last_month')" class="text-blue-600 text-sm hover:underline">Bulan Lalu</button> |
                                    <button type="button" onclick="setPeriod('three_months')" class="text-blue-600 text-sm hover:underline">3 Bulan</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-green-100 p-4 rounded-lg text-center">
                            <h4 class="font-bold">💰 Total Pemasukan</h4>
                            <p id="total_income" class="text-2xl font-bold text-green-700">Rp 0</p>
                        </div>
                        <div class="bg-red-100 p-4 rounded-lg text-center">
                            <h4 class="font-bold">📉 Total Pengeluaran</h4>
                            <p id="total_expense" class="text-2xl font-bold text-red-700">Rp 0</p>
                        </div>
                        <div class="bg-blue-100 p-4 rounded-lg text-center">
                            <h4 class="font-bold">📊 Saldo</h4>
                            <p id="balance" class="text-2xl font-bold text-blue-700">Rp 0</p>
                        </div>
                    </div>

                    <!-- Grafik & Tabel -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <!-- Grafik Pengeluaran per Kategori -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-bold mb-3 text-red-600">📉 Pengeluaran per Kategori</h4>
                            <canvas id="expenseChart" height="250"></canvas>
                            <div id="expense_table" class="mt-3 text-sm"></div>
                        </div>

                        <!-- Grafik Pemasukan per Kategori -->
                        <div class="border rounded-lg p-4">
                            <h4 class="font-bold mb-3 text-green-600">📈 Pemasukan per Kategori</h4>
                            <canvas id="incomeChart" height="250"></canvas>
                            <div id="income_table" class="mt-3 text-sm"></div>
                        </div>
                    </div>

                    <!-- Grafik Tren Bulanan -->
                    <div class="border rounded-lg p-4">
                        <h4 class="font-bold mb-3">📊 Tren Pemasukan vs Pengeluaran</h4>
                        <canvas id="trendChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        let expenseChart, incomeChart, trendChart;

        function formatRupiah(angka) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
        }

        function formatDateYMD(date) {
            let year = date.getFullYear();
            let month = String(date.getMonth() + 1).padStart(2, '0');
            let day = String(date.getDate()).padStart(2, '0');
            return year + '-' + month + '-' + day;
        }

        function setPeriod(period) {
            let today = new Date();
            let start = document.getElementById('start_date');
            let end = document.getElementById('end_date');
            
            if (period === 'this_month') {
                start.value = formatDateYMD(new Date(today.getFullYear(), today.getMonth(), 1));
                end.value = formatDateYMD(today);
            } else if (period === 'last_month') {
                let lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                let lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
                start.value = formatDateYMD(lastMonth);
                end.value = formatDateYMD(lastMonthEnd);
            } else if (period === 'three_months') {
                let threeMonthsAgo = new Date(today.getFullYear(), today.getMonth() - 3, 1);
                start.value = formatDateYMD(threeMonthsAgo);
                end.value = formatDateYMD(today);
            }
            
            loadData();
        }

        function loadData() {
            let startDate = document.getElementById('start_date').value;
            let endDate = document.getElementById('end_date').value;
            
            if (!startDate || !endDate) {
                console.log('Tanggal belum diisi');
                return;
            }
            
            console.log('Fetching data from:', startDate, 'to:', endDate);
            
            fetch(`/reports/data?start_date=${startDate}&end_date=${endDate}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('HTTP error ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Data received:', data);
                    
                    // Update ringkasan
                    document.getElementById('total_income').innerText = formatRupiah(data.total_income);
                    document.getElementById('total_expense').innerText = formatRupiah(data.total_expense);
                    document.getElementById('balance').innerText = formatRupiah(data.balance);
                    
                    // Tabel Pengeluaran
                    let expenseHtml = '<table class="min-w-full text-sm mt-3"><thead><tr class="bg-gray-100"><th class="text-left">Kategori</th><th class="text-right">Total</th><th class="text-right">%</th></tr></thead><tbody>';
                    if (data.expense_by_category.length === 0) {
                        expenseHtml += '<tr><td colspan="3" class="text-center text-gray-500 py-2">Belum ada data pengeluaran</td></tr>';
                    } else {
                        data.expense_by_category.forEach(item => {
                            let percent = data.total_expense > 0 ? (item.total / data.total_expense * 100).toFixed(1) : 0;
                            expenseHtml += `<tr><td><i class="${item.icon}"></i> ${item.category}</td><td class="text-right">${formatRupiah(item.total)}</td><td class="text-right">${percent}%</td></tr>`;
                        });
                    }
                    expenseHtml += '</tbody></table>';
                    document.getElementById('expense_table').innerHTML = expenseHtml;
                    
                    // Tabel Pemasukan
                    let incomeHtml = '<table class="min-w-full text-sm mt-3"><thead><tr class="bg-gray-100"><th class="text-left">Kategori</th><th class="text-right">Total</th><th class="text-right">%</th></tr></thead><tbody>';
                    if (data.income_by_category.length === 0) {
                        incomeHtml += '<tr><td colspan="3" class="text-center text-gray-500 py-2">Belum ada data pemasukan</td></tr>';
                    } else {
                        data.income_by_category.forEach(item => {
                            let percent = data.total_income > 0 ? (item.total / data.total_income * 100).toFixed(1) : 0;
                            incomeHtml += `<tr><td><i class="${item.icon}"></i> ${item.category}</td><td class="text-right">${formatRupiah(item.total)}</td><td class="text-right">${percent}%</td></tr>`;
                        });
                    }
                    incomeHtml += '</tbody></table>';
                    document.getElementById('income_table').innerHTML = incomeHtml;
                    
                    // Hapus grafik lama
                    if (expenseChart) expenseChart.destroy();
                    if (incomeChart) incomeChart.destroy();
                    if (trendChart) trendChart.destroy();
                    
                    // Grafik Pengeluaran
                    let expenseLabels = data.expense_by_category.map(item => item.category);
                    let expenseValues = data.expense_by_category.map(item => item.total);
                    let ctxExpense = document.getElementById('expenseChart').getContext('2d');
                    expenseChart = new Chart(ctxExpense, {
                        type: 'pie',
                        data: {
                            labels: expenseLabels.length ? expenseLabels : ['Tidak ada data'],
                            datasets: [{
                                data: expenseLabels.length ? expenseValues : [1],
                                backgroundColor: ['#ef4444', '#f97316', '#f59e0b', '#eab308', '#84cc16', '#10b981', '#14b8a6', '#06b6d4', '#3b82f6', '#8b5cf6', '#a855f7', '#ec4899'],
                                borderWidth: 0
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'right' } } }
                    });
                    
                    // Grafik Pemasukan
                    let incomeLabels = data.income_by_category.map(item => item.category);
                    let incomeValues = data.income_by_category.map(item => item.total);
                    let ctxIncome = document.getElementById('incomeChart').getContext('2d');
                    incomeChart = new Chart(ctxIncome, {
                        type: 'pie',
                        data: {
                            labels: incomeLabels.length ? incomeLabels : ['Tidak ada data'],
                            datasets: [{
                                data: incomeLabels.length ? incomeValues : [1],
                                backgroundColor: ['#10b981', '#34d399', '#6ee7b7', '#a7f3d0', '#d1fae5', '#ecfdf5'],
                                borderWidth: 0
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'right' } } }
                    });
                    
                    // Grafik Tren
                    let trendLabels = data.monthly_trend.map(item => item.month_name);
                    let trendIncome = data.monthly_trend.map(item => item.income);
                    let trendExpense = data.monthly_trend.map(item => item.expense);
                    let ctxTrend = document.getElementById('trendChart').getContext('2d');
                    trendChart = new Chart(ctxTrend, {
                        type: 'line',
                        data: {
                            labels: trendLabels.length ? trendLabels : ['Tidak ada data'],
                            datasets: [
                                { label: 'Pemasukan', data: trendIncome.length ? trendIncome : [0], borderColor: '#10b981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0.4 },
                                { label: 'Pengeluaran', data: trendExpense.length ? trendExpense : [0], borderColor: '#ef4444', backgroundColor: 'rgba(239, 68, 68, 0.1)', fill: true, tension: 0.4 }
                            ]
                        },
                        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'top' } } }
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memuat data. Pastikan Anda sudah login dan memiliki data transaksi.');
                });
        }

        // Tunggu sampai DOM selesai dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Set default date
            let today = new Date();
            document.getElementById('start_date').value = formatDateYMD(new Date(today.getFullYear(), today.getMonth(), 1));
            document.getElementById('end_date').value = formatDateYMD(today);
            
            // Load data
            loadData();
            
            // Event listener untuk tombol filter
            document.getElementById('filter_btn').addEventListener('click', loadData);
        });
    </script>
</x-app-layout>