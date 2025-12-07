class SpkSidebar extends HTMLElement {
  connectedCallback() {
    fetch('../components/sidebar/sidebar.php')
      .then(response => response.text())
      .then(data => {
        this.innerHTML = data;
        // Inisialisasi ulang sidebar toggler dan menu
        if (window.initSidebarToggler) {
          window.initSidebarToggler();
        }
        if (window.initSidebarMenu) {
          window.initSidebarMenu();
        }
      })
      .catch(error => console.error('Error loading sidebar:', error));
  }
}
customElements.define('spk-sidebar', SpkSidebar);