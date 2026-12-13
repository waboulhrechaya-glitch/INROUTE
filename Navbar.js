import React, { useState, useEffect } from "react";
import { Link, useNavigate } from "react-router-dom";

function Navbar() {
  const [user, setUser] = useState(null);
  const navigate = useNavigate();

  useEffect(() => {
    fetch("/INROUTE/API/me.php", {
      credentials: "include"
    })
      .then(response => response.json())
      .then(result => {
        if (result.success) {
          setUser(result.data);
        }
      })
      .catch(error => console.error("User error:", error));
  }, []);

  const handleLogout = async () => {
    try {
      const response = await fetch("/INROUTE/API/logout.php", {
        method: "POST",
        credentials: "include"
      });

      const result = await response.json();

      if (result.success) {
        setUser(null);
        navigate("/login");
      }
    } catch (error) {
      console.error("Logout error:", error);
    }
  };

  return (
    <header className="navbar">
      <Link to="/" className="logo">
        IN<span>ROUTE</span>
      </Link>

      <nav>
        <Link to="/">Home</Link>
        <Link to="/search">Find a Ride</Link>
        <Link to="/add-ride">Publish a Ride</Link>
        <Link to="/bookings">My Bookings</Link>
        <Link to="/driver-bookings">Driver Bookings</Link>
        <a href="/#how">How It Works</a>
        <a href="/#about">About Us</a>
      </nav>

      <div className="nav-buttons">
        {user ? (
          <>
            <span>Welcome, {user.prenom}</span>
            <button onClick={handleLogout} className="login-btn">
              Logout
            </button>
          </>
        ) : (
          <>
            <Link to="/login" className="login-btn">Login</Link>
            <Link to="/register" className="signup-btn">
              Sign Up
            </Link>
          </>
        )}
      </div>
    </header>
  );
}

export default Navbar;