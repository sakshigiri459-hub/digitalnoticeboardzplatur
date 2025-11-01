// server.js
const express = require("express");
const bodyParser = require("body-parser");
const cors = require("cors");
const path = require("path");

const app = express();
const PORT = 3000;

// Middleware
app.use(cors());
app.use(bodyParser.json());
app.use(express.static(path.join(__dirname))); // HTML, CSS, JS फाइल्स serve करेल

// Notice AI Analysis Function
function categorizeNotice(text) {
  let category = "General";
  let priority = "Normal";

  // Category ओळखणे
  if (text.includes("शाळा") || text.includes("विद्यार्थी")) {
    category = "Education";
  } else if (text.includes("रुग्णालय") || text.includes("डॉक्टर")) {
    category = "Health";
  } else if (text.includes("कृषी") || text.includes("शेतकरी")) {
    category = "Agriculture";
  }

  // Priority ओळखणे
  if (text.includes("तातडीचे") || text.includes("महत्वाचे")) {
    priority = "High";
  } else if (text.includes("लवकर")) {
    priority = "Medium";
  }

  return { category, priority };
}

// API route
app.post("/analyze", (req, res) => {
  const { notice } = req.body;
  if (!notice) return res.status(400).json({ error: "Notice missing!" });
  const result = categorizeNotice(notice);
  res.json(result);
});

// Server चालू करणे
app.listen(PORT, () => {
  console.log(`✅ Server चालू झाला http://localhost:${PORT} वर`);
});
