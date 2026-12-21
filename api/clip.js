const { put, list, del } = require('@vercel/blob');

const VALID = /^[a-z0-9-]{1,40}$/;
const MAX = 100000;

module.exports = async (req, res) => {
  res.setHeader('Cache-Control', 'no-store');
  try {
    if (req.method === 'GET') {
      const name = String(req.query.name || '').toLowerCase();
      if (!VALID.test(name)) return res.status(400).json({ error: 'bad_name' });
      const { blobs } = await list({ prefix: `clips/${name}/` });
      if (!blobs.length) return res.json({ exists: false });
      blobs.sort((a, b) => new Date(b.uploadedAt) - new Date(a.uploadedAt));
      const r = await fetch(blobs[0].url + '?t=' + Date.now(), { cache: 'no-store' });
      if (!r.ok) return res.status(502).json({ error: 'server_error' });
      const text = await r.text();
      await del(blobs.map(b => b.url));
      return res.json({ exists: true, text });
    }
    if (req.method === 'POST') {
      const body = req.body || {};
      const name = String(body.name || '').toLowerCase();
      const text = String(body.text || '');
      if (!VALID.test(name)) return res.status(400).json({ error: 'bad_name' });
      if (!text.trim()) return res.status(400).json({ error: 'empty' });
      if (text.length > MAX) return res.status(413).json({ error: 'too_long' });
      const prefix = `clips/${name}/`;
      const { blobs } = await list({ prefix });
      if (blobs.length) await del(blobs.map(b => b.url));
      await put(`${prefix}m.txt`, text, {
        access: 'public',
        addRandomSuffix: true,
        contentType: 'text/plain; charset=utf-8',
        cacheControlMaxAge: 60,
      });
      return res.json({ ok: true });
    }
    res.setHeader('Allow', 'GET, POST');
    return res.status(405).json({ error: 'method_not_allowed' });
  } catch (e) {
    return res.status(500).json({ error: 'server_error', detail: String(e && e.message || e) });
  }
};
