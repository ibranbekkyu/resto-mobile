<template>
  <ion-page>
    <ion-content :fullscreen="true" class="login-content">
      <div class="background-overlay"></div>
      <div class="floating-lights">
        <div class="light light-1"></div>
        <div class="light light-2"></div>
      </div>
      
      <ion-grid class="login-grid">
        <ion-row class="ion-justify-content-center ion-align-items-center" style="min-height: 100vh">
          <ion-col size="12" size-md="6" size-lg="4">
            <div class="premium-card">
              <div class="gold-line"></div>
              <div class="card-content">
                <div class="logo-wrapper">
                  <div class="logo-rim">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M12 2C7.58 2 4 5.58 4 10C4 12.38 5.05 14.5 6.71 16L6 22L12 19L18 22L17.29 16C18.95 14.5 20 12.38 20 10C20 5.58 16.42 2 12 2Z" fill="#D97706"/>
                      <path d="M12 5V15M9 8H15M10 12H14" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                  </div>
                </div>
                
                <h1 class="brand-name">DELICIOSO</h1>
                <p class="brand-motto">Sajian Istimewa untuk Anda</p>
                
                <div class="form-container">
                  <div class="premium-input">
                    <ion-label class="field-label">Username</ion-label>
                    <ion-input
                      v-model="username"
                      v-if="isRegisterMode"
                      type="text"
                      placeholder="Nama lengkap"
                      class="custom-field"
                    ></ion-input>
                  </div>

                  <div class="premium-input">
                    <ion-label class="field-label">Email / Username</ion-label>
                    <ion-input
                      v-model="email"
                      type="text"
                      placeholder="Id pengguna"
                      class="custom-field"
                    ></ion-input>
                  </div>
                  
                  <div class="premium-input">
                    <ion-label class="field-label">Password</ion-label>
                    <ion-input
                      v-model="password"
                      type="password"
                      placeholder="Kata sandi"
                      class="custom-field"
                    ></ion-input>
                  </div>
                </div>
                
                <button class="action-btn" @click="handleSubmit">
                  <span class="btn-label">{{ isRegisterMode ? 'Daftar Sekarang' : 'Masuk' }}</span>
                </button>
                
                <div class="auth-toggle">
                  <p class="toggle-text">
                    {{ isRegisterMode ? 'Sudah punya akun?' : 'Belum bergabung?' }}
                    <span @click="toggleMode" class="toggle-link">{{ isRegisterMode ? 'Login' : 'Daftar Di Sini' }}</span>
                  </p>
                </div>
              </div>
            </div>
          </ion-col>
        </ion-row>
      </ion-grid>
      <ion-loading :is-open="isLoading" :message="isRegisterMode ? 'Mendaftar...' : 'Memproses...'"></ion-loading>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import {
  IonPage,
  IonContent,
  IonLabel,
  IonInput,
  IonGrid,
  IonRow,
  IonCol,
  IonLoading,
  alertController
} from '@ionic/vue'
import { authService } from '../services/auth'

const router = useRouter()
const isRegisterMode = ref(false)
const isLoading = ref(false)

const username = ref('')
const email = ref('')
const password = ref('')

const toggleMode = () => {
  isRegisterMode.value = !isRegisterMode.value
  username.value = ''
  email.value = ''
  password.value = ''
}

const handleSubmit = async () => {
  if (isRegisterMode.value) {
    await handleRegister()
  } else {
    await handleLogin()
  }
}

const handleLogin = async () => {
  if (!email.value || !password.value) {
    showAlert('Gagal Masuk', 'Harap isi email/username dan password Anda.')
    return
  }

  isLoading.value = true
  try {
    const user = await authService.login(email.value, password.value)
    if (user) {
      if (user.role === 'admin') {
        router.push('/admin')
      } else if (user.role === 'pegawai') {
        router.push('/cashier')
      } else {
        router.push('/customer/home')
      }
    } else {
      showAlert('Akses Ditolak', 'Email/Username atau password salah.')
    }
  } catch (error) {
    console.error(error)
    showAlert('Error', 'Masalah pada sistem.')
  } finally {
    isLoading.value = false
  }
}

const handleRegister = async () => {
  if (!username.value || !email.value || !password.value) {
    showAlert('Gagal Daftar', 'Harap lengkapi Username, Email dan Password.')
    return
  }

  isLoading.value = true
  try {
    const result = await authService.register(username.value, email.value, password.value)
    if (result.success) {
      const alert = await alertController.create({
        header: 'Berhasil',
        message: result.message,
        buttons: [
          {
            text: 'LOGIN SEKARANG',
            handler: () => {
              isRegisterMode.value = false
            }
          }
        ]
      })
      await alert.present()
    } else {
      showAlert('Gagal Daftar', result.message)
    }
  } catch (error) {
    console.error(error)
    showAlert('Error', 'Masalah pada sistem.')
  } finally {
    isLoading.value = false
  }
}

const showAlert = async (header: string, message: string) => {
  const alert = await alertController.create({
    header,
    message,
    buttons: ['OKE']
  })
  await alert.present()
}
</script>

<style scoped>
.login-content {
  --background: #111827;
  position: relative;
}

.background-overlay {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: 
    linear-gradient(rgba(17, 24, 39, 0.8), rgba(17, 24, 39, 0.95)),
    radial-gradient(circle at 50% -20%, #451a03 0%, transparent 70%);
  z-index: 1;
}

.floating-lights {
  position: fixed;
  width: 100%; height: 100%;
  pointer-events: none;
  z-index: 2;
}

.light {
  position: absolute;
  width: 300px; height: 300px;
  background: radial-gradient(circle, rgba(217, 119, 6, 0.1) 0%, transparent 70%);
  filter: blur(40px);
  animation: drift 20s infinite alternate;
}

.light-1 { top: 10%; left: 10%; }
.light-2 { bottom: 10%; right: 10%; animation-delay: -10s; }

@keyframes drift {
  from { transform: translate(0, 0); }
  to { transform: translate(100px, 50px); }
}

.premium-card {
  position: relative;
  background: rgba(31, 41, 55, 0.5);
  backdrop-filter: blur(24px);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 40px;
  padding: 50px 40px;
  overflow: hidden;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
  z-index: 10;
}

.gold-line {
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 4px;
  background: linear-gradient(90deg, #D97706, #F59E0B, #D97706);
}

.logo-wrapper {
  display: flex;
  justify-content: center;
  margin-bottom: 24px;
}

.logo-rim {
  width: 80px; height: 80px;
  background: rgba(217, 119, 6, 0.1);
  border: 2px solid rgba(217, 119, 6, 0.3);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 0 20px rgba(217, 119, 6, 0.1);
}

.brand-name {
  font-family: 'Playfair Display', serif;
  font-size: 38px;
  font-weight: 800;
  color: #fff;
  text-align: center;
  margin: 0;
  letter-spacing: 4px;
  background: linear-gradient(#fff, #9ca3af);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.brand-motto {
  font-size: 14px;
  color: #D97706;
  text-align: center;
  margin: 4px 0 40px;
  letter-spacing: 2px;
  font-weight: 600;
  text-transform: uppercase;
}

.form-container {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin-bottom: 32px;
}

.premium-input {
  background: rgba(17, 24, 39, 0.4);
  border: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 10px 16px;
  transition: all 0.3s ease;
}

.premium-input:focus-within {
  border-color: #D97706;
  background: rgba(17, 24, 39, 0.6);
  box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.1);
}

.field-label {
  font-size: 11px;
  text-transform: uppercase;
  color: rgba(255, 255, 255, 0.4);
  letter-spacing: 1px;
  font-weight: 700;
}

.custom-field {
  --background: transparent;
  --color: #fff;
  --placeholder-color: rgba(255, 255, 255, 0.2);
  --padding-start: 0;
  font-size: 16px;
  font-weight: 500;
}

.action-btn {
  width: 100%;
  height: 56px;
  background: #D97706;
  border: none;
  border-radius: 16px;
  color: #fff;
  font-weight: 700;
  letter-spacing: 1px;
  cursor: pointer;
  box-shadow: 0 10px 15px -3px rgba(217, 119, 6, 0.3);
  transition: all 0.3s ease;
}

.action-btn:hover {
  background: #F59E0B;
  transform: translateY(-2px);
  box-shadow: 0 20px 25px -5px rgba(217, 119, 6, 0.4);
}

.action-btn:active { transform: translateY(0); }

.auth-toggle {
  margin-top: 24px;
  text-align: center;
}

.toggle-text {
  font-size: 14px;
  color: rgba(255, 255, 255, 0.5);
}

.toggle-link {
  color: #D97706;
  font-weight: 700;
  cursor: pointer;
  margin-left: 6px;
}

.toggle-link:hover { color: #F59E0B; text-decoration: underline; }

@media (max-width: 480px) {
  .premium-card {
    padding: 40px 24px;
    border-radius: 0;
    min-height: 100vh;
  }
}
</style>
