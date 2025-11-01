<template>
  <div class="min-h-screen bg-gray-100">
    <Header :last-update="lastUpdate" @refresh="loadData" />
    <Dashboard 
      :stats="stats" 
      :activities="activities" 
      :loading="loading"
      @refresh="loadData"
    />
  </div>
</template>

<script>
import Header from './components/Header.vue'
import Dashboard from './components/Dashboard.vue'
import axios from 'axios'

export default {
  name: 'App',
  components: {
    Header,
    Dashboard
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
      loading: false,
      lastUpdate: ''
    }
  },
  mounted() {
    this.loadData()
    // Refresh every 30 seconds
    setInterval(this.loadData, 30000)
  },
  methods: {
    async loadData() {
      this.loading = true
      try {
        const [statsResponse, activitiesResponse] = await Promise.all([
          axios.get('/api/v1/dashboard/stats'),
          axios.get('/api/v1/activities')
        ])

        this.stats = statsResponse.data
        this.activities = activitiesResponse.data.data || activitiesResponse.data
        this.lastUpdate = new Date().toLocaleString()
      } catch (error) {
        console.error('Error loading data:', error)
        // Fallback to demo data if API fails
        this.loadDemoData()
      } finally {
        this.loading = false
      }
    },

    loadDemoData() {
      this.stats = {
        total_activities: 150,
        suspicious_activities: 12,
        today_activities: 8,
        high_risk_activities: 5,
        suspicious_percentage: 8.0
      }
      this.activities = [
        {
          id: 1,
          activity_type: 'clone',
          description: 'Cloned repository from GitLab',
          ip_address: '192.168.1.100',
          device_id: 'device-001',
          risk_level: 'low',
          is_suspicious: false,
          created_at: new Date().toISOString()
        },
        {
          id: 2,
          activity_type: 'push',
          description: 'Pushed changes to main branch',
          ip_address: '192.168.1.101',
          device_id: 'device-002',
          risk_level: 'low',
          is_suspicious: false,
          created_at: new Date(Date.now() - 15 * 60000).toISOString()
        },
        {
          id: 3,
          activity_type: 'copy',
          description: 'Copied repository to external device',
          ip_address: '192.168.1.102',
          device_id: 'device-003',
          risk_level: 'high',
          is_suspicious: true,
          created_at: new Date(Date.now() - 30 * 60000).toISOString()
        }
      ]
      this.lastUpdate = new Date().toLocaleString() + ' (Demo Data)'
    }
  }
}
</script>