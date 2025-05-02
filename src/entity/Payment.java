package entity;

import java.math.BigDecimal;
import java.time.LocalDateTime;

public class Payment {
    public enum PaymentStatus {
        PENDING,
        PAID,
        CANCELLED
    }
    
    private int paymentId;
    private BigDecimal amount;
    private LocalDateTime paymentDate;
    private PaymentStatus status;
    private Appointment appointment;
    
    public Payment(int paymentId, BigDecimal amount, LocalDateTime paymentDate, 
                  PaymentStatus status, Appointment appointment) {
        this.paymentId = paymentId;
        this.amount = amount;
        this.paymentDate = paymentDate;
        this.status = status;
        this.appointment = appointment;
    }
    
    public int getPaymentId() {
        return paymentId;
    }
    
    public BigDecimal getAmount() {
        return amount;
    }
    
    public LocalDateTime getPaymentDate() {
        return paymentDate;
    }
    
    public PaymentStatus getStatus() {
        return status;
    }
    
    public Appointment getAppointment() {
        return appointment;
    }
    
    @Override
    public String toString() {
        return String.format("Платіж #%d\nСума: %s\nДата: %s\nСтатус: %s\nПрийом: %s",
            paymentId, amount, paymentDate, status, appointment);
    }
} 