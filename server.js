// server.js - Backend with Node.js/Express
const express = require('express');
const helmet = require('helmet');
const app = express();
const port = 3000;

app.use(helmet()); // Secure headers out-of-the-box
app.use(express.static('public')); // Serve frontend

app.get('/api/data', (req, res) => {
  // Server-side collection: Modernized with proxy handling
  const ip = req.headers['x-forwarded-for'] || req.socket.remoteAddress;
  const hostname = require('os').hostname(); // Fallback, or use dns.reverse for real resolve
  const userAgent = req.headers['user-agent'];
  const acceptLanguage = req.headers['accept-language'];
  // Add modern: Detect TLS version, HTTP/3 support via req.protocol
  const tlsVersion = req.socket.getProtocol ? req.socket.getProtocol() : 'Unknown';

  res.json({
    ip,
    hostname,
    userAgent,
    acceptLanguage,
    tlsVersion,
    // Proxy checks: Enhanced with trust-proxy middleware if needed
    proxies: {
      xForwardedFor: req.headers['x-forwarded-for'],
      via: req.headers['via']
    }
  });
});

app.listen(port, () => console.log(`Unanonymity 2025 running on http://localhost:${port}`));