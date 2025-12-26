import { Component, OnInit, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ApiService, Livreur } from '../../services/api.service';

@Component({
    selector: 'app-livreurs',
    standalone: true,
    imports: [CommonModule, FormsModule],
    template: `
    <div class="page">
      <div class="header"><h1>Gestion des Livreurs</h1><button class="btn btn-primary" (click)="showModal=true"><span class="material-icons">add</span>Nouveau</button></div>
      <div class="grid">
        @for (l of livreurs(); track l.id) {
          <div class="card livreur-card">
            <div class="avatar">{{l.nom[0]}}{{l.prenom[0]}}</div>
            <h3>{{l.prenom}} {{l.nom}}</h3>
            <p>{{l.email}}</p>
            <p>{{l.telephone}}</p>
            <span class="badge" [class]="'badge-'+getStatusClass(l.statut)">{{l.statut}}</span>
            <div class="actions"><button class="btn btn-secondary" (click)="edit(l)"><span class="material-icons">edit</span></button><button class="btn btn-danger" (click)="delete(l.id)"><span class="material-icons">delete</span></button></div>
          </div>
        }
      </div>
      @if (showModal) {
        <div class="modal-overlay" (click)="showModal=false"><div class="modal" (click)="$event.stopPropagation()">
          <h2>{{editing ? 'Modifier' : 'Nouveau'}} Livreur</h2>
          <div class="form-group"><label>Nom</label><input [(ngModel)]="form.nom"></div>
          <div class="form-group"><label>Prénom</label><input [(ngModel)]="form.prenom"></div>
          <div class="form-group"><label>Email</label><input [(ngModel)]="form.email"></div>
          <div class="form-group"><label>Téléphone</label><input [(ngModel)]="form.telephone"></div>
          <div class="btns"><button class="btn btn-secondary" (click)="showModal=false">Annuler</button><button class="btn btn-primary" (click)="save()">Enregistrer</button></div>
        </div></div>
      }
    </div>
  `,
    styles: [`
    .header { display:flex; justify-content:space-between; margin-bottom:24px; }
    h1 { font-size:28px; }
    .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:20px; }
    .livreur-card { text-align:center; }
    .avatar { width:64px; height:64px; background:linear-gradient(135deg,#3B82F6,#8B5CF6); border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-weight:600; font-size:20px; }
    h3 { margin-bottom:4px; }
    p { color:#94A3B8; font-size:13px; margin-bottom:4px; }
    .actions { display:flex; gap:8px; justify-content:center; margin-top:12px; }
    .modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,0.7); display:flex; align-items:center; justify-content:center; z-index:100; }
    .modal { background:#1E293B; border:1px solid #334155; border-radius:16px; padding:24px; width:400px; }
    .modal h2 { margin-bottom:20px; }
    .btns { display:flex; gap:12px; justify-content:flex-end; margin-top:20px; }
  `]
})
export class LivreursComponent implements OnInit {
    livreurs = signal<Livreur[]>([]);
    showModal = false;
    editing: Livreur | null = null;
    form: Partial<Livreur> = {};

    constructor(private api: ApiService) { }

    ngOnInit() { this.load(); }

    load() {
        this.api.getLivreurs().subscribe((r: any) => this.livreurs.set(r.data || r));
    }

    getStatusClass(s: string) {
        return s === 'disponible' ? 'success' : s === 'en_livraison' ? 'warning' : 'info';
    }

    edit(l: Livreur) { this.editing = l; this.form = { ...l }; this.showModal = true; }

    save() {
        const obs = this.editing ? this.api.updateLivreur(this.editing.id, this.form) : this.api.createLivreur(this.form);
        obs.subscribe(() => { this.showModal = false; this.editing = null; this.form = {}; this.load(); });
    }

    delete(id: number) {
        if (confirm('Supprimer ?')) this.api.deleteLivreur(id).subscribe(() => this.load());
    }
}
