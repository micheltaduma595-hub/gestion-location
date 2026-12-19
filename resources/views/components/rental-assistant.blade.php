<div class="rental-assistant" data-endpoint="{{ route('rental-assistant.ask', [], false) }}" data-csrf-token="{{ csrf_token() }}">
    <button class="rental-assistant-toggle" type="button" aria-expanded="false" aria-controls="rentalAssistantPanel">
        <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
        <span>Assistant locatif</span>
    </button>

    <section class="rental-assistant-panel" id="rentalAssistantPanel" aria-label="Assistant locatif" hidden>
        <div class="rental-assistant-header">
            <div>
                <strong>Assistant locatif</strong>
                <p>Posez une question générale sur nos services.</p>
            </div>
            <button class="rental-assistant-close" type="button" aria-label="Fermer">&times;</button>
        </div>
        <div class="rental-assistant-messages" aria-live="polite">
            <p class="rental-assistant-message rental-assistant-reply">Bonjour ! Comment puis-je vous aider pour votre recherche ou votre location ?</p>
        </div>
        <form class="rental-assistant-form">
            <label class="visually-hidden" for="rentalAssistantQuestion">Votre question</label>
            <textarea id="rentalAssistantQuestion" name="question" rows="2" minlength="2" maxlength="1000" placeholder="Écrivez votre question..." required></textarea>
            <button type="submit" aria-label="Envoyer la question"><i class="bi bi-send-fill" aria-hidden="true"></i></button>
        </form>
        <p class="rental-assistant-note">Ne partagez pas de données personnelles ou bancaires.</p>
    </section>
</div>

<style>
    .rental-assistant { position: fixed; right: 1.25rem; bottom: 1.25rem; z-index: 1050; font-family: inherit; }
    .rental-assistant-toggle { display: flex; align-items: center; gap: .55rem; padding: .8rem 1rem; border: 0; border-radius: 999px; background: #0d6efd; color: #fff; box-shadow: 0 4px 16px #0003; font-weight: 600; }
    .rental-assistant-panel { position: absolute; right: 0; bottom: 4.25rem; display: flex; flex-direction: column; width: min(360px, calc(100vw - 2rem)); max-height: min(520px, calc(100vh - 7rem)); overflow: hidden; border: 1px solid #dee2e6; border-radius: 1rem; background: #fff; color: #212529; box-shadow: 0 8px 32px #0003; }
    .rental-assistant-panel[hidden] { display: none; }
    .rental-assistant-header { display: flex; justify-content: space-between; align-items: flex-start; padding: 1rem; background: #0d6efd; color: #fff; }
    .rental-assistant-header p { margin: .25rem 0 0; font-size: .85rem; opacity: .9; }
    .rental-assistant-close { border: 0; background: transparent; color: #fff; font-size: 1.5rem; line-height: 1; }
    .rental-assistant-messages { display: flex; flex: 1; flex-direction: column; gap: .65rem; overflow-y: auto; padding: 1rem; }
    .rental-assistant-message { max-width: 90%; margin: 0; padding: .65rem .8rem; border-radius: .8rem; white-space: pre-wrap; overflow-wrap: anywhere; font-size: .92rem; }
    .rental-assistant-reply { align-self: flex-start; background: #f1f3f5; }
    .rental-assistant-question { align-self: flex-end; background: #0d6efd; color: #fff; }
    .rental-assistant-form { display: flex; gap: .5rem; align-items: flex-end; padding: .75rem; border-top: 1px solid #dee2e6; }
    .rental-assistant-form textarea { flex: 1; min-width: 0; resize: vertical; padding: .55rem .65rem; border: 1px solid #ced4da; border-radius: .5rem; font: inherit; font-size: .9rem; }
    .rental-assistant-form button { width: 2.5rem; height: 2.5rem; border: 0; border-radius: .5rem; background: #0d6efd; color: #fff; }
    .rental-assistant-note { margin: 0; padding: 0 .75rem .65rem; color: #6c757d; font-size: .72rem; }
</style>

<script>
    (() => {
        const widget = document.querySelector('.rental-assistant');
        if (!widget) return;

        const panel = widget.querySelector('.rental-assistant-panel');
        const toggle = widget.querySelector('.rental-assistant-toggle');
        const close = widget.querySelector('.rental-assistant-close');
        const form = widget.querySelector('.rental-assistant-form');
        const input = form.querySelector('textarea');
        const messages = widget.querySelector('.rental-assistant-messages');
        const submit = form.querySelector('button');

        const setOpen = (open) => {
            panel.hidden = !open;
            toggle.setAttribute('aria-expanded', String(open));
            if (open) input.focus();
        };

        const addMessage = (text, className) => {
            const message = document.createElement('p');
            message.className = `rental-assistant-message ${className}`;
            message.textContent = text;
            messages.append(message);
            messages.scrollTop = messages.scrollHeight;
            return message;
        };

        toggle.addEventListener('click', () => setOpen(panel.hidden));
        close.addEventListener('click', () => setOpen(false));

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const question = input.value.trim();
            if (question.length < 2) return;

            addMessage(question, 'rental-assistant-question');
            input.value = '';
            input.disabled = true;
            submit.disabled = true;
            const pending = addMessage('Je prépare une réponse…', 'rental-assistant-reply');

            try {
                const response = await fetch(widget.dataset.endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': widget.dataset.csrfToken,
                    },
                    body: JSON.stringify({ question }),
                });
                const data = await response.json();
                pending.textContent = response.ok ? data.answer : data.message || 'Impossible de répondre pour le moment.';
            } catch {
                pending.textContent = 'Impossible de joindre le service. Réessayez plus tard.';
            } finally {
                input.disabled = false;
                submit.disabled = false;
                input.focus();
                messages.scrollTop = messages.scrollHeight;
            }
        });
    })();
</script>
