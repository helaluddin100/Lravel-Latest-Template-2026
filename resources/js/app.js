import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('adminLayout', {
        mobileSidebar: false,

        toggleMobileSidebar() {
            this.mobileSidebar = !this.mobileSidebar;
        },

        closeMobileSidebar() {
            this.mobileSidebar = false;
        },
    });
});

Alpine.start();
