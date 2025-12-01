const express = require("express");
const cors = require("cors");
const axios = require("axios");

const app = express();
app.use(cors());
app.use(express.json());

const API_KEY = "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"; // Replace here

app.post("/chat", async (req, res) => {
    try {
        const userMessage = req.body.message;

        const response = await axios.post(
            "https://api.openai.com/v1/chat/completions",
            {
                model: "gpt-3.5-turbo",
                messages: [{ role: "user", content: userMessage }],
            },
            {
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${API_KEY}`,
                },
            }
        );

        res.json({ reply: response.data.choices[0].message.content });
    } catch (error) {
        console.error(error.response?.data || error.message);
        res.status(500).json({ error: "API Error, please try again later." });
    }
});

app.listen(3000, () => console.log("Server running on http://localhost:3000"));
