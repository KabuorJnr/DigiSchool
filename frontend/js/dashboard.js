// Dashboard-specific JavaScript

class DashboardManager {
    constructor() {
        this.init();
    }

    async init() {
        await this.loadDashboardData();
        this.setupCharts();
    }

    async loadDashboardData() {
        try {
            // Load KPI data
            await this.loadKPIData();
            
            // Load recent activity
            await this.loadRecentActivity();
        } catch (error) {
            console.error('Error loading dashboard data:', error);
        }
    }

    async loadKPIData() {
        try {
            // Fetch statistics from backend
            // For now, using mock data
            const kpiData = {
                totalStudents: 250,
                totalStaff: 45,
                totalClasses: 12,
                avgAttendance: 92
            };

            document.getElementById('total-students').textContent = kpiData.totalStudents;
            document.getElementById('total-staff').textContent = kpiData.totalStaff;
            document.getElementById('total-classes').textContent = kpiData.totalClasses;
            document.getElementById('avg-attendance').textContent = kpiData.avgAttendance + '%';

        } catch (error) {
            console.error('Error loading KPI data:', error);
        }
    }

    async loadRecentActivity() {
        try {
            // Load recent activity from backend
            // For now, using mock data
            const activities = [
                {
                    type: '🎓',
                    title: 'New Student Enrolled',
                    time: '2 hours ago'
                },
                {
                    type: '📝',
                    title: 'Grades Published',
                    time: '5 hours ago'
                },
                {
                    type: '👤',
                    title: 'New User Created',
                    time: '1 day ago'
                }
            ];

            const activityList = document.querySelector('.activity-list');
            if (activityList) {
                // Activities are already displayed in HTML
                // This function can be expanded to fetch from API
            }

        } catch (error) {
            console.error('Error loading activity data:', error);
        }
    }

    setupCharts() {
        // Chart initialization
        // Can be integrated with Chart.js or other charting library
        console.log('Charts setup completed');
    }
}

// Students Manager
class StudentsManager {
    constructor() {
        this.students = [];
        this.init();
    }

    async init() {
        await this.loadStudents();
        this.setupEventListeners();
    }

    async loadStudents() {
        try {
            const response = await fetch('/api/students');
            const data = await response.json();

            if (data.success) {
                this.students = data.data;
                this.renderStudentsTable();
            }
        } catch (error) {
            console.error('Error loading students:', error);
        }
    }

    renderStudentsTable() {
        // Render students in a table format
        console.log('Rendering students:', this.students);
    }

    setupEventListeners() {
        const addBtn = document.querySelector('[data-action="add-student"]');
        if (addBtn) {
            addBtn.addEventListener('click', () => this.openAddDialog());
        }
    }

    openAddDialog() {
        console.log('Opening add student dialog');
        // Show modal for adding new student
    }

    async addStudent(data) {
        try {
            const response = await fetch('/api/students', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            if (result.success) {
                await this.loadStudents();
                return true;
            }
            return false;
        } catch (error) {
            console.error('Error adding student:', error);
            return false;
        }
    }

    async deleteStudent(id) {
        if (!confirm('Are you sure you want to delete this student?')) {
            return false;
        }

        try {
            const response = await fetch(`/api/students/${id}`, {
                method: 'DELETE'
            });

            const result = await response.json();
            if (result.success) {
                await this.loadStudents();
                return true;
            }
            return false;
        } catch (error) {
            console.error('Error deleting student:', error);
            return false;
        }
    }
}

// Grades Manager
class GradesManager {
    constructor() {
        this.grades = [];
    }

    async loadStudentGrades(studentId) {
        try {
            const response = await fetch(`/api/students/${studentId}/grades`);
            const data = await response.json();

            if (data.success) {
                this.grades = data.data;
                return this.grades;
            }
        } catch (error) {
            console.error('Error loading grades:', error);
            return [];
        }
    }

    calculateGPA(grades) {
        if (grades.length === 0) return 0;

        const total = grades.reduce((sum, grade) => sum + parseFloat(grade.marks), 0);
        return (total / grades.length).toFixed(2);
    }

    getGradeLetter(marks) {
        if (marks >= 90) return 'A';
        if (marks >= 80) return 'B';
        if (marks >= 70) return 'C';
        if (marks >= 60) return 'D';
        return 'F';
    }
}

// Attendance Manager
class AttendanceManager {
    constructor() {
        this.attendance = [];
    }

    async loadAttendance(params = {}) {
        try {
            const queryString = new URLSearchParams(params).toString();
            const response = await fetch(`/api/attendance?${queryString}`);
            const data = await response.json();

            if (data.success) {
                this.attendance = data.data;
                return this.attendance;
            }
        } catch (error) {
            console.error('Error loading attendance:', error);
            return [];
        }
    }

    async markAttendance(data) {
        try {
            const response = await fetch('/api/attendance', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();
            return result.success;
        } catch (error) {
            console.error('Error marking attendance:', error);
            return false;
        }
    }

    calculateAttendancePercentage(present, total) {
        return ((present / total) * 100).toFixed(2);
    }
}

// Navigation Manager
class NavigationManager {
    constructor() {
        this.setupSectionNavigation();
    }

    setupSectionNavigation() {
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const section = link.getAttribute('href').substring(1);
                this.showSection(section);
            });
        });
    }

    showSection(sectionName) {
        // Hide all sections
        const sections = document.querySelectorAll('[id$="-section"]');
        sections.forEach(section => {
            section.style.display = 'none';
        });

        // Show selected section
        const selectedSection = document.getElementById(`${sectionName}-section`);
        if (selectedSection) {
            selectedSection.style.display = 'block';
        }

        // Update page title
        const navLink = document.querySelector(`[href="#${sectionName}"]`);
        if (navLink) {
            document.querySelector('.page-title').textContent = navLink.textContent.trim();
        }
    }
}

// Initialize managers when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const dashboardManager = new DashboardManager();
    const navigationManager = new NavigationManager();
    
    // Make managers globally accessible for debugging
    window.dashboardManager = dashboardManager;
    window.studentsManager = null;
    window.gradesManager = new GradesManager();
    window.attendanceManager = new AttendanceManager();
});
