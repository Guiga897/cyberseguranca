const API_BASE = 'http://localhost/projeto/backend/api';

class Auth {
    static async login(email, senha) {
        try {
            const response = await fetch(`${API_BASE}/auth.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email, senha })
            });

            const data = await response.json();
            
            if (response.ok) {
                localStorage.setItem('user', JSON.stringify(data.user));
                return { success: true, user: data.user };
            } else {
                return { success: false, message: data.message };
            }
        } catch (error) {
            return { success: false, message: 'Erro de conexão' };
        }
    }

    static async register(nome, email, senha) {
        try {
            const response = await fetch(`${API_BASE}/users.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ nome, email, senha })
            });

            const data = await response.json();
            return { success: response.ok, message: data.message };
        } catch (error) {
            return { success: false, message: 'Erro de conexão' };
        }
    }

    static logout() {
        localStorage.removeItem('user');
        window.location.href = 'login.html';
    }

    static isLoggedIn() {
        return localStorage.getItem('user') !== null;
    }

    static getCurrentUser() {
        return JSON.parse(localStorage.getItem('user') || '{}');
    }
}

class Items {
    static async create(itemData) {
        try {
            const response = await fetch(`${API_BASE}/items.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(itemData)
            });

            const data = await response.json();
            return { success: response.ok, message: data.message };
        } catch (error) {
            return { success: false, message: 'Erro de conexão' };
        }
    }

    static async getAll() {
        try {
            const response = await fetch(`${API_BASE}/items.php`);
            const data = await response.json();
            
            if (response.ok) {
                return { success: true, items: data.data || [] };
            } else {
                return { success: false, message: data.message };
            }
        } catch (error) {
            return { success: false, message: 'Erro de conexão' };
        }
    }
}

// Utilitários
function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    document.body.prepend(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

function redirectIfNotLogged() {
    if (!Auth.isLoggedIn() && !window.location.href.includes('login.html') && !window.location.href.includes('cadastro.html')) {
        window.location.href = 'login.html';
    }
}

function redirectIfLogged() {
    if (Auth.isLoggedIn() && (window.location.href.includes('login.html') || window.location.href.includes('cadastro.html'))) {
        window.location.href = 'dashboard.html';
    }
}