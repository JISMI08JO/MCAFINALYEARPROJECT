const fs = require('fs');
const path = require('path');

const authFile = path.join(__dirname, '..', '..', 'auth.json');
export const endpoints = {
  addVCard: "/vcard/add",
  deleteVCard: (id) => `/vcard/delete/${id}`,
  editVCard: (id) => `/vcard/edit/${id}`,
  generateQr: (id) => `/vcard/qr/${id}`
};
const res = await req.get(endpoints.generateQr(cardId));


function cookieHeaderFromAuthJson() {
    if (!fs.existsSync(authFile)) {
        throw new Error(`❌ auth.json not found. Run: npm run auth:save`);
    }

    const data = JSON.parse(fs.readFileSync(authFile, 'utf8'));
    const cookies = data.cookies || [];

    return cookies.map(c => `${c.name}=${c.value}`).join('; ');
}

module.exports = { cookieHeaderFromAuthJson };
