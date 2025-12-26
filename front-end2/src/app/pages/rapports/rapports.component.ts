import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';

@Component({
    selector: 'app-rapports',
    standalone: true,
    imports: [CommonModule],
    template: `
    <div class="page">
      <h1>Rapports</h1>
      <div class="filters card">
        <div class="form-group" style="margin:0"><label>Date début</label><input type="date"></div>
        <div class="form-group" style="margin:0"><label>Date fin</label><input type="date"></div>
        <button class="btn btn-primary"><span class="material-icons">search</span>Générer</button>
      </div>
      <div class="stats-grid">
        <div class="stat-card card"><h3>Total livraisons</h3><span class="value">156</span></div>
        <div class="stat-card card"><h3>Taux de réussite</h3><span class="value success">94.2%</span></div>
        <div class="stat-card card"><h3>Délai moyen</h3><span class="value">42 min</span></div>
        <div class="stat-card card"><h3>Livreur top</h3><span class="value">Pierre M.</span></div>
      </div>
      <div class="card">
        <div class="header"><h2>Statistiques par livreur</h2><button class="btn btn-secondary"><span class="material-icons">download</span>Export Excel</button></div>
        <table class="data-table">
          <thead><tr><th>Livreur</th><th>Livraisons</th><th>Réussies</th><th>Échecs</th><th>Taux</th></tr></thead>
          <tbody>
            <tr><td>Pierre Martin</td><td>45</td><td>43</td><td>2</td><td><span class="success">95.5%</span></td></tr>
            <tr><td>Paul Durand</td><td>38</td><td>36</td><td>2</td><td><span class="success">94.7%</span></td></tr>
            <tr><td>Jean Dupont</td><td>32</td><td>29</td><td>3</td><td><span class="warning">90.6%</span></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  `,
    styles: [`
    h1 { font-size:28px; margin-bottom:24px; }
    h2 { font-size:18px; }
    .filters { display:flex; align-items:flex-end; gap:16px; margin-bottom:24px; }
    .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px; }
    .stat-card { text-align:center; }
    .stat-card h3 { font-size:14px; color:#94A3B8; margin-bottom:8px; }
    .stat-card .value { font-size:32px; font-weight:700; }
    .success { color:#10B981; }
    .warning { color:#F59E0B; }
    .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
  `]
})
export class RapportsComponent { }
