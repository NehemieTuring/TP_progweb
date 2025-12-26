import {
  Camera,
  Clock,
  FileImage,
  MapPin,
  Package,
  QrCode,
  User,
  X,
} from "lucide-react-native";
import React, { useState } from "react";
import {
  Dimensions,
  Image,
  Modal,
  Platform,
  SafeAreaView,
  ScrollView,
  StatusBar,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from "react-native";
import Footer from "../composant/Footer";
import Header from "../composant/Header";

const { width, height } = Dimensions.get("window");
const isSmallScreen = width < 768;

export default function DeliveryApp() {
  const [deliveries] = useState([
    {
      id: 1,
      recipient: "Jean Dupont",
      time: "14:30",
      location: "Yaoundé, Bastos",
      article: "Smartphone Samsung",
      quantity: 1,
      cost: 350000,
      status: "livre",
      proof: {
        type: "photo",
        data: "https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400",
      },
    },
    {
      id: 2,
      recipient: "Marie Nguema",
      time: "15:45",
      location: "Yaoundé, Mvan",
      article: "Ordinateur portable",
      quantity: 1,
      cost: 450000,
      status: "livre",
      proof: {
        type: "qr",
        data: "QR-A7X9K2M",
      },
    },
  ]);

  const [selectedDelivery, setSelectedDelivery] = useState(null);
  const [showProof, setShowProof] = useState(null);

  return (
    <SafeAreaView style={styles.container}>
      <Header />
      <StatusBar barStyle="dark-content" backgroundColor="#f3f4f6" />

      <ScrollView
        style={styles.scrollView}
        contentContainerStyle={styles.contentContainer}
      >
        {deliveries.map((delivery) => (
          <View key={delivery.id} style={styles.deliveryCard}>
            <View style={styles.cardHeader}>
              <View style={styles.cardHeaderLeft}>
                <Package size={width * 0.05} color="#3b82f6" />
                <View style={{ flex: 1 }}>
                  <Text style={[styles.recipientName, { fontSize: width * 0.04 }]} numberOfLines={1}>
                    {delivery.recipient}
                  </Text>
                  <Text style={[styles.location, { fontSize: width * 0.03 }]} numberOfLines={1}>
                    {delivery.location}
                  </Text>
                </View>
              </View>

              <View style={styles.statusBadge}>
                <Text style={[styles.statusText, { fontSize: width * 0.025 }]}>Livré</Text>
              </View>
            </View>

            <View style={styles.cardButtons}>
              <TouchableOpacity
                style={[styles.button, styles.buttonBlue]}
                onPress={() => setSelectedDelivery(delivery)}
              >
                <Text style={[styles.buttonText, { fontSize: width * 0.035 }]}>Détails</Text>
              </TouchableOpacity>

              <TouchableOpacity
                style={[styles.button, styles.buttonOrange]}
                onPress={() => setShowProof(delivery)}
              >
                <FileImage size={width * 0.04} color="#fff" />
                <Text style={[styles.buttonText, { fontSize: width * 0.035 }]}>Preuve</Text>
              </TouchableOpacity>
            </View>
          </View>
        ))}
      </ScrollView>

      {/* MODAL DETAILS */}
      <Modal visible={!!selectedDelivery} transparent animationType="slide">
        <View style={styles.modalOverlay}>
          <View
            style={[
              styles.modalContent,
              isSmallScreen && styles.modalContentSmall,
            ]}
          >
            <View style={styles.modalHeader}>
              <Text style={[styles.modalTitle, { fontSize: width * 0.05 }]}>
                Détails de la livraison
              </Text>
              <TouchableOpacity onPress={() => setSelectedDelivery(null)}>
                <X size={width * 0.07} color="#6b7280" />
              </TouchableOpacity>
            </View>

            {selectedDelivery && (
              <ScrollView style={styles.modalBody}>
                {[
                  { icon: User, label: "Destinataire", value: selectedDelivery.recipient },
                  { icon: Clock, label: "Heure", value: selectedDelivery.time },
                  { icon: MapPin, label: "Localisation", value: selectedDelivery.location },
                ].map((item, idx) => (
                  <View key={idx} style={styles.detailRow}>
                    <item.icon size={width * 0.05} color="#3b82f6" />
                    <View style={styles.detailContent}>
                      <Text style={[styles.detailLabel, { fontSize: width * 0.03 }]}>{item.label}</Text>
                      <Text style={[styles.detailValue, { fontSize: width * 0.035 }]}>{item.value}</Text>
                    </View>
                  </View>
                ))}

                <TouchableOpacity
                  style={[styles.button, styles.buttonBlue, styles.buttonFull]}
                  onPress={() => setSelectedDelivery(null)}
                >
                  <Text style={[styles.buttonText, { fontSize: width * 0.035 }]}>Fermer</Text>
                </TouchableOpacity>
              </ScrollView>
            )}
          </View>
        </View>
      </Modal>

      {/* MODAL PREUVE */}
      <Modal visible={!!showProof} transparent animationType="slide">
        <View style={styles.modalOverlay}>
          <View
            style={[
              styles.modalContent,
              isSmallScreen && styles.modalContentSmall,
            ]}
          >
            <View style={styles.modalHeader}>
              <Text style={[styles.modalTitle, { fontSize: width * 0.05 }]}>
                Preuve de livraison
              </Text>
              <TouchableOpacity onPress={() => setShowProof(null)}>
                <X size={width * 0.07} color="#6b7280" />
              </TouchableOpacity>
            </View>

            {showProof && (
              <ScrollView style={styles.modalBody}>
                {showProof.proof.type === "photo" ? (
                  <>
                    <View style={styles.proofTypeHeader}>
                      <Camera size={width * 0.05} color="#9333ea" />
                      <Text style={[styles.proofTypeText, { fontSize: width * 0.04 }]}>
                        Photo de confirmation
                      </Text>
                    </View>
                    <Image
                      source={{ uri: showProof.proof.data }}
                      style={[styles.proofImage, { height: height * 0.3 }]}
                    />
                  </>
                ) : (
                  <>
                    <View style={styles.proofTypeHeader}>
                      <QrCode size={width * 0.05} color="#9333ea" />
                      <Text style={[styles.proofTypeText, { fontSize: width * 0.04 }]}>
                        Code QR scanné
                      </Text>
                    </View>
                    <View style={styles.qrContainer}>
                      <QrCode size={width * 0.12} color="#10b981" />
                      <Text style={[styles.qrCode, { fontSize: width * 0.035 }]}>
                        {showProof.proof.data}
                      </Text>
                    </View>
                  </>
                )}

                <TouchableOpacity
                  style={[styles.button, styles.buttonGreen, styles.buttonFull]}
                  onPress={() => setShowProof(null)}
                >
                  <Text style={[styles.buttonText, { fontSize: width * 0.035 }]}>Fermer</Text>
                </TouchableOpacity>
              </ScrollView>
            )}
          </View>
        </View>
      </Modal>

      <Footer />
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: "#f3f4f6" },
  scrollView: { flex: 1 },
  contentContainer: { padding: "4%" },

  deliveryCard: {
    backgroundColor: "white",
    borderRadius: 10,
    padding: "3%",
    marginBottom: "3%",
  },

  cardHeader: {
    flexDirection: "row",
    justifyContent: "space-between",
    marginBottom: "2%",
  },

  cardHeaderLeft: {
    flexDirection: "row",
    alignItems: "center",
    gap: 8,
    flex: 1,
  },

  recipientName: { fontWeight: "600" },
  location: { color: "#6b7280" },

 statusBadge: {
  backgroundColor: "#10b981",
  borderRadius: 6,
  paddingHorizontal: 6,
  paddingVertical: 0,
  fontSize: 12,
  height: 20, // optionnel
  justifyContent: "center", // pour centrer le texte verticalement
  alignItems: "center",     // centrer horizontalement
},
  statusText: { color: "white", fontWeight: "600" },

  cardButtons: { flexDirection: "row", gap: 8, marginTop: "2%" },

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

  buttonBlue: { backgroundColor: "#87CEEB" },
  buttonOrange: { backgroundColor: "#f97316" },
  buttonGreen: { backgroundColor: "#10b981" },
  buttonText: { color: "white", fontWeight: "600" },
  buttonFull: { width: "100%", flex: 0 },

  modalOverlay: {
    flex: 1,
    backgroundColor: "rgba(0,0,0,0.5)",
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
  modalContentSmall: { width: "95%", maxHeight: "90%" },

  modalHeader: {
    flexDirection: "row",
    justifyContent: "space-between",
    padding: "5%",
    borderBottomWidth: 1,
    borderBottomColor: "#e5e7eb",
  },
  modalTitle: { fontWeight: "bold" },

  modalBody: { padding: "5%" },

  detailRow: { flexDirection: "row", gap: 12, marginBottom: 16 },
  detailContent: { flex: 1 },
  detailLabel: { color: "#6b7280" },
  detailValue: { fontWeight: "500" },

  proofTypeHeader: { flexDirection: "row", alignItems: "center", gap: 8, marginBottom: 12 },
  proofTypeText: { fontWeight: "600", color: "#9333ea" },

  proofImage: { width: "100%", borderRadius: 12, marginBottom: 16 },

  qrContainer: {
    alignItems: "center",
    padding: 20,
    borderRadius: 12,
    borderWidth: 2,
    borderColor: "#10b981",
    marginBottom: 16,
  },
  qrCode: {
    color: "#10b981",
    fontFamily: Platform.OS === "ios" ? "Courier" : "monospace",
    marginTop: 8,
  },
});

