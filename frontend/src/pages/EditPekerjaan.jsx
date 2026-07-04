import React, { useState, useEffect } from 'react'
import { useParams, useNavigate } from 'react-router-dom'
import { pekerjaanService } from '../services/api'
import PekerjaanForm from '../components/PekerjaanForm'

export default function EditPekerjaan() {
  const { id } = useParams()
  const navigate = useNavigate()
  const [formData, setFormData] = useState(null)
  const [loading, setLoading]   = useState(false)
  const [errors, setErrors]     = useState({})

  useEffect(() => {
    const fetchData = async () => {
      try {
        const res = await pekerjaanService.getById(id)
        setFormData({ nama: res.data.nama })
      } catch {
        alert('Data tidak ditemukan')
        navigate('/pekerjaan')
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
      await pekerjaanService.update(id, formData)
      navigate('/pekerjaan')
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
        <span className="page-title">Edit Data Pekerjaan</span>
      </div>

      {Object.keys(errors).length > 0 && (
        <div className="alert alert-error">
          {Object.values(errors).flat().map((msg, i) => (
            <div key={i}>• {msg}</div>
          ))}
        </div>
      )}

      <PekerjaanForm
        formData={formData}
        onChange={handleChange}
        onSubmit={handleSubmit}
        loading={loading}
        isEdit={true}
      />
    </div>
  )
}
