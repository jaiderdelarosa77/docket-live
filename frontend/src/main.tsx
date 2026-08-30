import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import { createBrowserRouter, RouterProvider } from 'react-router-dom'
import './index.css'
import App from './App.tsx'
import { EditorPlayground } from './dev/EditorPlayground.tsx'

const router = createBrowserRouter([
  { path: '/', element: <App /> },
  // Temporal — verificación manual de la Fase 2, se borra en Fase 4.
  { path: '/dev/editor/:puntoId', element: <EditorPlayground /> },
])

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <RouterProvider router={router} />
  </StrictMode>,
)
