import axios from 'axios'

export const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000'
export const STORAGE_URL  = `${API_BASE_URL}/storage/`

const api = axios.create({
  baseURL: `${API_BASE_URL}/api`,
  headers: { 'Content-Type': 'application/json' }
})

export const pendudukService = {
  getAll: (page = 1)     => api.get(`/penduduk?page=${page}`),
  getById: (id)          => api.get(`/penduduk/${id}`),
  create: (data)         => api.post('/penduduk', data),
  update: (id, data)     => api.put(`/penduduk/${id}`, data),
  toggleStatus: (id)     => api.patch(`/penduduk/${id}/toggle-status`),
  delete: (id)           => api.delete(`/penduduk/${id}`),
}

export const pekerjaanService = {
  getAll:  ()        => api.get('/pekerjaan'),
  getById: (id)       => api.get(`/pekerjaan/${id}`),
  create:  (data)     => api.post('/pekerjaan', data),
  update:  (id, data) => api.put(`/pekerjaan/${id}`, data),
  delete:  (id)       => api.delete(`/pekerjaan/${id}`),
}

export const keluargaService = {
  getAll:  ()        => api.get('/keluarga'),
  getById: (id)       => api.get(`/keluarga/${id}`),
  create:  (data)     => api.post('/keluarga', data),
  update:  (id, data) => api.put(`/keluarga/${id}`, data),
  delete:  (id)       => api.delete(`/keluarga/${id}`),
}
