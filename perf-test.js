import http from 'k6/http';
import { check, sleep } from 'k6';

// Define explicit Performance KPIs (Matching your test plan criteria)
export const options = {
    stages: [
        { duration: '1m', target: 20 },  // Ramp up from 1 to 20 virtual users in 1 minute
        { duration: '3m', target: 20 },  // Stay at 20 concurrent users for 3 minutes (Load Test)
        { duration: '1m', target: 50 },  // Spike up to 50 concurrent users (Stress Test)
        { duration: '1m', target: 0 },   // Ramp down to 0 users
    ],
    thresholds: {
        http_req_duration: ['p(95)<2000'], // 95% of requests must complete under 2 seconds (2000ms)
        http_req_failed: ['rate<0.01'],    // Error rate must be less than 1%
    },
};

const BASE_URL = 'http://localhost:8000';

export default function () {
    // 1. Define active session cookies to bypass security routing
    const jar = http.cookieJar();
    jar.set(BASE_URL, 'PHPSESSID', 'your_active_admin_session_cookie_here');

    // 2. Test Scenario A: Accessing the Dashboard & rendering reports
    let resDashboard = http.get(`${BASE_URL}/index.php?page=admin&action=laporan`);
    check(resDashboard, {
        'Dashboard status is 200': (r) => r.status === 200,
        'Dashboard loads < 2s': (r) => r.timings.duration < 2000,
    });
    sleep(1); // Simulate user read-time

    // 3. Test Scenario B: Triggering the heavy CSV compilation query
    let resDownload = http.get(`${BASE_URL}/index.php?page=admin&action=laporan&download=true`); // adjust to your actual download query param
    check(resDownload, {
        'CSV Download status is 200': (r) => r.status === 200,
        'CSV streams efficiently': (r) => r.body.length > 0,
    });
    sleep(2);
}