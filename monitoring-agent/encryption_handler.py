import os
import hashlib
from cryptography.fernet import Fernet
from cryptography.hazmat.primitives import hashes
from cryptography.hazmat.primitives.kdf.pbkdf2 import PBKDF2HMAC
import base64
import logging

class EncryptionHandler:
    def __init__(self, encryption_key=None):
        self.encryption_key = encryption_key
        self.logger = logging.getLogger(__name__)
    
    def generate_key_from_password(self, password: str, salt: bytes = None) -> bytes:
        """Generate encryption key from password using PBKDF2"""
        if salt is None:
            salt = os.urandom(16)
        
        kdf = PBKDF2HMAC(
            algorithm=hashes.SHA256(),
            length=32,
            salt=salt,
            iterations=100000,
        )
        key = base64.urlsafe_b64encode(kdf.derive(password.encode()))
        return key, salt
    
    def encrypt_file(self, file_path: str, key: bytes) -> bool:
        """Encrypt a single file"""
        try:
            if not os.path.exists(file_path):
                self.logger.error(f"File not found: {file_path}")
                return False
            
            fernet = Fernet(key)
            
            with open(file_path, 'rb') as file:
                file_data = file.read()
            
            encrypted_data = fernet.encrypt(file_data)
            
            # Create encrypted file
            encrypted_path = file_path + '.encrypted'
            with open(encrypted_path, 'wb') as encrypted_file:
                encrypted_file.write(encrypted_data)
            
            # Remove original file
            os.remove(file_path)
            
            self.logger.info(f"File encrypted: {file_path} -> {encrypted_path}")
            return True
            
        except Exception as e:
            self.logger.error(f"File encryption failed: {e}")
            return False
    
    def decrypt_file(self, encrypted_path: str, key: bytes) -> bool:
        """Decrypt a single file"""
        try:
            if not os.path.exists(encrypted_path):
                self.logger.error(f"Encrypted file not found: {encrypted_path}")
                return False
            
            fernet = Fernet(key)
            
            with open(encrypted_path, 'rb') as file:
                encrypted_data = file.read()
            
            decrypted_data = fernet.decrypt(encrypted_data)
            
            # Restore original file
            original_path = encrypted_path.replace('.encrypted', '')
            with open(original_path, 'wb') as decrypted_file:
                decrypted_file.write(decrypted_data)
            
            # Remove encrypted file
            os.remove(encrypted_path)
            
            self.logger.info(f"File decrypted: {encrypted_path} -> {original_path}")
            return True
            
        except Exception as e:
            self.logger.error(f"File decryption failed: {e}")
            return False
    
    def encrypt_directory(self, directory_path: str, key: bytes, extensions=None) -> dict:
        """Encrypt all files in directory"""
        if extensions is None:
            extensions = ['.py', '.js', '.php', '.java', '.cpp', '.c', '.h', '.html', '.css']
        
        results = {
            'total_files': 0,
            'encrypted': 0,
            'failed': 0,
            'errors': []
        }
        
        try:
            for root, dirs, files in os.walk(directory_path):
                for file in files:
                    if any(file.endswith(ext) for ext in extensions):
                        file_path = os.path.join(root, file)
                        results['total_files'] += 1
                        
                        if self.encrypt_file(file_path, key):
                            results['encrypted'] += 1
                        else:
                            results['failed'] += 1
                            results['errors'].append(f"Failed to encrypt: {file_path}")
            
            self.logger.info(f"Directory encryption completed: {results}")
            return results
            
        except Exception as e:
            self.logger.error(f"Directory encryption failed: {e}")
            results['errors'].append(str(e))
            return results
    
    def should_encrypt_repository(self, device_id: str, repo_path: str) -> bool:
        """Determine if repository should be encrypted based on device authorization"""
        # This would typically check with the backend API
        # For now, simulate based on device_id pattern
        unauthorized_patterns = ['unauthorized', 'external', 'temp']
        
        if any(pattern in device_id.lower() for pattern in unauthorized_patterns):
            self.logger.warning(f"Unauthorized device detected: {device_id}")
            return True
        
        return False