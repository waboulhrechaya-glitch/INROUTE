import React, { useState } from "react";

function AddRide() {
  const [form, setForm] = useState({
    depart: "",
    destination: "",
    date: "",
    heure: "",
    places: 1,
    prix: ""
  });

  const [message, setMessage] = useState("");
  const [loading, setLoading] = useState(false);

  function handleChange(e) {
    setForm({
      ...form,
      [e.target.name]: e.target.value
    });
  }

  async function handleSubmit(e) {
    e.preventDefault();
    setMessage("");

    if (form.depart.trim().toLowerCase() === form.destination.trim().toLowerCase()) {
      setMessage("Departure and destination must be different!");
      return;
    }

    setLoading(true);

    try {
      const response = await fetch("/INROUTE/API/add_ride.php", {
        method: "POST",
        credentials: "include",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          depart: form.depart,
          destination: form.destination,
          date_trajet: form.date,
          heure: form.heure,
          places: Number(form.places),
          prix: Number(form.prix)
        })
      });

      const result = await response.json();

      setMessage(result.message);

      if (result.success) {
        setForm({
          depart: "",
          destination: "",
          date: "",
          heure: "",
          places: 1,
          prix: ""
        });
      }

    } catch (error) {
      console.error("Add Ride Error:", error);
      setMessage("Server connection error!");
    } finally {
      setLoading(false);
    }
  }

  return (
    <div className="add-ride-page">

      <div className="add-ride-header">
        <span>PUBLISH A RIDE</span>
        <h1>Share your journey</h1>
        <p>Offer empty seats and travel together.</p>
      </div>

      <div className="add-ride-card">

        <form onSubmit={handleSubmit}>

          <div className="ride-fields">

            <div className="field">
              <label>Departure</label>
              <input
                type="text"
                name="depart"
                placeholder="Where are you leaving from?"
                value={form.depart}
                onChange={handleChange}
                required
              />
            </div>

            <div className="field">
              <label>Destination</label>
              <input
                type="text"
                name="destination"
                placeholder="Where are you going?"
                value={form.destination}
                onChange={handleChange}
                required
              />
            </div>

            <div className="field">
              <label>Travel Date</label>
              <input
                type="date"
                name="date"
                min={new Date().toLocaleDateString("en-CA")}
                value={form.date}
                onChange={handleChange}
                required
              />
            </div>

            <div className="field">
              <label>Departure Time</label>
              <input
                type="time"
                name="heure"
                value={form.heure}
                onChange={handleChange}
                required
              />
            </div>

            <div className="field">
              <label>Available Seats</label>
              <input
                type="number"
                name="places"
                min="1"
                max="8"
                value={form.places}
                onChange={handleChange}
                required
              />
            </div>

            <div className="field">
              <label>Price per Seat (DH)</label>
              <input
                type="number"
                name="prix"
                min="0"
                step="0.5"
                placeholder="Example: 30"
                value={form.prix}
                onChange={handleChange}
                required
              />
            </div>

          </div>

          <button
            type="submit"
            className="publish-btn"
            disabled={loading}
          >
            {loading ? "Publishing..." : "Publish My Ride →"}
          </button>

          {message && <p>{message}</p>}

        </form>

      </div>

    </div>
  );
}

export default AddRide;