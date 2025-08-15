<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CVSI ACCRA BRANCH DATA </title>
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            background-color: #e2e8f0; /* bg-slate-200 */
            color: #1a202c; /* text-gray-900 */
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 600px;
            background: #fff;
            padding: 3rem;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            border: 1px solid #cbd5e0; /* border-slate-300 */
            text-align: center; /* Center content in the container */
        }
        h1 {
            text-align: center;
            color: #10b981; /* emerald-500 */
            font-size: 2.25rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        p {
            text-align: center;
            margin-bottom: 2rem;
            color: #4a5568; /* text-gray-700 */
        }
        form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600; /* font-semibold */
            color: #2d3748; /* text-gray-800 */
            text-align: left; /* Align labels to the left */
        }
        form input, form select, form textarea {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1.5rem;
            border: 1px solid #a0aec0; /* border-gray-400 */
            border-radius: 0.5rem; /* rounded-lg */
            box-sizing: border-box;
            background-color: #f7fafc; /* bg-gray-100 */
            transition: border-color 0.2s;
        }
        form input:focus, form select:focus, form textarea:focus {
            outline: none;
            border-color: #10b981; /* emerald-500 */
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3); /* ring-emerald-300 */
        }
        form textarea {
            resize: vertical;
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
            background-color: #e2e8f0; /* bg-slate-200 */
            font-weight: bold;
            color: #1a202c; /* text-gray-900 */
            cursor: not-allowed;
        }
        form button, .success-button {
            display: block;
            width: 100%;
            padding: 1rem;
            background-color: #10b981; /* emerald-500 */
            color: white;
            border: none;
            border-radius: 0.5rem; /* rounded-lg */
            cursor: pointer;
            font-size: 1.125rem;
            font-weight: 600; /* font-semibold */
            transition: background-color 0.2s, transform 0.2s;
        }
        form button:hover, .success-button:hover {
            background-color: #059669; /* emerald-600 */
            transform: translateY(-2px);
        }
        form button:active, .success-button:active {
            transform: scale(0.98);
        }
        .small-input {
            max-width: 100px; /* Reduced width for number inputs */
        }
        .hidden-fields {
            display: none;
        }
        .success-message {
            background-color: #d1fae5; /* bg-green-100 */
            color: #065f46; /* text-green-700 */
            padding: 2rem;
            border-radius: 1rem;
            margin-top: 2rem;
        }
        .success-message h2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        .success-message p {
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div id="form-container">
        <h1>CVSI DATA</h1>
        <p>Please enter the details for today's service. 
        For further assistance, you may contact: 0244143212 / 024688278. 
        </p>
        <form id="service-form" onsubmit="handleSubmit(event);">
            
            <!-- Dropdown for Branches -->
            <label for="branch-name">Name of Branch:</label>
            <select id="branch-name" name="branch_name" required>
                <option value="">Select a Branch</option>
                <option value="main">Betphillah Branch</option>
                <option value="east">East Airport Branch</option>
                <option value="west">Kasoa Chris Temple Branch</option>
                <option value="kasoa">Kasoa Kumasa Branch</option>
                <option value="south">Santa Maria Branch</option>
                <option value="south">Ofankor Branch</option>
                <option value="south">Gbawe Branch</option>
                <option value="south">Ashoungman Estate Branch</option>
                <option value="south">Birekuso Branch</option>
                <option value="south">ACP Branch</option>
                <option value="south">Kwabenya Branch</option>
                <option value="south">Onyadzi Otew Branch</option>
                <option value="south">Budumburam Branch</option>
                <option value="south">Chinto Prayer City Complex Branch</option>
                <option value="south">Spintex Branch</option>
                <option value="south">24 Hills Santoe Branch</option>
                <option value="south">New Legon Branch</option>
                <option value="south">Dansoman Branch</option>
                <option value="south">Nungua Branch</option>
                <option value="south">Kumasi Branch</option>
                <option value="south">Techiman Branch</option>
                <option value="south">Tamale Branch</option>
                <option value="south">Sunyani Branch</option>
                <option value="south">Obuasi Branch</option>
                <option value="south">USA Branch</option>
                <option value="south">UK Branch</option>
                <option value="south">Ho Branch</option>
            </select>

            <!-- Date of Service with a Calendar Picker -->
            <label for="date-of-service">Date of Service:</label>
            <input type="date" id="date-of-service" name="date_of_service" required>
            
            <!-- Dropdown for Type of Service -->
            <label for="service-type">Type of Service:</label>
            <select id="service-type" name="service_type" required>
                <option value="">Select Service Type</option>
                <option value="no-service">No Service</option>
                <option value="mid-week">Mid-week Service</option>
                <option value="revival">Revival</option>
                <option value="sunday">Sunday Service</option>
                <option value="tele">Tele Service</option>
                <option value="other">Other</option>
            </select>

            <!-- Fields to be shown/hidden -->
            <div id="service-details">
                <!-- Attendance Fields with Auto-Calculation -->
                <label>Attendance:</label>
                <div class="attendance-group">
                    <div>
                        <label for="adult-attendance">Adults (above 12yrs)</label>
                        <input type="number" id="adult-attendance" name="adult_attendance" min="0" value="0" required class="small-input">
                    </div>
                    <div>
                        <label for="children-attendance">Children (below 13yrs)</label>
                        <input type="number" id="children-attendance" name="children_attendance" min="0" value="0" required class="small-input">
                    </div>
                </div>
                <label for="total-attendance">Total Attendance</label>
                <input type="number" id="total-attendance" name="total_attendance" class="total-field" readonly>
                
                <!-- Total Offering field with guide in brackets -->
                <label for="total-offering">Total Offering (Tithe, Offertory, Special Seed)</label>
                <input type="number" id="total-offering" name="total_offering" min="0" value="0" required>

                <!-- Image Upload Field -->
                <label for="service-image">Image of Service</label>
                <input type="file" id="service-image" name="service_image" accept="image/*" required>
            </div>
            
            <!-- Reason Textarea (visible when no service is selected) -->
            <div id="reason-section" class="hidden-fields">
                <label for="reason-text">Reason for No Service</label>
                <textarea id="reason-text" name="reason" style="width: 100%; height: 100px;"></textarea>
            </div>

            <button type="submit">Submit Data</button>

        </form>
    </div>
    
    <!-- Success Message Section -->
    <div id="success-message" class="hidden-fields">
        <h2 style="color: #065f46;">Thank you!</h2>
        <p>Your service report has been submitted successfully.</p>
        <button onclick="resetForm()" class="success-button">Submit another report</button>
    </div>
</div>

<script>
    // Get the input elements
    const formContainer = document.getElementById('form-container');
    const successMessage = document.getElementById('success-message');
    const serviceForm = document.getElementById('service-form');
    const adultInput = document.getElementById('adult-attendance');
    const childrenInput = document.getElementById('children-attendance');
    const totalAttendanceInput = document.getElementById('total-attendance');
    const serviceTypeSelect = document.getElementById('service-type');
    const serviceDetails = document.getElementById('service-details');
    const reasonSection = document.getElementById('reason-section');
    const reasonTextarea = document.getElementById('reason-text');
    
    // Function to calculate total attendance
    function calculateTotalAttendance() {
        const adultCount = parseInt(adultInput.value, 10) || 0;
        const childrenCount = parseInt(childrenInput.value, 10) || 0;
        totalAttendanceInput.value = adultCount + childrenCount;
    }

    // Function to show/hide fields based on service type
    function toggleFields() {
        if (serviceTypeSelect.value === 'no-service') {
            serviceDetails.classList.add('hidden-fields');
            reasonSection.classList.remove('hidden-fields');
            reasonTextarea.setAttribute('required', 'required');
        } else {
            serviceDetails.classList.remove('hidden-fields');
            reasonSection.classList.add('hidden-fields');
            reasonTextarea.removeAttribute('required');
        }
    }

    // Handle form submission
    function handleSubmit(event) {
        event.preventDefault(); // Prevent the default form submission
        
        // Check if the form is valid
        if (serviceForm.checkValidity()) {
            console.log('Form submitted successfully!');
            // In a real application, you would send data to a server here
            // using fetch() or an AJAX request.

            // Simulate a successful submission by hiding the form and showing the success message
            formContainer.classList.add('hidden-fields');
            successMessage.classList.remove('hidden-fields');
        } else {
            // If the form is not valid, the browser will show validation errors
            console.log('Form is not valid.');
        }
    }

    // Function to reset the form and show it again
    function resetForm() {
        serviceForm.reset();
        formContainer.classList.remove('hidden-fields');
        successMessage.classList.add('hidden-fields');
        toggleFields(); // Re-run toggle to hide/show fields correctly
        calculateTotalAttendance(); // Recalculate total attendance
    }

    // Add event listeners to the input fields to trigger calculations and toggling
    adultInput.addEventListener('input', calculateTotalAttendance);
    childrenInput.addEventListener('input', calculateTotalAttendance);
    serviceTypeSelect.addEventListener('change', toggleFields);

    // Initial calculation and toggle on page load
    window.addEventListener('DOMContentLoaded', () => {
        calculateTotalAttendance();
        toggleFields();
    });
</script>

</body>
</html>
