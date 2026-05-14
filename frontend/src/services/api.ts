import axios, { type AxiosInstance, type AxiosError } from 'axios'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL

export const apiClient: AxiosInstance = axios.create({
  baseURL: API_BASE_URL,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
  },
})

// Request interceptor
apiClient.interceptors.request.use(
  (config) => {
    return config
  },
  (error) => {
    return Promise.reject(error)
  },
)

// Response interceptor for unwrapping Laravel Resource format {data: ...}
apiClient.interceptors.response.use(
  (response) => {
    // Laravel возвращает { data: {...} } или { data: [...] }
    // Unwrap для удобства использования на frontend
    if (response.data && 'data' in response.data) {
      response.data = response.data.data
    }
    return response
  },
  (error: AxiosError) => {
    const errorMessage =
      (error.response?.data as any)?.message || error.message || 'Произошла ошибка'
    console.error('API Error:', errorMessage)

    return Promise.reject(error)
  },
)

export default apiClient
