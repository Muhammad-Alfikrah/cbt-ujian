import http from 'k6/http';
import { check } from 'k6';
import { SharedArray } from 'k6/data';

const BASE_URL = __ENV.BASE_URL || 'http://cbt-ujian.test';

// Baca akun.csv, tahan BOM, CRLF, dan pemisah koma atau titik koma
const akun = new SharedArray('akun', function () {
  return open('./akun-import.csv')
    .replace(/^\uFEFF/, '')
    .split(/\r?\n/)
    .slice(1)
    .map((baris) => baris.split(/[;,]/))
    .filter((k) => k[0] && k[0].trim() !== '')
    .map((k) => {
      const [bulan, hari, tahun] = k[2].trim().split('/');
      return {
        email: `${k[0].trim()}@cbt.local`,
        password: `${tahun}${bulan.padStart(2, '0')}${hari.padStart(2, '0')}`,
      };
    });
});

export const options = {
  scenarios: {
    login_serentak: {
      executor: 'per-vu-iterations',
      vus: 20,
      iterations: 1,
      maxDuration: '1m',
    },
  },
  thresholds: {
    checks: ['rate==1'],
    http_req_duration: ['p(95)<2000'],
  },
};

export default function () {
  const user = akun[(__VU - 1) % akun.length];

  // 1. Buka halaman login, ambil CSRF token
  const halaman = http.get(`${BASE_URL}/login`);
  check(halaman, { 'halaman login terbuka': (r) => r.status === 200 });

  const token = halaman.html().find('input[name=_token]').first().attr('value');

  // 2. Kirim email, password, dan token
  const hasil = http.post(`${BASE_URL}/login`, {
    _token: token,
    email: user.email,
    password: user.password,
  });

  // 3. Berhasil kalau tidak kembali ke halaman login
  check(hasil, {
    'login berhasil': (r) => r.status === 200 && !r.url.includes('/login'),
  });
}