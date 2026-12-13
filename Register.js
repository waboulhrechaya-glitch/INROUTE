import React, { useState } from "react";

function Register() {
  const [form, setForm] = useState({
    nom: "",
    prenom: "",
    email: "",
    telephone: "",
    password: ""
  });

  const [message, setMessage] = useState("");

  const handleChange = (e) => {
    setForm({
      ...form,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setMessage("Loading...");

    try {
      const response = await fetch(
        "http://localhost/INROUTE/API/register.php",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify(form)
        }
      );

      const result = await response.json();

      setMessage(result.message);

      if (result.success) {
        setForm({
          nom: "",
          prenom: "",
          email: "",
          telephone: "",
          password: ""
        });
      }

  } catch (error) {
  console.error("API Error:", error);
  setMessage("Erreur: " + error.message);
}
  };

  return (
    <div className="auth-page">
      <div className="auth-container">
        <h1>Create Account</h1>
        <p>Join the INROUTE community!</p>

        <form onSubmit={handleSubmit}>
          <input
            name="nom"
            placeholder="Last Name"
            value={form.nom}
            onChange={handleChange}
            required
          />

          <input
            name="prenom"
            placeholder="First Name"
            value={form.prenom}
            onChange={handleChange}
            required
          />

          <input
            name="email"
            type="email"
            placeholder="Email Address"
            value={form.email}
            onChange={handleChange}
            required
          />

          <input
            name="telephone"
            placeholder="Phone Number"
            value={form.telephone}
            onChange={handleChange}
          />

          <input
            name="password"
            type="password"
            placeholder="Password (8 characters minimum)"
            value={form.password}
            onChange={handleChange}
            required
          />

          <button type="submit">
            Create Account
          </button>
        </form>

        {message && <p>{message}</p>}
      </div>
    </div>
  );
}

export default Register;