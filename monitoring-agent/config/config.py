import os
from dotenv import load_dotenv

load_dotenv()

class Config:
    # Backend API configuration
    BACKEND_URL = os.getenv('BACKEND_URL', 'http://localhost:8000')
    API_TOKEN = os.getenv('API_TOKEN', 'your-api-token')
    DEVELOPER_ID = os.getenv('DEVELOPER_ID', '1')
    
    # Monitoring configuration
    MONITORING_INTERVAL = int(os.getenv('MONITORING_INTERVAL', '30'))  # seconds
    
    # Security configuration
    ENCRYPTION_KEY = os.getenv('ENCRYPTION_KEY', 'your-encryption-key')
    
    # Notification configuration
    SLACK_WEBHOOK_URL = os.getenv('SLACK_WEBHOOK_URL', '')
    WHATSAPP_WEBHOOK_URL = os.getenv('WHATSAPP_WEBHOOK_URL', '')