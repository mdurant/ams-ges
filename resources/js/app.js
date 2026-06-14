import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST ?? window.location.hostname,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});

const realtimeSubscriptions = new Set();

const showToast = (message) => {
    const toast = document.createElement('div');
    toast.className = 'fixed right-4 top-4 z-50 rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white shadow-2xl';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
};

const dispatchRealtimeEvent = (browserEvent, livewireEvent, detail, toastMessage) => {
    window.dispatchEvent(new CustomEvent(browserEvent, { detail }));

    if (window.Livewire) {
        window.Livewire.dispatch(livewireEvent);
    }

    showToast(toastMessage);
};

const subscribe = (channel, eventName, callback) => {
    const key = `${channel}:${eventName}`;

    if (realtimeSubscriptions.has(key)) {
        return;
    }

    realtimeSubscriptions.add(key);
    window.Echo.private(channel).listen(eventName, callback);
};

const initializeRealtimeListeners = () => {
    const { dataset } = document.body;

    if (dataset.authenticated !== 'true') {
        return;
    }

    if (dataset.canListenTickets === 'true') {
        subscribe('ams.tickets', 'TicketUpdated', (event) => {
            dispatchRealtimeEvent(
                'ams-ticket-updated',
                'ams.ticket.updated',
                event,
                `Ticket actualizado · ${event.folio}: ${event.status}`,
            );
        });
    } else if (dataset.userId) {
        subscribe(`ams.users.${dataset.userId}`, 'TicketUpdated', (event) => {
            dispatchRealtimeEvent(
                'ams-ticket-updated',
                'ams.ticket.updated',
                event,
                `Ticket actualizado · ${event.folio}: ${event.status}`,
            );
        });
    }

    if (dataset.canListenAssets === 'true') {
        subscribe('ams.assets', 'AssetUpdated', (event) => {
            dispatchRealtimeEvent(
                'ams-asset-updated',
                'ams.asset.updated',
                event,
                `Activo actualizado · ${event.code}: ${event.status}`,
            );
        });
    }

    if (dataset.canListenWorkOrders === 'true') {
        subscribe('ams.work-orders', 'WorkOrderUpdated', (event) => {
            dispatchRealtimeEvent(
                'ams-work-order-updated',
                'ams.work-order.updated',
                event,
                `Orden actualizada · ${event.folio}: ${event.status}`,
            );
        });
    }

    if (dataset.canListenInventory === 'true') {
        subscribe('ams.inventory', 'InventoryUpdated', (event) => {
            dispatchRealtimeEvent(
                'ams-inventory-updated',
                'ams.inventory.updated',
                event,
                `Inventario actualizado · ${event.sku}: ${event.stock_current}`,
            );
        });
    }

    if (dataset.canListenSuppliers === 'true') {
        subscribe('ams.suppliers', 'SupplierUpdated', (event) => {
            dispatchRealtimeEvent(
                'ams-supplier-updated',
                'ams.supplier.updated',
                event,
                `Proveedor actualizado · ${event.name}`,
            );
        });
    }

    if (dataset.canListenUsers === 'true') {
        subscribe('ams.users', 'UserUpdated', (event) => {
            dispatchRealtimeEvent(
                'ams-user-updated',
                'ams.user.updated',
                event,
                `Usuario actualizado · ${event.name}`,
            );
        });
    }
};

document.addEventListener('DOMContentLoaded', initializeRealtimeListeners);
document.addEventListener('livewire:navigated', initializeRealtimeListeners);
initializeRealtimeListeners();
