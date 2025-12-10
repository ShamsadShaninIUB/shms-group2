# Project Blueprint: SHMS - Doctor Portal UI Overhaul

## 1. Overview

This document outlines the plan to redesign the doctor-facing user interface of the SHMS application. The goal is to create a modern, intuitive, and visually appealing experience for doctors, leveraging a glassmorphism design aesthetic. This overhaul will improve usability and provide doctors with a clearer, more efficient way to manage their patients, appointments, and prescriptions.

## 2. Design & Style (Glassmorphism)

*   **Primary Palette:** A clean and professional color scheme centered around blues, greens, and grays.
    *   Primary actions: Blue (`#3B82F6`)
    *   Secondary actions & success states: Green (`#10B981`)
    *   Background: A soft, blurred background image.
    *   Text: Dark grays (`#1F2937`, `#4B5563`) for readability.
*   **Glass Cards:** The core of the design. These cards will have a semi-transparent white background (`rgba(255, 255, 255, 0.5)`), a subtle backdrop blur, and a faint white border. A `glow-on-hover` effect will be added for interactivity.
*   **Typography:** A modern, sans-serif font (e.g., Inter, Poppins) will be used for clarity and a clean look.
*   **Iconography:** Font Awesome icons will be used to enhance navigation and draw attention to key actions.
*   **Interactivity:** Buttons and other interactive elements will have a subtle glow and scaling effect on hover to provide satisfying feedback.

## 3. Implemented Features & Pages

### 3.1. Main Layout (`layouts/app.blade.php`)

*   **Navigation:** A fixed sidebar with glassmorphism styling, providing links to the Dashboard, Appointments, Prescriptions, and Patients.
*   **Content Area:** The main content area will feature the blurred background and will host the various pages.

### 3.2. Doctor Dashboard (`doctor/dashboard.blade.php`)

*   **Welcome Message:** A personalized greeting to the doctor.
*   **Quick Stats:** Glass cards displaying key metrics:
    *   Scheduled Appointments
    *   Completed Appointments
    *   Cancelled Appointments
*   **My Patients List:** A table listing the doctor's patients. Each patient entry links to their detailed history page.
*   **Upcoming Appointments:** A sidebar list of the next few scheduled appointments.

### 3.3. Appointments Page (`doctor/appointments.blade.php`)

*   **Header:** A clear title and a button to create a new appointment.
*   **Appointments Table:** A paginated table listing all appointments with columns for:
    *   Patient Name (links to patient history)
    *   Date & Time
    *   Purpose
    *   Status (with colored badges)
    *   Action (View History button)

### 3.4. Prescriptions Page (`doctor/prescriptions.blade.php`)

*   **Header:** A clear title and a button to create a new prescription.
*   **Prescriptions Table:** A paginated table of all issued prescriptions with columns for:
    *   Patient Name
    *   Medication
    *   Dosage
    *   Date Issued

### 3.5. Patient History Page (`doctor/patient-history.blade.php`)

*   **Patient Info Card:** A prominent glass card at the top displaying the patient's key information (Name, ID, Age, Gender, Contact).
*   **Tabbed Interface:** A clean, tabbed navigation for switching between:
    *   **Medical Records:** A list of past diagnoses and treatments.
    *   **Prescriptions:** All prescriptions issued to the patient.
    *   **Appointments:** A history of all appointments.

### 3.6. Create/Edit Forms

*   `appointments/create.blade.php`
*   `prescriptions/create.blade.php`

All forms will be restyled to match the glassmorphism theme, using updated input fields, buttons, and layout within a glass card.

## 4. Current Task: Finalizing the UI Overhaul

**Objective:** Complete the UI overhaul, ensure all backend connections are functioning correctly after the refactor, and finalize the project documentation.

**Plan:**

1.  **DONE** Update `DoctorController.php` to pass the correct patient data to the `doctor.dashboard` view.
2.  **DONE** Update the `doctor.dashboard` view to display the list of patients with links to their history.
3.  **DONE** Relocate the `patientHistory` logic from `DoctorController` to `PatientController` for better code organization.
4.  **DONE** Update `routes/web.php` to reflect the controller changes for the patient history route.
5.  **DONE** Update the `doctor/appointments.blade.php` view to include a direct link to the patient history page from the appointments list.
6.  **DONE** Create the final `blueprint.md` file to document the completed project.
