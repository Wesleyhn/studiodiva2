import { StrictMode, type ComponentType } from 'react'
import { createRoot } from 'react-dom/client'
import './index.css'
import './behaviors'

/**
 * Ilhas React
 *
 * O PHP renderiza a página e marca os pontos interativos com:
 *   <div data-island="faq" data-props='{"items":[...]}'></div>
 * (use a função sd_island() em inc/islands.php)
 *
 * Cada arquivo em src/islands/ vira uma ilha com o mesmo nome do arquivo
 * em minúsculas (Faq.tsx → "faq") e é carregado só nas páginas que o usam.
 */
type IslandModule = { default: ComponentType<Record<string, unknown>> }

const modules = import.meta.glob<IslandModule>('./islands/*.tsx')

const islands: Record<string, () => Promise<IslandModule>> = {}
for (const [path, load] of Object.entries(modules)) {
  const name = path.split('/').pop()!.replace('.tsx', '').toLowerCase()
  islands[name] = load
}

async function mount(el: HTMLElement) {
  const name = el.dataset.island ?? ''
  const load = islands[name]
  if (!load) {
    console.warn(`[studiodiva] Ilha "${name}" não encontrada em src/islands/`)
    return
  }

  let props: Record<string, unknown> = {}
  try {
    props = el.dataset.props ? JSON.parse(el.dataset.props) : {}
  } catch {
    console.error(`[studiodiva] data-props inválido na ilha "${name}"`)
  }

  const { default: Component } = await load()
  createRoot(el).render(
    <StrictMode>
      <Component {...props} />
    </StrictMode>,
  )
}

document.querySelectorAll<HTMLElement>('[data-island]').forEach(mount)
