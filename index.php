<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CVSI · Premium Reporting</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/filepond@4.30.4/dist/filepond.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css" rel="stylesheet">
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
      --radius-lg:28px;
      --radius-md:18px;
      --radius-sm:12px;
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
      color:var(--text);
      min-height:100vh;
      background: 
        radial-gradient(1000px 500px at 12% -5%, rgba(13,139,96,0.1), transparent 60%),
        radial-gradient(900px 450px at 108% 10%, rgba(200,147,60,0.1), transparent 55%),
        var(--bg);
      display:flex;
      justify-content:center;
      align-items:flex-start;
      padding:3rem 1.5rem;
    }
    .display{font-family:'Fraunces',serif;}

    .page{width:100%;max-width:40rem;}

    .card{
      background: var(--surface);
      border: 1px solid rgba(228,235,231,0.9);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-lg), 0 0 0 1px rgba(255,255,255,0.7) inset;
      padding: 2.8rem 2.4rem;
      transition: box-shadow 0.3s ease;
    }
    .card:hover{box-shadow: 0 36px 70px -30px rgba(17,34,26,0.35);}

    .card-header{text-align:center;margin-bottom:2.2rem;}
    .card-header img{
      width:64px;height:64px;object-fit:contain;border-radius:20px;
      background:#fff;box-shadow:var(--shadow-sm), 0 4px 12px rgba(0,0,0,0.02);
      border:1px solid var(--border);
      padding:10px;margin:0 auto 1.2rem;display:block;
      transition: transform 0.25s ease;
    }
    .card-header img:hover{transform: scale(1.02);}
    .card-header h1{
      font-size:2rem;font-weight:600;letter-spacing:-0.02em;color:var(--ink);margin:0 0 0.6rem;
    }
    .card-header p{margin:0 auto 1.4rem;color:var(--muted);font-size:0.95rem;max-width:29rem;line-height:1.5;}
    .support-pill{
      display:inline-flex;align-items:center;gap:0.5rem;
      background:var(--brand-light);color:var(--brand-dark);
      padding:0.55rem 1.1rem;border-radius:999px;font-size:0.82rem;font-weight:600;
      border:1px solid rgba(13,139,96,0.15);
      box-shadow: 0 2px 8px rgba(13,139,96,0.08);
      transition: var(--transition);
    }
    .support-pill:hover{background:#d0ebdd;}
    .support-pill svg{width:15px;height:15px;}

    .section{margin-top:2.1rem;}
    .section-title{
      font-size:1rem;font-weight:600;color:var(--ink);margin:0 0 1.25rem;
      padding-bottom:0.7rem;border-bottom:1px solid var(--border-soft);
      letter-spacing:-0.01em;display:flex;align-items:center;gap:0.5rem;
    }
    .section-title::after{content:'';flex:1;height:1px;background:linear-gradient(90deg, var(--border-soft), transparent); margin-left:0.5rem;}

    .field{margin-bottom:1.3rem;}
    .field:last-child{margin-bottom:0;}
    .field-label{
      display:flex;align-items:center;gap:0.5rem;
      font-size:0.88rem;font-weight:600;color:var(--ink);margin-bottom:0.55rem;
    }
    .field-label svg{width:16px;height:16px;color:var(--brand-dark);flex-shrink:0;stroke-width:2;}
    .field-hint{font-size:0.76rem;color:var(--muted-soft);font-weight:400;margin-left:auto;}

    input[type="text"], input[type="number"], input[type="file"], textarea, select{
      width:100%;font-family:'Poppins',sans-serif;font-size:0.94rem;color:var(--text);
      background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-sm);
      padding:0.85rem 1rem;outline:none;transition:border-color .2s ease, box-shadow .2s ease;
    }
    input:focus, textarea:focus, select:focus{
      border-color:var(--brand);box-shadow:var(--ring); background:#fff;
    }
    textarea{resize:vertical;min-height:100px;font-family:'Poppins',sans-serif;}

    .error-message{
      color:var(--danger);font-size:0.8rem;margin-top:0.4rem;display:none;font-weight:500;align-items:center;gap:0.3rem;
    }
    .error{border-color:var(--danger) !important;box-shadow:0 0 0 4px rgba(179,70,44,0.08) !important;}

    .attendance-group{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}

    .total-readout{
      display:flex;align-items:center;justify-content:space-between;
      background:linear-gradient(135deg, #eef7f1, #ffffff);
      border:1.5px solid var(--brand-light);border-radius:var(--radius-md);
      padding:1.2rem 1.4rem;
      box-shadow: 0 6px 16px -12px rgba(13,139,96,0.3);
    }
    .total-readout .tr-label{font-size:0.85rem;color:var(--brand-dark);font-weight:700;letter-spacing:0.02em;}
    .total-readout .tr-sub{font-size:0.76rem;color:var(--muted);margin-top:0.2rem;}
    .total-readout .tr-value{font-size:2.4rem;font-weight:600;color:var(--ink);line-height:1;}

    /* ---------- FilePond premium ---------- */
    .filepond--root{font-family:'Poppins',sans-serif;margin-bottom:0;}

    /* Idle drop zone */
    .filepond--panel-root{
      background-color:var(--bg);
      border:2px dashed #cbdcd2;
      border-radius:var(--radius-md);
      transition:border-color .2s;
    }
    .filepond--panel-root:hover{border-color:var(--brand);}
    .filepond--drop-label{color:var(--muted);font-size:0.9rem;}
    .filepond--drop-label label{cursor:pointer;font-weight:500;}
    .filepond--label-action{color:var(--brand-dark);text-decoration-color:var(--brand-dark);font-weight:700;}
    .filepond--credits{display:none;}

    /* Selected-file card: image thumbnail on top, filename/size row below */
    .filepond--item{padding:0;}
    .filepond--file-wrapper{
      border-radius:var(--radius-md);
      overflow:hidden;
      background:var(--surface);
      border:1.5px solid var(--border);
      box-shadow:var(--shadow-sm);
    }
    .filepond--image-preview-wrapper{
      border-radius:var(--radius-md) var(--radius-md) 0 0;
      background:var(--bg);
    }
    .filepond--image-preview-overlay-idle{color: rgba(14,31,23,0.09);}
    .filepond--image-preview-overlay-success{color: var(--brand);}
    .filepond--image-preview-overlay-failure{color: var(--danger);}

    .filepond--file{
      padding:0.85rem 1rem;
      background:var(--surface);
    }
    .filepond--file-info{margin-right:2.1rem;}
    .filepond--file-info .filepond--file-info-main{
      color:var(--ink);
      font-size:0.86rem;
      font-weight:600;
      white-space:nowrap;
      overflow:hidden;
      text-overflow:ellipsis;
    }
    .filepond--file-info .filepond--file-info-sub{
      color:var(--muted-soft);
      font-size:0.72rem;
    }
    .filepond--file-status{color:var(--muted);}
    .filepond--file-status .filepond--file-status-main{color:var(--ink);font-size:0.8rem;}
    .filepond--file-status .filepond--file-status-sub{color:var(--muted-soft);font-size:0.7rem;}

    /* Remove / retry / process buttons */
    .filepond--file-action-button{
      background-color:rgba(14,31,23,0.55);
      color:#fff;
      width:1.9em;
      height:1.9em;
      box-shadow:0 2px 6px rgba(14,31,23,0.25);
    }
    .filepond--file-action-button:hover,
    .filepond--file-action-button:focus{
      background-color:var(--danger);
      box-shadow:0 4px 10px rgba(179,70,44,0.35);
    }
    .filepond--action-revert-item-processing,
    .filepond--action-abort-item-processing{
      background-color:rgba(14,31,23,0.55);
    }

    /* Progress ring while "uploading" */
    .filepond--progress-indicator{color:var(--brand);}

    .filepond--drip-blob{background-color:var(--brand-light);}

    .flatpickr-input{background-color:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:0.85rem 1rem;width:100%;font-family:'Poppins',sans-serif;font-size:0.94rem;}
    .flatpickr-calendar{border-radius:var(--radius-md);box-shadow:var(--shadow-md);border:1px solid var(--border);}
    .flatpickr-day.selected, .flatpickr-day.selected:hover{background:var(--brand);border-color:var(--brand);}
    .flatpickr-day:hover{background:var(--brand-light);}
    .flatpickr-months .flatpickr-month, .flatpickr-current-month .flatpickr-monthDropdown-months{color:var(--ink);}
    .flatpickr-months .flatpickr-prev-month, .flatpickr-months .flatpickr-next-month{color:var(--brand-dark);fill:var(--brand-dark);}

    /* Select2 premium with search dropdown improvements - ACTIVE/HIGHLIGHT COLOR UPDATED */
    .select2-container .select2-selection--single{
      height:calc(3.2rem + 4px);display:flex;align-items:center;
      border:1.5px solid var(--border);border-radius:var(--radius-sm);
      padding:0.3rem 0.5rem;background-color:var(--bg);
      transition: border-color .2s, box-shadow .2s;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered{
      line-height:2.2rem;color:var(--text);font-size:0.95rem;padding-left:0.5rem;font-weight:500;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{height:3.2rem;}
    .select2-container--default.select2-container--open .select2-selection--single{border-color:var(--brand);box-shadow:var(--ring);background:#fff;}

    /* Modern dropdown list - NEW VIBRANT ACTIVE/HIGHLIGHT COLORS */
    .select2-dropdown{
      border:1px solid var(--border);
      border-radius:var(--radius-sm);
      overflow:hidden;
      box-shadow:0 16px 32px -12px rgba(0,0,0,0.15), 0 4px 12px rgba(0,0,0,0.05);
      background:white;
      z-index: 9999;
    }
    /* Highlighted option (hover/keyboard) - changed to a rich, visible teal */
    .select2-container--default .select2-results__option--highlighted[aria-selected]{
      background-color: #0d8b60 !important; /* solid brand, no blur/faint */
      color: #ffffff !important;
    }
    /* Selected option (checked) - deeper, clear green */
    .select2-container--default .select2-results__option[aria-selected="true"]{
      background-color: #b7e0d0 !important; /* soft but solid, no faintness */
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
      padding:0.65rem 0.8rem;
      font-family:'Poppins',sans-serif;
      font-size:0.9rem;
      background:#fafbfa;
      outline:none;
      z-index: 9999;
    }
    .select2-search--dropdown .select2-search__field:focus{
      border-color:var(--brand);
      box-shadow:0 0 0 3px rgba(13,139,96,0.1);
    }

    .hidden-fields{display:none;}

    .submit-button{
      position:relative;display:block;width:100%;padding:1.1rem;margin-top:2.2rem;
      background:linear-gradient(135deg, #0e9b6c, #0a6b4a);
      color:#fff;border:none;border-radius:var(--radius-md);
      font-family:'Poppins',sans-serif;font-size:1.05rem;font-weight:600;letter-spacing:0.02em;
      cursor:pointer;transition:transform .2s ease, box-shadow .2s ease, opacity .2s ease;
      box-shadow:0 14px 30px -12px rgba(10,107,74,0.6);
    }
    .submit-button:hover{transform:translateY(-3px);box-shadow:0 20px 36px -12px rgba(10,107,74,0.7);}
    .submit-button:active{transform:translateY(0) scale(0.99);}
    .submit-button:disabled{cursor:not-allowed;opacity:0.85;transform:none;}
    .submit-button.loading #button-text{visibility:hidden;opacity:0;}
    .submit-button.loading #button-spinner{
      display:block !important;position:absolute;top:50%;left:50%;transform:translate(-50%, -50%);
      width:22px;height:22px;border:3px solid rgba(255,255,255,0.4);border-top-color:#fff;
      border-radius:50%;animation:spin 0.8s linear infinite;
    }
    @keyframes spin{to{transform:translate(-50%, -50%) rotate(360deg);}}

    .result-panel{
      display:none;text-align:center;background:var(--surface);
      border:1px solid var(--border);border-radius:var(--radius-lg);
      padding:3rem 2rem;box-shadow:var(--shadow-lg);
    }
    .result-icon{
      width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;
      margin:0 auto 1.2rem;
    }
    .result-icon svg{width:30px;height:30px;}
    .success-message .result-icon{background:var(--brand-light);color:var(--brand-dark);}
    .error-message-box .result-icon{background:var(--danger-light);color:var(--danger);}
    .result-panel h2{font-size:1.6rem;margin:0 0 0.6rem;color:var(--ink);}
    .result-panel p{margin:0;color:var(--muted);font-size:0.95rem;line-height:1.6;}
    .result-panel .ghost-action{
      margin-top:1.8rem;width:100%;padding:0.95rem;border-radius:var(--radius-md);
      border:1.5px solid var(--border);background:var(--bg);color:var(--ink);
      font-family:'Poppins',sans-serif;font-weight:600;font-size:0.95rem;cursor:pointer;
      transition:border-color .2s ease, background .2s ease, transform .2s;
    }
    .result-panel .ghost-action:hover{border-color:var(--brand);background:var(--brand-light);color:var(--brand-dark);transform:translateY(-2px);}
    .inline-error-banner{
      display:none;align-items:flex-start;gap:0.7rem;
      background:var(--danger-light);color:var(--danger);border-radius:var(--radius-md);
      padding:0.9rem 1.1rem;margin-top:1.4rem;font-size:0.85rem;line-height:1.45;
      border-left:5px solid var(--danger);
    }
    .inline-error-banner svg{width:18px;height:18px;flex-shrink:0;margin-top:1px;}

    @media (max-width:500px){
      .card{padding:2rem 1.5rem;border-radius:22px;}
      .attendance-group{grid-template-columns:1fr 1fr;gap:0.7rem;}
      .total-readout{flex-direction:column;align-items:flex-start;gap:0.3rem;}
      .total-readout .tr-value{align-self:flex-end;}
    }
  </style>
</head>
<body>
<div class="page">
  <div id="form-container">
    <div class="card">
      <div class="card-header">
        <img src="./assets/logo.png" alt="CVSI Logo">
        <h1 class="display">CVSI Data Entry</h1>
        <p>Share your branch service report with clarity. Your insights help us build a connected CVSI community.</p>
        <span class="support-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          Need help? 0244 143 212
        </span>
      </div>

      <form id="service-form" enctype="multipart/form-data" novalidate>
        <div class="section">
          <h2 class="section-title">Service details</h2>
          <div class="field">
            <label for="branch-name" class="field-label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1m-6 4h1m4 0h1"/></svg>
              Branch
            </label>
            <select id="branch-name" name="branch_name" class="w-full" required>
              <option value="">Search or select branch...</option>
              <option>Betphillah Branch</option><option>East Airport Branch</option><option>Kasoa Chris Temple Branch</option><option>Kasoa Kumasa Branch</option><option>Santa Maria Branch</option><option>Ofankor Branch</option><option>Gbawe Branch</option><option>Ashoungman Estate Branch</option><option>Birekuso Branch</option><option>ACP Branch</option><option>Kwabenya Branch</option><option>Onyadzi Otew Branch</option><option>Budumburam Branch</option><option>Chinto Prayer City Complex Branch</option><option>Spintex Branch</option><option>24 Hills Santoe Branch</option><option>New Legon Branch</option><option>Dansoman Branch</option><option>Nungua Branch</option><option>Kumasi Branch</option><option>Techiman Branch</option><option>Tamale Branch</option><option>Sunyani Branch</option><option>Obuasi Branch</option><option>USA Branch</option><option>UK Branch</option><option>Ho Branch</option><option>Koforidua Branch</option>
            </select>
            <div class="error-message" id="branch-name-error">Please select a branch.</div>
          </div>
          <div class="field">
            <label for="date-of-service" class="field-label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              Date of Service
            </label>
            <input type="text" id="date-of-service" name="date_of_service" class="flatpickr-input" required placeholder="Select Date">
            <div class="error-message" id="date-of-service-error">Please select a date.</div>
          </div>
          <div class="field">
            <label for="service-type" class="field-label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.5L18.5 21 12 16.5 5.5 21l2-7.5L2 9h7z"/></svg>
              Type of Service
            </label>
            <select id="service-type" name="service_type" class="w-full" required>
              <option value="">Search or select type...</option>
              <option value="no-service">No Service</option>
              <option value="mid-week">Mid-week Service</option>
              <option value="revival">Revival</option>
              <option value="sunday">Sunday Service</option>
              <option value="tele">Tele Service</option>
              <option value="other">Other</option>
            </select>
            <div class="error-message" id="service-type-error">Please select a service type.</div>
          </div>
        </div>

        <div id="service-details" class="section">
          <h2 class="section-title">Attendance & offering</h2>
          <div class="field">
            <label class="field-label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              Attendance
            </label>
            <div class="attendance-group">
              <div>
                <span style="display:block;font-size:0.75rem;color:var(--muted-soft);margin-bottom:0.3rem;">Adults (above 12)</span>
                <input type="number" id="adult-attendance" name="adult_attendance" min="0" value="0" required>
                <div class="error-message" id="adult-attendance-error">Enter a valid number.</div>
              </div>
              <div>
                <span style="display:block;font-size:0.75rem;color:var(--muted-soft);margin-bottom:0.3rem;">Children (below 13)</span>
                <input type="number" id="children-attendance" name="children_attendance" min="0" value="0" required>
                <div class="error-message" id="children-attendance-error">Enter a valid number.</div>
              </div>
            </div>
          </div>
          <div class="field">
            <div class="total-readout">
              <div>
                <div class="tr-label">Total attendance</div>
                <div class="tr-sub">Auto sum</div>
              </div>
              <div class="tr-value display" id="total-attendance-display">0</div>
            </div>
            <input type="hidden" id="total-attendance" name="total_attendance">
          </div>
          <div class="field">
            <label for="total-offering" class="field-label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9 9.5c0-1.1 1.3-2 3-2s3 .9 3 2-1.3 1.5-3 2-3 .9-3 2 1.3 2 3 2 3-.9 3-2"/></svg>
              Total Offering
            </label>
            <input type="number" id="total-offering" name="total_offering" min="0" value="0" required>
            <div class="error-message" id="total-offering-error">Enter a valid amount.</div>
          </div>
          <div class="field">
            <label for="service-image" class="field-label">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
              Image of Service
            </label>
            <input type="file" id="service-image" name="service_image" accept="image/*" required>
            <div class="error-message" id="service-image-error">Please upload an image.</div>
          </div>
        </div>

        <div id="reason-section" class="section hidden-fields">
          <h2 class="section-title">Reason for no service</h2>
          <div class="field">
            <textarea id="reason-text" name="reason" placeholder="Provide context..."></textarea>
            <div class="error-message" id="reason-text-error">Please provide a reason.</div>
          </div>
        </div>

        <div class="inline-error-banner" id="inline-error-banner">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16h.01"/></svg>
          <span id="inline-error-text">Please fill out all required fields correctly.</span>
        </div>

        <button type="submit" class="submit-button" id="submit-button">
          <span id="button-text">Submit Data</span>
          <i id="button-spinner" style="display:none;"></i>
        </button>
      </form>
    </div>
  </div>

  <div id="success-message" class="result-panel">
    <div class="result-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
    </div>
    <h2 class="display">Thank you!</h2>
    <p id="success-message-text">Your service report has been submitted successfully.</p>
    <button class="ghost-action" onclick="resetForm()">Submit another report</button>
  </div>

  <div id="error-message-box" class="result-panel">
    <div class="result-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16h.01"/></svg>
    </div>
    <h2 class="display">Submission failed</h2>
    <p id="error-message-text">An error occurred. Please try again.</p>
    <button class="ghost-action" onclick="resetForm()">Back to form</button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/filepond@4.30.4/dist/filepond.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.js"></script>
<script>
    flatpickr("#date-of-service", { dateFormat: "Y-m-d", maxDate: "today", placeholder: "Select Date" });

    // Enhanced Select2 initialization with better search
    $("#branch-name, #service-type").select2({
        width: '100%',
        placeholder: "Search or select...",
        allowClear: true,
        minimumResultsForSearch: 0,
        sorter: data => data.sort((a, b) => a.text.localeCompare(b.text))
    });

    // Improve search field styling and focus
    $(document).on('select2:open', () => {
        document.querySelectorAll('.select2-search__field').forEach(el => {
            el.focus();
            el.style.zIndex = '9999';
        });
    });

    FilePond.registerPlugin(FilePondPluginImagePreview);

    const pond = FilePond.create(document.querySelector('#service-image'), {
        acceptedFileTypes: ['image/*'],
        allowMultiple: false,
        credits: false,
        storeAsFile: true,
        imagePreviewHeight: 180,
        imagePreviewMinHeight: 100,
        imagePreviewMaxHeight: 220,
        stylePanelLayout: 'compact',
        labelIdle: 'Drag & drop your photo or <span class="filepond--label-action">Browse</span>'
    });

    const formContainer = document.getElementById('form-container');
    const successMessage = document.getElementById('success-message');
    const successMessageText = document.getElementById('success-message-text');
    const errorMessageBox = document.getElementById('error-message-box');
    const errorMessageText = document.getElementById('error-message-text');
    const inlineErrorBanner = document.getElementById('inline-error-banner');
    const inlineErrorText = document.getElementById('inline-error-text');
    const serviceForm = document.getElementById('service-form');
    const adultInput = document.getElementById('adult-attendance');
    const childrenInput = document.getElementById('children-attendance');
    const totalAttendanceInput = document.getElementById('total-attendance');
    const totalAttendanceDisplay = document.getElementById('total-attendance-display');
    const serviceTypeSelect = document.getElementById('service-type');
    const serviceDetails = document.getElementById('service-details');
    const reasonSection = document.getElementById('reason-section');
    const reasonTextarea = document.getElementById('reason-text');
    const submitButton = document.getElementById('submit-button');

    function calculateTotalAttendance() {
        const adultCount = parseInt(adultInput.value, 10) || 0;
        const childrenCount = parseInt(childrenInput.value, 10) || 0;
        const total = adultCount + childrenCount;
        totalAttendanceInput.value = total;
        totalAttendanceDisplay.textContent = total.toLocaleString('en-US');
    }

    function toggleFields() {
        if (serviceTypeSelect.value === 'no-service') {
            serviceDetails.classList.add('hidden-fields');
            reasonSection.classList.remove('hidden-fields');
            reasonTextarea.setAttribute('required', 'required');
            document.getElementById('adult-attendance').removeAttribute('required');
            document.getElementById('children-attendance').removeAttribute('required');
            document.getElementById('total-offering').removeAttribute('required');
            document.getElementById('service-image').removeAttribute('required');
        } else {
            serviceDetails.classList.remove('hidden-fields');
            reasonSection.classList.add('hidden-fields');
            reasonTextarea.removeAttribute('required');
            document.getElementById('adult-attendance').setAttribute('required', 'required');
            document.getElementById('children-attendance').setAttribute('required', 'required');
            document.getElementById('total-offering').setAttribute('required', 'required');
            document.getElementById('service-image').setAttribute('required', 'required');
        }
    }

    function validateForm() {
        let isValid = true;
        const fields = [
            { id: 'branch-name', errorId: 'branch-name-error', condition: () => !document.getElementById('branch-name').value, message: 'Please select a branch.' },
            { id: 'date-of-service', errorId: 'date-of-service-error', condition: () => !document.getElementById('date-of-service').value, message: 'Please select a date.' },
            { id: 'service-type', errorId: 'service-type-error', condition: () => !document.getElementById('service-type').value, message: 'Please select a service type.' }
        ];

        if (serviceTypeSelect.value !== 'no-service') {
            fields.push(
                { id: 'adult-attendance', errorId: 'adult-attendance-error', condition: () => isNaN(adultInput.value) || adultInput.value < 0, message: 'Invalid number.' },
                { id: 'children-attendance', errorId: 'children-attendance-error', condition: () => isNaN(childrenInput.value) || childrenInput.value < 0, message: 'Invalid number.' },
                { id: 'total-offering', errorId: 'total-offering-error', condition: () => isNaN(document.getElementById('total-offering').value) || document.getElementById('total-offering').value < 0, message: 'Invalid amount.' },
                { id: 'service-image', errorId: 'service-image-error', condition: () => !pond.getFile(), message: 'Please upload an image.' }
            );
        } else {
            fields.push({ id: 'reason-text', errorId: 'reason-text-error', condition: () => !reasonTextarea.value.trim(), message: 'Please provide a reason.' });
        }

        fields.forEach(field => {
            const element = document.getElementById(field.id);
            const errorElement = document.getElementById(field.errorId);
            if (field.condition()) {
                element.classList.add('error');
                errorElement.textContent = field.message;
                errorElement.style.display = 'block';
                isValid = false;
            } else {
                element.classList.remove('error');
                errorElement.style.display = 'none';
            }
        });
        return isValid;
    }

    function showInlineError(msg) { inlineErrorText.textContent = msg; inlineErrorBanner.style.display = 'flex'; }
    function hideInlineError() { inlineErrorBanner.style.display = 'none'; }
    function showSuccessPanel(msg) { formContainer.classList.add('hidden-fields'); successMessageText.textContent = msg || 'Your service report has been submitted successfully.'; successMessage.style.display = 'block'; errorMessageBox.style.display = 'none'; }
    function showErrorPanel(msg) { formContainer.classList.add('hidden-fields'); errorMessageText.textContent = msg || 'An error occurred. Please try again.'; errorMessageBox.style.display = 'block'; successMessage.style.display = 'none'; }
    function setLoading(loading) { submitButton.classList.toggle('loading', loading); submitButton.disabled = loading; }

    serviceForm.addEventListener('submit', function(event) {
        event.preventDefault();
        hideInlineError();
        if (!validateForm()) { showInlineError('Please fill out all required fields correctly.'); return; }
        setLoading(true);
        const formData = new FormData(serviceForm);
        const file = pond.getFile();
        if (file) formData.append('service_image', file.file);

        $.ajax({
            url: 'submit.php', type: 'POST', data: formData, processData: false, contentType: false, dataType: 'json',
            success: function(response) {
                setLoading(false);
                if (response && response.success) showSuccessPanel(response.message);
                else showErrorPanel((response && response.message) || 'The server rejected this submission. Please try again.');
            },
            error: function() { setLoading(false); showErrorPanel('Failed to connect to the server. Please check your connection and try again.'); }
        });
    });

    function resetForm() {
        serviceForm.reset();
        pond.removeFiles();
        formContainer.classList.remove('hidden-fields');
        successMessage.style.display = 'none';
        errorMessageBox.style.display = 'none';
        hideInlineError();
        toggleFields();
        calculateTotalAttendance();
        $("#branch-name, #service-type").val('').trigger('change.select2');
        document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
        document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');
    }

    adultInput.addEventListener('input', calculateTotalAttendance);
    childrenInput.addEventListener('input', calculateTotalAttendance);
    serviceTypeSelect.addEventListener('change', toggleFields);

    window.addEventListener('DOMContentLoaded', () => { calculateTotalAttendance(); toggleFields(); });
</script>
</body>
</html>