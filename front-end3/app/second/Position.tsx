import React, { useRef, useState } from "react";
import { View, StyleSheet, TouchableOpacity, Text, Modal, FlatList, Alert } from "react-native";
import MapView, { Marker, Polyline } from "react-native-maps";
import * as Location from "expo-location";
import Header from "../composant/Header";
import Footer from "../composant/Footer";

const FOOTER_HEIGHT = 70;

// IMPORTANT: Remplacez par votre propre clé API Google Maps
const GOOGLE_MAPS_API_KEY = "VOTRE_CLE_API_GOOGLE_MAPS";

// Liste de destinations prédéfinies
const DESTINATIONS = [
  { id: "1", name: "Marché Central", latitude: 3.8667, longitude: 11.5167 },
  { id: "2", name: "Monument de la Réunification", latitude: 3.8560, longitude: 11.5184 },
  { id: "3", name: "Musée National", latitude: 3.8590, longitude: 11.5220 },
  { id: "4", name: "Cathédrale Notre-Dame", latitude: 3.8650, longitude: 11.5180 },
  { id: "5", name: "Palais des Congrès", latitude: 3.8470, longitude: 11.5030 },
];

export default function GeoPage() {
  const mapRef = useRef<MapView>(null);
  const [position, setPosition] = useState<{ latitude: number; longitude: number } | null>(null);
  const [showModal, setShowModal] = useState(false);
  const [selectedDestination, setSelectedDestination] = useState<any>(null);
  const [routeCoordinates, setRouteCoordinates] = useState<any[]>([]);
  const [loading, setLoading] = useState(false);

  const handleMyPosition = async () => {
    const { status } = await Location.requestForegroundPermissionsAsync();

    if (status !== "granted") {
      return;
    }

    const location = await Location.getCurrentPositionAsync({});
    const coords = {
      latitude: location.coords.latitude,
      longitude: location.coords.longitude,
    };

    setPosition(coords);

    mapRef.current?.animateToRegion(
      {
        ...coords,
        latitudeDelta: 0.01,
        longitudeDelta: 0.01,
      },
      1000
    );
  };

  const handleItineraireClick = async () => {
    if (!position) {
      const { status } = await Location.requestForegroundPermissionsAsync();
      if (status === "granted") {
        const location = await Location.getCurrentPositionAsync({});
        const coords = {
          latitude: location.coords.latitude,
          longitude: location.coords.longitude,
        };
        setPosition(coords);
      }
    }
    
    setShowModal(true);
  };

  // Fonction pour décoder le polyline encodé de Google
  const decodePolyline = (encoded: string) => {
    const points: any[] = [];
    let index = 0;
    const len = encoded.length;
    let lat = 0;
    let lng = 0;

    while (index < len) {
      let b;
      let shift = 0;
      let result = 0;
      do {
        b = encoded.charAt(index++).charCodeAt(0) - 63;
        result |= (b & 0x1f) << shift;
        shift += 5;
      } while (b >= 0x20);
      const dlat = (result & 1) !== 0 ? ~(result >> 1) : result >> 1;
      lat += dlat;

      shift = 0;
      result = 0;
      do {
        b = encoded.charAt(index++).charCodeAt(0) - 63;
        result |= (b & 0x1f) << shift;
        shift += 5;
      } while (b >= 0x20);
      const dlng = (result & 1) !== 0 ? ~(result >> 1) : result >> 1;
      lng += dlng;

      points.push({
        latitude: lat / 1e5,
        longitude: lng / 1e5,
      });
    }

    return points;
  };

  // Fonction pour obtenir l'itinéraire via Google Directions API
  const getDirections = async (origin: any, destination: any) => {
    try {
      setLoading(true);
      
      const originStr = `${origin.latitude},${origin.longitude}`;
      const destStr = `${destination.latitude},${destination.longitude}`;
      
      const url = `https://maps.googleapis.com/maps/api/directions/json?origin=${originStr}&destination=${destStr}&key=${GOOGLE_MAPS_API_KEY}&mode=driving`;
      
      const response = await fetch(url);
      const data = await response.json();

      if (data.status === "OK" && data.routes.length > 0) {
        const route = data.routes[0];
        const encodedPolyline = route.overview_polyline.points;
        const coordinates = decodePolyline(encodedPolyline);
        
        setRouteCoordinates(coordinates);
        
        // Ajuster la vue de la carte pour afficher tout l'itinéraire
        mapRef.current?.fitToCoordinates(coordinates, {
          edgePadding: { top: 100, right: 50, bottom: 100, left: 50 },
          animated: true,
        });
      } else {
        Alert.alert(
          "Erreur",
          "Impossible de trouver un itinéraire. Vérifiez votre clé API Google Maps."
        );
      }
    } catch (error) {
      console.error("Erreur lors de la récupération de l'itinéraire:", error);
      Alert.alert("Erreur", "Impossible de récupérer l'itinéraire");
    } finally {
      setLoading(false);
    }
  };

  const handleDestinationSelect = async (destination: any) => {
    if (!position) {
      setShowModal(false);
      Alert.alert("Erreur", "Position actuelle non disponible");
      return;
    }

    setSelectedDestination(destination);
    setShowModal(false);

    // Obtenir l'itinéraire réel via Google Directions API
    await getDirections(position, destination);
  };

  const renderDestinationItem = ({ item }: any) => (
    <TouchableOpacity
      style={styles.destinationItem}
      onPress={() => handleDestinationSelect(item)}
      disabled={loading}
    >
      <Text style={styles.destinationName}>{item.name}</Text>
      <Text style={styles.destinationCoords}>
        {item.latitude.toFixed(4)}, {item.longitude.toFixed(4)}
      </Text>
    </TouchableOpacity>
  );

  return (
    <View style={styles.container}>
      <Header />

      <View style={styles.content}>
        {/* Carte */}
        <View style={styles.frame}>
          <MapView
            ref={mapRef}
            style={styles.map}
            initialRegion={{
              latitude: 3.8480,
              longitude: 11.5021,
              latitudeDelta: 0.05,
              longitudeDelta: 0.05,
            }}
          >
            {/* Marqueur de ma position */}
            {position && (
              <Marker 
                coordinate={position} 
                title="Ma position"
                pinColor="blue"
              />
            )}
            
            {/* Marqueur de la destination */}
            {selectedDestination && (
              <Marker
                coordinate={{
                  latitude: selectedDestination.latitude,
                  longitude: selectedDestination.longitude,
                }}
                title={selectedDestination.name}
                pinColor="red"
              />
            )}
            
            {/* Ligne d'itinéraire avec routes réelles */}
            {routeCoordinates.length > 0 && (
              <Polyline
                coordinates={routeCoordinates}
                strokeColor="#f97316"
                strokeWidth={4}
              />
            )}
          </MapView>
        </View>

        {/* Boutons */}
        <View style={styles.buttonsContainer}>
          <TouchableOpacity style={styles.button} onPress={handleMyPosition}>
            <Text style={styles.buttonText}>Ma position</Text>
          </TouchableOpacity>

          <TouchableOpacity 
            style={[styles.button2, loading && styles.buttonDisabled]} 
            onPress={handleItineraireClick}
            disabled={loading}
          >
            <Text style={styles.buttonText}>
              {loading ? "Chargement..." : "Itinéraire"}
            </Text>
          </TouchableOpacity>
        </View>
      </View>

      {/* Modal pour la liste des destinations */}
      <Modal
        visible={showModal}
        animationType="slide"
        transparent={true}
        onRequestClose={() => setShowModal(false)}
      >
        <View style={styles.modalContainer}>
          <View style={styles.modalContent}>
            <Text style={styles.modalTitle}>Choisir une destination</Text>
            
            {!position && (
              <Text style={styles.warningText}>
                Veuillez d'abord obtenir votre position
              </Text>
            )}
            
            <FlatList
              data={DESTINATIONS}
              renderItem={renderDestinationItem}
              keyExtractor={(item) => item.id}
              style={styles.destinationList}
            />
            
            <TouchableOpacity
              style={styles.closeButton}
              onPress={() => setShowModal(false)}
            >
              <Text style={styles.closeButtonText}>Fermer</Text>
            </TouchableOpacity>
          </View>
        </View>
      </Modal>

      <Footer />
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1 },

  content: { flex: 1, paddingBottom: FOOTER_HEIGHT },

  frame: { flex: 1 },

  map: { flex: 1 },

  buttonsContainer: {
    flexDirection: "row",
    justifyContent: "space-around",
    padding: 12,
    backgroundColor: "#ffffff",
  },

  button: {
    backgroundColor: "#87CEEB",
    paddingVertical: 10,
    paddingHorizontal: 50,
    borderRadius: 8,
  },

  button2: {
    backgroundColor: "#f97316",
    paddingVertical: 10,
    paddingHorizontal: 50,
    borderRadius: 8,
  },

  buttonDisabled: {
    backgroundColor: "#fca870",
    opacity: 0.7,
  },

  buttonText: { color: "#fff", fontWeight: "600" },

  modalContainer: {
    flex: 1,
    justifyContent: "flex-end",
    backgroundColor: "rgba(0, 0, 0, 0.5)",
  },

  modalContent: {
    backgroundColor: "#fff",
    borderTopLeftRadius: 20,
    borderTopRightRadius: 20,
    padding: 20,
    maxHeight: "70%",
  },

  modalTitle: {
    fontSize: 20,
    fontWeight: "bold",
    marginBottom: 15,
    textAlign: "center",
  },

  warningText: {
    color: "#f97316",
    textAlign: "center",
    marginBottom: 10,
    fontStyle: "italic",
  },

  destinationList: {
    maxHeight: 400,
  },

  destinationItem: {
    padding: 15,
    borderBottomWidth: 1,
    borderBottomColor: "#e0e0e0",
  },

  destinationName: {
    fontSize: 16,
    fontWeight: "600",
    color: "#333",
  },

  destinationCoords: {
    fontSize: 12,
    color: "#666",
    marginTop: 5,
  },

  closeButton: {
    backgroundColor: "#e0e0e0",
    padding: 15,
    borderRadius: 8,
    marginTop: 15,
  },

  closeButtonText: {
    textAlign: "center",
    fontSize: 16,
    fontWeight: "600",
    color: "#333",
  },
});