#!/usr/bin/env python3
"""
Start script for the B1 evaluation Python service
Run this on your web server to start the Flask service
"""

import os
import sys
from evaluate_service import app

if __name__ == '__main__':
    # Set the port (you can change this if needed)
    port = int(os.environ.get('PORT', 5000))
    
    print(f"Starting B1 evaluation service on port {port}")
    print("Service will be available at: http://localhost:{port}/evaluate")
    print("Health check: http://localhost:{port}/health")
    print("Press Ctrl+C to stop")
    
    
    # Start the Flask app
    app.run(host='0.0.0.0', port=port, debug=False) 