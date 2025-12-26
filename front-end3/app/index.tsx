import React, { useState } from "react";
import { View, Text, TextInput, TouchableOpacity, StyleSheet, Alert, ActivityIndicator } from "react-native";
import { Package } from "lucide-react-native";
import { useRouter } from "expo-router";
import { useAuth } from "./context/AuthContext";

export default function LoginScreen() {
  const router = useRouter();
  const { login, isLoading } = useAuth();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");

  const handleLogin = async () => {
    if (!email || !password) {
      Alert.alert("Erreur", "Veuillez remplir tous les champs");
      return;
    }

    const result = await login(email, password);

    if (result.success) {
      // Rediriger vers la page principale
      router.push("/index2");
    } else {
      Alert.alert("Erreur de connexion", result.error || "Email ou mot de passe incorrect");
    }
  };

  return (
    <View style={styles.container}>
      <View style={styles.card}>
        <View style={styles.header}>
          <View style={styles.logoCircle}>
            <Package size={32} color="white" />
          </View>
          <Text style={styles.title}>Delivery Pro</Text>
          <Text style={styles.subtitle}>Gestion de livraisons</Text>
        </View>

        <View style={styles.form}>
          <Text>Email</Text>
          <TextInput
            style={styles.input}
            placeholder="livreur@example.com"
            value={email}
            onChangeText={setEmail}
            keyboardType="email-address"
            autoCapitalize="none"
            editable={!isLoading}
          />

          <Text>Mot de passe</Text>
          <TextInput
            style={styles.input}
            placeholder="••••••••"
            value={password}
            onChangeText={setPassword}
            secureTextEntry
            editable={!isLoading}
          />

          <TouchableOpacity
            style={[styles.button, isLoading && styles.buttonDisabled]}
            onPress={handleLogin}
            disabled={isLoading}
          >
            {isLoading ? (
              <ActivityIndicator color="white" />
            ) : (
              <Text style={styles.buttonText}>Se connecter</Text>
            )}
          </TouchableOpacity>

          <Text style={styles.hint}>
            Astuce: jean.mbarga@delivery.cm / password123
          </Text>
        </View>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, justifyContent: "center", alignItems: "center", backgroundColor: "#87CEEB" },
  card: { width: "90%", backgroundColor: "white", borderRadius: 24, padding: 20 },
  header: { alignItems: "center", marginBottom: 20 },
  logoCircle: { width: 64, height: 64, backgroundColor: "#87CEEB", borderRadius: 16, justifyContent: "center", alignItems: "center", marginBottom: 8 },
  title: { fontSize: 24, fontWeight: "bold" },
  subtitle: { fontSize: 14, color: "#6B7280" },
  form: { width: "100%" },
  input: { borderWidth: 1, borderColor: "#D1D5DB", borderRadius: 16, padding: 12, marginVertical: 8 },
  button: { backgroundColor: "#87CEEB", borderRadius: 16, padding: 16, marginTop: 16 },
  buttonDisabled: { opacity: 0.6 },
  buttonText: { color: "white", fontWeight: "bold", textAlign: "center" },
  hint: { fontSize: 12, color: "#6B7280", textAlign: "center", marginTop: 12 },
});
