import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
    selector: 'app-preuves',
    standalone: true,
    imports: [CommonModule],
    template: `
    <div class="page">
      <h1>Preuves de Livraison</h1>
      <div class="grid">
        <div class="card preuve-card">
          <div class="header"><span class="numero">#CMD-001</span><span class="badge badge-success">Validée</span></div>
          <p>Client: Jean Dupont</p>
          <p>Livreur: Pierre Martin</p>
          <div class="preuves">
            <div class="preuve"><span class="material-icons">photo_camera</span><span>Photo</span><span class="material-icons check">check_circle</span></div>
            <div class="preuve"><span class="material-icons">draw</span><span>Signature</span><span class="material-icons check">check_circle</span></div>
            <div class="preuve"><span class="material-icons">qr_code_2</span><span>QR Code</span><span class="material-icons check">check_circle</span></div>
          </div>
        </div>
        <div class="card preuve-card">
          <div class="header"><span class="numero">#CMD-002</span><span class="badge badge-warning">En attente</span></div>
          <p>Client: Marie Claire</p>
          <p>Livreur: Paul Durand</p>
          <div class="preuves">
            <div class="preuve"><span class="material-icons">photo_camera</span><span>Photo</span><span class="material-icons pending">hourglass_empty</span></div>
          </div>
          <button class="btn btn-success" style="width:100%;margin-top:12px">Valider la livraison</button>
        </div>
      </div>
    </div>
  `,
    styles: [`
    h1 { font-size:28px; margin-bottom:24px; }
    .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(350px,1fr)); gap:20px; }
    .preuve-card .header { display:flex; justify-content:space-between; margin-bottom:12px; }
    .numero { font-size:18px; font-weight:600; }
    p { color:#94A3B8; font-size:14px; margin-bottom:4px; }
    .preuves { margin-top:16px; display:flex; flex-direction:column; gap:8px; }
    .preuve { display:flex; align-items:center; gap:12px; padding:12px; background:#334155; border-radius:8px; }
    .preuve span:nth-child(2) { flex:1; }
    .check { color:#10B981; }
    .pending { color:#F59E0B; }
  `]
})
export class PreuvesComponent { }
