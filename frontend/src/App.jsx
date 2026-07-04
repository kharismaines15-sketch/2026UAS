import React from 'react'
import { Routes, Route, Link } from 'react-router-dom'
import ListPenduduk from './pages/ListPenduduk'
import DetailPenduduk from './pages/DetailPenduduk'
import TambahPenduduk from './pages/TambahPenduduk'
import EditPenduduk from './pages/EditPenduduk'
import ListPekerjaan from './pages/ListPekerjaan'
import TambahPekerjaan from './pages/TambahPekerjaan'
import EditPekerjaan from './pages/EditPekerjaan'
import ListKeluarga from './pages/ListKeluarga'
import TambahKeluarga from './pages/TambahKeluarga'
import EditKeluarga from './pages/EditKeluarga'

export default function App() {
  return (
    <>
      <div className="navbar" style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
        <Link to="/" style={{ color: 'white', textDecoration: 'none' }}>
          Sistem Data Penduduk
        </Link>
        <div style={{ display: 'flex', gap: 16, fontSize: 14, fontWeight: 'normal' }}>
          <Link to="/" style={{ color: 'white', textDecoration: 'none' }}>Data Penduduk</Link>
          <Link to="/pekerjaan" style={{ color: 'white', textDecoration: 'none' }}>Data Pekerjaan</Link>
          <Link to="/keluarga" style={{ color: 'white', textDecoration: 'none' }}>Data Keluarga</Link>
        </div>
      </div>

      <div className="container">
        <Routes>
          <Route path="/"           element={<ListPenduduk />} />
          <Route path="/tambah"     element={<TambahPenduduk />} />
          <Route path="/detail/:id" element={<DetailPenduduk />} />
          <Route path="/edit/:id"   element={<EditPenduduk />} />

          <Route path="/pekerjaan"           element={<ListPekerjaan />} />
          <Route path="/pekerjaan/tambah"    element={<TambahPekerjaan />} />
          <Route path="/pekerjaan/edit/:id"  element={<EditPekerjaan />} />

          <Route path="/keluarga"           element={<ListKeluarga />} />
          <Route path="/keluarga/tambah"    element={<TambahKeluarga />} />
          <Route path="/keluarga/edit/:id"  element={<EditKeluarga />} />
        </Routes>
      </div>
    </>
  )
}
