import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 5,           // berapa virtual user
  duration: '10s',  // durasi tes
};

export default function () {
  const baseUrl = 'http://127.0.0.1:8000';

  // 1️⃣ GET halaman login -> ambil token CSRF
  const loginPage = http.get(`${baseUrl}/login`);

  check(loginPage, {
    'halaman login status 200': (r) => r.status === 200,
    'halaman login berisi _token': (r) => r.body.includes('_token'),
  });

  // ambil token CSRF dari HTML
  let tokenMatch = loginPage.body.match(/name="_token" value="(.+?)"/);
  let token = tokenMatch ? tokenMatch[1] : '';

  check(token, {
    'token berhasil diambil': (val) => val !== '',
  });

  // 2️⃣ POST /login dengan email, password, dan CSRF token
  const payload = {
    email: 'admin@mail.com',  // GANTI kalau kredensialmu beda
    password: 'Admin123@',    // GANTI kalau perlu
    _token: token,
  };

  const headers = {
    'Content-Type': 'application/x-www-form-urlencoded',
  };

  const loginRes = http.post(`${baseUrl}/login`, payload, { headers });

  check(loginRes, {
    // Laravel biasanya 302 redirect, tapi kalau k6 mengikuti redirect
    // bisa kebaca 200 juga, jadi kita anggap < 400 = OK
    'login response OK (status < 400)': (r) => r.status < 400,
  });

  // 3️⃣ GET /dashboard setelah login
  const dashboard = http.get(`${baseUrl}/dashboard`);

  check(dashboard, {
    'dashboard bisa diakses (status 200)': (r) => r.status === 200,
    // sesuaikan teks yang pasti ada di dashboard-mu
    'dashboard berisi teks Dashboard/Admin': (r) =>
      r.body.includes('Dashboard') ||
      r.body.includes('Admin') ||
      r.body.includes('Sistem Rujuk Balik'),
  });

  sleep(1);
}
