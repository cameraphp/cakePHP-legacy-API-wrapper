const express = require('express');
const bodyParser = require('body-parser');
const cors = require('cors');
require('dotenv').config();

const app = express();
const PORT = process.env.PORT || 4000;

// Middleware
app.use(cors());
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));

// Routes
app.get('/', (req, res) => {
    res.send('Legacy API Wrapper Microservice is running.');
});

app.post('/api/notify', (req, res) => {
    const { recipient, message, type } = req.body;

    console.log(`[Notification Service] Received request at ${new Date().toISOString()}`);
    console.log(`[Notification Service] Sending ${type || 'generic'} notification to: ${recipient}`);
    console.log(`[Notification Service] Message: ${message}`);

    // Simulate async processing time
    setTimeout(() => {
        console.log(`[Notification Service] Notification sent successfully to ${recipient}`);
    }, 1000);

    res.json({
        success: true,
        message: 'Notification request received and queued for processing.',
        timestamp: new Date().toISOString()
    });
});

// Start Server
app.listen(PORT, () => {
    console.log(`[Modern Service] Server is running on http://localhost:${PORT}`);
});
