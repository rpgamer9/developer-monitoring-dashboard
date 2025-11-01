<template>
  <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition duration-200">
    <div class="p-5">
      <div class="flex items-center">
        <div class="flex-shrink-0">
          <div :class="`p-3 rounded-md ${bgColor}`">
            <span class="text-2xl">{{ icon }}</span>
          </div>
        </div>
        <div class="ml-5 w-0 flex-1">
          <dl>
            <dt class="text-sm font-medium text-gray-500 truncate">
              {{ title }}
            </dt>
            <dd class="flex items-baseline">
              <div class="text-2xl font-semibold text-gray-900">
                {{ value }}
              </div>
              <div 
                v-if="percentage !== null"
                :class="`ml-2 flex items-baseline text-sm font-semibold ${percentageColor}`"
              >
                {{ percentage }}%
              </div>
            </dd>
          </dl>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'StatCard',
  props: {
    title: String,
    value: [String, Number],
    percentage: {
      type: Number,
      default: null
    },
    icon: String,
    color: {
      type: String,
      default: 'blue'
    }
  },
  computed: {
    bgColor() {
      const colors = {
        blue: 'bg-blue-100',
        red: 'bg-red-100',
        green: 'bg-green-100',
        orange: 'bg-orange-100'
      }
      return colors[this.color] || colors.blue
    },
    percentageColor() {
      if (this.percentage > 10) return 'text-red-600'
      if (this.percentage > 5) return 'text-orange-600'
      return 'text-green-600'
    }
  }
}
</script>