import React, { useState } from "react";
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  ScrollView,
  Modal,
  Image,
  Dimensions,
  SafeAreaView,
  Alert,
  ActivityIndicator,
} from "react-native";
import { Ionicons } from "@expo/vector-icons";
import * as ImagePicker from "expo-image-picker";
import * as Location from "expo-location";
import Footer from "./composant/Footer";
import Header from "./composant/Header";
import { Package } from "lucide-react-native";
import { apiService } from "./services/api.service";
import DeliveryMap from "./composant/DeliveryMap";


export default function DeliveryApp() {
  const [deliveries, setDeliveries] = useState([
    {
      id: 1,
      recipient: "Jean Dupont",
      time: "14:30",
      location: "Yaoundé, Bastos",
      article: "Smartphone Samsung",
      quantity: 1,
      cost: 350000,
      status: "en attente",
    },
    {
      id: 2,
      recipient: "Marie Nguema",
      time: "15:45",
      location: "Yaoundé, Mvan",
      article: "Ordinateur portable",
      quantity: 1,
      cost: 450000,
      status: "en attente",
    },
    {
      id: 3,
      recipient: "Paul Ebogo",
      time: "16:00",
      location: "Yaoundé, Odza",
      article: "Écouteurs sans fil",
      quantity: 2,
      cost: 45000,
      status: "en cours",
    },
  ]);

  const [selectedDelivery, setSelectedDelivery] = useState(null);
  const [statusMenu, setStatusMenu] = useState(null);
  const [selectedStatus, setSelectedStatus] = useState("");
  const [showConfirmation, setShowConfirmation] = useState(false);
  const [showCamera, setShowCamera] = useState(false);
  const [showQRScanner, setShowQRScanner] = useState(false);
  const [capturedImage, setCapturedImage] = useState(null);
  const [scannedQR, setScannedQR] = useState(null);
  const [isUploading, setIsUploading] = useState(false);
  const [showMap, setShowMap] = useState(false);

  const statusOptions = [
    { value: "en cours", label: "En cours de livraison", color: "#3b82f6" },
    { value: "echec", label: "Échec", color: "#ef4444" },
    { value: "livre", label: "Livré", color: "#10b981" },
  ];

  const getStatusColor = (status) => {
    switch (status) {
      case "en attente":
        return "#6b7280";
      case "en cours":
        return "#3b82f6";
      case "echec":
        return "#ef4444";
      case "livre":
        return "#10b981";
      default:
        return "#6b7280";
    }
  };

  const getStatusLabel = (status) => {
    switch (status) {
      case "en attente":
        return "En attente";
      case "en cours":
        return "En cours";
      case "echec":
        return "Échec";
      case "livre":
        return "Livré";
      default:
        return status;
    }
  };

  const handleStatusChange = (deliveryId, newStatus) => {
    if (newStatus === "livre") {
      setShowConfirmation(true);
    } else {
      confirmStatusChange(deliveryId, newStatus);
    }
  };

  const confirmStatusChange = (deliveryId, newStatus) => {
    setDeliveries(
      deliveries.map((d) => (d.id === deliveryId ? { ...d, status: newStatus } : d))
    );
    setStatusMenu(null);
    setSelectedStatus("");
    setShowConfirmation(false);
  };

  const handleConfirmationMethod = (method) => {
    if (method === "qr") {
      setShowConfirmation(false);
      setShowQRScanner(true);
    } else {
      setShowConfirmation(false);
      setShowCamera(true);
    }
  };

  const pickImage = async () => {
    const permissionResult = await ImagePicker.requestCameraPermissionsAsync();

    if (permissionResult.granted === false) {
      Alert.alert("Permission requise", "Vous devez autoriser l'accès à la caméra");
      return;
    }

    const result = await ImagePicker.launchCameraAsync({
      allowsEditing: true,
      aspect: [4, 3],
      quality: 0.8,
    });

    if (!result.canceled) {
      setCapturedImage(result.assets[0].uri);
    }
  };

  const confirmWithPhoto = async () => {
    if (!capturedImage) {
      Alert.alert("Erreur", "Veuillez d'abord capturer une photo");
      return;
    }

    setIsUploading(true);

    try {
      // Obtenir la géolocalisation (optionnel)
      let location = null;
      try {
        const { status } = await Location.requestForegroundPermissionsAsync();
        if (status === 'granted') {
          const loc = await Location.getCurrentPositionAsync({});
          location = {
            latitude: loc.coords.latitude,
            longitude: loc.coords.longitude,
          };
        }
      } catch (error) {
        console.log("Geolocation error:", error);
      }

      // Upload de la photo
      const response = await apiService.uploadPhotoProof(
        statusMenu,
        capturedImage,
        location?.latitude,
        location?.longitude,
        "Photo de preuve de livraison"
      );

      if (response.success) {
        // Marquer la livraison comme complétée
        const completeResponse = await apiService.completeLivraison(statusMenu, true);

        if (completeResponse.success) {
          Alert.alert(
            "Succès",
            "Preuve de livraison enregistrée et livraison marquée comme complétée !",
            [{ text: "OK" }]
          );
          confirmStatusChange(statusMenu, "livre");
          setShowCamera(false);
          setCapturedImage(null);
        } else {
          Alert.alert("Erreur", completeResponse.error || "Impossible de compléter la livraison");
        }
      } else {
        Alert.alert("Erreur", response.error || "Impossible d'uploader la photo");
      }
    } catch (error) {
      Alert.alert("Erreur", "Une erreur est survenue lors de l'upload");
      console.error("Upload error:", error);
    } finally {
      setIsUploading(false);
    }
  };

  const confirmWithQR = async () => {
    if (!scannedQR) {
      Alert.alert("Erreur", "Veuillez d'abord scanner un code QR");
      return;
    }

    setIsUploading(true);

    try {
      // Obtenir la géolocalisation (optionnel)
      let location = null;
      try {
        const { status } = await Location.requestForegroundPermissionsAsync();
        if (status === 'granted') {
          const loc = await Location.getCurrentPositionAsync({});
          location = {
            latitude: loc.coords.latitude,
            longitude: loc.coords.longitude,
          };
        }
      } catch (error) {
        console.log("Geolocation error:", error);
      }

      // Enregistrer le scan QR
      const response = await apiService.scanQRProof(
        statusMenu,
        scannedQR,
        location?.latitude,
        location?.longitude,
        "QR code scanné avec succès"
      );

      if (response.success) {
        // Marquer la livraison comme complétée
        const completeResponse = await apiService.completeLivraison(statusMenu, false);

        if (completeResponse.success) {
          Alert.alert(
            "Succès",
            "QR code validé et livraison marquée comme complétée !",
            [{ text: "OK" }]
          );
          confirmStatusChange(statusMenu, "livre");
          setShowQRScanner(false);
          setScannedQR(null);
        } else {
          Alert.alert("Erreur", completeResponse.error || "Impossible de compléter la livraison");
        }
      } else {
        Alert.alert("Erreur", response.error || "QR code invalide");
      }
    } catch (error) {
      Alert.alert("Erreur", "Une erreur est survenue lors de la validation");
      console.error("QR validation error:", error);
    } finally {
      setIsUploading(false);
    }
  };

  const simulateQRScan = () => {
    // Simuler un scan de QR code (à remplacer par un vrai scanner)
    const qrCode = `CMD-${Math.random().toString(36).substring(2, 10).toUpperCase()}`;
    setScannedQR(qrCode);
  };

  const { width } = Dimensions.get("window");
  const isSmallScreen = width < 768;

  return (
    <SafeAreaView style={styles.container}>
      <Header />
      <ScrollView style={styles.scrollView}>
        <View style={styles.contentContainer}>
          <View style={styles.deliveriesContainer}>
            {deliveries.map((delivery) => (
              <View key={delivery.id} style={styles.deliveryCard}>
                <View style={styles.cardHeader}>
                  <View style={styles.cardHeaderLeft}>
                    <Package size={20} color="#3b82f6" />
                    <View style={styles.cardHeaderInfo}>
                      <Text style={styles.recipientName}>{delivery.recipient}</Text>
                      <Text style={styles.location} numberOfLines={1}>
                        {delivery.location}
                      </Text>
                    </View>
                  </View>
                  <View
                    style={[
                      styles.statusBadge,
                      { backgroundColor: getStatusColor(delivery.status) },
                    ]}
                  >
                    <Text style={styles.statusText}>
                      {getStatusLabel(delivery.status)}
                    </Text>
                  </View>
                </View>

                <View style={styles.cardButtons}>
                  <TouchableOpacity
                    style={[styles.button, styles.buttonBlue]}
                    onPress={() => setSelectedDelivery(delivery)}
                  >
                    <Text style={styles.buttonText}>Détails</Text>
                  </TouchableOpacity>
                  <TouchableOpacity
                    style={[styles.button, styles.buttonOrange]}
                    onPress={() => setStatusMenu(delivery.id)}
                  >
                    <Text style={styles.buttonText}>Statut</Text>
                  </TouchableOpacity>
                </View>
              </View>
            ))}
          </View>
        </View>
      </ScrollView>

      {/* Modal Détails */}
      <Modal
        visible={selectedDelivery !== null}
        animationType="slide"
        transparent={true}
        onRequestClose={() => setSelectedDelivery(null)}
      >
        <View style={styles.modalOverlay}>
          <View style={[styles.modalContent, isSmallScreen && styles.modalContentSmall]}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Détails de la livraison</Text>
              <TouchableOpacity onPress={() => setSelectedDelivery(null)}>
                <Ionicons name="close" size={28} color="#6b7280" />
              </TouchableOpacity>
            </View>

            <ScrollView style={styles.modalBody}>
              {selectedDelivery && (
                <View style={styles.detailsContainer}>
                  <View style={styles.detailRow}>
                    <Ionicons name="person-outline" size={20} color="#3b82f6" />
                    <View style={styles.detailContent}>
                      <Text style={styles.detailLabel}>Destinataire</Text>
                      <Text style={styles.detailValue}>
                        {selectedDelivery.recipient}
                      </Text>
                    </View>
                  </View>

                  <View style={styles.detailRow}>
                    <Ionicons name="time-outline" size={20} color="#3b82f6" />
                    <View style={styles.detailContent}>
                      <Text style={styles.detailLabel}>Heure de livraison</Text>
                      <Text style={styles.detailValue}>{selectedDelivery.time}</Text>
                    </View>
                  </View>

                  <View style={styles.detailRow}>
                    <Ionicons name="location-outline" size={20} color="#3b82f6" />
                    <View style={styles.detailContent}>
                      <Text style={styles.detailLabel}>Localisation</Text>
                      <Text style={styles.detailValue}>
                        {selectedDelivery.location}
                      </Text>
                    </View>
                  </View>

                  <View style={styles.detailRow}>
                    <Ionicons name="cube-outline" size={20} color="#3b82f6" />
                    <View style={styles.detailContent}>
                      <Text style={styles.detailLabel}>Article</Text>
                      <Text style={styles.detailValue}>{selectedDelivery.article}</Text>
                    </View>
                  </View>

                  <View style={styles.detailRow}>
                    <View style={styles.detailIcon} />
                    <View style={styles.detailContent}>
                      <Text style={styles.detailLabel}>Quantité</Text>
                      <Text style={styles.detailValue}>
                        {selectedDelivery.quantity}
                      </Text>
                    </View>
                  </View>

                  <View style={styles.detailRow}>
                    <View style={styles.detailIcon} />
                    <View style={styles.detailContent}>
                      <Text style={styles.detailLabel}>Coût</Text>
                      <Text style={[styles.detailValue, styles.costValue]}>
                        {selectedDelivery.cost.toLocaleString()} FCFA
                      </Text>
                    </View>
                  </View>
                </View>
              )}

              <TouchableOpacity
                style={[styles.button, styles.buttonOrange, styles.buttonFull, { marginBottom: 12 }]}
                onPress={() => {
                  setShowMap(true);
                  setSelectedDelivery(null);
                }}
              >
                <Ionicons name="navigate" size={20} color="white" />
                <Text style={styles.buttonText}>Voir l'itinéraire</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={[styles.button, styles.buttonBlue, styles.buttonFull]}
                onPress={() => setSelectedDelivery(null)}
              >
                <Text style={styles.buttonText}>Fermer</Text>
              </TouchableOpacity>
            </ScrollView>
          </View>
        </View>
      </Modal>

      {/* Menu Statut */}
      <Modal
        visible={statusMenu !== null && !showConfirmation}
        animationType="slide"
        transparent={true}
        onRequestClose={() => {
          setStatusMenu(null);
          setSelectedStatus("");
        }}
      >
        <View style={styles.modalOverlay}>
          <View style={[styles.modalContent, isSmallScreen && styles.modalContentSmall]}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Changer le statut</Text>
              <TouchableOpacity
                onPress={() => {
                  setStatusMenu(null);
                  setSelectedStatus("");
                }}
              >
                <Ionicons name="close" size={28} color="#6b7280" />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              <View style={styles.statusOptions}>
                {statusOptions.map((option) => (
                  <TouchableOpacity
                    key={option.value}
                    style={[
                      styles.statusOption,
                      selectedStatus === option.value && styles.statusOptionSelected,
                    ]}
                    onPress={() => setSelectedStatus(option.value)}
                  >
                    <View
                      style={[
                        styles.radioButton,
                        selectedStatus === option.value && styles.radioButtonSelected,
                      ]}
                    >
                      {selectedStatus === option.value && (
                        <View style={styles.radioButtonInner} />
                      )}
                    </View>
                    <View
                      style={[
                        styles.statusIndicator,
                        { backgroundColor: option.color },
                      ]}
                    />
                    <Text style={styles.statusOptionText}>{option.label}</Text>
                  </TouchableOpacity>
                ))}
              </View>

              <TouchableOpacity
                style={[
                  styles.button,
                  styles.buttonBlue,
                  styles.buttonFull,
                  !selectedStatus && styles.buttonDisabled,
                ]}
                onPress={() => handleStatusChange(statusMenu, selectedStatus)}
                disabled={!selectedStatus}
              >
                <Text style={styles.buttonText}>Valider le statut</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* Confirmation de livraison */}
      <Modal
        visible={showConfirmation}
        animationType="slide"
        transparent={true}
        onRequestClose={() => setShowConfirmation(false)}
      >
        <View style={styles.modalOverlay}>
          <View style={[styles.modalContent, isSmallScreen && styles.modalContentSmall]}>
            <View style={styles.confirmationHeader}>
              <View style={styles.confirmationIconContainer}>
                <Ionicons name="checkmark" size={32} color="#10b981" />
              </View>
              <Text style={styles.modalTitle}>Confirmer la livraison</Text>
              <Text style={styles.confirmationSubtitle}>
                Choisissez une méthode de confirmation
              </Text>
            </View>

            <View style={styles.confirmationButtons}>
              <TouchableOpacity
                style={[styles.button, styles.buttonBlue, styles.buttonFull]}
                onPress={() => handleConfirmationMethod("qr")}
              >
                <Ionicons name="qr-code-outline" size={24} color="white" />
                <Text style={styles.buttonText}>Scanner le code QR</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={[styles.button, styles.buttonPurple, styles.buttonFull]}
                onPress={() => handleConfirmationMethod("photo")}
              >
                <Ionicons name="camera-outline" size={24} color="white" />
                <Text style={styles.buttonText}>Prendre une photo</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={[styles.button, styles.buttonGray, styles.buttonFull]}
                onPress={() => setShowConfirmation(false)}
              >
                <Text style={[styles.buttonText, styles.buttonTextGray]}>Annuler</Text>
              </TouchableOpacity>
            </View>
          </View>
        </View>
      </Modal>

      {/* Interface Caméra */}
      <Modal
        visible={showCamera}
        animationType="slide"
        transparent={true}
        onRequestClose={() => {
          setShowCamera(false);
          setCapturedImage(null);
        }}
      >
        <View style={styles.modalOverlay}>
          <View style={[styles.modalContent, isSmallScreen && styles.modalContentSmall]}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Prendre une photo</Text>
              <TouchableOpacity
                onPress={() => {
                  setShowCamera(false);
                  setCapturedImage(null);
                }}
              >
                <Ionicons name="close" size={28} color="#6b7280" />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              {!capturedImage ? (
                <View>
                  <View style={styles.cameraPreview}>
                    <Ionicons name="camera-outline" size={64} color="#9ca3af" />
                  </View>
                  <TouchableOpacity
                    style={[styles.button, styles.buttonBlue, styles.buttonFull]}
                    onPress={pickImage}
                  >
                    <Ionicons name="camera" size={20} color="white" />
                    <Text style={styles.buttonText}>Capturer la photo</Text>
                  </TouchableOpacity>
                </View>
              ) : (
                <View>
                  <Image
                    source={{ uri: capturedImage }}
                    style={styles.capturedImage}
                  />
                  <TouchableOpacity
                    style={[
                      styles.button,
                      styles.buttonGreen,
                      styles.buttonFull,
                      isUploading && styles.buttonDisabled
                    ]}
                    onPress={confirmWithPhoto}
                    disabled={isUploading}
                  >
                    {isUploading ? (
                      <>
                        <ActivityIndicator color="white" size="small" />
                        <Text style={styles.buttonText}> Upload en cours...</Text>
                      </>
                    ) : (
                      <Text style={styles.buttonText}>Confirmer la livraison</Text>
                    )}
                  </TouchableOpacity>
                  <TouchableOpacity
                    style={[
                      styles.button,
                      styles.buttonGray,
                      styles.buttonFull,
                      styles.buttonMarginTop,
                    ]}
                    onPress={() => setCapturedImage(null)}
                    disabled={isUploading}
                  >
                    <Text style={[styles.buttonText, styles.buttonTextGray]}>
                      Reprendre la photo
                    </Text>
                  </TouchableOpacity>
                </View>
              )}
            </View>
          </View>
        </View>
      </Modal>

      {/* Interface Scanner QR */}
      <Modal
        visible={showQRScanner}
        animationType="slide"
        transparent={true}
        onRequestClose={() => {
          setShowQRScanner(false);
          setScannedQR(null);
        }}
      >
        <View style={styles.modalOverlay}>
          <View style={[styles.modalContent, isSmallScreen && styles.modalContentSmall]}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Scanner le code QR</Text>
              <TouchableOpacity
                onPress={() => {
                  setShowQRScanner(false);
                  setScannedQR(null);
                }}
              >
                <Ionicons name="close" size={28} color="#6b7280" />
              </TouchableOpacity>
            </View>

            <View style={styles.modalBody}>
              {!scannedQR ? (
                <View>
                  <View style={styles.qrScanner}>
                    <Ionicons name="qr-code-outline" size={64} color="white" />
                    <View style={styles.scanFrame} />
                  </View>
                  <TouchableOpacity
                    style={[styles.button, styles.buttonBlue, styles.buttonFull]}
                    onPress={simulateQRScan}
                  >
                    <Ionicons name="qr-code" size={20} color="white" />
                    <Text style={styles.buttonText}>Simuler le scan (pour démo)</Text>
                  </TouchableOpacity>
                  <Text style={styles.qrHint}>
                    Positionnez le code QR dans le cadre
                  </Text>
                </View>
              ) : (
                <View>
                  <View style={styles.qrSuccess}>
                    <Ionicons name="checkmark-circle" size={48} color="#10b981" />
                    <Text style={styles.qrSuccessTitle}>
                      Code QR scanné avec succès!
                    </Text>
                    <Text style={styles.qrSuccessCode}>{scannedQR}</Text>
                  </View>
                  <TouchableOpacity
                    style={[
                      styles.button,
                      styles.buttonGreen,
                      styles.buttonFull,
                      isUploading && styles.buttonDisabled
                    ]}
                    onPress={confirmWithQR}
                    disabled={isUploading}
                  >
                    {isUploading ? (
                      <>
                        <ActivityIndicator color="white" size="small" />
                        <Text style={styles.buttonText}> Validation en cours...</Text>
                      </>
                    ) : (
                      <Text style={styles.buttonText}>Confirmer la livraison</Text>
                    )}
                  </TouchableOpacity>
                  <TouchableOpacity
                    style={[
                      styles.button,
                      styles.buttonGray,
                      styles.buttonFull,
                      styles.buttonMarginTop,
                    ]}
                    onPress={() => setScannedQR(null)}
                    disabled={isUploading}
                  >
                    <Text style={[styles.buttonText, styles.buttonTextGray]}>
                      Scanner à nouveau
                    </Text>
                  </TouchableOpacity>
                </View>
              )}
            </View>
          </View>
        </View>
      </Modal>

      {/* Modal Carte d'itinéraire */}
      <Modal
        visible={showMap}
        animationType="slide"
        onRequestClose={() => setShowMap(false)}
      >
        <DeliveryMap
          destination={{
            address: selectedDelivery?.location || "Destination",
            // Si vous avez les coordonnées dans vos données, ajoutez-les ici:
            // latitude: selectedDelivery?.latitude,
            // longitude: selectedDelivery?.longitude,
          }}
          onClose={() => setShowMap(false)}
        />
      </Modal>

      <Footer />
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: "#f3f4f6",
  },
  scrollView: {
    flex: 1,
  },
  contentContainer: {
    padding: "4%",
  },
  title: {
    fontSize: 24,
    fontWeight: "bold",
    color: "#1f2937",
    marginBottom: 16,
  },
  deliveriesContainer: {
    gap: 10,
  },
  deliveryCard: {
    backgroundColor: "white",
    borderRadius: 10,
    padding: 12,
    elevation: 2,
    shadowColor: "#000",
    shadowOffset: { width: 0, height: 1 },
    shadowOpacity: 0.08,
    shadowRadius: 3,
  },
  cardHeader: {
    flexDirection: "row",
    justifyContent: "space-between",
    alignItems: "flex-start",
    marginBottom: 10,
  },
  cardHeaderLeft: {
    flexDirection: "row",
    alignItems: "center",
    flex: 1,
    gap: 8,
  },
  cardHeaderInfo: {
    flex: 1,
  },
  recipientName: {
    fontSize: 15,
    fontWeight: "600",
    color: "#1f2937",
    marginBottom: 3,
  },
  location: {
    fontSize: 12,
    color: "#6b7280",
  },
  statusBadge: {
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 16,
  },
  statusText: {
    color: "white",
    fontSize: 10,
    fontWeight: "600",
  },
  cardButtons: {
    flexDirection: "row",
    gap: 8,
  },
  button: {
    flex: 1,
    paddingVertical: 10,
    paddingHorizontal: 12,
    borderRadius: 8,
    flexDirection: "row",
    alignItems: "center",
    justifyContent: "center",
    gap: 6,
  },
  buttonBlue: {
    backgroundColor: "#87CEEB",
  },
  buttonOrange: {
    backgroundColor: "#f97316",
  },
  buttonGreen: {
    backgroundColor: "#10b981",
  },
  buttonPurple: {
    backgroundColor: "#9333ea",
  },
  buttonGray: {
    backgroundColor: "#d1d5db",
  },
  buttonDisabled: {
    backgroundColor: "#d1d5db",
    opacity: 0.6,
  },
  buttonOrange: {
    backgroundColor: "#f97316",
    flexDirection: "row",
    gap: 8,
    alignItems: "center",
    justifyContent: "center",
  },
  buttonFull: {
    flex: 0,
    width: "100%",
  },
  buttonMarginTop: {
    marginTop: 10,
  },
  buttonText: {
    color: "white",
    fontSize: 13,
    fontWeight: "600",
  },
  buttonTextGray: {
    color: "#374151",
  },
  modalOverlay: {
    flex: 1,
    backgroundColor: "rgba(0, 0, 0, 0.5)",
    justifyContent: "center",
    alignItems: "center",
    padding: "4%",
  },
  modalContent: {
    backgroundColor: "white",
    borderRadius: 15,
    width: "90%",
    maxHeight: "85%",
  },
  modalContentSmall: {
    width: "95%",
    maxHeight: "90%",
  },
  modalHeader: {
    flexDirection: "row",
    justifyContent: "space-between",
    alignItems: "center",
    padding: 20,
    borderBottomWidth: 1,
    borderBottomColor: "#e5e7eb",
  },
  modalTitle: {
    fontSize: 22,
    fontWeight: "bold",
    color: "#1f2937",
  },
  modalBody: {
    padding: 20,
  },
  detailsContainer: {
    marginBottom: 20,
  },
  detailRow: {
    flexDirection: "row",
    alignItems: "flex-start",
    marginBottom: 20,
    gap: 12,
  },
  detailIcon: {
    width: 20,
  },
  detailContent: {
    flex: 1,
  },
  detailLabel: {
    fontSize: 12,
    color: "#6b7280",
    marginBottom: 4,
  },
  detailValue: {
    fontSize: 15,
    color: "#1f2937",
    fontWeight: "500",
  },
  costValue: {
    color: "#10b981",
  },
  statusOptions: {
    marginBottom: 20,
    gap: 12,
  },
  statusOption: {
    flexDirection: "row",
    alignItems: "center",
    padding: 16,
    borderWidth: 1,
    borderColor: "#e5e7eb",
    borderRadius: 8,
    gap: 12,
  },
  statusOptionSelected: {
    backgroundColor: "#f3f4f6",
    borderColor: "#3b82f6",
  },
  radioButton: {
    width: 20,
    height: 20,
    borderRadius: 10,
    borderWidth: 2,
    borderColor: "#d1d5db",
    justifyContent: "center",
    alignItems: "center",
  },
  radioButtonSelected: {
    borderColor: "#3b82f6",
  },
  radioButtonInner: {
    width: 10,
    height: 10,
    borderRadius: 5,
    backgroundColor: "#3b82f6",
  },
  statusIndicator: {
    width: 12,
    height: 12,
    borderRadius: 6,
  },
  statusOptionText: {
    fontSize: 15,
    fontWeight: "500",
    color: "#1f2937",
    flex: 1,
  },
  confirmationHeader: {
    padding: 20,
    alignItems: "center",
  },
  confirmationIconContainer: {
    width: 64,
    height: 64,
    borderRadius: 32,
    backgroundColor: "#d1fae5",
    justifyContent: "center",
    alignItems: "center",
    marginBottom: 16,
  },
  confirmationSubtitle: {
    fontSize: 14,
    color: "#6b7280",
    marginTop: 8,
    textAlign: "center",
  },
  confirmationButtons: {
    padding: 20,
    gap: 12,
  },
  cameraPreview: {
    backgroundColor: "#e5e7eb",
    borderRadius: 12,
    height: 250,
    justifyContent: "center",
    alignItems: "center",
    marginBottom: 16,
  },
  capturedImage: {
    width: "100%",
    height: 300,
    borderRadius: 12,
    marginBottom: 16,
  },
  qrScanner: {
    backgroundColor: "#1f2937",
    borderRadius: 12,
    height: 250,
    justifyContent: "center",
    alignItems: "center",
    marginBottom: 16,
    position: "relative",
    overflow: "hidden",
  },
  scanFrame: {
    position: "absolute",
    borderWidth: 4,
    borderColor: "#3b82f6",
    borderRadius: 12,
    width: "60%",
    height: "60%",
  },
  qrHint: {
    fontSize: 13,
    color: "#6b7280",
    textAlign: "center",
    marginTop: 10,
  },
  qrSuccess: {
    backgroundColor: "#d1fae5",
    borderWidth: 2,
    borderColor: "#10b981",
    borderRadius: 12,
    padding: 24,
    alignItems: "center",
    marginBottom: 16,
  },
  qrSuccessTitle: {
    fontSize: 16,
    fontWeight: "600",
    color: "#065f46",
    marginTop: 8,
    marginBottom: 4,
  },
  qrSuccessCode: {
    fontSize: 13,
    color: "#10b981",
    fontFamily: "monospace",
  },
});