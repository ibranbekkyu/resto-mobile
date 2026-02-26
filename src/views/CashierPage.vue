<template>
  <ion-page>
    <div class="cashier-wrapper">
      <!-- Header -->
      <header class="cashier-header">
        <div class="header-left">
          <h1>Kasir Delicioso</h1>
          <p>Kelola Pesanan & Meja</p>
        </div>
        <button class="logout-btn" @click="handleLogout">
          <ion-icon :icon="logOutOutline"></ion-icon>
          <span>Keluar</span>
        </button>
      </header>

      <ion-content class="cashier-content">
        <div class="content-container">
          <!-- Pending Orders Section -->
          <section class="orders-section">
            <div class="section-header">
              <h2>Pesanan Pending</h2>
              <button class="refresh-btn" @click="fetchOrders">
                <ion-icon :icon="refreshOutline"></ion-icon>
              </button>
            </div>

            <div class="orders-grid">
              <div v-for="order in orderList" :key="order.id_pesanan" class="order-card">
                <div class="order-header">
                  <div class="order-id">#{{ order.id_pesanan }}</div>
                  <div class="order-table">Meja {{ order.no_meja }}</div>
                </div>
                
                <div class="order-customer">
                  <ion-icon :icon="personOutline"></ion-icon>
                  <span>{{ order.username }}</span>
                </div>

                <div class="order-items">
                  <div v-for="item in order.items" :key="item.id_detail" class="item-row">
                    <span class="item-name">{{ item.nama_menu }}</span>
                    <span class="item-qty">x{{ item.qty }}</span>
                    <span class="item-price">Rp {{ formatPrice(item.harga * item.qty) }}</span>
                  </div>
                </div>

                <div class="order-footer">
                  <div class="order-total">
                    <span>Total:</span>
                    <span class="total-amount">Rp {{ formatPrice(order.total_harga) }}</span>
                  </div>
                  <button class="confirm-btn" @click="confirmOrder(order.id_pesanan)">
                    <ion-icon :icon="checkmarkCircleOutline"></ion-icon>
                    Konfirmasi
                  </button>
                </div>
              </div>

              <div v-if="orderList.length === 0" class="empty-state">
                <ion-icon :icon="receiptOutline"></ion-icon>
                <p>Tidak ada pesanan pending</p>
              </div>
            </div>
          </section>

          <!-- Tables Section -->
          <section class="tables-section">
            <div class="section-header">
              <h2>Status Meja</h2>
              <div class="legend">
                <span class="legend-item"><span class="dot available"></span> Kosong</span>
                <span class="legend-item"><span class="dot occupied"></span> Terisi</span>
              </div>
            </div>

            <div class="tables-grid">
                <div 
                  v-for="meja in mejaList" 
                  :key="meja.id_meja" 
                  :class="['table-card', meja.status, { 'pulse': meja.status === 'occupied' }]"
                  @click="toggleTableStatus(meja)"
                >
                  <div class="table-number">{{ meja.no_meja }}</div>
                  <div class="table-capacity">{{ meja.kapasitas }} Orang</div>
                  <div class="table-status">{{ meja.status === 'available' ? 'Kosong' : 'Terisi' }}</div>
                </div>
            </div>
          </section>
        </div>
      </ion-content>
    </div>
  </ion-page>
</template>

  <script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { IonPage, IonContent, IonIcon, alertController } from '@ionic/vue'
import { 
  logOutOutline, 
  refreshOutline, 
  personOutline, 
  checkmarkCircleOutline,
  receiptOutline
} from 'ionicons/icons'

const router = useRouter()

interface Order {
  id_pesanan: number
  id_user: number
  id_meja: number
  tanggal: string
  total_harga: number
  status: string
  username: string
  no_meja: string
  kapasitas: number
  items: OrderItem[]
}

interface OrderItem {
  id_detail: number
  id_menu: number
  qty: number
  harga: number
  nama_menu: string
  nama_kategori: string
}

interface Meja {
  id_meja: number
  no_meja: string
  kapasitas: number
  status: string
}

const orderList = ref<Order[]>([])
const mejaList = ref<Meja[]>([])
const API_URL = 'http://127.0.0.1:8000'

const formatPrice = (price: number) => {
  return new Intl.NumberFormat('id-ID').format(price)
}

const lastOrderCount = ref(0)
const isFirstLoad = ref(true)

const fetchOrders = async () => {
  try {
    const res = await fetch(`${API_URL}/get_orders.php`)
    const data = await res.json()
    if(data.status === 'success') {
      const newOrders = data.data
      
      // Check for new orders
      if (!isFirstLoad.value && newOrders.length > lastOrderCount.value) {
        showNewOrderNotification()
      }
      
      orderList.value = newOrders
      lastOrderCount.value = newOrders.length
      isFirstLoad.value = false
    }
  } catch(e) {
    console.error(e)
  }
}

const showNewOrderNotification = async () => {
    const alert = await alertController.create({
        header: 'Pesanan Baru!',
        message: 'Ada pesanan baru masuk dari pelanggan.',
        buttons: ['LIHAT PESANAN'],
        cssClass: 'premium-alert'
    })
    await alert.present()
}

const fetchMeja = async () => {
  try {
    const res = await fetch(`${API_URL}/get_meja.php`)
    const data = await res.json()
    if(data.status === 'success') {
      mejaList.value = data.data
    }
  } catch(e) {
    console.error(e)
  }
}

const confirmOrder = async (orderId: number) => {
  const alert = await alertController.create({
    header: 'Konfirmasi Pembayaran',
    message: 'Apakah pembayaran sudah diterima?',
    buttons: [
      { text: 'Batal', role: 'cancel' },
      { 
        text: 'Ya, Konfirmasi', 
        handler: async () => {
          try {
            const res = await fetch(`${API_URL}/confirm_order.php`, {
              method: 'POST',
              body: JSON.stringify({ id_pesanan: orderId })
            })
            const data = await res.json()
            
            if(data.status === 'success') {
              const successAlert = await alertController.create({
                header: 'Berhasil',
                message: 'Pesanan telah dikonfirmasi!',
                buttons: ['OK']
              })
              await successAlert.present()
              fetchOrders()
            } else {
              throw new Error(data.message)
            }
          } catch(error: any) {
            const errorAlert = await alertController.create({
              header: 'Error',
              message: error.message || 'Gagal konfirmasi pesanan',
              buttons: ['OK']
            })
            await errorAlert.present()
          }
        }
      }
    ]
  })
  await alert.present()
}

const toggleTableStatus = async (meja: Meja) => {
  const newStatus = meja.status === 'available' ? 'occupied' : 'available'
  
  try {
    const res = await fetch(`${API_URL}/update_meja.php`, {
      method: 'POST',
      body: JSON.stringify({
        id_meja: meja.id_meja,
        no_meja: meja.no_meja,
        kapasitas: meja.kapasitas,
        status: newStatus
      })
    })
    const data = await res.json()
    
    if(data.status === 'success') {
      fetchMeja()
    }
  } catch(e) {
    console.error(e)
  }
}

const handleLogout = () => {
  localStorage.removeItem('user_session')
  router.push('/login')
}

onMounted(() => {
  fetchOrders()
  fetchMeja()
  
  // Auto refresh every 5 seconds for real-time notifications
  setInterval(() => {
    fetchOrders()
    fetchMeja()
  }, 5000)
})
</script>

<style scoped>
.cashier-wrapper {
  height: 100vh;
  background: #0f172a;
  display: flex;
  flex-direction: column;
}

.cashier-header {
  background: #1e293b;
  padding: 20px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.header-left h1 {
  color: #fff;
  font-size: 24px;
  font-weight: 800;
  margin: 0;
}

.header-left p {
  color: #64748b;
  font-size: 14px;
  margin: 4px 0 0 0;
}

.logout-btn {
  background: rgba(239, 68, 68, 0.1);
  color: #ef4444;
  border: 1px solid rgba(239, 68, 68, 0.2);
  padding: 10px 20px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s;
}

.logout-btn:hover {
  background: rgba(239, 68, 68, 0.2);
}

.cashier-content {
  --background: #0f172a;
}

.content-container {
  padding: 30px;
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 30px;
  max-width: 1400px;
  margin: 0 auto;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.section-header h2 {
  color: #fff;
  font-size: 20px;
  font-weight: 700;
  margin: 0;
}

.refresh-btn {
  background: rgba(217, 119, 6, 0.1);
  color: #D97706;
  border: 1px solid rgba(217, 119, 6, 0.2);
  width: 40px;
  height: 40px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s;
}

.refresh-btn:hover {
  background: rgba(217, 119, 6, 0.2);
}

.orders-grid {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.order-card {
  background: #1e293b;
  border-radius: 16px;
  padding: 20px;
  border: 1px solid rgba(255, 255, 255, 0.05);
}

.order-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.order-id {
  color: #D97706;
  font-weight: 800;
  font-size: 16px;
}

.order-table {
  background: rgba(217, 119, 6, 0.1);
  color: #D97706;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 700;
}

.order-customer {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #94a3b8;
  font-size: 14px;
  margin-bottom: 16px;
}

.order-items {
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  padding: 12px 0;
  margin-bottom: 16px;
}

.item-row {
  display: grid;
  grid-template-columns: 1fr auto auto;
  gap: 12px;
  padding: 8px 0;
  color: #94a3b8;
  font-size: 14px;
}

.item-name {
  color: #fff;
  font-weight: 600;
}

.item-qty {
  color: #64748b;
}

.item-price {
  color: #fff;
  font-weight: 700;
}

.order-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.order-total {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.order-total span:first-child {
  color: #64748b;
  font-size: 12px;
}

.total-amount {
  color: #10B981;
  font-size: 20px;
  font-weight: 800;
}

.confirm-btn {
  background: #10B981;
  color: #fff;
  border: none;
  padding: 12px 24px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  font-weight: 700;
  transition: all 0.3s;
}

.confirm-btn:hover {
  background: #059669;
  transform: translateY(-2px);
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #64748b;
}

.empty-state ion-icon {
  font-size: 64px;
  margin-bottom: 16px;
}

.legend {
  display: flex;
  gap: 16px;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 6px;
  color: #94a3b8;
  font-size: 13px;
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.dot.available {
  background: #10B981;
}

.dot.occupied {
  background: #ef4444;
}

.tables-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
  gap: 12px;
}

.table-card {
  background: #1e293b;
  border-radius: 12px;
  padding: 16px;
  text-align: center;
  cursor: pointer;
  border: 2px solid rgba(255, 255, 255, 0.05);
  transition: all 0.3s;
}

.table-card:hover {
  transform: translateY(-4px);
}

.table-card.available {
  border-color: #10B981;
}

.table-card.occupied {
  border-color: #ef4444;
  background: rgba(239, 68, 68, 0.05);
}

.pulse {
  animation: pulse-red 2s infinite;
}

@keyframes pulse-red {
  0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
  70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
  100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
}

.table-number {
  color: #fff;
  font-size: 18px;
  font-weight: 800;
  margin-bottom: 8px;
}

.table-capacity {
  color: #64748b;
  font-size: 12px;
  margin-bottom: 8px;
}

.table-status {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
}

.table-card.available .table-status {
  color: #10B981;
}

.table-card.occupied .table-status {
  color: #ef4444;
}

@media (max-width: 1024px) {
  .content-container {
    grid-template-columns: 1fr;
  }
}
</style>
