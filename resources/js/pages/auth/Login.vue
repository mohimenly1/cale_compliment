<template>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
      <Head title="Log in" />
      
      <div class="w-full max-w-6xl">
        <!-- Mobile Layout -->
        <div class="md:hidden bg-white rounded-2xl shadow-lg overflow-hidden">
          <!-- Header Section -->
          <div class="bg-gradient-to-br from-indigo-600 to-purple-700 p-6 text-white text-center">
            <div class="flex justify-center mb-4">
              <img 
                src="/logo.png" 
                alt="Caledonian School Logo" 
                class="h-16 w-auto invert brightness-0"
              />
            </div>
            <h1 class="text-xl font-bold mb-2">Welcome Back</h1>
            <p class="text-indigo-200 text-sm">
              Caledonian International School's complaint system
            </p>
          </div>
  
          <!-- Form Section -->
          <div class="p-6">
            <div class="mb-6">
              <h2 class="text-xl font-bold text-gray-900 mb-1">Log in</h2>
              <p class="text-gray-600 text-sm">Enter your details to continue</p>
            </div>
  
            <!-- Status Message -->
            <div v-if="status" class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200">
              <p class="text-sm font-medium text-green-800">
                {{ status }}
              </p>
            </div>
  
            <form @submit.prevent="submit" class="space-y-4">
              <!-- Email Field -->
              <div class="space-y-2">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                  Email address
                </label>
                <input
                  id="email"
                  type="email"
                  v-model="form.email"
                  required
                  autofocus
                  autocomplete="email"
                  placeholder="email@example.com"
                  :class="[
                    'text-gray-900 w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors',
                    form.errors.email ? 'text-gray-900 border-red-500 focus:ring-red-500 focus:border-red-500' : ''
                  ]"
                />
                <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">
                  {{ form.errors.email }}
                </p>
              </div>
  
              <!-- Password Field -->
              <div class="space-y-2">
                <div class="flex justify-between items-center mb-2">
                  <label for="password" class="block text-sm font-medium text-gray-700">
                    Password
                  </label>
                  <Link
                    v-if="canResetPassword"
                    :href="request()"
                    class="text-xs text-indigo-600 hover:text-indigo-500 font-medium"
                  >
                  
                  </Link>
                </div>
                <input
                  id="password"
                  type="password"
                  v-model="form.password"
                  required
                  autocomplete="current-password"
                  placeholder="••••••••"
                  :class="[
                    'text-gray-900 w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors',
                    form.errors.password ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : ''
                  ]"
                />
                <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">
                  {{ form.errors.password }}
                </p>
              </div>
  
              <!-- Remember Me -->
              <div class="flex items-center space-x-2">
                <input
                  type="checkbox"
                  id="remember"
                  v-model="form.remember"
                  class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                />
                <label for="remember" class="text-sm text-gray-700">
                  Remember me
                </label>
              </div>
  
              <!-- Submit Button -->
              <button
                type="submit"
                :disabled="form.processing"
                :class="[
                  'w-full mt-6 py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors flex items-center justify-center',
                  form.processing ? 'opacity-70 cursor-not-allowed' : ''
                ]"
              >
                <svg 
                  v-if="form.processing" 
                  class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" 
                  xmlns="http://www.w3.org/2000/svg" 
                  fill="none" 
                  viewBox="0 0 24 24"
                >
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ form.processing ? 'Logging in...' : 'Log in' }}
              </button>
              
              <!-- Register Link -->
              <div class="text-center text-sm text-gray-600 pt-4" v-if="canRegister">
                Don't have an account?
                <Link 
                  :href="register()" 
                  class="font-medium text-indigo-600 hover:text-indigo-500 ml-1"
                >
                  Sign up
                </Link>
              </div>
            </form>
          </div>
        </div>
  
        <!-- Desktop/Tablet Layout -->
        <div class="hidden md:block bg-white rounded-2xl shadow-xl overflow-hidden">
          <div class="flex flex-col lg:flex-row">
            <!-- Left Side - Branding -->
            <div class="lg:w-5/12 bg-gradient-to-br from-indigo-600 to-purple-700 p-8 text-white flex flex-col justify-center items-center text-center">
              <img 
                src="/logo.png" 
                alt="Caledonian School Logo" 
                class="h-20 lg:h-24 w-auto mb-6 invert brightness-0"
              />
              <h1 class="text-2xl lg:text-3xl font-bold mb-4">
                Welcome Back
              </h1>
              <p class="text-indigo-200 leading-relaxed text-sm lg:text-base">
                Caledonian International School's complaint system management panel.
              </p>
            </div>
  
            <!-- Right Side - Form -->
            <div class="lg:w-7/12 p-8 lg:p-12">
              <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Log in to your account</h2>
                <p class="text-gray-600">Enter your details below to continue.</p>
              </div>
  
              <!-- Status Message -->
              <div v-if="status" class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200">
                <p class="text-sm font-medium text-green-800">
                  {{ status }}
                </p>
              </div>
  
              <form @submit.prevent="submit" class="space-y-6">
                <!-- Email Field -->
                <div class="space-y-2">
                  <label for="desktop-email" class="block text-sm font-medium text-gray-700">
                    Email address
                  </label>
                  <input
                    id="desktop-email"
                    type="email"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                    :class="[
                      'text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors',
                      form.errors.email ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : ''
                    ]"
                  />
                  <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">
                    {{ form.errors.email }}
                  </p>
                </div>
  
                <!-- Password Field -->
                <div class="space-y-2">
                  <div class="flex items-center justify-between mb-2">
                    <label for="desktop-password" class="block text-sm font-medium text-gray-700">
                      Password
                    </label>
                    <Link
                      v-if="canResetPassword"
                      :href="request()"
                      class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
                    >
                     
                    </Link>
                  </div>
                  <input
                    id="desktop-password"
                    type="password"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    :class="[
                      'text-gray-900 w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors',
                      form.errors.password ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : ''
                    ]"
                  />
                  <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">
                    {{ form.errors.password }}
                  </p>
                </div>
  
                <!-- Remember Me -->
                <div class="flex items-center space-x-2">
                  <input
                    type="checkbox"
                    id="desktop-remember"
                    v-model="form.remember"
                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                  />
                  <label for="desktop-remember" class="text-sm text-gray-700">
                    Remember me
                  </label>
                </div>
  
                <!-- Submit Button -->
                <button
                  type="submit"
                  :disabled="form.processing"
                  :class="[
                    'w-full mt-8 py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors flex items-center justify-center',
                    form.processing ? 'opacity-70 cursor-not-allowed' : ''
                  ]"
                >
                  <svg 
                    v-if="form.processing" 
                    class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" 
                    xmlns="http://www.w3.org/2000/svg" 
                    fill="none" 
                    viewBox="0 0 24 24"
                  >
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  {{ form.processing ? 'Logging in...' : 'Log in' }}
                </button>
                
                <!-- Register Link -->
                <div class="text-center text-sm text-gray-600 pt-4" v-if="canRegister">
                  Don't have an account?
                  <Link 
                    :href="register()" 
                    class="font-medium text-indigo-600 hover:text-indigo-500 ml-1"
                  >
                    Sign up
                  </Link>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup lang="ts">
  import { Head, useForm,Link } from '@inertiajs/vue3';
  
  // استيراد الدوال المساعدة للمسارات
  import { register } from '@/routes';
  import { request } from '@/routes/password';
import { route } from 'ziggy-js'
  
  // تعريف الـ Props القادمة من Laravel
  defineProps<{
      status?: string;
      canResetPassword: boolean;
      canRegister: boolean;
  }>();
  
  // إعداد النموذج باستخدام useForm من Inertia
  const form = useForm({
      email: '',
      password: '',
      remember: false,
  });
  
  // دالة لإرسال النموذج
  const submit = () => {
      form.post(route('login'), {
          onFinish: () => form.reset('password'),
      });
  };
  </script>
  
  <style scoped>
  /* تحسينات للشاشات الصغيرة جداً */
  @media (max-width: 360px) {
    .min-h-screen {
      padding: 0.75rem;
    }
    
    .p-6 {
      padding: 1rem;
    }
  }
  
  /* تحسينات للشاشات المتوسطة */
  @media (min-width: 768px) and (max-width: 1023px) {
    .max-w-6xl {
      max-width: 95%;
    }
  }
  
  /* تحسينات للشاشات الكبيرة */
  @media (min-width: 1024px) {
    .max-w-6xl {
      max-width: 1000px;
    }
  }
  
  /* تحسينات للتفاعل */
  button:focus {
    outline: 2px solid transparent;
    outline-offset: 2px;
  }
  
  input:focus {
    outline: 2px solid transparent;
    outline-offset: 2px;
  }
  
  /* تحسينات للرسوم المتحركة */
  @keyframes spin {
    from {
      transform: rotate(0deg);
    }
    to {
      transform: rotate(360deg);
    }
  }
  
  .animate-spin {
    animation: spin 1s linear infinite;
  }
  </style>