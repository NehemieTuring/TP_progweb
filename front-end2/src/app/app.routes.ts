import { Routes } from '@angular/router';

export const routes: Routes = [
    { path: '', redirectTo: 'login', pathMatch: 'full' },
    { path: 'login', loadComponent: () => import('./pages/login/login.component').then(m => m.LoginComponent) },
    {
        path: 'dashboard',
        loadComponent: () => import('./pages/dashboard/dashboard.component').then(m => m.DashboardComponent),
        children: [
            { path: '', redirectTo: 'overview', pathMatch: 'full' },
            { path: 'overview', loadComponent: () => import('./pages/overview/overview.component').then(m => m.OverviewComponent) },
            { path: 'livreurs', loadComponent: () => import('./pages/livreurs/livreurs.component').then(m => m.LivreursComponent) },
            { path: 'livraisons', loadComponent: () => import('./pages/livraisons/livraisons.component').then(m => m.LivraisonsComponent) },
            { path: 'affectations', loadComponent: () => import('./pages/affectations/affectations.component').then(m => m.AffectationsComponent) },
            { path: 'suivi', loadComponent: () => import('./pages/suivi/suivi.component').then(m => m.SuiviComponent) },
            { path: 'preuves', loadComponent: () => import('./pages/preuves/preuves.component').then(m => m.PreuvesComponent) },
            { path: 'rapports', loadComponent: () => import('./pages/rapports/rapports.component').then(m => m.RapportsComponent) }
        ]
    }
];
