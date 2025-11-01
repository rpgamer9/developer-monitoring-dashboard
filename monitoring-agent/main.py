import requests
import time
import random
from datetime import datetime
import sys

class DemoMonitoringAgent:
    def __init__(self, backend_url="http://localhost:8000"):
        self.backend_url = backend_url
        self.activities = [
            {"type": "clone", "desc": "Cloned repository from GitLab"},
            {"type": "pull", "desc": "Pulled latest changes"},
            {"type": "push", "desc": "Pushed code to repository"},
            {"type": "copy", "desc": "Copied repository files", "suspicious": True},
            {"type": "unauthorized_access", "desc": "Unauthorized access attempt", "suspicious": True},
        ]
    
    def check_backend_connection(self):
        """Check if backend is accessible"""
        try:
            response = requests.get(f"{self.backend_url}/health", timeout=5)
            if response.status_code == 200:
                return True
            else:
                return False
        except:
            return False
    
    def send_activity(self, developer_id=1):
        activity = random.choice(self.activities)
        
        payload = {
            "developer_id": developer_id,
            "activity_type": activity["type"],
            "description": activity["desc"],
            "ip_address": f"192.168.1.{random.randint(100, 200)}",
            "device_id": f"device-{random.randint(1, 5)}",
            "mac_address": f"00:1B:44:{random.randint(10,99):02d}:{random.randint(10,99):02d}:{random.randint(10,99):02d}",
            "metadata": {
                "timestamp": datetime.now().isoformat(),
                "repository": "https://gitlab.com/company/project.git"
            }
        }
        
        try:
            response = requests.post(
                f"{self.backend_url}/api/v1/activities/log",
                json=payload,
                timeout=5
            )
            if response.status_code == 200:
                result = response.json()
                status = "⚠️ SUSPICIOUS" if result.get('is_suspicious') else "✅ NORMAL"
                print(f"{datetime.now().strftime('%H:%M:%S')} - {activity['type'].upper()} - {status}")
                return True
            else:
                print(f"❌ API Error: {response.status_code} - {response.text}")
                return False
        except requests.exceptions.ConnectionError:
            print(f"🔌 Connection Error: Cannot connect to {self.backend_url}")
            return False
        except requests.exceptions.Timeout:
            print("⏰ Timeout: Request took too long")
            return False
        except Exception as e:
            print(f"❌ Unexpected error: {e}")
            return False
    
    def start_demo(self):
        print("🚀 Starting Demo Monitoring Agent...")
        print(f"📡 Backend URL: {self.backend_url}")
        print("Press Ctrl+C to stop\n")
        
        # Check backend connection first
        if not self.check_backend_connection():
            print(f"❌ Cannot connect to backend at {self.backend_url}")
            print("💡 Please make sure the backend is running with: php artisan serve")
            print("💡 Or check if the URL is correct")
            return
        
        print("✅ Backend connection successful!")
        
        activity_count = 0
        success_count = 0
        
        try:
            while True:
                if self.send_activity():
                    success_count += 1
                activity_count += 1
                
                # Show summary every 10 activities
                if activity_count % 10 == 0:
                    success_rate = (success_count / activity_count) * 100
                    print(f"\n📊 Summary: {success_count}/{activity_count} successful ({success_rate:.1f}%)\n")
                
                time.sleep(random.randint(5, 15))  # Random interval between 5-15 seconds
                
        except KeyboardInterrupt:
            success_rate = (success_count / activity_count) * 100 if activity_count > 0 else 0
            print(f"\n🛑 Demo stopped")
            print(f"📊 Final Summary: {success_count}/{activity_count} successful ({success_rate:.1f}%)")

if __name__ == "__main__":
    # Allow custom backend URL via command line argument
    backend_url = "http://localhost:8000"
    if len(sys.argv) > 1:
        backend_url = sys.argv[1]
    
    agent = DemoMonitoringAgent(backend_url)
    agent.start_demo()