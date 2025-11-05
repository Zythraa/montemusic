import { fetchData } from './api.js';

export async function getUsers() {
  return await fetchData('users/read.php');
}
