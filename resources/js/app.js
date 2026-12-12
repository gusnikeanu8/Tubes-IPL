import { initPasswordToggle } from './password-toggle';
import { initLoginValidation } from './login-validation';
import { initSubmitLock } from './submit-lock';
<<<<<<< Updated upstream
=======
import { initDashboard } from './dashboard';
import { initPerhitungan } from './perhitungan';
import { initPembayaran } from './pembayaran';
import { initHistori } from './histori';
import { initHrdDialogs } from './hrd-dialogs';
>>>>>>> Stashed changes

const initializeLoginPage = () => {
    initPasswordToggle();
    initLoginValidation();
    initSubmitLock();
<<<<<<< Updated upstream
=======
    initDashboard();
    initPerhitungan();
    initPembayaran();
    initHistori();
    initHrdDialogs();
>>>>>>> Stashed changes
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeLoginPage);
} else {
    initializeLoginPage();
}
