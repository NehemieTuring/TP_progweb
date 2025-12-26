import { Component, OnInit, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ApiService, Livraison } from '../../services/api.service';

@Component({
    selector: 'app-livraisons',
    standalone: true,
    imports: [CommonModule],
    template: `
    <div class="page">
      <h1>Gestion des Livraisons</h1>
      <div class="filters card">
        <button [class.active]="filter===''" (click)="filter='';load()">Toutes</button>
        <button [class.active]="filter==='en_route'" (click)="filter='en_route';load()">En route</button>
        <button [class.active]="filter==='livree'" (click)="filter='livree';load()">Livrées</button>
        <button [class.active]="filter==='echec'" (click)="filter='echec';load()">Échecs</button>
      </div>
      <div class="card">
        <table class="data-table">
          <thead><tr><th>Commande</th><th>Client</th><th>Livreur</th><th>Statut</th><th>Date</th></tr></thead>
          <tbody>
            @for (l of livraisons(); track l.id) {
              <tr>
                <td>#{{l.commande?.numero}}</td>
                <td>{{l.commande?.client_nom}}</td>
                <td>{{l.livreur?.prenom}} {{l.livreur?.nom}}</td>
                <td><span class="badge" [class]="getBadgeClass(l.statut)">{{l.statut}}</span></td>
                <td>{{l.date_assignation | date:'dd/MM/yyyy HH:mm'}}</td>
              </tr>
            }
          </tbody>
        </table>
      </div>
    </div>
  `,
    styles: [`
    h1 { font-size:28px; margin-bottom:24px; }
    .filters { display:flex; gap:8px; margin-bottom:20px; padding:16px; }
    .filters button { padding:8px 16px; background:transparent; border:1px solid #334155; border-radius:8px; color:#94A3B8; cursor:pointer; }
    .filters button:hover, .filters button.active { background:#3B82F6; border-color:#3B82F6; color:white; }
  `]
})
export class LivraisonsComponent implements OnInit {
    livraisons = signal<Livraison[]>([]);
    filter = '';

    constructor(private api: ApiService) { }

    ngOnInit() { this.load(); }

    load() {
        this.api.getLivraisons().subscribe((r: any) => this.livraisons.set(r.data || r));
    }

    getBadgeClass(s: string) {
        return s === 'livree' ? 'badge-success' : s === 'en_route' ? 'badge-warning' : s === 'echec' ? 'badge-danger' : 'badge-info';
    }
}
