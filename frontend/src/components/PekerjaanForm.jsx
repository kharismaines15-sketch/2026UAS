import React from 'react'

export default function PekerjaanForm({ formData, onChange, onSubmit, loading, isEdit }) {
  return (
    <form onSubmit={onSubmit}>
      <div className="form-group">
        <label>Nama Pekerjaan</label>
        <input
          type="text"
          name="nama"
          value={formData.nama}
          onChange={onChange}
          placeholder="Pegawai Negeri"
          required
        />
      </div>

      <div className="actions" style={{ marginTop: 16 }}>
        <button type="submit" className="btn btn-primary" disabled={loading}>
          {loading ? 'Menyimpan...' : (isEdit ? 'Update Data' : 'Simpan Data')}
        </button>
        <a href="/pekerjaan" className="btn btn-secondary">Batal</a>
      </div>
    </form>
  )
}
