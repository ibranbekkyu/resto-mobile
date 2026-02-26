export interface User {
    id: string;
    email: string;
    role: 'konsumen' | 'pegawai' | 'admin';
    name: string;
}

const API_URL = 'http://127.0.0.1:8000'; // Menggunakan IP untuk kestabilan di Windows

export const authService = {
    login: async (identifier: string, password: string): Promise<User | null> => {
        try {
            const response = await fetch(`${API_URL}/login.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ identifier, password })
            });

            if (!response.ok) return null;

            const data = await response.json();
            if (data.status === 'success') {
                return data.user;
            }
            return null;
        } catch (error) {
            console.error('Login error:', error);
            return null;
        }
    },
    register: async (username: string, email: string, password: string): Promise<{ success: boolean; message: string }> => {
        try {
            const response = await fetch(`${API_URL}/register.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, email, password })
            });

            const data = await response.json();
            return {
                success: data.status === 'success',
                message: data.message
            };
        } catch (error) {
            console.error('Registration error:', error);
            return { success: false, message: 'Gagal menghubungi server. Pastikan backend API (jalankan_api.bat) sudah aktif.' };
        }
    },
    testConnection: async (): Promise<{ success: boolean; message: string }> => {
        try {
            const response = await fetch(`${API_URL}/ping.php`);
            if (response.ok) {
                return { success: true, message: 'Terhubung ke API' };
            } else {
                return { success: false, message: `Gagal terhubung ke API (Status: ${response.status})` };
            }
        } catch (error) {
            console.error('Connection test error:', error);
            return { success: false, message: 'Backend API tidak aktif. Silakan jalankan jalankan_api.bat' };
        }
    }
};
