import { API_CONFIG, API_ENDPOINTS } from '../config/api.config';

// Types
export interface Livreur {
    id: number;
    nom: string;
    prenom: string;
    telephone: string;
    email: string;
    statut: string;
    photo?: string;
}

export interface Livraison {
    id: number;
    livreur_id: number;
    commande_id: number;
    statut: 'en_attente' | 'en_cours' | 'livree' | 'echouee';
    date_livraison?: string | null;
    adresse_destination: string;
    destinataire: string;
    telephone_destinataire?: string;
    notes?: string;
    created_at: string;
    updated_at: string;
    commande?: {
        id: number;
        description: string;
        montant: number;
        articles?: string;
    };
}

export interface LoginResponse {
    livreur: Livreur;
    token?: string;
}

export interface ApiResponse<T> {
    success: boolean;
    data?: T;
    message?: string;
    error?: string;
}

class ApiService {
    private baseUrl: string;
    private timeout: number;
    private defaultHeaders: Record<string, string>;

    constructor() {
        this.baseUrl = API_CONFIG.BASE_URL;
        this.timeout = API_CONFIG.TIMEOUT;
        this.defaultHeaders = API_CONFIG.DEFAULT_HEADERS;
    }

    /**
     * Méthode générique pour faire des requêtes HTTP
     */
    private async request<T>(
        endpoint: string,
        options: RequestInit = {}
    ): Promise<ApiResponse<T>> {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), this.timeout);

        try {
            const response = await fetch(`${this.baseUrl}${endpoint}`, {
                ...options,
                headers: {
                    ...this.defaultHeaders,
                    ...options.headers,
                },
                signal: controller.signal,
            });

            clearTimeout(timeoutId);

            const data = await response.json();

            if (!response.ok) {
                return {
                    success: false,
                    error: data.message || data.error || 'Une erreur est survenue',
                };
            }

            return {
                success: true,
                data: data.data || data,
                message: data.message,
            };
        } catch (error: any) {
            clearTimeout(timeoutId);

            if (error.name === 'AbortError') {
                return {
                    success: false,
                    error: 'La requête a expiré. Vérifiez votre connexion.',
                };
            }

            return {
                success: false,
                error: error.message || 'Impossible de se connecter au serveur',
            };
        }
    }

    /**
     * Connexion d'un livreur
     */
    async login(email: string, password: string): Promise<ApiResponse<LoginResponse>> {
        return this.request<LoginResponse>(API_ENDPOINTS.LOGIN, {
            method: 'POST',
            body: JSON.stringify({ email, password }),
        });
    }

    /**
     * Récupérer toutes les livraisons d'un livreur
     */
    async getDeliveriesByLivreur(livreurId: number): Promise<ApiResponse<Livraison[]>> {
        return this.request<Livraison[]>(
            API_ENDPOINTS.DELIVERIES_BY_LIVREUR(livreurId)
        );
    }

    /**
     * Récupérer une livraison par ID
     */
    async getDeliveryById(id: number): Promise<ApiResponse<Livraison>> {
        return this.request<Livraison>(API_ENDPOINTS.DELIVERY_BY_ID(id));
    }

    /**
     * Mettre à jour le statut d'une livraison
     */
    async updateDeliveryStatus(
        id: number,
        statut: string,
        notes?: string
    ): Promise<ApiResponse<Livraison>> {
        return this.request<Livraison>(API_ENDPOINTS.UPDATE_DELIVERY_STATUS(id), {
            method: 'PUT',
            body: JSON.stringify({ statut, notes }),
        });
    }

    /**
     * Uploader une photo comme preuve de livraison
     */
    async uploadPhotoProof(
        livraisonId: number,
        imageUri: string,
        latitude?: number,
        longitude?: number,
        commentaire?: string
    ): Promise<ApiResponse<any>> {
        const formData = new FormData();

        // Extraire le nom du fichier de l'URI
        const filename = imageUri.split('/').pop() || 'photo.jpg';
        const match = /\.(\w+)$/.exec(filename);
        const fileType = match ? `image/${match[1]}` : 'image/jpeg';

        formData.append('photo', {
            uri: imageUri,
            name: filename,
            type: fileType,
        } as any);

        formData.append('livraison_id', livraisonId.toString());

        if (latitude) formData.append('latitude', latitude.toString());
        if (longitude) formData.append('longitude', longitude.toString());
        if (commentaire) formData.append('commentaire', commentaire);

        return this.request<any>('/delivery-proof/photo', {
            method: 'POST',
            headers: {
                'Content-Type': 'multipart/form-data',
            },
            body: formData,
        });
    }

    /**
     * Valider livraison par scan QR code
     */
    async scanQRProof(
        livraisonId: number,
        qrCodeData: string,
        latitude?: number,
        longitude?: number,
        commentaire?: string
    ): Promise<ApiResponse<any>> {
        return this.request<any>('/delivery-proof/qr-scan', {
            method: 'POST',
            body: JSON.stringify({
                livraison_id: livraisonId,
                qr_code_data: qrCodeData,
                latitude,
                longitude,
                commentaire,
            }),
        });
    }

    /**
     * Récupérer les preuves d'une livraison
     */
    async getDeliveryProofs(livraisonId: number): Promise<ApiResponse<any[]>> {
        return this.request<any[]>(`/delivery-proof/livraison/${livraisonId}`);
    }

    /**
     * Marquer une livraison comme complétée avec vérification des preuves
     */
    async completeLivraison(
        livraisonId: number,
        requirePhoto: boolean = true
    ): Promise<ApiResponse<Livraison>> {
        return this.request<Livraison>(`/delivery-proof/livraison/${livraisonId}/complete`, {
            method: 'POST',
            body: JSON.stringify({
                require_photo: requirePhoto,
                require_signature: false,
                require_qr: false,
            }),
        });
    }

    /**
     * Récupérer les informations d'un livreur
     */
    async getLivreurById(id: number): Promise<ApiResponse<Livreur>> {
        return this.request<Livreur>(API_ENDPOINTS.LIVREUR_BY_ID(id));
    }

    /**
     * Vérifier la santé de l'API
     */
    async healthCheck(): Promise<ApiResponse<any>> {
        return this.request<any>('/health');
    }
}

// Export d'une instance singleton
export const apiService = new ApiService();
export default apiService;
