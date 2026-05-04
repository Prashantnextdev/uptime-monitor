import { createApp } from 'vue'
import App from './App.vue'
import axios from 'axios'

// Set up CSRF token for axios
const token = document.head.querySelector('meta[name="csrf-token"]')
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content
}

createApp(App).mount('#app')