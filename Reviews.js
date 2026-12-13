import React, { useState } from "react";

function Reviews() {
  const [rating, setRating] = useState(5);
  const [comment, setComment] = useState("");

  const handleSubmit = (e) => {
    e.preventDefault();

    if (comment.trim() === "") {
      alert("Please write a comment.");
      return;
    }

    alert("Review interface ready! PHP connection coming next.");

    setComment("");
    setRating(5);
  };

  return (
    <div className="reviews-page">
      <div className="reviews-header">
        <span>YOUR EXPERIENCE MATTERS</span>
        <h1>Driver Reviews</h1>
        <p>Share your experience and help other passengers.</p>
      </div>

      <div className="review-form-container">
        <h2>Rate Your Driver</h2>
        <p>How was your journey with the driver?</p>

        <form onSubmit={handleSubmit}>
          <label>Your Rating</label>

          <div className="rating-stars">
            {[1, 2, 3, 4, 5].map((star) => (
              <button
                type="button"
                key={star}
                className={star <= rating ? "star active" : "star"}
                onClick={() => setRating(star)}
              >
                ★
              </button>
            ))}
          </div>

          <label>Your Comment</label>

          <textarea
            placeholder="Write about your experience..."
            value={comment}
            onChange={(e) => setComment(e.target.value)}
            rows="5"
          />

          <button type="submit" className="review-submit">
            Submit Review →
          </button>
        </form>
      </div>

      <div className="reviews-info">
        <h2>Why Your Feedback Matters</h2>
        <p>
          Your reviews help us build a safer and more reliable
          carpooling community.
        </p>
      </div>
    </div>
  );
}

export default Reviews;