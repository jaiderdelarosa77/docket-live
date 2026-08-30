/**
 * `fecha_sala` llega del backend como "AAAA-MM-DD" (solo fecha, sin hora).
 * `new Date("2026-08-30")` la interpreta como medianoche UTC — en Bogotá
 * (UTC-5) eso se muestra como el día anterior. Forzar hora local evita el
 * corrimiento.
 */
export function fechaSalaComoLocal(fechaSala: string): Date {
  return new Date(`${fechaSala}T00:00:00`)
}
