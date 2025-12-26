import React from 'react';
import {
  View,
  Text,
  ScrollView,
  TouchableOpacity,
  StyleSheet,
  Dimensions,
  SafeAreaView,
} from 'react-native';
import {
  TrendingUp,
  CheckCircle,
  Clock,
  Package,
  User,
  Bell,
  ArrowLeft,
  LogOut,
  ChevronRight,
} from 'lucide-react-native';
import { useRouter } from "expo-router";
import { useNotifications } from "../context/NotificationContext";



const { width, height } = Dimensions.get('window');

// Fonction pour rendre les dimensions responsives
const wp = (percentage) => (width * percentage) / 100;
const hp = (percentage) => (height * percentage) / 100;
const fs = (size) => Math.sqrt(width * height) * (size / 100);

export default function DeliveryProfile() {
  const router = useRouter();
  const { openNotifications } = useNotifications();

  const handleLogout = () => {
    router.push("/"); // chemin vers la page de connexion
  };

  return (
    <SafeAreaView style={styles.container}>
      <ScrollView
        style={styles.scrollView}
        contentContainerStyle={styles.scrollContent}
        showsVerticalScrollIndicator={false}
      >
        {/* Header */}
        <View style={styles.header}>
          <Text style={styles.headerTitle}>Mon Profil</Text>

          {/* Profile Card */}
          <View style={styles.profileCard}>
            <View style={styles.avatarContainer}>
              <User color="#2563EB" size={wp(8)} strokeWidth={2} />
            </View>
            <View style={styles.profileInfo}>
              <Text style={styles.profileName}>Thomas Nguema</Text>
              <Text style={styles.profileRole}>Livreur professionnel</Text>
              <Text style={styles.profileId}>ID: LIV-2025-001</Text>
            </View>
          </View>
        </View>

        {/* Main Content */}
        <View style={styles.mainContent}>
          {/* Statistics Section */}
          <Text style={styles.sectionTitle}>STATISTIQUES</Text>

          <View style={styles.statsGrid}>
            <View style={[styles.statCard, styles.statCardGreen]}>
              <TrendingUp color="#16A34A" size={wp(6)} strokeWidth={2} />
              <Text style={styles.statNumber}>156</Text>
              <Text style={styles.statLabel}>Livraisons totales</Text>
            </View>

            <View style={[styles.statCard, styles.statCardRed]}>
              <Package color="#DC2626" size={wp(6)} strokeWidth={2} />
              <Text style={styles.statNumber}>2</Text>
              <Text style={styles.statLabel}>Non livré</Text>
            </View>

            <View style={[styles.statCard, styles.statCardOrange]}>
              <Clock color="#EA580C" size={wp(6)} strokeWidth={2} />
              <Text style={styles.statNumber}>5</Text>
              <Text style={styles.statLabel}>Livraisons en cours</Text>
            </View>

            <View style={[styles.statCard, styles.statCardBlue]}>
              <CheckCircle color="#2563EB" size={wp(6)} strokeWidth={2} />
              <Text style={styles.statNumber}>149</Text>
              <Text style={styles.statLabel}>Livré</Text>
            </View>
          </View>

          {/* Settings Section */}
          <Text style={styles.sectionTitle}>PARAMÈTRES</Text>

          <View style={styles.settingsContainer}>
            <TouchableOpacity style={styles.settingButton}>
              <View style={styles.settingLeft}>
                <User color="#4B5563" size={wp(5)} strokeWidth={2} />
                <Text style={styles.settingText}>Informations personnelles</Text>
              </View>
              <ChevronRight color="#9CA3AF" size={wp(5)} strokeWidth={2} />
            </TouchableOpacity>

            <TouchableOpacity 
            style={styles.settingButton}
            onPress={openNotifications}
            >
              <View style={styles.settingLeft}>
                <Bell color="#4B5563" size={wp(5)} strokeWidth={2} />
                <Text style={styles.settingText}>Notifications</Text>
              </View>
              <ChevronRight color="#9CA3AF" size={wp(5)} strokeWidth={2} />
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.settingButton}
              onPress={() => router.push("/index2")} // page de retour
            >
              <View style={styles.settingLeft}>
                <ArrowLeft color="#4B5563" size={wp(5)} strokeWidth={2} />
                <Text style={styles.settingText}>Retour</Text>
              </View>
              <ChevronRight color="#9CA3AF" size={wp(5)} strokeWidth={2} />
            </TouchableOpacity>
          </View>

          {/* Logout Button */}
          <TouchableOpacity
            style={styles.logoutButton}
            onPress={handleLogout}
          >
            <LogOut color="#DC2626" size={wp(5)} strokeWidth={2} />
            <Text style={styles.logoutText}>Déconnexion</Text>
          </TouchableOpacity>
        </View>
      </ScrollView>
    </SafeAreaView>
  );
}

// styles identiques à ton précédent code
const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#87CEEB' },
  scrollView: { flex: 1 },
  scrollContent: { flexGrow: 1, paddingBottom: hp(3) },
  header: { backgroundColor: '#87CEEB', paddingHorizontal: wp(5), paddingTop: hp(2), paddingBottom: hp(2) },
  headerTitle: { color: '#FFFFFF', fontSize: 24, fontWeight: 'bold', marginBottom: hp(3) },
  profileCard: { backgroundColor: '#3B82F6', borderRadius: wp(5), padding: wp(5), flexDirection: 'row', alignItems: 'center', marginBottom: hp(2) },
  avatarContainer: { width: wp(16), height: wp(16), backgroundColor: '#FFFFFF', borderRadius: wp(8), justifyContent: 'center', alignItems: 'center', marginRight: wp(4) },
  profileInfo: { flex: 1 },
  profileName: { color: '#FFFFFF', fontSize: 15, fontWeight: '600', marginBottom: hp(0.5) },
  profileRole: { color: '#DBEAFE', fontSize: 12, marginBottom: hp(0.3) },
  profileId: { color: '#DBEAFE', fontSize: 12 },
  mainContent: { backgroundColor: '#FFFFFF', borderTopLeftRadius: wp(8), borderTopRightRadius: wp(8), flex: 1, paddingHorizontal: wp(5), paddingTop: hp(3) },
  sectionTitle: { color: '#4B5563', fontSize: 15, fontWeight: '600', letterSpacing: 0.5, marginBottom: hp(2) },
  statsGrid: { flexDirection: 'row', flexWrap: 'wrap', justifyContent: 'space-between', marginBottom: hp(4) },
  statCard: { width: wp(42), borderRadius: wp(5), padding: wp(4), marginBottom: hp(2) },
  statCardGreen: { backgroundColor: '#F0FDF4' },
  statCardRed: { backgroundColor: '#FEF2F2' },
  statCardOrange: { backgroundColor: '#FFF7ED' },
  statCardBlue: { backgroundColor: '#EFF6FF' },
  statNumber: { fontSize: 24, fontWeight: 'bold', color: '#111827', marginTop: hp(1), marginBottom: hp(0.5) },
  statLabel: { fontSize: 12, color: '#4B5563' },
  settingsContainer: { marginBottom: hp(3) },
  settingButton: { backgroundColor: '#FFFFFF', borderWidth: 1, borderColor: '#E5E7EB', borderRadius: wp(4), padding: wp(4), flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginBottom: hp(1) },
  settingLeft: { flexDirection: 'row', alignItems: 'center', flex: 1 },
  settingText: { color: '#111827', fontSize: 13, fontWeight: '500', marginLeft: wp(3), flex: 1 },
  logoutButton: { backgroundColor: '#FEF2F2', borderWidth: 1, borderColor: '#FECACA', borderRadius: wp(4), padding: wp(4), flexDirection: 'row', alignItems: 'center', justifyContent: 'center', marginTop: hp(2) },
  logoutText: { color: '#DC2626', fontSize: 13, fontWeight: '600', marginLeft: wp(2) },
});
