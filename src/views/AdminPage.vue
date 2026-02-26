<template>
  <ion-page>
    <div class="admin-wrapper">
      <!-- Sidebar Navigation -->
      <aside class="sidebar">
        <div class="sidebar-header">
          <div class="logo-circle">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L4.5 20.29L5.21 21L12 18L18.79 21L19.5 20.29L12 2Z" fill="#D97706"/>
            </svg>
          </div>
          <div class="header-text">
            <span class="brand-name">DELICIOSO</span>
            <span class="brand-role">Administrator</span>
          </div>
        </div>

        <nav class="sidebar-nav">
          <div 
            v-for="nav in navItems" 
            :key="nav.id"
            :class="['nav-item', { active: activeSection === nav.id }]"
            @click="activeSection = nav.id"
          >
            <ion-icon :icon="nav.icon" class="nav-icon"></ion-icon>
            <span class="nav-label">{{ nav.label }}</span>
            <div v-if="activeSection === nav.id" class="active-indicator"></div>
          </div>
        </nav>

        <div class="sidebar-footer">
          <div class="nav-item logout" @click="handleLogout">
            <ion-icon :icon="logOutOutline" class="nav-icon"></ion-icon>
            <span class="nav-label">Keluar</span>
          </div>
        </div>
      </aside>

      <!-- Main Content Area -->
      <main class="main-content">
        <header class="content-header">
          <div class="breadcrumb">
            <span class="root">Panel Admin</span>
            <ion-icon :icon="chevronForwardOutline" class="sep"></ion-icon>
            <span class="current">{{ navItems.find(n => n.id === activeSection)?.label }}</span>
          </div>
          <div class="user-profile">
            <div class="profile-info">
              <span class="user-name">Admin Delicioso</span>
              <span class="user-status">Online</span>
            </div>
            <div class="avatar">AD</div>
          </div>
        </header>

        <ion-content :fullscreen="false" class="scroll-content">
          <div class="section-container">
            <!-- DASHBOARD SECTION -->
            <div v-if="activeSection === 'overview'" class="fade-in">
              <div class="welcome-banner">
                <h2>Selamat Datang, Admin</h2>
                <p>Pantau performa restoran Anda hari ini secara real-time.</p>
              </div>

              <div class="stats-grid">
                <div class="stat-card" v-for="stat in stats" :key="stat.title">
                  <div class="stat-icon" :style="{ color: stat.color, background: stat.bg }">
                    <ion-icon :icon="stat.icon"></ion-icon>
                  </div>
                  <div class="stat-data">
                    <span class="stat-value">{{ stat.value }}</span>
                    <span class="stat-title">{{ stat.title }}</span>
                  </div>
                </div>
              </div>

              <div class="activity-section">
                <div class="activity-card">
                  <h3>Aktivitas Sistem</h3>
                  <div class="activity-list">
                    <div class="activity-pill">
                      <div class="pill-dot"></div>
                      <span class="pill-msg">Sistem Admin Delicioso telah aktif dan sinkron dengan database.</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- MANAGE MENU SECTION -->
            <div v-if="activeSection === 'menu'" class="fade-in">
              <div class="section-header">
                <div>
                  <h2>Kelola Menu</h2>
                  <p>Daftar seluruh hidangan yang tersedia di aplikasi konsumen</p>
                </div>
                <button class="add-btn" @click="openAddModal">
                  <ion-icon :icon="addOutline"></ion-icon>
                  <span>Tambah Menu</span>
                </button>
              </div>

              <div class="data-table-card">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Menu</th>
                      <th>Kategori</th>
                      <th>Harga</th>
                      <th>Stok</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="m in menuList" :key="m.id_menu">
                      <td>
                        <div class="item-cell">
                          <div class="item-img">{{ m.nama_kategori === 'Minuman' ? '🍹' : '🍽️' }}</div>
                          <span>{{ m.nama_menu }}</span>
                        </div>
                      </td>
                      <td><span class="cat-tag">{{ m.nama_kategori }}</span></td>
                      <td class="bold">Rp {{ formatPrice(m.harga) }}</td>
                      <td><span class="stock-badge">{{ m.stok > 0 ? 'Tersedia ('+m.stok+')' : 'Habis' }}</span></td>
                      <td>
                        <div class="action-row">
                          <button class="icon-btn edit" @click="openEditModal(m)"><ion-icon :icon="createOutline"></ion-icon></button>
                          <button class="icon-btn delete" @click="deleteMenu(m.id_menu)"><ion-icon :icon="trashOutline"></ion-icon></button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- MANAGE USERS SECTION -->
            <div v-if="activeSection === 'users'" class="fade-in">
              <div class="section-header">
                <div>
                  <h2>Data User</h2>
                  <p>Manajemen akun pegawai dan administrator sistem</p>
                </div>
                <button class="add-btn" @click="openAddUserModal">
                  <ion-icon :icon="personAddOutline"></ion-icon>
                  <span>Tambah User</span>
                </button>
              </div>

              <div class="user-grid">
                <div class="user-card" v-for="u in userList" :key="u.id_user">
                  <div class="u-avatar">{{ u.username.substring(0,2).toUpperCase() }}</div>
                  <div class="u-info">
                    <span class="u-name">{{ u.username }}</span>
                    <span class="u-email">{{ u.email }}</span>
                    <span class="u-role">{{ u.role }}</span>
                  </div>
                  <div class="u-actions">
                    <ion-icon :icon="createOutline" @click="openEditUserModal(u)" style="margin-right: 8px; cursor: pointer;"></ion-icon>
                    <ion-icon :icon="trashOutline" @click="deleteUser(u.id_user)" style="color: #ef4444; cursor: pointer;"></ion-icon>
                  </div>
                </div>
              </div>
            </div>

            <!-- MANAGE MEJA SECTION -->
            <div v-if="activeSection === 'meja'" class="fade-in">
              <div class="section-header">
                <div>
                  <h2>Kelola Meja</h2>
                  <p>Manajemen data meja restoran dan status ketersediaan</p>
                </div>
                <button class="add-btn" @click="openAddMejaModal">
                  <ion-icon :icon="addOutline"></ion-icon>
                  <span>Tambah Meja</span>
                </button>
              </div>

              <div class="data-table-card">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Nomor Meja</th>
                      <th>Kapasitas</th>
                      <th>Status</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="m in mejaList" :key="m.id_meja">
                      <td class="bold">Meja {{ m.no_meja }}</td>
                      <td>{{ m.kapasitas }} Orang</td>
                      <td>
                        <span :class="['cat-tag', m.status === 'available' || m.status === 'kosong' ? 'success' : 'danger']" style="background:none; border: 1px solid currentColor;">
                            {{ m.status.toUpperCase() }}
                        </span>
                      </td>
                      <td>
                        <div class="action-row">
                          <button class="icon-btn edit" @click="openEditMejaModal(m)"><ion-icon :icon="createOutline"></ion-icon></button>
                          <button class="icon-btn delete" @click="deleteMeja(m.id_meja)"><ion-icon :icon="trashOutline"></ion-icon></button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </ion-content>
      </main>

      <!-- Modals... -->
      <!-- Modal Add/Edit Menu -->
      <div v-if="isMenuModalOpen" class="modal-overlay">
          <div class="modal-card">
              <h3>{{ isEditing ? 'Edit Menu' : 'Tambah Menu Baru' }}</h3>
              <div class="modal-form">
                  <label>Nama Menu</label>
                  <input type="text" v-model="menuForm.nama_menu" placeholder="Contoh: Nasi Goreng">
                  
                  <label>Harga</label>
                  <input type="number" v-model="menuForm.harga" placeholder="0">

                  <label>Kategori</label>
                  <select v-model="menuForm.id_kategori">
                      <option :value="0" disabled>Pilih Kategori</option>
                      <option v-for="c in categories" :key="c.id_kategori" :value="Number(c.id_kategori)">
                          {{ c.nama_kategori }}
                      </option>
                  </select>
                  
                  <label>Stok</label>
                  <input type="number" v-model="menuForm.stok" placeholder="0">

                  <label>Deskripsi</label>
                  <textarea v-model="menuForm.deskripsi" placeholder="Deskripsi singkat..."></textarea>
                  
                  <div class="modal-actions">
                      <button class="btn-cancel" @click="isMenuModalOpen = false">Batal</button>
                      <button class="btn-save" @click="saveMenu">Simpan</button>
                  </div>
              </div>
          </div>
      </div>

      <!-- Modal Add/Edit User -->
      <div v-if="isUserModalOpen" class="modal-overlay">
          <div class="modal-card">
              <h3>{{ isEditing ? 'Edit User' : 'Tambah User Baru' }}</h3>
              <div class="modal-form">
                  <label>Username</label>
                  <input type="text" v-model="userForm.username" placeholder="Username">
                  
                  <label>Email</label>
                  <input type="email" v-model="userForm.email" placeholder="email@contoh.com">

                  <label>Password {{ isEditing ? '(Kosongkan jika tidak diubah)' : '' }}</label>
                  <input type="password" v-model="userForm.password" placeholder="***">

                  <label>Role</label>
                  <select v-model="userForm.role">
                      <option value="admin">Administrator</option>
                      <option value="pegawai">Pegawai</option>
                      <option value="kitchen">Kitchen</option>
                      <option value="konsumen">Konsumen</option>
                  </select>
                  
                  <div class="modal-actions">
                      <button class="btn-cancel" @click="isUserModalOpen = false">Batal</button>
                      <button class="btn-save" @click="saveUser">Simpan</button>
                  </div>
              </div>
          </div>
      </div>

      <!-- Modal Add/Edit Meja -->
      <div v-if="isMejaModalOpen" class="modal-overlay">
          <div class="modal-card">
              <h3>{{ isEditing ? 'Edit Meja' : 'Tambah Meja Baru' }}</h3>
              <div class="modal-form">
                  <label>Nomor Meja</label>
                  <input type="text" v-model="mejaForm.no_meja" placeholder="Contoh: A1">
                  
                  <label>Kapasitas (Orang)</label>
                  <input type="number" v-model="mejaForm.kapasitas" placeholder="0">

                  <label>Status</label>
                  <select v-model="mejaForm.status">
                      <option value="available">Available</option>
                      <option value="occupied">Occupied</option>
                  </select>
                  
                  <div class="modal-actions">
                      <button class="btn-cancel" @click="isMejaModalOpen = false">Batal</button>
                      <button class="btn-save" @click="saveMeja">Simpan</button>
                  </div>
              </div>
          </div>
      </div>
    </div>
  </ion-page>
</template>

<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import {
  IonPage,
  IonContent,
  IonIcon,
} from '@ionic/vue'
import { 
  gridOutline, 
  restaurantOutline, 
  peopleOutline, 
  logOutOutline,
  chevronForwardOutline,
  cartOutline,
  cashOutline,
  starOutline,
  addOutline,
  createOutline,
  trashOutline,
  personAddOutline,
} from 'ionicons/icons'

const router = useRouter()
const activeSection = ref('overview')

const navItems = [
  { id: 'overview', label: 'Dashboard', icon: gridOutline },
  { id: 'menu', label: 'Kelola Menu', icon: restaurantOutline },
  { id: 'meja', label: 'Kelola Meja', icon: gridOutline },
  { id: 'users', label: 'Data User', icon: peopleOutline },
]

const stats = ref([
  { title: 'Total Pesanan', value: '0', icon: cartOutline, color: '#D97706', bg: 'rgba(217, 119, 6, 0.1)' },
  { title: 'Pendapatan', value: 'Rp 0', icon: cashOutline, color: '#10B981', bg: 'rgba(16, 185, 129, 0.1)' },
  { title: 'Item Menu', value: '0', icon: restaurantOutline, color: '#3B82F6', bg: 'rgba(59, 130, 246, 0.1)' },
  { title: 'User Aktif', value: '0', icon: peopleOutline, color: '#8b5cf6', bg: 'rgba(139, 92, 246, 0.1)' },
])

const handleLogout = () => {
  localStorage.removeItem('user_session')
  router.push('/login')
}

// Global State
const API_URL = 'http://127.0.0.1:8000'
const isLoading = ref(false)
const isEditing = ref(false)

const formatPrice = (price: number) => {
  return new Intl.NumberFormat('id-ID').format(price)
}

// Dashboard Stats
const fetchStats = async () => {
    try {
        const res = await fetch(`${API_URL}/get_admin_stats.php`)
        const json = await res.json()
        if(json.status === 'success') {
            stats.value[0].value = json.data.total_orders
            stats.value[1].value = json.data.total_revenue
            stats.value[2].value = json.data.total_menu.toString()
            stats.value[3].value = json.data.total_users.toString()
        }
    } catch(e) { console.error('Stats load failed', e) }
}

// Menu Management
interface Menu {
    id_menu: number;
    nama_menu: string;
    harga: number;
    id_kategori: number;
    nama_kategori?: string;
    stok: number;
    deskripsi: string;
    status: string;
}

const menuList = ref<Menu[]>([])
const categories = ref<any[]>([])
const isMenuModalOpen = ref(false)
const menuForm = ref<Menu>({
    id_menu: 0,
    nama_menu: '',
    harga: 0,
    id_kategori: 0,
    stok: 0,
    deskripsi: '',
    status: 'available'
})

const fetchMenu = async () => {
    try {
        const res = await fetch(`${API_URL}/get_all_menu.php`)
        const data = await res.json()
        if(data.status === 'success') menuList.value = data.data
    } catch(e) { console.error(e) }
}

const fetchCategories = async () => {
    try {
        const res = await fetch(`${API_URL}/get_data.php`)
        const data = await res.json()
        if(data.status === 'success') categories.value = data.kategori
    } catch(e) { console.error(e) }
}

const openAddModal = () => {
    isEditing.value = false
    menuForm.value = { id_menu: 0, nama_menu: '', harga: 0, id_kategori: 0, stok: 0, deskripsi: '', status: 'available' }
    isMenuModalOpen.value = true
}

const openEditModal = (item: Menu) => {
    isEditing.value = true
    menuForm.value = { ...item }
    isMenuModalOpen.value = true
}

const saveMenu = async () => {
    const endpoint = isEditing.value ? 'update_menu.php' : 'add_menu.php'
    try {
        const res = await fetch(`${API_URL}/${endpoint}`, {
            method: 'POST',
            body: JSON.stringify(menuForm.value)
        })
        const data = await res.json()
        if(data.status === 'success') {
            isMenuModalOpen.value = false
            fetchMenu()
            fetchStats()
        } else alert(data.message)
    } catch(e) { alert('Terjadi kesalahan') }
}

const deleteMenu = async (id: number) => {
    if(!confirm('Hapus menu ini?')) return
    try {
        const res = await fetch(`${API_URL}/delete_menu.php`, {
            method: 'POST',
            body: JSON.stringify({ id_menu: id })
        })
        const data = await res.json()
        if(data.status === 'success') { fetchMenu(); fetchStats(); }
    } catch(e) { console.error(e) }
}

// User Management
interface User {
    id_user: number;
    username: string;
    email: string;
    role: string;
    password?: string;
}

const userList = ref<User[]>([])
const isUserModalOpen = ref(false)
const userForm = ref<User>({ id_user: 0, username: '', email: '', role: 'pegawai', password: '' })

const fetchUsers = async () => {
    try {
        const res = await fetch(`${API_URL}/get_users.php`)
        const data = await res.json()
        if(data.status === 'success') userList.value = data.data
    } catch(e) { console.error(e) }
}

const openAddUserModal = () => {
    isEditing.value = false
    userForm.value = { id_user: 0, username: '', email: '', role: 'pegawai', password: '' }
    isUserModalOpen.value = true
}

const openEditUserModal = (user: User) => {
    isEditing.value = true
    userForm.value = { ...user, password: '' }
    isUserModalOpen.value = true
}

const saveUser = async () => {
    const endpoint = isEditing.value ? 'update_user.php' : 'add_user.php'
    try {
        const res = await fetch(`${API_URL}/${endpoint}`, {
            method: 'POST',
            body: JSON.stringify(userForm.value)
        })
        const data = await res.json()
        if(data.status === 'success') {
            isUserModalOpen.value = false
            fetchUsers()
            fetchStats()
        } else alert(data.message)
    } catch(e) { alert('Terjadi kesalahan') }
}

const deleteUser = async (id: number) => {
    if(!confirm('Hapus user ini?')) return
    try {
        const res = await fetch(`${API_URL}/delete_user.php`, {
            method: 'POST',
            body: JSON.stringify({ id_user: id })
        })
        const data = await res.json()
        if(data.status === 'success') { fetchUsers(); fetchStats(); }
    } catch(e) { console.error(e) }
}

// Meja Management
interface Meja {
    id_meja: number;
    no_meja: string;
    kapasitas: number;
    status: string;
}

const mejaList = ref<Meja[]>([])
const isMejaModalOpen = ref(false)
const mejaForm = ref<Meja>({ id_meja: 0, no_meja: '', kapasitas: 2, status: 'available' })

const fetchMeja = async () => {
    try {
        const res = await fetch(`${API_URL}/get_meja.php`)
        const data = await res.json()
        if(data.status === 'success') mejaList.value = data.data
    } catch(e) { console.error(e) }
}

const openAddMejaModal = () => {
    isEditing.value = false
    mejaForm.value = { id_meja: 0, no_meja: '', kapasitas: 2, status: 'available' }
    isMejaModalOpen.value = true
}

const openEditMejaModal = (meja: Meja) => {
    isEditing.value = true
    mejaForm.value = { ...meja }
    isMejaModalOpen.value = true
}

const saveMeja = async () => {
    const endpoint = isEditing.value ? 'update_meja.php' : 'add_meja.php'
    try {
        const res = await fetch(`${API_URL}/${endpoint}`, {
            method: 'POST',
            body: JSON.stringify(mejaForm.value)
        })
        const data = await res.json()
        if(data.status === 'success') {
            isMejaModalOpen.value = false
            fetchMeja()
        } else alert(data.message)
    } catch(e) { alert('Terjadi kesalahan') }
}

const deleteMeja = async (id: number) => {
    if(!confirm('Hapus meja ini?')) return
    try {
        const res = await fetch(`${API_URL}/delete_meja.php`, {
            method: 'POST',
            body: JSON.stringify({ id_meja: id })
        })
        const data = await res.json()
        if(data.status === 'success') fetchMeja()
    } catch(e) { console.error(e) }
}

onMounted(() => {
    fetchStats()
    fetchMenu()
    fetchCategories()
    fetchUsers()
    fetchMeja()
})

watch(activeSection, (newSection) => {
    if(newSection === 'overview') fetchStats()
    if(newSection === 'menu') fetchMenu()
    if(newSection === 'users') fetchUsers()
    if(newSection === 'meja') fetchMeja()
})
</script>

<style scoped>
.admin-wrapper {
  display: flex;
  height: 100vh;
  background: #0f172a;
  overflow: hidden;
}

/* Sidebar Styling */
.sidebar {
  width: 280px;
  background: #1e293b;
  border-right: 1px solid rgba(255, 255, 255, 0.05);
  display: flex;
  flex-direction: column;
  z-index: 100;
}

.sidebar-header {
  padding: 40px 24px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo-circle {
  width: 48px; height: 48px;
  background: rgba(217, 119, 6, 0.1);
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  border: 1px solid rgba(217, 119, 6, 0.2);
}

.header-text { display: flex; flex-direction: column; }
.brand-name { font-size: 18px; font-weight: 800; color: #fff; letter-spacing: 2px; }
.brand-role { font-size: 12px; color: #D97706; font-weight: 600; text-transform: uppercase; }

.sidebar-nav { flex-grow: 1; padding: 0 16px; }

.nav-item {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 16px 20px;
  margin-bottom: 8px;
  border-radius: 16px;
  color: #94a3b8;
  cursor: pointer;
  position: relative;
  transition: all 0.3s ease;
}

.nav-item:hover { background: rgba(255, 255, 255, 0.03); color: #fff; }
.nav-item.active { background: rgba(217, 119, 6, 0.1); color: #D97706; }

.nav-icon { font-size: 20px; }
.nav-label { font-size: 14px; font-weight: 600; }

.active-indicator {
  position: absolute;
  left: 0; top: 25%; bottom: 25%; width: 4px;
  background: #D97706;
  border-radius: 0 4px 4px 0;
}

.sidebar-footer { padding: 20px 16px 40px; border-top: 1px solid rgba(255, 255, 255, 0.05); }
.logout:hover { color: #ef4444; background: rgba(239, 68, 68, 0.05); }

/* Main Content Styling */
.main-content {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  position: relative;
}

.content-header {
  height: 80px;
  background: #1e293b;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 40px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 14px; }
.breadcrumb .root { color: #64748b; }
.breadcrumb .current { color: #fff; font-weight: 700; }
.breadcrumb .sep { font-size: 12px; color: #64748b; }

.user-profile { display: flex; align-items: center; gap: 16px; }
.profile-info { text-align: right; }
.user-name { display: block; font-size: 14px; font-weight: 700; color: #fff; }
.user-status { font-size: 11px; color: #10B981; font-weight: 600; display: flex; align-items: center; justify-content: flex-end; gap: 4px; }
.user-status::before { content: ''; width: 6px; height: 6px; background: #10B981; border-radius: 50%; }

.avatar {
  width: 40px; height: 40px;
  background: #D97706;
  border-radius: 12px;
  color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-weight: 800; font-size: 14px;
}

.scroll-content { --background: #0f172a; }

.section-container { padding: 40px; max-width: 1200px; margin: 0 auto; width: 100%; }

h2 { font-size: 28px; font-weight: 800; color: #fff; margin: 0 0 8px 0; }
p { color: #64748b; margin: 0; font-size: 14px; }

/* Dashboard Cards */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin: 40px 0; }

.stat-card {
  background: #1e293b;
  border-radius: 24px;
  padding: 24px;
  display: flex;
  align-items: center;
  gap: 20px;
  border: 1px solid rgba(255, 255, 255, 0.05);
  transition: transform 0.3s ease;
}
.stat-card:hover { transform: translateY(-5px); border-color: rgba(217, 119, 6, 0.3); }

.stat-icon {
  width: 60px; height: 60px;
  border-radius: 18px;
  display: flex; align-items: center; justify-content: center;
  font-size: 24px;
}

.stat-data { display: flex; flex-direction: column; }
.stat-value { font-size: 24px; font-weight: 800; color: #fff; }
.stat-title { font-size: 13px; color: #64748b; font-weight: 600; }

.activity-card {
  background: #1e293b;
  border-radius: 24px;
  padding: 30px;
  border: 1px solid rgba(255, 255, 255, 0.05);
}
.activity-card h3 { color: #fff; margin: 0 0 20px 0; font-size: 18px; }

/* Tables */
.section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.add-btn {
  background: #D97706; color: #fff; border: none; padding: 12px 24px;
  border-radius: 12px; display: flex; align-items: center; gap: 8px;
  font-weight: 700; cursor: pointer; transition: 0.3s;
}
.add-btn:hover { background: #F59E0B; transform: translateY(-2px); }

.data-table-card { background: #1e293b; border-radius: 24px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.05); }
.data-table { width: 100%; border-collapse: collapse; text-align: left; }
.data-table th { padding: 20px 24px; background: rgba(255, 255, 255, 0.02); color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
.data-table td { padding: 20px 24px; color: #94a3b8; border-bottom: 1px solid rgba(255, 255, 255, 0.02); }
.bold { color: #fff; font-weight: 700; }

.item-cell { display: flex; align-items: center; gap: 12px; }
.item-img { width: 40px; height: 40px; background: rgba(255, 255, 255, 0.05); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }

.cat-tag { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; background: rgba(217, 119, 6, 0.1); color: #D97706; }
.cat-tag.success { color: #10B981; }
.cat-tag.danger { color: #ef4444; }

.stock-badge { color: #10B981; font-size: 12px; font-weight: 600; }

.action-row { display: flex; gap: 8px; }
.icon-btn { width: 36px; height: 36px; border-radius: 10px; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s; background: rgba(255, 255, 255, 0.05); color: #94a3b8; }
.icon-btn.edit:hover { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
.icon-btn.delete:hover { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

/* Modal Styling */
.modal-overlay {
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.8); backdrop-filter: blur(8px);
    display: flex; align-items: center; justify-content: center; z-index: 1000;
}
.modal-card {
    background: #1e293b; width: 500px; border-radius: 30px; padding: 40px;
    border: 1px solid rgba(255, 255, 255, 0.1); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
}
.modal-card h3 { color: #fff; margin: 0 0 30px 0; font-size: 22px; font-weight: 800; text-align: center; }

.modal-form { display: flex; flex-direction: column; gap: 20px; }
.modal-form label { font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
.modal-form input, .modal-form select, .modal-form textarea {
    background: #0f172a; border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 12px; padding: 14px 18px; color: #fff; font-size: 15px; outline: none;
}
.modal-form input:focus { border-color: #D97706; }
.modal-form textarea { height: 100px; resize: none; }

.modal-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 10px; }
.btn-cancel { background: transparent; border: 1px solid rgba(255, 255, 255, 0.1); color: #94a3b8; padding: 14px; border-radius: 12px; font-weight: 700; cursor: pointer; }
.btn-save { background: #D97706; border: none; color: #fff; padding: 14px; border-radius: 12px; font-weight: 700; cursor: pointer; }

/* User Grid */
.user-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
.user-card {
    background: #1e293b; border-radius: 20px; padding: 24px;
    display: flex; align-items: center; gap: 20px; border: 1px solid rgba(255, 255, 255, 0.05);
}
.u-avatar {
    width: 60px; height: 60px; background: rgba(217, 119, 6, 0.1);
    border-radius: 18px; display: flex; align-items: center; justify-content: center;
    color: #D97706; font-weight: 800; font-size: 20px;
}
.u-info { flex-grow: 1; display: flex; flex-direction: column; gap: 4px; }
.u-name { color: #fff; font-weight: 700; font-size: 16px; }
.u-email { color: #64748b; font-size: 13px; }
.u-role { font-size: 11px; text-transform: uppercase; color: #D97706; font-weight: 800; letter-spacing: 1px; }
.u-actions { color: #64748b; font-size: 18px; }

.fade-in { animation: fadeIn 0.4s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
