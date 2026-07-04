import React, { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import { keluargaService } from '../services/api'

export default function ListKeluarga() {
  const [data, setData]       = useState([])
  const [loading, setLoading] = useState(true)
  const [alert, setAlert]     = useState(null)

  const [showModal, setShowModal]       = useState(false)
  const [selectedId, setSelectedId]     = useState(null)
  const [selectedNama, setSelectedNama] = useState('')

  useEffect(() => { fetchData() }, [])

  const fetchData = async () => {
    setLoading(true)
    try {
      const res = await keluargaService.getAll()
      setData(res.data)
    } catch {
      showAlert('Gagal memuat data', 'error')
    } finally {
      setLoading(false)
    }
  }

  const showAlert = (message, type = 'success') => {
    setAlert({ message, type })
    setTimeout(() => setAlert(null), 3000)
  }

  const bukaModalHapus = (id, nama) => {
    setSelectedId(id); setSelectedNama(nama); setShowModal(true)
  }

  const konfirmasiHapus = async () => {
    try {
      await keluargaService.delete(selectedId)
      showAlert('Data berhasil dihapus')
      setShowModal(false)
      fetchData()
    } catch (err) {
      showAlert(err.response?.data?.message || 'Gagal menghapus data', 'error')
      setShowModal(false)
    }
  }

  return (
    <div>
      <div className="card">
        <div className="page-header">
          <span className="page-title">Daftar Keluarga</span>
          <Link to="/keluarga/tambah" className="btn btn-primary">+ Tambah Data</Link>
        </div>

        {alert && (
          <div className={`alert alert-${alert.type}`}>{alert.message}</div>
        )}

        {loading ? (
          <div className="loading">Memuat data...</div>
        ) : (
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>No. KK</th>
                <th>Kepala Keluarga</th>
                <th>Alamat</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {data.length === 0 && (
                <tr><td colSpan="5" style={{ textAlign: 'center', color: '#9ca3af' }}>Belum ada data</td></tr>
              )}
              {data.map((item, index) => (
                <tr key={item.id}>
                  <td>{index + 1}</td>
                  <td>{item.no_kk}</td>
                  <td>{item.kepala_keluarga}</td>
                  <td>{item.alamat}</td>
                  <td>
                    <div className="actions">
                      <Link to={`/keluarga/edit/${item.id}`} className="btn btn-warning">Edit</Link>
                      <button className="btn btn-danger" onClick={() => bukaModalHapus(item.id, item.kepala_keluarga)}>
                        Hapus
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>

      {showModal && (
        <div className="modal-overlay">
          <div className="modal">
            <h3>Konfirmasi Hapus</h3>
            <p>Hapus permanen keluarga <strong>{selectedNama}</strong>?<br />Data tidak dapat dipulihkan.</p>
            <div className="modal-buttons">
              <button className="btn btn-secondary" onClick={() => setShowModal(false)}>Batal</button>
              <button className="btn btn-danger" onClick={konfirmasiHapus}>Ya, Hapus</button>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
