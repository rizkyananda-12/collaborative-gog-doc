const { Hocuspocus } = require('@hocuspocus/server');
const fs = require('fs');
const path = require('path');

const server = new Hocuspocus({
  async onStoreDocument({ document, context }) {
    // Simpan Yjs document state ke database/file
    const state = Y.encodeStateAsUpdate(document);
    
    // Simpan ke file (atau database BLOB)
    const filePath = path.join(__dirname, 'storage', `${context.documentId}.yjs`);
    fs.mkdirSync(path.dirname(filePath), { recursive: true });
    fs.writeFileSync(filePath, state);
  },

  async onAuthenticate({ token, context }) {
    // Validasi token Laravel (JWT/Sanctor)
    if (!token) throw new Error('Unauthorized');
    context.userId = token; 
  },

  async onLoadDocument({ document, context }) {
    // Load document state dari storage
    const filePath = path.join(__dirname, 'storage', `${context.documentId}.yjs`);
    if (fs.existsSync(filePath)) {
      const state = fs.readFileSync(filePath);
      Y.applyUpdate(document, state);
    }
  }
});

server.listen(1234, () => {
  console.log('Yjs WebSocket Server running on ws://localhost:1234');
});