// digiSchool - Main JavaScript

class AuthManager {
    constructor() {
        this.loginForm = document.getElementById('login-form');
        this.loginModal = document.getElementById('login-modal');
        this.logoutBtn = document.getElementById('logout-btn');
        this.currentUser = null;

        this.initializeEventListeners();
        this.checkAuthStatus();
    }

    initializeEventListeners() {
        if (this.loginForm) {
            this.loginForm.addEventListener('submit', (e) => this.handleLogin(e));
        }

        if (this.logoutBtn) {
            this.logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.logout();
            });
        }
    }

    handleLogin(event) {
        event.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        this.login(email, password);
    }

    async login(email, password) {
        try {
            const response = await fetch('/api/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ email, password })
            });

            const data = await response.json();

            if (data.success) {
                this.currentUser = data.data;
                localStorage.setItem('user', JSON.stringify(this.currentUser));
                this.displayDashboard();
                if (this.loginModal) {
                    this.loginModal.classList.remove('show');
                }
            } else {
                alert(data.message || 'Login failed');
            }
        } catch (error) {
            console.error('Login error:', error);
            alert('An error occurred during login');
        }
    }

    async logout() {
        try {
            await fetch('/api/auth/logout', {
                method: 'POST'
            });

            localStorage.removeItem('user');
            this.currentUser = null;
            this.showLoginModal();
        } catch (error) {
            console.error('Logout error:', error);
        }
    }

    checkAuthStatus() {
        const user = localStorage.getItem('user');

        if (user) {
            this.currentUser = JSON.parse(user);
            this.displayDashboard();
        } else {
            this.showLoginModal();
        }
    }

    showLoginModal() {
        if (this.loginModal) {
            this.loginModal.classList.add('show');
        }
    }

    displayDashboard() {
        if (this.loginModal) {
            this.loginModal.classList.remove('show');
        }

        this.updateUserInfo();
        this.setupRoleBasedUI();
    }

    updateUserInfo() {
        const userName = document.getElementById('user-name');
        const userRole = document.getElementById('user-role');

        if (userName && this.currentUser) {
            userName.textContent = this.currentUser.first_name + ' ' + this.currentUser.last_name;
        }

        if (userRole && this.currentUser) {
            userRole.textContent = this.currentUser.role.charAt(0).toUpperCase() + this.currentUser.role.slice(1);
        }
    }

    setupRoleBasedUI() {
        if (!this.currentUser) return;

        const role = this.currentUser.role;

        // Hide all role sections
        document.getElementById('admin-section').style.display = 'none';
        document.getElementById('teacher-section').style.display = 'none';
        document.getElementById('student-section').style.display = 'none';

        // Show appropriate sections based on role
        switch (role) {
            case 'admin':
                document.getElementById('admin-section').style.display = 'block';
                break;
            case 'teacher':
                document.getElementById('teacher-section').style.display = 'block';
                break;
            case 'student':
                document.getElementById('student-section').style.display = 'block';
                break;
            case 'parent':
                document.getElementById('student-section').style.display = 'block';
                break;
        }
    }
}

// Mobile menu toggle
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('.sidebar');

    if (menuToggle) {
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    }

    // Close sidebar when clicking outside
    document.addEventListener('click', (e) => {
        if (sidebar && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
            sidebar.classList.remove('show');
        }
    });
}

// Navigation link handling
function initNavigation() {
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Remove active class from all links
            navLinks.forEach(l => l.classList.remove('active'));
            // Add active class to clicked link
            link.classList.add('active');

            // Update page title
            const pageTitle = document.querySelector('.page-title');
            if (pageTitle) {
                pageTitle.textContent = link.textContent.trim();
            }
        });
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    const authManager = new AuthManager();
    initMobileMenu();
    initNavigation();
});
