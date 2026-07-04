import React from 'react'

export default function KeluargaForm({ formData, onChange, onSubmit, loading, isEdit }) {
  return (
    <form onSubmit={onSubmit}>
      <div className="form-grid">
        <div className="form-group">
          <label>No. KK (16 digit)</label>
          <input
            type="text"
            name="no_kk"
            value={formData.no_kk}
            onChange={onChange}
            maxLength={16}
            placeholder="3201010000000001"
            required
          />
        </div>

        <div className="form-group">
          <label>Kepala Keluarga</label>
          <input
            type="text"
            name="kepala_keluarga"
            value={formData.kepala_keluarga}
            onChange={onChange}
            placeholder="Nama kepala keluarga"
            required
          />
        </div>
      </div>

      <div className="form-group">
        <label>Alamat</label>
        <textarea
          name="alamat"
          value={formData.alamat}
          onChange={onChange}
          rows={3}
          placeholder="Alamat lengkap"
          required
        />
      </div>

      <div className="actions" style={{ marginTop: 16 }}>
        <button type="submit" className="btn btn-primary" disabled={loading}>
          {loading ? 'Menyimpan...' : (isEdit ? 'Update Data' : 'Simpan Data')}
        </button>
        <a href="/keluarga" className="btn btn-secondary">Batal</a>
      </div>
    </form>
  )
}
