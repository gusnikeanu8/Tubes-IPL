const CONFIG = {
    selectors: {
        inputBox: '[data-input-box]',
        input: '[data-password-input]',
        toggle: '[data-password-toggle]',
        hiddenIcon: '[data-password-icon-hidden]',
        visibleIcon: '[data-password-icon-visible]',
    },
    classes: {
        hidden: 'd-none',
    },
    types: {
        hidden: 'password',
        visible: 'text',
    },
    labels: {
        show: 'Tampilkan password',
        hide: 'Sembunyikan password',
    },
};

const updateToggleIcons = (toggleButton, isVisible) => {
    const hiddenIcon = toggleButton.querySelector(CONFIG.selectors.hiddenIcon);
    const visibleIcon = toggleButton.querySelector(CONFIG.selectors.visibleIcon);

    hiddenIcon?.classList.toggle(CONFIG.classes.hidden, isVisible);
    visibleIcon?.classList.toggle(CONFIG.classes.hidden, !isVisible);
};

const updateToggleAttributes = (toggleButton, isVisible) => {
    const nextLabel = isVisible ? CONFIG.labels.hide : CONFIG.labels.show;

    toggleButton.setAttribute('aria-pressed', String(isVisible));
    toggleButton.setAttribute('aria-label', nextLabel);
};

const handleToggleClick = (event) => {
    const toggleButton = event.currentTarget;
    const inputBox = toggleButton.closest(CONFIG.selectors.inputBox);
    const passwordInput = inputBox?.querySelector(CONFIG.selectors.input);

    if (!passwordInput) {
        return;
    }

    const shouldShow = passwordInput.type === CONFIG.types.hidden;
    passwordInput.type = shouldShow ? CONFIG.types.visible : CONFIG.types.hidden;

    updateToggleAttributes(toggleButton, shouldShow);
    updateToggleIcons(toggleButton, shouldShow);
};

export const initPasswordToggle = () => {
    const toggleButtons = document.querySelectorAll(CONFIG.selectors.toggle);

    toggleButtons.forEach((button) => {
        button.addEventListener('click', handleToggleClick);
    });
};
