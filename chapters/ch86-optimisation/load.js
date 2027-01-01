import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
    stages: [
        { duration: '1m', target: 50 },   // slowly up to 50 visitors
        { duration: '3m', target: 50 },   // hold
        { duration: '1m', target: 200 },  // the rush
        { duration: '1m', target: 0 },
    ],
    thresholds: {
        http_req_duration: ['p(95)<500'], // 95 percent faster than half a second
        http_req_failed: ['rate<0.01'],   // fewer than 1 percent errors
    },
};

export default function () {
    const page = http.get(`${__ENV.SITE}/products`);
    check(page, { 'status is 200': (answer) => answer.status === 200 });
    sleep(Math.random() * 3 + 1);         // people read
}
