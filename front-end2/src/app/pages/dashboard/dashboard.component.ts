import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterOutlet, RouterLink, RouterLinkActive } from '@angular/router';
import { AuthService } from '../../services/auth.service';

@Component({
    selector: 'app-dashboard',
    standalone: true,
    imports: [CommonModule, RouterOutlet, RouterLink, RouterLinkActive],
    template: `
    <div class="layout">
      <aside class="sidebar">
        <div class="logo"><span class="material-icons">local_shipping</span><span>Delivery Admin</span></div>
        <nav>
          <a routerLink="overview" routerLinkActive="active"><span class="material-icons">dashboard</span>Tableau de bord</a>
          <a routerLink="livreurs" routerLinkActive="active"><span class="material-icons">people</span>Livreurs</a>
          <a routerLink="livraisons" routerLinkActive="active"><span class="material-icons">inventory_2</span>Livraisons</a>
          <a routerLink="affectations" routerLinkActive="active"><span class="material-icons">assignment</span>Affectations</a>
          <a routerLink="suivi" routerLinkActive="active"><span class="material-icons">map</span>Suivi temps réel</a>
          <a routerLink="preuves" routerLinkActive="active"><span class="material-icons">verified</span>Preuves</a>
          <a routerLink="rapports" routerLinkActive="active"><span class="material-icons">analytics</span>Rapports</a>
        </nav>
        <div class="user"><button (click)="logout()"><span class="material-icons">logout</span>Déconnexion</button></div>
      </aside>
      <main><router-outlet></router-outlet></main>
    </div>
  `,
    styles: [`
    .layout { display:flex; min-height:100vh; }
    .sidebar { width:260px; background:#1E293B; border-right:1px solid #334155; display:flex; flex-direction:column; }
    .logo { display:flex; align-items:center; gap:12px; padding:20px; font-weight:600; }
    .logo .material-icons { font-size:28px; color:#3B82F6; }
    nav { flex:1; padding:12px; }
    nav a { display:flex; align-items:center; gap:12px; padding:12px 16px; border-radius:8px; color:#94A3B8; margin-bottom:4px; text-decoration:none; }
    nav a:hover { background:rgba(255,255,255,0.05); color:#F8FAFC; }
    nav a.active { background:rgba(59,130,246,0.2); color:#60A5FA; }
    nav a .material-icons { font-size:20px; }
    .user { padding:16px; border-top:1px solid #334155; }
    .user button { width:100%; display:flex; align-items:center; gap:8px; padding:12px; background:#334155; border:none; border-radius:8px; color:#F8FAFC; cursor:pointer; }
    main { flex:1; padding:24px; overflow-y:auto; }
  `]
})
export class DashboardComponent {
    constructor(private auth: AuthService) { }
    logout() { this.auth.logout(); }
}
