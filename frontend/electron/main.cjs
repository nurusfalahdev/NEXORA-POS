
const { app, BrowserWindow, shell } = require('electron');

function createWindow() {
    const win = new BrowserWindow({
        width: 1366,
        height: 850,
        minWidth: 1024,
        minHeight: 650,
        title: 'NEXORA POS',
        autoHideMenuBar: true,
        backgroundColor: '#f8f9fa',

        webPreferences: {
            nodeIntegration: false,
            contextIsolation: true,
            sandbox: true
        }
    });

    win.loadURL('http://26.127.124.151');

    win.webContents.setWindowOpenHandler(({ url }) => {
        if (url.startsWith('http://') || url.startsWith('https://')) {
            shell.openExternal(url);
        }

        return { action: 'deny' };
    });
}

app.whenReady().then(() => {
    createWindow();

    app.on('activate', () => {
        if (BrowserWindow.getAllWindows().length === 0) {
            createWindow();
        }
    });
});

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') {
        app.quit();
    }
});
