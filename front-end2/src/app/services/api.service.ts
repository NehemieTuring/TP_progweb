import { Injectable, signal } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';

export interface Livreur {
    id: number;
    nom: string;
    prenom: string;
    email: string;
    telephone: string;
    statut: 'disponible' | 'en_livraison' | 'pause' | 'hors_service';
    latitude?: number;
    longitude?: number;
    livraisons_completees?: number;
}

export interface Commande {
    id: number;
    numero: string;
    client_nom: string;
    client_telephone: string;
    adresse_livraison: string;
    montant: number;
    statut: string;
}

export interface Livraison {
    id: number;
    commande_id: number;
    livreur_id: number;
    statut: string;
    date_assignation: string;
    date_livraison?: string;
    commande?: Commande;
    livreur?: Livreur;
}

@Injectable({ providedIn: 'root' })
export class ApiService {
    private api = environment.apiUrl;

    constructor(private http: HttpClient) { }

    // Livreurs
    getLivreurs(): Observable<any> { return this.http.get(`${this.api}/livreurs`); }
    getLivreur(id: number): Observable<Livreur> { return this.http.get<Livreur>(`${this.api}/livreurs/${id}`); }
    createLivreur(data: any): Observable<Livreur> { return this.http.post<Livreur>(`${this.api}/livreurs`, data); }
    updateLivreur(id: number, data: any): Observable<Livreur> { return this.http.put<Livreur>(`${this.api}/livreurs/${id}`, data); }
    deleteLivreur(id: number): Observable<void> { return this.http.delete<void>(`${this.api}/livreurs/${id}`); }
    getLivreursDisponibles(): Observable<Livreur[]> { return this.http.get<Livreur[]>(`${this.api}/livreurs/disponibles`); }

    // Livraisons
    getLivraisons(): Observable<any> { return this.http.get(`${this.api}/livraisons`); }
    getLivraison(id: number): Observable<Livraison> { return this.http.get<Livraison>(`${this.api}/livraisons/${id}`); }
    getLivraisonsEnCours(): Observable<Livraison[]> { return this.http.get<Livraison[]>(`${this.api}/livraisons/en-cours`); }
    updateStatut(id: number, statut: string): Observable<Livraison> { return this.http.patch<Livraison>(`${this.api}/livraisons/${id}/statut`, { statut }); }

    // Commandes
    getCommandes(): Observable<any> { return this.http.get(`${this.api}/commandes`); }
    getCommandesNonAssignees(): Observable<Commande[]> { return this.http.get<Commande[]>(`${this.api}/assignation/commandes-non-assignees`); }

    // Assignation
    assignerLivreur(commandeId: number, livreurId: number): Observable<Livraison> {
        return this.http.post<Livraison>(`${this.api}/assignation/commande/${commandeId}/livreur/${livreurId}`, {});
    }
    assignationAuto(): Observable<any> { return this.http.post(`${this.api}/assignation/auto`, {}); }

    // Géolocalisation
    getLivreursActifs(): Observable<Livreur[]> { return this.http.get<Livreur[]>(`${this.api}/geolocation/livreurs/actifs`); }
}
