const notifications = document.querySelector('[data-site-notifications]');

if (notifications) {
    const stack = notifications.querySelector('[data-notification-stack]');
    const template = notifications.querySelector('template');

    const show = ({ message, type }) => {
        if (typeof message !== 'string' || !message.trim()) return;

        const toast = template.content.firstElementChild.cloneNode(true);
        toast.dataset.type = ['success', 'error'].includes(type) ? type : 'info';
        toast.querySelector('[data-notification-message]').textContent = message;

        const announcement = document.createElement('span');
        announcement.textContent = message;
        const role = toast.dataset.type === 'error' ? 'alert' : 'status';
        stack.prepend(toast);
        notifications.querySelector(`[role="${role}"]`).append(announcement);

        let timeout;
        const pause = () => window.clearTimeout(timeout);
        const dismiss = () => {
            pause();
            toast.remove();
            announcement.remove();
        };
        const resume = () => {
            pause();
            if (toast.dataset.type !== 'error' && !toast.matches(':hover, :focus-within')) {
                timeout = window.setTimeout(dismiss, 6500);
            }
        };

        toast.querySelector('button').addEventListener('click', dismiss);
        toast.addEventListener('pointerenter', pause);
        toast.addEventListener('pointerleave', resume);
        toast.addEventListener('focusin', pause);
        toast.addEventListener('focusout', () => queueMicrotask(resume));
        resume();
    };

    window.addEventListener('site-notify', (event) => show(event.detail ?? {}));
    if (notifications.dataset.success) {
        show({ message: notifications.dataset.success, type: 'success' });
    }
}
