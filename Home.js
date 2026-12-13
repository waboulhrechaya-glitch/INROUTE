import React from "react";
import { Link } from "react-router-dom";

function Home() {
  return (
    <div>

      <section className="hero">

        <div className="hero-content">

          <span className="hero-label">
            SMARTER WAY TO TRAVEL
          </span>

          <h1>
            Share the Ride.
            <br />
            <span>Save More.</span>
            <br />
            Travel Together.
          </h1>

          <p>
            Connect with people going your way.
            Share your journey, save money and
            make every trip meaningful.
          </p>

          <div className="hero-buttons">
            <Link to="/search" className="primary-btn">
              Find Your Ride →
            </Link>

            <Link to="/register" className="secondary-btn">
              Get Started
            </Link>
          </div>

          <div className="hero-stats">
            <div>
              <h3>Easy</h3>
              <p>Booking</p>
            </div>

            <div>
              <h3>Smart</h3>
              <p>Travel</p>
            </div>

            <div>
              <h3>Shared</h3>
              <p>Journeys</p>
            </div>
          </div>

        </div>

        <div className="hero-image">
          <img
            src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=1000"
            alt="Car on the road"
          />

          <div className="floating-card">
            <span>🚗</span>
            <div>
              <strong>Your journey starts here</strong>
              <p>Find your perfect ride</p>
            </div>
          </div>

        </div>

      </section>

      <section className="how-section" id="how">

        <span className="section-label">HOW IT WORKS</span>

        <h2>Travel in three simple steps</h2>

        <div className="steps">

          <div className="step-card">
            <span>01</span>
            <h3>Search a Ride</h3>
            <p>Find trips that match your destination.</p>
          </div>

          <div className="step-card">
            <span>02</span>
            <h3>Book Your Seat</h3>
            <p>Choose your seats and confirm your booking.</p>
          </div>

          <div className="step-card">
            <span>03</span>
            <h3>Enjoy the Journey</h3>
            <p>Travel together and share the experience.</p>
          </div>

        </div>

      </section>

      <section className="about-section" id="about">

        <span className="section-label">WHY INROUTE?</span>

        <h2>Better journeys start together.</h2>

        <p>
          INROUTE connects students and employees
          from the same establishment to share
          their daily journeys.
        </p>

      </section>

    </div>
  );
}

export default Home;