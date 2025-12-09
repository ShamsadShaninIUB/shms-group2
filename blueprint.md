# Smart Healthcare Management System (SHMS) - Blueprint

## 1. Overview

The Smart Healthcare Management System (SHMS) is a full-stack web application designed to streamline healthcare operations. It provides a centralized platform for patients, doctors, lab technicians, pharmacists, receptionists, and administrators to manage appointments, medical records, billing, and more. The system aims to improve efficiency, reduce administrative overhead, and enhance the patient experience.

## 2. Project Outline

This document outlines the features and design implemented in the SHMS application.

### 2.1. Core Architecture
*   **Framework:** Laravel
*   **Database:** SQLite
*   **Frontend:** Blade with Tailwind CSS
*   **Authentication:** Laravel's built-in authentication with role-based access control (RBAC).

### 2.2. Database Schema
*   **users:** `id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`
*   **tbldoctor:** `cDoctorID`, `cName`, `cSpecialization`, `cEmail`, `cContactNumber`, `cAvailability`, `created_at`, `updated_at`
*   **tblpatient:** `cPatientID`, `cUserID`, `cName`, `dDOB`, `cGender`, `cEmail`, `cAddress`, `cPhone`, `created_at`, `updated_at`
*   **tbllabtechnician:** `cLabTechnicianID`, `cName`, `cEmail`, `cContactNumber`, `created_at`, `updated_at`
*   **tblinsuredpatient:** `cInsuranceID`, `cPatientID`, `cInsuranceCompany`, `cPolicyNumber`, `created_at`, `updated_at`
*   **tblnoninsuredpatient:** `cPatientID`, `cPaymentMethod`, `created_at`, `updated_at`
*   **tblappointment:** `cAppointmentID`, `cPatientID`, `cDoctorID`, `dAppointmentDateTime`, `cPurpose`, `cStatus`, `created_at`, `updated_at`
*   **tblprescription:** `cPrescriptionID`, `cPatientID`, `cDoctorID`, `cMedication`, `cDosage`, `cInstructions`, `dPrescriptionDate`, `created_at`, `updated_at`
*   **tblmedicalrecord:** `cMedicalRecordID`, `cPatientID`, `dRecordDate`, `cDiagnosis`, `cTreatment`, `created_at`, `updated_at`
*   **tbllabtest:** `cLabTestID`, `cPatientID`, `cLabTechnicianID`, `cTestName`, `cResult`, `dTestDate`, `cStatus`, `created_at`, `updated_at`
*   **tblbilling:** `cBillingID`, `cPatientID`, `fAmount`, `dBillingDate`, `cStatus`, `created_at`, `updated_at`
*   **tblsymptominput:** `cSymptomID`, `cPatientID`, `cSymptoms`, `created_at`, `updated_at`
*   **tblsymptomresponse:** `cResponseID`, `cSymptomID`, `cResponse`, `created_at`, `updated_at`

### 2.3. Implemented Features

#### 2.3.1. User Authentication
*   **Roles:** `admin`, `doctor`, `patient`, `lab`, `pharmacy`, `reception`.
*   **Registration:** Public registration form for new patients. Upon registration, a `user` and a corresponding `patient` record are created automatically.
*   **Login:** A single login form for all user roles. Users are redirected to their respective dashboards based on their role after successful authentication.
*   **Logout:** Secure logout functionality.

#### 2.3.2. Patient Module
*   **Dashboard:** A dedicated dashboard for patients.
*   **Appointment Booking:**
    *   Patients can view a list of available doctors.
    *   Patients can book an appointment by selecting a doctor, date, and time, and providing their symptoms.
    *   Upon successful booking, the patient is redirected to their dashboard with a success message.
*   **Medical History:** (Stubbed) Patients have a link to view their medical history.
*   **Prescriptions:** (Stubbed) Patients have a link to view their prescriptions.
*   **Billing:** Patients can view and pay their bills.
*   **Symptom Checker:** A simple, keyword-based AI symptom checker that provides a mock diagnosis.

#### 2.3.3. Doctor Module
*   **Dashboard:** A dashboard for doctors, showing a summary of their appointments.
*   **Appointments:** A list of all appointments assigned to the doctor.
*   **Prescriptions:** A list of all prescriptions created by the doctor.

#### 2.3.4. Reception Module
*   **Dashboard:** A dashboard displaying today's appointments.
*   **Check-in:** Receptionists can check in patients for their appointments.
*   **Appointments:** A paginated list of all appointments.
*   **Patients:** A paginated list of all patients.

#### 2.3.5. Lab Module
*   **Dashboard:** A dashboard for lab technicians, showing pending, in-progress, and completed tests.
*   **Tests:** A list of all tests assigned to the lab technician.

#### 2.3.6. Pharmacy Module
*   **Dashboard:** A dashboard for pharmacists, showing active prescriptions.
*   **Prescriptions:** A list of all prescriptions.

### 2.4. Design & UI
*   **Layout:** A clean and modern layout using Tailwind CSS.
*   **Branding:** A consistent color scheme and branding across the application. The primary color is a shade of blue, with a professional and trustworthy feel.
*   **Forms:** User-friendly and accessible forms with clear validation messages.
*   **Navigation:** Role-based navigation menus that are now fully functional for all user roles.

## 3. Current Plan: Feature Implementation & Bug Fixes

### 3.18. Feature: Lab Test Creation (Completed)
I have implemented the functionality for lab technicians to create new lab tests.

#### 3.18.1. Objectives
*   Allow lab technicians to create new lab tests from their dashboard.
*   Ensure that new lab tests are correctly associated with a patient.

#### 3.18.2. Actionable Steps & Status (Completed)
1.  **Update `routes/web.php`:** Added new routes for `lab.tests.create` and `lab.tests.store` to handle the creation of lab tests (Completed).
2.  **Update `LabTechnicianController.php`:**
    *   Implemented the `createTest` method to display the lab test creation form, including a list of patients (Completed).
    *   Implemented the `storeTest` method to validate and save the new lab test (Completed).
3.  **Create `resources/views/lab/tests/create.blade.php`:** Created a new Blade view for the lab test creation form (Completed).
4.  **Update `resources/views/lab/dashboard.blade.php`:** Added a "Create Test" button to the lab technician's dashboard (Completed).

### 3.19. Bug Fix: `QueryException` on Lab Test Creation (Completed)
I have resolved the `QueryException` that occurred when creating a new lab test.

#### 3.19.1. Objectives
*   Correct the database schema to include the necessary columns for creating a lab test.
*   Ensure the `LabTest` model is correctly configured.

#### 3.19.2. Actionable Steps & Status (Completed)
1.  **Update `database/migrations/2024_01_01_000009_create_lab_tests_table.php`:**
    *   Added the `cLabTechnicianID` column with a foreign key constraint to `tbllabtechnician` (Completed).
    *   Added a `cStatus` column to track the status of the lab test (Completed).
    *   Made the `cResult` column nullable (Completed).
2.  **Run `php artisan migrate:refresh --seed`:** Refreshed the database to apply the new schema and re-seed the data (Completed).
3.  **Update `app/Models/LabTest.php`:**
    *   Updated the `$fillable` property to include the new columns (`cLabTechnicianID`, `cTestName`, `cStatus`) (Completed).
    *   Enabled timestamps (Completed).
    *   Corrected the `labTechnician` relationship (Completed).
