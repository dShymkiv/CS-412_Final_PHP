# PhysioOffice - Web Interface Management System

## Project Description

PhysioOffice is a modern web interface for physical therapy office management system that provides convenient management of patients, appointments, payments, and treatment records.

## Functionality

### 🔐 Authentication System

- Role-based access control (Administrator, Office Manager, Therapist)
- Secure authentication with different access levels
- Demo access for testing

### 📊 Dashboard

- Interactive dashboard with key metrics
- Quick actions based on user role
- Responsive design for different devices

### 👥 Patient Management

- Add, edit, and delete patients
- Search and filtering
- Export data to CSV format
- Pagination for large lists

### 📅 Appointment Management

- Interactive calendar with appointment display
- Schedule new appointments
- View today's and upcoming appointments
- Workload statistics

### 💳 Payment Management

- Track payment statuses
- Filter by status and period
- Revenue statistics
- Export financial reports

## Technologies

- **HTML5** - semantic markup
- **CSS3** - modern styles with Flexbox and Grid
- **JavaScript (ES6+)** - interactivity and logic
- **Font Awesome** - icons
- **Google Fonts** - typography

## File Structure

```
├── index.html              # Login page
├── dashboard.html          # Main dashboard
├── patients.html           # Patient management
├── appointments.html       # Appointment management
├── payments.html           # Payment management
└── README_FRONTEND.md      # Documentation
```

## Demo Access

For testing the system, use the following credentials:

| Role           | Password |
| -------------- | -------- |
| Administrator  | @dmin    |
| Office Manager | 23456q   |
| Therapist      | the4pist |

## User Roles

### 👨‍💼 Administrator

- Full access to all functions
- User and system settings management
- Report generation and analytics

### 👩‍💼 Office Manager

- Patient management
- Appointment scheduling
- Payment processing
- Basic statistics

### 👨‍⚕️ Therapist

- View own schedule
- Maintain treatment records
- Access patient history
- Limited access to administrative functions

## Design Features

### 🎨 Modern UI/UX

- Gradient colors and shadows
- Smooth animations and transitions
- Responsive design
- Intuitive navigation

### 📱 Responsive Design

- Mobile device optimization
- Adaptive grids and components
- Touch-friendly interface

### ⚡ Performance

- Fast page loading
- Optimized images and fonts
- Efficient data handling

## Functions by Role

### Administrator

- ✅ Patient management
- ✅ Appointment management
- ✅ Payment management
- ✅ Treatment records
- ✅ Reports and analytics
- ✅ System settings

### Office Manager

- ✅ Patient management
- ✅ Appointment management
- ✅ Payment management
- ❌ Treatment records
- ✅ Basic reports
- ❌ System settings

### Therapist

- ❌ Patient management
- ❌ Appointment management
- ❌ Payment management
- ✅ Treatment records
- ❌ Reports and analytics
- ❌ System settings

## Installation and Setup

1. **Clone repository**

   ```bash
   git clone <repository-url>
   cd CS-415_JavaApplication
   ```

2. **Run frontend**

   - Open `index.html` in web browser
   - Or use local server:

   ```bash
   python3 -m http.server 8000
   # or
   npx serve .
   ```

3. **Access system**
   - Open browser: `http://localhost:8000`
   - Use demo access to login

## Backend Integration

Frontend is ready for integration with Java API:

### API Endpoints (planned)

```
GET    /api/patients          # Get patient list
POST   /api/patients          # Add patient
PUT    /api/patients/{id}     # Update patient
DELETE /api/patients/{id}     # Delete patient

GET    /api/appointments      # Get appointments
POST   /api/appointments      # Create appointment
PUT    /api/appointments/{id} # Update appointment

GET    /api/payments          # Get payments
POST   /api/payments          # Add payment
PUT    /api/payments/{id}     # Update payment status
```

## Feature Extensions

### Planned Improvements

- [ ] Real API integration
- [ ] Push notifications
- [ ] Email functionality
- [ ] Mobile application
- [ ] Extended analytics
- [ ] Medical system integration

### Technical Improvements

- [ ] TypeScript for type safety
- [ ] React/Vue.js for component approach
- [ ] PWA functionality
- [ ] Offline mode
- [ ] Data caching

## Security

### Current Measures

- Role-based access control
- Form validation on client
- Secure session storage

### Production Recommendations

- HTTPS protocol
- JWT tokens
- Rate limiting
- SQL injection protection
- XSS protection

## Browser Support

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ⚠️ IE 11 (limited support)

## License

This project is developed for educational purposes as part of CS-415 Data Bases course.

## Contacts

For questions and suggestions, please contact the development team.

---

**PhysioOffice** - Modern solution for physical therapy office management 🏥
