// broadcast.js
const bonjour = require('bonjour')();

// 1. Get your local IP address automatically
const os = require('os');
const getLocalIP = () => {
  const interfaces = os.networkInterfaces();
  for (const name of Object.keys(interfaces)) {
    for (const iface of interfaces[name]) {
      // Skip internal (127.0.0.1) and non-IPv4 addresses
      if (iface.family === 'IPv4' && !iface.internal) {
        return iface.address;
      }
    }
  }
  return '0.0.0.0';
};

const PORT = 8000;
const IP = getLocalIP();

// 2. Start Broadcasting
console.log(`📢 Broadcasting 'LaravelServer' at http://${IP}:${PORT}`);

// The service name "laravel-server" is what the phone looks for
bonjour.publish({ name: 'laravel-server', type: 'http', port: PORT });