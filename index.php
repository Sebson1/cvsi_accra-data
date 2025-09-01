<?php include('./config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CVSI Data Entry</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/filepond@4.30.4/dist/filepond.min.css" rel="stylesheet">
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
            max-width: 32rem;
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
        .select2-container .select2-selection--single {
            height: 2.75rem;
            display: flex;
            align-items: center;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.5rem;
            background-color: #f9fafb;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.5rem;
            color: #1f2937;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 2.75rem;
        }
        .flatpickr-input {
            background-color: #f9fafb;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.75rem;
            width: 100%;
        }
        .filepond--root {
            margin-bottom: 1.5rem;
        }
        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }
        .error {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.3);
        }
        .success-message, .error-message-box {
            background-color: #d1fae5;
            color: #065f46;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-top: 1rem;
            display: none;
            text-align: center;
        }
        .error-message-box {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .attendance-group {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .attendance-group > div {
            flex: 1;
        }
        .total-field {
            background-color: #e2e8f0;
            font-weight: bold;
            color: #1a202c;
            cursor: not-allowed;
        }
        .small-input {
            max-width: 100px;
        }
        .hidden-fields {
            display: none;
        }
        .submit-button {
            position: relative;
            display: block;
            width: 100%;
            padding: 0.75rem;
            background-color: #10b981;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1.125rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.2s;
            margin-top: 1rem;
        }
        .submit-button:hover {
            background-color: #059669;
            transform: translateY(-2px);
        }
        .submit-button:active {
            transform: scale(0.98);
        }

        .submit-button.loading #button-text {
            visibility: hidden;
            opacity: 0;
        }

        .submit-button.loading #button-spinner {
            display: block !important;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div id="form-container">
        <img src="./assets/logo.png" alt="CVSI Logo" class="logo" style="width:90px; height:auto;">
        <h1 class="text-3xl font-bold text-center text-emerald-600 mb-4">CVSI Data Entry</h1>
        <p class="text-center text-gray-600 mb-6">Please enter the details for today's service. For assistance, contact: 0244143212 / 024688278.</p>
        <form id="service-form" enctype="multipart/form-data" novalidate>
            <div class="mb-4">
                <label for="branch-name" class="block text-gray-800 font-semibold mb-2">Name of Branch:</label>
                <select id="branch-name" name="branch_name" class="w-full" required>
                    <option value="">Select a Branch</option>
                    <option value="Betphillah Branch">Betphillah Branch</option>
                    <option value="East Airport Branch">East Airport Branch</option>
                    <option value="Kasoa Chris Temple Branch">Kasoa Chris Temple Branch</option>
                    <option value="Kasoa Kumasa Branch">Kasoa Kumasa Branch</option>
                    <option value="Santa Maria Branch">Santa Maria Branch</option>
                    <option value="Ofankor Branch">Ofankor Branch</option>
                    <option value="Gbawe Branch">Gbawe Branch</option>
                    <option value="Ashoungman Estate Branch">Ashoungman Estate Branch</option>
                    <option value="Birekuso Branch">Birekuso Branch</option>
                    <option value="ACP Branch">ACP Branch</option>
                    <option value="Kwabenya Branch">Kwabenya Branch</option>
                    <option value="Onyadzi Otew Branch">Onyadzi Otew Branch</option>
                    <option value="Budumburam Branch">Budumburam Branch</option>
                    <option value="Chinto Prayer City Complex Branch">Chinto Prayer City Complex Branch</option>
                    <option value="Spintex Branch">Spintex Branch</option>
                    <option value="24 Hills Santoe Branch">24 Hills Santoe Branch</option>
                    <option value="New Legon Branch">New Legon Branch</option>
                    <option value="Dansoman Branch">Dansoman Branch</option>
                    <option value="Nungua Branch">Nungua Branch</option>
                    <option value="Kumasi Branch">Kumasi Branch</option>
                    <option value="Techiman Branch">Techiman Branch</option>
                    <option value="Tamale Branch">Tamale Branch</option>
                    <option value="Sunyani Branch">Sunyani Branch</option>
                    <option value="Obuasi Branch">Obuasi Branch</option>
                    <option value="USA Branch">USA Branch</option>
                    <option value="UK Branch">UK Branch</option>
                    <option value="Ho Branch">Ho Branch</option>
                    <option value="Koforidua Branch">Koforidua Branch</option>
                </select>
                <div class="error-message" id="branch-name-error">Please select a branch.</div>
            </div>

            <div class="mb-4">
                <label for="date-of-service" class="block text-gray-800 font-semibold mb-2">Date of Service:</label>
                <input type="text" id="date-of-service" name="date_of_service" class="flatpickr-input" required placeholder="Select Date">
                <div class="error-message" id="date-of-service-error">Please select a date.</div>
            </div>

            <div class="mb-4">
                <label for="service-type" class="block text-gray-800 font-semibold mb-2">Type of Service:</label>
                <select id="service-type" name="service_type" class="w-full" required>
                    <option value="">Select Service Type</option>
                    <option value="no-service">No Service</option>
                    <option value="mid-week">Mid-week Service</option>
                    <option value="revival">Revival</option>
                    <option value="sunday">Sunday Service</option>
                    <option value="tele">Tele Service</option>
                    <option value="other">Other</option>
                </select>
                <div class="error-message" id="service-type-error">Please select a service type.</div>
            </div>

            <div id="service-details">
                <div class="mb-4">
                    <label class="block text-gray-800 font-semibold mb-2">Attendance:</label>
                    <div class="attendance-group">
                        <div>
                            <label for="adult-attendance" class="block text-gray-800 font-semibold mb-1">Adults (above 12yrs)</label>
                            <input type="number" id="adult-attendance" name="adult_attendance" min="0" value="0" class="small-input w-full p-3 border rounded-lg bg-gray-50" required>
                            <div class="error-message" id="adult-attendance-error">Please enter a valid number for adult attendance.</div>
                        </div>
                        <div>
                            <label for="children-attendance" class="block text-gray-800 font-semibold mb-1">Children (below 13yrs)</label>
                            <input type="number" id="children-attendance" name="children_attendance" min="0" value="0" class="small-input w-full p-3 border rounded-lg bg-gray-50" required>
                            <div class="error-message" id="children-attendance-error">Please enter a valid number for children attendance.</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="total-attendance" class="block text-gray-800 font-semibold mb-2">Total Attendance</label>
                    <input type="number" id="total-attendance" name="total_attendance" class="total-field w-full p-3 border rounded-lg" readonly>
                </div>

                <div class="mb-4">
                    <label for="total-offering" class="block text-gray-800 font-semibold mb-2">Total Offering (Tithe, Offertory, Special Seed)</label>
                    <input type="number" id="total-offering" name="total_offering" min="0" value="0" class="w-full p-3 border rounded-lg bg-gray-50" required>
                    <div class="error-message" id="total-offering-error">Please enter a valid amount for total offering.</div>
                </div>

                <div class="mb-4">
                    <label for="service-image" class="block text-gray-800 font-semibold mb-2">Image of Service</label>
                    <input type="file" id="service-image" name="service_image" accept="image/*" required>
                    <div class="error-message" id="service-image-error">Please upload an image.</div>
                </div>
            </div>

            <div id="reason-section" class="hidden-fields mb-4">
                <label for="reason-text" class="block text-gray-800 font-semibold mb-2">Reason for No Service</label>
                <textarea id="reason-text" name="reason" class="w-full p-3 border rounded-lg bg-gray-50" style="height: 100px;"></textarea>
                <div class="error-message" id="reason-text-error">Please provide a reason for no service.</div>
            </div>

            <button type="submit" class="submit-button" id="submit-button">
                <span id="button-text">Submit Data</span>
                <i id="button-spinner" style="display: none;"></i>
            </button>
        </form>
        <div id="success-message" class="success-message">
            <h2 class="text-xl font-bold text-green-700">Thank you!</h2>
            <p>Your service report has been submitted successfully.</p>
            <button onclick="resetForm()" class="mt-4 w-full p-3 bg-emerald-500 text-white rounded-lg font-semibold hover:bg-emerald-600 transform hover:-translate-y-1 active:scale-95 transition">Submit another report</button>
        </div>
        <div id="error-message-box" class="error-message-box">
            <h2 class="text-xl font-bold text-red-800">Submission Failed</h2>
            <p id="error-message-text">An error occurred. Please try again.</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/filepond@4.30.4/dist/filepond.min.js"></script>
<script>
    // Initialize Flatpickr
    flatpickr("#date-of-service", {
        dateFormat: "Y-m-d",
        maxDate: "today",
        placeholder: "Select Date"
    });

    // Initialize Select2
    $("#branch-name, #service-type").select2({
        width: '100%',
        placeholder: "Select an option",
        allowClear: true
    });

    // Initialize FilePond
    const pond = FilePond.create(document.querySelector('#service-image'), {
        acceptedFileTypes: ['image/*'],
        allowMultiple: false,
        credits: false,
        storeAsFile: true
    });

    // Get form elements
    const formContainer = document.getElementById('form-container');
    const successMessage = document.getElementById('success-message');
    const errorMessageBox = document.getElementById('error-message-box');
    const errorMessageText = document.getElementById('error-message-text');
    const serviceForm = document.getElementById('service-form');
    const adultInput = document.getElementById('adult-attendance');
    const childrenInput = document.getElementById('children-attendance');
    const totalAttendanceInput = document.getElementById('total-attendance');
    const serviceTypeSelect = document.getElementById('service-type');
    const serviceDetails = document.getElementById('service-details');
    const reasonSection = document.getElementById('reason-section');
    const reasonTextarea = document.getElementById('reason-text');

    // Get the submit button and its content
    const submitButton = document.querySelector('.submit-button');

    // Calculate total attendance
    function calculateTotalAttendance() {
        const adultCount = parseInt(adultInput.value, 10) || 0;
        const childrenCount = parseInt(childrenInput.value, 10) || 0;
        totalAttendanceInput.value = adultCount + childrenCount;
    }

    // Toggle fields based on service type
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

    // Validate form inputs
    function validateForm() {
        let isValid = true;
        const fields = [
            { id: 'branch-name', errorId: 'branch-name-error', condition: () => !document.getElementById('branch-name').value, message: 'Please select a branch.' },
            { id: 'date-of-service', errorId: 'date-of-service-error', condition: () => !document.getElementById('date-of-service').value, message: 'Please select a date.' },
            { id: 'service-type', errorId: 'service-type-error', condition: () => !document.getElementById('service-type').value, message: 'Please select a service type.' }
        ];

        if (serviceTypeSelect.value !== 'no-service') {
            fields.push(
                { id: 'adult-attendance', errorId: 'adult-attendance-error', condition: () => isNaN(adultInput.value) || adultInput.value < 0, message: 'Please enter a valid number for adult attendance.' },
                { id: 'children-attendance', errorId: 'children-attendance-error', condition: () => isNaN(childrenInput.value) || childrenInput.value < 0, message: 'Please enter a valid number for children attendance.' },
                { id: 'total-offering', errorId: 'total-offering-error', condition: () => isNaN(document.getElementById('total-offering').value) || document.getElementById('total-offering').value < 0, message: 'Please enter a valid amount for total offering.' },
                { id: 'service-image', errorId: 'service-image-error', condition: () => !pond.getFile(), message: 'Please upload an image.' }
            );
        } else {
            fields.push(
                { id: 'reason-text', errorId: 'reason-text-error', condition: () => !reasonTextarea.value.trim(), message: 'Please provide a reason for no service.' }
            );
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

    // Handle form submission with AJAX
    serviceForm.addEventListener('submit', function(event) {
        event.preventDefault();

        if (!validateForm()) {
            errorMessageText.textContent = 'Please fill out all required fields correctly.';
            errorMessageBox.style.display = 'block';
            successMessage.style.display = 'none';
            return;
        }

        // Update button text and disable it
        submitButton.innerHTML = 'Please wait...';
        submitButton.disabled = true;

        const formData = new FormData(serviceForm);
        const file = pond.getFile();
        if (file) {
            formData.append('service_image', file.file);
        }

        $.ajax({
            url: 'submit.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log('Raw response:', response);
                // Re-enable button and reset text
                submitButton.innerHTML = 'Submit Data';
                submitButton.disabled = false;
                
                try {
                    alert(response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } catch (e) {
                    console.error('JSON parse error:', e, 'Response:', response);
                    errorMessageText.textContent = 'Invalid server response. Please try again.';
                    errorMessageBox.style.display = 'block';
                    successMessage.style.display = 'none';
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', status, error);
                // Re-enable button and reset text
                submitButton.innerHTML = 'Submit Data';
                submitButton.disabled = false;

                errorMessageText.textContent = 'Failed to connect to the server. Please check your connection and try again.';
                errorMessageBox.style.display = 'block';
                successMessage.style.display = 'none';
            }
        });
    });

    // Reset form
    function resetForm() {
        serviceForm.reset();
        pond.removeFiles();
        formContainer.classList.remove('hidden-fields');
        successMessage.style.display = 'none';
        errorMessageBox.style.display = 'none';
        toggleFields();
        calculateTotalAttendance();
        $("#branch-name, #service-type").trigger('change.select2');
    }

    // Event listeners
    adultInput.addEventListener('input', calculateTotalAttendance);
    childrenInput.addEventListener('input', calculateTotalAttendance);
    serviceTypeSelect.addEventListener('change', toggleFields);

    window.addEventListener('DOMContentLoaded', () => {
        calculateTotalAttendance();
        toggleFields();
    });
</script>
</body>
</html>