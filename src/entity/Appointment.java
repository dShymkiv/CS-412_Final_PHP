package entity;

import java.time.LocalDateTime;

public class Appointment {
    private int appointmentId;
    private LocalDateTime appointmentDate;
    private Patient patient;
    private User therapist;
    private User createdBy;
    
    public Appointment(int appointmentId, LocalDateTime appointmentDate, 
                      Patient patient, User therapist, User createdBy) {
        this.appointmentId = appointmentId;
        this.appointmentDate = appointmentDate;
        this.patient = patient;
        this.therapist = therapist;
        this.createdBy = createdBy;
    }
    
    public int getAppointmentId() {
        return appointmentId;
    }
    
    public LocalDateTime getAppointmentDate() {
        return appointmentDate;
    }
    
    public Patient getPatient() {
        return patient;
    }
    
    public User getTherapist() {
        return therapist;
    }
    
    public User getCreatedBy() {
        return createdBy;
    }
    
    @Override
    public String toString() {
        return String.format("Запис #%d: %s - Пацієнт: %s, Терапевт: %s",
            appointmentId, appointmentDate, patient.getName(), therapist.getName());
    }
} 