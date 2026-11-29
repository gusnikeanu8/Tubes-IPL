const CONFIG = {
    selectors: {
        form: '[data-login-form]',
        field: '[data-validate-field]',
        wrapper: '[data-field-wrapper]',
        inputBox: '[data-input-box]',
        errorText: '[data-field-error]',
    },
    classes: {
        invalid: 'is-invalid',
    },
    attributes: {
        requiredMessage: 'data-required-message',
        ariaInvalid: 'aria-invalid',
    },
    defaultMessage: 'Kolom ini wajib diisi',
};

const getFieldElements = (field) => {
    const wrapper = field.closest(CONFIG.selectors.wrapper);

    return {
        inputBox: field.closest(CONFIG.selectors.inputBox),
        errorText: wrapper?.querySelector(CONFIG.selectors.errorText) ?? null,
    };
};

const getRequiredMessage = (field) => (
    field.getAttribute(CONFIG.attributes.requiredMessage) || CONFIG.defaultMessage
);

const showFieldError = (field, message) => {
    const { inputBox, errorText } = getFieldElements(field);

    field.classList.add(CONFIG.classes.invalid);
    field.setAttribute(CONFIG.attributes.ariaInvalid, 'true');
    inputBox?.classList.add(CONFIG.classes.invalid);

    if (errorText) {
        errorText.textContent = message;
    }
};

const clearFieldError = (field) => {
    const { inputBox, errorText } = getFieldElements(field);

    field.classList.remove(CONFIG.classes.invalid);
    field.setAttribute(CONFIG.attributes.ariaInvalid, 'false');
    inputBox?.classList.remove(CONFIG.classes.invalid);

    if (errorText) {
        errorText.textContent = '';
    }
};

const validateFields = (fields) => {
    let firstInvalidField = null;

    fields.forEach((field) => {
        if (field.value.trim() !== '') {
            clearFieldError(field);
            return;
        }

        showFieldError(field, getRequiredMessage(field));
        firstInvalidField ??= field;
    });

    return firstInvalidField;
};

const handleFormSubmit = (event) => {
    const form = event.currentTarget;
    const fields = form.querySelectorAll(CONFIG.selectors.field);
    const firstInvalidField = validateFields(fields);

    if (firstInvalidField) {
        event.preventDefault();
        firstInvalidField.focus();
    }
};

const handleFieldInput = (event) => {
    clearFieldError(event.currentTarget);
};

const attachFormValidation = (form) => {
    const fields = form.querySelectorAll(CONFIG.selectors.field);

    form.addEventListener('submit', handleFormSubmit);
    fields.forEach((field) => {
        field.addEventListener('input', handleFieldInput);
    });
};

export const initLoginValidation = () => {
    const forms = document.querySelectorAll(CONFIG.selectors.form);

    forms.forEach(attachFormValidation);
};
