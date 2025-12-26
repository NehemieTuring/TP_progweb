/**
 * Interfaces pour les modèles de données
 */

export interface Livreur {
    id: number;
    nom: string;
    prenom: string;
    email: string;
    telephone: string;
    adresse?: string;
    vehicule_type?: 'velo' | 'moto' | 'voiture' | 'camionnette';
    vehicule_immatriculation?: string;
    photo?: string;
    disponible: boolean;
    en_service: boolean;
    latitude?: number;
    longitude?: number;
    statut: 'actif' | 'inactif';
    created_at: string;
    updated_at: string;
}

export interface Livraison {
    id: number;
    commande_id: number;
    livreur_id?: number;
    numero_commande: string;
    client_nom: string;
    client_telephone: string;
    adresse_livraison: string;
    adresse_depart?: string;
    latitude_livraison?: number;
    longitude_livraison?: number;
    statut: 'en_attente' | 'en_cours' | 'livree' | 'echec';
    date_prevue?: string;
    date_livraison?: string;
    notes?: string;
    livreur?: Livreur;
    preuves?: DeliveryProof[];
    created_at: string;
    updated_at: string;
}

export interface Commande {
    id: number;
    numero: string;
    client_nom: string;
    client_telephone: string;
    client_email?: string;
    adresse: string;
    montant: number;
    statut: string;
    livraison?: Livraison;
    created_at: string;
    updated_at: string;
}

export interface DeliveryProof {
    id: number;
    livraison_id: number;
    type: 'photo' | 'signature' | 'qr_code';
    file_path?: string;
    data?: string;
    qr_code?: string;
    is_valid: boolean;
    validated_at?: string;
    created_at: string;
}

export interface Statistics {
    total_livreurs: number;
    livreurs_actifs: number;
    total_livraisons: number;
    livraisons_en_attente: number;
    livraisons_en_cours: number;
    livraisons_terminees: number;
    taux_reussite: number;
}

export interface ApiResponse<T> {
    success: boolean;
    message: string;
    data: T;
    errors?: any;
}

export interface User {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'gestionnaire' | 'superviseur';
}
