<?php
// Start a new session or resume an existing one
session_start();

// Include the database configuration file
require_once 'config.php';

// Prepare an empty array to hold the fetched data
$reports = [];

// Define the SQL query to get all data from the 'members' table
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
            'location' => $row['Locations'], // Stores image path or reason
            'created_at' => $row['CreatedAt']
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
    <title>CVSI Data Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0e7ff, #e2e8f0);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1.5rem;
        }
        .container {
            max-width: 1200px;
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
        }
        .logo {
            max-width: 150px;
            margin: 0 auto 1.5rem;
            display: block;
        }
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .nav-button {
            padding: 0.75rem 1.5rem;
            border-radius: 9999px;
            border: 2px solid #10b981;
            background-color: transparent;
            color: #10b981;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .nav-button:hover {
            background-color: #d1fae5;
        }
        .nav-button.active {
            background-color: #10b981;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.5);
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        .card {
            background-color: #f9fafb;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-4px);
        }
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #10b981;
            margin-bottom: 1rem;
        }
        .card-value {
            font-size: 2.25rem;
            font-weight: 700;
            color: #1f2937;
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
        .filter-controls {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
            align-items: center;
        }
        .filter-controls input {
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            background-color: #f9fafb;
            width: 100%;
            max-width: 200px;
        }
        .search-container {
            display: flex;
            gap: 1rem;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .search-container input {
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            background-color: #f9fafb;
            width: 100%;
            max-width: 300px;
        }
        .export-controls {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 1.5rem;
            background: #fff;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        thead th {
            background-color: #10b981;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.9rem;
        }
        tbody tr {
            transition: background-color 0.2s;
        }
        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        tbody tr:hover {
            background-color: #e2e8f0;
            cursor: pointer;
        }
        tbody td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.9rem;
            color: #1f2937;
        }
        .thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 0.25rem;
            cursor: pointer;
        }
        .no-image {
            color: #6b7280;
            font-style: italic;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }
        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: #1f2937;
        }
        .modal-image {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            margin-top: 1rem;
        }
        .modal-field {
            margin-bottom: 1rem;
            font-size: 1rem;
        }
        .modal-field strong {
            color: #10b981;
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
<div class="container">
    <img src="./assets/logo.png" alt="CVSI Logo" class="logo" style="width:90px; height:auto;">
    <h1 class="text-3xl font-bold text-center text-emerald-600 mb-4">CVSI Data Dashboard</h1>
    <p class="text-center text-gray-600 mb-6">A statistical overview of all submitted service reports.</p>

    <div class="nav-buttons">
        <button class="nav-button active" data-view="summary">Summary</button>
        <button class="nav-button" data-view="all-branches">All Branches</button>
    </div>

    <!-- Summary View -->
    <div id="summary-view" class="dashboard-content">
        <div class="filter-controls">
            <input type="date" id="custom-date-start" placeholder="Start Date">
            <input type="date" id="custom-date-end" placeholder="End Date">
        </div>
        <div class="dashboard-grid">
            <div class="card">
                <h2 class="card-title">Total Services</h2>
                <div id="total-services" class="card-value">0</div>
                <ul>
                    <li>Services with Attendance <span id="services-with-attendance" class="sub-value">0</span></li>
                    <li>No Service Reports <span id="no-service-reports" class="sub-value">0</span></li>
                </ul>
            </div>
            <div class="card">
                <h2 class="card-title">Total Attendance</h2>
                <div id="total-attendance" class="card-value">0</div>
                <ul>
                    <li>Total Adults <span id="total-adults" class="sub-value">0</span></li>
                    <li>Total Children <span id="total-children" class="sub-value">0</span></li>
                </ul>
            </div>
            <div class="card">
                <h2 class="card-title">Total Offering</h2>
                <div id="total-offering" class="card-value">GHC 0</div>
                <p class="text-sm text-gray-600 mt-2">Excludes 'No Service' reports</p>
            </div>
            <div class="card">
                <h2 class="card-title">Service Type Breakdown</h2>
                <ul id="service-breakdown-list"></ul>
            </div>
        </div>
    </div>

    <!-- All Branches View -->
    <div id="all-branches-view" class="dashboard-content hidden-view">
        <h2 class="card-title text-center mb-4">All Branches View</h2>
        <div class="search-container">
            <input type="text" id="branch-search" placeholder="Search by branch or service type...">
            <input type="date" id="date-filter">
        </div>
        <div class="export-controls">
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
                    <th>Image/Reason</th>
                </tr>
            </thead>
            <tbody id="all-branches-table-body"></tbody>
        </table>
    </div>

    <!-- Modal for Report Details -->
    <div id="report-modal" class="modal">
        <div class="modal-content">
            <span class="modal-close">&times;</span>
            <h2 class="text-xl font-bold text-emerald-600 mb-4">Report Details</h2>
            <div id="modal-details"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Pass PHP data to JavaScript
    const allReports = <?php echo $jsonData; ?>;

    let filteredReports = [];

    // Helper Functions
    function filterByDateRange(reports, startDate, endDate) {
        const start = startDate ? new Date(startDate) : new Date(0);
        const end = endDate ? new Date(endDate) : new Date();
        end.setDate(end.getDate() + 1);

        return reports.filter(report => {
            const reportDate = new Date(report.date_of_service);
            return reportDate >= start && reportDate < end;
        });
    }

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
            if (report.service_type === 'no-service') {
                noServiceReports++;
            } else {
                servicesWithAttendance++;
                totalAdults += parseInt(report.adult_attendance) || 0;
                totalChildren += parseInt(report.children_attendance) || 0;
                totalOffering += parseFloat(report.total_offering) || 0;
            }

            serviceTypeBreakdown[report.service_type] = (serviceTypeBreakdown[report.service_type] || 0) + 1;
        });

        totalAttendance = totalAdults + totalChildren;

        totalServicesEl.textContent = totalServices;
        servicesWithAttendanceEl.textContent = servicesWithAttendance;
        noServiceReportsEl.textContent = noServiceReports;
        totalAttendanceEl.textContent = totalAttendance;
        totalAdultsEl.textContent = totalAdults;
        totalChildrenEl.textContent = totalChildren;
        totalOfferingEl.textContent = `GHC ${totalOffering.toFixed(2)}`;

        serviceBreakdownListEl.innerHTML = '';
        for (const type in serviceTypeBreakdown) {
            const li = document.createElement('li');
            li.innerHTML = `${type} <span class="sub-value">${serviceTypeBreakdown[type]}</span>`;
            serviceBreakdownListEl.appendChild(li);
        }
    }

    function renderAllBranchesView() {
        const searchTerm = branchSearchInput.value.toLowerCase();
        const dateFilter = dateFilterInput.value;

        filteredReports = allReports.filter(report => {
            const matchesSearch = report.branch_name.toLowerCase().includes(searchTerm) || report.service_type.toLowerCase().includes(searchTerm);
            const matchesDate = dateFilter ? report.date_of_service === dateFilter : true;
            return matchesSearch && matchesDate;
        });

        allBranchesTableBody.innerHTML = '';
        filteredReports.forEach(report => {
            const row = document.createElement('tr');
            let attendance, offering, imageOrReason;

            if (report.service_type === 'no-service') {
                attendance = 'N/A';
                offering = 'N/A';
                imageOrReason = report.location || 'Not provided';
            } else {
                const totalAttendance = (parseInt(report.adult_attendance) || 0) + (parseInt(report.children_attendance) || 0);
                attendance = `${totalAttendance} (${report.adult_attendance}A, ${report.children_attendance}C)`;
                offering = `GHC ${parseFloat(report.total_offering || 0).toFixed(2)}`;
                imageOrReason = report.location ? `<img src="${report.location}" alt="Service Image" class="thumbnail" title="Click to view details">` : '<span class="no-image">No image</span>';
            }

            row.innerHTML = `
                <td>${report.branch_name}</td>
                <td>${report.date_of_service}</td>
                <td>${report.service_type}</td>
                <td>${attendance}</td>
                <td>${offering}</td>
                <td>${imageOrReason}</td>
            `;
            row.addEventListener('click', () => showReportDetails(report));
            allBranchesTableBody.appendChild(row);
        });
    }

    function showReportDetails(report) {
        const modal = document.getElementById('report-modal');
        const modalDetails = document.getElementById('modal-details');
        let details = `
            <div class="modal-field"><strong>Branch:</strong> ${report.branch_name}</div>
            <div class="modal-field"><strong>Date:</strong> ${report.date_of_service}</div>
            <div class="modal-field"><strong>Service Type:</strong> ${report.service_type}</div>
        `;

        if (report.service_type === 'no-service') {
            details += `<div class="modal-field"><strong>Reason:</strong> ${report.location || 'Not provided'}</div>`;
        } else {
            details += `
                <div class="modal-field"><strong>Adult Attendance:</strong> ${report.adult_attendance}</div>
                <div class="modal-field"><strong>Children Attendance:</strong> ${report.children_attendance}</div>
                <div class="modal-field"><strong>Total Offering:</strong> GHC ${parseFloat(report.total_offering || 0).toFixed(2)}</div>
            `;
            if (report.location) {
                details += `<div class="modal-field"><strong>Image:</strong><br><img src="${report.location}" alt="Service Image" class="modal-image"></div>`;
            } else {
                details += `<div class="modal-field"><strong>Image:</strong> No image uploaded</div>`;
            }
        }

        details += `<div class="modal-field"><strong>Created At:</strong> ${report.created_at}</div>`;
        modalDetails.innerHTML = details;
        modal.style.display = 'flex';
    }

    function exportTableToExcel() {
        if (filteredReports.length === 0) {
            alert('No data to export.');
            return;
        }

        const dataToExport = [
            ['Branch', 'Date', 'Service Type', 'Attendance', 'Offering', 'Image/Reason']
        ];

        filteredReports.forEach(report => {
            let attendance, offering, imageOrReason;
            if (report.service_type === 'no-service') {
                attendance = 'N/A';
                offering = 'N/A';
                imageOrReason = report.location || 'Not provided';
            } else {
                attendance = `${(parseInt(report.adult_attendance) || 0) + (parseInt(report.children_attendance) || 0)} (${(parseInt(report.adult_attendance) || 0)}A, ${(parseInt(report.children_attendance) || 0)}C)`;
                offering = `GHC ${parseFloat(report.total_offering || 0).toFixed(2)}`;
                imageOrReason = report.location || 'No image';
            }
            dataToExport.push([
                report.branch_name,
                report.date_of_service,
                report.service_type,
                attendance,
                offering,
                imageOrReason
            ]);
        });

        const ws = XLSX.utils.aoa_to_sheet(dataToExport);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Service Reports");
        XLSX.writeFile(wb, "Service_Reports.xlsx");
    }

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
            const imgWidth = 595.28;
            const pageHeight = 841.89;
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

    // Event Listeners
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
    const modal = document.getElementById('report-modal');
    const modalClose = document.querySelector('.modal-close');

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
                renderSummaryView(filterByDateRange(allReports, customDateStart.value, customDateEnd.value));
            }
        });
    });

    customDateStart.addEventListener('change', () => {
        renderSummaryView(filterByDateRange(allReports, customDateStart.value, customDateEnd.value));
    });

    customDateEnd.addEventListener('change', () => {
        renderSummaryView(filterByDateRange(allReports, customDateStart.value, customDateEnd.value));
    });

    branchSearchInput.addEventListener('input', renderAllBranchesView);
    dateFilterInput.addEventListener('change', renderAllBranchesView);
    exportExcelBtn.addEventListener('click', exportTableToExcel);
    exportPdfBtn.addEventListener('click', exportTableToPDF);

    modalClose.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Initial Load
    renderSummaryView(allReports);
});
</script>
</body>
</html>