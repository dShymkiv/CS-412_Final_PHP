import dao.*;
import entity.*;
import utils.ValidationUtils;
import java.sql.*;
import java.time.LocalDateTime;
import java.util.List;
import java.util.Map;
import java.util.Scanner;
import java.math.BigDecimal;

// Add Role enum
enum Role {
    ADMIN, OFFICE_MANAGER, THERAPIST
}

// Update AuthManager to use hardcoded passwords
class AuthManager {
    public static boolean checkPermission(Role role, String action) {
        switch (action) {
            case "edit_appointment":
                return role == Role.ADMIN || role == Role.OFFICE_MANAGER;
            case "add_patient":
                return role == Role.ADMIN || role == Role.OFFICE_MANAGER;
            case "add_treatment":
                return role == Role.THERAPIST;
            default:
                return false;
        }
    }
    public static boolean checkPassword(Role role, String password) {
        switch (role) {
            case ADMIN:
                return "@dmin".equals(password);
            case OFFICE_MANAGER:
                return "23456q".equals(password);
            case THERAPIST:
                return "the4pist".equals(password);
            default:
                return false;
        }
    }
}

public class Main {
    private static Scanner scanner = new Scanner(System.in);
    private static DatabaseConnection db;
    private static PatientDAO patientDAO;
    private static UserDAO userDAO;
    private static AppointmentDAO appointmentDAO;
    private static PaymentDAO paymentDAO;
    private static TreatmentRecordDAO treatmentRecordDAO;
    private static Role currentRole = Role.OFFICE_MANAGER;
    private static boolean isAuthenticated = false;
    
    public static void main(String[] args) {
        login();
        try {
            db = new DatabaseConnection();
            patientDAO = new PatientDAO(db);
            userDAO = new UserDAO(db);
            appointmentDAO = new AppointmentDAO(db);
            paymentDAO = new PaymentDAO(db);
            treatmentRecordDAO = new TreatmentRecordDAO(db);
            
            mainLoop();
            
        } catch (SQLException e) {
            System.out.println("Database error: " + e.getMessage());
        } finally {
            if (db != null) {
                try {
                    db.close();
                } catch (SQLException e) {
                    System.out.println("Error closing database connection: " + e.getMessage());
                }
            }
        }
    }
    
    private static void mainLoop() throws SQLException {
        while (true) {
            System.out.println("\n=== Main Menu ===");
            System.out.println("1. Patient Management");
            System.out.println("2. Appointment Management");
            System.out.println("3. Payment Management");
            System.out.println("4. Treatment Record Management");
            System.out.println("0. Exit");
            System.out.print("Select an option: ");
            
            int choice = scanner.nextInt();
            scanner.nextLine();
            
            switch (choice) {
                case 1:
                    managePatients();
                    break;
                case 2:
                    manageAppointments();
                    break;
                case 3:
                    managePayments();
                    break;
                case 4:
                    manageTreatmentRecords();
                    break;
                case 0:
                    System.out.println("Thank you for using the application!");
                    return;
                default:
                    System.out.println("Invalid choice!");
            }
        }
    }

    private static void managePayments() throws SQLException {
        while (true) {
            System.out.println("\n=== Payment Management ===");
            System.out.println("1. Show All Payments");
            System.out.println("2. Show Payments by Status");
            System.out.println("3. Show Monthly Revenue");
            System.out.println("4. Add New Payment");
            System.out.println("5. Update Payment Status");
            System.out.println("6. Show Total Revenue");
            System.out.println("0. Return to Main Menu");
            System.out.print("Select an option: ");
            
            int choice = scanner.nextInt();
            scanner.nextLine();
            
            switch (choice) {
                case 1:
                    showAllPayments();
                    break;
                case 2:
                    showPaymentsByStatus();
                    break;
                case 3:
                    showMonthlyRevenue();
                    break;
                case 4:
                    addNewPayment();
                    break;
                case 5:
                    updatePaymentStatus();
                    break;
                case 6:
                    showTotalRevenue();
                    break;
                case 0:
                    return;
                default:
                    System.out.println("Invalid choice!");
            }
        }
    }

    private static void showPaymentsByStatus() throws SQLException {
        System.out.print("Enter payment status (PAID/PENDING/FAILED/REFUNDED): ");
        String statusStr = scanner.nextLine().toUpperCase();
        Payment.PaymentStatus status = Payment.PaymentStatus.valueOf(statusStr);
        
        List<Payment> payments = paymentDAO.getPaymentsByStatus(status);
        if (payments.isEmpty()) {
            System.out.println("No payments found with this status.");
            return;
        }
        
        System.out.println("\nPayments with status " + status + ":");
        for (Payment payment : payments) {
            System.out.println(payment);
        }
    }

    private static void managePatients() throws SQLException {
        while (true) {
            System.out.println("\n=== Patient Management ===");
            System.out.println("1. Show All Patients");
            System.out.println("2. Find Patient by ID");
            System.out.println("3. Add New Patient");
            System.out.println("4. Update Patient");
            System.out.println("5. Delete Patient");
            System.out.println("0. Return to Main Menu");
            System.out.print("Select an option: ");
            
            int choice = scanner.nextInt();
            scanner.nextLine();
            
            switch (choice) {
                case 1:
                    showAllPatients();
                    break;
                case 2:
                    findPatientById();
                    break;
                case 3:
                    addNewPatient();
                    break;
                case 4:
                    updatePatient();
                    break;
                case 5:
                    deletePatient();
                    break;
                case 0:
                    return;
                default:
                    System.out.println("Invalid choice!");
            }
        }
    }

    private static void showAllPatients() throws SQLException {
        List<Patient> patients = patientDAO.getAll();
        if (patients.isEmpty()) {
            System.out.println("No patients found.");
            return;
        }
        System.out.println("\nList of patients:");
        for (Patient patient : patients) {
            System.out.println(patient);
        }
    }
    
    private static void findPatientById() throws SQLException {
        System.out.print("Enter patient ID: ");
        int id = scanner.nextInt();
        scanner.nextLine();
        
        Patient patient = patientDAO.getById(id);
        if (patient == null) {
            System.out.println("Patient with this ID not found.");
            return;
        }
        System.out.println("\nFound patient:");
        System.out.println(patient);
    }
    
    private static String getValidInput(String prompt, String errorMessage, java.util.function.Function<String, Boolean> validator) {
        String input;
        do {
            System.out.print(prompt);
            input = scanner.nextLine();
            if (!validator.apply(input)) {
                System.out.println(errorMessage);
            }
        } while (!validator.apply(input));
        return input;
    }

    private static void addNewPatient() throws SQLException {
        if (!AuthManager.checkPermission(currentRole, "add_patient")) {
            System.err.println("Not enough permissions to add a new patient.");
            return;
        }
        System.out.println("\nEnter data for new patient:");
        String name = getValidInput("Name: ", "Name must be at least 2 characters long", ValidationUtils::isValidName);
        String insuranceNumber = getValidInput("Insurance Number: ", "Insurance number must be at least 5 characters long", ValidationUtils::isValidInsuranceNumber);
        String phone = getValidInput("Phone: ", "Invalid phone number format", ValidationUtils::isValidPhone);
        String email = getValidInput("Email: ", "Invalid email format", ValidationUtils::isValidEmail);
        
        Patient patient = new Patient(0, name, insuranceNumber, phone, email);
        patientDAO.insert(patient);
        System.out.println("Patient added successfully.");
    }
    
    private static void updatePatient() throws SQLException {
        String idStr = getValidInput("Enter patient ID for update: ", "Invalid ID format", ValidationUtils::isValidId);
        int id = Integer.parseInt(idStr);
        
        Patient patient = patientDAO.getById(id);
        if (patient == null) {
            System.out.println("Patient with this ID not found.");
            return;
        }
        
        System.out.println("\nCurrent patient data:");
        System.out.println(patient);
        
        System.out.println("\nSelect attributes to update (enter numbers separated by spaces):");
        System.out.println("1. Name");
        System.out.println("2. Insurance Number");
        System.out.println("3. Phone");
        System.out.println("4. Email");
        System.out.println("0. Save changes");
        
        String name = patient.getName();
        String insuranceNumber = patient.getInsuranceNumber();
        String phone = patient.getPhone();
        String email = patient.getEmail();
        
        while (true) {
            System.out.print("\nEnter your choice: ");
            String choice = scanner.nextLine();
            
            if (choice.equals("0")) {
                break;
            }
            
            String[] choices = choice.split("\\s+");
            for (String c : choices) {
                switch (c) {
                    case "1":
                        name = getValidInput("New name: ", "Name must be at least 2 characters long", ValidationUtils::isValidName);
                        break;
                    case "2":
                        insuranceNumber = getValidInput("New insurance number: ", "Insurance number must be at least 5 characters long", ValidationUtils::isValidInsuranceNumber);
                        break;
                    case "3":
                        phone = getValidInput("New phone: ", "Invalid phone number format", ValidationUtils::isValidPhone);
                        break;
                    case "4":
                        email = getValidInput("New email: ", "Invalid email format", ValidationUtils::isValidEmail);
                        break;
                    default:
                        System.out.println("Invalid choice: " + c);
                }
            }
        }
        
        patient = new Patient(id, name, insuranceNumber, phone, email);
        patientDAO.update(patient);
        System.out.println("Patient data updated successfully.");
    }
    
    private static void deletePatient() throws SQLException {
        System.out.print("Enter patient ID for deletion: ");
        int id = scanner.nextInt();
        scanner.nextLine();
        
        System.out.print("Are you sure you want to delete this patient? (y/n): ");
        String confirm = scanner.nextLine().toLowerCase();
        if (!confirm.equals("y")) {
            System.out.println("Deletion cancelled.");
            return;
        }
        
        patientDAO.delete(id);
        System.out.println("Patient deleted successfully.");
    }

    private static void manageAppointments() throws SQLException {
        while (true) {
            System.out.println("\n=== Appointment Management ===");
            System.out.println("1. Show All Appointments");
            System.out.println("2. Show Upcoming Appointments");
            System.out.println("3. Add New Appointment");
            System.out.println("4. Update Appointment");
            System.out.println("5. Delete Appointment");
            System.out.println("0. Return to Main Menu");
            System.out.print("Select an option: ");
            
            int choice = scanner.nextInt();
            scanner.nextLine();
            
            switch (choice) {
                case 1:
                    showAllAppointments();
                    break;
                case 2:
                    showUpcomingAppointments();
                    break;
                case 3:
                    addNewAppointment();
                    break;
                case 4:
                    updateAppointment();
                    break;
                case 5:
                    deleteAppointment();
                    break;
                case 0:
                    return;
                default:
                    System.out.println("Invalid choice!");
            }
        }
    }
    
    private static void manageTreatmentRecords() throws SQLException {
        while (true) {
            System.out.println("\n=== Treatment Record Management ===");
            System.out.println("1. Show All Records");
            System.out.println("2. Show Records by Therapist");
            System.out.println("3. Show Records by Appointment");
            System.out.println("4. Add New Record");
            System.out.println("5. Update Record");
            System.out.println("0. Return to Main Menu");
            System.out.print("Select an option: ");
            
            int choice = scanner.nextInt();
            scanner.nextLine();
            
            switch (choice) {
                case 1:
                    showAllTreatmentRecords();
                    break;
                case 2:
                    showRecordsByTherapist();
                    break;
                case 3:
                    showRecordsByAppointment();
                    break;
                case 4:
                    addNewTreatmentRecord();
                    break;
                case 5:
                    updateTreatmentRecord();
                    break;
                case 0:
                    return;
                default:
                    System.out.println("Invalid choice!");
            }
        }
    }
    
    private static void showAllPayments() throws SQLException {
        List<Payment> payments = paymentDAO.getAll();
        if (payments.isEmpty()) {
            System.out.println("No payments found.");
            return;
        }
        System.out.println("\nList of payments:");
        for (Payment payment : payments) {
            System.out.println(payment);
        }
    }
    
    private static void showMonthlyRevenue() throws SQLException {
        List<Map<String, Object>> revenue = paymentDAO.getMonthlyRevenue();
        if (revenue.isEmpty()) {
            System.out.println("Revenue statistics not found.");
            return;
        }
        System.out.println("\n=== Monthly Revenue Statistics ===");
        for (Map<String, Object> month : revenue) {
            System.out.printf("Month: %s\nPayments count: %d\nTotal amount: %s\n" +
                "Paid: %s\nPending: %s\nFailed: %s\nRefunded: %s\n\n",
                month.get("month"),
                month.get("payments_count"),
                month.get("total_amount"),
                month.get("total_paid"),
                month.get("total_pending"),
                month.get("total_failed"),
                month.get("total_refunded"));
        }
    }
    
    private static void addNewPayment() throws SQLException {
        System.out.println("\nEnter data for new payment:");
        String appointmentIdStr = getValidInput("Appointment ID: ", "Invalid ID format", ValidationUtils::isValidId);
        String amountStr = getValidInput("Amount: ", "Invalid amount format", ValidationUtils::isValidAmount);
        
        int appointmentId = Integer.parseInt(appointmentIdStr);
        BigDecimal amount = new BigDecimal(amountStr);
        
        Appointment appointment = appointmentDAO.getById(appointmentId);
        if (appointment == null) {
            System.out.println("Appointment with this ID not found.");
            return;
        }
        
        Payment payment = new Payment(0, amount, LocalDateTime.now(), Payment.PaymentStatus.PENDING, appointment);
        paymentDAO.insert(payment);
        System.out.println("Payment added successfully.");
    }
    
    private static void updatePaymentStatus() throws SQLException {
        String idStr = getValidInput("Enter payment ID for update: ", "Invalid ID format", ValidationUtils::isValidId);
        int id = Integer.parseInt(idStr);
        
        Payment payment = paymentDAO.getById(id);
        if (payment == null) {
            System.out.println("Payment with this ID not found.");
            return;
        }
        
        System.out.println("\nCurrent payment data:");
        System.out.println(payment);
        
        System.out.println("\nSelect new payment status:");
        System.out.println("1. PENDING");
        System.out.println("2. PAID");
        System.out.println("3. CANCELLED");
        System.out.print("Your choice: ");
        
        String choice = scanner.nextLine();
        Payment.PaymentStatus status;
        
        switch (choice) {
            case "1":
                status = Payment.PaymentStatus.PENDING;
                break;
            case "2":
                status = Payment.PaymentStatus.PAID;
                break;
            case "3":
                status = Payment.PaymentStatus.CANCELLED;
                break;
            default:
                System.out.println("Invalid choice!");
                return;
        }
        
        payment = new Payment(id, payment.getAmount(), payment.getPaymentDate(), status, payment.getAppointment());
        paymentDAO.update(payment);
        System.out.println("Payment status updated successfully.");
    }
    
    private static void showTotalRevenue() throws SQLException {
        BigDecimal total = paymentDAO.getTotalRevenue();
        System.out.println("\nTotal revenue: " + total);
    }

    private static void showAllAppointments() throws SQLException {
        List<Appointment> appointments = appointmentDAO.getAll();
        if (appointments.isEmpty()) {
            System.out.println("No appointments found.");
            return;
        }
        System.out.println("\nList of appointments:");
        for (Appointment appointment : appointments) {
            System.out.println(appointment);
        }
    }
    
    private static void showUpcomingAppointments() throws SQLException {
        List<Map<String, Object>> appointments = appointmentDAO.getUpcomingAppointments();
        if (appointments.isEmpty()) {
            System.out.println("No upcoming appointments found.");
            return;
        }
        System.out.println("\n=== Upcoming Appointments ===");
        for (Map<String, Object> appointment : appointments) {
            System.out.printf("ID: %d\nDate: %s\nPatient: %s (ID: %d)\nTherapist: %s (ID: %d)\nDays until: %d\n\n",
                appointment.get("appointment_id"),
                appointment.get("appointment_date"),
                appointment.get("patient_name"),
                appointment.get("patient_id"),
                appointment.get("therapist_name"),
                appointment.get("therapist_id"),
                appointment.get("days_until"));
        }
    }
    
    private static void addNewAppointment() throws SQLException {
        System.out.println("\nEnter data for new appointment:");
        String patientIdStr = getValidInput("Patient ID: ", "Invalid ID format", ValidationUtils::isValidId);
        String therapistIdStr = getValidInput("Therapist ID: ", "Invalid ID format", ValidationUtils::isValidId);
        String dateStr = getValidInput("Date and time (yyyy-MM-dd HH:mm): ", "Invalid date format", ValidationUtils::isValidDate);
        
        int patientId = Integer.parseInt(patientIdStr);
        int therapistId = Integer.parseInt(therapistIdStr);
        LocalDateTime date = LocalDateTime.parse(dateStr, ValidationUtils.DATE_FORMATTER);
        
        Patient patient = patientDAO.getById(patientId);
        User therapist = userDAO.getById(therapistId);
        if (patient == null || therapist == null) {
            System.out.println("Patient or therapist with this ID not found.");
            return;
        }
        
        Appointment appointment = new Appointment(0, date, patient, therapist, therapist);
        appointmentDAO.insert(appointment);
        System.out.println("Appointment added successfully.");
    }
    
    private static void updateAppointment() throws SQLException {
        if (!AuthManager.checkPermission(currentRole, "edit_appointment")) {
            System.err.println("Not enough permissions to edit an appointment.");
            return;
        }
        System.out.print("Enter password for this action: ");
        String password = scanner.nextLine();
        if (!AuthManager.checkPassword(currentRole, password)) {
            System.err.println("Incorrect password. Access denied.");
            return;
        }
        String idStr = getValidInput("Enter appointment ID for update: ", "Invalid ID format", ValidationUtils::isValidId);
        int id = Integer.parseInt(idStr);
        
        Appointment appointment = appointmentDAO.getById(id);
        if (appointment == null) {
            System.out.println("Appointment with this ID not found.");
            return;
        }
        
        System.out.println("\nCurrent appointment data:");
        System.out.println(appointment);
        
        System.out.println("\nSelect attributes to update (enter numbers separated by spaces):");
        System.out.println("1. Date and Time");
        System.out.println("2. Patient");
        System.out.println("3. Therapist");
        System.out.println("0. Save changes");
        
        LocalDateTime date = appointment.getAppointmentDate();
        Patient patient = appointment.getPatient();
        User therapist = appointment.getTherapist();
        
        while (true) {
            System.out.print("\nEnter your choice: ");
            String choice = scanner.nextLine();
            
            if (choice.equals("0")) {
                break;
            }
            
            String[] choices = choice.split("\\s+");
            for (String c : choices) {
                switch (c) {
                    case "1":
                        String dateStr = getValidInput("New date and time (yyyy-MM-dd HH:mm): ", "Invalid date format", ValidationUtils::isValidDate);
                        date = LocalDateTime.parse(dateStr, ValidationUtils.DATE_FORMATTER);
                        break;
                    case "2":
                        String patientIdStr = getValidInput("New patient ID: ", "Invalid ID format", ValidationUtils::isValidId);
                        int patientId = Integer.parseInt(patientIdStr);
                        Patient newPatient = patientDAO.getById(patientId);
                        if (newPatient == null) {
                            System.out.println("Patient with this ID not found.");
                            continue;
                        }
                        patient = newPatient;
                        break;
                    case "3":
                        String therapistIdStr = getValidInput("New therapist ID: ", "Invalid ID format", ValidationUtils::isValidId);
                        int therapistId = Integer.parseInt(therapistIdStr);
                        User newTherapist = userDAO.getById(therapistId);
                        if (newTherapist == null) {
                            System.out.println("Therapist with this ID not found.");
                            continue;
                        }
                        therapist = newTherapist;
                        break;
                    default:
                        System.out.println("Invalid choice: " + c);
                }
            }
        }
        
        appointment = new Appointment(id, date, patient, therapist, appointment.getCreatedBy());
        appointmentDAO.update(appointment);
        System.out.println("Appointment updated successfully.");
    }
    
    private static void deleteAppointment() throws SQLException {
        System.out.print("Enter appointment ID for deletion: ");
        int id = scanner.nextInt();
        scanner.nextLine();
        
        System.out.print("Are you sure you want to delete this appointment? (y/n): ");
        String confirm = scanner.nextLine().toLowerCase();
        if (!confirm.equals("y")) {
            System.out.println("Deletion cancelled.");
            return;
        }
        
        appointmentDAO.delete(id);
        System.out.println("Appointment deleted successfully.");
    }
    
    private static void showAllTreatmentRecords() throws SQLException {
        List<TreatmentRecord> records = treatmentRecordDAO.getAll();
        if (records.isEmpty()) {
            System.out.println("No treatment records found.");
            return;
        }
        System.out.println("\nList of treatment records:");
        for (TreatmentRecord record : records) {
            System.out.println(record);
        }
    }
    
    private static void showRecordsByTherapist() throws SQLException {
        System.out.print("Enter therapist ID: ");
        int therapistId = scanner.nextInt();
        scanner.nextLine();
        
        List<TreatmentRecord> records = treatmentRecordDAO.getRecordsByTherapist(therapistId);
        if (records.isEmpty()) {
            System.out.println("No treatment records found.");
            return;
        }
        System.out.println("\nTreatment records by therapist:");
        for (TreatmentRecord record : records) {
            System.out.println(record);
        }
    }
    
    private static void showRecordsByAppointment() throws SQLException {
        System.out.print("Enter appointment ID: ");
        int appointmentId = scanner.nextInt();
        scanner.nextLine();
        
        List<TreatmentRecord> records = treatmentRecordDAO.getRecordsByAppointment(appointmentId);
        if (records.isEmpty()) {
            System.out.println("No treatment records found.");
            return;
        }
        System.out.println("\nTreatment records by appointment:");
        for (TreatmentRecord record : records) {
            System.out.println(record);
        }
    }
    
    private static void addNewTreatmentRecord() throws SQLException {
        if (!AuthManager.checkPermission(currentRole, "add_treatment")) {
            System.err.println("Not enough permissions to add a treatment record.");
            return;
        }
        System.out.println("\nEnter data for new treatment record:");
        String appointmentIdStr = getValidInput("Appointment ID: ", "Invalid ID format", ValidationUtils::isValidId);
        String details = getValidInput("Treatment details: ", "Treatment details must be at least 10 characters long", ValidationUtils::isValidTreatmentDetails);
        
        int appointmentId = Integer.parseInt(appointmentIdStr);
        
        Appointment appointment = appointmentDAO.getById(appointmentId);
        if (appointment == null) {
            System.out.println("Appointment with this ID not found.");
            return;
        }
        
        TreatmentRecord record = new TreatmentRecord(0, appointment, appointment.getTherapist(), details);
        treatmentRecordDAO.insert(record);
        System.out.println("Treatment record added successfully.");
    }
    
    private static void updateTreatmentRecord() throws SQLException {
        String idStr = getValidInput("Enter treatment record ID for update: ", "Invalid ID format", ValidationUtils::isValidId);
        int id = Integer.parseInt(idStr);
        
        TreatmentRecord record = treatmentRecordDAO.getById(id);
        if (record == null) {
            System.out.println("Treatment record with this ID not found.");
            return;
        }
        
        System.out.println("\nCurrent treatment record data:");
        System.out.println(record);
        
        System.out.println("\nSelect attributes to update (enter numbers separated by spaces):");
        System.out.println("1. Treatment Details");
        System.out.println("2. Therapist");
        System.out.println("0. Save changes");
        
        String details = record.getTreatmentDetails();
        User therapist = record.getTherapist();
        
        while (true) {
            System.out.print("\nEnter your choice: ");
            String choice = scanner.nextLine();
            
            if (choice.equals("0")) {
                break;
            }
            
            String[] choices = choice.split("\\s+");
            for (String c : choices) {
                switch (c) {
                    case "1":
                        details = getValidInput("New treatment details: ", "Treatment details must be at least 10 characters long", ValidationUtils::isValidTreatmentDetails);
                        break;
                    case "2":
                        String therapistIdStr = getValidInput("New therapist ID: ", "Invalid ID format", ValidationUtils::isValidId);
                        int therapistId = Integer.parseInt(therapistIdStr);
                        User newTherapist = userDAO.getById(therapistId);
                        if (newTherapist == null) {
                            System.out.println("Therapist with this ID not found.");
                            continue;
                        }
                        therapist = newTherapist;
                        break;
                    default:
                        System.out.println("Invalid choice: " + c);
                }
            }
        }
        
        record = new TreatmentRecord(id, record.getAppointment(), therapist, details);
        treatmentRecordDAO.update(record);
        System.out.println("Treatment record updated successfully.");
    }

    private static void login() {
        System.out.println("Select your role:");
        System.out.println("1. Admin");
        System.out.println("2. Office Manager");
        System.out.println("3. Therapist");
        System.out.print("Enter choice (default Office Manager): ");
        String input = scanner.nextLine();
        switch (input) {
            case "1": currentRole = Role.ADMIN; break;
            case "2": currentRole = Role.OFFICE_MANAGER; break;
            case "3": currentRole = Role.THERAPIST; break;
            default: currentRole = Role.OFFICE_MANAGER;
        }
        System.out.print("Enter password for this role: ");
        String password = scanner.nextLine();
        if (AuthManager.checkPassword(currentRole, password)) {
            isAuthenticated = true;
        } else {
            System.err.println("Incorrect password. Access denied.");
            System.exit(1);
        }
    }
}
