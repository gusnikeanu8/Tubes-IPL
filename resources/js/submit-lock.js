const CONFIG = {
    selectors: {
        form: '[data-login-form]',
        submitButton: '[data-submit-button]',
        buttonLabel: '[data-button-label]',
    },
    messages: {
        submitting: 'Memproses...',
    },
};

const updateButtonLabel = (button, text) => {
    const labelElement = button.querySelector(CONFIG.selectors.buttonLabel);

    if (labelElement) {
        labelElement.textContent = text;
        return;
    }

    button.textContent = text;
};

const lockSubmitButton = (button) => {
    const labelElement = button.querySelector(CONFIG.selectors.buttonLabel);
    const currentLabel = (labelElement ?? button).textContent;

    button.dataset.originalLabel = currentLabel;
    button.disabled = true;
    button.setAttribute('aria-disabled', 'true');
    updateButtonLabel(button, CONFIG.messages.submitting);
};

const restoreSubmitButton = (button) => {
    if (!button.dataset.originalLabel) {
        return;
    }

    button.disabled = false;
    button.removeAttribute('aria-disabled');
    updateButtonLabel(button, button.dataset.originalLabel);
};

const handleFormSubmit = (event) => {
    if (event.defaultPrevented) {
        return;
    }

    const submitButton = event.currentTarget.querySelector(CONFIG.selectors.submitButton);

    if (!submitButton) {
        return;
    }

    if (submitButton.disabled) {
        event.preventDefault();
        return;
    }

    lockSubmitButton(submitButton);
};

const attachSubmitLock = (form) => {
    form.addEventListener('submit', handleFormSubmit);
};

const restoreForms = (forms) => {
    forms.forEach((form) => {
        const button = form.querySelector(CONFIG.selectors.submitButton);
        if (button) {
            restoreSubmitButton(button);
        }
    });
};

export const initSubmitLock = () => {
    const forms = document.querySelectorAll(CONFIG.selectors.form);

    forms.forEach(attachSubmitLock);
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            restoreForms(forms);
        }
    });
};
