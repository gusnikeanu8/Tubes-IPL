import { initPasswordToggle } from './password-toggle';
import { initLoginValidation } from './login-validation';
import { initSubmitLock } from './submit-lock';

const initializeLoginPage = () => {
    initPasswordToggle();
    initLoginValidation();
    initSubmitLock();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeLoginPage);
} else {
    initializeLoginPage();
}
