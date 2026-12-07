export {}
declare global {
  interface Window {
    studioDiva: { apiUrl: string; nonce: string; siteUrl: string }
  }
}