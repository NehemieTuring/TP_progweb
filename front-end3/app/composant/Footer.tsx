import React from "react";
import { View, TouchableOpacity, StyleSheet } from "react-native";
import { Ionicons } from "@expo/vector-icons";
import { Package } from "lucide-react-native";
import { useRouter, usePathname } from "expo-router";

export default function Footer() {
  const router = useRouter();
  const pathname = usePathname();

  const navItems = [
    { route: "/index2", icon: "cube-outline", id: "livraison" },
    { route: "/second/Historique", icon: "time-outline", id: "historique" },
    { route: "/second/Position", icon: "location-outline", id: "position" },
  ];

  const isActive = (route) => pathname === route;

  return (
    <View style={styles.footer}>
      {navItems.map((item) => {
        const active = isActive(item.route);

        return (
          <TouchableOpacity
            key={item.id}
            onPress={() => router.push(item.route)}
            style={styles.iconContainer}
          >
            <View style={[styles.iconWrapper, active && styles.activeCircle]}>
              {item.id === "livraison" ? (
                <Package size={32} color="white" />
              ) : (
                <Ionicons name={item.icon} size={32} color="white" />
              )}
            </View>
          </TouchableOpacity>
        );
      })}
    </View>
  );
}

const styles = StyleSheet.create({
  footer: {
    position: "absolute",
    bottom: 0,
    width: "100%",
    paddingVertical: 12,
    backgroundColor: "#87CEEB",
    flexDirection: "row",
    justifyContent: "space-around",
  },
  iconContainer: {
    alignItems: "center",
    justifyContent: "center",
  },
  iconWrapper: {
    width: 56,
    height: 56,
    borderRadius: 28,
    alignItems: "center",
    justifyContent: "center",
  },
  activeCircle: {
    backgroundColor: "#f97316",
  },
});
