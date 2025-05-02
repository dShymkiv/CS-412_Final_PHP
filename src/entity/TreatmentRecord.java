package entity;

public class TreatmentRecord {
    private int recordId;
    private Appointment appointment;
    private User therapist;
    private String treatmentDetails;
    
    public TreatmentRecord(int recordId, Appointment appointment, User therapist, String treatmentDetails) {
        this.recordId = recordId;
        this.appointment = appointment;
        this.therapist = therapist;
        this.treatmentDetails = treatmentDetails;
    }
    
    public int getRecordId() {
        return recordId;
    }
    
    public Appointment getAppointment() {
        return appointment;
    }
    
    public User getTherapist() {
        return therapist;
    }
    
    public String getTreatmentDetails() {
        return treatmentDetails;
    }
    
    @Override
    public String toString() {
        return String.format("Запис про лікування #%d\nТерапевт: %s\nДеталі: %s",
            recordId, therapist.getName(), treatmentDetails);
    }
} 