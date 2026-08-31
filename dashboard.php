<?php
// Start a new session or resume an existing one
session_start();

// Include the database configuration file
require_once 'config.php';

// Prepare an empty array to hold the fetched data
$reports = [];

// Define the SQL query to get all data from the 'members' table.
// Ordered earliest-first at the source so the page renders correctly even before JS runs.
$sql = "SELECT branchid, branchName, date, TypeofService, AttendanceAdult, AttendanceChildren, TotalOfferings, Locations, ImagePath, CreatedAt FROM members ORDER BY `date` DESC, CreatedAt DESC";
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
            'location' => $row['Locations'], // Stores reason for no-service
            'image_path' => $row['ImagePath'], // Stores actual image path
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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<!-- Flatpickr for date picker -->
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<!-- Select2 for enhanced dropdowns -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<style>
  :root{
    --ink:#0e1f17;
    --text:#1b2e24;
    --muted:#5c6f64;
    --muted-soft:#93a69a;
    --brand:#0d8b60;
    --brand-dark:#0a6b48;
    --brand-light:#e1f3ea;
    --gold:#c8933c;
    --gold-light:#faf2df;
    --bg:#f4f7f5;
    --surface:#ffffff;
    --border:#e4ebe7;
    --border-soft:#f0f5f2;
    --danger:#b3462c;
    --danger-light:#fbeae5;
    --radius-lg:24px;
    --radius-md:16px;
    --radius-sm:10px;
    --shadow-sm:0 2px 6px rgba(17, 34, 26, 0.04);
    --shadow-md:0 12px 28px -14px rgba(17, 34, 26, 0.18);
    --shadow-lg:0 30px 60px -28px rgba(17, 34, 26, 0.3);
    --ring: 0 0 0 4px rgba(13,139,96,0.12);
    --transition: all 0.2s ease;
  }
  *{box-sizing:border-box;}
  html,body{margin:0;padding:0;}
  body{
    font-family:'Poppins',sans-serif;
    background:
      radial-gradient(1100px 500px at 8% -8%, rgba(13,139,96,0.08), transparent 60%),
      radial-gradient(900px 500px at 105% 10%, rgba(200,147,60,0.08), transparent 55%),
      var(--bg);
    color:var(--text);
    min-height:100vh;
    padding:2rem 1.25rem 4rem;
  }
  .display{font-family:'Fraunces',serif;}
  a{color:inherit;}
  .wrap{max-width:1280px;margin:0 auto;}

  /* ---------- Header ---------- */
  .topbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:1.5rem;
    flex-wrap:wrap;
    margin-bottom:2rem;
  }
  .brand-cluster{display:flex;align-items:center;gap:1rem;}
  .brand-cluster img{
    width:56px;height:56px;object-fit:contain;border-radius:16px;
    background:var(--surface);box-shadow:var(--shadow-sm);padding:8px;
  }
  .brand-cluster h1{
    font-size:1.7rem;
    font-weight:600;
    letter-spacing:-0.02em;
    margin:0;
    color:var(--ink);
  }
  .brand-cluster p{margin:0.2rem 0 0;color:var(--muted);font-size:0.9rem;}
  .status-pill{
    display:inline-flex;align-items:center;gap:0.6rem;
    background:var(--surface);border:1px solid var(--border);
    padding:0.6rem 1.2rem;border-radius:999px;box-shadow:var(--shadow-sm);
    font-size:0.88rem;color:var(--muted);
  }
  .status-dot{width:9px;height:9px;border-radius:50%;background:var(--brand);box-shadow:0 0 0 4px var(--brand-light);}
  .status-pill strong{color:var(--ink);font-weight:600;}

  /* ---------- Tabs ---------- */
  .tabs{
    display:inline-flex;background:var(--surface);border:1px solid var(--border);
    padding:5px;border-radius:999px;box-shadow:var(--shadow-sm);margin-bottom:1.75rem;
  }
  .tab-btn{
    border:none;background:transparent;padding:0.65rem 1.5rem;border-radius:999px;
    font-family:'Poppins',sans-serif;font-weight:600;font-size:0.92rem;color:var(--muted);
    cursor:pointer;transition:background .18s ease, color .18s ease, box-shadow .18s ease;
  }
  .tab-btn.active{
    background:var(--ink);color:#fff;
    box-shadow:0 4px 12px rgba(14,31,23,0.3);
  }
  .tab-btn:not(.active):hover{color:var(--ink);background:var(--brand-light);}

  /* ---------- Filter bar ---------- */
  .filter-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);
    padding:1.3rem 1.5rem;box-shadow:var(--shadow-sm);margin-bottom:1.75rem;
  }
  .filter-grid{
    display:grid;
    grid-template-columns:repeat(5, 1fr);
    gap:1rem;
    align-items:end;
  }
  .field{display:flex;flex-direction:column;gap:0.4rem;}
  .field label{
    font-size:0.72rem;font-weight:600;color:var(--muted);
    text-transform:uppercase;letter-spacing:.05em;
  }
  .field input, .field select{
    font-family:'Poppins',sans-serif;
    border:1.5px solid var(--border);
    border-radius:var(--radius-sm);
    padding:0.65rem 0.8rem;
    background:var(--bg);
    color:var(--text);
    font-size:0.88rem;
    outline:none;
    transition:border-color .15s ease, box-shadow .15s ease;
    width:100%;
  }
  .field input:focus, .field select:focus{
    border-color:var(--brand);box-shadow:var(--ring);background:#fff;
  }
  /* Flatpickr input styling */
  .flatpickr-input{
    background-color:var(--bg);
    border:1.5px solid var(--border);
    border-radius:var(--radius-sm);
    padding:0.65rem 0.8rem;
    width:100%;
    font-family:'Poppins',sans-serif;
    font-size:0.88rem;
    outline:none;
    transition:border-color .15s ease, box-shadow .15s ease;
  }
  .flatpickr-input:focus{
    border-color:var(--brand);
    box-shadow:var(--ring);
    background:#fff;
  }
  /* Select2 overrides to match the style */
  .select2-container .select2-selection--single{
    height:calc(2.6rem + 4px);
    display:flex;
    align-items:center;
    border:1.5px solid var(--border);
    border-radius:var(--radius-sm);
    padding:0 0.5rem;
    background-color:var(--bg);
    transition: border-color .2s, box-shadow .2s;
  }
  .select2-container--default .select2-selection--single .select2-selection__rendered{
    line-height:2.2rem;
    color:var(--text);
    font-size:0.88rem;
    padding-left:0.3rem;
    font-weight:500;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow{
    height:2.6rem;
  }
  .select2-container--default.select2-container--open .select2-selection--single{
    border-color:var(--brand);
    box-shadow:var(--ring);
    background:#fff;
  }
  .select2-dropdown{
    border:1px solid var(--border);
    border-radius:var(--radius-sm);
    overflow:hidden;
    box-shadow:0 16px 32px -12px rgba(0,0,0,0.15), 0 4px 12px rgba(0,0,0,0.05);
    background:white;
    z-index: 9999;
  }
  .select2-container--default .select2-results__option--highlighted[aria-selected]{
    background-color: #0d8b60 !important;
    color: #ffffff !important;
  }
  .select2-container--default .select2-results__option[aria-selected="true"]{
    background-color: #b7e0d0 !important;
    color: #0e1f17 !important;
  }
  .select2-container--default .select2-results__option{
    padding:0.7rem 0.9rem;
    transition: background-color 0.15s ease;
  }
  .select2-container--default .select2-results__option:hover{
    background-color: var(--brand-light);
    color: var(--ink);
  }
  .select2-search--dropdown .select2-search__field{
    border:1.5px solid var(--border);
    border-radius:var(--radius-sm);
    padding:0.55rem 0.7rem;
    font-family:'Poppins',sans-serif;
    font-size:0.85rem;
    background:#fafbfa;
    outline:none;
    width:100%;
  }
  .select2-search--dropdown .select2-search__field:focus{
    border-color:var(--brand);
    box-shadow:0 0 0 3px rgba(13,139,96,0.1);
  }
  .filter-actions{display:flex;justify-content:flex-end;margin-top:1rem;}
  .link-btn{
    background:none;border:none;color:var(--brand-dark);font-weight:600;font-size:0.85rem;
    cursor:pointer;padding:0.4rem 0.2rem;text-decoration:none;
    transition: color .15s ease;
  }
  .link-btn:hover{text-decoration:underline;color:var(--brand);}

  /* ---------- Stats ---------- */
  .stats-grid{
    display:grid;grid-template-columns:repeat(3, 1fr);gap:1.25rem;margin-bottom:1.25rem;
  }
  .stats-grid-secondary{
    display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;
  }
  .stat-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);
    padding:1.5rem 1.6rem;box-shadow:var(--shadow-sm);position:relative;overflow:hidden;
    transition: box-shadow .25s ease;
  }
  .stat-card:hover{box-shadow:var(--shadow-md);}
  .stat-icon{
    width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;
    background:var(--brand-light);color:var(--brand-dark);margin-bottom:1rem;
  }
  .stat-icon.gold{background:var(--gold-light);color:var(--gold);}
  .stat-icon svg{width:20px;height:20px;}
  .stat-label{font-size:0.83rem;color:var(--muted);font-weight:500;margin-bottom:0.35rem;}
  .stat-value{font-size:2.3rem;font-weight:600;color:var(--ink);line-height:1.1;}
  .stat-sub{margin-top:0.85rem;display:flex;gap:1.5rem;flex-wrap:wrap;}
  .stat-sub span{font-size:0.82rem;color:var(--muted);}
  .stat-sub b{color:var(--ink);font-weight:600;}
  .stat-foot{margin-top:0.7rem;font-size:0.78rem;color:var(--muted-soft);}

  .highlight-row{
    display:flex;justify-content:space-between;align-items:flex-start;
    padding:0.6rem 0;border-bottom:1px solid var(--border-soft);
  }
  .highlight-row:last-child{border-bottom:none;}
  .highlight-row .hl-label{font-size:0.8rem;color:var(--muted);}
  .highlight-row .hl-value{font-size:0.95rem;font-weight:600;color:var(--ink);text-align:right;}
  .highlight-row .hl-sub{display:block;font-size:0.75rem;color:var(--muted-soft);font-weight:400;}

  .breakdown-card{grid-column:1 / -1;}
  .breakdown-list{display:flex;flex-direction:column;gap:0.75rem;margin-top:0.6rem;}
  .breakdown-item{
    display:grid;grid-template-columns:160px 1fr 50px;align-items:center;gap:1rem;
  }
  .breakdown-item .bd-label{font-size:0.87rem;color:var(--text);font-weight:500;}
  .breakdown-track{height:10px;border-radius:999px;background:var(--border-soft);overflow:hidden;}
  .breakdown-fill{
    height:100%;border-radius:999px;
    background:linear-gradient(90deg, var(--brand), var(--brand-dark));
    transition: width .5s ease;
  }
  .breakdown-item .bd-count{font-size:0.85rem;color:var(--muted);text-align:right;font-weight:600;}

  /* ---------- Table toolbar ---------- */
  .table-card{
    background:var(--surface);border:1px solid var(--border);
    border-radius:var(--radius-lg);box-shadow:var(--shadow-sm);overflow:hidden;
  }
  .table-toolbar{
    display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;
    padding:1.2rem 1.4rem;border-bottom:1px solid var(--border);
  }
  .toolbar-left{display:flex;align-items:center;gap:1rem;flex-wrap:wrap;}
  .result-count{font-size:0.88rem;color:var(--muted);font-weight:500;}
  .sort-control{display:flex;align-items:center;gap:0.6rem;}
  .sort-control select{
    font-family:'Poppins',sans-serif;border:1.5px solid var(--border);border-radius:var(--radius-sm);
    padding:0.55rem 0.75rem;font-size:0.85rem;background:var(--bg);color:var(--text);
    outline:none;transition:border-color .15s;
  }
  .sort-control select:focus{border-color:var(--brand);}
  .toolbar-right{display:flex;gap:0.6rem;}
  .ghost-btn{
    display:inline-flex;align-items:center;gap:0.5rem;
    border:1.5px solid var(--border);background:var(--surface);color:var(--ink);
    font-family:'Poppins',sans-serif;font-weight:600;font-size:0.84rem;
    padding:0.6rem 1.1rem;border-radius:var(--radius-sm);cursor:pointer;transition:all .15s ease;
  }
  .ghost-btn:hover{
    border-color:var(--brand);color:var(--brand-dark);background:var(--brand-light);
    box-shadow:0 4px 12px rgba(13,139,96,0.2);
  }
  .ghost-btn svg{width:16px;height:16px;}

  .table-scroll{overflow-x:auto;}
  table{width:100%;border-collapse:collapse;min-width:880px;}
  thead th{
    background:var(--ink);color:#fff;padding:0.9rem 1.1rem;text-align:left;
    font-weight:600;font-size:0.75rem;text-transform:uppercase;letter-spacing:.06em;white-space:nowrap;
  }
  thead th.sortable{cursor:pointer;user-select:none;transition:background .15s ease;}
  thead th.sortable:hover{background:#1a3a2d;}
  thead th.sortable .th-inner{display:flex;align-items:center;gap:0.45rem;}
  thead th .sort-arrow{opacity:0.3;font-size:0.7rem;transition:opacity .15s ease;}
  thead th.active-sort .sort-arrow{opacity:1;color:var(--gold);}
  tbody td{
    padding:0.95rem 1.1rem;border-bottom:1px solid var(--border-soft);
    font-size:0.88rem;color:var(--text);vertical-align:middle;
  }
  tbody tr{transition:background .15s ease;}
  tbody tr:hover{background:var(--brand-light);cursor:pointer;}
  tbody tr:last-child td{border-bottom:none;}

  .badge{
    display:inline-flex;align-items:center;padding:0.3rem 0.75rem;border-radius:999px;
    font-size:0.75rem;font-weight:600;white-space:nowrap;
  }
  .badge-sunday{background:var(--brand-light);color:var(--brand-dark);}
  .badge-midweek{background:#E7EEFB;color:#2E5AA8;}
  .badge-revival{background:var(--gold-light);color:var(--gold);}
  .badge-tele{background:#F1E9FB;color:#7B4FBE;}
  .badge-other{background:#EEF2EF;color:var(--muted);}
  .badge-noservice{background:var(--danger-light);color:var(--danger);}

  .thumb{
    width:48px;height:48px;object-fit:cover;border-radius:10px;
    border:1px solid var(--border);box-shadow:var(--shadow-sm);
  }
  .no-image{color:var(--muted-soft);font-style:italic;font-size:0.84rem;}
  .attendance-cell b{color:var(--ink);font-size:1rem;}
  .attendance-cell span{color:var(--muted);font-size:0.78rem;margin-left:0.3rem;}

  .empty-state{padding:4rem 1.5rem;text-align:center;color:var(--muted);}
  .empty-state svg{width:48px;height:48px;color:var(--muted-soft);margin-bottom:1rem;}
  .empty-state p{margin:0.2rem 0;font-size:0.9rem;}

  /* ---------- Pagination ---------- */
  .pagination-bar{
    display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;
    padding:1.2rem 1.4rem;border-top:1px solid var(--border);
  }
  .page-size{display:flex;align-items:center;gap:0.6rem;font-size:0.84rem;color:var(--muted);}
  .page-size select{
    border:1.5px solid var(--border);border-radius:var(--radius-sm);
    padding:0.45rem 0.65rem;font-family:'Poppins',sans-serif;background:var(--bg);color:var(--text);
    outline:none;
  }
  .pager{display:flex;align-items:center;gap:0.5rem;}
  .pager-btn{
    border:1.5px solid var(--border);background:var(--surface);border-radius:var(--radius-sm);
    width:36px;height:36px;display:flex;align-items:center;justify-content:center;cursor:pointer;
    color:var(--ink);transition:all .15s ease;
  }
  .pager-btn:disabled{opacity:0.3;cursor:not-allowed;}
  .pager-btn:not(:disabled):hover{background:var(--brand-light);border-color:var(--brand);color:var(--brand-dark);}
  .pager-btn svg{width:16px;height:16px;}
  .pager-info{font-size:0.85rem;color:var(--muted);min-width:100px;text-align:center;font-weight:500;}

  /* ---------- Modal ---------- */
  .modal{
    display:none;position:fixed;inset:0;background:rgba(16,28,23,0.6);
    align-items:center;justify-content:center;z-index:1000;padding:1.5rem;
  }
  .modal-content{
    background:var(--surface);padding:2rem;border-radius:var(--radius-lg);
    max-width:560px;width:100%;max-height:85vh;overflow-y:auto;position:relative;
    box-shadow:var(--shadow-lg);
  }
  .modal-close{
    position:absolute;top:1.2rem;right:1.2rem;width:36px;height:36px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;background:var(--bg);
    cursor:pointer;color:var(--muted);font-size:1.2rem;border:1.5px solid var(--border);
    transition:all .15s ease;
  }
  .modal-close:hover{background:var(--danger-light);color:var(--danger);border-color:var(--danger);}
  .modal-content h2{margin:0 0 1.2rem;font-size:1.3rem;color:var(--ink);}
  .modal-field{
    display:flex;justify-content:space-between;gap:1.5rem;padding:0.7rem 0;
    border-bottom:1px solid var(--border-soft);font-size:0.9rem;
  }
  .modal-field:last-of-type{border-bottom:none;}
  .modal-field .mf-label{color:var(--muted);font-weight:500;flex-shrink:0;}
  .modal-field .mf-value{color:var(--ink);font-weight:600;text-align:right;}
  .modal-image{
    max-width:100%;height:auto;border-radius:var(--radius-md);
    margin-top:1rem;border:1px solid var(--border);
  }

  /* ---------- Responsive ---------- */
  @media (max-width: 1024px){
    .filter-grid{grid-template-columns:repeat(3, 1fr);}
  }
  @media (max-width: 768px){
    body{padding:1.5rem 0.9rem 3rem;}
    .filter-grid{grid-template-columns:1fr 1fr;}
    .stats-grid{grid-template-columns:1fr 1fr;}
    .stats-grid-secondary{grid-template-columns:1fr;}
    .breakdown-item{grid-template-columns:120px 1fr 40px;}
    .table-toolbar{flex-direction:column;align-items:stretch;}
    .toolbar-right{justify-content:flex-end;}
    .pagination-bar{flex-direction:column;align-items:stretch;text-align:center;}
    .pager{justify-content:center;}
  }
  @media (max-width: 480px){
    .filter-grid{grid-template-columns:1fr;}
    .stats-grid{grid-template-columns:1fr;}
    .breakdown-item{grid-template-columns:100px 1fr 35px;}
    .sort-control{flex-direction:column;align-items:flex-start;}
  }
  .hidden-view{display:none !important;}
</style>
</head>
<body>
<div class="wrap">

  <div class="topbar">
    <div class="brand-cluster">
      <img src="./assets/logo.png" alt="CVSI Logo">
      <div>
        <h1 class="display">CVSI Data Dashboard</h1>
        <p>A statistical overview of every submitted service report.</p>
      </div>
    </div>
    <div class="status-pill">
      <span class="status-dot"></span>
      <strong id="branch-count-pill">0</strong>&nbsp;branches reporting
    </div>
  </div>

  <div class="tabs">
    <button class="tab-btn active" data-view="summary">Summary</button>
    <button class="tab-btn" data-view="all-branches">All Branches</button>
  </div>

  <!-- Filters (apply to both views) -->
  <div class="filter-card">
    <div class="filter-grid">
      <div class="field">
        <label for="f-start">From</label>
        <input type="text" id="f-start" class="flatpickr-input" placeholder="Select date">
      </div>
      <div class="field">
        <label for="f-end">To</label>
        <input type="text" id="f-end" class="flatpickr-input" placeholder="Select date">
      </div>
      <div class="field">
        <label for="f-branch">Branch</label>
        <select id="f-branch" style="width:100%;"><option value="">All branches</option></select>
      </div>
      <div class="field">
        <label for="f-type">Service type</label>
        <select id="f-type" style="width:100%;">
          <option value="">All types</option>
          <option value="sunday">Sunday Service</option>
          <option value="mid-week">Mid-week Service</option>
          <option value="revival">Revival</option>
          <option value="tele">Tele Service</option>
          <option value="no-service">No Service</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="field">
        <label for="f-search">Search</label>
        <input type="text" id="f-search" placeholder="Branch or note...">
      </div>
    </div>
    <div class="filter-actions">
      <button class="link-btn" id="clear-filters">Clear all filters</button>
    </div>
  </div>

  <!-- Summary View -->
  <div id="summary-view" class="dashboard-content">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
        </div>
        <div class="stat-label">Total Reports</div>
        <div class="stat-value display" id="total-services">0</div>
        <div class="stat-sub">
          <span>With service <b id="services-with-attendance">0</b></span>
          <span>No service <b id="no-service-reports">0</b></span>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-label">Total Attendance</div>
        <div class="stat-value display" id="total-attendance">0</div>
        <div class="stat-sub">
          <span>Adults <b id="total-adults">0</b></span>
          <span>Children <b id="total-children">0</b></span>
        </div>
        <div class="stat-foot" id="avg-attendance-foot">Avg. 0 per service</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon gold">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 9.5c0-1.1 1.3-2 3-2s3 .9 3 2-1.3 1.5-3 2-3 .9-3 2 1.3 2 3 2 3-.9 3-2"/></svg>
        </div>
        <div class="stat-label">Total Offering</div>
        <div class="stat-value display" id="total-offering">GH₵0</div>
        <div class="stat-foot" id="avg-offering-foot">Excludes 'No Service' reports</div>
      </div>
    </div>

    <div class="stats-grid-secondary">
      <div class="stat-card">
        <div class="stat-label" style="margin-bottom:1rem;">Branches Reporting</div>
        <div class="highlight-row">
          <span class="hl-label">Branches in range</span>
          <span class="hl-value" id="branches-reporting">0 <span class="hl-sub">of 28</span></span>
        </div>
        <div class="breakdown-track" style="margin-top:0.8rem;">
          <div class="breakdown-fill" id="branch-coverage-fill" style="width:0%"></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-label" style="margin-bottom:1rem;">Highlights</div>
        <div class="highlight-row">
          <span class="hl-label">Top branch by attendance</span>
          <span class="hl-value" id="top-branch">—</span>
        </div>
        <div class="highlight-row">
          <span class="hl-label">Best single-day attendance</span>
          <span class="hl-value" id="best-day">—</span>
        </div>
      </div>
    </div>

    <div class="stats-grid-secondary" style="grid-template-columns:1fr;">
      <div class="stat-card breakdown-card">
        <div class="stat-label" style="margin-bottom:1rem;">Service Type Breakdown</div>
        <div class="breakdown-list" id="service-breakdown-list"></div>
      </div>
    </div>
  </div>

  <!-- All Branches View -->
  <div id="all-branches-view" class="dashboard-content hidden-view">
    <div class="table-card">
      <div class="table-toolbar">
        <div class="toolbar-left">
          <span class="result-count" id="result-count">0 reports</span>
          <div class="sort-control">
            <select id="sort-field">
              <option value="date_of_service_desc">Date (Newest first)</option>
              <option value="date_of_service_asc">Date (Oldest first)</option>
              <option value="branch_name_asc">Branch (A–Z)</option>
              <option value="branch_name_desc">Branch (Z–A)</option>
              <option value="attendance_desc">Attendance (Highest first)</option>
              <option value="attendance_asc">Attendance (Lowest first)</option>
              <option value="total_offering_desc">Offering (Highest first)</option>
              <option value="total_offering_asc">Offering (Lowest first)</option>
            </select>
          </div>
        </div>
        <div class="toolbar-right">
          <button class="ghost-btn" id="export-excel-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
            Excel
          </button>
          <button class="ghost-btn" id="export-pdf-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
            PDF
          </button>
        </div>
      </div>

      <div class="table-scroll">
        <table id="all-branches-table">
          <thead>
            <tr>
              <th class="sortable" data-sort="branch_name"><span class="th-inner">Branch <span class="sort-arrow">▲</span></span></th>
              <th class="sortable" data-sort="date_of_service"><span class="th-inner">Date <span class="sort-arrow">▲</span></span></th>
              <th>Service Type</th>
              <th class="sortable" data-sort="attendance"><span class="th-inner">Attendance <span class="sort-arrow">▲</span></span></th>
              <th class="sortable" data-sort="total_offering"><span class="th-inner">Offering <span class="sort-arrow">▲</span></span></th>
              <th>Image / Reason</th>
            </tr>
          </thead>
          <tbody id="all-branches-table-body"></tbody>
        </table>
      </div>
      <div class="empty-state hidden-view" id="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        <p><strong>No reports match these filters.</strong></p>
        <p>Try widening the date range or clearing a filter.</p>
      </div>

      <div class="pagination-bar">
        <div class="page-size">
          Rows per page
          <select id="page-size-select">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
          </select>
        </div>
        <div class="pager-info" id="pager-info">Page 1 of 1</div>
        <div class="pager">
          <button class="pager-btn" id="first-page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 17l-5-5 5-5M11 17l-5-5 5-5"/></svg></button>
          <button class="pager-btn" id="prev-page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></button>
          <button class="pager-btn" id="next-page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg></button>
          <button class="pager-btn" id="last-page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 17l5-5-5-5M13 17l5-5-5-5"/></svg></button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for Report Details -->
  <div id="report-modal" class="modal">
    <div class="modal-content">
      <span class="modal-close">&times;</span>
      <h2 class="display">Report Details</h2>
      <div id="modal-details"></div>
    </div>
  </div>
</div>

<!-- jQuery, Flatpickr, Select2 -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  // ---------- Initialize Flatpickr on date inputs ----------
  flatpickr("#f-start", { dateFormat: "Y-m-d", maxDate: "today", placeholder: "Select date" });
  flatpickr("#f-end", { dateFormat: "Y-m-d", maxDate: "today", placeholder: "Select date" });

  // ---------- Initialize Select2 on dropdowns ----------
  $('#f-branch').select2({
    width: '100%',
    placeholder: "All branches",
    allowClear: true,
    minimumResultsForSearch: 0
  });
  $('#f-type').select2({
    width: '100%',
    placeholder: "All types",
    allowClear: true,
    minimumResultsForSearch: 0
  });

  // ---------- Data from PHP ----------
  const allReports = <?php echo $jsonData; ?>;
  const TOTAL_BRANCHES = 28;

  const TYPE_LABELS = {
    'sunday': 'Sunday Service',
    'mid-week': 'Mid-week Service',
    'revival': 'Revival',
    'tele': 'Tele Service',
    'no-service': 'No Service',
    'other': 'Other'
  };
  const TYPE_BADGE_CLASS = {
    'sunday': 'badge-sunday',
    'mid-week': 'badge-midweek',
    'revival': 'badge-revival',
    'tele': 'badge-tele',
    'no-service': 'badge-noservice',
    'other': 'badge-other'
  };

  // ---------- State ----------
  // Defaults to sorting by date, newest first.
  let sortField = 'date_of_service';
  let sortDir = 'desc'; // 'asc' or 'desc'
  let currentPage = 1;
  let pageSize = 10;
  let filteredCache = [];

  // ---------- Helpers ----------
  function esc(str) {
    const div = document.createElement('div');
    div.textContent = (str === null || str === undefined) ? '' : String(str);
    return div.innerHTML;
  }
  function fmtNum(n) { return (Number(n) || 0).toLocaleString('en-US'); }
  function fmtMoney(n) { return 'GH₵' + (Number(n) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function fmtDate(d) {
    if (!d) return '—';
    const dt = new Date(d + 'T00:00:00');
    if (isNaN(dt)) return d;
    return dt.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }
  function attendanceOf(r) {
    return (parseInt(r.adult_attendance, 10) || 0) + (parseInt(r.children_attendance, 10) || 0);
  }
  function typeLabel(t) { return TYPE_LABELS[t] || t; }
  function typeBadgeClass(t) { return TYPE_BADGE_CLASS[t] || 'badge-other'; }

  // Combines a sort field + direction into the <select> option value, e.g. "date_of_service_desc"
  function sortValueOf(field, dir) { return field + '_' + dir; }
  // Splits a <select> option value back into { field, dir }
  function parseSortValue(val) {
    if (val.endsWith('_asc')) return { field: val.slice(0, -4), dir: 'asc' };
    return { field: val.slice(0, -5), dir: 'desc' };
  }

  // ---------- DOM refs ----------
  const tabButtons = document.querySelectorAll('.tab-btn');
  const dashboardViews = document.querySelectorAll('.dashboard-content');

  const fStart = document.getElementById('f-start');
  const fEnd = document.getElementById('f-end');
  const fBranch = document.getElementById('f-branch');
  const fType = document.getElementById('f-type');
  const fSearch = document.getElementById('f-search');
  const clearFiltersBtn = document.getElementById('clear-filters');

  const totalServicesEl = document.getElementById('total-services');
  const servicesWithAttendanceEl = document.getElementById('services-with-attendance');
  const noServiceReportsEl = document.getElementById('no-service-reports');
  const totalAttendanceEl = document.getElementById('total-attendance');
  const totalAdultsEl = document.getElementById('total-adults');
  const totalChildrenEl = document.getElementById('total-children');
  const avgAttendanceFootEl = document.getElementById('avg-attendance-foot');
  const totalOfferingEl = document.getElementById('total-offering');
  const avgOfferingFootEl = document.getElementById('avg-offering-foot');
  const branchesReportingEl = document.getElementById('branches-reporting');
  const branchCoverageFillEl = document.getElementById('branch-coverage-fill');
  const topBranchEl = document.getElementById('top-branch');
  const bestDayEl = document.getElementById('best-day');
  const serviceBreakdownListEl = document.getElementById('service-breakdown-list');
  const branchCountPill = document.getElementById('branch-count-pill');

  const resultCountEl = document.getElementById('result-count');
  const sortFieldSelect = document.getElementById('sort-field');
  const allBranchesTableBody = document.getElementById('all-branches-table-body');
  const emptyStateEl = document.getElementById('empty-state');
  const tableEl = document.getElementById('all-branches-table');
  const pageSizeSelect = document.getElementById('page-size-select');
  const pagerInfo = document.getElementById('pager-info');
  const firstPageBtn = document.getElementById('first-page');
  const prevPageBtn = document.getElementById('prev-page');
  const nextPageBtn = document.getElementById('next-page');
  const lastPageBtn = document.getElementById('last-page');

  const exportExcelBtn = document.getElementById('export-excel-btn');
  const exportPdfBtn = document.getElementById('export-pdf-btn');
  const modal = document.getElementById('report-modal');
  const modalClose = document.querySelector('.modal-close');

  // ---------- Populate branch filter ----------
  function populateBranchFilter() {
    const branches = [...new Set(allReports.map(r => r.branch_name))].sort();
    branches.forEach(b => {
      const opt = document.createElement('option');
      opt.value = b;
      opt.textContent = b;
      fBranch.appendChild(opt);
    });
    $('#f-branch').select2({
      width: '100%',
      placeholder: "All branches",
      allowClear: true,
      minimumResultsForSearch: 0
    });
  }

  // ---------- Filtering ----------
  function getFilteredReports() {
    const start = fStart.value ? new Date(fStart.value) : null;
    const end = fEnd.value ? new Date(fEnd.value) : null;
    if (end) end.setDate(end.getDate() + 1);
    const branch = fBranch.value;
    const type = fType.value;
    const search = fSearch.value.trim().toLowerCase();

    return allReports.filter(r => {
      const rDate = new Date(r.date_of_service);
      if (start && rDate < start) return false;
      if (end && rDate >= end) return false;
      if (branch && r.branch_name !== branch) return false;
      if (type && r.service_type !== type) return false;
      if (search) {
        const hay = (r.branch_name + ' ' + typeLabel(r.service_type) + ' ' + (r.location || '')).toLowerCase();
        if (!hay.includes(search)) return false;
      }
      return true;
    });
  }

  // ---------- Sorting ----------
  function sortReports(list) {
    const sorted = [...list];
    sorted.sort((a, b) => {
      let av, bv;
      if (sortField === 'attendance') { av = attendanceOf(a); bv = attendanceOf(b); }
      else if (sortField === 'total_offering') { av = parseFloat(a.total_offering) || 0; bv = parseFloat(b.total_offering) || 0; }
      else if (sortField === 'branch_name') { av = a.branch_name.toLowerCase(); bv = b.branch_name.toLowerCase(); }
      else { av = a.date_of_service; bv = b.date_of_service; }

      if (av < bv) return sortDir === 'asc' ? -1 : 1;
      if (av > bv) return sortDir === 'asc' ? 1 : -1;
      return 0;
    });
    return sorted;
  }

  function updateSortIndicators() {
    document.querySelectorAll('th.sortable').forEach(th => {
      th.classList.toggle('active-sort', th.dataset.sort === sortField);
      const arrow = th.querySelector('.sort-arrow');
      arrow.textContent = sortDir === 'asc' ? '▲' : '▼';
    });
    // Keep the toolbar dropdown in sync, whether the sort was changed there
    // or by clicking a column header.
    sortFieldSelect.value = sortValueOf(sortField, sortDir);
  }

  // ---------- Summary render ----------
  function renderSummary(reports) {
    let totalServices = reports.length;
    let servicesWithAttendance = 0, noServiceReports = 0;
    let totalAdults = 0, totalChildren = 0, totalOffering = 0;
    const breakdown = {};
    let topBranchMap = {};
    let best = null;

    reports.forEach(r => {
      breakdown[r.service_type] = (breakdown[r.service_type] || 0) + 1;
      if (r.service_type === 'no-service') {
        noServiceReports++;
      } else {
        servicesWithAttendance++;
        const adults = parseInt(r.adult_attendance, 10) || 0;
        const children = parseInt(r.children_attendance, 10) || 0;
        const att = adults + children;
        totalAdults += adults;
        totalChildren += children;
        totalOffering += parseFloat(r.total_offering) || 0;
        topBranchMap[r.branch_name] = (topBranchMap[r.branch_name] || 0) + att;
        if (!best || att > best.att) best = { att, branch: r.branch_name, date: r.date_of_service };
      }
    });

    const totalAttendance = totalAdults + totalChildren;

    totalServicesEl.textContent = fmtNum(totalServices);
    servicesWithAttendanceEl.textContent = fmtNum(servicesWithAttendance);
    noServiceReportsEl.textContent = fmtNum(noServiceReports);
    totalAttendanceEl.textContent = fmtNum(totalAttendance);
    totalAdultsEl.textContent = fmtNum(totalAdults);
    totalChildrenEl.textContent = fmtNum(totalChildren);
    avgAttendanceFootEl.textContent = 'Avg. ' + fmtNum(servicesWithAttendance ? Math.round(totalAttendance / servicesWithAttendance) : 0) + ' per service';
    totalOfferingEl.textContent = fmtMoney(totalOffering);
    avgOfferingFootEl.textContent = 'Avg. ' + fmtMoney(servicesWithAttendance ? totalOffering / servicesWithAttendance : 0) + ' per service';

    const branchesReporting = new Set(reports.map(r => r.branch_name)).size;
    branchesReportingEl.innerHTML = fmtNum(branchesReporting) + ' <span class="hl-sub">of ' + TOTAL_BRANCHES + '</span>';
    branchCoverageFillEl.style.width = Math.min(100, (branchesReporting / TOTAL_BRANCHES) * 100) + '%';

    let topBranchName = null, topBranchVal = 0;
    Object.entries(topBranchMap).forEach(([name, val]) => { if (val > topBranchVal) { topBranchVal = val; topBranchName = name; } });
    topBranchEl.innerHTML = topBranchName ? esc(topBranchName) + '<span class="hl-sub">' + fmtNum(topBranchVal) + ' total attendance</span>' : '—';
    bestDayEl.innerHTML = best ? fmtNum(best.att) + ' at ' + esc(best.branch) + '<span class="hl-sub">' + fmtDate(best.date) + '</span>' : '—';

    serviceBreakdownListEl.innerHTML = '';
    const maxCount = Math.max(1, ...Object.values(breakdown));
    Object.keys(TYPE_LABELS).forEach(key => {
      const count = breakdown[key] || 0;
      if (count === 0 && !breakdown.hasOwnProperty(key)) return;
      const item = document.createElement('div');
      item.className = 'breakdown-item';
      item.innerHTML = `
        <span class="bd-label">${esc(typeLabel(key))}</span>
        <span class="breakdown-track"><span class="breakdown-fill" style="width:${(count / maxCount) * 100}%"></span></span>
        <span class="bd-count">${fmtNum(count)}</span>
      `;
      serviceBreakdownListEl.appendChild(item);
    });
  }

  // ---------- Table render ----------
  function renderTableRow(report) {
    const row = document.createElement('tr');
    let attendanceHtml, offering, imageOrReason;

    if (report.service_type === 'no-service') {
      attendanceHtml = '<span class="no-image">N/A</span>';
      offering = '<span class="no-image">N/A</span>';
      imageOrReason = report.location ? esc(report.location) : '<span class="no-image">Not provided</span>';
    } else {
      const total = attendanceOf(report);
      attendanceHtml = `<div class="attendance-cell"><b>${fmtNum(total)}</b><span>(${fmtNum(report.adult_attendance)}A · ${fmtNum(report.children_attendance)}C)</span></div>`;
      offering = fmtMoney(report.total_offering);
      
      // Use image_path directly from the database
      const imgPath = report.image_path || null;
      
      if (imgPath && imgPath.trim() !== '') {
        imageOrReason = `<img src="${esc(imgPath)}" alt="Service" class="thumb" title="Click row to view details">`;
      } else {
        imageOrReason = '<span class="no-image">No image</span>';
      }
    }

    row.innerHTML = `
      <td>${esc(report.branch_name)}</td>
      <td>${fmtDate(report.date_of_service)}</td>
      <td><span class="badge ${typeBadgeClass(report.service_type)}">${esc(typeLabel(report.service_type))}</span></td>
      <td>${attendanceHtml}</td>
      <td>${offering}</td>
      <td>${imageOrReason}</td>
    `;
    row.addEventListener('click', () => showReportDetails(report));
    return row;
  }

  function renderTable() {
    const filtered = sortReports(getFilteredReports());
    filteredCache = filtered;

    resultCountEl.textContent = fmtNum(filtered.length) + (filtered.length === 1 ? ' report' : ' reports');

    const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    const startIdx = (currentPage - 1) * pageSize;
    const pageItems = filtered.slice(startIdx, startIdx + pageSize);

    allBranchesTableBody.innerHTML = '';
    if (pageItems.length === 0) {
      tableEl.classList.add('hidden-view');
      emptyStateEl.classList.remove('hidden-view');
    } else {
      tableEl.classList.remove('hidden-view');
      emptyStateEl.classList.add('hidden-view');
      pageItems.forEach(r => allBranchesTableBody.appendChild(renderTableRow(r)));
    }

    pagerInfo.textContent = `Page ${currentPage} of ${totalPages}`;
    firstPageBtn.disabled = prevPageBtn.disabled = currentPage <= 1;
    lastPageBtn.disabled = nextPageBtn.disabled = currentPage >= totalPages;

    updateSortIndicators();
  }

  function showReportDetails(report) {
    const modalDetails = document.getElementById('modal-details');
    let details = `
      <div class="modal-field"><span class="mf-label">Branch</span><span class="mf-value">${esc(report.branch_name)}</span></div>
      <div class="modal-field"><span class="mf-label">Date</span><span class="mf-value">${fmtDate(report.date_of_service)}</span></div>
      <div class="modal-field"><span class="mf-label">Service Type</span><span class="mf-value">${esc(typeLabel(report.service_type))}</span></div>
    `;
    if (report.service_type === 'no-service') {
      details += `<div class="modal-field"><span class="mf-label">Reason</span><span class="mf-value">${esc(report.location || 'Not provided')}</span></div>`;
    } else {
      details += `
        <div class="modal-field"><span class="mf-label">Adult Attendance</span><span class="mf-value">${fmtNum(report.adult_attendance)}</span></div>
        <div class="modal-field"><span class="mf-label">Children Attendance</span><span class="mf-value">${fmtNum(report.children_attendance)}</span></div>
        <div class="modal-field"><span class="mf-label">Total Offering</span><span class="mf-value">${fmtMoney(report.total_offering)}</span></div>
      `;
      const imgPath = report.image_path || null;
      if (imgPath && imgPath.trim() !== '') {
        details += `<img src="${esc(imgPath)}" alt="Service" class="modal-image">`;
      } else {
        details += `<div class="modal-field"><span class="mf-label">Image</span><span class="mf-value">Not uploaded</span></div>`;
      }
    }
    details += `<div class="modal-field"><span class="mf-label">Submitted</span><span class="mf-value">${esc(report.created_at)}</span></div>`;
    modalDetails.innerHTML = details;
    modal.style.display = 'flex';
  }

  // ---------- Exports ----------
  function exportTableToExcel() {
    if (filteredCache.length === 0) { alert('No data to export.'); return; }
    const rows = [['Branch', 'Date', 'Service Type', 'Adults', 'Children', 'Total Attendance', 'Offering (GHC)', 'Image/Reason']];
    filteredCache.forEach(r => {
      const isNoService = r.service_type === 'no-service';
      rows.push([
        r.branch_name,
        r.date_of_service,
        typeLabel(r.service_type),
        isNoService ? 'N/A' : (parseInt(r.adult_attendance, 10) || 0),
        isNoService ? 'N/A' : (parseInt(r.children_attendance, 10) || 0),
        isNoService ? 'N/A' : attendanceOf(r),
        isNoService ? 'N/A' : (parseFloat(r.total_offering) || 0).toFixed(2),
        r.location || (isNoService ? 'Not provided' : 'No image')
      ]);
    });
    const ws = XLSX.utils.aoa_to_sheet(rows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Service Reports');
    XLSX.writeFile(wb, 'CVSI_Service_Reports.xlsx');
  }

  function exportTableToPDF() {
    if (filteredCache.length === 0) { alert('No data to export.'); return; }
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'pt', 'a4');
    html2canvas(tableEl).then(canvas => {
      const imgData = canvas.toDataURL('image/png');
      const imgWidth = 595.28;
      const pageHeight = 841.89;
      const imgHeight = canvas.height * imgWidth / canvas.width;
      let heightLeft = imgHeight, position = 0;
      doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
      heightLeft -= pageHeight;
      while (heightLeft >= 0) {
        position = heightLeft - imgHeight;
        doc.addPage();
        doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;
      }
      doc.save('CVSI_Service_Reports.pdf');
    });
  }

  // ---------- Refresh both views ----------
  function refreshAll() {
    renderSummary(getFilteredReports());
    renderTable();
  }

  // ---------- Event wiring ----------
  tabButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      tabButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      dashboardViews.forEach(v => v.classList.add('hidden-view'));
      document.getElementById(btn.dataset.view + '-view').classList.remove('hidden-view');
      refreshAll();
    });
  });

  fStart.addEventListener('change', () => { currentPage = 1; refreshAll(); });
  fEnd.addEventListener('change', () => { currentPage = 1; refreshAll(); });
  $('#f-branch').on('change', () => { currentPage = 1; refreshAll(); });
  $('#f-type').on('change', () => { currentPage = 1; refreshAll(); });
  fSearch.addEventListener('input', () => { currentPage = 1; refreshAll(); });

  clearFiltersBtn.addEventListener('click', () => {
    fStart.value = ''; fEnd.value = ''; 
    $('#f-branch').val('').trigger('change');
    $('#f-type').val('').trigger('change');
    fSearch.value = '';
    currentPage = 1;
    refreshAll();
  });

  sortFieldSelect.addEventListener('change', () => {
    const { field, dir } = parseSortValue(sortFieldSelect.value);
    sortField = field;
    sortDir = dir;
    renderTable();
  });

  document.querySelectorAll('th.sortable').forEach(th => {
    th.addEventListener('click', () => {
      const field = th.dataset.sort;
      if (sortField === field) {
        sortDir = sortDir === 'asc' ? 'desc' : 'asc';
      } else {
        sortField = field;
        sortDir = 'asc';
      }
      renderTable();
    });
  });

  pageSizeSelect.addEventListener('change', () => { pageSize = parseInt(pageSizeSelect.value, 10); currentPage = 1; renderTable(); });
  firstPageBtn.addEventListener('click', () => { currentPage = 1; renderTable(); });
  prevPageBtn.addEventListener('click', () => { currentPage--; renderTable(); });
  nextPageBtn.addEventListener('click', () => { currentPage++; renderTable(); });
  lastPageBtn.addEventListener('click', () => { currentPage = Math.ceil(filteredCache.length / pageSize) || 1; renderTable(); });

  exportExcelBtn.addEventListener('click', exportTableToExcel);
  exportPdfBtn.addEventListener('click', exportTableToPDF);

  modalClose.addEventListener('click', () => { modal.style.display = 'none'; });
  modal.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });

  // ---------- Initial load ----------
  populateBranchFilter();
  branchCountPill.textContent = new Set(allReports.map(r => r.branch_name)).size;
  refreshAll();
});
</script>
</body>
</html>