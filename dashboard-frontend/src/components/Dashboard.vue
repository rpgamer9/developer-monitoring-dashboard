<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Stats Overview -->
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
        <p class="mt-1 text-sm text-gray-500">
          Real-time monitoring of developer activities
        </p>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Activity
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Type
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
                <div class="text-sm font-medium text-gray-900">{{ activity.description }}</div>
                <div class="text-sm text-gray-500">IP: {{ activity.ip_address }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  {{ activity.activity_type }}
                </span>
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

      <!-- Empty State -->
      <div v-if="activities.length === 0 && !loading" class="text-center py-8">
        <p class="text-gray-500">No activities found</p>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-8">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>
  </div>
</template>

<script>
import StatCard from './StatCard.vue'

export default {
  name: 'Dashboard',
  components: {
    StatCard
  },
  props: {
    stats: Object,
    activities: Array,
    loading: Boolean
  },
  methods: {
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