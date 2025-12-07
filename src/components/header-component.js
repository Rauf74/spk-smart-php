class SpkHeader extends HTMLElement {
  connectedCallback() {
    fetch('../components/header/header.php')
      .then(response => response.text())
      .then(data => {
        this.innerHTML = data;
        // Inisialisasi ulang toggler untuk header (jika ada)
        if (window.initSidebarToggler) {
          window.initSidebarToggler();
        }
      })
      .catch(error => console.error('Error loading header:', error));
  }
}
customElements.define('spk-header', SpkHeader);