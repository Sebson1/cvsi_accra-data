<?php
// Start a new session or resume an existing one
session_start();

// Include the database configuration file
require_once 'config.php';

// Prepare an empty array to hold the fetched data
$reports = [];

// Define the SQL query to get all data from the 'members' table
// This query is a combination of your request and common table fields
$sql = "SELECT branchid, branchName, date, TypeofService, AttendanceAdult, AttendanceChildren, TotalOfferings, Locations, CreatedAt FROM members";
$result = $conn->query($sql);

// Check if the query returned any results
if ($result && $result->num_rows > 0) {
    // Loop through each row of the result set
    while ($row = $result->fetch_assoc()) {
        // Add the current row to our reports array
        $reports[] = [
            'branch_id' => $row['branchid'],
            'branch_name' => $row['branchName'],
            'date_of_service' => $row['date'],
            'service_type' => $row['TypeofService'],
            'adult_attendance' => $row['AttendanceAdult'],
            'children_attendance' => $row['AttendanceChildren'],
            'total_offering' => $row['TotalOfferings'],
            'location' => $row['Locations'],
            'created_at' => $row['CreatedAt'],
            'reason' => ($row['TypeofService'] === 'No Service' && isset($row['reason'])) ? $row['reason'] : null // Add reason if available for 'No Service'
        ];
    }
}

// Close the database connection to free up resources
$conn->close();

// Encode the PHP array into a JSON string to be used by JavaScript
$jsonData = json_encode($reports);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CVSI DATA Dashboard</title>
    <!-- Include SheetJS for Excel export -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <!-- Include jsPDF and html2canvas for PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            background-color: #e2e8f0; /* bg-slate-200 */
            color: #1a202c; /* text-gray-900 */
            line-height: 1.6;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 900px;
            background: #fff;
            padding: 3rem;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #cbd5e0;
            text-align: center;
        }
        h1 {
            color: #10b981;
            font-size: 2.25rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        p {
            margin-bottom: 2rem;
            color: #4a5568;
        }
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .nav-button {
            padding: 0.75rem 1.5rem;
            border-radius: 9999px; /* rounded-full */
            border: 2px solid #10b981; /* border-emerald-500 */
            background-color: transparent;
            color: #10b981;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .nav-button:hover {
            background-color: #d1fae5; /* hover:bg-emerald-100 */
        }
        .nav-button.active {
            background-color: #10b981;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.5);
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        .card {
            background-color: #f7fafc; /* bg-gray-100 */
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            text-align: left;
        }
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #10b981;
            margin-bottom: 1rem;
        }
        .card-value {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2d3748;
            margin: 0.5rem 0;
        }
        .card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .card li {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .card li:last-child {
            border-bottom: none;
        }
        .sub-value {
            font-weight: 600;
            color: #4a5568;
        }
        .hidden-view {
            display: none;
        }
        .placeholder-content {
            padding: 4rem;
            text-align: center;
            color: #4a5568;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 0.5rem;
            overflow: hidden;
        }
        thead th {
            background-color: #10b981;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }
        tbody tr:nth-child(even) {
            background-color: #f7fafc; /* bg-gray-100 */
        }
        tbody tr:nth-child(odd) {
            background-color: #fff;
        }
        tbody td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        tbody tr:hover {
            background-color: #e2e8f0;
        }
        .filter-controls {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
            align-items: center;
        }
        .filter-controls .nav-button {
            margin: 0;
        }
        .search-container {
            display: flex;
            gap: 1rem;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .search-container input {
            padding: 0.75rem;
            border: 1px solid #cbd5e0;
            border-radius: 0.5rem;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 300px;
        }
        .chart-container {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            align-items: center;
            margin-top: 2rem;
        }
        .chart-card {
            background-color: #fff;
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            width: 100%;
        }
        .chart-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #10b981;
            margin-bottom: 1rem;
        }
        canvas {
            display: block;
            width: 100%;
            height: auto;
        }
        .stats-controls {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 2rem;
        }
        .stats-controls select {
            padding: 0.75rem;
            border: 1px solid #cbd5e0;
            border-radius: 0.5rem;
            background-color: #fff;
            font-size: 1rem;
        }
        .stats-data-button {
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            border: 2px solid #10b981;
            background-color: transparent;
            color: #10b981;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .stats-data-button.active {
            background-color: #10b981;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.5);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Service Data Dashboard</h1>
    <p>A statistical overview of all submitted service reports.</p>

    <div class="nav-buttons">
        <button class="nav-button active" data-view="summary">Summary</button>
        <button class="nav-button" data-view="all-branches">All Branches</button>
    </div>

    <!-- Summary View -->
    <div id="summary-view" class="dashboard-content">
        <div class="filter-controls">
            <input type="date" id="custom-date-start">
            <input type="date" id="custom-date-end">
        </div>
        <div class="dashboard-grid">
            <!-- Total Services Card -->
            <div class="card">
                <h2 class="card-title">Total Services</h2>
                <div id="total-services" class="card-value">0</div>
                <ul>
                    <li>Services with Attendance <span id="services-with-attendance" class="sub-value">0</span></li>
                    <li>No Service Reports <span id="no-service-reports" class="sub-value">0</span></li>
                </ul>
            </div>
            
            <!-- Total Attendance Card -->
            <div class="card">
                <h2 class="card-title">Total Attendance</h2>
                <div id="total-attendance" class="card-value">0</div>
                <ul>
                    <li>Total Adults <span id="total-adults" class="sub-value">0</span></li>
                    <li>Total Children <span id="total-children" class="sub-value">0</span></li>
                </ul>
            </div>
            
            <!-- Total Offering Card -->
            <div class="card">
                <h2 class="card-title">Total Offering</h2>
                <div id="total-offering" class="card-value">Ghc0</div>
                <p style="text-align: right; font-size: 0.8rem; margin-top: 1rem;">(Excludes 'No Service' reports)</p>
            </div>

            <!-- Service Type Breakdown Card -->
            <div class="card">
                <h2 class="card-title">Service Type Breakdown</h2>
                <ul id="service-breakdown-list">
                    <!-- Breakdown list will be populated by JavaScript -->
                </ul>
            </div>
        </div>
    </div>

    <!-- All Branches View -->
    <div id="all-branches-view" class="dashboard-content hidden-view">
        <h2 class="card-title" style="text-align: center; margin-bottom: 1rem;">All Branches View</h2>
        <div class="search-container">
            <input type="text" id="branch-search" placeholder="Search by branch or service type...">
            <input type="date" id="date-filter">
        </div>
        <div class="export-controls" style="display: flex; justify-content: flex-end; gap: 1rem; margin-bottom: 1rem;">
            <button class="nav-button" id="export-excel-btn">Export to Excel</button>
            <button class="nav-button" id="export-pdf-btn">Export to PDF</button>
        </div>
        <table id="all-branches-table">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Date</th>
                    <th>Service Type</th>
                    <th>Attendance</th>
                    <th>Offering</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody id="all-branches-table-body">
                <!-- Data will be populated here by JavaScript -->
            </tbody>
        </table>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        // --- Pass PHP data to JavaScript ---
        // This line gets the JSON string from PHP and parses it into a JavaScript array of objects.
        const allReports = <?php echo $jsonData; ?>;

        let filteredReports = [];

        // --- Helper Functions ---

        // Function to filter reports by date range
        function filterByDateRange(reports, startDate, endDate) {
            const start = startDate ? new Date(startDate) : new Date(0);
            const end = endDate ? new Date(endDate) : new Date();
            end.setDate(end.getDate() + 1); // To include the end date in the filter

            return reports.filter(report => {
                const reportDate = new Date(report.date_of_service);
                return reportDate >= start && reportDate < end;
            });
        }

        // Function to calculate and render summary statistics
        function renderSummaryView(reportsToRender) {
            let totalServices = 0;
            let servicesWithAttendance = 0;
            let noServiceReports = 0;
            let totalAttendance = 0;
            let totalAdults = 0;
            let totalChildren = 0;
            let totalOffering = 0;
            const serviceTypeBreakdown = {};

            reportsToRender.forEach(report => {
                totalServices++;
                
                if (report.service_type === 'No Service') {
                    noServiceReports++;
                } else {
                    servicesWithAttendance++;
                    totalAdults += parseInt(report.adult_attendance) || 0;
                    totalChildren += parseInt(report.children_attendance) || 0;
                    totalOffering += parseFloat(report.total_offering) || 0;
                }

                if (serviceTypeBreakdown[report.service_type]) {
                    serviceTypeBreakdown[report.service_type]++;
                } else {
                    serviceTypeBreakdown[report.service_type] = 1;
                }
            });

            totalAttendance = totalAdults + totalChildren;

            totalServicesEl.textContent = totalServices;
            servicesWithAttendanceEl.textContent = servicesWithAttendance;
            noServiceReportsEl.textContent = noServiceReports;
            totalAttendanceEl.textContent = totalAttendance;
            totalAdultsEl.textContent = totalAdults;
            totalChildrenEl.textContent = totalChildren;
            totalOfferingEl.textContent = `$${totalOffering.toFixed(2)}`;

            serviceBreakdownListEl.innerHTML = '';
            for (const type in serviceTypeBreakdown) {
                const li = document.createElement('li');
                li.innerHTML = `${type} <span class="sub-value">${serviceTypeBreakdown[type]}</span>`;
                serviceBreakdownListEl.appendChild(li);
            }
        }
        
        // Function to render the All Branches table
        function renderAllBranchesView() {
            const searchTerm = branchSearchInput.value.toLowerCase();
            const dateFilter = dateFilterInput.value;
            
            // Filter the reports based on search and date inputs
            filteredReports = allReports.filter(report => {
                const matchesSearch = report.branch_name.toLowerCase().includes(searchTerm) || report.service_type.toLowerCase().includes(searchTerm);
                const matchesDate = dateFilter ? report.date_of_service === dateFilter : true;
                return matchesSearch && matchesDate;
            });
            
            allBranchesTableBody.innerHTML = '';
            filteredReports.forEach(report => {
                const row = document.createElement('tr');
                let attendance, offering, reason;

                if (report.service_type === 'No Service') {
                    attendance = 'N/A';
                    offering = 'N/A';
                    reason = report.reason || 'Not provided';
                } else {
                    const totalAttendance = (parseInt(report.adult_attendance) || 0) + (parseInt(report.children_attendance) || 0);
                    attendance = `${totalAttendance} (${report.adult_attendance}A, ${report.children_attendance}C)`;
                    offering = `$${(parseFloat(report.total_offering) || 0).toFixed(2)}`;
                    reason = report.reason || '—';
                }
                
                row.innerHTML = `
                    <td>${report.branch_name}</td>
                    <td>${report.date_of_service}</td>
                    <td>${report.service_type}</td>
                    <td>${attendance}</td>
                    <td>${offering}</td>
                    <td>${reason}</td>
                `;
                allBranchesTableBody.appendChild(row);
            });
        }

        // Function to export table to Excel
        function exportTableToExcel() {
            if (filteredReports.length === 0) {
                alert('No data to export.');
                return;
            }

            const dataToExport = [
                ['Branch', 'Date', 'Service Type', 'Attendance', 'Offering', 'Reason']
            ];

            filteredReports.forEach(report => {
                let attendance, offering, reason;
                if (report.service_type === 'No Service') {
                    attendance = 'N/A';
                    offering = 'N/A';
                    reason = report.reason || 'Not provided';
                } else {
                    attendance = `${(parseInt(report.adult_attendance) || 0) + (parseInt(report.children_attendance) || 0)} (${(parseInt(report.adult_attendance) || 0)}A, ${(parseInt(report.children_attendance) || 0)}C)`;
                    offering = `$${(parseFloat(report.total_offering) || 0).toFixed(2)}`;
                    reason = report.reason || '—';
                }
                dataToExport.push([
                    report.branch_name,
                    report.date_of_service,
                    report.service_type,
                    attendance,
                    offering,
                    reason
                ]);
            });

            const ws = XLSX.utils.aoa_to_sheet(dataToExport);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Service Reports");

            XLSX.writeFile(wb, "Service_Reports.xlsx");
        }

        // Function to export table to PDF
        function exportTableToPDF() {
            if (filteredReports.length === 0) {
                alert('No data to export.');
                return;
            }

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('p', 'pt', 'a4');
            const table = document.getElementById('all-branches-table');
            
            html2canvas(table).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const imgWidth = 595.28; // A4 size in pt
                const pageHeight = 841.89; // A4 size in pt
                const imgHeight = canvas.height * imgWidth / canvas.width;
                let heightLeft = imgHeight;
                let position = 0;

                doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;

                while (heightLeft >= 0) {
                    position = heightLeft - imgHeight;
                    doc.addPage();
                    doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                doc.save('Service_Reports.pdf');
            });
        }


        // --- Event Listeners ---

        // Main navigation logic
        const navButtons = document.querySelectorAll('.nav-button');
        const dashboardViews = document.querySelectorAll('.dashboard-content');
        const totalServicesEl = document.getElementById('total-services');
        const servicesWithAttendanceEl = document.getElementById('services-with-attendance');
        const noServiceReportsEl = document.getElementById('no-service-reports');
        const totalAttendanceEl = document.getElementById('total-attendance');
        const totalAdultsEl = document.getElementById('total-adults');
        const totalChildrenEl = document.getElementById('total-children');
        const totalOfferingEl = document.getElementById('total-offering');
        const serviceBreakdownListEl = document.getElementById('service-breakdown-list');
        const customDateStart = document.getElementById('custom-date-start');
        const customDateEnd = document.getElementById('custom-date-end');
        const allBranchesTableBody = document.getElementById('all-branches-table-body');
        const branchSearchInput = document.getElementById('branch-search');
        const dateFilterInput = document.getElementById('date-filter');
        const exportExcelBtn = document.getElementById('export-excel-btn');
        const exportPdfBtn = document.getElementById('export-pdf-btn');

        navButtons.forEach(button => {
            button.addEventListener('click', () => {
                navButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                dashboardViews.forEach(view => view.classList.add('hidden-view'));
                const targetViewId = button.getAttribute('data-view');
                document.getElementById(targetViewId + '-view').classList.remove('hidden-view');

                if (targetViewId === 'all-branches') {
                    renderAllBranchesView();
                } else if (targetViewId === 'summary') {
                    renderSummaryView(allReports);
                }
            });
        });

        // Custom date range logic
        customDateStart.addEventListener('change', () => {
             const reports = filterByDateRange(allReports, customDateStart.value, customDateEnd.value);
             renderSummaryView(reports);
        });

        customDateEnd.addEventListener('change', () => {
             const reports = filterByDateRange(allReports, customDateStart.value, customDateEnd.value);
             renderSummaryView(reports);
        });

        // All Branches filter logic
        branchSearchInput.addEventListener('input', renderAllBranchesView);
        dateFilterInput.addEventListener('change', renderAllBranchesView);

        // Export button listeners
        exportExcelBtn.addEventListener('click', exportTableToExcel);
        exportPdfBtn.addEventListener('click', exportTableToPDF);
        
        // --- Initial Load ---
        renderSummaryView(allReports);

    });
</script>

</body>
</html>
