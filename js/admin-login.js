const loginForm = document.querySelector('#admin-login-form');
const loginStatus = document.querySelector('#login-status');

if (loginForm && loginStatus) {
    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        loginStatus.hidden = true;

        try {
            const response = await fetch(loginForm.action, {
                method: 'POST',
                body: new FormData(loginForm),
                credentials: 'same-origin',
            });
            const result = (await response.text()).trim();

            if (response.ok && result === 'true') {
                window.location.assign('/admin/projects');
                return;
            }

            loginStatus.textContent = response.status === 401
                ? 'Your username or password is incorrect.'
                : 'Unable to sign in right now. Please try again.';
            loginStatus.classList.add('error');
            loginStatus.hidden = false;
        } catch {
            loginStatus.textContent = 'Unable to connect. Please try again.';
            loginStatus.classList.add('error');
            loginStatus.hidden = false;
        }
    });
}
