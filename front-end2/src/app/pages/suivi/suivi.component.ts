import { Component, OnInit, signal } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ApiService, Livreur, Livraison } from '../../services/api.service';

@Component({
    selector: 'app-suivi',
    standalone: true,
    imports: [CommonModule],
    template: `
    <div class="page">
      <h1>Suivi en Temps Réel</h1>
      <div class="grid">
        <div class="map card">
          <h2><span class="material-icons">map</span>Carte des livreurs</h2>
          <div class="map-visual">
            @for (l of livreurs(); track l.id) {
              <div class="marker" [style.left.%]="20+(l.id*15)%60" [style.top.%]="20+(l.id*23)%60">
                <span class="material-icons">local_shipping</span>
                <span class="label">{{l.prenom}}</span>
              </div>
            }
            <div class="note"><span class="material-icons">info</span>Intégrez Google Maps ou Mapbox pour une carte complète</div>
          </div>
        </div>
        <div class="sidebar">
          <div class="card">
            <h3><span class="material-icons">people</span>Livreurs actifs ({{livreurs().length}})</h3>
            @for (l of livreurs(); track l.id) {
              <div class="item"><div class="avatar">{{l.nom[0]}}</div><div><strong>{{l.prenom}} {{l.nom}}</strong><span class="status">{{l.statut}}</span></div></div>
            }
          </div>
          <div class="card">
            <h3><span class="material-icons">local_shipping</span>Livraisons en cours ({{livraisons().length}})</h3>
            @for (d of livraisons(); track d.id) {
              <div class="item"><span>#{{d.commande?.numero}}</span><span class="badge badge-warning">En route</span></div>
            }
          </div>
        </div>
      </div>
    </div>
  `,
    styles: [`
    h1 { font-size:28px; margin-bottom:24px; }
    h2, h3 { display:flex; align-items:center; gap:8px; font-size:16px; margin-bottom:16px; }
    h2 .material-icons, h3 .material-icons { color:#3B82F6; font-size:20px; }
    .grid { display:grid; grid-template-columns:1fr 320px; gap:24px; }
    .map { min-height:450px; }
    .map-visual { height:400px; background:linear-gradient(135deg,#1a365d,#2d3748); border-radius:8px; position:relative; }
    .marker { position:absolute; display:flex; flex-direction:column; align-items:center; color:#F59E0B; }
    .marker .material-icons { font-size:28px; }
    .marker .label { font-size:10px; background:rgba(0,0,0,0.7); padding:2px 6px; border-radius:4px; }
    .note { position:absolute; bottom:12px; left:50%; transform:translateX(-50%); display:flex; align-items:center; gap:6px; background:rgba(0,0,0,0.7); padding:8px 16px; border-radius:8px; font-size:12px; color:#94A3B8; }
    .sidebar { display:flex; flex-direction:column; gap:16px; }
    .item { display:flex; align-items:center; gap:12px; padding:10px; background:#334155; border-radius:8px; margin-bottom:8px; }
    .avatar { width:36px; height:36px; background:#3B82F6; border-radius:8px; display:flex; align-items:center; justify-content:center; font-weight:600; }
    .item strong { display:block; }
    .status { font-size:12px; color:#10B981; }
  `]
})
export class SuiviComponent implements OnInit {
    livreurs = signal<Livreur[]>([]);
    livraisons = signal<Livraison[]>([]);

    constructor(private api: ApiService) { }

    ngOnInit() {
        this.api.getLivreursActifs().subscribe(r => this.livreurs.set(r));
        this.api.getLivraisonsEnCours().subscribe(r => this.livraisons.set(r));
    }
}
