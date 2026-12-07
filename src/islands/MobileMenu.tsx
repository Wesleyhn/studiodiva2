import { useEffect, useState } from 'react'
import { createPortal } from 'react-dom'

type Link = { label: string; url: string; current?: boolean }

type MobileMenuProps = {
  links?: Link[]
  accountUrl?: string
  cartUrl?: string
  cartCount?: number
  ctaUrl?: string
}

/** Menu do "Header / Mobile": botão que abre um painel com os links. */
export default function MobileMenu({
  links = [],
  accountUrl,
  cartUrl,
  cartCount = 0,
  ctaUrl,
}: MobileMenuProps) {
  const [open, setOpen] = useState(false)

  // Fecha com Esc e trava a rolagem da página enquanto aberto
  useEffect(() => {
    if (!open) return
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && setOpen(false)
    document.addEventListener('keydown', onKey)
    document.body.style.overflow = 'hidden'
    return () => {
      document.removeEventListener('keydown', onKey)
      document.body.style.overflow = ''
    }
  }, [open])

  return (
    <>
      <button
        type="button"
        className="flex h-11 w-11 items-center justify-center"
        aria-expanded={open}
        aria-controls="sd-mobile-menu"
        aria-label={open ? 'Fechar menu' : 'Abrir menu'}
        onClick={() => setOpen(!open)}
      >
        <span aria-hidden="true" className="relative block h-3 w-6">
          <span
            className={`absolute left-0 h-px w-6 bg-current transition-transform ${open ? 'top-1.5 rotate-45' : 'top-0'}`}
          />
          <span
            className={`absolute left-0 h-px w-6 bg-current transition-transform ${open ? 'top-1.5 -rotate-45' : 'top-3'}`}
          />
        </span>
      </button>

      {/* Portal no <body>: o backdrop-blur do header prenderia o position:fixed dentro dele */}
      {createPortal(
      <div
        id="sd-mobile-menu"
        hidden={!open}
        className="fixed inset-x-0 top-16 bottom-0 z-40 overflow-y-auto bg-page xl:hidden"
      >
        <nav aria-label="Menu principal" className="container-site py-8">
          <ul className="divide-y divide-border-default border-y border-border-default">
            {links.map((link) => (
              <li key={link.url}>
                <a
                  href={link.url}
                  className="block py-4 font-display text-h2"
                  aria-current={link.current ? 'page' : undefined}
                >
                  {link.label}
                </a>
              </li>
            ))}
          </ul>

          <div className="mt-8 flex gap-6 text-label-m uppercase text-text-secondary">
            {accountUrl && <a href={accountUrl}>Minha conta</a>}
            {cartUrl && <a href={cartUrl}>Sacola ({cartCount})</a>}
          </div>

          {ctaUrl && (
            <a href={ctaUrl} className="btn btn-primary btn-lg mt-8 w-full">
              Agendar horário
            </a>
          )}
        </nav>
      </div>,
      document.body,
      )}
    </>
  )
}
