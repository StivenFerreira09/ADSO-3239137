import {useState} from 'react';
import {login as apiLogin} from '../api/client.js';

export function useAuth({setBusy, setNotice}) {
    const [token, setToken] = useState('');
    const [role, setRole] = useState('');
    const [login, setLogin] = useState({
        username: '',
        password: ''
    });

    async function authenticate(event) {
        event.preventDefault();
        setBusy(true);

        try {
            const data = await apiLogin(login);

            setRole(data.role);
            setToken(data.access_token);
            setLogin({username: '', password: ''});
            setNotice('Sesión iniciada.');
        } catch (error) {
            setNotice(error.message);
        } finally {
            setBusy(false);
        }
    }

    function logout() {
        setToken('');
        setRole('');
        setNotice('');
    }

    return {
        token,
        role,
        login,
        setLogin,
        authenticate,
        logout
    };
}
