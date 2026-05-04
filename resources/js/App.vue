<template>
  <div id="app" class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-6xl mx-auto px-4">
      <h1 class="text-3xl font-bold text-center mb-8">Uptime Monitor</h1>

      <!-- Create Forms -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Add New Client & Website</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Create Client Form -->
          <div>
            <h3 class="text-lg font-medium mb-3">Create Client</h3>
            <form @submit.prevent="createClient" class="space-y-4">
              <div>
                <label for="client-email" class="block text-sm font-medium text-gray-700 mb-1">
                  Email Address
                </label>
                <input
                  id="client-email"
                  v-model="newClientEmail"
                  type="email"
                  required
                  class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                  placeholder="client@example.com"
                />
              </div>
              <button
                type="submit"
                :disabled="creatingClient"
                class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:opacity-50"
              >
                {{ creatingClient ? 'Creating...' : 'Create Client' }}
              </button>
            </form>
          </div>

          <!-- Create Website Form -->
          <div>
            <h3 class="text-lg font-medium mb-3">Create Website</h3>
            <form @submit.prevent="createWebsite" class="space-y-4">
              <div>
                <label for="website-client" class="block text-sm font-medium text-gray-700 mb-1">
                  Client
                </label>
                <select
                  id="website-client"
                  v-model="newWebsiteClientId"
                  required
                  class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                >
                  <option value="">Select a client...</option>
                  <option v-for="client in clients" :key="client.id" :value="client.id">
                    {{ client.email }}
                  </option>
                </select>
              </div>
              <div>
                <label for="website-url" class="block text-sm font-medium text-gray-700 mb-1">
                  Website URL
                </label>
                <input
                  id="website-url"
                  v-model="newWebsiteUrl"
                  type="url"
                  required
                  class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                  placeholder="https://example.com"
                />
              </div>
              <button
                type="submit"
                :disabled="creatingWebsite"
                class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:opacity-50"
              >
                {{ creatingWebsite ? 'Creating...' : 'Create Website' }}
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Clients and Websites Table -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-4">All Clients & Websites Status</h2>
        <div v-if="loading" class="text-center py-8">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mx-auto"></div>
          <p class="mt-2 text-gray-600">Loading...</p>
        </div>
        <div v-else-if="clientsWithWebsites.length === 0" class="text-center py-8 text-gray-500">
          No clients or websites found. Create some above to get started.
        </div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full table-auto">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Client Email
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Website URL
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Status
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Response Time
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Last Checked
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <template v-for="client in clientsWithWebsites" :key="client.id">
                <tr v-for="(website, index) in client.websites" :key="website.id">
                  <td v-if="index === 0" :rowspan="client.websites.length" class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    {{ client.email }}
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm text-blue-600">
                    <a
                      :href="website.url"
                      @click.prevent="confirmVisit(website)"
                      class="hover:underline"
                    >
                      {{ website.url }}
                    </a>
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap">
                    <span
                      :class="[
                        'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
                        website.status === 'up' ? 'bg-green-100 text-green-800' :
                        website.status === 'down' ? 'bg-red-100 text-red-800' :
                        'bg-gray-100 text-gray-800'
                      ]"
                    >
                      {{ website.status === 'up' ? 'UP' : website.status === 'down' ? 'DOWN' : 'UNKNOWN' }}
                    </span>
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ website.response_time ? website.response_time + 'ms' : '-' }}
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ website.last_checked ? formatDate(website.last_checked) : 'Never' }}
                  </td>
                  <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                    <button
                      @click="confirmVisit(website)"
                      class="text-indigo-600 hover:text-indigo-900"
                    >
                      Visit
                    </button>
                  </td>
                </tr>
                <tr v-if="client.websites.length === 0">
                  <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    {{ client.email }}
                  </td>
                  <td colspan="5" class="px-4 py-4 text-sm text-gray-500 italic">
                    No websites configured
                  </td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Confirmation Dialog -->
      <div
        v-if="showDialog"
        class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
        @click="cancelVisit"
      >
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white" @click.stop>
          <div class="mt-3 text-center">
            <h3 class="text-lg font-medium text-gray-900">Confirm Visit</h3>
            <div class="mt-2 px-7 py-3">
              <p class="text-sm text-gray-500">
                You are about to visit {{ visitingWebsite?.url }}. Do you want to continue?
              </p>
            </div>
            <div class="flex items-center px-4 py-3">
              <button
                @click="proceedVisit"
                class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 mr-2"
              >
                Continue
              </button>
              <button
                @click="cancelVisit"
                class="px-4 py-2 bg-gray-300 text-gray-900 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300"
              >
                Cancel
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const clients = ref([])
const websites = ref([])
const clientsWithWebsites = ref([])
const selectedClientId = ref('')
const showDialog = ref(false)
const visitingWebsite = ref(null)
const loading = ref(false)

// Form data
const newClientEmail = ref('')
const newWebsiteClientId = ref('')
const newWebsiteUrl = ref('')
const creatingClient = ref(false)
const creatingWebsite = ref(false)

const loadClients = async () => {
  try {
    const response = await axios.get('/api/clients')
    clients.value = response.data
  } catch (error) {
    console.error('Error loading clients:', error)
  }
}

const loadWebsites = async () => {
  if (!selectedClientId.value) {
    websites.value = []
    return
  }

  try {
    const response = await axios.get('/api/websites', {
      params: { client_id: selectedClientId.value }
    })
    websites.value = response.data
  } catch (error) {
    console.error('Error loading websites:', error)
  }
}

const loadClientsWithWebsites = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/clients-with-websites')
    clientsWithWebsites.value = response.data
  } catch (error) {
    console.error('Error loading clients with websites:', error)
  } finally {
    loading.value = false
  }
}

const createClient = async () => {
  creatingClient.value = true
  try {
    await axios.post('/api/clients', {
      email: newClientEmail.value
    })
    newClientEmail.value = ''
    await loadClients()
    await loadClientsWithWebsites()
  } catch (error) {
    console.error('Error creating client:', error)
    alert('Error creating client. Please check the email address.')
  } finally {
    creatingClient.value = false
  }
}

const createWebsite = async () => {
  creatingWebsite.value = true
  try {
    await axios.post('/api/websites', {
      client_id: newWebsiteClientId.value,
      url: newWebsiteUrl.value
    })
    newWebsiteClientId.value = ''
    newWebsiteUrl.value = ''
    await loadClientsWithWebsites()
  } catch (error) {
    console.error('Error creating website:', error)
    alert('Error creating website. Please check the URL and try again.')
  } finally {
    creatingWebsite.value = false
  }
}

const confirmVisit = (website) => {
  visitingWebsite.value = website
  showDialog.value = true
}

const proceedVisit = () => {
  if (visitingWebsite.value) {
    window.open(visitingWebsite.value.url, '_blank')
  }
  showDialog.value = false
  visitingWebsite.value = null
}

const cancelVisit = () => {
  showDialog.value = false
  visitingWebsite.value = null
}

const formatDate = (dateString) => {
  if (!dateString) return 'Never'
  const date = new Date(dateString)
  return date.toLocaleString()
}

onMounted(() => {
  loadClients()
  loadClientsWithWebsites()
})
</script>

<style scoped>
/* Additional styles if needed */
</style>