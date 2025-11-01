import os
import json
import requests
import psutil
import socket
import hashlib
from datetime import datetime
import time
import logging
from config.config import Config

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

class MonitoringAgent:
    def __init__(self):
        self.config = Config()
        self.device_id = self.get_device_id()
        self.mac_address = self.get_mac_address()
        
    def get_device_id(self):
        """Generate unique device ID"""
        try:
            with open('/etc/machine-id', 'r') as f:
                return f.read().strip()
        except:
            return hashlib.md5(socket.gethostname().encode()).hexdigest()
    
    def get_mac_address(self):
        """Get MAC address"""
        try:
            for interface, addrs in psutil.net_if_addrs().items():
                for addr in addrs:
                    if addr.family == psutil.AF_LINK:
                        return addr.address
        except:
            return "unknown"
    
    def get_git_activities(self):
        """Monitor Git activities"""
        activities = []
        
        # Monitor Git processes
        for proc in psutil.process_iter(['name', 'cmdline']):
            try:
                if proc.info['name'] and 'git' in proc.info['name'].lower():
                    cmdline = ' '.join(proc.info['cmdline'] or [])
                    
                    activity = self.parse_git_command(cmdline)
                    if activity:
                        activities.append(activity)
                        
            except (psutil.NoSuchProcess, psutil.AccessDenied):
                continue
                
        return activities
    
    def parse_git_command(self, cmdline):
        """Parse Git command to determine activity type"""
        if 'clone' in cmdline:
            return {
                'activity_type': 'clone',
                'description': f'Git clone: {cmdline}',
                'repository': self.extract_repository_url(cmdline)
            }
        elif 'pull' in cmdline:
            return {
                'activity_type': 'pull',
                'description': f'Git pull: {cmdline}',
                'repository': self.extract_repository_url(cmdline)
            }
        elif 'push' in cmdline:
            return {
                'activity_type': 'push',
                'description': f'Git push: {cmdline}',
                'repository': self.extract_repository_url(cmdline)
            }
        elif 'copy' in cmdline or 'cp' in cmdline:
            return {
                'activity_type': 'copy',
                'description': f'Repository copy detected: {cmdline}',
                'repository': self.extract_repository_path(cmdline)
            }
        
        return None
    
    def extract_repository_url(self, cmdline):
        """Extract repository URL from Git command"""
        # Implementation for extracting repo URL
        return "extracted_repo_url"
    
    def extract_repository_path(self, cmdline):
        """Extract repository path from copy command"""
        # Implementation for extracting repo path
        return "extracted_repo_path"
    
    def send_activity_to_server(self, activity_data):
        """Send activity data to backend server"""
        try:
            payload = {
                'developer_id': self.config.DEVELOPER_ID,
                'activity_type': activity_data['activity_type'],
                'description': activity_data['description'],
                'ip_address': self.get_ip_address(),
                'device_id': self.device_id,
                'mac_address': self.mac_address,
                'metadata': {
                    'repository': activity_data.get('repository', ''),
                    'timestamp': datetime.now().isoformat()
                }
            }
            
            response = requests.post(
                f"{self.config.BACKEND_URL}/api/activities/log",
                json=payload,
                headers={'Authorization': f'Bearer {self.config.API_TOKEN}'},
                timeout=10
            )
            
            if response.status_code == 200:
                logger.info(f"Activity logged successfully: {activity_data['activity_type']}")
            else:
                logger.error(f"Failed to log activity: {response.text}")
                
        except Exception as e:
            logger.error(f"Error sending activity to server: {e}")
    
    def get_ip_address(self):
        """Get current IP address"""
        try:
            return requests.get('https://api.ipify.org').text
        except:
            return "unknown"
    
    def start_monitoring(self):
        """Start the monitoring loop"""
        logger.info("Starting Git activity monitoring...")
        
        while True:
            try:
                activities = self.get_git_activities()
                
                for activity in activities:
                    self.send_activity_to_server(activity)
                
                time.sleep(self.config.MONITORING_INTERVAL)
                
            except Exception as e:
                logger.error(f"Monitoring error: {e}")
                time.sleep(60)  # Wait before retrying

if __name__ == "__main__":
    agent = MonitoringAgent()
    agent.start_monitoring()