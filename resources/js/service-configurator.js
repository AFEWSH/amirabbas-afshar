const form = document.querySelector('[data-service-configurator]');

if (form) {
    const status = form.querySelector('[data-estimate-status]');
    const error = form.querySelector('[data-estimate-error]');
    const summary = form.querySelector('[data-estimate-summary]');
    const send = form.querySelector('button[value="send"]');
    const consultation = form.querySelector('[data-consultation]');
    const fingerprint = form.elements.namedItem('fingerprint');
    const appliedPackage = form.elements.namedItem('applied_package_id');
    const draftKey = 'portfolio-service:' + form.dataset.draft;
    let request;
    let timer;
    let submitting = false;

    function applySelection(packageId, selection) {
        form.querySelectorAll('input[name="package_id"]').forEach((input) => {
            input.checked = input.value === String(packageId ?? '');
        });
        form.querySelectorAll('[data-module]').forEach((input) => {
            if (!input.disabled) input.checked = Object.hasOwn(selection, input.dataset.module);
        });
        form.querySelectorAll('[data-quantity]').forEach((input) => {
            input.value = selection[input.dataset.quantity] ?? input.dataset.default;
        });
    }

    function storeDraft(result, reset) {
        try {
            if (reset) sessionStorage.removeItem(draftKey);
            else sessionStorage.setItem(draftKey, JSON.stringify({ packageId: result.package_id, selected: result.selected }));
        } catch {
            // Estimating still works when browser storage is unavailable.
        }
    }

    async function update(intent) {
        clearTimeout(timer);
        request?.abort();
        const current = new AbortController();
        request = current;
        const values = new FormData();
        values.set('intent', intent);
        for (const [key, value] of new FormData(form)) {
            if (key === '_token' || key === 'package_id' || key.startsWith('modules[') || key.startsWith('quantities[')) {
                values.set(key, value);
            }
        }

        send.disabled = true;
        summary.setAttribute('aria-busy', 'true');
        status.textContent = form.dataset.updating;
        error.hidden = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST', headers: { Accept: 'application/json' }, body: values, signal: current.signal,
            });
            if (!response.ok) {
                const result = await response.json().catch(() => ({}));
                throw new Error(result.errors ? Object.values(result.errors).flat()[0] : form.dataset.unavailable);
            }

            const result = await response.json();
            if (request !== current) return;

            const wasOpen = summary.querySelector('[data-estimate-details]')?.open ?? true;
            summary.innerHTML = result.summary;
            const details = summary.querySelector('[data-estimate-details]');
            if (details) details.open = wasOpen;

            summary.hidden = false;
            fingerprint.value = result.fingerprint;
            appliedPackage.value = result.package_id ?? '';

            if (intent === 'reset' || intent === 'package') {
                applySelection(result.package_id, result.selected);
            }

            form.querySelectorAll('[data-module-row]').forEach((row) => {
                const input = row.querySelector('[data-module]');
                const automatic = !input.disabled && result.automatic.includes(Number(row.dataset.moduleRow));
                row.toggleAttribute('data-automatic', automatic);
                row.querySelector('[data-module-automatic]').hidden = !automatic;
                input.indeterminate = automatic && !input.checked;
            });

            storeDraft(result, intent === 'reset');
            const url = new URL(window.location.href);
            if (url.searchParams.has('package')) {
                url.searchParams.delete('package');
                window.history.replaceState(window.history.state, '', url);
            }
            status.textContent = form.dataset.updated;
            send.hidden = false;
            consultation.hidden = true;
        } catch (failure) {
            if (request !== current || failure.name === 'AbortError') return;
            error.textContent = failure instanceof TypeError ? form.dataset.unavailable : failure.message;
            error.hidden = false;
            summary.hidden = true;
            status.textContent = '';
            send.hidden = false;
        } finally {
            if (request === current && !current.signal.aborted) {
                summary.removeAttribute('aria-busy');
                send.disabled = false;
            }
        }
    }

    function updateSelection() {
        const picked = form.querySelector('input[name="package_id"]:checked')?.value ?? '';
        update(picked === appliedPackage.value ? 'estimate' : 'package');
    }

    form.addEventListener('change', (event) => {
        if (event.target.matches('input[name="package_id"], [data-module], [data-quantity]')) {
            updateSelection();
        }
    });
    form.addEventListener('input', (event) => {
        if (event.target.matches('[data-quantity]')) {
            clearTimeout(timer);
            request?.abort();
            send.disabled = true;
            timer = setTimeout(updateSelection, 250);
        }
    });
    form.addEventListener('submit', (event) => {
        const intent = event.submitter?.value;
        if (intent === 'estimate' || intent === 'reset' || intent === 'package') {
            event.preventDefault();
            if (intent === 'estimate') updateSelection();
            else update(intent);
        } else if (submitting) {
            event.preventDefault();
        } else {
            submitting = true;
        }
    });

    try {
        if (form.dataset.sent === '1') {
            sessionStorage.removeItem(draftKey);
        } else if (form.dataset.fresh === '1') {
            const draft = JSON.parse(sessionStorage.getItem(draftKey));
            if (draft) {
                applySelection(draft.packageId, draft.selected);
                update('estimate');
            }
        }
    } catch {
        // A missing or unreadable draft falls back to the server-rendered selection.
    }
}
