# Deployment Guide: PHP + Python Web Service

## Overview
This app uses PHP for the web interface and a Python Flask service for AI evaluation. No Docker needed!

## Files to Upload to Your Web Server

### PHP Files (Main Website)
- `index.php` - Main interface
- `process.php` - Form processing
- `db.php` - Database connection
- `display.php` - Results display
- All other `.php`, `.js`, `.css` files
- `brief_aufgaben/` folder with letter templates

### Python Files (AI Service)
- `evaluate_service.py` - Flask web service
- `evaluate.py` - Original evaluation logic
- `prompts.py` - System prompts
- `requirements.txt` - Python dependencies
- `start_python_service.py` - Startup script

## Step-by-Step Deployment

### 1. Upload PHP Files
Upload all PHP files to your web server's public directory (e.g., `public_html/`).

### 2. Set Up Python Service
On your web server (via SSH or control panel):

```bash
# Navigate to your project directory
cd /path/to/your/project

# Install Python dependencies
pip3 install -r requirements.txt

# Start the Python service
python3 start_python_service.py
```

### 3. Keep Python Service Running
You need to keep the Python service running. Options:

#### Option A: Screen/Tmux (SSH access)
```bash
# Install screen if not available
sudo apt-get install screen

# Start service in screen session
screen -S b1-service
python3 start_python_service.py
# Press Ctrl+A, then D to detach

# To reattach later:
screen -r b1-service
```

#### Option B: Systemd Service (Linux servers)
Create `/etc/systemd/system/b1-evaluation.service`:
```ini
[Unit]
Description=B1 Evaluation Python Service
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/path/to/your/project
ExecStart=/usr/bin/python3 start_python_service.py
Restart=always

[Install]
WantedBy=multi-user.target
```

Then:
```bash
sudo systemctl enable b1-evaluation
sudo systemctl start b1-evaluation
```

#### Option C: Cron Job (Simple)
Add to crontab:
```bash
# Check if service is running every 5 minutes
*/5 * * * * pgrep -f "python3 start_python_service.py" || cd /path/to/project && python3 start_python_service.py &
```

### 4. Update PHP Configuration
In `process.php`, change the URL if needed:
```php
// If your Python service runs on a different port or host
$result = file_get_contents('http://localhost:5000/evaluate', false, $context);
```

### 5. Database Setup
Create the MySQL database and tables as needed by your PHP app.

## Testing

1. **Test Python Service:**
   ```bash
   curl http://localhost:5000/health
   # Should return: {"status": "ok"}
   ```

2. **Test PHP + Python Integration:**
   - Go to your website
   - Submit a form
   - Check if evaluation works

## Troubleshooting

### Python Service Not Starting
- Check if port 5000 is available
- Check Python dependencies: `pip3 list`
- Check logs for errors

### PHP Can't Connect to Python
- Verify Python service is running: `curl http://localhost:5000/health`
- Check if firewall blocks port 5000
- Try different port in both Python and PHP

### Shared Hosting Limitations
If your hosting doesn't allow persistent Python processes:
- Consider using a separate VPS for the Python service
- Or use a cloud service like Heroku, Railway, or Render for the Python part

## Security Notes
- Change the API key in `evaluate_service.py`
- Use HTTPS in production
- Consider adding authentication to the Python service 