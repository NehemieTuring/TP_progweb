import { Component, OnInit, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ApiService, Livreur, Commande } from '../../services/api.service';

@Component({
    selector: 'app-affectations',
    standalone: true,
    imports: [CommonModule],
    template: `
    <div class="page">
      <div class="header"><h1>Affectation des Livraisons</h1><button class="btn btn-success" (click)="autoAssign()"><span class="material-icons">auto_awesome</span>Auto</button></div>
      <div class="grid">
        <div class="panel card">
          <h2><span class="material-icons">pending</span>Commandes en attente ({{commandes().length}})</h2>
          @for (c of commandes(); track c.id) {
            <div class="item" [class.selected]="selectedCommande?.id===c.id" (click)="selectedCommande=c">
              <strong>#{{c.numero}}</strong><span>{{c.client_nom}}</span><span class="amount">{{c.montant}} XAF</span>
            </div>
          }
        </div>
        <div class="center">
          @if (selectedCommande && selectedLivreur) {
            <button class="btn btn-primary btn-lg" (click)="assign()"><span class="material-icons">assignment_turned_in</span>Affecter</button>
          } @else {
            <p>Sélectionnez une commande et un livreur</p>
          }
        </div>
        <div class="panel card">
          <h2><span class="material-icons">people</span>Livreurs disponibles ({{livreurs().length}})</h2>
          @for (l of livreurs(); track l.id) {
            <div class="item" [class.selected]="selectedLivreur?.id===l.id" (click)="selectedLivreur=l">
              <strong>{{l.prenom}} {{l.nom}}</strong><span class="badge badge-success">Disponible</span>
            </div>
          }
        </div>
      </div>
    </div>
  `,
    styles: [`
    .header { display:flex; justify-content:space-between; margin-bottom:24px; }
    h1 { font-size:28px; }
    h2 { display:flex; align-items:center; gap:8px; font-size:16px; margin-bottom:16px; }
    h2 .material-icons { color:#3B82F6; }
    .grid { display:grid; grid-template-columns:1fr auto 1fr; gap:24px; }
    .panel { max-height:400px; overflow-y:auto; }
    .item { display:flex; justify-content:space-between; align-items:center; padding:12px; background:#334155; border-radius:8px; margin-bottom:8px; cursor:pointer; }
    .item:hover { background:#475569; }
    .item.selected { border:2px solid #3B82F6; background:rgba(59,130,246,0.1); }
    .amount { color:#10B981; font-weight:600; }
    .center { display:flex; flex-direction:column; align-items:center; justify-content:center; padding:40px; }
    .center p { color:#94A3B8; text-align:center; }
    .btn-lg { padding:16px 32px; font-size:16px; }
  `]
})
export class AffectationsComponent implements OnInit {
    commandes = signal<Commande[]>([]);
    livreurs = signal<Livreur[]>([]);
    selectedCommande: Commande | null = null;
    selectedLivreur: Livreur | null = null;

    constructor(private api: ApiService) { }

    ngOnInit() { this.load(); }

    load() {
        this.api.getCommandesNonAssignees().subscribe(r => this.commandes.set(r));
        this.api.getLivreursDisponibles().subscribe(r => this.livreurs.set(r));
    }

    assign() {
        if (!this.selectedCommande || !this.selectedLivreur) return;
        this.api.assignerLivreur(this.selectedCommande.id, this.selectedLivreur.id).subscribe(() => {
            this.selectedCommande = null;
            this.selectedLivreur = null;
            this.load();
        });
    }

    autoAssign() {
        this.api.assignationAuto().subscribe(() => this.load());
    }
}
