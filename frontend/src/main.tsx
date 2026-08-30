import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import { createBrowserRouter, RouterProvider } from 'react-router-dom'
import './index.css'
import App from './App.tsx'
import { EditorPlayground } from './dev/EditorPlayground.tsx'
import { LoginPlayground } from './dev/LoginPlayground.tsx'
import { SalaPage } from './pages/SalaPage.tsx'
import { Toaster } from '@/components/ui/sonner'
import { TooltipProvider } from '@/components/ui/tooltip'

const router = createBrowserRouter([
  { path: '/', element: <App /> },
  { path: '/sala', element: <SalaPage /> },
  { path: '/sala/:sesionId', element: <SalaPage /> },
  // Temporal — login de desarrollo hasta la Fase 4, Paso 4 (login real).
  { path: '/dev/login', element: <LoginPlayground /> },
  // Temporal — verificación manual de la Fase 2, se borra en Fase 4.
  { path: '/dev/editor/:puntoId', element: <EditorPlayground /> },
])

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <TooltipProvider>
      <RouterProvider router={router} />
      <Toaster />
    </TooltipProvider>
  </StrictMode>,
)
