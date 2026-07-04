import React, { useState, useEffect } from 'react'
import { useParams, useNavigate } from 'react-router-dom'
import { keluargaService } from '../services/api'
import KeluargaForm from '../components/KeluargaForm'

export default function EditKeluarga() {
  const { id } = useParams()
  const navigate = useNavigate()
  const [formData, setFormData] = useState(null)
  const [loading, setLoading]   = useState(false)
  const [errors, setErrors]     = useState({})

  useEffect(() => {
    const fetchData = async () => {
      try {
        const res = await keluargaService.getById(id)
        const { no_kk, kepala_keluarga, alamat } = res.data
        setFormData({ no_kk, kepala_keluarga, alamat })
      } catch {
        alert('Data tidak ditemukan')
        navigate('/keluarga')
      }
    }
    fetchData()
  }, [id])

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value })
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setLoading(true)
    setErrors({})

    try {
      await keluargaService.update(id, formData)
      navigate('/keluarga')
    } catch (err) {
      if (err.response?.status === 422) {
        setErrors(err.response.data.errors || {})
      } else {
        alert('Terjadi kesalahan, coba lagi')
      }
    } finally {
      setLoading(false)
    }
  }

  if (!formData) return <div className="card loading">Memuat data...</div>

  return (
    <div className="card">
      <div className="page-header">
        <span className="page-title">Edit Data Keluarga</span>
      </div>

      {Object.keys(errors).length > 0 && (
        <div className="alert alert-error">
          {Object.values(errors).flat().map((msg, i) => (
            <div key={i}>• {msg}</div>
          ))}
        </div>
      )}

      <KeluargaForm
        formData={formData}
        onChange={handleChange}
        onSubmit={handleSubmit}
        loading={loading}
        isEdit={true}
      />
    </div>
  )
}
