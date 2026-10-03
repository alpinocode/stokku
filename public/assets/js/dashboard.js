const sidebar = document.getElementById('sidebar');
const sidebarBackdrop = document.getElementById('sidebar-backdrop');
const logoutModal = document.getElementById('logout-modal');
const notificationPanel = document.getElementById('notification-panel');
const notificationButton = document.getElementById('notification-button');

const closeSidebar = () => {
    sidebar.classList.add('-translate-x-full');
    sidebarBackdrop.classList.add('hidden');
};

document.getElementById('open-sidebar').addEventListener('click', () => {
    sidebar.classList.remove('-translate-x-full');
    sidebarBackdrop.classList.remove('hidden');
});
sidebarBackdrop.addEventListener('click', closeSidebar);
document.getElementById('logout-button').addEventListener('click', () => {
    logoutModal.classList.remove('hidden');
    logoutModal.classList.add('flex');
});
document.getElementById('cancel-logout').addEventListener('click', () => {        logoutModal.classList.add('hidden');
    logoutModal.classList.remove('flex');
});
logoutModal.addEventListener('click', (event) => {
    if (event.target === logoutModal) {
        logoutModal.classList.add('hidden');
        logoutModal.classList.remove('flex');
    }
});
notificationButton.addEventListener('click', () => {
    const isHidden = notificationPanel.classList.toggle('hidden');
    notificationButton.setAttribute('aria-expanded', String(!isHidden));
});