package entity;

public class Patient {
    private int patientId;
    private String name;
    private String insuranceNumber;
    private String phone;
    private String email;
    
    public Patient(int patientId, String name, String insuranceNumber, String phone, String email) {
        this.patientId = patientId;
        this.name = name;
        this.insuranceNumber = insuranceNumber;
        this.phone = phone;
        this.email = email;
    }
    
    public int getPatientId() {
        return patientId;
    }
    
    public String getName() {
        return name;
    }
    
    public String getInsuranceNumber() {
        return insuranceNumber;
    }
    
    public String getPhone() {
        return phone;
    }
    
    public String getEmail() {
        return email;
    }
    
    @Override
    public String toString() {
        return name + " (ID: " + patientId + ")";
    }
} 