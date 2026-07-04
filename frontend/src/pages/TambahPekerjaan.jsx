import React, { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { pekerjaanService } from '../services/api'
import PekerjaanForm from '../components/PekerjaanForm'

export default function TambahPekerjaan() {
  const navigate = useNavigate()
  const [formData, setFormData] = useState({ nama: '' })
  const [loading, setLoading]   = useState(false)
  const [errors, setErrors]     = useState({})

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value })
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setLoading(true)
    setErrors({})

    try {
      await pekerjaanService.create(formData)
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

  return (
    <div className="card">
      <div className="page-header">
        <span className="page-title">Tambah Data Pekerjaan</span>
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
        isEdit={false}
      />
    </div>
  )
}
