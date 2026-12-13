import React, { useState, useEffect } from "react";
import { Link } from "react-router-dom";

function Bookings() {
  const [bookings, setBookings] = useState([]);
  const [message, setMessage] = useState("");
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch("/INROUTE/API/my_bookings.php", {
      credentials: "include"
    })
      .then(response => response.json())
      .then(result => {
        if (result.success) {
          setBookings(result.data);
        } else {
          setMessage(result.message);
        }
      })
      .catch(error => {
        console.error("Bookings Error:", error);
        setMessage("Server connection error!");
      })
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="bookings-page">

      <div className="bookings-header">
        <span>MY ACCOUNT</span>
        <h1>My Bookings</h1>
        <p>Manage and follow your reservations.</p>
      </div>

      <div className="bookings-container">

        {loading ? (
          <p>Loading your bookings...</p>
        ) : message ? (
          <p>{message}</p>
        ) : bookings.length === 0 ? (

          <div className="empty-bookings">
            <div className="empty-icon">🚗</div>
            <h2>No bookings yet!</h2>
            <p>
              You haven't booked any rides.
              Start exploring available journeys.
            </p>
            <Link to="/search" className="booking-btn">
              Find a Ride →
            </Link>
          </div>

        ) : (

          bookings.map(booking => (
            <div className="booking-card" key={booking.id}>

              <div className="booking-route">
                <h3>{booking.depart}</h3>
                <span>→</span>
                <h3>{booking.destination}</h3>
              </div>

              <p>
                Driver: {booking.driver_prenom} {booking.driver_nom}
              </p>

              <p>Date: {booking.date_trajet}</p>
              <p>Time: {booking.heure}</p>
              <p>Seats: {booking.nombre_places}</p>
              <p>Price per seat: {booking.prix} DH</p>

              <span className="booking-status">
                {booking.statut}
              </span>

            </div>
          ))

        )}

      </div>
    </div>
  );
}

export default Bookings;