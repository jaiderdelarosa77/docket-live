import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import { createBrowserRouter, Navigate, RouterProvider } from 'react-router-dom'
import './index.css'
import App from './App.tsx'
import { EditorPlayground } from './dev/EditorPlayground.tsx'
import { LoginPlayground } from './dev/LoginPlayground.tsx'
import { SalaPage } from './pages/SalaPage.tsx'
import { SesionesPage } from './pages/SesionesPage.tsx'
import { BusquedaPage } from './pages/BusquedaPage.tsx'
import { AdminLayout } from './components/admin/AdminLayout.tsx'
import { AdminSeccionesPage } from './pages/admin/AdminSeccionesPage.tsx'
import { AdminDespachosPage } from './pages/admin/AdminDespachosPage.tsx'
import { AdminUsuariosPage } from './pages/admin/AdminUsuariosPage.tsx'
import { AdminSesionesPage } from './pages/admin/AdminSesionesPage.tsx'
import { AdminBloqueosPage } from './pages/admin/AdminBloqueosPage.tsx'
import { AdminAuditoriaPage } from './pages/admin/AdminAuditoriaPage.tsx'
import { Toaster } from '@/components/ui/sonner'
import { TooltipProvider } from '@/components/ui/tooltip'
import { ConfirmProvider } from '@/components/ConfirmDialog'

const router = createBrowserRouter([
  { path: '/', element: <App /> },
  { path: '/sala', element: <SalaPage /> },
  { path: '/sala/:sesionId', element: <SalaPage /> },
  { path: '/sesiones', element: <SesionesPage /> },
  { path: '/sesiones/:sesionId', element: <SesionesPage /> },
  { path: '/buscar', element: <BusquedaPage /> },
  {
    path: '/admin',
    element: <AdminLayout />,
    children: [
      { index: true, element: <Navigate to="secciones" replace /> },
      { path: 'secciones', element: <AdminSeccionesPage /> },
      { path: 'despachos', element: <AdminDespachosPage /> },
      { path: 'usuarios', element: <AdminUsuariosPage /> },
      { path: 'sesiones', element: <AdminSesionesPage /> },
      { path: 'bloqueos', element: <AdminBloqueosPage /> },
      { path: 'auditoria', element: <AdminAuditoriaPage /> },
    ],
  },
  // Temporal — login de desarrollo hasta la Fase 4, Paso 4 (login real).
  { path: '/dev/login', element: <LoginPlayground /> },
  // Temporal — verificación manual de la Fase 2, se borra en Fase 4.
  { path: '/dev/editor/:puntoId', element: <EditorPlayground /> },
])

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <TooltipProvider>
      <ConfirmProvider>
        <RouterProvider router={router} />
        <Toaster />
      </ConfirmProvider>
    </TooltipProvider>
  </StrictMode>,
)
