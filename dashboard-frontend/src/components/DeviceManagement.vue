<template>
  <div class="bg-white shadow rounded-lg">
    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
      <h3 class="text-lg leading-6 font-medium text-gray-900">
        Device Management
      </h3>
      <p class="mt-1 text-sm text-gray-500">
        Manage developer device access and permissions
      </p>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200">
      <nav class="-mb-px flex space-x-8 px-6">
        <button
          v-for="tab in tabs"
          :key="tab.name"
          @click="currentTab = tab.name"
          :class="[
            currentTab === tab.name
              ? 'border-blue-500 text-blue-600'
              : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
            'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm'
          ]"
        >
          {{ tab.name }} ({{ tab.count }})
        </button>
      </nav>
    </div>

    <!-- Pending Devices -->
    <div v-if="currentTab === 'Pending Approval'">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Developer
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Device Info
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Registered
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="device in pendingDevices" :key="device.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  {{ device.developer?.name || 'Unknown' }}
                </div>
                <div class="text-sm text-gray-500">
                  {{ device.developer?.email || 'N/A' }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ device.device_name }}</div>
                <div class="text-sm text-gray-500">ID: {{ device.device_id }}</div>
                <div class="text-sm text-gray-500">MAC: {{ device.mac_address }}</div>
                <div class="text-sm text-gray-500">IP: {{ device.ip_address }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(device.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button
                  @click="approveDevice(device.id)"
                  class="text-green-600 hover:text-green-900 mr-4"
                >
                  Approve
                </button>
                <button
                  @click="rejectDevice(device.id)"
                  class="text-red-600 hover:text-red-900"
                >
                  Reject
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-if="pendingDevices.length === 0" class="text-center py-8">
        <p class="text-gray-500">No pending device approvals</p>
      </div>
    </div>

    <!-- Approved Devices -->
    <div v-if="currentTab === 'Approved Devices'">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Developer
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Device Info
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Last Seen
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="device in approvedDevices" :key="device.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  {{ device.developer?.name || 'Unknown' }}
                </div>
                <div class="text-sm text-gray-500">
                  {{ device.developer?.email || 'N/A' }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ device.device_name }}</div>
                <div class="text-sm text-gray-500">ID: {{ device.device_id }}</div>
                <div class="text-sm text-gray-500">MAC: {{ device.mac_address }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  Approved
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ device.last_seen ? formatDate(device.last_seen) : 'Never' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button
                  @click="revokeDevice(device.id)"
                  class="text-red-600 hover:text-red-900"
                >
                  Revoke
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Suspicious Devices -->
    <div v-if="currentTab === 'Suspicious Devices'">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Device Info
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Risk Level
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Last Activity
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr 
              v-for="device in suspiciousDevices" 
              :key="device.id"
              class="bg-red-50"
            >
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ device.device_id }}</div>
                <div class="text-sm text-gray-500">IP: {{ device.ip_address }}</div>
                <div class="text-sm text-gray-500">MAC: {{ device.mac_address }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                  High Risk
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(device.last_seen) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button
                  @click="blockDevice(device.id)"
                  class="text-red-600 hover:text-red-900 mr-4"
                >
                  Block
                </button>
                <button
                  @click="investigateDevice(device.id)"
                  class="text-blue-600 hover:text-blue-900"
                >
                  Investigate
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'DeviceManagement',
  data() {
    return {
      currentTab: 'Pending Approval',
      pendingDevices: [],
      approvedDevices: [],
      suspiciousDevices: [],
      tabs: [
        { name: 'Pending Approval', count: 0 },
        { name: 'Approved Devices', count: 0 },
        { name: 'Suspicious Devices', count: 0 }
      ]
    }
  },
  mounted() {
    this.loadDevices()
  },
  methods: {
    async loadDevices() {
      try {
        // In a real app, these would be API calls
        // For demo, using mock data
        this.pendingDevices = [
          {
            id: 1,
            developer: { name: 'John Developer', email: 'john@company.com' },
            device_name: 'Johns MacBook Pro',
            device_id: 'device-mac-001',
            mac_address: '00:1B:44:11:3A:B7',
            ip_address: '192.168.1.100',
            created_at: new Date().toISOString()
          }
        ]

        this.approvedDevices = [
          {
            id: 2,
            developer: { name: 'Jane Programmer', email: 'jane@company.com' },
            device_name: 'Janes Desktop',
            device_id: 'device-win-002',
            mac_address: '00:1B:44:11:3A:B8',
            ip_address: '192.168.1.101',
            last_seen: new Date().toISOString(),
            created_at: new Date(Date.now() - 86400000).toISOString()
          }
        ]

        this.suspiciousDevices = [
          {
            id: 3,
            device_id: 'unknown-device-001',
            ip_address: '103.125.63.12',
            mac_address: '00:1C:B3:09:85:15',
            last_seen: new Date().toISOString()
          }
        ]

        this.updateTabCounts()

      } catch (error) {
        console.error('Error loading devices:', error)
      }
    },

    updateTabCounts() {
      this.tabs[0].count = this.pendingDevices.length
      this.tabs[1].count = this.approvedDevices.length
      this.tabs[2].count = this.suspiciousDevices.length
    },

    async approveDevice(deviceId) {
      try {
        // API call to approve device
        await axios.put(`/api/v1/devices/${deviceId}/approve`)
        
        // Reload devices
        this.loadDevices()
        
        this.$emit('notification', {
          type: 'success',
          message: 'Device approved successfully'
        })

      } catch (error) {
        console.error('Error approving device:', error)
        this.$emit('notification', {
          type: 'error',
          message: 'Failed to approve device'
        })
      }
    },

    async rejectDevice(deviceId) {
      if (confirm('Are you sure you want to reject this device?')) {
        try {
          await axios.put(`/api/v1/devices/${deviceId}/reject`)
          this.loadDevices()
          
          this.$emit('notification', {
            type: 'success',
            message: 'Device rejected'
          })

        } catch (error) {
          console.error('Error rejecting device:', error)
          this.$emit('notification', {
            type: 'error',
            message: 'Failed to reject device'
          })
        }
      }
    },

    async revokeDevice(deviceId) {
      if (confirm('Are you sure you want to revoke access for this device?')) {
        try {
          await axios.put(`/api/v1/devices/${deviceId}/revoke`)
          this.loadDevices()
          
          this.$emit('notification', {
            type: 'warning',
            message: 'Device access revoked'
          })

        } catch (error) {
          console.error('Error revoking device:', error)
          this.$emit('notification', {
            type: 'error',
            message: 'Failed to revoke device'
          })
        }
      }
    },

    blockDevice(deviceId) {
      if (confirm('Block this device and encrypt all accessed repositories?')) {
        // Implement block logic
        this.$emit('notification', {
          type: 'warning',
          message: 'Device blocked and repositories encrypted'
        })
      }
    },

    investigateDevice(deviceId) {
      // Navigate to device investigation page
      this.$emit('investigate', deviceId)
    },

    formatDate(dateString) {
      return new Date(dateString).toLocaleString()
    }
  }
}
</script>