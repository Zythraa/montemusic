import { fetchData } from './api.js';

export async function signIn(username, password) {
  const res = await fetchData('users/login.php', {
    method: 'POST',
    body: JSON.stringify({ username, password }),
    headers: { 'Content-Type': 'application/json' }
  });
  // store userId in localStorage if successful
  return res;
}
