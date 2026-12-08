export function initThemeToggle() {
  const root = document.documentElement
  const button = document.getElementById('theme-toggle')
  const saved = localStorage.getItem('theme')
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches

  const isDark = saved ? saved === 'dark' : prefersDark
  root.classList.toggle('dark', isDark)

  if (!button) return

  button.addEventListener('click', () => {
    const nextDark = !root.classList.contains('dark')
    root.classList.toggle('dark', nextDark)
    localStorage.setItem('theme', nextDark ? 'dark' : 'light')
  })
}

document.addEventListener('DOMContentLoaded', initThemeToggle)
