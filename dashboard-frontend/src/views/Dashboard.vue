<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-6">
          <h1 class="text-3xl font-bold text-gray-900">
            Developer Activity Monitor
          </h1>
          <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-500">Last updated: {{ lastUpdate }}</span>
            <button 
              @click="refreshData"
              class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
              Refresh
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- Stats Overview -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <StatCard 
          title="Total Activities" 
          :value="stats.total_activities"
          icon="📊"
          color="blue"
        />
        <StatCard 
          title="Suspicious Activities" 
          :value="stats.suspicious_activities"
          :percentage="stats.suspicious_percentage"
          icon="⚠️"
          color="red"
        />
        <StatCard 
          title="Today's Activities" 
          :value="stats.today_activities"
          icon="📅"
          color="green"
        />
        <StatCard 
          title="High Risk" 
          :value="stats.high_risk_activities"
          icon="🔴"
          color="orange"
        />
      </div>

      <!-- Activities Table -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
          <h3 class="text-lg leading-6 font-medium text-gray-900">
            Recent Activities
          </h3>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Developer
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Activity
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Risk Level
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Device
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Time
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr 
                v-for="activity in activities" 
                :key="activity.id"
                :class="getRowClass(activity)"
              >
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">
                    {{ activity.developer?.name || 'Unknown' }}
                  </div>
                  <div class="text-sm text-gray-500">
                    {{ activity.developer?.email || 'N/A' }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ activity.description }}</div>
                  <div class="text-sm text-gray-500">{{ activity.activity_type }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getRiskBadgeClass(activity.risk_level)">
                    {{ activity.risk_level }}
                  </span>
                  <span 
                    v-if="activity.is_suspicious"
                    class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"
                  >
                    Suspicious
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ activity.device_id }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(activity.created_at) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 sm:px-6">
          <div class="flex justify-between items-center">
            <div class="text-sm text-gray-700">
              Showing page {{ currentPage }} of {{ totalPages }}
            </div>
            <div class="flex space-x-2">
              <button 
                @click="prevPage"
                :disabled="currentPage === 1"
                class="px-3 py-1 rounded border border-gray-300 text-sm disabled:opacity-50"
              >
                Previous
              </button>
              <button 
                @click="nextPage"
                :disabled="currentPage === totalPages"
                class="px-3 py-1 rounded border border-gray-300 text-sm disabled:opacity-50"
              >
                Next
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import StatCard from '../components/StatCard.vue'

export default {
  name: 'Dashboard',
  components: {
    StatCard
  },
  data() {
    return {
      stats: {
        total_activities: 0,
        suspicious_activities: 0,
        today_activities: 0,
        high_risk_activities: 0,
        suspicious_percentage: 0
      },
      activities: [],
      currentPage: 1,
      totalPages: 1,
      lastUpdate: ''
    }
  },
  mounted() {
    this.loadDashboardData()
    this.setupRealTimeUpdates()
  },
  methods: {
    async loadDashboardData() {
      try {
        const [statsResponse, activitiesResponse] = await Promise.all([
          this.$http.get('/api/dashboard/stats'),
          this.$http.get(`/api/activities?page=${this.currentPage}`)
        ])

        this.stats = statsResponse.data
        this.activities = activitiesResponse.data.data
        this.totalPages = activitiesResponse.data.last_page
        this.lastUpdate = new Date().toLocaleString()
      } catch (error) {
        console.error('Error loading dashboard data:', error)
      }
    },

    setupRealTimeUpdates() {
      // Setup Socket.IO for real-time updates
      this.$socket.on('activity-update', (newActivity) => {
        this.activities.unshift(newActivity)
        if (this.activities.length > 20) {
          this.activities.pop()
        }
        this.loadDashboardData() // Refresh stats
      })
    },

    refreshData() {
      this.loadDashboardData()
    },

    nextPage() {
      if (this.currentPage < this.totalPages) {
        this.currentPage++
        this.loadActivities()
      }
    },

    prevPage() {
      if (this.currentPage > 1) {
        this.currentPage--
        this.loadActivities()
      }
    },

    async loadActivities() {
      try {
        const response = await this.$http.get(`/api/activities?page=${this.currentPage}`)
        this.activities = response.data.data
      } catch (error) {
        console.error('Error loading activities:', error)
      }
    },

    getRiskBadgeClass(riskLevel) {
      const classes = {
        low: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800',
        medium: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800',
        high: 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800'
      }
      return classes[riskLevel] || classes.low
    },

    getRowClass(activity) {
      return activity.is_suspicious ? 'bg-red-50' : ''
    },

    formatDate(dateString) {
      return new Date(dateString).toLocaleString()
    }
  }
}
</script>