import { Injectable } from '@angular/core';
import { Router } from '@angular/router';

@Injectable({ providedIn: 'root' })
export class AuthService {
    constructor(private router: Router) { }

    login(email: string, password: string): boolean {
        // Simulation - remplacer par appel API
        if (email === 'admin@delivery.cm' && password === 'admin123') {
            localStorage.setItem('user', JSON.stringify({ email, role: 'admin' }));
            localStorage.setItem('auth_token', 'demo-token');
            return true;
        }
        return false;
    }

    logout() {
        localStorage.removeItem('user');
        localStorage.removeItem('auth_token');
        this.router.navigate(['/login']);
    }

    isLoggedIn(): boolean {
        return !!localStorage.getItem('user');
    }

    getUser(): any {
        const user = localStorage.getItem('user');
        return user ? JSON.parse(user) : null;
    }
}
