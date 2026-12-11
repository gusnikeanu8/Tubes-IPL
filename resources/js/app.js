import { initPasswordToggle } from './password-toggle';
import { initLoginValidation } from './login-validation';
import { initSubmitLock } from './submit-lock';
import { initDashboard } from './dashboard';
import { initHistori } from './histori';

const initializeApp = () => {
    initPasswordToggle();
    initLoginValidation();
    initSubmitLock();
    initDashboard();
    initHistori();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeApp);
} else {
    initializeApp();
}
