import React from "react";
import {
  View,
  Text,
  StyleSheet,
  TouchableOpacity,
  Modal,
  FlatList,
  Dimensions,
} from "react-native";
import { Ionicons } from "@expo/vector-icons";
import { usePathname, useRouter } from "expo-router";
import { useNotifications } from "../context/NotificationContext";

const { width, height } = Dimensions.get("window");
const wp = (p: number) => (width * p) / 100;
const hp = (p: number) => (height * p) / 100;

export default function Header() {
  const pathname = usePathname();
  const router = useRouter();

  const pageName =
    pathname === "/index2" ? "Mes Livraisons" : pathname.split("/").pop();

  const {
    modalVisible,
    notifications,
    openNotifications,
    closeNotifications,
    markAsSeen,
  } = useNotifications();

  return (
    <View style={styles.header}>
      <Text style={styles.title}>{pageName}</Text>

      <View style={styles.iconGroup}>
        <TouchableOpacity
          style={styles.iconButton}
          onPress={openNotifications}
        >
          <Ionicons name="notifications-outline" size={28} color="white" />
          {notifications.length > 0 && (
            <View style={styles.notificationDot} />
          )}
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.profileIcon}
          onPress={() => router.push("/second/profile")}
        >
          <Ionicons name="person-circle-outline" size={28} color="white" />
        </TouchableOpacity>
      </View>

      <Modal
        animationType="slide"
        transparent
        visible={modalVisible}
        onRequestClose={closeNotifications}
      >
        <View style={styles.modalOverlay}>
          <View style={styles.modalContent}>
            <View style={styles.modalHeader}>
              <Text style={styles.modalTitle}>Notifications</Text>
              <TouchableOpacity onPress={closeNotifications}>
                <Ionicons name="close-outline" size={28} color="#111827" />
              </TouchableOpacity>
            </View>

            {notifications.length === 0 ? (
              <Text style={{ textAlign: "center", marginTop: hp(2) }}>
                Aucune notification
              </Text>
            ) : (
              <FlatList
                data={notifications}
                keyExtractor={(item) => item.id}
                renderItem={({ item }) => (
                  <View style={styles.notificationItem}>
                    <Text style={styles.notificationText}>{item.text}</Text>
                    <TouchableOpacity
                      style={styles.seenButton}
                      onPress={() => markAsSeen(item.id)}
                    >
                      <Text style={{ color: "#fff" }}>Vue</Text>
                    </TouchableOpacity>
                  </View>
                )}
              />
            )}
          </View>
        </View>
      </Modal>
    </View>
  );
}


const styles = StyleSheet.create({
  header: {
    width: "100%",
    height: 90,
    paddingTop: 35,
    backgroundColor: "#87CEEB",
    flexDirection: "row",
    alignItems: "center",
    justifyContent: "space-between",
    paddingHorizontal: 15,
  },
  title: {
    color: "white",
    fontSize: 24,
    fontWeight: "bold",
  },
  iconGroup: {
    flexDirection: "row",
    alignItems: "center",
  },
  profileIcon: {
    backgroundColor: "#f97316",
    borderRadius: 10,
    padding: 4,
    marginLeft: 10,
  },
  iconButton: {
    marginRight: 5,
  },
  notificationDot: {
    position: "absolute",
    top: -2,
    right: -2,
    width: 10,
    height: 10,
    borderRadius: 5,
    backgroundColor: "orange",
    borderWidth: 1,
    borderColor: "white",
  },
  modalOverlay: {
    flex: 1,
    backgroundColor: "rgba(0,0,0,0.3)",
    justifyContent: "center",
    alignItems: "center",
  },
  modalContent: {
    width: wp(90),
    maxHeight: hp(70),
    backgroundColor: "#fff",
    borderRadius: wp(4),
    padding: wp(4),
  },
  modalHeader: {
    flexDirection: "row",
    justifyContent: "space-between",
    alignItems: "center",
    marginBottom: hp(2),
  },
  modalTitle: {
    fontSize: 18,
    fontWeight: "bold",
  },
  notificationItem: {
    flexDirection: "row",
    justifyContent: "space-between",
    alignItems: "center",
    paddingVertical: hp(1),
    borderBottomWidth: 1,
    borderBottomColor: "#E5E7EB",
  },
  notificationText: {
    flex: 1,
    marginRight: wp(2),
  },
  seenButton: {
    backgroundColor: "#2563EB",
    paddingHorizontal: wp(3),
    paddingVertical: hp(0.5),
    borderRadius: wp(2),
  },
});
