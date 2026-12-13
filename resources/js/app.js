import { initPasswordToggle } from './password-toggle';
import { initLoginValidation } from './login-validation';
import { initSubmitLock } from './submit-lock';
import { initDashboard } from './dashboard';
import { initPerhitungan } from './perhitungan';
import { initPembayaran } from './pembayaran';
import { initHistori } from './histori';

const initializeApp = () => {
    initPasswordToggle();
    initLoginValidation();
    initSubmitLock();
    initDashboard();
    initPerhitungan();
    initPembayaran();
    initHistori();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeApp);
} else {
    initializeApp();
}
