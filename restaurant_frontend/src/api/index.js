import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api',
  withCredentials: true,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
})

// Categories
export const getCategories = () => api.get('/categories')

// Products
export const getProducts = (categoryId = null) => {
  const params = categoryId ? { category_id: categoryId } : {}
  return api.get('/products', { params })
}

export const getProduct = (id) => api.get(`/products/${id}`)

// Orders
export const createOrder = (orderData) => api.post('/orders', orderData)

export default api
