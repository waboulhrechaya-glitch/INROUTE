import React, { useState } from "react";
import { Link } from "react-router-dom";

function Search() {
  const [depart, setDepart] = useState("");
  const [destination, setDestination] = useState("");
  const [date, setDate] = useState("");

  const [rides, setRides] = useState([]);
  const [message, setMessage] = useState("");
  const [loading, setLoading] = useState(false);
  const [bookingId, setBookingId] = useState(null);

  async function handleSearch(e) {
    e.preventDefault();

    setLoading(true);
    setMessage("");
    setRides([]);

    try {
      const response = await fetch("/INROUTE/API/search_rides.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ depart, destination, date })
      });

      const result = await response.json();

      if (result.success) {
        setRides(result.data);
        if (result.data.length === 0) {
          setMessage("No rides found for this search.");
        }
      } else {
        setMessage(result.message);
      }

    } catch (error) {
      setMessage("Server connection error!");
    } finally {
      setLoading(false);
    }
  }

  async function handleBooking(rideId) {
    setBookingId(rideId);
    setMessage("");

    try {
      const response = await fetch("/INROUTE/API/book_ride.php", {
        method: "POST",
        credentials: "include",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          trajet_id: rideId,
          nombre_places: 1
        })
      });

      const result = await response.json();

      setMessage(result.message);

      if (result.success) {
        setRides(previous =>
          previous.map(ride =>
            ride.id === rideId
              ? {
                  ...ride,
                  places_disponibles:
                    Number(ride.places_disponibles) - 1
                }
              : ride
          )
        );
      }

    } catch (error) {
      console.error("Booking Error:", error);
      setMessage("Server connection error!");
    } finally {
      setBookingId(null);
    }
  }

  return (
    <div className="search-page">

      <div className="search-header">
        <span>FIND YOUR RIDE</span>
        <h1>Where do you want to go?</h1>
        <p>Find a ride and travel together.</p>
      </div>

      <div className="search-card">
        <form onSubmit={handleSearch}>
          <div className="search-fields">

            <div className="field">
              <label>Departure</label>
              <input
                type="text"
                placeholder="Enter departure city"
                value={depart}
                onChange={e => setDepart(e.target.value)}
                required
              />
            </div>

            <div className="field">
              <label>Destination</label>
              <input
                type="text"
                placeholder="Enter destination city"
                value={destination}
                onChange={e => setDestination(e.target.value)}
                required
              />
            </div>

            <div className="field">
              <label>Travel Date</label>
              <input
                type="date"
                min={new Date().toLocaleDateString("en-CA")}
                value={date}
                onChange={e => setDate(e.target.value)}
                required
              />
            </div>

          </div>

          <button type="submit" className="search-submit" disabled={loading}>
            {loading ? "Searching..." : "Search Rides →"}
          </button>
        </form>
      </div>

      {message && (
        <p className="search-message">{message}</p>
      )}

      {rides.length > 0 && (
        <div className="search-results">
          <h2>Available Rides ({rides.length})</h2>

          {rides.map(ride => (
            <div className="ride-card" key={ride.id}>

              <h3>{ride.depart} → {ride.destination}</h3>

              <p>
                Driver: {ride.prenom} {ride.nom}
              </p>

              <p>Date: {ride.date_trajet}</p>
              <p>Departure time: {ride.heure}</p>
              <p>Available seats: {ride.places_disponibles}</p>
              <p>Price: {ride.prix} DH / seat</p>

              <button
                className="booking-btn"
                onClick={() => handleBooking(ride.id)}
                disabled={
                  Number(ride.places_disponibles) <= 0 ||
                  bookingId === ride.id
                }
              >
                {bookingId === ride.id
                  ? "Booking..."
                  : "Book Now →"}
              </button>

            </div>
          ))}
        </div>
      )}

      <div className="search-info">
        <h2>Travel smarter with INROUTE</h2>
        <p>
          Share your journey, save money and connect
          with students and employees going your way.
        </p>
      </div>

    </div>
  );
}

export default Search;