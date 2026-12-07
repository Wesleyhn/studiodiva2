/**
 * Comportamentos pequenos que melhoram o HTML do PHP sem precisar de uma ilha React.
 * Usam delegação de eventos, então funcionam também em conteúdo inserido depois (AJAX).
 */

// Botões − / + do campo de quantidade (inseridos em inc/woocommerce.php)
document.addEventListener('click', (event) => {
  const button = (event.target as HTMLElement).closest<HTMLButtonElement>('[data-qty-step]')
  if (!button) return

  const input = button.parentElement?.querySelector<HTMLInputElement>('input.qty')
  if (!input) return

  const step = Number(input.step) || 1
  const min = input.min === '' ? 1 : Number(input.min)
  const max = input.max === '' ? Infinity : Number(input.max)
  const next = (Number(input.value) || 0) + step * Number(button.dataset.qtyStep)

  input.value = String(Math.min(max, Math.max(min, next)))
  input.dispatchEvent(new Event('change', { bubbles: true }))
})

// Formulários com data-autosubmit enviam ao mudar qualquer campo (filtros da loja)
document.addEventListener('change', (event) => {
  const field = event.target as HTMLInputElement
  const form = field.form
  if (form?.hasAttribute('data-autosubmit')) form.requestSubmit()
})

// <details data-open-desktop> fica aberto a partir de 1024px (filtros da loja)
const desktop = window.matchMedia('(min-width: 1024px)')
const syncDetails = () =>
  document.querySelectorAll<HTMLDetailsElement>('details[data-open-desktop]').forEach((el) => {
    el.open = desktop.matches
  })
syncDetails()
desktop.addEventListener('change', syncDetails)

/* -------------------------------------------------------------------------
 * Sacola e checkout (os scripts do WooCommerce usam jQuery e eventos próprios)
 * ---------------------------------------------------------------------- */
type JQueryLike = (target: unknown) => {
  on: (events: string, handler: () => void) => void
  trigger: (event: string) => void
}
const jq = () => (window as unknown as { jQuery?: JQueryLike }).jQuery

// Sacola: atualiza sozinha ao mudar a quantidade (sem botão "Atualizar")
let cartTimer: number | undefined
document.addEventListener('change', (event) => {
  const input = event.target as HTMLElement
  if (!input.matches('.woocommerce-cart-form input.qty')) return

  window.clearTimeout(cartTimer)
  cartTimer = window.setTimeout(() => {
    const button = document.querySelector<HTMLButtonElement>('.woocommerce-cart-form [name="update_cart"]')
    if (!button) return
    button.disabled = false
    button.click()
  }, 500)
})

// Checkout: mostra o endereço só para entrega, e o aviso de retirada só para retirada
const PICKUP = /^(local_pickup|pickup_location)/
function syncDelivery() {
  const chosen = document.querySelector<HTMLInputElement>(
    'input[name^="shipping_method"][type="radio"]:checked, input[name^="shipping_method"][type="hidden"]',
  )
  if (!chosen) return
  const pickup = PICKUP.test(chosen.value)
  document.querySelectorAll<HTMLElement>('[data-delivery-only]').forEach((el) => (el.hidden = pickup))
  document.querySelectorAll<HTMLElement>('[data-pickup-only]').forEach((el) => (el.hidden = !pickup))
}
document.addEventListener('change', (event) => {
  if ((event.target as HTMLElement).matches('input[name^="shipping_method"]')) syncDelivery()
})

const $ = jq()
if ($) {
  // O desconto Pix e o texto do botão dependem da forma de pagamento: recalcula ao trocar
  $(document.body).on('payment_method_selected', () => $(document.body).trigger('update_checkout'))
  $(document.body).on('updated_checkout', syncDelivery)

  // Contagens ("N itens" no título e "Sacola (N)" no topo) depois de atualizar a sacola via AJAX
  $(document.body).on('updated_wc_div', () => {
    const count = Number(document.querySelector<HTMLElement>('.woocommerce-cart-form')?.dataset.cartCount ?? 0)
    document.querySelectorAll('[data-cart-count-label]').forEach((el) => {
      el.textContent = `${count} ${count === 1 ? 'item' : 'itens'}`
    })
    document.querySelectorAll('.sd-cart-count').forEach((el) => (el.textContent = `(${count})`))
  })
}

// Máscaras simples: CPF e WhatsApp
const masks: Record<string, (digits: string) => string> = {
  billing_cpf: (d) =>
    d
      .slice(0, 11)
      .replace(/(\d{3})(\d)/, '$1.$2')
      .replace(/(\d{3})\.(\d{3})(\d)/, '$1.$2.$3')
      .replace(/\.(\d{3})(\d{1,2})$/, '.$1-$2'),
  billing_phone: (d) => {
    d = d.slice(0, 11)
    if (d.length <= 2) return d ? `(${d}` : ''
    const local = d.slice(2)
    const split = local.length > 8 ? 5 : 4
    return `(${d.slice(0, 2)}) ${local.slice(0, split)}${local.length > split ? '-' + local.slice(split) : ''}`
  },
}
document.addEventListener('input', (event) => {
  const input = event.target as HTMLInputElement
  const mask = masks[input.id]
  if (mask) input.value = mask(input.value.replace(/\D/g, ''))
})
