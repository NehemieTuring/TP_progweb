import React, { useRef, useState, useEffect } from "react";
import {
    View,
    StyleSheet,
    TouchableOpacity,
    Text,
    Alert,
    ActivityIndicator,
    Linking,
    Platform
} from "react-native";
import MapView, { Marker, Polyline, PROVIDER_GOOGLE } from "react-native-maps";
import MapViewDirections from "react-native-maps-directions";
import * as Location from "expo-location";
import { Ionicons } from "@expo/vector-icons";

// IMPORTANT: Remplacez par votre propre clé API Google Maps
// Vous pouvez obtenir une clé sur: https://console.cloud.google.com/
const GOOGLE_MAPS_API_KEY = "VOTRE_CLE_API_GOOGLE_MAPS";

interface DeliveryMapProps {
    destination: {
        address: string;
        latitude?: number;
        longitude?: number;
    };
    onClose?: () => void;
}

export default function DeliveryMap({ destination, onClose }: DeliveryMapProps) {
    const mapRef = useRef<MapView>(null);
    const [currentPosition, setCurrentPosition] = useState<{ latitude: number; longitude: number } | null>(null);
    const [destinationCoords, setDestinationCoords] = useState<{ latitude: number; longitude: number } | null>(null);
    const [loading, setLoading] = useState(true);
    const [distance, setDistance] = useState<string>("");
    const [duration, setDuration] = useState<string>("");

    useEffect(() => {
        getCurrentLocation();
        getDestinationCoordinates();
    }, []);

    const getCurrentLocation = async () => {
        try {
            const { status } = await Location.requestForegroundPermissionsAsync();

            if (status !== "granted") {
                Alert.alert(
                    "Permission refusée",
                    "L'application a besoin de votre localisation pour afficher l'itinéraire"
                );
                setLoading(false);
                return;
            }

            const location = await Location.getCurrentPositionAsync({
                accuracy: Location.Accuracy.High,
            });

            setCurrentPosition({
                latitude: location.coords.latitude,
                longitude: location.coords.longitude,
            });
        } catch (error) {
            console.error("Erreur de géolocalisation:", error);
            Alert.alert("Erreur", "Impossible d'obtenir votre position");
            setLoading(false);
        }
    };

    const getDestinationCoordinates = async () => {
        // Si les coordonnées sont déjà fournies
        if (destination.latitude && destination.longitude) {
            setDestinationCoords({
                latitude: destination.latitude,
                longitude: destination.longitude,
            });
            setLoading(false);
            return;
        }

        // Sinon, utiliser le geocoding pour obtenir les coordonnées depuis l'adresse
        try {
            const geocoded = await Location.geocodeAsync(destination.address);
            if (geocoded && geocoded.length > 0) {
                setDestinationCoords({
                    latitude: geocoded[0].latitude,
                    longitude: geocoded[0].longitude,
                });
            } else {
                // Coordonnées par défaut (Yaoundé centre) si le geocoding échoue
                setDestinationCoords({
                    latitude: 3.8480,
                    longitude: 11.5021,
                });
                Alert.alert(
                    "Information",
                    "Impossible de géolocaliser l'adresse exacte. Une position approximative est affichée."
                );
            }
        } catch (error) {
            console.error("Erreur de geocoding:", error);
            // Coordonnées par défaut
            setDestinationCoords({
                latitude: 3.8480,
                longitude: 11.5021,
            });
        } finally {
            setLoading(false);
        }
    };

    const handleDirectionsReady = (result: any) => {
        setDistance(result.distance.toFixed(2) + " km");
        setDuration(Math.ceil(result.duration) + " min");

        // Ajuster la vue pour afficher tout l'itinéraire
        mapRef.current?.fitToCoordinates(result.coordinates, {
            edgePadding: { top: 100, right: 50, bottom: 100, left: 50 },
            animated: true,
        });
    };

    const handleCenterOnUser = () => {
        if (currentPosition) {
            mapRef.current?.animateToRegion(
                {
                    ...currentPosition,
                    latitudeDelta: 0.01,
                    longitudeDelta: 0.01,
                },
                1000
            );
        }
    };

    const handleOpenInMaps = () => {
        if (!destinationCoords) return;

        const scheme = Platform.select({
            ios: "maps:0,0?q=",
            android: "geo:0,0?q=",
        });
        const latLng = `${destinationCoords.latitude},${destinationCoords.longitude}`;
        const label = destination.address;
        const url = Platform.select({
            ios: `${scheme}${label}@${latLng}`,
            android: `${scheme}${latLng}(${label})`,
        });

        if (url) {
            Linking.openURL(url);
        }
    };

    if (loading) {
        return (
            <View style={styles.loadingContainer}>
                <ActivityIndicator size="large" color="#87CEEB" />
                <Text style={styles.loadingText}>Chargement de la carte...</Text>
            </View>
        );
    }

    if (!currentPosition || !destinationCoords) {
        return (
            <View style={styles.errorContainer}>
                <Ionicons name="location-outline" size={64} color="#999" />
                <Text style={styles.errorText}>Impossible de charger l'itinéraire</Text>
                {onClose && (
                    <TouchableOpacity style={styles.closeButton} onPress={onClose}>
                        <Text style={styles.closeButtonText}>Fermer</Text>
                    </TouchableOpacity>
                )}
            </View>
        );
    }

    return (
        <View style={styles.container}>
            {/* En-tête */}
            <View style={styles.header}>
                <View style={styles.headerLeft}>
                    <Ionicons name="navigate" size={24} color="#87CEEB" />
                    <View style={styles.headerInfo}>
                        <Text style={styles.headerTitle}>Itinéraire</Text>
                        {distance && duration && (
                            <Text style={styles.headerSubtitle}>
                                {distance} • {duration}
                            </Text>
                        )}
                    </View>
                </View>
                {onClose && (
                    <TouchableOpacity onPress={onClose} style={styles.closeIconButton}>
                        <Ionicons name="close" size={28} color="#666" />
                    </TouchableOpacity>
                )}
            </View>

            {/* Carte */}
            <MapView
                ref={mapRef}
                provider={PROVIDER_GOOGLE}
                style={styles.map}
                initialRegion={{
                    latitude: currentPosition.latitude,
                    longitude: currentPosition.longitude,
                    latitudeDelta: 0.05,
                    longitudeDelta: 0.05,
                }}
                showsUserLocation
                showsMyLocationButton={false}
                showsCompass
            >
                {/* Marqueur de départ (position actuelle) */}
                <Marker
                    coordinate={currentPosition}
                    title="Ma position"
                    description="Vous êtes ici"
                    pinColor="blue"
                >
                    <View style={styles.currentMarker}>
                        <Ionicons name="person" size={20} color="white" />
                    </View>
                </Marker>

                {/* Marqueur de destination */}
                <Marker
                    coordinate={destinationCoords}
                    title="Destination"
                    description={destination.address}
                    pinColor="red"
                >
                    <View style={styles.destinationMarker}>
                        <Ionicons name="location" size={28} color="#ef4444" />
                    </View>
                </Marker>

                {/* Itinéraire avec MapViewDirections (si clé API fournie) */}
                {GOOGLE_MAPS_API_KEY !== "VOTRE_CLE_API_GOOGLE_MAPS" && (
                    <MapViewDirections
                        origin={currentPosition}
                        destination={destinationCoords}
                        apikey={GOOGLE_MAPS_API_KEY}
                        strokeWidth={4}
                        strokeColor="#f97316"
                        onReady={handleDirectionsReady}
                        onError={(error) => {
                            console.error("Erreur Directions:", error);
                            Alert.alert(
                                "Information",
                                "Impossible de tracer l'itinéraire. Une ligne droite est affichée."
                            );
                        }}
                    />
                )}

                {/* Ligne droite si pas d'API key */}
                {GOOGLE_MAPS_API_KEY === "VOTRE_CLE_API_GOOGLE_MAPS" && (
                    <Polyline
                        coordinates={[currentPosition, destinationCoords]}
                        strokeColor="#f97316"
                        strokeWidth={3}
                        lineDashPattern={[10, 5]}
                    />
                )}
            </MapView>

            {/* Informations sur la destination */}
            <View style={styles.destinationInfo}>
                <View style={styles.destinationHeader}>
                    <Ionicons name="location-sharp" size={20} color="#ef4444" />
                    <Text style={styles.destinationTitle}>Destination</Text>
                </View>
                <Text style={styles.destinationAddress}>{destination.address}</Text>
            </View>

            {/* Boutons d'action */}
            <View style={styles.actionButtons}>
                <TouchableOpacity
                    style={[styles.actionButton, styles.actionButtonSecondary]}
                    onPress={handleCenterOnUser}
                >
                    <Ionicons name="locate" size={20} color="#87CEEB" />
                    <Text style={styles.actionButtonTextSecondary}>Ma position</Text>
                </TouchableOpacity>

                <TouchableOpacity
                    style={[styles.actionButton, styles.actionButtonPrimary]}
                    onPress={handleOpenInMaps}
                >
                    <Ionicons name="navigate-circle" size={20} color="white" />
                    <Text style={styles.actionButtonText}>Ouvrir dans Maps</Text>
                </TouchableOpacity>
            </View>

            {/* Note sur la clé API */}
            {GOOGLE_MAPS_API_KEY === "VOTRE_CLE_API_GOOGLE_MAPS" && (
                <View style={styles.apiKeyWarning}>
                    <Ionicons name="information-circle" size={16} color="#f97316" />
                    <Text style={styles.apiKeyWarningText}>
                        Configurez une clé API Google Maps pour un itinéraire précis
                    </Text>
                </View>
            )}
        </View>
    );
}

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: "#fff",
    },

    loadingContainer: {
        flex: 1,
        justifyContent: "center",
        alignItems: "center",
        backgroundColor: "#fff",
    },

    loadingText: {
        marginTop: 16,
        fontSize: 16,
        color: "#666",
    },

    errorContainer: {
        flex: 1,
        justifyContent: "center",
        alignItems: "center",
        padding: 20,
        backgroundColor: "#fff",
    },

    errorText: {
        marginTop: 16,
        fontSize: 16,
        color: "#666",
        textAlign: "center",
    },

    header: {
        flexDirection: "row",
        alignItems: "center",
        justifyContent: "space-between",
        padding: 16,
        backgroundColor: "#fff",
        borderBottomWidth: 1,
        borderBottomColor: "#e0e0e0",
    },

    headerLeft: {
        flexDirection: "row",
        alignItems: "center",
        flex: 1,
    },

    headerInfo: {
        marginLeft: 12,
    },

    headerTitle: {
        fontSize: 18,
        fontWeight: "bold",
        color: "#333",
    },

    headerSubtitle: {
        fontSize: 14,
        color: "#666",
        marginTop: 2,
    },

    closeIconButton: {
        padding: 4,
    },

    map: {
        flex: 1,
    },

    currentMarker: {
        width: 40,
        height: 40,
        borderRadius: 20,
        backgroundColor: "#87CEEB",
        justifyContent: "center",
        alignItems: "center",
        borderWidth: 3,
        borderColor: "white",
    },

    destinationMarker: {
        width: 40,
        height: 40,
        justifyContent: "center",
        alignItems: "center",
    },

    destinationInfo: {
        backgroundColor: "#fff",
        padding: 16,
        borderTopWidth: 1,
        borderTopColor: "#e0e0e0",
    },

    destinationHeader: {
        flexDirection: "row",
        alignItems: "center",
        marginBottom: 8,
    },

    destinationTitle: {
        fontSize: 14,
        fontWeight: "600",
        color: "#666",
        marginLeft: 8,
    },

    destinationAddress: {
        fontSize: 16,
        color: "#333",
        fontWeight: "500",
    },

    actionButtons: {
        flexDirection: "row",
        padding: 16,
        paddingTop: 8,
        gap: 12,
        backgroundColor: "#fff",
    },

    actionButton: {
        flex: 1,
        flexDirection: "row",
        alignItems: "center",
        justifyContent: "center",
        padding: 12,
        borderRadius: 8,
        gap: 8,
    },

    actionButtonPrimary: {
        backgroundColor: "#87CEEB",
    },

    actionButtonSecondary: {
        backgroundColor: "#fff",
        borderWidth: 2,
        borderColor: "#87CEEB",
    },

    actionButtonText: {
        color: "#fff",
        fontSize: 14,
        fontWeight: "600",
    },

    actionButtonTextSecondary: {
        color: "#87CEEB",
        fontSize: 14,
        fontWeight: "600",
    },

    closeButton: {
        marginTop: 20,
        backgroundColor: "#87CEEB",
        paddingVertical: 12,
        paddingHorizontal: 32,
        borderRadius: 8,
    },

    closeButtonText: {
        color: "#fff",
        fontSize: 16,
        fontWeight: "600",
    },

    apiKeyWarning: {
        flexDirection: "row",
        alignItems: "center",
        backgroundColor: "#fff3cd",
        padding: 12,
        gap: 8,
    },

    apiKeyWarningText: {
        flex: 1,
        fontSize: 12,
        color: "#856404",
    },
});
