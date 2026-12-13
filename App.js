import React from "react";
import { BrowserRouter, Routes, Route } from "react-router-dom";

import Navbar from "./components/Navbar";
import Footer from "./components/Footer";

import Home from "./pages/Home";
import Login from "./pages/Login";
import Register from "./pages/Register";
import Search from "./pages/Search";
import AddRide from "./pages/AddRide";
import Bookings from "./pages/Bookings";
import DriverBookings from "./pages/DriverBookings";
import Reviews from "./pages/Reviews";

function App() {
  return (
    <BrowserRouter>
      <Navbar />

      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/search" element={<Search />} />
        <Route path="/add-ride" element={<AddRide />} />
        <Route path="/bookings" element={<Bookings />} />
        <Route path="/driver-bookings" element={<DriverBookings />} />
        <Route path="/reviews" element={<Reviews />} />
      </Routes>

      <Footer />
    </BrowserRouter>
  );
}

export default App;