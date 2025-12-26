// context/NotificationContext.js
import React, { createContext, useContext, useState } from "react";

const NotificationContext = createContext();

export function NotificationProvider({ children }) {
  const [modalVisible, setModalVisible] = useState(false);
  const [notifications, setNotifications] = useState([
    { id: "1", text: "Commande #123 prête à être livrée" },
    { id: "2", text: "Nouvelle demande de livraison" },
  ]);

  const openNotifications = () => setModalVisible(true);
  const closeNotifications = () => setModalVisible(false);

  const markAsSeen = (id) => {
    setNotifications((prev) => prev.filter((n) => n.id !== id));
  };

  return (
    <NotificationContext.Provider
      value={{
        modalVisible,
        notifications,
        openNotifications,
        closeNotifications,
        markAsSeen,
      }}
    >
      {children}
    </NotificationContext.Provider>
  );
}

export const useNotifications = () => useContext(NotificationContext);
