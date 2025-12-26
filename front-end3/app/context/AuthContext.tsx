import React, { createContext, useContext, useState, useEffect } from 'react';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { apiService, Livreur } from '../services/api.service';

interface AuthContextType {
    livreur: Livreur | null;
    isLoading: boolean;
    isAuthenticated: boolean;
    login: (email: string, password: string) => Promise<{ success: boolean; error?: string }>;
    logout: () => Promise<void>;
    refreshLivreur: () => Promise<void>;
}

const AuthContext = createContext<AuthContextType | undefined>(undefined);

const STORAGE_KEYS = {
    LIVREUR: '@delivery_app:livreur',
    TOKEN: '@delivery_app:token',
};

export function AuthProvider({ children }: { children: React.ReactNode }) {
    const [livreur, setLivreur] = useState<Livreur | null>(null);
    const [isLoading, setIsLoading] = useState(true);

    // Charger les informations du livreur au démarrage
    useEffect(() => {
        loadStoredLivreur();
    }, []);

    const loadStoredLivreur = async () => {
        try {
            const storedLivreur = await AsyncStorage.getItem(STORAGE_KEYS.LIVREUR);
            if (storedLivreur) {
                setLivreur(JSON.parse(storedLivreur));
            }
        } catch (error) {
            console.error('Erreur lors du chargement du livreur:', error);
        } finally {
            setIsLoading(false);
        }
    };

    const login = async (
        email: string,
        password: string
    ): Promise<{ success: boolean; error?: string }> => {
        try {
            setIsLoading(true);
            const response = await apiService.login(email, password);

            if (response.success && response.data) {
                const { livreur: livreurData, token } = response.data;

                // Sauvegarder les informations
                await AsyncStorage.setItem(STORAGE_KEYS.LIVREUR, JSON.stringify(livreurData));
                if (token) {
                    await AsyncStorage.setItem(STORAGE_KEYS.TOKEN, token);
                }

                setLivreur(livreurData);
                return { success: true };
            }

            return {
                success: false,
                error: response.error || 'Email ou mot de passe incorrect',
            };
        } catch (error: any) {
            return {
                success: false,
                error: error.message || 'Une erreur est survenue',
            };
        } finally {
            setIsLoading(false);
        }
    };

    const logout = async () => {
        try {
            await AsyncStorage.multiRemove([STORAGE_KEYS.LIVREUR, STORAGE_KEYS.TOKEN]);
            setLivreur(null);
        } catch (error) {
            console.error('Erreur lors de la déconnexion:', error);
        }
    };

    const refreshLivreur = async () => {
        if (!livreur) return;

        try {
            const response = await apiService.getLivreurById(livreur.id);
            if (response.success && response.data) {
                await AsyncStorage.setItem(STORAGE_KEYS.LIVREUR, JSON.stringify(response.data));
                setLivreur(response.data);
            }
        } catch (error) {
            console.error('Erreur lors du rafraîchissement du livreur:', error);
        }
    };

    return (
        <AuthContext.Provider
            value={{
                livreur,
                isLoading,
                isAuthenticated: !!livreur,
                login,
                logout,
                refreshLivreur,
            }}
        >
            {children}
        </AuthContext.Provider>
    );
}

export function useAuth() {
    const context = useContext(AuthContext);
    if (!context) {
        throw new Error('useAuth doit être utilisé à l\'intérieur d\'un AuthProvider');
    }
    return context;
}
