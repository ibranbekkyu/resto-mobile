<template>
  <ion-page>
    <ion-content :fullscreen="true" class="customer-content">
      <div class="luxury-bg"></div>
      
      <div class="premium-header">
        <div class="nav-btn" @click="router.push('/login')">
          <ion-icon :icon="arrowBack"></ion-icon>
        </div>
        <div class="header-titles">
          <h1 class="main-title">Delicioso</h1>
          <p class="sub-title">Restoran Premium</p>
        </div>
        <div class="nav-btn" @click="fetchData">
          <ion-icon :icon="refresh"></ion-icon>
        </div>
      </div>

      <div class="content-wrapper">

        <!-- Menu Section -->
        <section class="luxury-section">
          <div class="section-top">
            <h2 class="section-label">Menu Favorit</h2>
          </div>
          
          <div class="category-chips">
            <button 
              v-for="cat in categories" 
              :key="cat"
              :class="['chip', { active: selectedCat === cat }]"
              @click="selectedCat = cat"
            >
              {{ cat }}
            </button>
          </div>

          <div class="menu-grid">
            <div 
              v-for="(item, index) in filteredMenu" 
              :key="item.id_menu" 
              class="food-card-premium"
              :style="{ '--delay': index * 0.1 + 's' }"
            >
              <div class="card-glass"></div>
              <div class="food-img-wrapper">
                <span class="food-emoji-large">{{ item.nama_kategori === 'Minuman' ? '🍹' : '🍽️' }}</span>
                <div class="food-tag">{{ item.nama_kategori }}</div>
              </div>
              <div class="food-info-premium">
                <h3 class="food-title">{{ item.nama_menu }}</h3>
                <p class="food-description">{{ item.deskripsi }}</p>
                <div class="food-footer-premium">
                  <div class="price-container">
                    <span class="price-label">Harga</span>
                    <span class="price-value">Rp {{ formatPrice(item.harga) }}</span>
                  </div>
                  <button class="prime-order-btn" @click="openOrderModal(item)">
                    <ion-icon :icon="cartOutline"></ion-icon>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

      <ion-loading :is-open="isLoading" message="Memproses..."></ion-loading>

      <!-- Direct Order Modal -->
      <ion-modal :is-open="isOrderModalOpen" @didDismiss="isOrderModalOpen = false" class="auto-height-modal">
        <div class="modal-content" v-if="selectedItem">
          <div class="modal-header">
            <h2>Detail Pesanan</h2>
            <button @click="isOrderModalOpen = false" class="close-btn">
                <ion-icon :icon="closeOutline"></ion-icon>
            </button>
          </div>
          
          <div class="order-form">
            <div class="item-preview">
                <div class="preview-icon">
                    {{ selectedItem.kategori === 'Minuman' ? '🍹' : '🍽️' }}
                </div>
                <div class="preview-details">
                    <span class="preview-category">{{ selectedItem.nama_kategori || selectedItem.kategori }}</span>
                    <h3 class="item-title">{{ selectedItem.nama_menu }}</h3>
                    <p class="item-description">{{ selectedItem.deskripsi }}</p>
                    <p class="item-price">Rp {{ formatPrice(selectedItem.harga) }}</p>
                </div>
            </div>



            <!-- Table Selection -->
            <div class="form-group">
                <label>Pilih Nomor Meja</label>
                <div class="tables-scroll">
                    <div 
                        v-for="meja in mejaList" 
                        :key="meja.id_meja"
                        :class="['meja-item', meja.status, { 
                            selected: selectedMeja?.id_meja === meja.id_meja,
                            'occupied-disabled': meja.status === 'occupied' 
                        }]"
                        @click="meja.status !== 'occupied' ? selectedMeja = meja : null"
                    >
                        <span class="meja-no">{{ meja.no_meja }}</span>
                        <span class="meja-cap">Kapasitas: {{ meja.kapasitas }}</span>
                        <span class="status-msg" v-if="meja.status === 'occupied'">TERISI</span>
                    </div>
                </div>
            </div>

            <!-- Qty Control -->
            <div class="form-group">
                <label>Jumlah Porsi</label>
                <div class="qty-stepper">
                    <button class="step-btn" @click="decrementQty">-</button>
                    <span class="qty-display">{{ orderQty }}</span>
                    <button class="step-btn" @click="incrementQty">+</button>
                </div>
            </div>

            <div class="total-row">
              <span>Total Tagihan</span>
              <span class="grand-total">Rp {{ formatPrice(orderQty * selectedItem.harga) }}</span>
            </div>
          </div>

          <button class="pay-btn" @click="submitDirectOrder">
            PESAN SEKARANG
          </button>
        </div>
      </ion-modal>

    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import {
  IonPage,
  IonContent,
  IonIcon,
  IonLoading,
  IonModal,
  alertController
} from '@ionic/vue'
import { arrowBack, refresh, closeOutline, cartOutline } from 'ionicons/icons'

const router = useRouter()
const isLoading = ref(false)
const isOrderModalOpen = ref(false)

// Data State
const menuList = ref<any[]>([])
const mejaList = ref<any[]>([])
const categories = ref(['Semua', 'Makanan', 'Minuman'])
const selectedCat = ref('Semua')
const selectedMeja = ref<any>(null)

// Direct Order State
const selectedItem = ref<any>(null)
const orderQty = ref(1)
const selectedDate = ref(new Date().toISOString().split('T')[0])

const API_URL = 'http://127.0.0.1:8000' // Corrected URL

const formatPrice = (price: number) => {
  return new Intl.NumberFormat('id-ID').format(price)
}

const filteredMenu = computed(() => {
  if (selectedCat.value === 'Semua') return menuList.value
  return menuList.value.filter(item => (item.nama_kategori || item.kategori) === selectedCat.value)
})

// Actions
const fetchData = async () => {
    isLoading.value = true
    try {
        const res = await fetch('http://127.0.0.1:8000/get_data.php')
        const data = await res.json()
        
        if(data.status === 'success') {
            menuList.value = data.menu
            mejaList.value = data.meja
            
            // Map categories from API
            if(data.kategori && data.kategori.length > 0) {
                const catNames = data.kategori.map((k: any) => k.nama_kategori)
                categories.value = ['Semua', ...catNames]
            }
        } else {
            console.error('API Error:', data.message)
        }
    } catch (e) {
        console.error('Fetch error:', e)
    } finally {
        isLoading.value = false
    }
}

const selectMeja = (meja: any) => {
    selectedMeja.value = meja
}

const openOrderModal = (item: any) => {
    selectedItem.value = item
    orderQty.value = 1
    selectedDate.value = new Date().toISOString().split('T')[0]
    isOrderModalOpen.value = true
}

const incrementQty = () => {
    orderQty.value++
}

const decrementQty = () => {
    if (orderQty.value > 1) {
        orderQty.value--
    }
}

const submitDirectOrder = async () => {
    if(!selectedMeja.value) {
        const alert = await alertController.create({
            header: 'Pilih Meja',
            message: 'Silakan pilih meja terlebih dahulu.',
            buttons: ['OK']
        })
        await alert.present()
        return
    }

    const userStr = localStorage.getItem('user_session')
    let userId = null
    let userName = 'Konsumen'
    if(userStr) {
        try {
             const userObj = JSON.parse(userStr)
             userId = userObj.id
             userName = userObj.name || userObj.username || 'Konsumen'
        } catch(e) {}
    }
    if(!userId) userId = 1; 

    isLoading.value = true
    try {
        const total = selectedItem.value.harga * orderQty.value
        const payload = {
            user_id: userId,
            nama_konsumen: userName,
            meja_id: selectedMeja.value.id_meja,
            tanggal: selectedDate.value,
            total_amount: total,
            items: [{
                id: selectedItem.value.id_menu,
                price: selectedItem.value.harga,
                qty: orderQty.value
            }]
        }

        const res = await fetch('http://127.0.0.1:8000/create_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        const data = await res.json()

        if(data.status === 'success') {
            const alert = await alertController.create({
                header: 'Pesanan Berhasil!',
                message: `Anda memesan ${orderQty.value}x ${selectedItem.value.nama_menu} untuk meja ${selectedMeja.value.no_meja}.`,
                buttons: [{
                    text: 'OK',
                    handler: () => {
                        isOrderModalOpen.value = false
                        selectedItem.value = null
                        orderQty.value = 1
                    }
                }]
            })
            await alert.present()
        } else {
            throw new Error(data.message)
        }

    } catch (e: any) {
        const alert = await alertController.create({
            header: 'Gagal',
            message: e.message || 'Terjadi kesalahan saat memproses pesanan.',
            buttons: ['OK']
        })
        await alert.present()
    } finally {
        isLoading.value = false
    }
}

onMounted(() => {
  fetchData()
})
</script>

<style scoped>
.customer-content {
  --background: #111827;
}

.luxury-bg {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: 
    radial-gradient(circle at 90% 10%, rgba(217, 119, 6, 0.05) 0%, transparent 40%),
    radial-gradient(circle at 10% 90%, rgba(217, 119, 6, 0.05) 0%, transparent 40%);
  z-index: 1;
}

.premium-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 60px 24px 30px;
  position: relative;
  z-index: 10;
  background: linear-gradient(to bottom, #111827, transparent);
}

.nav-btn {
  width: 48px; height: 48px;
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 22px;
  cursor: pointer;
}

.header-titles { text-align: center; }
.main-title { font-size: 22px; font-weight: 800; color: #fff; margin: 0; letter-spacing: 2px; }
.sub-title { font-size: 12px; color: #D97706; margin: 2px 0 0; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }

.content-wrapper {
  padding: 0 20px 100px;
  position: relative;
  z-index: 10;
}

.luxury-section { margin-bottom: 40px; }

.section-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 20px;
}

.section-label { font-size: 18px; font-weight: 800; color: #fff; margin: 0; }

.gold-badge {
  font-size: 11px;
  background: rgba(217, 119, 6, 0.1);
  color: #F59E0B;
  padding: 4px 14px;
  border-radius: 20px;
  border: 1px solid rgba(217, 119, 6, 0.2);
  font-weight: 700;
}

/* Tables scroll */
.tables-scroll {
  display: flex;
  gap: 16px;
  overflow-x: auto;
  padding: 10px 0;
  scrollbar-width: none;
}
.tables-scroll::-webkit-scrollbar { display: none; }

.meja-item {
  min-width: 110px;
  height: 110px;
  background: rgba(31, 41, 55, 0.5);
  border: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 24px;
  padding: 20px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  position: relative;
  transition: all 0.3s ease;
}

.meja-item.selected {
    border-color: #D97706;
    background: rgba(217, 119, 6, 0.1);
    transform: translateY(-4px);
}

.meja-no { font-size: 24px; font-weight: 800; color: #fff; }
.meja-cap { font-size: 12px; color: rgba(255, 255, 255, 0.4); }

.meja-item.occupied-disabled {
    opacity: 0.6;
    cursor: not-allowed;
    border-color: rgba(239, 68, 68, 0.3);
    background: rgba(239, 68, 68, 0.05);
}

.status-msg {
    position: absolute;
    bottom: 10px;
    font-size: 10px;
    font-weight: 800;
    color: #ef4444;
    letter-spacing: 1px;
}

.status-indicator {
  position: absolute;
  top: 15px; right: 15px;
  width: 8px; height: 8px;
  border-radius: 50%;
  background: #374151;
}

.status-indicator.active {
    background: #10B981;
    box-shadow: 0 0 10px #10B981;
}

/* Chips */
.category-chips { display: flex; gap: 10px; margin-bottom: 24px; }
.chip {
  padding: 10px 22px;
  border-radius: 16px;
  background: rgba(31, 41, 55, 0.6);
  border: 1px solid rgba(255, 255, 255, 0.05);
  color: rgba(255, 255, 255, 0.4);
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
}
.chip.active {
  background: #D97706;
  color: #fff;
  border-color: #D97706;
  box-shadow: 0 10px 15px -3px rgba(217, 119, 6, 0.3);
}

/* Menu list redesign to Grid */
.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
  gap: 20px;
}

.food-card-premium {
  position: relative;
  background: rgba(30, 41, 59, 0.4);
  border-radius: 30px;
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, 0.08);
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  animation: slideUp 0.6s ease-out forwards;
  animation-delay: var(--delay);
  opacity: 0;
}

@keyframes slideUp {
  from { transform: translateY(30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

.food-card-premium:hover {
  transform: translateY(-8px) scale(1.02);
  border-color: rgba(217, 119, 6, 0.4);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
}

.card-glass {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, transparent 100%);
  backdrop-filter: blur(10px);
  z-index: 1;
}

.food-img-wrapper {
  height: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(15, 23, 42, 0.6);
  position: relative;
  z-index: 2;
}

.food-emoji-large {
  font-size: 50px;
  filter: drop-shadow(0 10px 10px rgba(0,0,0,0.3));
}

.food-tag {
  position: absolute;
  top: 12px; left: 12px;
  background: rgba(217, 119, 6, 0.15);
  backdrop-filter: blur(4px);
  color: #D97706;
  padding: 4px 12px;
  border-radius: 12px;
  font-size: 10px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 1px;
  border: 1px solid rgba(217, 119, 6, 0.2);
}

.food-info-premium {
  padding: 16px;
  position: relative;
  z-index: 2;
}

.food-title {
  font-size: 16px;
  font-weight: 800;
  color: #fff;
  margin: 0 0 6px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.food-description {
  font-size: 11px;
  color: rgba(255, 255, 255, 0.5);
  margin: 0 0 16px;
  line-height: 1.4;
  height: 32px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.food-footer-premium {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.price-container {
  display: flex;
  flex-direction: column;
}

.price-label {
  font-size: 9px;
  color: rgba(255, 255, 255, 0.3);
  text-transform: uppercase;
  font-weight: 700;
}

.price-value {
  font-size: 15px;
  font-weight: 800;
  color: #10B981;
}

.prime-order-btn {
  width: 42px; height: 42px;
  background: #D97706;
  color: #fff;
  border: none;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 8px 16px rgba(217, 119, 6, 0.3);
}

.prime-order-btn:hover {
  background: #F59E0B;
  transform: rotate(15deg) scale(1.1);
}

/* Modal */
ion-modal.auto-height-modal {
    --height: auto;
    --width: 90%;
    --max-width: 400px;
    --border-radius: 24px;
    align-items: center;
    justify-content: center;
}

ion-modal.auto-height-modal::part(content) {
    border-radius: 24px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.6);
}

.modal-content {
    background: #1F2937;
    padding: 24px;
    display: flex;
    flex-direction: column;
    /* Remove height: 100% so it fits content */
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}
.modal-header h2 { margin: 0; color: #fff; font-size: 20px; }
.close-btn { background: none; border: none; color: rgba(255,255,255,0.5); font-weight: 600; cursor: pointer; }

.order-form { flex-grow: 1; overflow-y: auto; }

.item-preview {
    display: flex;
    gap: 16px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 20px;
    padding: 16px;
    margin-bottom: 24px;
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.preview-icon {
    width: 80px; height: 80px;
    background: rgba(0, 0, 0, 0.3);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    flex-shrink: 0;
}

.preview-details {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.preview-category {
    font-size: 10px;
    text-transform: uppercase;
    color: #F59E0B;
    background: rgba(245, 158, 11, 0.1);
    padding: 2px 8px;
    border-radius: 8px;
    align-self: flex-start;
    margin-bottom: 6px;
    font-weight: 700;
}

.item-title { font-size: 18px; color: #fff; margin: 0 0 4px; font-weight: 700; }
.item-description { font-size: 12px; color: rgba(255,255,255,0.5); margin: 0 0 8px; line-height: 1.3; }
.item-price { font-size: 16px; color: #10B981; font-weight: 800; margin: 0; }

.form-group { margin-bottom: 20px; }
.form-group label { display: block; color: rgba(255,255,255,0.6); font-size: 12px; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }

.custom-select, .custom-input {
    width: 100%;
    background: rgba(0,0,0,0.2);
    border: 1px solid rgba(255,255,255,0.1);
    color: #fff;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 16px;
    outline: none;
    font-family: inherit;
}

.qty-stepper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(0,0,0,0.2);
    border-radius: 16px;
    padding: 8px;
    border: 1px solid rgba(255,255,255,0.05);
}

.step-btn {
    width: 48px; height: 48px;
    border-radius: 12px;
    background: #374151;
    border: none;
    color: #fff;
    font-size: 24px;
    font-weight: 700;
    cursor: pointer;
}
.step-btn:active { background: #4B5563; }
.qty-display { font-size: 24px; font-weight: 800; color: #fff; }

.total-row {
    display: flex;
    justify-content: space-between;
    margin-top: 24px;
    padding-top: 16px;
    border-top: 2px dashed rgba(255,255,255,0.1);
    font-size: 18px;
    font-weight: 700;
    color: #fff;
}
.grand-total { color: #F59E0B; }

.pay-btn {
    width: 100%;
    background: #D97706;
    color: #fff;
    border: none;
    padding: 16px;
    border-radius: 16px;
    font-weight: 800;
    font-size: 16px;
    margin-top: 24px;
    cursor: pointer;
}
.pay-btn:disabled { background: #374151; color: rgba(255,255,255,0.2); cursor: not-allowed; }
</style>
