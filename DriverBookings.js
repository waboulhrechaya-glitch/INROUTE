import React, { useEffect, useState } from "react";

function DriverBookings() {
  const [bookings, setBookings] = useState([]);
  const [message, setMessage] = useState("");
  const [loadingId, setLoadingId] = useState(null);
  const loadBookings = async () => {
    try {
      const response = await fetch(
        "/INROUTE/API/driver_bookings.php",
        {
          method: "GET",
          credentials: "include"
        }
      );

      const data = await response.json();

      if (data.success) {
        setBookings(data.data || []);
        setMessage("");
      } else {
        setMessage(data.message || "Unable to load bookings");
      }
    } catch (error) {
      setMessage("Server connection error");
    }
  };

  useEffect(() => {
    loadBookings();
  }, []);
  const manageBooking = async (reservationId, action) => {
    if (!reservationId) {
      setMessage("Reservation ID is missing");
      return;
    }

    setLoadingId(reservationId);
    setMessage("");

    try {
      const response = await fetch(
        "/INROUTE/API/manage_booking.php",
        {
          method: "POST",
          credentials: "include",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            reservation_id: Number(reservationId),
            action: action
          })
        }
      );

      const data = await response.json();

      if (!response.ok || !data.success) {
        setMessage(data.message || "Operation failed");
        return;
      }

      setMessage(data.message);
      await loadBookings();

    } catch (error) {
      console.error(error);
      setMessage("Server connection error");
    } finally {
      setLoadingId(null);
    }
  };

  return (
    <div className="page-container">

      <h1>Driver Bookings</h1>

      {message && (
        <p className="booking-message">{message}</p>
      )}

      {bookings.length === 0 ? (
        <p>No booking requests found.</p>
      ) : (

        bookings.map((booking) => (
          <div
            className="ride-card"
            key={booking.reservation_id}
          >

            <h3>
              {booking.depart} → {booking.destination}
            </h3>

            <p>
              Passenger: {booking.passenger_prenom}{" "}
              {booking.passenger_nom}
            </p>

            <p>Email: {booking.passenger_email}</p>

            <p>Date: {booking.date_trajet}</p>

            <p>Time: {booking.heure}</p>

            <p>Seats: {booking.nombre_places}</p>

            <p>Price: {booking.prix} DH</p>

            <p>
              Status: <strong>{booking.statut}</strong>
            </p>

            {booking.statut === "en_attente" && (

              <div className="driver-actions">

                <button
                  type="button"
                  className="confirm-btn"
                  disabled={loadingId !== null}
                  onClick={() =>
                    manageBooking(
                      booking.reservation_id,
                      "confirm"
                    )
                  }
                >
                  {loadingId === booking.reservation_id
                    ? "Processing..."
                    : "Confirm"}
                </button>

                <button
                  type="button"
                  className="reject-btn"
                  disabled={loadingId !== null}
                  onClick={() =>
                    manageBooking(
                      booking.reservation_id,
                      "reject"
                    )
                  }
                >
                  {loadingId === booking.reservation_id
                    ? "Processing..."
                    : "Reject"}
                </button>

              </div>
            )}

          </div>
        ))

      )}

    </div>
  );
}

export default DriverBookings;