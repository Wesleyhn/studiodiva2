import { useEffect, useState } from 'react'

type Filter = { key: string; label: string }

type ServiceFilterProps = {
  filters?: Filter[]
  /** Seletor do container que tem os grupos e cards (renderizados pelo PHP) */
  target?: string
}

/**
 * Filtros da página Serviços.
 * Os cards são HTML do PHP com data-service-category; os grupos têm data-service-group.
 * A ilha só mostra/esconde esses elementos, então sem JS tudo continua visível.
 */
export default function ServiceFilter({ filters = [], target = '#servicos-lista' }: ServiceFilterProps) {
  const [active, setActive] = useState('todos')

  useEffect(() => {
    const root = document.querySelector(target)
    if (!root) return

    root.querySelectorAll<HTMLElement>('[data-service-category]').forEach((card) => {
      card.hidden = active !== 'todos' && card.dataset.serviceCategory !== active
    })

    // Esconde grupos que ficaram sem nenhum card visível
    root.querySelectorAll<HTMLElement>('[data-service-group]').forEach((group) => {
      group.hidden = !group.querySelector('[data-service-category]:not([hidden])')
    })
  }, [active, target])

  const all: Filter[] = [{ key: 'todos', label: 'Todos' }, ...filters]

  return (
    <div className="flex flex-wrap gap-2" role="group" aria-label="Filtrar serviços">
      {all.map((filter) => (
        <button
          key={filter.key}
          type="button"
          aria-pressed={active === filter.key}
          className={`btn ${active === filter.key ? 'btn-primary' : 'btn-outline'}`}
          onClick={() => setActive(filter.key)}
        >
          {filter.label}
        </button>
      ))}
    </div>
  )
}
