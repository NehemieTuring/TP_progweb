import { Component, OnInit, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ApiService } from '../../services/api.service';

@Component({
    selector: 'app-overview',
    standalone: true,
    imports: [CommonModule],
    template: `
    <div class="overview">
      <h1>Tableau de bord</h1>
      <div class="stats-grid">
        <div class="stat-card"><div class="icon blue"><span class="material-icons">people</span></div><div class="info"><span class="value">12</span><span class="label">Livreurs</span></div></div>
        <div class="stat-card"><div class="icon green"><span class="material-icons">check_circle</span></div><div class="info"><span class="value">48</span><span class="label">Livrées aujourd'hui</span></div></div>
        <div class="stat-card"><div class="icon orange"><span class="material-icons">local_shipping</span></div><div class="info"><span class="value">8</span><span class="label">En cours</span></div></div>
        <div class="stat-card"><div class="icon red"><span class="material-icons">pending</span></div><div class="info"><span class="value">5</span><span class="label">En attente</span></div></div>
      </div>
      <div class="card" style="margin-top:24px">
        <h2>Dernières livraisons</h2>
        <table class="data-table">
          <thead><tr><th>Commande</th><th>Client</th><th>Livreur</th><th>Statut</th></tr></thead>
          <tbody>
            <tr><td>#CMD-001</td><td>Jean Dupont</td><td>Pierre Martin</td><td><span class="badge badge-success">Livrée</span></td></tr>
            <tr><td>#CMD-002</td><td>Marie Claire</td><td>Paul Durand</td><td><span class="badge badge-warning">En route</span></td></tr>
            <tr><td>#CMD-003</td><td>Luc Bernard</td><td>-</td><td><span class="badge badge-info">En attente</span></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  `,
    styles: [`
    h1 { font-size:28px; margin-bottom:24px; }
    h2 { font-size:18px; margin-bottom:16px; }
    .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; }
    .stat-card { background:#1E293B; border:1px solid #334155; border-radius:12px; padding:20px; display:flex; gap:16px; }
    .icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; }
    .icon .material-icons { color:white; font-size:24px; }
    .icon.blue { background:linear-gradient(135deg,#3B82F6,#2563EB); }
    .icon.green { background:linear-gradient(135deg,#10B981,#059669); }
    .icon.orange { background:linear-gradient(135deg,#F59E0B,#D97706); }
    .icon.red { background:linear-gradient(135deg,#EF4444,#DC2626); }
    .info { display:flex; flex-direction:column; }
    .value { font-size:28px; font-weight:700; }
    .label { color:#94A3B8; font-size:14px; }
  `]
})
export class OverviewComponent implements OnInit {
    constructor(private api: ApiService) { }
    ngOnInit() { }
}
